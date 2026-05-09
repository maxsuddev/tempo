@extends('layouts.app')

@section('title', '- Page Not Found')

@section('content')
<section class="min-h-[60vh] flex items-center justify-center bg-[var(--color-bg-base)] fade-in">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <div class="text-9xl font-extrabold text-[var(--color-primary)] opacity-30">404</div>
        <h1 class="mt-4 text-4xl font-bold text-[var(--color-text-heading)]">
            {{ __('messages.error_404_title') }}
        </h1>
        <p class="mt-4 text-lg text-[var(--color-text-body)]">
            {{ __('messages.error_404_desc') }}
        </p>
        <div class="mt-8 flex items-center justify-center gap-4">
            <a href="{{ route('home') }}" class="px-6 py-3 border border-transparent text-base font-medium rounded-md text-white bg-[var(--color-primary)] hover:bg-[var(--color-primary-hover)] transition-colors duration-300">
                {{ __('messages.error_404_home') }}
            </a>
            <a href="{{ route('contact') }}" class="px-6 py-3 border border-[var(--color-border)] text-base font-medium rounded-md text-[var(--color-text-body)] bg-[var(--color-bg-card)] hover:bg-[var(--color-bg-hover)] transition-colors duration-300">
                {{ __('messages.error_404_contact') }}
            </a>
        </div>
    </div>
</section>
@endsection
