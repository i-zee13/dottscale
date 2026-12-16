{{-- small-card: 6 white --}}
<section class="py-5 md:py-10">
    <div class="container mx-auto px-3 sm:px-4">
        <div class="w-full rounded-[16px]" style="background-color:#ffffff;padding:48px 40px 56px;box-sizing:border-box;">
            <div class="w-full mb-8 md:mb-12">
                <div class="inline-flex items-center gap-2 text-white text-[11px] font-primary uppercase tracking-[2px] rounded-full px-3 py-1.5 mb-5 md:mb-6" style="background-color:#0B1B33;">
                    <span class="font-bold text-sm leading-none" style="color:#FFB237;">+</span>
                    <span>{{ $s['badge'] ?? 'Strategy' }}</span>
                </div>
                <h2 class="text-2xl sm:text-3xl md:text-4xl lg:text-[44px] font-bold font-primary mb-3 md:mb-4 leading-tight" style="color:#0B1B33;">{{ $s['h2'] }}</h2>
                <p class="font-secondary text-sm sm:text-base max-w-3xl" style="color:#5A6578;">{{ $s['text'] ?? '' }}</p>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 md:gap-6">
                @foreach(($s['cards'] ?? []) as $i => $card)
                <div class="flex flex-col items-start">
                    @if(!empty($card['image']))
                    <figure class="mb-3 md:mb-4 w-full overflow-hidden rounded-[10px]">
                        <img src="{{ $card['image'] }}" alt="{{ $card['title'] }}" width="640" height="360" class="w-full h-[150px] sm:h-[170px] md:h-[190px] object-cover">
                    </figure>
                    @else
                    <div class="svc-ph mb-3 md:mb-4 w-full h-[150px] sm:h-[170px] md:h-[190px] rounded-[10px]" style="color:#5A6578;"><!-- SLOT: {{ $card['image_slot'] ?? ('Strategy card '.($i+1)) }} -->{{ $card['image_slot'] ?? ('Strategy '.($i+1)) }}</div>
                    @endif
                    <h3 class="font-primary text-base md:text-lg font-semibold mb-2" style="color:#0B1B33;">{{ $card['title'] }}</h3>
                    <p class="font-secondary text-sm m-0 leading-relaxed" style="color:#5A6578;">{{ $card['text'] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
