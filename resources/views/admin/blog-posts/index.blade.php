@extends('admin.layouts.admin')
@section('title', 'Blog Posts')
@section('page_title', 'Blog Posts')
@section('content')
<div class="mb-6 flex justify-end">
    <a href="{{ route('admin.blog-posts.create') }}" class="px-4 py-2 bg-[var(--color-primary)] text-white rounded-lg hover:bg-[var(--color-primary-hover)] transition-colors text-sm font-medium">+ New Post</a>
</div>
@if(session('success'))
    <div class="mb-6 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg">{{ session('success') }}</div>
@endif
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <table class="w-full text-sm">
        <thead><tr class="text-left text-gray-500 border-b border-gray-200 bg-gray-50">
            <th class="px-6 py-3 font-medium">Title</th><th class="px-6 py-3 font-medium">Category</th><th class="px-6 py-3 font-medium">Status</th><th class="px-6 py-3 font-medium">Date</th><th class="px-6 py-3 font-medium"></th>
        </tr></thead>
        <tbody>
            @forelse($posts as $post)
            <tr class="border-b border-gray-100 hover:bg-gray-50">
                <td class="px-6 py-4 font-medium text-gray-900">{{ $post->title }}</td>
                <td class="px-6 py-4 text-gray-500">{{ $post->category?->name ?? 'Uncategorized' }}</td>
                <td class="px-6 py-4">
                    @if($post->status === 'published')
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">Published</span>
                    @else
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">Draft</span>
                    @endif
                </td>
                <td class="px-6 py-4 text-gray-500">{{ $post->created_at->format('M d, Y') }}</td>
                <td class="px-6 py-4 text-right space-x-2">
                    <a href="{{ route('admin.blog-posts.edit', $post->id) }}" class="text-blue-600 hover:underline text-sm">Edit</a>
                    <form method="POST" action="{{ route('admin.blog-posts.destroy', $post->id) }}" class="inline" onsubmit="return confirm('Delete this post?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-red-600 hover:underline text-sm">Delete</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="5" class="px-6 py-8 text-center text-gray-500">No blog posts yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-6">{{ $posts->links() }}</div>
@endsection
