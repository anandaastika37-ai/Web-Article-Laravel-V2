<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

class ArticleFactory extends Factory
{

    public function definition(): array
    {
        return [
            'user_id'      => User::inRandomOrder()->value('id'),
            'category_id'  => Category::inRandomOrder()->value('id'),
            'headline'     => rtrim(fake()->sentence(6), '.'),
            'subheadline'  => fake()->sentence(12),
            'lead'         => fake()->sentence(20),
            'reading_time' => fake()->numberBetween(1, 10),
            'body_content' => fake()->paragraphs(4, true),
            'quote'        => fake()->sentence(5),
            'tags'          => implode(',', fake()->words(4)),
            'status'          => fake()->randomElement(['draft' , 'public']),
            'published_at' => now(),
        ];
    }
}
