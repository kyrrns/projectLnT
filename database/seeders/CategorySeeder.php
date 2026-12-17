<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Laptop', 'Smartphone', 'Aksesoris'] as $name) {
            Category::factory()->create(['name' => $name]);
        }

        Category::where('name', 'Aksesoris')->first()->items()->create([
            'name' => 'Mouse Wireless',
            'price' => 150000,
            'stock' => 10,
        ]);
    }
}