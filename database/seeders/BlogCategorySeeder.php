<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\BlogCategory;

class BlogCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Web Development', 'slug' => 'web-development'],
            ['name' => 'Mobile Development', 'slug' => 'mobile-development'],
            ['name' => 'UI/UX Design', 'slug' => 'ui-ux-design'],
            ['name' => 'Cloud & DevOps', 'slug' => 'cloud-devops'],
            ['name' => 'Business & Strategy', 'slug' => 'business-strategy'],
        ];

        foreach ($categories as $category) {
            BlogCategory::create($category);
        }
    }
}
