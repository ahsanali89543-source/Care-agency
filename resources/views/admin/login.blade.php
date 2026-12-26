
@extends('layouts.app')

@section('title', 'Admin Login')

@section('content')
<section class="min-h-[75vh] flex items-center justify-center bg-tint-blue px-4 py-16">
    <div class="w-full max-w-md rounded-2xl bg-white p-8 shadow-lg">

        <div class="mb-8 text-center">
            <h1 class="text-3xl font-bold text-brand">Admin Login</h1>
            <p class="mt-2 text-sm text-gray-500">
                Sign in to manage Hatny Healthcare.
            </p>
        </div>

        @if ($errors->any())
            <div class="mb-5 rounded-lg bg-red-50 p-4 text-sm text-red-700">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('admin.login.submit') }}" method="POST">
            @csrf

            <div class="mb-5">
                <label for="email" class="mb-2 block text-sm font-semibold">
                    Email Address
                </label>

                <input
                    type="email"
                    name="email"
                    id="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    autocomplete="username"
                    class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-teal focus:outline-none"
                    placeholder="admin@example.com"
                >
            </div>

            <div class="mb-6">
                <label for="password" class="mb-2 block text-sm font-semibold">
                    Password
                </label>

                <input
                    type="password"
                    name="password"
                    id="password"
                    required
                    autocomplete="current-password"
                    class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-teal focus:outline-none"
                    placeholder="Enter your password"
                >
            </div>

            <button type="submit" class="btn w-full justify-center">
                Sign In
            </button>
        </form>

        <div class="mt-6 text-center">
            <a href="{{ route('home') }}"
               class="text-sm text-gray-500 hover:text-brand">
                Back to website
            </a>
        </div>

    </div>
</section>
@endsection
