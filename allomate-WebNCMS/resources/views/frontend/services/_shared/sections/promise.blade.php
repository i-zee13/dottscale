<section class="py-5 md:py-10">
    <div class="container mx-auto px-3 sm:px-4">
        <div class="relative">
            @include('frontend.services._shared.plus', ['z' => true])
            @if(!empty($s['image']))
            <figure class="m-0">
                <img width="1600" height="900" src="{{ $s['image'] }}" alt="{{ $s['image_alt'] ?? '' }}" class="w-full h-[380px] sm:h-[450px] md:h-[600px] lg:h-[800px] object-cover rounded-[6px] block" style="object-position:{{ $s['image_position'] ?? 'center' }};">
            </figure>
            @else
            <div class="svc-ph w-full h-[380px] sm:h-[450px] md:h-[600px] lg:h-[800px] rounded-[6px]"><!-- SLOT: {{ $s['image_slot'] ?? 'Promise image' }} -->{{ $s['image_slot'] ?? 'Promise image' }}</div>
            @endif
            <div class="pointer-events-none absolute inset-0 rounded-[6px]" style="background:linear-gradient(125deg,rgba(255,178,55,0.38) 0%,rgba(255,140,40,0.18) 28%,rgba(255,178,55,0.06) 48%,transparent 68%),linear-gradient(to left,rgba(255,178,55,0.28) 0%,rgba(255,140,40,0.12) 22%,transparent 48%),linear-gradient(to top,rgba(8,5,1,0.45) 0%,transparent 42%);"></div>
            <div class="pointer-events-none absolute -top-12 -right-8 w-[58%] h-[72%] opacity-80" style="background:radial-gradient(ellipse at top right,rgba(255,178,55,0.55) 0%,rgba(255,140,40,0.22) 35%,transparent 62%);"></div>
            <div class="pointer-events-none absolute top-0 right-0 bottom-0 w-[42%] rounded-r-[6px]" style="background:linear-gradient(to left,rgba(255,178,55,0.35) 0%,rgba(255,140,40,0.14) 40%,transparent 100%);"></div>
            <div class="pointer-events-none absolute bottom-0 left-0 right-0 h-[45%] rounded-b-[6px]" style="background:linear-gradient(to top,rgba(255,178,55,0.12) 0%,transparent 70%);"></div>

            <div class="absolute z-[2] bottom-[30px] left-0 sm:left-[10px] md:left-[30px] w-full sm:w-[50%] lg:w-[35%] p-3 md:p-6 bg-bodybg/5 sm:bg-bodybg/10 backdrop-blur-[15px] sm:backdrop-blur-[40px] rounded-[6px] border border-[#FFB237]/35" style="box-shadow:0 0 40px rgba(255,178,55,0.12),inset 0 0 0 1px rgba(255,178,55,0.15);">
                <div class="min-h-[250px] md:min-h-[300px] flex flex-col justify-between items-start">
                    @include('frontend.services._shared.badge', ['label' => $s['badge'] ?? 'Our Promise', 'tone' => 'light'])
                    <h2 class="leading-none capitalize text-2xl md:text-3xl lg:text-4xl xl:text-5xl font-bold text-bodybg font-primary mb-3 sm:mb-5">{{ $s['h2'] }}</h2>
                    <p class="font-secondary font-normal text-sm md:text-base text-bodybg/70 mb-3 md:mb-6">{!! $s['text'] !!}</p>
                    @if(!empty($s['cta']))
                    <a href="{{ $s['cta_href'] ?? '/contact-us' }}" title="{{ $s['cta'] }}" class="red-arrow-btn group mt-4 pr-10 bg-bodybg text-primary rounded-[6px] h-[40px] w-max px-4 flex items-center justify-center hover:px-6 focus:px-7 transition-all duration-300">{{ $s['cta'] }}</a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
