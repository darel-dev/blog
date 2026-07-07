<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class CommentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'guest_name' => $this->faker->name(),
            'guest_email' => $this->faker->safeEmail(),
            'body' => $this->faker->paragraph(),
            'status' => $this->faker->randomElement(['approved', 'pending', 'rejected', 'spam']),
        ];
    }
}