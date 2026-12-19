<section class="py-5 md:py-10">
    <div class="container mx-auto px-3 sm:px-4 mt-20 sm:mt-24">
        @if(($s['layout'] ?? '') === 'split' && !empty($s['image']))
        <div class="svc-hero-split">
            <div class="svc-hero-copy">
                @include('frontend.services._shared.badge', ['label' => $s['badge'] ?? 'Our Service'])
                <h1 class="!leading-[1.2] text-[26px] sm:text-[30px] md:text-[34px] lg:text-[40px] xl:text-[46px] font-primary font-bold text-bodybg mb-2">{{ $s['h1'] }}</h1>
                <p class="font-secondary font-normal text-sm sm:text-base text-bodybg/70 mb-3 sm:mb-5 md:mb-7">{!! $s['intro'] !!}</p>
                <a href="{{ $s['cta_href'] ?? '/contact-us' }}" title="{{ $s['cta'] }}" class="svc-white-btn red-arrow-btn group bg-bodybg text-primary rounded-[6px] inline-flex items-center justify-center transition-all duration-300 ease-in-out">{{ $s['cta'] }}</a>
            </div>
            <div class="svc-hero-media">
                <img src="{{ $s['image'] }}" alt="{{ $s['image_alt'] ?? ($s['h1'] ?? '') }}" class="w-full h-full object-cover" width="800" height="800">
            </div>
        </div>
        <style>
        .svc-hero-split{display:flex;flex-direction:column;gap:24px}
        .svc-hero-copy{width:100%}
        .svc-hero-media{width:100%;overflow:hidden;border-radius:12px;min-height:240px}
        .svc-hero-media img{display:block;width:100%;height:280px;object-fit:cover}
        @media (min-width:900px){
          .svc-hero-split{flex-direction:row;align-items:center;gap:40px}
          .svc-hero-copy{width:48%;flex:1}
          .svc-hero-media{width:48%;flex:1;min-height:420px}
          .svc-hero-media img{height:460px}
        }
        </style>
        @else
        <div class="w-full md:w-[80%] lg:w-[60%] m-auto text-center flex items-center justify-center flex-col">
            @include('frontend.services._shared.badge', ['label' => $s['badge'] ?? 'Our Service'])
            <h1 class="!leading-[1.2] text-[26px] sm:text-[30px] md:text-[34px] lg:text-[40px] xl:text-[46px] font-primary font-bold text-bodybg mb-2">{{ $s['h1'] }}</h1>
            <p class="font-secondary font-normal text-sm sm:text-base text-bodybg/70 mb-3 sm:mb-5 md:mb-7">{!! $s['intro'] !!}</p>
            <a href="{{ $s['cta_href'] ?? '/contact-us' }}" title="{{ $s['cta'] }}" class="svc-white-btn red-arrow-btn group bg-bodybg text-primary rounded-[6px] inline-flex items-center justify-center transition-all duration-300 ease-in-out">{{ $s['cta'] }}</a>
        </div>
        @if(!empty($s['image']))
        <div class="mt-8 md:mt-12 w-full max-w-5xl mx-auto overflow-hidden rounded-[12px]">
            <img src="{{ $s['image'] }}" alt="{{ $s['image_alt'] ?? ($s['h1'] ?? '') }}" class="w-full h-[220px] sm:h-[320px] md:h-[420px] object-cover" width="1200" height="420">
        </div>
        @elseif(!empty($s['image_slot']))
        <div class="svc-ph mt-8 md:mt-12 w-full max-w-5xl mx-auto h-[220px] sm:h-[320px] md:h-[420px] rounded-[12px]"><!-- SLOT: {{ $s['image_slot'] }} -->{{ $s['image_slot'] }}</div>
        @endif
        @endif
    </div>
</section>
