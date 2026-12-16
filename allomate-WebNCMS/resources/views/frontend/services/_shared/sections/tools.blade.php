<section class="py-5 md:py-10">
    <div class="container mx-auto px-3 sm:px-4">
        <div class="text-center mb-6 md:mb-10">
            <h2 class="font-primary font-bold text-2xl sm:text-3xl md:text-4xl mb-2"><span class="text-bodybg">{{ $s['h2_a'] ?? 'Tools' }}</span> <span style="color:#FFB237;">{{ $s['h2_b'] ?? 'Powering Our Work' }}</span></h2>
            <p class="font-secondary text-sm sm:text-base text-bodybg/70 m-0">{{ $s['text'] ?? '' }}</p>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-3 md:gap-4">
            @foreach(($s['items'] ?? []) as $item)
            <div class="svc-hover-card bg-bodybg/10 border border-white/10 rounded-[6px] p-4 flex flex-col items-center justify-center text-center min-h-[90px]">
                <p class="m-0 font-primary text-sm font-semibold text-bodybg">{{ $item }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>
