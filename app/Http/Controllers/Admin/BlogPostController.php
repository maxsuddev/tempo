<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\BlogPostResource;
use App\Repositories\Contracts\BlogPostRepositoryInterface;
use App\Repositories\Contracts\BlogCategoryRepositoryInterface;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BlogPostController extends Controller
{
    public function __construct(
        private readonly BlogPostRepositoryInterface $blogPostRepo,
        private readonly BlogCategoryRepositoryInterface $categoryRepo,
    ) {}

    public function index(): View
    {
        $posts = $this->blogPostRepo->paginate(10);
        return view('admin.blog-posts.index', compact('posts'));
    }

    public function create(): View
    {
        $categories = $this->categoryRepo->all();
        return view('admin.blog-posts.create', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:blog_posts,slug',
            'content' => 'required|string',
            'image' => 'nullable|string|max:255',
            'category_id' => 'nullable|exists:blog_categories,id',
            'status' => 'required|in:published,draft',
            'published_at' => 'nullable|date',
        ]);

        $data['user_id'] = auth()->id();

        $this->blogPostRepo->create($data);

        return redirect()->route('admin.blog-posts.index')
            ->with('success', 'Blog post created successfully.');
    }

    public function edit(int $id): View
    {
        $post = $this->blogPostRepo->find($id);
        $categories = $this->categoryRepo->all();
        return view('admin.blog-posts.edit', compact('post', 'categories'));
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:blog_posts,slug,' . $id,
            'content' => 'required|string',
            'image' => 'nullable|string|max:255',
            'category_id' => 'nullable|exists:blog_categories,id',
            'status' => 'required|in:published,draft',
            'published_at' => 'nullable|date',
        ]);

        $this->blogPostRepo->update($id, $data);

        return redirect()->route('admin.blog-posts.index')
            ->with('success', 'Blog post updated successfully.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $this->blogPostRepo->delete($id);

        return redirect()->route('admin.blog-posts.index')
            ->with('success', 'Blog post deleted successfully.');
    }
}
