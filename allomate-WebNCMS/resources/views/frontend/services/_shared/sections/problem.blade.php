<section class="py-5 md:py-10">
    <div class="container mx-auto px-3 sm:px-4">
        <div class="relative overflow-hidden rounded-[6px]">
            @include('frontend.services._shared.plus', ['z' => true])
            @if(!empty($s['image']))
            <figure class="m-0">
                <img width="1600" height="900" src="{{ $s['image'] }}" alt="{{ $s['image_alt'] ?? '' }}" class="w-full h-[380px] sm:h-[450px] md:h-[600px] lg:h-[800px] object-cover block" style="object-position:{{ $s['image_position'] ?? 'center' }};filter:brightness(0.72) saturate(0.8) contrast(0.95);">
            </figure>
            @else
            <div class="svc-ph w-full h-[380px] sm:h-[450px] md:h-[600px] lg:h-[800px] rounded-[6px]"><!-- SLOT: {{ $s['image_slot'] ?? 'Problem image' }} -->{{ $s['image_slot'] ?? 'Problem image' }}</div>
            @endif

            {{-- soft dark + theme yellow fade (image soft, not hard) --}}
            <div class="pointer-events-none absolute inset-0 z-[1]" style="background:
                linear-gradient(115deg, rgba(255,178,55,0.08) 0%, rgba(255,178,55,0.18) 40%, rgba(255,178,55,0.42) 70%, rgba(255,200,90,0.5) 100%),
                linear-gradient(to left, rgba(255,178,55,0.4) 0%, rgba(255,140,40,0.15) 30%, transparent 55%),
                linear-gradient(to top, rgba(8,5,1,0.55) 0%, rgba(8,5,1,0.2) 40%, transparent 70%);"></div>
            <div class="pointer-events-none absolute -top-16 -right-12 z-[1] w-[65%] h-[85%]" style="background:radial-gradient(ellipse at top right, rgba(255,178,55,0.7) 0%, rgba(255,140,40,0.3) 32%, transparent 60%);"></div>

            <div class="absolute z-[2] bottom-[30px] left-0 sm:left-[10px] md:left-[30px] w-full sm:w-[50%] lg:w-[35%] p-3 md:p-6 rounded-[6px]" style="background:rgba(8,5,1,0.78);backdrop-filter:blur(28px);-webkit-backdrop-filter:blur(28px);box-shadow:0 12px 40px rgba(0,0,0,0.4);">
                <div class="min-h-[250px] md:min-h-[300px] flex flex-col justify-between items-start">
                    @include('frontend.services._shared.badge', ['label' => $s['badge'] ?? 'The Problem'])
                    <h2 class="leading-none capitalize text-2xl md:text-3xl lg:text-4xl xl:text-5xl font-bold font-primary mb-3 sm:mb-5" style="color:#ffffff;">{{ $s['h2'] }}</h2>
                    <p class="font-secondary font-normal text-sm md:text-base mb-3 md:mb-6" style="color:rgba(255,255,255,0.88);">{!! $s['text'] !!}</p>
                    @if(!empty($s['cta']))
                    <a href="{{ $s['cta_href'] ?? '/contact-us' }}" title="{{ $s['cta'] }}" class="red-arrow-btn group mt-4 pr-10 bg-bodybg text-primary rounded-[6px] h-[40px] w-max px-4 flex items-center justify-center hover:px-6 focus:px-7 transition-all duration-300">{{ $s['cta'] }}</a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
