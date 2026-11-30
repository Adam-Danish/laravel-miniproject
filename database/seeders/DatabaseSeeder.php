<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\FoodItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Stall;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'name' => 'CampusBite Admin',
            'email' => 'admin@campusbite.test',
            'password' => Hash::make('password'),
            'role' => 'admin'
        ]);

        $v1 = User::create([
            'name' => 'Vendor Mak Cik Kiah',
            'email' => 'vendor1@campusbite.test',
            'password' => Hash::make('password'),
            'role' => 'vendor'
        ]);

        $v2 = User::create([
            'name' => 'Vendor Uncle Lim',
            'email' => 'vendor2@campusbite.test',
            'password' => Hash::make('password'),
            'role' => 'vendor'
        ]);

        $s1 = User::create([
            'name' => 'Adam Danish',
            'email' => 'student1@campusbite.test',
            'password' => Hash::make('password'),
            'role' => 'student'
        ]);

        $s2 = User::create([
            'name' => 'Muhammad Najmi',
            'email' => 'student2@campusbite.test',
            'password' => Hash::make('password'),
            'role' => 'student'
        ]);

        $stall1 = Stall::create([
            'user_id' => $v1->id,
            'name' => 'Gerai Nasi Lemak Kukus',
            'location' => 'Canteen A - Lot 01',
            'status' => 'active'
        ]);

        $stall2 = Stall::create([
            'user_id' => $v2->id,
            'name' => 'Wok & Noodles Corner',
            'location' => 'Canteen A - Lot 02',
            'status' => 'active'
        ]);

        $rice = Category::create(['name' => 'Rice']);
        $noodles = Category::create(['name' => 'Noodles']);
        $drinks = Category::create(['name' => 'Beverages']);

        $f1 = FoodItem::create([
            'stall_id' => $stall1->id,
            'category_id' => $rice->id,
            'name' => 'Nasi Lemak Ayam Berempah',
            'description' => 'Fragrant coconut rice with spiced fried chicken, sambal, egg and cucumber.',
            'price' => 7.50,
            'availability' => true
        ]);

        $f2 = FoodItem::create([
            'stall_id' => $stall1->id,
            'category_id' => $rice->id,
            'name' => 'Nasi Lemak Biasa',
            'description' => 'Classic nasi lemak with sambal, boiled egg, peanuts and anchovies.',
            'price' => 4.00,
            'availability' => true
        ]);

        $f3 = FoodItem::create([
            'stall_id' => $stall1->id,
            'category_id' => $drinks->id,
            'name' => 'Teh Tarik Ais',
            'description' => 'Chilled Malaysian pulled milk tea.',
            'price' => 2.50,
            'availability' => true
        ]);

        $f4 = FoodItem::create([
            'stall_id' => $stall2->id,
            'category_id' => $noodles->id,
            'name' => 'Char Kuey Teow',
            'description' => 'Stir-fried flat rice noodles with prawns, egg and bean sprouts.',
            'price' => 6.50,
            'availability' => true
        ]);

        $f5 = FoodItem::create([
            'stall_id' => $stall2->id,
            'category_id' => $noodles->id,
            'name' => 'Mee Goreng Mamak',
            'description' => 'Spicy yellow noodles stir-fried with tofu, vegetables and egg.',
            'price' => 5.50,
            'availability' => true
        ]);

        $order1 = Order::create([
            'user_id' => $s1->id,
            'stall_id' => $stall1->id,
            'pickup_time' => '12:30 PM',
            'total_amount' => 10.00,
            'status' => 'Pending',
            'payment_status' => 'Unpaid'
        ]);
        OrderItem::create([
            'order_id' => $order1->id,
            'food_item_id' => $f1->id,
            'quantity' => 1,
            'unit_price' => 7.50
        ]);
        OrderItem::create([
            'order_id' => $order1->id,
            'food_item_id' => $f3->id,
            'quantity' => 1,
            'unit_price' => 2.50
        ]);

        $order2 = Order::create([
            'user_id' => $s2->id,
            'stall_id' => $stall2->id,
            'pickup_time' => '01:00 PM',
            'total_amount' => 6.50,
            'status' => 'Preparing',
            'payment_status' => 'Unpaid'
        ]);
        OrderItem::create([
            'order_id' => $order2->id,
            'food_item_id' => $f4->id,
            'quantity' => 1,
            'unit_price' => 6.50
        ]);
    }
}
