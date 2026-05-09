@extends('admin.layouts.admin')
@section('title', 'Categories')
@section('page_title', 'Categories')
@section('content')
<div class="mb-6 flex justify-end">
    <a href="{{ route('admin.blog-categories.create') }}" class="px-4 py-2 bg-[var(--color-primary)] text-white rounded-lg hover:bg-[var(--color-primary-hover)] transition-colors text-sm font-medium">+ New Category</a>
</div>
@if(session('success'))
    <div class="mb-6 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg">{{ session('success') }}</div>
@endif
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <table class="w-full text-sm">
        <thead><tr class="text-left text-gray-500 border-b border-gray-200 bg-gray-50">
            <th class="px-6 py-3 font-medium">Name</th><th class="px-6 py-3 font-medium">Slug</th><th class="px-6 py-3 font-medium"></th>
        </tr></thead>
        <tbody>
            @forelse($categories as $category)
            <tr class="border-b border-gray-100 hover:bg-gray-50">
                <td class="px-6 py-4 font-medium text-gray-900">{{ $category->name }}</td>
                <td class="px-6 py-4 text-gray-500">{{ $category->slug }}</td>
                <td class="px-6 py-4 text-right space-x-2">
                    <a href="{{ route('admin.blog-categories.edit', $category->id) }}" class="text-blue-600 hover:underline text-sm">Edit</a>
                    <form method="POST" action="{{ route('admin.blog-categories.destroy', $category->id) }}" class="inline" onsubmit="return confirm('Delete this category?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-red-600 hover:underline text-sm">Delete</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="3" class="px-6 py-8 text-center text-gray-500">No categories yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-6">{{ $categories->links() }}</div>
@endsection
