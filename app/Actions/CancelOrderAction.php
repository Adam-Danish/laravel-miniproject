<?php

namespace App\Actions;

use App\Models\Order;
use DomainException;

class CancelOrderAction
{
    public function execute(Order $order): Order
    {
        $updated = Order::query()
            ->whereKey($order->getKey())
            ->where('status', 'Pending')
            ->where('payment_status', 'Unpaid')
            ->update(['status' => 'Cancelled']);

        if ($updated === 0) {
            throw new DomainException('Only unpaid pending orders can be cancelled.');
        }

        return $order->refresh();
    }
}
