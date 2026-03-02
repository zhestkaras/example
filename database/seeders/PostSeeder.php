<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Post::factory(100)->create();
        /*
        $posts = [
            [
                'title' => 'Первая новость',
                'content' => 'Содержание первой новости...',
                'category_id' => 1,
            ],
            [
                'title' => 'Новые технологии',
                'content' => 'Обзор новых технологий...',
                'category_id' => 2,
            ],
            // Добавьте больше постов
        ];

        foreach ($posts as $post) {
            Post::create($post);
        }*/
    }
}
