<?php

namespace Tests\Unit;

use App\Models\Service;
use App\Models\Project;
use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\Contact;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_service_can_be_created(): void
    {
        $service = Service::factory()->create();

        $this->assertModelExists($service);
        $this->assertNotNull($service->name);
        $this->assertNotNull($service->slug);
        $this->assertNotNull($service->description);
        $this->assertNotNull($service->icon);
        $this->assertNotNull($service->feature_1);
    }

    public function test_project_can_be_created(): void
    {
        $project = Project::factory()->create();

        $this->assertModelExists($project);
        $this->assertNotNull($project->title);
        $this->assertNotNull($project->slug);
        $this->assertNotNull($project->status);
        $this->assertIsArray($project->technologies);
    }

    public function test_project_has_valid_status(): void
    {
        $project = Project::factory()->create();
        $this->assertContains($project->status, ['completed', 'in_progress', 'planning']);
    }

    public function test_project_factory_states(): void
    {
        $completed = Project::factory()->completed()->create();
        $this->assertEquals('completed', $completed->status);

        $inProgress = Project::factory()->inProgress()->create();
        $this->assertEquals('in_progress', $inProgress->status);

        $planning = Project::factory()->planning()->create();
        $this->assertEquals('planning', $planning->status);
    }

    public function test_blog_category_can_be_created(): void
    {
        $category = BlogCategory::factory()->create();

        $this->assertModelExists($category);
        $this->assertNotNull($category->name);
        $this->assertNotNull($category->slug);
    }

    public function test_blog_category_has_posts_relationship(): void
    {
        $category = BlogCategory::factory()
            ->has(BlogPost::factory()->count(3))
            ->create();

        $this->assertCount(3, $category->blogPosts);
    }

    public function test_blog_post_can_be_created(): void
    {
        $post = BlogPost::factory()->create();

        $this->assertModelExists($post);
        $this->assertNotNull($post->title);
        $this->assertNotNull($post->slug);
        $this->assertNotNull($post->content);
        $this->assertEquals('published', $post->status);
        $this->assertNotNull($post->published_at);
    }

    public function test_blog_post_belongs_to_user_and_category(): void
    {
        $post = BlogPost::factory()->create();

        $this->assertInstanceOf(User::class, $post->user);
        $this->assertInstanceOf(BlogCategory::class, $post->category);
    }

    public function test_blog_post_factory_states(): void
    {
        $draft = BlogPost::factory()->draft()->create();
        $this->assertEquals('draft', $draft->status);
        $this->assertNull($draft->published_at);

        $published = BlogPost::factory()->published()->create();
        $this->assertEquals('published', $published->status);
        $this->assertNotNull($published->published_at);
    }

    public function test_contact_can_be_created(): void
    {
        $contact = Contact::factory()->create();

        $this->assertModelExists($contact);
        $this->assertNotNull($contact->name);
        $this->assertNotNull($contact->email);
        $this->assertNotNull($contact->subject);
        $this->assertNotNull($contact->message);
    }

    public function test_contact_has_valid_status(): void
    {
        $contact = Contact::factory()->create();
        $this->assertContains($contact->status, ['new', 'read', 'replied']);
    }

    public function test_contact_factory_states(): void
    {
        $unread = Contact::factory()->unread()->create();
        $this->assertEquals('new', $unread->status);

        $read = Contact::factory()->read()->create();
        $this->assertEquals('read', $read->status);
    }

    public function test_project_technologies_is_json_cast(): void
    {
        $project = Project::factory()->create([
            'technologies' => ['Laravel', 'Vue.js', 'MySQL'],
        ]);

        $this->assertIsArray($project->technologies);
        $this->assertCount(3, $project->technologies);
        $this->assertContains('Laravel', $project->technologies);
    }
}
