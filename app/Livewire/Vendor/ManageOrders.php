<?php

namespace App\Livewire\Vendor;

use App\Actions\UpdateOrderStatusAction;
use App\Models\Order;
use DomainException;
use Illuminate\Contracts\View\View;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use InvalidArgumentException;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class ManageOrders extends Component
{
    use AuthorizesRequests;

    public ?int $selectedOrderId = null;

    public string $newStatus = 'Preparing';

    public function selectOrder(int $orderId): void
    {
        $order = Order::findOrFail($orderId);
        $this->authorize('view', $order);
        $this->resetErrorBag('newStatus');
        $this->selectedOrderId = $order->id;
        $this->newStatus = $order->status;
    }

    public function updateStatus(UpdateOrderStatusAction $action): void
    {
        if (! $this->selectedOrderId) {
            return;
        }

        $order = Order::findOrFail($this->selectedOrderId);
        $this->authorize('updateStatus', $order);
        $this->resetErrorBag('newStatus');

        try {
            $action->execute($order, $this->newStatus);
        } catch (DomainException|InvalidArgumentException $exception) {
            $this->addError('newStatus', $exception->getMessage());

            return;
        }

        session()->flash('status', 'Order #'.$order->id.' updated to '.$order->status.'.');
    }

    public function markAsPaid(int $orderId, UpdateOrderStatusAction $action): void
    {
        $order = Order::findOrFail($orderId);
        $this->authorize('updateStatus', $order);
        $this->resetErrorBag('payment');

        try {
            $action->markPaid($order);
        } catch (DomainException $exception) {
            $this->addError('payment', $exception->getMessage());

            return;
        }

        if ($this->selectedOrderId === $order->id) {
            $this->resetErrorBag('newStatus');
        }

        session()->flash('status', 'Order #'.$order->id.' marked as paid.');
    }

    public function render(): View
    {
        $stall = auth()->user()->stall;
        $orders = $stall ? Order::with(['user', 'orderItems.foodItem'])->where('stall_id', $stall->id)->latest()->get() : collect();
        $selectedOrder = $this->selectedOrderId ? $orders->firstWhere('id', $this->selectedOrderId) : $orders->first();

        if ($selectedOrder && ! $this->selectedOrderId) {
            $this->selectedOrderId = $selectedOrder->id;
            $this->newStatus = $selectedOrder->status;
        }

        return view('livewire.vendor.manage-orders', ['stall' => $stall, 'orders' => $orders, 'selectedOrder' => $selectedOrder]);
    }
}
