@extends('layouts.app')

@section('title', '- ' . __('messages.portfolio'))

@section('content')
<!-- Hero Section -->
<section class="relative bg-gradient-to-r from-[var(--color-bg-base)] to-[var(--color-bg-card)] overflow-hidden fade-in">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
        <div class="text-center">
            <h1 class="text-4xl tracking-tight font-extrabold text-[var(--color-text-heading)] sm:text-5xl md:text-6xl">
                {{ __('messages.portfolio_hero_title') }}
            </h1>
            <p class="mt-4 max-w-2xl mx-auto text-xl text-[var(--color-text-body)]">
                {{ __('messages.portfolio_hero_subtitle') }}
            </p>
        </div>
    </div>
    <div class="absolute top-0 left-0 w-full h-full opacity-10">
        <div class="absolute top-10 left-10 w-72 h-72 bg-[var(--color-primary)] rounded-full mix-blend-multiply filter blur-xl"></div>
        <div class="absolute top-0 right-4 w-72 h-72 bg-[var(--color-primary-light)] rounded-full mix-blend-multiply filter blur-xl"></div>
    </div>
</section>

<!-- Projects Grid -->
<section class="py-16 bg-[var(--color-bg-base)]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @if($projects->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($projects as $project)
                    <a href="{{ route('portfolio.show', $project->slug) }}" class="group">
                        <div class="bg-[var(--color-bg-card)] rounded-2xl shadow-lg overflow-hidden hover:shadow-xl transition-all duration-300 border border-transparent hover:border-[var(--color-primary)] h-full flex flex-col">
                            <!-- Project Image -->
                            <div class="relative h-48 overflow-hidden">
                                @if($project->image)
                                    <img src="{{ $project->image }}" alt="{{ $project->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                @else
                                    <div class="w-full h-full bg-gradient-to-br from-[var(--color-primary)] to-[var(--color-primary-light)] flex items-center justify-center">
                                        <svg class="h-16 w-16 text-white/60" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                        </svg>
                                    </div>
                                @endif
                                <!-- Status Badge -->
                                <div class="absolute top-3 right-3">
                                    @if($project->status === 'completed')
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-green-500 text-white">
                                            {{ __('messages.portfolio_status_completed') }}
                                        </span>
                                    @elseif($project->status === 'in_progress')
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-yellow-500 text-white">
                                            {{ __('messages.portfolio_status_in_progress') }}
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-blue-500 text-white">
                                            {{ __('messages.portfolio_status_planning') }}
                                        </span>
                                    @endif
                                </div>
                            </div>
                            <!-- Project Info -->
                            <div class="p-6 flex-1 flex flex-col">
                                <h3 class="text-xl font-bold text-[var(--color-text-heading)] group-hover:text-[var(--color-primary)] transition-colors duration-300">
                                    {{ $project->title }}
                                </h3>
                                <p class="mt-2 text-sm text-[var(--color-text-body)] line-clamp-3 flex-1">
                                    {{ $project->description }}
                                </p>
                                <!-- Technologies -->
                                @if(is_array($project->technologies) && count($project->technologies) > 0)
                                    <div class="mt-4 flex flex-wrap gap-2">
                                        @foreach(array_slice($project->technologies, 0, 3) as $tech)
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-[var(--color-primary-light)] text-[var(--color-primary)]">
                                                {{ $tech }}
                                            </span>
                                        @endforeach
                                        @if(count($project->technologies) > 3)
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-[var(--color-bg-elevated)] text-[var(--color-text-muted)]">
                                                +{{ count($project->technologies) - 3 }}
                                            </span>
                                        @endif
                                    </div>
                                @endif
                                <!-- View Details Link -->
                                <div class="mt-4 flex items-center text-[var(--color-primary)] font-medium group-hover:translate-x-1 transition-transform duration-300">
                                    {{ __('messages.portfolio_view_details') }}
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
                {{ $projects->links() }}
            </div>
        @else
            <div class="text-center py-16">
                <svg class="mx-auto h-16 w-16 text-[var(--color-text-muted)]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                </svg>
                <h3 class="mt-4 text-lg font-medium text-[var(--color-text-heading)]">{{ __('messages.portfolio_empty_title') }}</h3>
                <p class="mt-2 text-[var(--color-text-body)]">{{ __('messages.portfolio_empty_desc') }}</p>
            </div>
        @endif
    </div>
</section>

<!-- CTA Section -->
<section class="bg-[var(--color-primary)]">
    <div class="max-w-2xl mx-auto text-center py-16 px-4 sm:py-20 sm:px-6 lg:px-8">
        <h2 class="text-3xl font-extrabold text-white sm:text-4xl">
            {{ __('messages.portfolio_cta_title') }}
        </h2>
        <p class="mt-4 text-lg text-white/90">
            {{ __('messages.portfolio_cta_desc') }}
        </p>
        <a href="{{ route('contact') }}" class="mt-8 inline-flex items-center justify-center px-5 py-3 border border-transparent text-base font-medium rounded-md text-[var(--color-primary)] bg-white hover:bg-gray-50">
            {{ __('messages.portfolio_cta_button') }}
        </a>
    </div>
</section>
@endsection
