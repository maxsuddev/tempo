<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Tempo Admin',
            'email' => 'admin@tempo.uz',
            'is_admin' => true,
        ]);

        $this->call([
            ServiceSeeder::class,
            ProjectSeeder::class,
            BlogCategorySeeder::class,
            BlogPostSeeder::class,
        ]);
    }
}
