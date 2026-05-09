<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Tempo') }} @yield('title')</title>

    <!-- SEO Meta Tags -->
    <meta name="description" content="@yield('meta_description', 'Professional IT solutions for modern businesses. We deliver web development, mobile applications, and digital transformation services.')">
    <meta name="keywords" content="IT services, web development, mobile apps, UI/UX design, cloud computing, Tempo IT Solutions">
    <meta name="author" content="Tempo IT Solutions">
    <meta name="robots" content="index, follow">

    <!-- Open Graph / Social Media -->
    <meta property="og:title" content="@yield('og_title', config('app.name', 'Tempo') . ' - Professional IT Solutions')">
    <meta property="og:description" content="@yield('og_description', 'Professional IT solutions for modern businesses. We deliver web development, mobile applications, and digital transformation services.')">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:site_name" content="{{ config('app.name', 'Tempo') }}">
    <meta property="og:locale" content="{{ str_replace('_', '-', app()->getLocale()) }}">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('og_title', config('app.name', 'Tempo') . ' - Professional IT Solutions')">
    <meta name="twitter:description" content="@yield('og_description', 'Professional IT solutions for modern businesses.')">

    <!-- Canonical URL -->
    <link rel="canonical" href="{{ url()->current() }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Tempo Colors CSS -->
    <link rel="stylesheet" href="{{ asset('css/tempo-colors.css') }}">

    <style>
        .fade-in {
            opacity: 0;
            animation: fadeIn 0.9s ease forwards;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(16px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>

    <!-- Tailwind CDN for quick UI styling -->
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                },
            },
        }
    </script>
    <script src="https://cdn.tailwindcss.com"></script>

    @stack('styles')
