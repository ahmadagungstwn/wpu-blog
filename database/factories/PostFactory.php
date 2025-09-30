<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Post>
 */
class PostFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = $this->faker->sentence(6);
        return [
            'title' => $title,
            'slug' => Str::slug($title) . '-' . Str::random(5), // biar unik
            'category_id' => Category::inRandomOrder()->first()->id ?? Category::factory(),
            'author_id' => User::inRandomOrder()->first()->id ?? User::factory(),
            'body' => $this->faker->paragraphs(5, true),
        ];
    }
}
