<section class="py-5 md:py-10">
    <div class="container mx-auto px-3 sm:px-4 mt-20 sm:mt-24">
        <div class="w-full md:w-[80%] lg:w-[60%] m-auto text-center flex items-center justify-center flex-col">
            @include('frontend.services._shared.badge', ['label' => $s['badge'] ?? 'Our Service'])
            <h1 class="!leading-[1.2] text-[26px] sm:text-[30px] md:text-[34px] lg:text-[40px] xl:text-[46px] font-primary font-bold text-bodybg mb-2">{{ $s['h1'] }}</h1>
            <p class="font-secondary font-normal text-sm sm:text-base text-bodybg/70 mb-3 sm:mb-5 md:mb-7">{!! $s['intro'] !!}</p>
            <a href="{{ $s['cta_href'] ?? '/contact-us' }}" title="{{ $s['cta'] }}" class="red-arrow-btn group bg-bodybg text-primary rounded-[6px] h-[40px] px-6 inline-flex items-center justify-center hover:px-8 focus:px-8 transition-all duration-300 ease-in-out">{{ $s['cta'] }}</a>
        </div>
        @if(!empty($s['image']))
        <div class="mt-8 md:mt-12 w-full max-w-5xl mx-auto overflow-hidden rounded-[12px]">
            <img src="{{ $s['image'] }}" alt="{{ $s['image_alt'] ?? ($s['h1'] ?? '') }}" class="w-full h-[220px] sm:h-[320px] md:h-[420px] object-cover" width="1200" height="420">
        </div>
        @elseif(!empty($s['image_slot']))
        <div class="svc-ph mt-8 md:mt-12 w-full max-w-5xl mx-auto h-[220px] sm:h-[320px] md:h-[420px] rounded-[12px]"><!-- SLOT: {{ $s['image_slot'] }} -->{{ $s['image_slot'] }}</div>
        @endif
    </div>
</section>
