<?php

namespace App\Actions;

use App\Models\Order;
use DomainException;
use InvalidArgumentException;

class UpdateOrderStatusAction
{
    public function execute(Order $order, string $status): Order
    {
        if (! in_array($status, ['Pending', 'Preparing', 'Ready', 'Collected'], true)) {
            throw new InvalidArgumentException('Invalid order status.');
        }

        $query = Order::query()
            ->whereKey($order->getKey())
            ->where('status', '!=', 'Cancelled');

        if ($status === 'Collected') {
            $query->where('payment_status', 'Paid');
        }

        $updated = $query->update(['status' => $status]);
        $order->refresh();

        if ($updated === 0 && $order->status === 'Cancelled') {
            throw new DomainException('This order has been cancelled. Its status cannot be changed.');
        }

        if ($updated === 0 && $status === 'Collected' && $order->status !== 'Collected') {
            throw new DomainException('Mark this order as paid before marking it as collected.');
        }

        return $order;
    }

    public function markPaid(Order $order): Order
    {
        Order::query()
            ->whereKey($order->getKey())
            ->where('status', '!=', 'Cancelled')
            ->where('payment_status', 'Unpaid')
            ->update(['payment_status' => 'Paid']);

        $order->refresh();

        if ($order->status === 'Cancelled') {
            throw new DomainException('Cancelled orders cannot be marked as paid.');
        }

        return $order;
    }
}
