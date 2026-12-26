@php
    // Photo is optional: put a file named after the service slug in public/images/services/photos/
    $photo = 'images/services/photos/' . $slug . '.jpg';
    $hasPhoto = file_exists(public_path($photo));
@endphp
<li class="group relative flex w-full flex-col overflow-hidden rounded-xl border border-ink/10 bg-white shadow-sm transition hover:-translate-y-0.5 hover:border-teal hover:shadow-lg motion-reduce:transition-none sm:w-[calc((100%-1.5rem)/2)] lg:w-[calc((100%-4.5rem)/4)]">
    <div class="relative aspect-[3/2] overflow-hidden bg-mist">
        @if ($hasPhoto)
            <img src="{{ asset($photo) }}" alt="" loading="lazy" class="absolute inset-0 h-full w-full object-cover">
            <img src="{{ asset('images/services/' . $s['image']) }}" alt="" loading="lazy" class="absolute inset-0 h-full w-full object-cover opacity-0 transition-opacity duration-500 group-hover:opacity-100 group-focus-within:opacity-100 motion-reduce:transition-none">
        @else
            <img src="{{ asset('images/services/' . $s['image']) }}" alt="" loading="lazy" class="absolute inset-0 h-full w-full object-cover">
        @endif
        <span class="absolute inset-x-0 bottom-0 flex h-1" aria-hidden="true">
            <span class="flex-[5] bg-brand"></span><span class="flex-[3.5] bg-teal"></span><span class="flex-[1.5] bg-accent"></span>
        </span>
    </div>
    <div class="flex flex-1 flex-col p-5">
        <h3 class="text-lg font-bold leading-snug">{{ $s['name'] }}</h3>
        <p class="mt-2 line-clamp-3 text-sm leading-relaxed text-ink/75">{{ $s['card'] ?? $s['summary'] }}</p>
        <a href="{{ route('sectors.show', $slug) }}" class="mt-auto pt-4 font-semibold text-sea underline hover:text-sea-dark after:absolute after:inset-0 focus-visible:after:outline-2 focus-visible:after:outline-accent">
            Learn more<span class="sr-only"> about {{ strtolower($s['name']) }}</span>
        </a>
    </div>
</li>