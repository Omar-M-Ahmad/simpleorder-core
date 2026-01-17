<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'email' => 'admin@example.com',
        ]);

        Category::factory(5)
            ->has(Product::factory()->count(6))
            ->create();

        Order::factory(10)
            ->has(OrderItem::factory()->count(1), 'orderItems')
            ->create();
    }
}
