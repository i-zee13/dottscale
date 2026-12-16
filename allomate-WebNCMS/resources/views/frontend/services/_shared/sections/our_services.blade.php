<section class="py-5 md:py-10">
    <div class="container mx-auto px-3 sm:px-4">
        <div class="mb-3 sm:mb-5 lg:mb-8 text-left">
            @include('frontend.services._shared.badge', ['label' => $s['badge'] ?? 'Our Services'])
            <h2 class="capitalize text-xl sm:text-2xl md:text-3xl lg:text-4xl font-bold text-bodybg font-primary mb-2">{{ $s['h2'] }}</h2>
            <p class="font-secondary text-sm sm:text-base text-bodybg/70 max-w-3xl">{{ $s['text'] ?? '' }}</p>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 md:gap-6">
            @foreach(($s['links'] ?? []) as $link)
            <a href="{{ $link['href'] }}" title="{{ $link['title'] }}" class="portfolio-card-link flex flex-col h-full items-stretch relative overflow-hidden no-underline group rounded-[6px] border border-white/10 bg-bodybg/10">
                <div class="relative h-[180px] overflow-hidden">
                    @if(!empty($link['image']))
                    <img width="600" height="400" src="{{ $link['image'] }}" alt="{{ $link['title'] }}" class="w-full h-full object-cover scale-105 group-hover:scale-110 transition-transform duration-500">
                    @else
                    <div class="svc-ph w-full h-full"><!-- SLOT: {{ $link['image_slot'] ?? $link['title'] }} -->{{ $link['title'] }}</div>
                    @endif
                </div>
                <div class="p-4 md:p-5">
                    <h3 class="font-primary text-lg font-semibold text-bodybg mb-1">{{ $link['title'] }}</h3>
                    <p class="font-secondary text-sm text-bodybg/70 m-0">{{ $link['text'] ?? '' }}</p>
                </div>
            </a>
            @endforeach
        </div>
    </div>
</section>
