<section class="py-5 md:py-10">
    <div class="container mx-auto px-3 sm:px-4">
        <div class="relative overflow-hidden border border-white/10 bg-[#12151C]/90 backdrop-blur-[30px] shadow-[inset_0_0_60px_rgba(255,255,255,0.04)]" style="border-radius:20px;padding:40px 24px 48px;">
            <div class="pointer-events-none absolute -top-24 left-1/2 -translate-x-1/2 w-[80%] h-48 bg-gradient-to-b from-[#FFB237]/35 via-[#FFB237]/15 to-transparent blur-3xl"></div>
            @include('frontend.services._shared.plus')
            <div class="relative z-[1]">
                <div class="inline-flex items-center gap-2 bg-white/10 border border-white/10 text-white text-[11px] font-primary uppercase tracking-[2px] rounded-full px-3 py-1.5 mb-5 md:mb-7">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#FFB237]"></span>
                    <span>{{ $s['badge'] ?? 'Growth Engine' }}</span>
                </div>
                <h2 class="text-2xl sm:text-3xl md:text-4xl lg:text-[44px] font-bold text-white font-primary mb-4 md:mb-5 leading-tight max-w-3xl">{{ $s['h2'] }}</h2>
                <p class="font-secondary text-sm sm:text-base text-white/70 mb-8 md:mb-12 max-w-3xl">{{ $s['text'] ?? '' }}</p>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 md:gap-6 pt-2 md:pt-4 border-t border-white/10">
                    @foreach(($s['cards'] ?? []) as $i => $card)
                    <div class="flex flex-col items-start">
                        @if(!empty($card['image']))
                        <figure class="mb-3 md:mb-4 w-full overflow-hidden rounded-[10px] border border-white/10">
                            <img src="{{ $card['image'] }}" alt="{{ $card['title'] }}" width="640" height="400" class="w-full h-[160px] sm:h-[180px] md:h-[200px] object-cover">
                        </figure>
                        @else
                        <div class="svc-ph mb-3 md:mb-4 w-full h-[160px] sm:h-[180px] md:h-[200px] rounded-[10px]"><!-- SLOT: {{ $card['image_slot'] ?? ('Growth card '.($i+1)) }} -->{{ $card['image_slot'] ?? ('Growth '.($i+1)) }}</div>
                        @endif
                        <h3 class="font-primary text-base md:text-lg font-semibold text-white mb-2">{{ $card['title'] }}</h3>
                        <p class="font-secondary text-sm text-white/70 m-0">{{ $card['text'] }}</p>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
