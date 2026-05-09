@extends('layouts.app')

@section('title', __('messages.hero_title') . ' - ' . __('messages.hero_subtitle'))

@section('content')
<!-- Hero Section -->
<section class="relative bg-gradient-to-r from-[var(--color-bg-base)] to-[var(--color-bg-card)] overflow-hidden fade-in">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24">
        <div class="text-center">
            <h1 class="text-4xl tracking-tight font-extrabold text-[var(--color-text-heading)] sm:text-5xl md:text-6xl">
                <span class="block">{{ __('messages.hero_title') }}</span>
                <span class="block text-[var(--color-primary)]">{{ __('messages.hero_subtitle') }}</span>
            </h1>
            <p class="mt-3 max-w-md mx-auto text-base text-[var(--color-text-body)] sm:text-lg md:mt-5 md:text-xl md:max-w-3xl">
                {{ __('messages.hero_description') }}
            </p>
            <div class="mt-5 max-w-md mx-auto sm:flex sm:justify-center md:mt-8">
                <div class="rounded-md shadow">
                    <a href="{{ route('contact') }}" class="w-full flex items-center justify-center px-8 py-3 border border-transparent text-base font-medium rounded-md text-white bg-[var(--color-primary)] hover:bg-[var(--color-primary-hover)] md:py-4 md:text-lg md:px-10">
                        {{ __('messages.hero_get_started') }}
                    </a>
                </div>
                <div class="mt-3 rounded-md shadow sm:mt-0 sm:ml-3">
                    <a href="{{ route('services') }}" class="w-full flex items-center justify-center px-8 py-3 border border-[var(--color-border)] text-base font-medium rounded-md text-[var(--color-text-body)] bg-[var(--color-bg-card)] hover:bg-[var(--color-bg-hover)] md:py-4 md:text-lg md:px-10">
                        {{ __('messages.hero_our_services') }}
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Background decoration -->
    <div class="absolute top-0 left-0 w-full h-full opacity-10">
        <div class="absolute top-10 left-10 w-72 h-72 bg-[var(--color-primary)] rounded-full mix-blend-multiply filter blur-xl"></div>
        <div class="absolute top-0 right-4 w-72 h-72 bg-[var(--color-primary-light)] rounded-full mix-blend-multiply filter blur-xl"></div>
        <div class="absolute -bottom-8 left-20 w-72 h-72 bg-[var(--color-primary)] rounded-full mix-blend-multiply filter blur-xl"></div>
    </div>
</section>

<!-- Services Preview -->
<section class="py-16 bg-[var(--color-bg-card)] fade-in">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="lg:text-center">
            <h2 class="text-base text-[var(--color-primary)] font-semibold tracking-wide uppercase">{{ __('messages.services_title') }}</h2>
            <p class="mt-2 text-3xl leading-8 font-extrabold tracking-tight text-[var(--color-text-heading)] sm:text-4xl">
                {{ __('messages.services_subtitle') }}
            </p>
            <p class="mt-4 max-w-2xl text-xl text-[var(--color-text-body)] lg:mx-auto">
                {{ __('messages.services_description') }}
            </p>
        </div>

        <div class="mt-16">
            <div class="grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-3">
                @forelse($services as $service)
                    <div class="bg-[var(--color-bg-elevated)] rounded-lg shadow-lg p-6 hover:shadow-xl transition-shadow duration-300">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="flex items-center justify-center h-12 w-12 rounded-md bg-[var(--color-primary)] text-white">
                                    @if($service->icon)
                                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $service->icon }}" />
                                        </svg>
                                    @else
                                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                        </svg>
                                    @endif
                                </div>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-lg font-medium text-[var(--color-text-heading)]">{{ $service->name }}</h3>
                                <p class="mt-2 text-sm text-[var(--color-text-muted)]">
                                    {{ $service->description }}
                                </p>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-3 text-center py-8 text-[var(--color-text-muted)]">
                        {{ __('messages.services_empty_title') }}
                    </div>
                @endforelse
            </div>

            <div class="mt-10 text-center">
                <a href="{{ route('services') }}" class="text-[var(--color-primary)] hover:text-[var(--color-primary-hover)] font-medium">
                    {{ __('messages.view_all_services') }}
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Portfolio Preview -->
<section class="py-16 bg-[var(--color-bg-base)]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="lg:text-center">
            <h2 class="text-base text-[var(--color-primary)] font-semibold tracking-wide uppercase">{{ __('messages.our_work') }}</h2>
            <p class="mt-2 text-3xl leading-8 font-extrabold tracking-tight text-[var(--color-text-heading)] sm:text-4xl">
                {{ __('messages.recent_projects') }}
            </p>
        </div>

        <div class="mt-16 grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-3">
            @forelse($projects as $project)
                <a href="{{ route('portfolio.show', $project->slug) }}" class="group">
                    <div class="bg-[var(--color-bg-card)] rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition-shadow duration-300">
                        <div class="h-48 bg-gradient-to-r from-[var(--color-primary)] to-[var(--color-primary-light)] flex items-center justify-center">
                            @if($project->image)
                                <img src="{{ $project->image }}" alt="{{ $project->title }}" class="w-full h-full object-cover">
                            @else
                                <svg class="h-16 w-16 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                            @endif
                        </div>
                        <div class="p-6">
                            <h3 class="text-lg font-medium text-[var(--color-text-heading)]">{{ $project->title }}</h3>
                            <p class="mt-2 text-sm text-[var(--color-text-muted)]">
                                {{ Str::limit($project->description, 100) }}
                            </p>
                            @if(is_array($project->technologies) && count($project->technologies) > 0)
                                <div class="mt-4 flex flex-wrap gap-2">
                                    @foreach(array_slice($project->technologies, 0, 3) as $tech)
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-[var(--color-primary-light)] text-[var(--color-primary)]">
                                            {{ $tech }}
                                        </span>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>
                </a>
            @empty
                <div class="col-span-3 text-center py-8 text-[var(--color-text-muted)]">
                    {{ __('messages.portfolio_empty_title') }}
                </div>
            @endforelse
        </div>

        <div class="mt-10 text-center">
            <a href="{{ route('portfolio') }}" class="text-[var(--color-primary)] hover:text-[var(--color-primary-hover)] font-medium">
                {{ __('messages.view_all_projects') }}
            </a>
        </div>
    </div>
