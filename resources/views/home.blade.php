@extends('layouts.app')
@section('title', 'Home')

@section('content')
{{-- Hero --}}
<section class="relative overflow-hidden">
    <img src="{{ asset('images/cover.jpg') }}" alt="" aria-hidden="true"
         class="absolute inset-0 h-full w-full object-cover" fetchpriority="high">
    <div class="absolute inset-0 bg-tint-blue/60"></div>

    <div class="relative z-10 flex h-1.5" aria-hidden="true">
        <span class="flex-1 bg-brand"></span>
        <span class="flex-1 bg-teal"></span>
        <span class="flex-1 bg-accent"></span>
        <span class="flex-1 bg-gold"></span>
    </div>

    <div class="relative z-10 mx-auto max-w-6xl px-4 py-16 md:py-24">
        <h1 class="max-w-3xl text-4xl font-bold leading-tight md:text-6xl">
            Care staff you can rely on, when the rota needs them.
        </h1>
        <p class="mt-5 max-w-xl text-lg text-ink/80">
            Hatny Healthcare places nurses and care workers with care homes,
            supported living and mental health services.
        </p>
        <div class="mt-8 flex flex-wrap gap-3">
            <a href="{{ route('request-staff') }}" class="btn">Request staff</a>
            <a href="{{ route('apply') }}" class="btn-dark">Find work</a>
        </div>
    </div>
</section>

{{-- Services (teal tint) --}}
<section class="bg-tint-teal py-16">
    <div class="mx-auto max-w-6xl px-4">
        <h2 class="text-3xl font-bold">Our services</h2>
        <p class="mt-2 max-w-xl text-ink/75">From a single shift to ongoing cover, in the settings where care matters most.</p>
        <ul class="mt-10 flex flex-wrap justify-center gap-6">
            @foreach (config('sectors') as $slug => $s)
                @include('partials.service-card')
            @endforeach
        </ul>
    </div>
</section>

{{-- Checks (white) --}}
{{-- CONFIRM EVERY CLAIM BELOW WITH THE CLIENT BEFORE LAUNCH --}}
<section class="bg-white py-16">
    <div class="mx-auto max-w-6xl px-4">
        <h2 class="text-3xl font-bold">Checked before their first shift</h2>
        <dl class="mt-8 grid gap-x-10 gap-y-6 md:grid-cols-2">
            @foreach ([
                ['Identity and right to work', 'Verified in person by our team.'],
                ['Enhanced DBS', 'A current check on every worker.'],
                ['Professional registration', 'NMC or equivalent confirmed for nurses.'],
                ['References and training', 'Followed up, with mandatory training kept up to date.'],
            ] as [$t, $d])
                <div class="border-l-4 border-teal pl-4">
                    <dt class="text-lg font-bold text-brand">{{ $t }}</dt>
                    <dd class="text-ink/75">{{ $d }}</dd>
                </div>
            @endforeach
        </dl>
        <p class="mt-6 text-sm text-ink/60">Accreditation logos (for example REC membership) go here once confirmed.</p>
    </div>
</section>

{{-- How it works (orange tint) --}}
<section class="bg-tint-orange py-16">
    <div class="mx-auto max-w-6xl px-4">
        <h2 class="text-3xl font-bold">How requesting staff works</h2>
        <ol class="mt-8 grid gap-6 md:grid-cols-3">
            <li class="rounded-xl bg-white p-6 shadow-sm">
                <span class="font-serif text-4xl font-bold text-brand">1</span>
                <p class="mt-1 font-semibold">Tell us what you need</p>
                <p class="text-ink/75">Role, location, dates and any specific skills.</p>
            </li>
            <li class="rounded-xl bg-white p-6 shadow-sm">
                <span class="font-serif text-4xl font-bold text-sea">2</span>
                <p class="mt-1 font-semibold">We match someone suitable</p>
                <p class="text-ink/75">We call you with a name and their experience.</p>
            </li>
            <li class="rounded-xl bg-white p-6 shadow-sm">
                <span class="font-serif text-4xl font-bold text-sun">3</span>
                <p class="mt-1 font-semibold">Your worker arrives</p>
                <p class="text-ink/75">With their profile and ID, ready for handover.</p>
            </li>
        </ol>
    </div>
</section>

{{-- CTA (strong blue band) --}}
<section class="bg-brand py-14">
    <div class="mx-auto max-w-6xl px-4 md:flex md:items-center md:justify-between">
        <h2 class="!text-white text-2xl font-bold">Need cover tonight? Call us on <a class="text-gold underline"  href="https://wa.me/447455514006">+44 7455 514006</a>.</h2>
        <a href="{{ route('request-staff') }}" class="btn mt-4 md:mt-0">Request staff</a>
    </div>
</section>

<!-- {{-- Discreet Admin Access --}}
<div class="bg-white py-3 text-center">
    <a href="{{ route('admin.login') }}"
       class="text-xs text-gray-400 transition hover:text-brand">
        Admin
    </a>
</div> -->

@endsection