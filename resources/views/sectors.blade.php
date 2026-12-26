@extends('layouts.app')
@section('title', 'Our services')
@section('description', 'Care and nursing staff for care homes, supported living, mental health, learning disability and dementia services.')

@section('content')
<section class="bg-mist">
    <div class="flex h-1.5" aria-hidden="true">
        <span class="flex-1 bg-brand"></span>
        <span class="flex-1 bg-teal"></span>
        <span class="flex-1 bg-accent"></span>
        <span class="flex-1 bg-gold"></span>
    </div>
    <div class="mx-auto max-w-6xl px-4 py-14">
        <h1 class="text-4xl font-bold md:text-5xl">Our services</h1>
        <p class="mt-4 max-w-2xl text-lg text-ink/80">Tell us your setting and we'll match staff with the right experience.</p>
    </div>
</section>

<section class="bg-tint-blue">  </section>

<section class="bg-tint-teal py-12">
    <div class="mx-auto max-w-6xl px-4">
        <ul class="flex flex-wrap justify-center gap-6">
            @foreach ($sectors as $slug => $s)
                @include('partials.service-card')
            @endforeach
        </ul>
    </div>
</section>
@endsection