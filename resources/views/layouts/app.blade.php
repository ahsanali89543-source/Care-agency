<!DOCTYPE html>
<html lang="en-GB">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0242a8">
    <title>@yield('title', 'Hatny Healthcare') | Care and nursing recruitment</title>
    <meta name="description" content="@yield('description', 'Hatny Healthcare supplies nurses and care workers to care homes, supported living and mental health services.')">
    <link rel="icon" type="image/png" href="{{ asset('images/hatny-icon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;600;700&family=Newsreader:opsz,wght@6..72,500;6..72,700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white">
    <a href="#main" class="sr-only focus:not-sr-only focus:absolute focus:z-50 focus:bg-accent focus:p-3 focus:text-ink">Skip to content</a>

    {{-- Top bar --}}
    <div class="bg-ink text-sm text-white">
        <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-2 px-4 py-2">
            <span>Open 24 hours, every day of the year</span>
            <span>
                <a class="font-semibold text-gold underline"  href="https://wa.me/447455514006">+44 7455 514006</a>
                &nbsp;|&nbsp;
                <a class="underline" href="mailto:hatnyhealthcare@gmail.com">hatnyhealthcare@gmail.com</a>
            </span>
        </div>
    </div>

    {{-- Header --}}
    <header class="border-b border-ink/10 bg-white">
    <div class="mx-auto flex h-16 max-w-6xl items-center justify-between gap-4 px-4">
        <a href="{{ route('home') }}" aria-label="Hatny Healthcare Ltd, home" class="flex h-full items-center py-2">
            <img src="{{ asset('images/hatny-icon.png') }}" alt="Hatny Healthcare" class="h-20 w-auto object-contain">
        </a>
        <nav aria-label="Main" class="flex flex-wrap items-center gap-x-6 gap-y-2 text-sm font-semibold">
                @php
                    $links = ['home' => 'Home', 'sectors' => 'Services', 'apply' => 'Find work', 'request-staff' => 'Request staff', 'contact' => 'Contact'];
                @endphp
                @foreach ($links as $r => $text)
                    <a href="{{ route($r) }}"
                       @class([
                           'border-b-2 pb-1 transition hover:border-teal',
                           'border-sea text-sea' => request()->routeIs($r),
                           'border-transparent text-ink' => !request()->routeIs($r),
                       ])>{{ $text }}</a>
                @endforeach
            </nav>
         </div>
    <div class="flex h-1" aria-hidden="true">...</div>
</header>

    <main id="main">
        @if (session('status'))
            <div role="status" class="bg-mist px-4 py-4 text-center font-semibold text-sea-dark">{{ session('status') }}</div>
        @endif
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="mt-20 bg-ink text-white">
        <div class="flex h-1.5" aria-hidden="true">
            <span class="flex-[5] bg-brand"></span>
            <span class="flex-[3.5] bg-teal"></span>
            <span class="flex-[1.5] bg-accent"></span>
        </div>
        <div class="mx-auto grid max-w-6xl gap-8 px-4 py-12 md:grid-cols-3">
            <div>
                <p class="font-serif text-xl font-bold">Hatny Healthcare</p>
                <p class="mt-2 text-white/75">Nurses and care workers for the services that depend on them.</p>
            </div>
            <div>
                <p class="font-semibold text-gold">Pages</p>
                <ul class="mt-2 space-y-1 text-white/75">
                    @foreach ($links as $r => $text)
                        <li><a class="hover:text-white hover:underline" href="{{ route($r) }}">{{ $text }}</a></li>
                    @endforeach
                </ul>
            </div>
            <div>
                <p class="font-semibold text-gold">Contact</p>
                <p class="mt-2 text-white/75">
                    <a class="hover:text-white hover:underline"  href="https://wa.me/447455514006">+44 7455 514006</a><br>
                    <a class="hover:text-white hover:underline" href="mailto:hatnyhealthcare@gmail.com">hatnyhealthcare@gmail.com</a><br>
                    Hurley ,Churchbury House, Queens streets SP8 4DZ
                </p>
            </div>
        </div>
        <p class="border-t border-white/15 py-4 text-center text-sm text-white/60">&copy; {{ date('Y') }} Hatny Healthcare. Privacy policy and cookie policy links go here.</p>
    </footer>
</body>
</html>