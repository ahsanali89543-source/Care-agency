@extends('layouts.app')
@section('title', 'Contact')

@section('content')
<section class="bg-mist">
    <div class="mx-auto max-w-5xl px-4 py-12">
        <h1 class="text-4xl font-bold">Contact us</h1>
        <p class="mt-3 text-ink/80">Phone is the fastest way to reach us, day or night.</p>
    </div>
</section>

<section class="mx-auto grid max-w-5xl gap-12 px-4 py-12 md:grid-cols-2">
    <div>
        <div class="rounded-xl bg-ink p-6 text-white">
            <h2 class="text-xl font-bold">Get in touch</h2>
            <dl class="mt-5 space-y-4">
                <div>
                    <dt class="text-sm font-semibold text-gold">Phone</dt>
                    <dd><a class="text-xl font-bold underline-offset-4 hover:underline"  href="https://wa.me/447455514006">+44 7455 514006</a></dd>
                </div>
                <div>
                    <dt class="text-sm font-semibold text-gold">Email</dt>
                    <dd><a class="underline" href="mailto:hatnyhealthcare@gmail.com">hatnyhealthcare@gmail.com</a></dd>
                </div>
                <div>
                    <dt class="text-sm font-semibold text-gold">Office</dt>
                    <dd class="text-white/85">Address line, Town, Postcode</dd>
                </div>
            </dl>
        </div>
    </div>

    <form method="POST" action="{{ route('contact.store') }}" class="space-y-5" novalidate>
        @csrf
        <div>
            <label class="label" for="name">Your name</label>
            <input class="field" id="name" name="name" value="{{ old('name') }}" required>
            @error('name')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="label" for="email">Email address</label>
            <input class="field" id="email" name="email" type="email" value="{{ old('email') }}" required>
            @error('email')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="label" for="message">Message</label>
            <textarea class="field" id="message" name="message" rows="5" required>{{ old('message') }}</textarea>
            @error('message')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
        </div>
        <button class="btn-dark" type="submit">Send message</button>
    </form>
</section>
@endsection