</head>
<body class="antialiased transition-colors duration-300" style="background-color: var(--color-bg-base); color: var(--color-text-body); font-family: 'Inter', sans-serif;">

    <!-- Navigation -->
    <nav class="bg-[var(--color-bg-card)] border-b border-[var(--color-border)]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex">
                    <!-- Logo -->
                    <div class="shrink-0 flex items-center">
                        <a href="{{ route('home') }}" class="text-[var(--color-primary)] font-bold text-xl">
                            TEMPO
                        </a>
                    </div>

                    <!-- Navigation Links -->
                    <div class="hidden space-x-8 sm:-my-px sm:ml-10 sm:flex">
                        <a href="{{ route('home') }}" class="text-[var(--color-text-body)] hover:text-[var(--color-primary)] px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('home') ? 'text-[var(--color-primary)]' : '' }}">
                            {{ __('messages.home') }}
                        </a>
                        <a href="{{ route('about') }}" class="text-[var(--color-text-body)] hover:text-[var(--color-primary)] px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('about') ? 'text-[var(--color-primary)]' : '' }}">
                            {{ __('messages.about') }}
                        </a>
                        <a href="{{ route('services') }}" class="text-[var(--color-text-body)] hover:text-[var(--color-primary)] px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('services*') ? 'text-[var(--color-primary)]' : '' }}">
                            {{ __('messages.services') }}
                        </a>
                        <a href="{{ route('portfolio') }}" class="text-[var(--color-text-body)] hover:text-[var(--color-primary)] px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('portfolio*') ? 'text-[var(--color-primary)]' : '' }}">
                            {{ __('messages.portfolio') }}
                        </a>
                        <a href="{{ route('blog') }}" class="text-[var(--color-text-body)] hover:text-[var(--color-primary)] px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('blog*') ? 'text-[var(--color-primary)]' : '' }}">
                            {{ __('messages.blog') }}
                        </a>
                        <a href="{{ route('contact') }}" class="text-[var(--color-text-body)] hover:text-[var(--color-primary)] px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('contact') ? 'text-[var(--color-primary)]' : '' }}">
                            {{ __('messages.contact') }}
                        </a>
                    </div>
                <div class="hidden sm:ml-4 sm:flex sm:items-center sm:space-x-2">
                    <div class="inline-flex rounded-full border border-[var(--color-border)] overflow-hidden bg-[var(--color-bg-elevated)]">
                        @php $currentLocale = app()->getLocale(); @endphp
                        <a href="{{ route('lang.switch', ['locale' => 'uz']) }}" class="px-3 py-2 text-xs font-semibold {{ $currentLocale === 'uz' ? 'text-white bg-[var(--color-primary)]' : 'text-[var(--color-text-body)] hover:text-[var(--color-primary)]' }}">
                            UZ
                        </a>
                        <a href="{{ route('lang.switch', ['locale' => 'ru']) }}" class="px-3 py-2 text-xs font-semibold {{ $currentLocale === 'ru' ? 'text-white bg-[var(--color-primary)]' : 'text-[var(--color-text-body)] hover:text-[var(--color-primary)]' }}">
                            RU
                        </a>
                        <a href="{{ route('lang.switch', ['locale' => 'en']) }}" class="px-3 py-2 text-xs font-semibold {{ $currentLocale === 'en' ? 'text-white bg-[var(--color-primary)]' : 'text-[var(--color-text-body)] hover:text-[var(--color-primary)]' }}">
                            EN
                        </a>
                    </div>
                    <button id="theme-toggle" type="button" class="inline-flex items-center justify-center p-2 rounded-md text-[var(--color-text-body)] bg-[var(--color-bg-elevated)] hover:bg-[var(--color-bg-hover)] hover:text-[var(--color-primary)] transition-colors duration-200">
                        <span class="sr-only">Toggle theme</span>
                        <svg id="theme-toggle-icon" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path d="M10 2a.75.75 0 01.75.75V4a.75.75 0 01-1.5 0V2.75A.75.75 0 0110 2zM14.657 3.343a.75.75 0 011.06 1.06l-.884.884a.75.75 0 11-1.06-1.06l.884-.884zM18 10a.75.75 0 01.75.75H20a.75.75 0 010 1.5h-1.25A.75.75 0 0118 10zm-3.343 5.657a.75.75 0 011.06-1.06l.884.884a.75.75 0 11-1.06 1.06l-.884-.884zM10 16a.75.75 0 01.75.75V18a.75.75 0 01-1.5 0v-1.25A.75.75 0 0110 16zm-5.657-1.343a.75.75 0 011.06 0l.884.884a.75.75 0 11-1.06 1.06l-.884-.884a.75.75 0 010-1.06zM2 10a.75.75 0 01.75.75H1.5a.75.75 0 010-1.5H2.75A.75.75 0 012 10zm3.343-5.657a.75.75 0 011.06 1.06l-.884.884a.75.75 0 11-1.06-1.06l.884-.884z" />
                        </svg>
                    </button>
                </div>
                <div class="-mr-2 flex items-center sm:hidden">
                    <button id="mobile-menu-toggle" type="button" class="bg-[var(--color-bg-card)] inline-flex items-center justify-center p-2 rounded-md text-[var(--color-text-body)] hover:text-[var(--color-primary)] hover:bg-[var(--color-bg-hover)] focus:outline-none focus:ring-2 focus:ring-inset focus:ring-[var(--color-primary)]" aria-controls="mobile-menu" aria-expanded="false">
                        <svg class="block h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile menu -->
        <div class="sm:hidden hidden" id="mobile-menu">
            <div class="px-2 pt-2 pb-3 space-y-1">
                <a href="{{ route('home') }}" class="text-[var(--color-text-body)] hover:text-[var(--color-primary)] block px-3 py-2 rounded-md text-base font-medium {{ request()->routeIs('home') ? 'text-[var(--color-primary)]' : '' }}">
                    {{ __('messages.home') }}
                </a>
                <a href="{{ route('about') }}" class="text-[var(--color-text-body)] hover:text-[var(--color-primary)] block px-3 py-2 rounded-md text-base font-medium {{ request()->routeIs('about') ? 'text-[var(--color-primary)]' : '' }}">
                    {{ __('messages.about') }}
                </a>
                <a href="{{ route('services') }}" class="text-[var(--color-text-body)] hover:text-[var(--color-primary)] block px-3 py-2 rounded-md text-base font-medium {{ request()->routeIs('services*') ? 'text-[var(--color-primary)]' : '' }}">
                    {{ __('messages.services') }}
                </a>
                <a href="{{ route('portfolio') }}" class="text-[var(--color-text-body)] hover:text-[var(--color-primary)] block px-3 py-2 rounded-md text-base font-medium {{ request()->routeIs('portfolio*') ? 'text-[var(--color-primary)]' : '' }}">
                    {{ __('messages.portfolio') }}
                </a>
                <a href="{{ route('blog') }}" class="text-[var(--color-text-body)] hover:text-[var(--color-primary)] block px-3 py-2 rounded-md text-base font-medium {{ request()->routeIs('blog*') ? 'text-[var(--color-primary)]' : '' }}">
                    {{ __('messages.blog') }}
                </a>
                <a href="{{ route('contact') }}" class="text-[var(--color-text-body)] hover:text-[var(--color-primary)] block px-3 py-2 rounded-md text-base font-medium {{ request()->routeIs('contact') ? 'text-[var(--color-primary)]' : '' }}">
                    {{ __('messages.contact') }}
                </a>
            </div>
            <div class="px-2 pt-2 pb-3 border-t border-[var(--color-border)]">
                @php $currentLocale = app()->getLocale(); @endphp
                <div class="flex items-center gap-2">
                    <a href="{{ route('lang.switch', ['locale' => 'uz']) }}" class="text-xs font-semibold {{ $currentLocale === 'uz' ? 'text-white bg-[var(--color-primary)] px-2 py-1 rounded' : 'text-[var(--color-text-body)] hover:text-[var(--color-primary)]' }}">UZ</a>
                    <a href="{{ route('lang.switch', ['locale' => 'ru']) }}" class="text-xs font-semibold {{ $currentLocale === 'ru' ? 'text-white bg-[var(--color-primary)] px-2 py-1 rounded' : 'text-[var(--color-text-body)] hover:text-[var(--color-primary)]' }}">RU</a>
                    <a href="{{ route('lang.switch', ['locale' => 'en']) }}" class="text-xs font-semibold {{ $currentLocale === 'en' ? 'text-white bg-[var(--color-primary)] px-2 py-1 rounded' : 'text-[var(--color-text-body)] hover:text-[var(--color-primary)]' }}">EN</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="min-h-screen">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-[var(--color-bg-card)] border-t border-[var(--color-border)] mt-16">
        <div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:py-16 lg:px-8">
            <div class="xl:grid xl:grid-cols-3 xl:gap-8">
                <!-- Company Info -->
                <div class="space-y-8 xl:col-span-1">
                    <div class="text-[var(--color-primary)] font-bold text-xl">TEMPO</div>
                    <p class="text-[var(--color-text-muted)] text-base">
                        {{ __('messages.footer_description') }}
                    </p>
                    <div class="flex space-x-6">
                        <!-- Social Links -->
                        <a href="#" class="text-[var(--color-text-muted)] hover:text-[var(--color-primary)]">
                            <span class="sr-only">LinkedIn</span>
                            <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
                            </svg>
                        </a>
                        <a href="#" class="text-[var(--color-text-muted)] hover:text-[var(--color-primary)]">
                            <span class="sr-only">GitHub</span>
                            <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/>
                            </svg>
                        </a>
                    </div>
                </div>

                <!-- Quick Links -->
                <div class="mt-12 grid grid-cols-2 gap-8 xl:mt-0 xl:col-span-2">
                    <div class="md:grid md:grid-cols-2 md:gap-8">
                        <div>
                            <h3 class="text-[var(--color-text-heading)] text-sm font-semibold tracking-wider uppercase">
                                {{ __('messages.footer_services') }}
                            </h3>
                            <ul role="list" class="mt-4 space-y-4">
                                <li>
                                    <a href="{{ route('services') }}" class="text-[var(--color-text-muted)] hover:text-[var(--color-primary)] text-base">
                                        Web Development
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('services') }}" class="text-[var(--color-text-muted)] hover:text-[var(--color-primary)] text-base">
                                        Mobile Apps
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('services') }}" class="text-[var(--color-text-muted)] hover:text-[var(--color-primary)] text-base">
                                        UI/UX Design
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('services') }}" class="text-[var(--color-text-muted)] hover:text-[var(--color-primary)] text-base">
                                        Consulting
                                    </a>
                                </li>
                            </ul>
                        </div>
                        <div class="mt-12 md:mt-0">
                            <h3 class="text-[var(--color-text-heading)] text-sm font-semibold tracking-wider uppercase">
                                {{ __('messages.footer_company') }}
                            </h3>
                            <ul role="list" class="mt-4 space-y-4">
                                <li>
                                    <a href="{{ route('about') }}" class="text-[var(--color-text-muted)] hover:text-[var(--color-primary)] text-base">
                                        {{ __('messages.footer_about_us') }}
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('portfolio') }}" class="text-[var(--color-text-muted)] hover:text-[var(--color-primary)] text-base">
                                        Portfolio
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('blog') }}" class="text-[var(--color-text-muted)] hover:text-[var(--color-primary)] text-base">
                                        Blog
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('contact') }}" class="text-[var(--color-text-muted)] hover:text-[var(--color-primary)] text-base">
                                        Contact
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-12 border-t border-[var(--color-border)] pt-8">
                <p class="text-[var(--color-text-muted)] text-base text-center">
                    &copy; {{ date('Y') }} Tempo IT Solutions.                                         {{ __('messages.footer_copyright') }}
                </p>
            </div>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const mobileToggle = document.getElementById('mobile-menu-toggle');
            const mobileMenu = document.getElementById('mobile-menu');
            const themeToggle = document.getElementById('theme-toggle');
            const htmlElement = document.documentElement;

            if (mobileToggle && mobileMenu) {
                mobileToggle.addEventListener('click', function () {
                    mobileMenu.classList.toggle('hidden');
                    const expanded = mobileToggle.getAttribute('aria-expanded') === 'true';
                    mobileToggle.setAttribute('aria-expanded', String(!expanded));
                });
            }

            function setTheme(theme) {
                if (theme === 'light') {
                    htmlElement.classList.remove('dark');
                    htmlElement.classList.add('light');
                    localStorage.setItem('tempoTheme', 'light');
                } else {
                    htmlElement.classList.remove('light');
                    htmlElement.classList.add('dark');
                    localStorage.setItem('tempoTheme', 'dark');
                }
            }

            const savedTheme = localStorage.getItem('tempoTheme');
            if (savedTheme) {
                setTheme(savedTheme);
            } else {
                const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
                setTheme(prefersDark ? 'dark' : 'light');
            }

            if (themeToggle) {
                themeToggle.addEventListener('click', function () {
                    setTheme(htmlElement.classList.contains('dark') ? 'light' : 'dark');
                });
            }
        });
    </script>

    @stack('scripts')
</body>
</html>