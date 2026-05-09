<?php

namespace Tests\Feature;

use App\Models\Service;
use App\Models\Project;
use App\Models\User;
use App\Models\BlogPost;
use App\Models\BlogCategory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_application_returns_a_successful_response(): void
    {
        Service::factory()->count(3)->create();
        Project::factory()->completed()->count(3)->create();
        $user = User::factory()->create();
        BlogPost::factory()->published()->count(3)->create();

        $response = $this->get('/');

        $response->assertStatus(200);
    }
}
