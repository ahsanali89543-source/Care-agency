@extends('layouts.app')
@section('title', 'Find care work')

@section('content')
<section class="bg-mist">
    <div class="mx-auto max-w-2xl px-4 py-12">
        <h1 class="text-4xl font-bold">Apply for care work</h1>
        <p class="mt-3 text-ink/80">Fill in the form and a member of our team will call you within one working day.</p>
    </div>
</section>

<section class="mx-auto max-w-2xl px-4 py-12">
    <form method="POST" action="{{ route('apply.store') }}" enctype="multipart/form-data" class="space-y-5" novalidate>
        @csrf
        @if ($errors->any())
            <div role="alert" class="rounded-md border border-red-700 bg-red-50 p-4 text-red-900">Please fix the highlighted fields below.</div>
        @endif

        <div class="grid gap-5 md:grid-cols-2">
            <div>
                <label class="label" for="name">Full name</label>
                <input class="field" id="name" name="name" value="{{ old('name') }}" required autocomplete="name">
                @error('name')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="label" for="phone">Phone number</label>
                <input class="field" id="phone" name="phone" type="tel" value="{{ old('phone') }}" required autocomplete="tel">
                @error('phone')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
            </div>
        </div>

        <div>
            <label class="label" for="email">Email address</label>
            <input class="field" id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email">
            @error('email')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
        </div>

        <div class="grid gap-5 md:grid-cols-2">
            <div>
                <label class="label" for="role">Role</label>
                <select class="field" id="role" name="role" required>
                    <option value="">Choose a role</option>
                    @foreach (['Registered nurse', 'Senior carer', 'Care assistant', 'Support worker', 'Healthcare assistant', 'Live-in carer', 'Other'] as $r)
                        <option @selected(old('role') === $r)>{{ $r }}</option>
                    @endforeach
                </select>
                @error('role')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="label" for="postcode">Postcode</label>
                <input class="field" id="postcode" name="postcode" value="{{ old('postcode') }}" autocomplete="postal-code">
            </div>
        </div>

        <div>
            <label class="label" for="cv">CV (PDF or Word, up to 5 MB)</label>
            <input class="field" id="cv" name="cv" type="file" accept=".pdf,.doc,.docx">
            @error('cv')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
        </div>

        <div>
            <label class="label" for="message">Anything else we should know?</label>
            <textarea class="field" id="message" name="message" rows="4">{{ old('message') }}</textarea>
        </div>

        <label class="flex items-start gap-3 text-sm">
            <input type="checkbox" name="consent" value="1" class="mt-1 accent-brand" @checked(old('consent')) required>
            <span>I agree to Hatny Healthcare storing my details to contact me about work. See our privacy policy.</span>
        </label>
        @error('consent')<p class="text-sm text-red-700">{{ $message }}</p>@enderror

        <button class="btn-dark" type="submit">Send application</button>
    </form>
</section>
@endsection