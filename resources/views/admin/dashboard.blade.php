@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<section class="min-h-screen bg-gray-50 px-6 py-12">
    <div class="mx-auto max-w-7xl">

        <div class="mb-8 flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">
                    Admin Dashboard
                </h1>
                <p class="mt-2 text-gray-600">
                    Welcome, {{ auth()->user()->name }}.
                </p>
            </div>

            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn">
                    Logout
                </button>
            </form>
        </div>

        <div class="grid gap-6 md:grid-cols-3">

            <a href="{{ route('admin.applications') }}"
               class="rounded-xl bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                <h2 class="font-semibold text-gray-500">Applications</h2>
                <p class="mt-3 text-3xl font-bold text-gray-900">
                    {{ $applicationsCount }}
                </p>
                <p class="mt-2 text-sm text-teal-700">View applications →</p>
            </a>

            <a href="{{ route('admin.staff-requests') }}"
               class="rounded-xl bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                <h2 class="font-semibold text-gray-500">Staff Requests</h2>
                <p class="mt-3 text-3xl font-bold text-gray-900">
                    {{ $staffRequestsCount }}
                </p>
                <p class="mt-2 text-sm text-teal-700">View staff requests →</p>
            </a>

            <a href="{{ route('admin.contacts') }}"
               class="rounded-xl bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                <h2 class="font-semibold text-gray-500">Contact Messages</h2>
                <p class="mt-3 text-3xl font-bold text-gray-900">
                    {{ $contactsCount }}
                </p>
                <p class="mt-2 text-sm text-teal-700">View messages →</p>
            </a>

        </div>
    </div>
</section>
@endsection