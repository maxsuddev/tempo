@extends('layouts.app')

@section('title', '- ' . $service->name)

@section('content')
<!-- Hero Section -->
<section class="relative bg-gradient-to-r from-[var(--color-bg-base)] to-[var(--color-bg-card)] overflow-hidden fade-in">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
        <div class="text-center">
            <nav class="text-sm text-[var(--color-text-muted)] mb-4">
                <a href="{{ route('home') }}" class="hover:text-[var(--color-primary)]">{{ __('messages.home') }}</a>
                <span class="mx-2">/</span>
                <a href="{{ route('services') }}" class="hover:text-[var(--color-primary)]">{{ __('messages.services') }}</a>
                <span class="mx-2">/</span>
                <span class="text-[var(--color-text-body)]">{{ $service->name }}</span>
            </nav>
            <h1 class="text-4xl tracking-tight font-extrabold text-[var(--color-text-heading)] sm:text-5xl md:text-6xl">
                {{ $service->name }}
            </h1>
        </div>
    </div>
    <div class="absolute top-0 left-0 w-full h-full opacity-10">
        <div class="absolute top-10 left-10 w-72 h-72 bg-[var(--color-primary)] rounded-full mix-blend-multiply filter blur-xl"></div>
        <div class="absolute top-0 right-4 w-72 h-72 bg-[var(--color-primary-light)] rounded-full mix-blend-multiply filter blur-xl"></div>
    </div>
</section>

<!-- Service Details -->
<section class="py-16 bg-[var(--color-bg-base)]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
            <!-- Main Content -->
            <div class="lg:col-span-2">
                <div class="bg-[var(--color-bg-card)] rounded-2xl shadow-lg p-8">
                    <h2 class="text-2xl font-bold text-[var(--color-text-heading)]">
                        {{ __('messages.service_detail_overview') }}
                    </h2>
                    <p class="mt-4 text-lg text-[var(--color-text-body)] leading-relaxed">
                        {{ $service->description }}
                    </p>
                </div>

                <!-- Features -->
                @if($service->feature_1 || $service->feature_2 || $service->feature_3)
                    <div class="mt-8 bg-[var(--color-bg-card)] rounded-2xl shadow-lg p-8">
                        <h2 class="text-2xl font-bold text-[var(--color-text-heading)]">
                            {{ __('messages.service_detail_features') }}
                        </h2>
                        <ul class="mt-6 space-y-4">
                            @if($service->feature_1)
                                <li class="flex items-start">
                                    <div class="flex-shrink-0 flex items-center justify-center h-8 w-8 rounded-full bg-[var(--color-primary)] text-white">
                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                        </svg>
                                    </div>
                                    <span class="ml-4 text-lg text-[var(--color-text-body)]">{{ $service->feature_1 }}</span>
                                </li>
                            @endif
                            @if($service->feature_2)
                                <li class="flex items-start">
                                    <div class="flex-shrink-0 flex items-center justify-center h-8 w-8 rounded-full bg-[var(--color-primary)] text-white">
                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                        </svg>
                                    </div>
                                    <span class="ml-4 text-lg text-[var(--color-text-body)]">{{ $service->feature_2 }}</span>
                                </li>
                            @endif
                            @if($service->feature_3)
                                <li class="flex items-start">
                                    <div class="flex-shrink-0 flex items-center justify-center h-8 w-8 rounded-full bg-[var(--color-primary)] text-white">
                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                        </svg>
                                    </div>
                                    <span class="ml-4 text-lg text-[var(--color-text-body)]">{{ $service->feature_3 }}</span>
                                </li>
                            @endif
                        </ul>
                    </div>
                @endif
            </div>

            <!-- Sidebar -->
            <div class="lg:col-span-1">
                <div class="bg-[var(--color-bg-card)] rounded-2xl shadow-lg p-6 sticky top-6">
                    <h3 class="text-lg font-semibold text-[var(--color-text-heading)]">
                        {{ __('messages.service_detail_cta_title') }}
                    </h3>
                    <p class="mt-2 text-sm text-[var(--color-text-body)]">
                        {{ __('messages.service_detail_cta_desc') }}
                    </p>
                    <a href="{{ route('contact') }}" class="mt-6 w-full flex items-center justify-center px-5 py-3 border border-transparent text-base font-medium rounded-md text-white bg-[var(--color-primary)] hover:bg-[var(--color-primary-hover)] transition-colors duration-300">
                        {{ __('messages.service_detail_cta_button') }}
                    </a>
                    <a href="{{ route('services') }}" class="mt-3 w-full flex items-center justify-center px-5 py-3 border border-[var(--color-border)] text-base font-medium rounded-md text-[var(--color-text-body)] bg-[var(--color-bg-elevated)] hover:bg-[var(--color-bg-hover)] transition-colors duration-300">
                        {{ __('messages.service_detail_back') }}
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Related Services -->
<section class="py-16 bg-[var(--color-bg-card)]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-3xl font-extrabold text-[var(--color-text-heading)] text-center">
            {{ __('messages.service_detail_related') }}
        </h2>
        <div class="mt-12 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @php
                $relatedServices = \App\Models\Service::where('id', '!=', $service->id)->take(3)->get();
            @endphp
            @forelse($relatedServices as $related)
                <a href="{{ route('services.show', $related->slug) }}" class="group">
                    <div class="bg-[var(--color-bg-elevated)] rounded-2xl shadow-lg p-6 hover:shadow-xl transition-all duration-300 border border-transparent hover:border-[var(--color-primary)] h-full">
                        <div class="flex items-center justify-center h-12 w-12 rounded-xl bg-[var(--color-primary)] text-white mb-4 group-hover:scale-110 transition-transform duration-300">
                            @if($related->icon)
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $related->icon }}" />
                                </svg>
                            @else
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                            @endif
                        </div>
                        <h3 class="text-lg font-semibold text-[var(--color-text-heading)] group-hover:text-[var(--color-primary)] transition-colors duration-300">
                            {{ $related->name }}
                        </h3>
                        <p class="mt-2 text-sm text-[var(--color-text-body)] line-clamp-2">
                            {{ $related->description }}
                        </p>
                    </div>
                </a>
            @empty
                <p class="col-span-3 text-center text-[var(--color-text-muted)]">{{ __('messages.service_detail_no_related') }}</p>
            @endforelse
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="bg-[var(--color-primary)]">
    <div class="max-w-2xl mx-auto text-center py-16 px-4 sm:py-20 sm:px-6 lg:px-8">
        <h2 class="text-3xl font-extrabold text-white sm:text-4xl">
            {{ __('messages.service_detail_bottom_cta_title') }}
        </h2>
        <p class="mt-4 text-lg text-white/90">
            {{ __('messages.service_detail_bottom_cta_desc') }}
        </p>
        <a href="{{ route('contact') }}" class="mt-8 inline-flex items-center justify-center px-5 py-3 border border-transparent text-base font-medium rounded-md text-[var(--color-primary)] bg-white hover:bg-gray-50">
            {{ __('messages.service_detail_bottom_cta_button') }}
        </a>
    </div>
</section>
@endsection
