@extends('layouts.app')

@section('title', '- ' . __('messages.services'))

@section('content')
<!-- Hero Section -->
<section class="relative bg-gradient-to-r from-[var(--color-bg-base)] to-[var(--color-bg-card)] overflow-hidden fade-in">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
        <div class="text-center">
            <h1 class="text-4xl tracking-tight font-extrabold text-[var(--color-text-heading)] sm:text-5xl md:text-6xl">
                {{ __('messages.services_hero_title') }}
            </h1>
            <p class="mt-4 max-w-2xl mx-auto text-xl text-[var(--color-text-body)]">
                {{ __('messages.services_hero_subtitle') }}
            </p>
        </div>
    </div>
    <div class="absolute top-0 left-0 w-full h-full opacity-10">
        <div class="absolute top-10 left-10 w-72 h-72 bg-[var(--color-primary)] rounded-full mix-blend-multiply filter blur-xl"></div>
        <div class="absolute top-0 right-4 w-72 h-72 bg-[var(--color-primary-light)] rounded-full mix-blend-multiply filter blur-xl"></div>
    </div>
</section>

<!-- Services Grid -->
<section class="py-16 bg-[var(--color-bg-base)]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @if($services->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($services as $service)
                    <a href="{{ route('services.show', $service->slug) }}" class="group">
                        <div class="bg-[var(--color-bg-card)] rounded-2xl shadow-lg p-8 hover:shadow-xl transition-all duration-300 h-full border border-transparent hover:border-[var(--color-primary)]">
                            <div class="flex items-center justify-center h-16 w-16 rounded-xl bg-[var(--color-primary)] text-white mb-6 group-hover:scale-110 transition-transform duration-300">
                                @if($service->icon)
                                    <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $service->icon }}" />
                                    </svg>
                                @else
                                    <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                    </svg>
                                @endif
                            </div>
                            <h3 class="text-xl font-bold text-[var(--color-text-heading)] group-hover:text-[var(--color-primary)] transition-colors duration-300">
                                {{ $service->name }}
                            </h3>
                            <p class="mt-3 text-[var(--color-text-body)]">
                                {{ $service->description }}
                            </p>
                            @if($service->feature_1 || $service->feature_2 || $service->feature_3)
                                <ul class="mt-4 space-y-2">
                                    @if($service->feature_1)
                                        <li class="flex items-center text-sm text-[var(--color-text-muted)]">
                                            <svg class="h-4 w-4 mr-2 text-[var(--color-primary)]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                            </svg>
                                            {{ $service->feature_1 }}
                                        </li>
                                    @endif
                                    @if($service->feature_2)
                                        <li class="flex items-center text-sm text-[var(--color-text-muted)]">
                                            <svg class="h-4 w-4 mr-2 text-[var(--color-primary)]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                            </svg>
                                            {{ $service->feature_2 }}
                                        </li>
                                    @endif
                                    @if($service->feature_3)
                                        <li class="flex items-center text-sm text-[var(--color-text-muted)]">
                                            <svg class="h-4 w-4 mr-2 text-[var(--color-primary)]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                            </svg>
                                            {{ $service->feature_3 }}
                                        </li>
                                    @endif
                                </ul>
                            @endif
                            <div class="mt-6 flex items-center text-[var(--color-primary)] font-medium group-hover:translate-x-1 transition-transform duration-300">
                                {{ __('messages.services_card_link') }}
                                <svg class="h-4 w-4 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                                </svg>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        @else
            <div class="text-center py-16">
                <svg class="mx-auto h-16 w-16 text-[var(--color-text-muted)]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                </svg>
                <h3 class="mt-4 text-lg font-medium text-[var(--color-text-heading)]">{{ __('messages.services_empty_title') }}</h3>
                <p class="mt-2 text-[var(--color-text-body)]">{{ __('messages.services_empty_desc') }}</p>
            </div>
        @endif
    </div>
</section>

<!-- CTA Section -->
<section class="bg-[var(--color-primary)]">
    <div class="max-w-2xl mx-auto text-center py-16 px-4 sm:py-20 sm:px-6 lg:px-8">
        <h2 class="text-3xl font-extrabold text-white sm:text-4xl">
            {{ __('messages.services_cta_title') }}
        </h2>
        <p class="mt-4 text-lg text-white/90">
            {{ __('messages.services_cta_desc') }}
        </p>
        <a href="{{ route('contact') }}" class="mt-8 inline-flex items-center justify-center px-5 py-3 border border-transparent text-base font-medium rounded-md text-[var(--color-primary)] bg-white hover:bg-gray-50">
            {{ __('messages.services_cta_button') }}
        </a>
    </div>
</section>
@endsection
