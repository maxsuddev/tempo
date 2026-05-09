@extends('admin.layouts.admin')
@section('title', isset($service) ? 'Edit Service' : 'New Service')
@section('page_title', isset($service) ? 'Edit Service' : 'New Service')
@section('content')
<div class="max-w-2xl">
    <form method="POST" action="{{ isset($service) ? route('admin.services.update', $service->id) : route('admin.services.store') }}" class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-6">
        @csrf
        @if(isset($service)) @method('PUT') @endif
        <div class="grid grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Name *</label>
                <input type="text" name="name" value="{{ old('name', $service->name ?? '') }}" required class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-[var(--color-primary)] focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)]">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Slug *</label>
                <input type="text" name="slug" value="{{ old('slug', $service->slug ?? '') }}" required class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-[var(--color-primary)] focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)]">
            </div>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Description *</label>
            <textarea name="description" rows="4" required class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-[var(--color-primary)] focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)]">{{ old('description', $service->description ?? '') }}</textarea>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Icon (SVG path)</label>
            <input type="text" name="icon" value="{{ old('icon', $service->icon ?? '') }}" class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-[var(--color-primary)] focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)]">
        </div>
        <div class="grid grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Feature 1</label>
                <input type="text" name="feature_1" value="{{ old('feature_1', $service->feature_1 ?? '') }}" class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-[var(--color-primary)] focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)]">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Feature 2</label>
                <input type="text" name="feature_2" value="{{ old('feature_2', $service->feature_2 ?? '') }}" class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-[var(--color-primary)] focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)]">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Feature 3</label>
                <input type="text" name="feature_3" value="{{ old('feature_3', $service->feature_3 ?? '') }}" class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-[var(--color-primary)] focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)]">
            </div>
        </div>
        <div class="flex gap-3">
            <button type="submit" class="px-6 py-2.5 bg-[var(--color-primary)] text-white rounded-lg hover:bg-[var(--color-primary-hover)] transition-colors text-sm font-medium">{{ isset($service) ? 'Update' : 'Create' }}</button>
            <a href="{{ route('admin.services.index') }}" class="px-6 py-2.5 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors text-sm font-medium">Cancel</a>
        </div>
    </form>
</div>
@endsection
