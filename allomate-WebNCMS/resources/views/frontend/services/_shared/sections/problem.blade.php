<section class="py-5 md:py-10">
    <div class="container mx-auto px-3 sm:px-4">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-3 md:gap-6 items-stretch">
            <div class="order-2 md:order-1 h-[350px] sm:h-[480px] md:h-[520px]">
                @if(!empty($s['image']))
                <img src="{{ $s['image'] }}" alt="{{ $s['image_alt'] ?? '' }}" class="w-full h-full object-cover rounded-[6px]" width="600" height="520">
                @else
                <div class="svc-ph w-full h-full rounded-[6px]"><!-- SLOT: {{ $s['image_slot'] ?? 'Problem image' }} -->{{ $s['image_slot'] ?? 'Problem image' }}</div>
                @endif
            </div>
            <div class="order-1 md:order-2 h-[350px] sm:h-[480px] md:h-[520px] bg-bodybg/10 border border-white/10 shadow-[inset_0_0_50px_rgba(255,255,255,0.1)] backdrop-blur-[30px] rounded-[6px] p-5 md:p-8 flex flex-col justify-center">
                @include('frontend.services._shared.plus')
                @include('frontend.services._shared.badge', ['label' => $s['badge'] ?? 'The Problem'])
                <h2 class="capitalize text-xl sm:text-2xl md:text-3xl lg:text-4xl font-bold text-bodybg font-primary mb-3">{{ $s['h2'] }}</h2>
                <p class="font-secondary font-normal text-sm md:text-base text-bodybg/70 mb-3 md:mb-6">{!! $s['text'] !!}</p>
                @if(!empty($s['cta']))
                <a href="{{ $s['cta_href'] ?? '/contact-us' }}" title="{{ $s['cta'] }}" class="red-arrow-btn group mt-2 pr-10 bg-bodybg text-primary rounded-[6px] h-[40px] w-max px-4 flex items-center justify-center hover:px-6 transition-all duration-300">{{ $s['cta'] }}</a>
                @endif
            </div>
        </div>
    </div>
</section>
