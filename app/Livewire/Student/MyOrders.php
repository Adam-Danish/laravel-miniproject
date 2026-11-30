<?php

namespace App\Livewire\Student;

use App\Actions\CancelOrderAction;
use App\Models\Order;
use DomainException;
use Illuminate\Contracts\View\View;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class MyOrders extends Component
{
    use AuthorizesRequests;

    public ?int $selectedOrderId = null;

    public function selectOrder(int $orderId): void
    {
        $this->selectedOrderId = $orderId;
    }

    public function cancelOrder(int $orderId, CancelOrderAction $action): void
    {
        $this->resetErrorBag('cancelOrder');
        $order = Order::findOrFail($orderId);
        $this->authorize('cancel', $order);

        try {
            $action->execute($order);
        } catch (DomainException $exception) {
            $this->addError('cancelOrder', $exception->getMessage());

            return;
        }

        session()->flash('status', 'Order #'.$order->id.' has been cancelled.');
    }

    public function render(): View
    {
        $orders = Order::with(['stall', 'orderItems.foodItem'])->where('user_id', Auth::id())->latest()->get();
        $selectedOrder = $this->selectedOrderId ? $orders->firstWhere('id', $this->selectedOrderId) : $orders->first();

        return view('livewire.student.my-orders', ['orders' => $orders, 'selectedOrder' => $selectedOrder]);
    }
}
