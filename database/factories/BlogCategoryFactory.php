<?php

namespace Database\Factories;

use App\Models\BlogCategory;
use Illuminate\Database\Eloquent\Factories\Factory;

class BlogCategoryFactory extends Factory
{
    protected $model = BlogCategory::class;

    public function definition(): array
    {
        $name = fake()->unique()->randomElement([
            'Web Development',
            'Mobile Development',
            'UI/UX Design',
            'Cloud & DevOps',
            'Business & Strategy',
            'Artificial Intelligence',
            'Security',
            'DevOps',
        ]);

        return [
            'name' => $name,
            'slug' => str($name)->slug(),
        ];
    }
}
