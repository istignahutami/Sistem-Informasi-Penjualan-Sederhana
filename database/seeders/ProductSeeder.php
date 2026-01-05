<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Product::create([
            'name' => 'Laptop',
            'description' => 'A powerful laptop for work and gaming.',
            'price' => 999.99,
            'stock' => 10,
        ]);

        Product::create([
            'name' => 'Mouse',
            'description' => 'Wireless mouse with ergonomic design.',
            'price' => 29.99,
            'stock' => 50,
        ]);

        Product::create([
            'name' => 'Keyboard',
            'description' => 'Mechanical keyboard with RGB lights.',
            'price' => 79.99,
            'stock' => 30,
        ]);
    }
}
