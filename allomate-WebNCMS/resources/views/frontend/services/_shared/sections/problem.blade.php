<section class="py-5 md:py-10">
    <div class="container mx-auto px-3 sm:px-4">
        <div class="relative">
            @include('frontend.services._shared.plus', ['z' => true])
            @if(!empty($s['image']))
            <figure class="m-0">
                <img width="1600" height="900" src="{{ $s['image'] }}" alt="{{ $s['image_alt'] ?? '' }}" class="w-full h-[380px] sm:h-[450px] md:h-[600px] lg:h-[800px] object-cover rounded-[6px] block" style="object-position:{{ $s['image_position'] ?? 'center' }};">
            </figure>
            @else
            <div class="svc-ph w-full h-[380px] sm:h-[450px] md:h-[600px] lg:h-[800px] rounded-[6px]"><!-- SLOT: {{ $s['image_slot'] ?? 'Problem image' }} -->{{ $s['image_slot'] ?? 'Problem image' }}</div>
            @endif
            {{-- live theme jaisa yellow beam (image load se pehle wala shade) --}}
            <div class="pointer-events-none absolute inset-0 rounded-[6px] overflow-hidden">
                <div class="absolute -top-20 -right-10 w-[70%] h-[90%] opacity-90" style="background:radial-gradient(ellipse 80% 70% at 100% 0%,rgba(255,178,55,0.65) 0%,rgba(255,140,40,0.28) 28%,transparent 58%);"></div>
                <div class="absolute top-0 right-0 w-[55%] h-full" style="background:linear-gradient(115deg,transparent 0%,transparent 35%,rgba(255,178,55,0.2) 55%,rgba(255,178,55,0.45) 78%,rgba(255,200,80,0.35) 100%);"></div>
                <div class="absolute inset-0" style="background:linear-gradient(to top,rgba(8,5,1,0.3) 0%,transparent 45%);"></div>
            </div>

            <div class="absolute bottom-[30px] left-0 sm:left-[10px] md:left-[30px] w-full sm:w-[50%] lg:w-[35%] p-3 md:p-6 rounded-[6px] z-[2]" style="background:rgba(8,5,1,0.72);backdrop-filter:blur(28px);-webkit-backdrop-filter:blur(28px);box-shadow:0 12px 40px rgba(0,0,0,0.35);">
                <div class="min-h-[250px] md:min-h-[300px] flex flex-col justify-between items-start">
                    @include('frontend.services._shared.badge', ['label' => $s['badge'] ?? 'The Problem'])
                    <h2 class="leading-none capitalize text-2xl md:text-3xl lg:text-4xl xl:text-5xl font-bold text-white font-primary mb-3 sm:mb-5">{{ $s['h2'] }}</h2>
                    <p class="font-secondary font-normal text-sm md:text-base text-white/85 mb-3 md:mb-6">{!! $s['text'] !!}</p>
                    @if(!empty($s['cta']))
                    <a href="{{ $s['cta_href'] ?? '/contact-us' }}" title="{{ $s['cta'] }}" class="red-arrow-btn group mt-4 pr-10 bg-bodybg text-primary rounded-[6px] h-[40px] w-max px-4 flex items-center justify-center hover:px-6 focus:px-7 transition-all duration-300">{{ $s['cta'] }}</a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
