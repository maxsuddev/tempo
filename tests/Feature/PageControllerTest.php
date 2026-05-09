<?php

namespace Tests\Feature;

use App\Models\Service;
use App\Models\Project;
use App\Models\BlogPost;
use App\Models\BlogCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PageControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_returns_successful_response(): void
    {
        Service::factory()->count(3)->create();
        Project::factory()->completed()->count(3)->create();
        $user = User::factory()->create();
        BlogPost::factory()->published()->count(3)->create();

        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_about_page_returns_successful_response(): void
    {
        $response = $this->get('/about');

        $response->assertStatus(200);
    }

    public function test_services_page_shows_all_services(): void
    {
        Service::factory()->count(3)->create();

        $response = $this->get('/services');

        $response->assertStatus(200);
    }

    public function test_service_detail_page_shows_service(): void
    {
        $service = Service::factory()->create();

        $response = $this->get("/services/{$service->slug}");

        $response->assertStatus(200);
    }

    public function test_service_detail_returns_404_for_invalid_slug(): void
    {
        $response = $this->get('/services/non-existent-service');

        $response->assertStatus(404);
    }

    public function test_portfolio_page_shows_completed_projects(): void
    {
        Project::factory()->completed()->count(3)->create();

        $response = $this->get('/portfolio');

        $response->assertStatus(200);
    }

    public function test_project_detail_page_shows_project(): void
    {
        $project = Project::factory()->completed()->create();

        $response = $this->get("/portfolio/{$project->slug}");

        $response->assertStatus(200);
    }

    public function test_blog_page_shows_published_posts(): void
    {
        $category = BlogCategory::factory()->create();
        BlogPost::factory()->published()->count(3)->create(['category_id' => $category->id]);

        $response = $this->get('/blog');

        $response->assertStatus(200);
    }

    public function test_blog_post_page_shows_published_post(): void
    {
        $post = BlogPost::factory()->published()->create();

        $response = $this->get("/blog/{$post->slug}");

        $response->assertStatus(200);
    }

    public function test_contact_page_returns_successful_response(): void
    {
        $response = $this->get('/contact');

        $response->assertStatus(200);
    }

    public function test_language_switch_works(): void
    {
        $response = $this->get('/lang/uz');

        $response->assertRedirect();
        $this->assertEquals('uz', session('locale'));
    }

    public function test_language_switch_returns_404_for_invalid_locale(): void
    {
        $response = $this->get('/lang/de');

        $response->assertStatus(404);
    }
}
