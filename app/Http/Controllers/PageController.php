<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Repositories\Contracts\ServiceRepositoryInterface;
use App\Repositories\Contracts\ProjectRepositoryInterface;
use App\Repositories\Contracts\BlogPostRepositoryInterface;
use App\Repositories\Contracts\BlogCategoryRepositoryInterface;
use App\Repositories\Contracts\ContactRepositoryInterface;

class PageController extends Controller
{
    public function __construct(
        private readonly ServiceRepositoryInterface $serviceRepo,
        private readonly ProjectRepositoryInterface $projectRepo,
        private readonly BlogPostRepositoryInterface $blogPostRepo,
        private readonly BlogCategoryRepositoryInterface $categoryRepo,
        private readonly ContactRepositoryInterface $contactRepo,
    ) {
        $this->middleware('throttle:3,1')->only('contactSubmit');
    }

    public function home()
    {
        $services = $this->serviceRepo->getFeatured(3);
        $projects = $this->projectRepo->getCompleted(3);
        $recentPosts = $this->blogPostRepo->getPublished(3);

        return view("home", compact("services", "projects", "recentPosts"));
    }

    public function about()
    {
        return view("about");
    }

    public function services()
    {
        $services = $this->serviceRepo->all();
        return view("services", compact("services"));
    }

    public function serviceDetail(string $slug)
    {
        $service = $this->serviceRepo->findBySlug($slug);
        return view("service-detail", compact("service"));
    }

    public function portfolio()
    {
        $projects = $this->projectRepo->getModel()
            ->where("status", "completed")
            ->paginate(9);

        return view("portfolio", compact("projects"));
    }

    public function projectDetail(string $slug)
    {
        $project = $this->projectRepo->findBySlug($slug);
        return view("project-detail", compact("project"));
    }

    public function blog()
    {
        $posts = $this->blogPostRepo->getModel()
            ->where("status", "published")
            ->with("category", "user")
            ->latest()
            ->paginate(12);

        $categories = $this->categoryRepo->getModel()
            ->withCount("blogPosts")
            ->get();

        return view("blog", compact("posts", "categories"));
    }

    public function blogPost(string $slug)
    {
        $post = $this->blogPostRepo->getModel()
            ->where("slug", $slug)
            ->where("status", "published")
            ->with("category", "user")
            ->firstOrFail();

        return view("blog-post", compact("post"));
    }

    public function contact()
    {
        return view("contact");
    }

    public function contactSubmit(Request $request)
    {
        $validated = $request->validate([
            "name" => "required|string|max:255",
            "email" => "required|email|max:255",
            "phone" => "nullable|string|max:20",
            "subject" => "required|string|max:255",
            "message" => "required|string|max:2000",
        ]);

        $this->contactRepo->create($validated);

        return back()->with("success", "Thank you for your message! We will get back to you soon.");
    }
}
