{{-- small-card: 3 --}}
<section class="py-5 md:py-10">
    <div class="container mx-auto px-3 sm:px-4">
        <div class="mb-4 w-full sm:w-3/5 xl:w-[40%]">
            <h2 class="capitalize text-xl sm:text-2xl md:text-3xl lg:text-4xl font-bold text-white font-primary mb-1 md:mb-2">{{ $s['h2'] }}</h2>
            @if(!empty($s['text']))
            <p class="font-secondary text-sm text-bodybg/70">{{ $s['text'] }}</p>
            @endif
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 md:gap-6">
            @foreach(($s['cards'] ?? []) as $i => $card)
            <div class="{{ $i === 0 ? 'mt-0 md:mt-20 lg:mt-[100px]' : ($i === 1 ? 'mt-0 md:mt-10 lg:mt-[50px]' : '') }}">
                <div class="svc-hover-card bg-bodybg/10 border border-white/10 shadow-[inset_0_0_50px_rgba(255,255,255,0.1)] backdrop-blur-[30px] rounded-[6px] p-4 md:p-8 flex flex-col relative h-full">
                    @include('frontend.services._shared.plus')
                    <h3 class="text-lg sm:text-xl md:text-2xl text-bodybg font-semibold mb-2">{{ $card['title'] }}</h3>
                    <p class="font-secondary text-sm sm:text-base text-bodybg/70 m-0">{{ $card['text'] }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
