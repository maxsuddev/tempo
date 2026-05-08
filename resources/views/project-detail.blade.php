@extends('layouts.app')

@section('title', '- ' . $project->title)

@section('content')
<!-- Hero Section -->
<section class="relative bg-gradient-to-r from-[var(--color-bg-base)] to-[var(--color-bg-card)] overflow-hidden fade-in">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
        <div class="text-center">
            <nav class="text-sm text-[var(--color-text-muted)] mb-4">
                <a href="{{ route('home') }}" class="hover:text-[var(--color-primary)]">{{ __('messages.home') }}</a>
                <span class="mx-2">/</span>
                <a href="{{ route('portfolio') }}" class="hover:text-[var(--color-primary)]">{{ __('messages.portfolio') }}</a>
                <span class="mx-2">/</span>
                <span class="text-[var(--color-text-body)]">{{ $project->title }}</span>
            </nav>
            <h1 class="text-4xl tracking-tight font-extrabold text-[var(--color-text-heading)] sm:text-5xl md:text-6xl">
                {{ $project->title }}
            </h1>
            <div class="mt-4">
                @if($project->status === 'completed')
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-500 text-white">
                        {{ __('messages.portfolio_status_completed') }}
                    </span>
                @elseif($project->status === 'in_progress')
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-yellow-500 text-white">
                        {{ __('messages.portfolio_status_in_progress') }}
                    </span>
                @else
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-500 text-white">
                        {{ __('messages.portfolio_status_planning') }}
                    </span>
                @endif
            </div>
        </div>
    </div>
    <div class="absolute top-0 left-0 w-full h-full opacity-10">
        <div class="absolute top-10 left-10 w-72 h-72 bg-[var(--color-primary)] rounded-full mix-blend-multiply filter blur-xl"></div>
        <div class="absolute top-0 right-4 w-72 h-72 bg-[var(--color-primary-light)] rounded-full mix-blend-multiply filter blur-xl"></div>
    </div>
</section>

