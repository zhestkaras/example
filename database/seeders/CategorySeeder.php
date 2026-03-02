<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Category::factory(10)->create();
        /*
        $categories = [
            ['name' => 'Новости', 'slug' => 'news'],
            ['name' => 'Технологии', 'slug' => 'technology'],
            ['name' => 'Спорт', 'slug' => 'sport'],
            ['name' => 'Развлечения', 'slug' => 'entertainment'],
            ['name' => 'Наука', 'slug' => 'science'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }*/
    }
}
