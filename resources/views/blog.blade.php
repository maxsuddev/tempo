@extends('layouts.app')

@section('title', '- ' . __('messages.blog'))

@section('content')
<!-- Hero Section -->
<section class="relative bg-gradient-to-r from-[var(--color-bg-base)] to-[var(--color-bg-card)] overflow-hidden fade-in">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
        <div class="text-center">
            <h1 class="text-4xl tracking-tight font-extrabold text-[var(--color-text-heading)] sm:text-5xl md:text-6xl">
                {{ __('messages.blog_hero_title') }}
            </h1>
            <p class="mt-4 max-w-2xl mx-auto text-xl text-[var(--color-text-body)]">
                {{ __('messages.blog_hero_subtitle') }}
            </p>
        </div>
    </div>
    <div class="absolute top-0 left-0 w-full h-full opacity-10">
        <div class="absolute top-10 left-10 w-72 h-72 bg-[var(--color-primary)] rounded-full mix-blend-multiply filter blur-xl"></div>
        <div class="absolute top-0 right-4 w-72 h-72 bg-[var(--color-primary-light)] rounded-full mix-blend-multiply filter blur-xl"></div>
    </div>
</section>

<!-- Blog Content -->
<section class="py-16 bg-[var(--color-bg-base)]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-12">
            <!-- Posts Grid -->
            <div class="lg:col-span-3">
                @if($posts->count() > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                        @foreach($posts as $post)
                            <a href="{{ route('blog.show', $post->slug) }}" class="group">
                                <div class="bg-[var(--color-bg-card)] rounded-2xl shadow-lg overflow-hidden hover:shadow-xl transition-all duration-300 border border-transparent hover:border-[var(--color-primary)] h-full flex flex-col">
                                    <!-- Post Image -->
                                    <div class="relative h-48 overflow-hidden">
                                        @if($post->image)
                                            <img src="{{ $post->image }}" alt="{{ $post->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                        @else
                                            <div class="w-full h-full bg-gradient-to-br from-[var(--color-primary)] to-[var(--color-primary-light)] flex items-center justify-center">
                                                <svg class="h-14 w-14 text-white/60" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                                                </svg>
                                            </div>
                                        @endif
                                    </div>
                                    <!-- Post Info -->
                                    <div class="p-6 flex-1 flex flex-col">
                                        <!-- Category -->
                                        @if($post->category)
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-[var(--color-primary-light)] text-[var(--color-primary)] w-fit">
                                                {{ $post->category->name }}
                                            </span>
                                        @endif
                                        <!-- Title -->
                                        <h3 class="mt-3 text-lg font-bold text-[var(--color-text-heading)] group-hover:text-[var(--color-primary)] transition-colors duration-300 line-clamp-2">
                                            {{ $post->title }}
                                        </h3>
                                        <!-- Excerpt -->
                                        <p class="mt-2 text-sm text-[var(--color-text-body)] line-clamp-3 flex-1">
                                            {{ Str::limit(strip_tags($post->content), 100) }}
                                        </p>
                                        <!-- Meta -->
                                        <div class="mt-4 flex items-center text-sm text-[var(--color-text-muted)]">
                                            <svg class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                            </svg>
                                            {{ $post->published_at ? $post->published_at->format('M d, Y') : $post->created_at->format('M d, Y') }}
                                        </div>
                                        <!-- Read More Link -->
                                        <div class="mt-3 flex items-center text-[var(--color-primary)] font-medium group-hover:translate-x-1 transition-transform duration-300">
                                            {{ __('messages.blog_read_more') }}
                                            <svg class="h-4 w-4 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                                            </svg>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>

                    <!-- Pagination -->
                    <div class="mt-12 flex justify-center">
                        {{ $posts->links() }}
                    </div>
                @else
                    <div class="text-center py-16">
                        <svg class="mx-auto h-16 w-16 text-[var(--color-text-muted)]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                        </svg>
                        <h3 class="mt-4 text-lg font-medium text-[var(--color-text-heading)]">{{ __('messages.blog_empty_title') }}</h3>
                        <p class="mt-2 text-[var(--color-text-body)]">{{ __('messages.blog_empty_desc') }}</p>
                    </div>
                @endif
            </div>

            <!-- Sidebar -->
            <div class="lg:col-span-1">
                <!-- Categories -->
                <div class="bg-[var(--color-bg-card)] rounded-2xl shadow-lg p-6 sticky top-6">
                    <h3 class="text-lg font-semibold text-[var(--color-text-heading)]">
                        {{ __('messages.blog_categories') }}
                    </h3>
                    @if($categories->count() > 0)
                        <ul class="mt-4 space-y-2">
                            @foreach($categories as $category)
                                <li>
                                    <a href="#" class="flex items-center justify-between py-2 px-3 rounded-lg text-[var(--color-text-body)] hover:bg-[var(--color-bg-elevated)] hover:text-[var(--color-primary)] transition-colors duration-200">
                                        <span class="text-sm font-medium">{{ $category->name }}</span>
                                        <span class="text-xs text-[var(--color-text-muted)] bg-[var(--color-bg-elevated)] px-2 py-1 rounded-full">{{ $category->blog_posts_count }}</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="mt-4 text-sm text-[var(--color-text-muted)]">{{ __('messages.blog_no_categories') }}</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="bg-[var(--color-primary)]">
    <div class="max-w-2xl mx-auto text-center py-16 px-4 sm:py-20 sm:px-6 lg:px-8">
        <h2 class="text-3xl font-extrabold text-white sm:text-4xl">
            {{ __('messages.blog_cta_title') }}
        </h2>
        <p class="mt-4 text-lg text-white/90">
            {{ __('messages.blog_cta_desc') }}
        </p>
        <a href="{{ route('contact') }}" class="mt-8 inline-flex items-center justify-center px-5 py-3 border border-transparent text-base font-medium rounded-md text-[var(--color-primary)] bg-white hover:bg-gray-50">
            {{ __('messages.blog_cta_button') }}
        </a>
    </div>
</section>
@endsection
