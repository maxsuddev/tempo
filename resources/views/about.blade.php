@extends('layouts.app')

@section('title', '- ' . __('messages.about'))

@section('content')
<!-- Hero Section -->
<section class="relative bg-gradient-to-r from-[var(--color-bg-base)] to-[var(--color-bg-card)] overflow-hidden fade-in">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
        <div class="text-center">
            <h1 class="text-4xl tracking-tight font-extrabold text-[var(--color-text-heading)] sm:text-5xl md:text-6xl">
                {{ __('messages.about_hero_title') }}
            </h1>
            <p class="mt-4 max-w-2xl mx-auto text-xl text-[var(--color-text-body)]">
                {{ __('messages.about_hero_subtitle') }}
            </p>
        </div>
    </div>
    <div class="absolute top-0 left-0 w-full h-full opacity-10">
        <div class="absolute top-10 left-10 w-72 h-72 bg-[var(--color-primary)] rounded-full mix-blend-multiply filter blur-xl"></div>
        <div class="absolute top-0 right-4 w-72 h-72 bg-[var(--color-primary-light)] rounded-full mix-blend-multiply filter blur-xl"></div>
    </div>
</section>

<!-- Company Story -->
<section class="py-16 bg-[var(--color-bg-base)]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div>
                <h2 class="text-3xl font-extrabold text-[var(--color-text-heading)]">
                    {{ __('messages.about_story_title') }}
                </h2>
                <p class="mt-4 text-lg text-[var(--color-text-body)]">
                    {{ __('messages.about_story_p1') }}
                </p>
                <p class="mt-4 text-lg text-[var(--color-text-body)]">
                    {{ __('messages.about_story_p2') }}
                </p>
                <p class="mt-4 text-lg text-[var(--color-text-body)]">
                    {{ __('messages.about_story_p3') }}
                </p>
            </div>
            <div class="relative">
                <div class="bg-gradient-to-br from-[var(--color-primary)] to-[var(--color-primary-light)] rounded-2xl h-80 flex items-center justify-center">
                    <svg class="h-32 w-32 text-white opacity-80" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Mission & Vision -->
