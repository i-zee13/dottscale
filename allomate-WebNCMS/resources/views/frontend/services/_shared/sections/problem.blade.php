<section class="py-5 md:py-10">
    <div class="container mx-auto px-3 sm:px-4">
        <div class="relative">
            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="currentColor" viewBox="0 0 16 16" class="inline-flex plus-icon1 z-[10]">
                <path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4"></path>
            </svg>
            @if(!empty($s['image']))
            <figure class="m-0">
                <img width="1600" height="900" src="{{ $s['image'] }}" alt="{{ $s['image_alt'] ?? '' }}" class="w-full h-[380px] sm:h-[450px] md:h-[600px] lg:h-[800px] object-cover rounded-[6px]" style="object-position:{{ $s['image_position'] ?? 'center' }};">
            </figure>
            @else
            <div class="svc-ph w-full h-[380px] sm:h-[450px] md:h-[600px] lg:h-[800px] rounded-[6px]"><!-- SLOT: {{ $s['image_slot'] ?? 'Problem image' }} -->{{ $s['image_slot'] ?? 'Problem image' }}</div>
            @endif
            {{-- halka theme yellow: right + bottom --}}
            <div class="pointer-events-none absolute inset-0 rounded-[6px]" style="background:linear-gradient(to left,rgba(255,178,55,0.18) 0%,rgba(255,178,55,0.06) 25%,transparent 48%),linear-gradient(to top,rgba(255,178,55,0.28) 0%,rgba(255,178,55,0.1) 22%,transparent 48%);"></div>

            <div class="absolute bottom-[30px] left-0 sm:left-[10px] md:left-[30px] w-full sm:w-[50%] lg:w-[35%] p-3 md:p-6 rounded-[6px] z-[2]" style="background:rgba(8,5,1,0.75);backdrop-filter:blur(40px);-webkit-backdrop-filter:blur(40px);">
                <div class="min-h-[250px] md:min-h-[300px] flex flex-col justify-between items-start">
                    <div class="font-primary inline-block bg-white/10 backdrop-blur-[40px] text-white text-[11px] rounded-[6px] pr-4 pl-2 py-1 mb-3 md:mb-5 uppercase tracking-[2px]">
                        <p><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="#FFB237" viewBox="0 0 16 16" class="inline-flex"><path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4"></path></svg> {{ $s['badge'] ?? 'The Problem' }}</p>
                    </div>
                    <h2 class="leading-none capitalize text-2xl md:text-3xl lg:text-4xl xl:text-5xl font-bold font-primary mb-3 sm:mb-5" style="color:#fff;">{{ $s['h2'] }}</h2>
                    <p class="font-secondary font-normal text-sm md:text-base mb-3 md:mb-6" style="color:rgba(255,255,255,0.85);">{!! $s['text'] !!}</p>
                    @if(!empty($s['cta']))
                    <a href="{{ $s['cta_href'] ?? '/contact-us' }}" title="{{ $s['cta'] }}" class="red-arrow-btn group mt-4 pr-10 bg-bodybg text-primary rounded-[6px] h-[40px] w-max px-4 flex items-center justify-center hover:px-6 focus:px-7 transition-all duration-300">{{ $s['cta'] }}</a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
