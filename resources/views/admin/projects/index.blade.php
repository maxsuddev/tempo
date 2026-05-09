@extends('admin.layouts.admin')
@section('title', 'Projects')
@section('page_title', 'Projects')
@section('content')
<div class="mb-6 flex justify-end">
    <a href="{{ route('admin.projects.create') }}" class="px-4 py-2 bg-[var(--color-primary)] text-white rounded-lg hover:bg-[var(--color-primary-hover)] transition-colors text-sm font-medium">+ New Project</a>
</div>
@if(session('success'))
    <div class="mb-6 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg">{{ session('success') }}</div>
@endif
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <table class="w-full text-sm">
        <thead><tr class="text-left text-gray-500 border-b border-gray-200 bg-gray-50">
            <th class="px-6 py-3 font-medium">Title</th><th class="px-6 py-3 font-medium">Slug</th><th class="px-6 py-3 font-medium">Status</th><th class="px-6 py-3 font-medium">Created</th><th class="px-6 py-3 font-medium"></th>
        </tr></thead>
        <tbody>
            @forelse($projects as $project)
            <tr class="border-b border-gray-100 hover:bg-gray-50">
                <td class="px-6 py-4 font-medium text-gray-900">{{ $project->title }}</td>
                <td class="px-6 py-4 text-gray-500">{{ $project->slug }}</td>
                <td class="px-6 py-4"><span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-{{ $project->status === 'completed' ? 'green' : ($project->status === 'in_progress' ? 'blue' : 'yellow') }}-100 text-{{ $project->status === 'completed' ? 'green' : ($project->status === 'in_progress' ? 'blue' : 'yellow') }}-800">{{ ucfirst(str_replace('_', ' ', $project->status)) }}</span></td>
                <td class="px-6 py-4 text-gray-500">{{ $project->created_at->format('M d, Y') }}</td>
                <td class="px-6 py-4 text-right space-x-2">
                    <a href="{{ route('admin.projects.edit', $project->id) }}" class="text-blue-600 hover:underline text-sm">Edit</a>
                    <form method="POST" action="{{ route('admin.projects.destroy', $project->id) }}" class="inline" onsubmit="return confirm('Delete this project?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-red-600 hover:underline text-sm">Delete</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="5" class="px-6 py-8 text-center text-gray-500">No projects yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-6">{{ $projects->links() }}</div>
@endsection