<!-- Project Details -->
<section class="py-16 bg-[var(--color-bg-base)]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
            <!-- Main Content -->
            <div class="lg:col-span-2">
                <!-- Project Image -->
                <div class="bg-[var(--color-bg-card)] rounded-2xl shadow-lg overflow-hidden mb-8">
                    @if($project->image)
                        <img src="{{ $project->image }}" alt="{{ $project->title }}" class="w-full h-auto object-cover">
                    @else
                        <div class="w-full h-64 bg-gradient-to-br from-[var(--color-primary)] to-[var(--color-primary-light)] flex items-center justify-center">
                            <svg class="h-24 w-24 text-white/60" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                        </div>
                    @endif
                </div>

                <!-- Description -->
                <div class="bg-[var(--color-bg-card)] rounded-2xl shadow-lg p-8">
                    <h2 class="text-2xl font-bold text-[var(--color-text-heading)]">
                        {{ __('messages.project_detail_overview') }}
                    </h2>
                    <p class="mt-4 text-lg text-[var(--color-text-body)] leading-relaxed">
                        {{ $project->description }}
                    </p>
                </div>

                <!-- Technologies -->
                @if(is_array($project->technologies) && count($project->technologies) > 0)
                    <div class="mt-8 bg-[var(--color-bg-card)] rounded-2xl shadow-lg p-8">
                        <h2 class="text-2xl font-bold text-[var(--color-text-heading)]">
                            {{ __('messages.project_detail_tech') }}
                        </h2>
                        <div class="mt-6 flex flex-wrap gap-3">
                            @foreach($project->technologies as $tech)
                                <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-medium bg-[var(--color-primary-light)] text-[var(--color-primary)]">
                                    {{ $tech }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <!-- Sidebar -->
            <div class="lg:col-span-1">
                <div class="bg-[var(--color-bg-card)] rounded-2xl shadow-lg p-6 sticky top-6">
                    <h3 class="text-lg font-semibold text-[var(--color-text-heading)]">
                        {{ __('messages.project_detail_info_title') }}
                    </h3>
                    <div class="mt-4 space-y-4">
                        <div>
                            <span class="text-sm text-[var(--color-text-muted)]">{{ __('messages.project_detail_status') }}</span>
                            <p class="text-[var(--color-text-body)] font-medium">
                                @if($project->status === 'completed')
                                    {{ __('messages.portfolio_status_completed') }}
                                @elseif($project->status === 'in_progress')
                                    {{ __('messages.portfolio_status_in_progress') }}
                                @else
                                    {{ __('messages.portfolio_status_planning') }}
                                @endif
                            </p>
                        </div>
                        @if(is_array($project->technologies) && count($project->technologies) > 0)
                            <div>
                                <span class="text-sm text-[var(--color-text-muted)]">{{ __('messages.project_detail_tech_used') }}</span>
                                <p class="text-[var(--color-text-body)] font-medium mt-1">
                                    {{ implode(', ', $project->technologies) }}
                                </p>
                            </div>
                        @endif
                    </div>
                    <a href="{{ route('contact') }}" class="mt-6 w-full flex items-center justify-center px-5 py-3 border border-transparent text-base font-medium rounded-md text-white bg-[var(--color-primary)] hover:bg-[var(--color-primary-hover)] transition-colors duration-300">
                        {{ __('messages.project_detail_cta_button') }}
                    </a>
                    <a href="{{ route('portfolio') }}" class="mt-3 w-full flex items-center justify-center px-5 py-3 border border-[var(--color-border)] text-base font-medium rounded-md text-[var(--color-text-body)] bg-[var(--color-bg-elevated)] hover:bg-[var(--color-bg-hover)] transition-colors duration-300">
                        {{ __('messages.project_detail_back') }}
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Related Projects -->
<section class="py-16 bg-[var(--color-bg-card)]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-3xl font-extrabold text-[var(--color-text-heading)] text-center">
            {{ __('messages.project_detail_related') }}
        </h2>
        <div class="mt-12 grid grid-cols-1 md:grid-cols-3 gap-8">
            @php
                $relatedProjects = \App\Models\Project::where('id', '!=', $project->id)->where('status', 'completed')->take(3)->get();
            @endphp
            @forelse($relatedProjects as $related)
                <a href="{{ route('portfolio.show', $related->slug) }}" class="group">
                    <div class="bg-[var(--color-bg-elevated)] rounded-2xl shadow-lg overflow-hidden hover:shadow-xl transition-all duration-300 border border-transparent hover:border-[var(--color-primary)] h-full">
                        <div class="h-40 overflow-hidden">
                            @if($related->image)
                                <img src="{{ $related->image }}" alt="{{ $related->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            @else
                                <div class="w-full h-full bg-gradient-to-br from-[var(--color-primary)] to-[var(--color-primary-light)] flex items-center justify-center">
                                    <svg class="h-12 w-12 text-white/60" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                    </svg>
                                </div>
                            @endif
                        </div>
                        <div class="p-5">
                            <h3 class="text-lg font-semibold text-[var(--color-text-heading)] group-hover:text-[var(--color-primary)] transition-colors duration-300">
                                {{ $related->title }}
                            </h3>
                            <p class="mt-2 text-sm text-[var(--color-text-body)] line-clamp-2">
                                {{ $related->description }}
                            </p>
                        </div>
                    </div>
                </a>
            @empty
                <p class="col-span-3 text-center text-[var(--color-text-muted)]">{{ __('messages.project_detail_no_related') }}</p>
            @endforelse
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="bg-[var(--color-primary)]">
    <div class="max-w-2xl mx-auto text-center py-16 px-4 sm:py-20 sm:px-6 lg:px-8">
        <h2 class="text-3xl font-extrabold text-white sm:text-4xl">
            {{ __('messages.project_detail_bottom_cta_title') }}
        </h2>
        <p class="mt-4 text-lg text-white/90">
            {{ __('messages.project_detail_bottom_cta_desc') }}
        </p>
        <a href="{{ route('contact') }}" class="mt-8 inline-flex items-center justify-center px-5 py-3 border border-transparent text-base font-medium rounded-md text-[var(--color-primary)] bg-white hover:bg-gray-50">
            {{ __('messages.project_detail_bottom_cta_button') }}
        </a>
    </div>
</section>
@endsection
