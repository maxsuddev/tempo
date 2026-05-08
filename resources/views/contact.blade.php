@extends('layouts.app')

@section('title', '- ' . __('messages.contact'))

@section('content')
<!-- Hero Section -->
<section class="relative bg-gradient-to-r from-[var(--color-bg-base)] to-[var(--color-bg-card)] overflow-hidden fade-in">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
        <div class="text-center">
            <h1 class="text-4xl tracking-tight font-extrabold text-[var(--color-text-heading)] sm:text-5xl md:text-6xl">
                {{ __('messages.contact_hero_title') }}
            </h1>
            <p class="mt-4 max-w-2xl mx-auto text-xl text-[var(--color-text-body)]">
                {{ __('messages.contact_hero_subtitle') }}
            </p>
        </div>
    </div>
    <div class="absolute top-0 left-0 w-full h-full opacity-10">
        <div class="absolute top-10 left-10 w-72 h-72 bg-[var(--color-primary)] rounded-full mix-blend-multiply filter blur-xl"></div>
        <div class="absolute top-0 right-4 w-72 h-72 bg-[var(--color-primary-light)] rounded-full mix-blend-multiply filter blur-xl"></div>
    </div>
</section>

<!-- Contact Content -->
<section class="py-16 bg-[var(--color-bg-base)]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
            <!-- Contact Form -->
            <div class="lg:col-span-2">
                <div class="bg-[var(--color-bg-card)] rounded-2xl shadow-lg p-8">
                    <h2 class="text-2xl font-bold text-[var(--color-text-heading)] mb-6">
                        {{ __('messages.contact_form_title') }}
                    </h2>

                    <!-- Success Message -->
                    @if(session('success'))
                        <div class="mb-6 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg">
                            {{ session('success') }}
                        </div>
                    @endif

                    <!-- Error Messages -->
                    @if($errors->any())
                        <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg">
                            <ul class="list-disc list-inside">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('contact.submit') }}" method="POST" class="space-y-6">
                        @csrf

                        <!-- Name -->
                        <div>
                            <label for="name" class="block text-sm font-medium text-[var(--color-text-heading)]">
                                {{ __('messages.contact_form_name') }} *
                            </label>
                            <input type="text" name="name" id="name" value="{{ old('name') }}" required
                                class="mt-1 block w-full rounded-lg border border-[var(--color-border)] bg-[var(--color-bg-elevated)] px-4 py-3 text-[var(--color-text-body)] focus:border-[var(--color-primary)] focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)] transition-colors duration-200"
                                placeholder="{{ __('messages.contact_form_name_placeholder') }}">
                        </div>

                        <!-- Email & Phone -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="email" class="block text-sm font-medium text-[var(--color-text-heading)]">
                                    {{ __('messages.contact_form_email') }} *
                                </label>
                                <input type="email" name="email" id="email" value="{{ old('email') }}" required
                                    class="mt-1 block w-full rounded-lg border border-[var(--color-border)] bg-[var(--color-bg-elevated)] px-4 py-3 text-[var(--color-text-body)] focus:border-[var(--color-primary)] focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)] transition-colors duration-200"
                                    placeholder="{{ __('messages.contact_form_email_placeholder') }}">
                            </div>
                            <div>
                                <label for="phone" class="block text-sm font-medium text-[var(--color-text-heading)]">
                                    {{ __('messages.contact_form_phone') }}
                                </label>
                                <input type="tel" name="phone" id="phone" value="{{ old('phone') }}"
                                    class="mt-1 block w-full rounded-lg border border-[var(--color-border)] bg-[var(--color-bg-elevated)] px-4 py-3 text-[var(--color-text-body)] focus:border-[var(--color-primary)] focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)] transition-colors duration-200"
                                    placeholder="{{ __('messages.contact_form_phone_placeholder') }}">
                            </div>
                        </div>

                        <!-- Subject -->
                        <div>
                            <label for="subject" class="block text-sm font-medium text-[var(--color-text-heading)]">
                                {{ __('messages.contact_form_subject') }} *
                            </label>
                            <input type="text" name="subject" id="subject" value="{{ old('subject') }}" required
                                class="mt-1 block w-full rounded-lg border border-[var(--color-border)] bg-[var(--color-bg-elevated)] px-4 py-3 text-[var(--color-text-body)] focus:border-[var(--color-primary)] focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)] transition-colors duration-200"
                                placeholder="{{ __('messages.contact_form_subject_placeholder') }}">
                        </div>

                        <!-- Message -->
                        <div>
                            <label for="message" class="block text-sm font-medium text-[var(--color-text-heading)]">
                                {{ __('messages.contact_form_message') }} *
                            </label>
                            <textarea name="message" id="message" rows="6" required
                                class="mt-1 block w-full rounded-lg border border-[var(--color-border)] bg-[var(--color-bg-elevated)] px-4 py-3 text-[var(--color-text-body)] focus:border-[var(--color-primary)] focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)] transition-colors duration-200 resize-none"
                                placeholder="{{ __('messages.contact_form_message_placeholder') }}">{{ old('message') }}</textarea>
                        </div>

                        <!-- Submit Button -->
                        <div>
                            <button type="submit"
                                class="w-full md:w-auto px-8 py-3 border border-transparent text-base font-medium rounded-md text-white bg-[var(--color-primary)] hover:bg-[var(--color-primary-hover)] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[var(--color-primary)] transition-colors duration-300">
                                {{ __('messages.contact_form_submit') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Contact Info Sidebar -->
            <div class="lg:col-span-1">
                <div class="bg-[var(--color-bg-card)] rounded-2xl shadow-lg p-6 sticky top-6">
                    <h3 class="text-lg font-semibold text-[var(--color-text-heading)] mb-6">
                        {{ __('messages.contact_info_title') }}
                    </h3>
                    <div class="space-y-6">
                        <!-- Address -->
                        <div class="flex items-start">
                            <div class="flex-shrink-0 flex items-center justify-center h-10 w-10 rounded-lg bg-[var(--color-primary)] text-white">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-[var(--color-text-heading)]">{{ __('messages.contact_info_address_label') }}</p>
                                <p class="mt-1 text-sm text-[var(--color-text-body)]">{{ __('messages.contact_info_address') }}</p>
                            </div>
                        </div>

                        <!-- Phone -->
                        <div class="flex items-start">
                            <div class="flex-shrink-0 flex items-center justify-center h-10 w-10 rounded-lg bg-[var(--color-primary)] text-white">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                </svg>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-[var(--color-text-heading)]">{{ __('messages.contact_info_phone_label') }}</p>
                                <p class="mt-1 text-sm text-[var(--color-text-body)]">+998 90 123 45 67</p>
                            </div>
                        </div>

                        <!-- Email -->
                        <div class="flex items-start">
                            <div class="flex-shrink-0 flex items-center justify-center h-10 w-10 rounded-lg bg-[var(--color-primary)] text-white">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-[var(--color-text-heading)]">{{ __('messages.contact_info_email_label') }}</p>
                                <p class="mt-1 text-sm text-[var(--color-text-body)]">info@tempo.uz</p>
                            </div>
                        </div>

                        <!-- Working Hours -->
                        <div class="flex items-start">
                            <div class="flex-shrink-0 flex items-center justify-center h-10 w-10 rounded-lg bg-[var(--color-primary)] text-white">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-[var(--color-text-heading)]">{{ __('messages.contact_info_hours_label') }}</p>
                                <p class="mt-1 text-sm text-[var(--color-text-body)]">{{ __('messages.contact_info_hours') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Map Section -->
<section class="bg-[var(--color-bg-card)]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <h2 class="text-3xl font-extrabold text-[var(--color-text-heading)] text-center mb-8">
            {{ __('messages.contact_map_title') }}
        </h2>
        <div class="rounded-2xl overflow-hidden shadow-lg h-80 bg-[var(--color-bg-elevated)] flex items-center justify-center">
            <div class="text-center">
                <svg class="mx-auto h-16 w-16 text-[var(--color-text-muted)]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
                <p class="mt-4 text-lg text-[var(--color-text-muted)]">{{ __('messages.contact_map_desc') }}</p>
            </div>
        </div>
    </div>
</section>
@endsection
