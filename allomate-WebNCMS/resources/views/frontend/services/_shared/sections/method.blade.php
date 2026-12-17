{{-- small-card: 4 --}}
<section class="py-5 md:py-10">
    <div class="container mx-auto px-3 sm:px-4">
        <div class="mb-4 md:mb-6 max-w-3xl">
            @include('frontend.services._shared.badge', ['label' => $s['badge'] ?? 'Our Method'])
            <h2 class="text-xl sm:text-2xl md:text-3xl lg:text-4xl font-bold text-bodybg font-primary mb-2">{{ $s['h2'] }}</h2>
            <p class="font-secondary font-normal text-sm sm:text-base text-bodybg/80 m-0">{{ $s['text'] ?? '' }}</p>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 lg:gap-5">
            @foreach(($s['cards'] ?? []) as $card)
            <div class="svc-hover-card bg-white rounded-[6px] p-4 md:p-6 flex flex-col h-full relative">
                <h3 class="text-lg sm:text-xl md:text-[22px] text-primary font-semibold mb-2">{{ $card['title'] }}</h3>
                <p class="font-secondary font-normal text-sm sm:text-base text-primary/80 m-0">{{ $card['text'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>
