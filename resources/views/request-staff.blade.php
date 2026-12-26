@extends('layouts.app')
@section('title', 'Request staff')

@section('content')
<section class="bg-mist">
    <div class="mx-auto max-w-2xl px-4 py-12">
        <h1 class="text-4xl font-bold">Request care staff</h1>
        <p class="mt-3 text-ink/80">Tell us what you need. We'll reply within one working day, or call us now on <a class="font-semibold text-sea underline"  href="https://wa.me/447455514006">+44 7455 514006</a> for urgent cover.</p>
    </div>
</section>

<section class="mx-auto max-w-2xl px-4 py-12">
    <form method="POST" action="{{ route('request-staff.store') }}" class="space-y-5" novalidate>
        @csrf
        @if ($errors->any())
            <div role="alert" class="rounded-md border border-red-700 bg-red-50 p-4 text-red-900">Please fix the highlighted fields below.</div>
        @endif

        <div class="grid gap-5 md:grid-cols-2">
            <div>
                <label class="label" for="organisation">Organisation</label>
                <input class="field" id="organisation" name="organisation" value="{{ old('organisation') }}" required>
                @error('organisation')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="label" for="contact_name">Your name</label>
                <input class="field" id="contact_name" name="contact_name" value="{{ old('contact_name') }}" required>
                @error('contact_name')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="grid gap-5 md:grid-cols-2">
            <div>
                <label class="label" for="phone">Phone number</label>
                <input class="field" id="phone" name="phone" type="tel" value="{{ old('phone') }}" required>
                @error('phone')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="label" for="email">Email address</label>
                <input class="field" id="email" name="email" type="email" value="{{ old('email') }}" required>
                @error('email')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="grid gap-5 md:grid-cols-2">
            <div>
                <label class="label" for="service_type">Type of service</label>
                <select class="field" id="service_type" name="service_type" required>
                    <option value="">Choose one</option>
                    @foreach (['Care home', 'Nursing home', 'Supported living', 'Mental health', 'Learning disability', 'Dementia care', 'Live-in care', 'NHS', 'Other'] as $s)
                        <option @selected(old('service_type') === $s)>{{ $s }}</option>
                    @endforeach
                </select>
                @error('service_type')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="label" for="location">Location (town or postcode)</label>
                <input class="field" id="location" name="location" value="{{ old('location') }}" required>
                @error('location')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
            </div>
        </div>

        <div>
            <label class="label" for="details">Roles, dates and shift times needed</label>
            <textarea class="field" id="details" name="details" rows="5" required>{{ old('details') }}</textarea>
            @error('details')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
        </div>

        <button class="btn" type="submit">Send request</button>
    </form>
</section>
@endsection