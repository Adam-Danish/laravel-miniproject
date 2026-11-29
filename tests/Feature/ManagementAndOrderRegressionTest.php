<?php

use App\Actions\CancelOrderAction;
use App\Actions\CreateOrderAction;
use App\Actions\UpdateOrderStatusAction;
use App\Livewire\Admin\ManageUsers;
use App\Livewire\Public\MenuShow;
use App\Livewire\Student\MyOrders;
use App\Livewire\Vendor\ManageOrders;
use App\Models\FoodItem;
use App\Models\Order;
use App\Models\Stall;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

test('vendor and admin management pages render with live records', function () {
    $student = User::factory()->create(['role' => 'student']);
    $vendor = User::factory()->create(['role' => 'vendor']);
    $availableVendor = User::factory()->create(['role' => 'vendor']);
    $admin = User::factory()->create(['role' => 'admin']);
    $stall = Stall::factory()->for($vendor, 'user')->create();
    $food = FoodItem::factory()->for($stall)->create();
    app(CreateOrderAction::class)->execute($student, $stall->id, '12:30 PM', [
        ['food_item_id' => $food->id, 'quantity' => 1],
    ]);

    $this->actingAs($vendor)->get(route('vendor.food-items.index'))
        ->assertOk()->assertSee($food->name)->assertSee($food->category->name);
    $this->actingAs($vendor)->get(route('vendor.orders.index'))
        ->assertOk()->assertSee($food->name)->assertSee($student->name);
    $this->actingAs($admin)->get(route('admin.stalls.index'))
        ->assertOk()->assertSee($stall->name)->assertSee($availableVendor->name);
});

test('a stall closing after a student opens its menu prevents the order', function () {
    $student = User::factory()->create(['role' => 'student']);
    $food = FoodItem::factory()->create();
    $menu = Livewire::actingAs($student)->test(MenuShow::class, ['foodItem' => $food])
        ->assertSee('Place Pre-Order');

    $food->stall->update(['status' => 'inactive']);

    $menu->call('placeOrder')
        ->assertHasErrors('order')
        ->assertSee('This stall is no longer accepting orders.')
        ->assertDontSee('Place Pre-Order');
    $this->assertDatabaseCount('orders', 0);
});

test('a cancellation cannot be overwritten by a stale vendor update', function () {
    $student = User::factory()->create(['role' => 'student']);
    $vendor = User::factory()->create(['role' => 'vendor']);
    $stall = Stall::factory()->for($vendor, 'user')->create();
    $food = FoodItem::factory()->for($stall)->create();
    $order = app(CreateOrderAction::class)->execute($student, $stall->id, '12:30 PM', [
        ['food_item_id' => $food->id, 'quantity' => 1],
    ]);
    $staleOrder = $order->fresh();
    $vendorOrders = Livewire::actingAs($vendor)->test(ManageOrders::class)
        ->set('newStatus', 'Preparing');

    app(CancelOrderAction::class)->execute($order);

    expect(fn () => app(UpdateOrderStatusAction::class)->execute($staleOrder, 'Preparing'))
        ->toThrow(DomainException::class);

    $vendorOrders->call('updateStatus')->assertHasErrors('newStatus');
    expect($order->fresh()->status)->toBe('Cancelled');
});

test('a stale cancellation cannot overwrite an order already being prepared', function () {
    $student = User::factory()->create(['role' => 'student']);
    $food = FoodItem::factory()->create();
    $order = app(CreateOrderAction::class)->execute($student, $food->stall_id, '12:30 PM', [
        ['food_item_id' => $food->id, 'quantity' => 1],
    ]);
    $staleOrder = $order->fresh();

    app(UpdateOrderStatusAction::class)->execute($order, 'Preparing');

    expect(fn () => app(CancelOrderAction::class)->execute($staleOrder))
        ->toThrow(DomainException::class);
    expect($order->fresh()->status)->toBe('Preparing');
});

test('staff are redirected from the public menu to their own landing page', function (string $role, string $landingRoute) {
    $staff = User::factory()->create(['role' => $role]);
    $food = FoodItem::factory()->create();

    $this->actingAs($staff)->get(route('menu.index'))->assertRedirectToRoute('home');
    $this->get(route('menu.show', $food))->assertRedirectToRoute('home');
    $this->get(route('home'))->assertRedirectToRoute($landingRoute);
    $this->get(route($landingRoute))->assertOk()
        ->assertDontSee('Food Menu')
        ->assertSee('href="'.route('home').'"', false);
})->with([
    'vendor' => ['vendor', 'vendor.orders.index'],
    'admin' => ['admin', 'admin.dashboard'],
]);

