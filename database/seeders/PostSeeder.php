<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\Post;
use App\Models\User;
use App\Models\Category;
use Faker\Factory as Faker;

class PostSeeder extends Seeder
{
    public function run()
    {
        // membuat data tanpa menggunakan factory
        // $faker = Faker::create('id_ID');

        // // Pastikan ada user
        // if (User::count() === 1) {
        //     User::factory(10)->create();
        // }

        // // Pastikan ada kategori
        // if (Category::count() === 0) {
        //     $this->call(CategorySeeder::class);
        // }

        // $userIds = User::pluck('id')->toArray();
        // $categoryIds = Category::pluck('id')->toArray();

        // for ($i = 0; $i < 100; $i++) {
        //     $title = $faker->sentence;

        //     Post::create([
        //         'title' => $title,
        //         'slug' => Str::slug($title) . '-' . $i, // biar unique
        //         'author_id' => $faker->randomElement($userIds),
        //         'category_id' => $faker->randomElement($categoryIds),
        //         'body' => $faker->paragraph(5),
        //     ]);
        // }

        // menggunakan factory
        Post::factory(100)
            ->recycle([Category::all(), User::all()])
            ->create();
    }
}
