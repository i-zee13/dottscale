{{-- small-card: industry grid --}}
<section class="py-5 md:py-10 flex items-center">
    <div class="container mx-auto px-3 sm:px-4">
        <div class="flex items-center justify-center text-center w-full md:w-[70%] xl:w-[50%] m-auto mb-4 md:mb-6 lg:mb-10">
            <div>
                @include('frontend.services._shared.badge', ['label' => $s['badge'] ?? 'Industries Served'])
                <h2 class="capitalize text-xl sm:text-2xl md:text-3xl lg:text-4xl font-bold text-bodybg font-primary mb-2">{{ $s['h2'] }}</h2>
                <p class="font-secondary text-sm sm:text-base text-bodybg/70">{{ $s['text'] ?? '' }}</p>
            </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 md:gap-5">
            @foreach(($s['cards'] ?? []) as $card)
            <div class="svc-hover-card bg-bodybg/10 backdrop-blur-[40px] rounded-[6px] p-[20px] md:p-[30px] flex flex-col h-full relative">
                @include('frontend.services._shared.plus')
                <h3 class="text-lg sm:text-xl md:text-2xl text-bodybg font-semibold mb-2">{{ $card['title'] }}</h3>
                <p class="font-secondary font-normal text-sm sm:text-base text-bodybg m-0">{!! $card['text'] !!}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>