test('guests and students can still browse the menu and an item page', function () {
    $food = FoodItem::factory()->create();

    $this->get(route('menu.index'))->assertOk()->assertSee('Food Menu');
    $this->get(route('menu.show', $food))->assertOk()->assertSee($food->name);

    $this->actingAs(User::factory()->create(['role' => 'student']));
    $this->get(route('menu.index'))->assertOk()->assertSee('Food Menu');
    $this->get(route('menu.show', $food))->assertOk()->assertSee($food->name);
});

test('the admin account form only creates students and vendors', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $this->actingAs($admin)->get(route('admin.users.index'))->assertOk()
        ->assertDontSeeHtml('<option value="admin">');

    $accounts = Livewire::actingAs($admin)->test(ManageUsers::class)
        ->set('name', 'New Account')
        ->set('email', 'new-admin@example.test')
        ->set('password', 'ExamplePassword123')
        ->set('role', 'admin')
        ->call('createUser')
        ->assertHasErrors(['role' => 'in']);

    $this->assertDatabaseMissing('users', ['email' => 'new-admin@example.test']);

    foreach (['student', 'vendor'] as $role) {
        $email = "new-$role@example.test";
        $accounts->set('name', 'New Account')
            ->set('email', $email)
            ->set('role', $role)
            ->call('createUser')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('users', ['email' => $email, 'role' => $role]);
    }
});

test('vendors must record payment before they can mark an order collected', function () {
    $student = User::factory()->create(['role' => 'student']);
    $food = FoodItem::factory()->create();
    $order = app(CreateOrderAction::class)->execute($student, $food->stall_id, '12:30 PM', [
        ['food_item_id' => $food->id, 'quantity' => 1],
    ]);

    $vendorOrders = Livewire::actingAs($food->stall->user)->test(ManageOrders::class)
        ->assertSee('Mark as paid')
        ->assertSeeHtml('<option value="Collected" disabled')
        ->set('newStatus', 'Collected')
        ->call('updateStatus')
        ->assertHasErrors('newStatus');
    expect($order->fresh()->status)->toBe('Pending');

    $vendorOrders->call('markAsPaid', $order->id)
        ->call('markAsPaid', $order->id)
        ->assertHasNoErrors()
        ->assertDontSee('Mark as paid')
        ->assertDontSeeHtml('<option value="Collected" disabled')
        ->set('newStatus', 'Collected')
        ->call('updateStatus')
        ->assertHasNoErrors();

    $this->assertDatabaseHas('orders', ['id' => $order->id, 'status' => 'Collected', 'payment_status' => 'Paid']);
    Livewire::actingAs($student)->test(MyOrders::class)->assertSee('Paid')->assertDontSee('Unpaid');
});

test('payment can be recorded for an older collected order only by its stall vendor', function () {
    $student = User::factory()->create(['role' => 'student']);
    $stall = Stall::factory()->create();
    $otherVendor = User::factory()->create(['role' => 'vendor']);
    $legacyOrder = Order::create([
        'user_id' => $student->id,
        'stall_id' => $stall->id,
        'pickup_time' => '12:30 PM',
        'total_amount' => 10,
        'status' => 'Collected',
        'payment_status' => 'Unpaid',
    ]);

    Livewire::actingAs($otherVendor)->test(ManageOrders::class)->call('markAsPaid', $legacyOrder->id)->assertForbidden();
    expect($legacyOrder->fresh()->payment_status)->toBe('Unpaid');

    Livewire::actingAs($stall->user)->test(ManageOrders::class)->call('markAsPaid', $legacyOrder->id)->assertHasNoErrors();
    $this->assertDatabaseHas('orders', ['id' => $legacyOrder->id, 'status' => 'Collected', 'payment_status' => 'Paid']);
});

test('recording payment and cancelling a pending order exclude each other', function (bool $payFirst) {
    $student = User::factory()->create(['role' => 'student']);
    $food = FoodItem::factory()->create();
    $order = app(CreateOrderAction::class)->execute($student, $food->stall_id, '12:30 PM', [
        ['food_item_id' => $food->id, 'quantity' => 1],
    ]);
    $staleOrder = $order->fresh();
    $cancelOrder = app(CancelOrderAction::class);
    $updateOrder = app(UpdateOrderStatusAction::class);

    if ($payFirst) {
        $updateOrder->markPaid($order);
        expect(fn () => $cancelOrder->execute($staleOrder))->toThrow(DomainException::class);
        $this->assertDatabaseHas('orders', ['id' => $order->id, 'status' => 'Pending', 'payment_status' => 'Paid']);

        return;
    }

    $cancelOrder->execute($order);
    expect(fn () => $updateOrder->markPaid($staleOrder))->toThrow(DomainException::class);
    $this->assertDatabaseHas('orders', ['id' => $order->id, 'status' => 'Cancelled', 'payment_status' => 'Unpaid']);
})->with([
    'recorded payment prevents cancellation' => [true],
    'cancellation prevents a payment update' => [false],
]);
