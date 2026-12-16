<section class="py-5 md:py-10">
    <div class="container mx-auto px-3 sm:px-4">
        <div class="relative">
            @if(!empty($s['image']))
            <figure class="m-0">
                <img width="1600" height="900" src="{{ $s['image'] }}" alt="{{ $s['image_alt'] ?? '' }}" class="w-full h-[380px] sm:h-[450px] md:h-[600px] lg:h-[800px] object-cover rounded-[6px] block" style="object-position:{{ $s['image_position'] ?? 'center' }};">
            </figure>
            @else
            <div class="svc-ph w-full h-[380px] sm:h-[450px] md:h-[600px] lg:h-[800px] rounded-[6px]"><!-- SLOT: {{ $s['image_slot'] ?? 'Problem image' }} -->{{ $s['image_slot'] ?? 'Problem image' }}</div>
            @endif
            <div class="pointer-events-none absolute inset-0 rounded-[6px]" style="background:linear-gradient(to left,rgba(255,178,55,0.22) 0%,transparent 42%),linear-gradient(to top,rgba(8,5,1,0.35) 0%,transparent 40%);"></div>
            <div class="pointer-events-none absolute -top-10 right-0 w-[55%] h-[70%] opacity-75" style="background:radial-gradient(ellipse at top right,rgba(255,178,55,0.45) 0%,rgba(255,140,40,0.15) 40%,transparent 65%);"></div>

            <div class="absolute z-[2] bottom-[30px] left-0 sm:left-[10px] md:left-[30px] w-full sm:w-[52%] lg:w-[38%] p-3 md:p-6 rounded-[6px]" style="background:rgba(8,5,1,0.88);backdrop-filter:blur(28px);-webkit-backdrop-filter:blur(28px);box-shadow:0 12px 40px rgba(0,0,0,0.45);">
                <div class="flex flex-col items-start">
                    @include('frontend.services._shared.badge', ['label' => $s['badge'] ?? 'The Problem'])
                    <h2 class="leading-tight capitalize text-2xl md:text-3xl lg:text-4xl font-bold text-white font-primary mb-3 sm:mb-4">{{ $s['h2'] }}</h2>
                    <p class="font-secondary font-normal text-sm md:text-base text-white/85 mb-3 md:mb-5">{!! $s['text'] !!}</p>
                    @if(!empty($s['cta']))
                    <a href="{{ $s['cta_href'] ?? '/contact-us' }}" title="{{ $s['cta'] }}" class="red-arrow-btn group pr-10 bg-bodybg text-primary rounded-[6px] h-[40px] w-max px-4 flex items-center justify-center hover:px-6 focus:px-7 transition-all duration-300">{{ $s['cta'] }}</a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
