<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // Membuat data satu per satu
        Product::create([
            'name' => 'Laptop Gaming',
            'description' => 'Laptop super kencang untuk main game',
            'price' => 15000000
        ]);

        Product::create([
            'name' => 'Mouse Wireless',
            'description' => 'Mouse tanpa kabel, baterai awet',
            'price' => 150000
        ]);
    }
}