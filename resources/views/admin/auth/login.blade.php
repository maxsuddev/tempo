@extends('layouts.app')
@section('title', '- Admin Login')
@section('content')
<section class="min-h-[70vh] flex items-center justify-center bg-[var(--color-bg-base)]">
    <div class="max-w-md w-full mx-auto px-4">
        <div class="bg-[var(--color-bg-card)] rounded-2xl shadow-lg p-8">
            <div class="text-center mb-8">
                <div class="text-[var(--color-primary)] font-bold text-3xl">TEMPO</div>
                <p class="mt-2 text-[var(--color-text-muted)]">Admin Panel</p>
            </div>
            <form method="POST" action="{{ route('admin.authenticate') }}">
                @csrf
                <div class="space-y-4">
                    <div>
                        <label for="email" class="block text-sm font-medium text-[var(--color-text-heading)]">Email</label>
                        <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus
                            class="mt-1 block w-full rounded-lg border border-[var(--color-border)] bg-[var(--color-bg-elevated)] px-4 py-3 text-[var(--color-text-body)] focus:border-[var(--color-primary)] focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)]">
                        @error('email') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="password" class="block text-sm font-medium text-[var(--color-text-heading)]">Password</label>
                        <input type="password" name="password" id="password" required
                            class="mt-1 block w-full rounded-lg border border-[var(--color-border)] bg-[var(--color-bg-elevated)] px-4 py-3 text-[var(--color-text-body)] focus:border-[var(--color-primary)] focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)]">
                    </div>
                    <div class="flex items-center">
                        <input type="checkbox" name="remember" id="remember" class="rounded border-gray-300 text-[var(--color-primary)] focus:ring-[var(--color-primary)]">
                        <label for="remember" class="ml-2 text-sm text-[var(--color-text-body)]">Remember me</label>
                    </div>
                    <button type="submit" class="w-full px-6 py-3 bg-[var(--color-primary)] text-white rounded-lg hover:bg-[var(--color-primary-hover)] transition-colors font-medium">
                        Sign In
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>
@endsection
