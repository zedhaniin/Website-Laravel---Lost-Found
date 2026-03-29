<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Elektronik', 'icon' => 'bi-phone'],
            ['name' => 'Pakaian', 'icon' => 'bi-person-badge'],
            ['name' => 'Buku & Alat Tulis', 'icon' => 'bi-book'],
            ['name' => 'Aksesoris', 'icon' => 'bi-watch'],
            ['name' => 'Tas & Dompet', 'icon' => 'bi-bag'],
            ['name' => 'Kunci', 'icon' => 'bi-key'],
            ['name' => 'Botol Minum', 'icon' => 'bi-cup-straw'],
            ['name' => 'Lainnya', 'icon' => 'bi-three-dots'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
