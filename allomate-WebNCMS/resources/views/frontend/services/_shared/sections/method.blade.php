{{-- small-card: 4 --}}
<section class="py-5 md:py-10">
    <div class="container mx-auto px-3 sm:px-4">
        <div class="grid grid-cols-12 gap-2 sm:gap-4 items-center mb-4">
            <div class="col-span-12 sm:col-span-6 lg:col-span-8">
                @include('frontend.services._shared.badge', ['label' => $s['badge'] ?? 'Our Method'])
                <h2 class="text-xl sm:text-2xl md:text-3xl lg:text-4xl font-bold text-bodybg font-primary">{{ $s['h2'] }}</h2>
            </div>
            <div class="col-span-12 sm:col-span-6 lg:col-span-4">
                <p class="font-secondary font-normal text-sm sm:text-base text-bodybg/80">{{ $s['text'] ?? '' }}</p>
            </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 lg:gap-5">
            @foreach(($s['cards'] ?? []) as $card)
            <div class="bg-white rounded-[6px] p-4 md:p-6 flex flex-col h-full relative">
                @include('frontend.services._shared.plus')
                <h3 class="text-lg sm:text-xl md:text-[22px] text-primary font-semibold mb-2">{{ $card['title'] }}</h3>
                <p class="font-secondary font-normal text-sm sm:text-base text-primary/80 m-0">{{ $card['text'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>
