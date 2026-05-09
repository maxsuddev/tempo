<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Service;
use App\Models\Project;
use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\Contact;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create([
            'name' => 'Tempo Admin',
            'email' => 'admin@tempo.uz',
            'is_admin' => true,
        ]);
    }

    public function test_admin_login_page_loads(): void
    {
        $response = $this->get('/admin/login');

        $response->assertStatus(200);
    }

    public function test_admin_can_login(): void
    {
        $response = $this->post('/admin/login', [
            'email' => 'admin@tempo.uz',
            'password' => 'password',
        ]);

        $response->assertRedirect('/admin');
        $this->assertAuthenticated();
    }

    public function test_admin_login_fails_with_wrong_password(): void
    {
        $response = $this->post('/admin/login', [
            'email' => 'admin@tempo.uz',
            'password' => 'wrong-password',
        ]);

        $response->assertSessionHasErrors();
        $this->assertGuest();
    }

    public function test_admin_dashboard_requires_auth(): void
    {
        $response = $this->get('/admin');

        $response->assertRedirect('/admin/login');
    }

    public function test_admin_dashboard_loads(): void
    {
        Service::factory()->count(4)->create();
        Project::factory()->count(3)->create();
        BlogPost::factory()->count(5)->create();
        Contact::factory()->unread()->count(2)->create();

        $response = $this->actingAs($this->admin)->get('/admin');

        $response->assertStatus(200);
    }

    public function test_admin_can_view_services_list(): void
    {
        Service::factory()->count(3)->create();

        $response = $this->actingAs($this->admin)->get('/admin/services');

        $response->assertStatus(200);
    }

    public function test_admin_can_create_service(): void
    {
        $response = $this->actingAs($this->admin)->post('/admin/services', [
            'name' => 'Test Service',
            'slug' => 'test-service',
            'description' => 'Test description',
            'icon' => 'M10 20l4-16m4 4l4 4-4 4',
            'feature_1' => 'Feature 1',
            'feature_2' => 'Feature 2',
            'feature_3' => 'Feature 3',
        ]);

        $response->assertRedirect('/admin/services');
        $this->assertDatabaseHas('services', ['slug' => 'test-service']);
    }

    public function test_admin_can_update_service(): void
    {
        $service = Service::factory()->create();

        $response = $this->actingAs($this->admin)->put("/admin/services/{$service->id}", [
            'name' => 'Updated Service',
            'slug' => 'updated-service',
            'description' => 'Updated description',
            'icon' => 'M10 20l4-16m4 4l4 4-4 4',
            'feature_1' => 'Feature 1',
            'feature_2' => 'Feature 2',
            'feature_3' => 'Feature 3',
        ]);

        $response->assertRedirect('/admin/services');
        $this->assertDatabaseHas('services', ['name' => 'Updated Service']);
    }

    public function test_admin_can_delete_service(): void
    {
        $service = Service::factory()->create();

        $response = $this->actingAs($this->admin)->delete("/admin/services/{$service->id}");

        $response->assertRedirect('/admin/services');
        $this->assertDatabaseMissing('services', ['id' => $service->id]);
    }

    public function test_admin_can_view_contacts(): void
    {
        Contact::factory()->count(3)->create();

        $response = $this->actingAs($this->admin)->get('/admin/contacts');

        $response->assertStatus(200);
    }

    public function test_admin_can_view_contact_detail(): void
    {
        $contact = Contact::factory()->create();

        $response = $this->actingAs($this->admin)->get("/admin/contacts/{$contact->id}");

        $response->assertStatus(200);
    }

    public function test_admin_can_delete_contact(): void
    {
        $contact = Contact::factory()->create();

        $response = $this->actingAs($this->admin)->delete("/admin/contacts/{$contact->id}");

        $response->assertRedirect('/admin/contacts');
        $this->assertDatabaseMissing('contacts', ['id' => $contact->id]);
    }

    public function test_admin_can_view_projects(): void
    {
        Project::factory()->count(3)->create();

        $response = $this->actingAs($this->admin)->get('/admin/projects');

        $response->assertStatus(200);
    }

    public function test_admin_can_view_blog_posts(): void
    {
        BlogPost::factory()->count(3)->create();

        $response = $this->actingAs($this->admin)->get('/admin/blog-posts');

        $response->assertStatus(200);
    }

    public function test_non_admin_cannot_access_dashboard(): void
    {
        $user = User::factory()->create(['is_admin' => false]);

        $response = $this->actingAs($user)->get('/admin');

        $response->assertRedirect('/admin/login');
    }
}
