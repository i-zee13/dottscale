<section class="py-5 md:py-10">
    <div class="container mx-auto px-3 sm:px-4">
        <div class="relative rounded-[6px] p-5 md:p-10 bg-bodybg/10 border border-white/10 shadow-[inset_0_0_50px_rgba(255,255,255,0.1)] backdrop-blur-[30px]">
            @include('frontend.services._shared.plus')
            <h2 class="capitalize text-2xl md:text-3xl lg:text-4xl font-bold text-bodybg font-primary mb-3">{{ $s['h2'] }}</h2>
            <p class="font-secondary text-sm md:text-base text-bodybg/70 mb-5 max-w-2xl">{{ $s['text'] ?? '' }}</p>
            <div class="flex flex-wrap gap-3">
                <a href="{{ $s['cta_href'] ?? '/contact-us' }}" title="{{ $s['cta'] ?? 'Get Started' }}" class="red-arrow-btn group bg-bodybg text-primary rounded-[6px] h-[40px] w-max px-4 flex items-center justify-center transition-all duration-300">{{ $s['cta'] ?? 'Get Started' }}</a>
                @if(!empty($s['cta2']))
                <a href="{{ $s['cta2_href'] ?? '/contact-us' }}" title="{{ $s['cta2'] }}" class="group border border-white/20 text-bodybg rounded-[6px] h-[40px] w-max px-4 flex items-center justify-center hover:bg-bodybg/10 transition-all duration-300">{{ $s['cta2'] }}</a>
                @endif
            </div>
        </div>
    </div>
</section>
