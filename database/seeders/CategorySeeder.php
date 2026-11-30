<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        Category::firstOrCreate(['name' => 'Технологии']);
        Category::firstOrCreate(['name' => 'Наука']);
        Category::firstOrCreate(['name' => 'IT']);
    }
}