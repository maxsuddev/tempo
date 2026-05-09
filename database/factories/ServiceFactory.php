<?php

namespace Database\Factories;

use App\Models\Service;
use Illuminate\Database\Eloquent\Factories\Factory;

class ServiceFactory extends Factory
{
    protected $model = Service::class;

    public function definition(): array
    {
        $name = fake()->unique()->randomElement([
            'Web Development',
            'Mobile App Development',
            'UI/UX Design',
            'Cloud & DevOps',
            'E-Commerce Solutions',
            'IT Consulting',
            'Cybersecurity',
            'Data Analytics',
        ]);

        return [
            'name' => $name,
            'slug' => str($name)->slug(),
            'description' => fake()->paragraph(3),
            'icon' => fake()->randomElement([
                'M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4',
                'M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z',
                'M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4z',
            ]),
            'feature_1' => fake()->sentence(3),
            'feature_2' => fake()->sentence(3),
            'feature_3' => fake()->sentence(3),
        ];
    }
}
