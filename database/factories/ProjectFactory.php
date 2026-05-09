<?php

namespace Database\Factories;

use App\Models\Project;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProjectFactory extends Factory
{
    protected $model = Project::class;

    public function definition(): array
    {
        return [
            'title' => fake()->unique()->sentence(3),
            'slug' => fake()->unique()->slug(3),
            'description' => fake()->paragraph(4),
            'image' => null,
            'technologies' => fake()->randomElements(
                ['Laravel', 'Vue.js', 'React', 'Node.js', 'MySQL', 'PostgreSQL', 'MongoDB', 'Docker', 'AWS', 'Firebase', 'Next.js', 'TypeScript', 'Tailwind CSS', 'Redis'],
                fake()->numberBetween(2, 5)
            ),
            'status' => fake()->randomElement(['completed', 'in_progress', 'planning']),
        ];
    }

    public function completed(): static
    {
        return $this->state(fn (array $attributes) => ['status' => 'completed']);
    }

    public function inProgress(): static
    {
        return $this->state(fn (array $attributes) => ['status' => 'in_progress']);
    }

    public function planning(): static
    {
        return $this->state(fn (array $attributes) => ['status' => 'planning']);
    }
}
