@extends('layouts.app')
@section('title', $s['name'])
@section('description', $s['summary'])

@section('content')
@php
    $photo = 'images/services/photos/' . $slug . '.jpg';
    $heroImg = file_exists(public_path($photo)) ? $photo : 'images/services/' . $s['image'];
    // CONFIRM these two answers with the client
    $faqs = array_merge($s['faqs'], [
        ['How do I request staff?', 'Use the request form or call us. Give us the roles, dates, times and location, and we will come back to you, usually within one working day.'],
        ['Can I ask for the same worker again?', 'Yes. If someone worked well for you, tell us and we will try to book them again, subject to their availability.'],
    ]);
@endphp

{{-- Hero --}}
<section class="bg-mist">
    <div class="flex h-1.5" aria-hidden="true">
        <span class="flex-1 bg-brand"></span>
        <span class="flex-1 bg-teal"></span>
        <span class="flex-1 bg-accent"></span>
        <span class="flex-1 bg-gold"></span>
    </div>
    <div class="mx-auto grid max-w-6xl items-center gap-10 px-4 py-14 md:grid-cols-2">
        <div>
            <p class="text-sm font-semibold text-sea"><a class="underline hover:text-sea-dark" href="{{ route('sectors') }}">Our services</a> / {{ $s['name'] }}</p>
            <h1 class="mt-3 text-4xl font-bold md:text-5xl">{{ $s['name'] }} staffing</h1>
            <p class="mt-4 text-lg text-ink/80">{{ $s['summary'] }}</p>
            <div class="mt-6 flex flex-wrap gap-3">
                <a href="{{ route('request-staff') }}" class="btn">Request staff</a>
                <a href="{{ route('apply') }}" class="btn-dark">Find work</a>
            </div>
        </div>
        <img src="{{ asset($heroImg) }}" alt="" class="w-full rounded-xl">
    </div>
</section>

<div class="mx-auto grid max-w-6xl gap-12 px-4 pt-16 lg:grid-cols-3">
    {{-- Main column --}}
    <div class="space-y-14 lg:col-span-2">
        <section>
            <h2 class="text-3xl font-bold">About {{ strtolower($s['name']) }} staffing</h2>
            <p class="mt-4 text-lg text-ink/80">{{ $s['intro'] }}</p>
            <p class="mt-3 text-ink/80">{{ $s['about'] }}</p>
        </section>

        <section>
            <h2 class="text-3xl font-bold">Roles we can supply</h2>
            <dl class="mt-5 divide-y divide-ink/15 border-y border-ink/15">
                @foreach ($s['roles'] as [$title, $desc])
                    <div class="grid gap-1 py-4 sm:grid-cols-3 sm:gap-6">
                        <dt class="font-bold text-brand">{{ $title }}</dt>
                        <dd class="text-ink/75 sm:col-span-2">{{ $desc }}</dd>
                    </div>
                @endforeach
            </dl>
        </section>

        <section>
            <h2 class="text-3xl font-bold">What our staff help with</h2>
            <ul class="mt-5 grid gap-3 sm:grid-cols-2">
                @foreach ($s['duties'] as $d)
                    <li class="flex gap-3 rounded-lg bg-mist px-4 py-3">
                        <span aria-hidden="true" class="font-bold text-sea">&#10003;</span>
                        <span>{{ $d }}</span>
                    </li>
                @endforeach
            </ul>
        </section>

        <section>
            <h2 class="text-3xl font-bold">Training and skills we look for</h2>
            <ul class="mt-5 flex flex-wrap gap-2">
                @foreach ($s['training'] as $t)
                    <li class="rounded-full border border-teal/50 bg-white px-4 py-1.5 text-sm font-semibold text-sea-dark">{{ $t }}</li>
                @endforeach
            </ul>
            <p class="mt-3 text-sm text-ink/60">Every booking is different. Tell us what you need and we will say honestly what we can match.</p>
        </section>

        <section>
            <h2 class="text-3xl font-bold">How it works</h2>
            <ol class="mt-6 grid gap-6 sm:grid-cols-3">
                <li><span class="font-serif text-4xl font-bold text-brand">1</span><p class="mt-1 font-semibold">Tell us what you need</p><p class="text-ink/75">Roles, dates, times and any specific skills.</p></li>
                <li><span class="font-serif text-4xl font-bold text-sea">2</span><p class="mt-1 font-semibold">We match someone suitable</p><p class="text-ink/75">We call you with a name and their experience.</p></li>
                <li><span class="font-serif text-4xl font-bold text-sun">3</span><p class="mt-1 font-semibold">Your worker arrives</p><p class="text-ink/75">Briefed and ready for handover.</p></li>
            </ol>
        </section>

        <section>
            <h2 class="text-3xl font-bold">Common questions</h2>
            <div class="mt-5 border-t border-ink/15">
                @foreach ($faqs as [$q, $a])
                    <details class="group border-b border-ink/15 py-4">
                        <summary class="flex cursor-pointer list-none items-center justify-between gap-4 font-semibold marker:content-none [&::-webkit-details-marker]:hidden">
                            {{ $q }}
                            <span aria-hidden="true" class="text-2xl leading-none text-sea transition group-open:rotate-45 motion-reduce:transition-none">+</span>
                        </summary>
                        <p class="mt-3 text-ink/75">{{ $a }}</p>
                    </details>
                @endforeach
            </div>
        </section>
    </div>

    {{-- Sidebar --}}
    <aside class="space-y-6 lg:sticky lg:top-6 lg:self-start">
        <div class="rounded-xl bg-ink p-6 text-white">
            <h2 class="text-2xl font-bold">Need {{ strtolower($s['name']) }} staff?</h2>
            <p class="mt-2 text-white/80">Call us any time, or send a request and we will get back to you.</p>
            <a  href="https://wa.me/447455514006" class="mt-4 block text-2xl font-bold text-gold hover:underline">+44 7455 514006</a>
            <a href="{{ route('request-staff') }}" class="btn mt-4 w-full">Request staff</a>
            <p class="mt-4 text-sm text-white/75">Looking for work in {{ strtolower($s['name']) }}? <a class="font-semibold text-white underline" href="{{ route('apply') }}">Apply here</a>.</p>
        </div>
        <div class="rounded-xl border border-ink/15 border-t-4 border-t-teal p-6">
            <h2 class="text-lg font-bold">Other services</h2>
            <ul class="mt-3 space-y-2">
                @foreach ($others as $oSlug => $o)
                    <li><a class="font-semibold text-sea underline hover:text-sea-dark" href="{{ route('sectors.show', $oSlug) }}">{{ $o['name'] }}</a></li>
                @endforeach
            </ul>
        </div>
    </aside>
</div>

<section class="mx-auto mt-20 max-w-6xl px-4">
    <div class="rounded-xl bg-mist p-8 md:flex md:items-center md:justify-between">
        <h2 class="text-2xl font-bold">Ready to talk about {{ strtolower($s['name']) }} cover?</h2>
        <a href="{{ route('request-staff') }}" class="btn mt-4 md:mt-0">Request staff</a>
    </div>
</section>
@endsection