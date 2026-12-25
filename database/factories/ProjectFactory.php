<?php

namespace Database\Factories;

use App\Models\Project;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Project>
 */
class ProjectFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->unique()->words(3, true),
            'description' => fake()->paragraph(),
            'category' => fake()->randomElement(['Web Application', 'Website', 'Prototype']),
            'project_url' => fake()->url(),
            'technologies' => 'Laravel, Vue, SQLite',
            'image_url' => null,
        ];
    }
}
