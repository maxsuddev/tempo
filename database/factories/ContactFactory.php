<?php

namespace Database\Factories;

use App\Models\Contact;
use Illuminate\Database\Eloquent\Factories\Factory;

class ContactFactory extends Factory
{
    protected $model = Contact::class;

    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->safeEmail(),
            'phone' => fake()->optional()->phoneNumber(),
            'subject' => fake()->sentence(4),
            'message' => fake()->paragraph(3),
            'status' => fake()->randomElement(['new', 'read', 'replied']),
        ];
    }

    public function unread(): static
    {
        return $this->state(fn (array $attributes) => ['status' => 'new']);
    }

    public function read(): static
    {
        return $this->state(fn (array $attributes) => ['status' => 'read']);
    }
}
