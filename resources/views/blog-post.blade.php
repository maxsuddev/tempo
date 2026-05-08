@extends('layouts.app')

@section('title', '- ' . $post->title)

@section('content')
<!-- Hero Section -->
<section class="relative bg-gradient-to-r from-[var(--color-bg-base)] to-[var(--color-bg-card)] overflow-hidden fade-in">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
        <div class="text-center">
            <nav class="text-sm text-[var(--color-text-muted)] mb-4">
                <a href="{{ route('home') }}" class="hover:text-[var(--color-primary)]">{{ __('messages.home') }}</a>
                <span class="mx-2">/</span>
                <a href="{{ route('blog') }}" class="hover:text-[var(--color-primary)]">{{ __('messages.blog') }}</a>
                <span class="mx-2">/</span>
                <span class="text-[var(--color-text-body)]">{{ Str::limit($post->title, 40) }}</span>
            </nav>
            @if($post->category)
                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-[var(--color-primary-light)] text-[var(--color-primary)]">
                    {{ $post->category->name }}
                </span>
            @endif
            <h1 class="mt-4 text-4xl tracking-tight font-extrabold text-[var(--color-text-heading)] sm:text-5xl md:text-6xl">
                {{ $post->title }}
            </h1>
            <div class="mt-6 flex items-center justify-center text-sm text-[var(--color-text-muted)] space-x-4">
                @if($post->user)
                    <div class="flex items-center">
                        <svg class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        {{ $post->user->name }}
                    </div>
                @endif
                <div class="flex items-center">
                    <svg class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    {{ $post->published_at ? $post->published_at->format('M d, Y') : $post->created_at->format('M d, Y') }}
                </div>
            </div>
        </div>
    </div>
    <div class="absolute top-0 left-0 w-full h-full opacity-10">
        <div class="absolute top-10 left-10 w-72 h-72 bg-[var(--color-primary)] rounded-full mix-blend-multiply filter blur-xl"></div>
        <div class="absolute top-0 right-4 w-72 h-72 bg-[var(--color-primary-light)] rounded-full mix-blend-multiply filter blur-xl"></div>
    </div>
</section>

<!-- Post Content -->
<section class="py-16 bg-[var(--color-bg-base)]">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Featured Image -->
        <div class="bg-[var(--color-bg-card)] rounded-2xl shadow-lg overflow-hidden mb-10">
            @if($post->image)
                <img src="{{ $post->image }}" alt="{{ $post->title }}" class="w-full h-auto object-cover">
            @else
                <div class="w-full h-64 bg-gradient-to-br from-[var(--color-primary)] to-[var(--color-primary-light)] flex items-center justify-center">
                    <svg class="h-20 w-20 text-white/60" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                    </svg>
                </div>
            @endif
        </div>

        <!-- Article Body -->
        <article class="bg-[var(--color-bg-card)] rounded-2xl shadow-lg p-8 md:p-12">
            <div class="prose prose-lg max-w-none text-[var(--color-text-body)]">
                {!! nl2br(e($post->content)) !!}
            </div>
        </article>

        <!-- Author Card -->
        @if($post->user)
            <div class="mt-10 bg-[var(--color-bg-card)] rounded-2xl shadow-lg p-8">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="h-14 w-14 rounded-full bg-[var(--color-primary)] flex items-center justify-center text-white text-xl font-bold">
                            {{ strtoupper(substr($post->user->name, 0, 1)) }}
                        </div>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-lg font-semibold text-[var(--color-text-heading)]">{{ $post->user->name }}</h3>
                        <p class="text-sm text-[var(--color-text-muted)]">{{ __('messages.blog_post_author') }}</p>
                    </div>
                </div>
            </div>
        @endif
    </div>
</section>

<!-- Related Posts -->
<section class="py-16 bg-[var(--color-bg-card)]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-3xl font-extrabold text-[var(--color-text-heading)] text-center">
            {{ __('messages.blog_post_related') }}
        </h2>
        <div class="mt-12 grid grid-cols-1 md:grid-cols-3 gap-8">
            @php
                $relatedPosts = \App\Models\BlogPost::where('id', '!=', $post->id)
                    ->where('status', 'published')
                    ->when($post->category_id, function ($query) use ($post) {
                        $query->where('category_id', $post->category_id);
                    })
                    ->latest()
                    ->take(3)
                    ->get();
            @endphp
            @forelse($relatedPosts as $related)
                <a href="{{ route('blog.show', $related->slug) }}" class="group">
                    <div class="bg-[var(--color-bg-elevated)] rounded-2xl shadow-lg overflow-hidden hover:shadow-xl transition-all duration-300 border border-transparent hover:border-[var(--color-primary)] h-full">
                        <div class="h-40 overflow-hidden">
                            @if($related->image)
                                <img src="{{ $related->image }}" alt="{{ $related->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            @else
                                <div class="w-full h-full bg-gradient-to-br from-[var(--color-primary)] to-[var(--color-primary-light)] flex items-center justify-center">
                                    <svg class="h-12 w-12 text-white/60" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                                    </svg>
                                </div>
                            @endif
                        </div>
                        <div class="p-5">
                            <h3 class="text-lg font-semibold text-[var(--color-text-heading)] group-hover:text-[var(--color-primary)] transition-colors duration-300 line-clamp-2">
                                {{ $related->title }}
                            </h3>
                            <p class="mt-2 text-sm text-[var(--color-text-muted)]">
                                {{ $related->published_at ? $related->published_at->format('M d, Y') : $related->created_at->format('M d, Y') }}
                            </p>
                        </div>
                    </div>
                </a>
            @empty
                <p class="col-span-3 text-center text-[var(--color-text-muted)]">{{ __('messages.blog_post_no_related') }}</p>
            @endforelse
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="bg-[var(--color-primary)]">
    <div class="max-w-2xl mx-auto text-center py-16 px-4 sm:py-20 sm:px-6 lg:px-8">
        <h2 class="text-3xl font-extrabold text-white sm:text-4xl">
            {{ __('messages.blog_post_cta_title') }}
        </h2>
        <p class="mt-4 text-lg text-white/90">
            {{ __('messages.blog_post_cta_desc') }}
        </p>
        <a href="{{ route('blog') }}" class="mt-8 inline-flex items-center justify-center px-5 py-3 border border-transparent text-base font-medium rounded-md text-[var(--color-primary)] bg-white hover:bg-gray-50 mr-3">
            {{ __('messages.blog_post_cta_back') }}
        </a>
        <a href="{{ route('contact') }}" class="mt-8 inline-flex items-center justify-center px-5 py-3 border border-white text-base font-medium rounded-md text-white hover:bg-white hover:text-[var(--color-primary)] transition-colors duration-300">
            {{ __('messages.blog_post_cta_button') }}
        </a>
    </div>
</section>
@endsection
