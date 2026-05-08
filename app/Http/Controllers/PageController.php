<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Service;
use App\Models\Project;
use App\Models\BlogPost;
use App\Models\BlogCategory;
use App\Models\Contact;

class PageController extends Controller
{
    public function home()
    {
        $services = Service::take(3)->get();
        $projects = Project::where('status', 'completed')->take(3)->get();
        $recentPosts = BlogPost::where('status', 'published')->latest()->take(3)->get();

        return view('home', compact('services', 'projects', 'recentPosts'));
    }

    public function about()
    {
        return view('about');
    }

    public function services()
    {
        $services = Service::all();
        return view('services', compact('services'));
    }

    public function serviceDetail($slug)
    {
        $service = Service::where('slug', $slug)->firstOrFail();
        return view('service-detail', compact('service'));
    }

    public function portfolio()
    {
        $projects = Project::where('status', 'completed')->paginate(9);
        return view('portfolio', compact('projects'));
    }

    public function projectDetail($slug)
    {
        $project = Project::where('slug', $slug)->firstOrFail();
        return view('project-detail', compact('project'));
    }

    public function blog()
    {
        $posts = BlogPost::where('status', 'published')
            ->with('category', 'user')
            ->latest()
            ->paginate(12);

        $categories = BlogCategory::withCount('blogPosts')->get();

        return view('blog', compact('posts', 'categories'));
    }

    public function blogPost($slug)
    {
        $post = BlogPost::where('slug', $slug)
            ->where('status', 'published')
            ->with('category', 'user')
            ->firstOrFail();

        return view('blog-post', compact('post'));
    }

    public function contact()
    {
        return view('contact');
    }

    public function contactSubmit(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:2000',
        ]);

        Contact::create($validated);

        return back()->with('success', 'Thank you for your message! We will get back to you soon.');
    }
}
