<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Job>
 */
class JobFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        return [
            'user_id' => \App\Models\User::factory(),
            'title' => fake()->jobTitle(),
            'description' => fake()->paragraph(),
            'budget' => fake()->optional(0.7)->randomFloat(2, 100, 10000),
            'category' => fake()->randomElement(['Web Development', 'Mobile Development', 'Design', 'Writing', 'Marketing', 'Data Entry']),
        ];
    }
}
