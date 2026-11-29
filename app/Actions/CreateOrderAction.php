<?php

namespace App\Actions;

use App\Models\FoodItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Stall;
use App\Models\User;
use DomainException;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class CreateOrderAction
{
    /** @param array<array{food_item_id: int, quantity: int}> $items */
    public function execute(User $student, int $stallId, string $pickupTime, array $items): Order
    {
        return DB::transaction(function () use ($student, $stallId, $pickupTime, $items): Order {
            $stall = Stall::query()->sharedLock()->findOrFail($stallId);

            if ($stall->status !== 'active') {
                throw new DomainException('This stall is no longer accepting orders.');
            }

            $total = 0;
            $preparedItems = [];

            foreach ($items as $item) {
                $food = FoodItem::query()->sharedLock()->findOrFail($item['food_item_id']);

                if ($food->stall_id !== $stallId || ! $food->availability) {
                    throw new InvalidArgumentException('Invalid or unavailable food item.');
                }

                $quantity = (int) $item['quantity'];
                $total += $food->price * $quantity;
                $preparedItems[] = ['food' => $food, 'quantity' => $quantity];
            }

            $order = Order::create([
                'user_id' => $student->id,
                'stall_id' => $stallId,
                'pickup_time' => strip_tags($pickupTime),
                'total_amount' => $total,
                'status' => 'Pending',
                'payment_status' => 'Unpaid',
            ]);

            foreach ($preparedItems as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'food_item_id' => $item['food']->id,
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['food']->price,
                ]);
            }

            return $order->load('orderItems.foodItem');
        }, attempts: 3);
    }
}
