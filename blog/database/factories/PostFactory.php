<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

use Illuminate\Support\Str;

class PostFactory extends Factory
{
    public function definition(): array
    {
        $title = $this->faker->unique()->sentence(4);
        
        $status = $this->faker->randomElement(['draft', 'published', 'scheduled']);

        return [
            'title' => $title,
            'slug' => Str::slug($title),
            'excerpt' => $this->faker->paragraph(),
            'body' => $this->faker->paragraphs(5, true),
            'status' => $status,
            'is_sticky' => $this->faker->boolean(10),
            'is_featured' => $this->faker->boolean(20),
            'published_at' => $status === 'published' ? $this->faker->dateTimeBetween('-1 month', 'now') : null,
            'seo_title' => $title,
            'seo_description' => $this->faker->paragraph(),
        ];
    }
}