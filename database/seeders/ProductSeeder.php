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
            'quantity' => 10,
            'price' => 999.99
        ]);

        Product::create([
            'name' => 'Mouse',
            'quantity' => 50,
            'price' => 25.50
        ]);

        Product::create([
            'name' => 'Keyboard',
            'quantity' => 30,
            'price' => 75.00
        ]);

        Product::create([
            'name' => 'Monitor',
            'quantity' => 15,
            'price' => 299.99
        ]);
    }
}