<section class="py-16 bg-[var(--color-bg-card)]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="bg-[var(--color-bg-elevated)] rounded-2xl shadow-lg p-8 hover:shadow-xl transition-shadow duration-300">
                <div class="flex items-center justify-center h-14 w-14 rounded-full bg-[var(--color-primary)] text-white mb-6">
                    <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-[var(--color-text-heading)]">
                    {{ __('messages.about_mission_title') }}
                </h3>
                <p class="mt-4 text-lg text-[var(--color-text-body)]">
                    {{ __('messages.about_mission_desc') }}
                </p>
            </div>
            <div class="bg-[var(--color-bg-elevated)] rounded-2xl shadow-lg p-8 hover:shadow-xl transition-shadow duration-300">
                <div class="flex items-center justify-center h-14 w-14 rounded-full bg-[var(--color-primary)] text-white mb-6">
                    <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-[var(--color-text-heading)]">
                    {{ __('messages.about_vision_title') }}
                </h3>
                <p class="mt-4 text-lg text-[var(--color-text-body)]">
                    {{ __('messages.about_vision_desc') }}
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Statistics -->
<section class="py-16 bg-[var(--color-primary)]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-8 text-center text-white">
            <div>
                <div class="text-4xl md:text-5xl font-extrabold">
                    {{ __('messages.stat_years_value') }}
                </div>
                <div class="mt-2 text-lg text-white/80">
                    {{ __('messages.stat_years_label') }}
                </div>
            </div>
            <div>
                <div class="text-4xl md:text-5xl font-extrabold">
                    {{ __('messages.stat_projects_value') }}
                </div>
                <div class="mt-2 text-lg text-white/80">
                    {{ __('messages.stat_projects_label') }}
                </div>
            </div>
            <div>
                <div class="text-4xl md:text-5xl font-extrabold">
                    {{ __('messages.stat_clients_value') }}
                </div>
                <div class="mt-2 text-lg text-white/80">
                    {{ __('messages.stat_clients_label') }}
                </div>
            </div>
            <div>
                <div class="text-4xl md:text-5xl font-extrabold">
                    {{ __('messages.stat_team_value') }}
                </div>
                <div class="mt-2 text-lg text-white/80">
                    {{ __('messages.stat_team_label') }}
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Team Section -->
<section class="py-16 bg-[var(--color-bg-base)]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <h2 class="text-3xl font-extrabold text-[var(--color-text-heading)]">
                {{ __('messages.about_team_title') }}
            </h2>
            <p class="mt-4 text-lg text-[var(--color-text-body)]">
                {{ __('messages.about_team_subtitle') }}
            </p>
        </div>
        <div class="mt-12 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            <!-- Team Member 1 -->
            <div class="bg-[var(--color-bg-card)] rounded-2xl shadow-lg overflow-hidden hover:shadow-xl transition-shadow duration-300">
                <div class="h-48 bg-gradient-to-br from-[var(--color-primary)] to-[var(--color-primary-light)] flex items-center justify-center">
                    <svg class="h-20 w-20 text-white/60" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                    </svg>
                </div>
                <div class="p-6 text-center">
                    <h3 class="text-lg font-semibold text-[var(--color-text-heading)]">Aziz Karimov</h3>
                    <p class="mt-1 text-sm text-[var(--color-primary)]">{{ __('messages.about_role_ceo') }}</p>
                    <p class="mt-3 text-sm text-[var(--color-text-muted)]">
                        {{ __('messages.about_team_desc_1') }}
                    </p>
                </div>
            </div>
            <!-- Team Member 2 -->
            <div class="bg-[var(--color-bg-card)] rounded-2xl shadow-lg overflow-hidden hover:shadow-xl transition-shadow duration-300">
                <div class="h-48 bg-gradient-to-br from-[var(--color-primary)] to-[var(--color-primary-light)] flex items-center justify-center">
                    <svg class="h-20 w-20 text-white/60" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                    </svg>
                </div>
                <div class="p-6 text-center">
                    <h3 class="text-lg font-semibold text-[var(--color-text-heading)]">Dilshod Rahimov</h3>
                    <p class="mt-1 text-sm text-[var(--color-primary)]">{{ __('messages.about_role_lead') }}</p>
                    <p class="mt-3 text-sm text-[var(--color-text-muted)]">
                        {{ __('messages.about_team_desc_2') }}
                    </p>
                </div>
            </div>
            <!-- Team Member 3 -->
            <div class="bg-[var(--color-bg-card)] rounded-2xl shadow-lg overflow-hidden hover:shadow-xl transition-shadow duration-300">
                <div class="h-48 bg-gradient-to-br from-[var(--color-primary)] to-[var(--color-primary-light)] flex items-center justify-center">
                    <svg class="h-20 w-20 text-white/60" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                    </svg>
                </div>
                <div class="p-6 text-center">
                    <h3 class="text-lg font-semibold text-[var(--color-text-heading)]">Malika Tursunova</h3>
                    <p class="mt-1 text-sm text-[var(--color-primary)]">{{ __('messages.about_role_designer') }}</p>
                    <p class="mt-3 text-sm text-[var(--color-text-muted)]">
                        {{ __('messages.about_team_desc_3') }}
                    </p>
                </div>
            </div>
            <!-- Team Member 4 -->
            <div class="bg-[var(--color-bg-card)] rounded-2xl shadow-lg overflow-hidden hover:shadow-xl transition-shadow duration-300">
                <div class="h-48 bg-gradient-to-br from-[var(--color-primary)] to-[var(--color-primary-light)] flex items-center justify-center">
                    <svg class="h-20 w-20 text-white/60" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                    </svg>
                </div>
                <div class="p-6 text-center">
                    <h3 class="text-lg font-semibold text-[var(--color-text-heading)]">Sardor Aliyev</h3>
                    <p class="mt-1 text-sm text-[var(--color-primary)]">{{ __('messages.about_role_devops') }}</p>
                    <p class="mt-3 text-sm text-[var(--color-text-muted)]">
                        {{ __('messages.about_team_desc_4') }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Values Section -->
<section class="py-16 bg-[var(--color-bg-card)]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <h2 class="text-3xl font-extrabold text-[var(--color-text-heading)]">
                {{ __('messages.about_values_title') }}
            </h2>
        </div>
        <div class="mt-12 grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="text-center">
                <div class="flex items-center justify-center h-12 w-12 rounded-full bg-[var(--color-primary)] text-white mx-auto">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <h3 class="mt-4 text-lg font-semibold text-[var(--color-text-heading)]">
                    {{ __('messages.about_value_1_title') }}
                </h3>
                <p class="mt-2 text-[var(--color-text-body)]">
                    {{ __('messages.about_value_1_desc') }}
                </p>
            </div>
            <div class="text-center">
                <div class="flex items-center justify-center h-12 w-12 rounded-full bg-[var(--color-primary)] text-white mx-auto">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a4 4 0 11-8 0 4 4 0 018 0zM7 10a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                </div>
                <h3 class="mt-4 text-lg font-semibold text-[var(--color-text-heading)]">
                    {{ __('messages.about_value_2_title') }}
                </h3>
                <p class="mt-2 text-[var(--color-text-body)]">
                    {{ __('messages.about_value_2_desc') }}
                </p>
            </div>
            <div class="text-center">
                <div class="flex items-center justify-center h-12 w-12 rounded-full bg-[var(--color-primary)] text-white mx-auto">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
                    </svg>
                </div>
                <h3 class="mt-4 text-lg font-semibold text-[var(--color-text-heading)]">
                    {{ __('messages.about_value_3_title') }}
                </h3>
                <p class="mt-2 text-[var(--color-text-body)]">
                    {{ __('messages.about_value_3_desc') }}
                </p>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="bg-[var(--color-primary)]">
    <div class="max-w-2xl mx-auto text-center py-16 px-4 sm:py-20 sm:px-6 lg:px-8">
        <h2 class="text-3xl font-extrabold text-white sm:text-4xl">
            {{ __('messages.about_cta_title') }}
        </h2>
        <p class="mt-4 text-lg text-white/90">
            {{ __('messages.about_cta_desc') }}
        </p>
        <a href="{{ route('contact') }}" class="mt-8 inline-flex items-center justify-center px-5 py-3 border border-transparent text-base font-medium rounded-md text-[var(--color-primary)] bg-white hover:bg-gray-50">
            {{ __('messages.about_cta_button') }}
        </a>
    </div>
</section>
@endsection
