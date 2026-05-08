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
                <!-- Service Card 1 -->
                <div class="bg-[var(--color-bg-elevated)] rounded-lg shadow-lg p-6 hover:shadow-xl transition-shadow duration-300">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="flex items-center justify-center h-12 w-12 rounded-md bg-[var(--color-primary)] text-white">
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" />
                                </svg>
                            </div>
                        </div>
                        <div class="ml-4">
                            <h3 class="text-lg font-medium text-[var(--color-text-heading)]">{{ __('messages.web_development') }}</h3>
                            <p class="mt-2 text-sm text-[var(--color-text-muted)]">
                                {{ __('messages.web_development_desc') }}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Service Card 2 -->
                <div class="bg-[var(--color-bg-elevated)] rounded-lg shadow-lg p-6 hover:shadow-xl transition-shadow duration-300">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="flex items-center justify-center h-12 w-12 rounded-md bg-[var(--color-primary)] text-white">
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z" />
                                </svg>
                            </div>
                        </div>
                        <div class="ml-4">
                            <h3 class="text-lg font-medium text-[var(--color-text-heading)]">{{ __('messages.mobile_apps') }}</h3>
                            <p class="mt-2 text-sm text-[var(--color-text-muted)]">
                                {{ __('messages.mobile_apps_desc') }}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Service Card 3 -->
                <div class="bg-[var(--color-bg-elevated)] rounded-lg shadow-lg p-6 hover:shadow-xl transition-shadow duration-300">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="flex items-center justify-center h-12 w-12 rounded-md bg-[var(--color-primary)] text-white">
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zM21 5a2 2 0 00-2-2h-4a2 2 0 00-2 2v12a4 4 0 004 4h4a2 2 0 002-2V5z" />
                                </svg>
                            </div>
                        </div>
                        <div class="ml-4">
                            <h3 class="text-lg font-medium text-[var(--color-text-heading)]">{{ __('messages.ui_ux_design') }}</h3>
                            <p class="mt-2 text-sm text-[var(--color-text-muted)]">
                                {{ __('messages.ui_ux_design_desc') }}
                            </p>
                        </div>
                    </div>
                </div>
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
            <!-- Project Card 1 -->
            <div class="bg-[var(--color-bg-card)] rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition-shadow duration-300">
                <div class="h-48 bg-gradient-to-r from-[var(--color-primary)] to-[var(--color-primary-light)] flex items-center justify-center">
                    <svg class="h-16 w-16 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" />
                    </svg>
                </div>
                <div class="p-6">
                    <h3 class="text-lg font-medium text-[var(--color-text-heading)]">E-Commerce Platform</h3>
                    <p class="mt-2 text-sm text-[var(--color-text-muted)]">
                        Full-stack e-commerce solution with payment integration and admin dashboard.
                    </p>
                    <div class="mt-4 flex flex-wrap gap-2">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-[var(--color-primary-light)] text-[var(--color-primary)]">
                            Laravel
                        </span>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-[var(--color-primary-light)] text-[var(--color-primary)]">
                            Vue.js
                        </span>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-[var(--color-primary-light)] text-[var(--color-primary)]">
                            Stripe
                        </span>
                    </div>
                </div>
            </div>

            <!-- Project Card 2 -->
            <div class="bg-[var(--color-bg-card)] rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition-shadow duration-300">
                <div class="h-48 bg-gradient-to-r from-[var(--color-primary)] to-[var(--color-primary-light)] flex items-center justify-center">
                    <svg class="h-16 w-16 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z" />
                    </svg>
                </div>
                <div class="p-6">
                    <h3 class="text-lg font-medium text-[var(--color-text-heading)]">Mobile Banking App</h3>
                    <p class="mt-2 text-sm text-[var(--color-text-muted)]">
                        Secure mobile banking application with biometric authentication.
                    </p>
                    <div class="mt-4 flex flex-wrap gap-2">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-[var(--color-primary-light)] text-[var(--color-primary)]">
                            React Native
                        </span>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-[var(--color-primary-light)] text-[var(--color-primary)]">
                            Node.js
                        </span>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-[var(--color-primary-light)] text-[var(--color-primary)]">
                            MongoDB
                        </span>
                    </div>
                </div>
            </div>

            <!-- Project Card 3 -->
            <div class="bg-[var(--color-bg-card)] rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition-shadow duration-300">
                <div class="h-48 bg-gradient-to-r from-[var(--color-primary)] to-[var(--color-primary-light)] flex items-center justify-center">
                    <svg class="h-16 w-16 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                </div>
                <div class="p-6">
                    <h3 class="text-lg font-medium text-[var(--color-text-heading)]">SaaS Dashboard</h3>
                    <p class="mt-2 text-sm text-[var(--color-text-muted)]">
                        Comprehensive SaaS platform with analytics and user management.
                    </p>
                    <div class="mt-4 flex flex-wrap gap-2">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-[var(--color-primary-light)] text-[var(--color-primary)]">
                            Next.js
                        </span>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-[var(--color-primary-light)] text-[var(--color-primary)]">
                            TypeScript
                        </span>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-[var(--color-primary-light)] text-[var(--color-primary)]">
                            PostgreSQL
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-10 text-center">
            <a href="{{ route('portfolio') }}" class="text-[var(--color-primary)] hover:text-[var(--color-primary-hover)] font-medium">
                {{ __('messages.view_all_projects') }}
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