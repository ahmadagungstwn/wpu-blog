<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run()
    {
        $categories = [
            'Artificial Intelligence',
            'Web Development',
            'Mobile Development',
            'Cybersecurity',
            'Cloud Computing',
            'Blockchain',
            'Internet of Things',
            'Data Science',
            'Software Engineering',
            'Virtual Reality',
        ];

        foreach ($categories as $category) {
            Category::create([
                'name' => $category,
                'slug' => Str::slug($category),
            ]);
        }
    }
}