</section>

<!-- Blog Preview -->
<section class="py-16 bg-[var(--color-bg-card)] fade-in">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="lg:text-center">
            <h2 class="text-base text-[var(--color-primary)] font-semibold tracking-wide uppercase">{{ __('messages.blog_hero_title') }}</h2>
            <p class="mt-2 text-3xl leading-8 font-extrabold tracking-tight text-[var(--color-text-heading)] sm:text-4xl">
                {{ __('messages.recent_posts') }}
            </p>
        </div>
        <div class="mt-16 grid grid-cols-1 md:grid-cols-3 gap-8">
            @forelse($recentPosts as $post)
                <a href="{{ route('blog.show', $post->slug) }}" class="group">
                    <div class="bg-[var(--color-bg-elevated)] rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition-shadow duration-300 h-full">
                        <div class="h-40 bg-gradient-to-r from-[var(--color-primary)] to-[var(--color-primary-light)] flex items-center justify-center">
                            @if($post->image)
                                <img src="{{ $post->image }}" alt="{{ $post->title }}" class="w-full h-full object-cover">
                            @else
                                <svg class="h-12 w-12 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                                </svg>
                            @endif
                        </div>
                        <div class="p-5">
                            @if($post->category)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-[var(--color-primary-light)] text-[var(--color-primary)]">
                                    {{ $post->category->name }}
                                </span>
                            @endif
                            <h3 class="mt-2 text-lg font-semibold text-[var(--color-text-heading)] group-hover:text-[var(--color-primary)] transition-colors line-clamp-2">
                                {{ $post->title }}
                            </h3>
                            <p class="mt-2 text-sm text-[var(--color-text-muted)]">
                                {{ $post->published_at ? $post->published_at->format('M d, Y') : $post->created_at->format('M d, Y') }}
                            </p>
                        </div>
                    </div>
                </a>
            @empty
                <div class="col-span-3 text-center py-8 text-[var(--color-text-muted)]">
                    {{ __('messages.blog_empty_title') }}
                </div>
            @endforelse
        </div>
        <div class="mt-10 text-center">
            <a href="{{ route('blog') }}" class="text-[var(--color-primary)] hover:text-[var(--color-primary-hover)] font-medium">
                {{ __('messages.view_all_articles') }}
            </a>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="bg-[var(--color-primary)]">
    <div class="max-w-2xl mx-auto text-center py-16 px-4 sm:py-20 sm:px-6 lg:px-8">
        <h2 class="text-3xl font-extrabold text-white sm:text-4xl">
            <span class="block">{{ __('messages.cta_title_1') }}</span>
            <span class="block">{{ __('messages.cta_title_2') }}</span>
        </h2>
        <p class="mt-4 text-lg leading-6 text-[var(--color-primary-light)]">
            {{ __('messages.cta_description') }}
        </p>
        <a href="{{ route('contact') }}" class="mt-8 w-full inline-flex items-center justify-center px-5 py-3 border border-transparent text-base font-medium rounded-md text-[var(--color-primary)] bg-white hover:bg-gray-50 sm:w-auto">
            {{ __('messages.cta_button') }}
        </a>
    </div>
</section>
@endsection