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
                    <h2 class="leading-tight capitalize font-bold font-primary mb-3 sm:mb-5" style="color:#fff;font-size:36px;line-height:1.2;">{{ $s['h2'] }}</h2>
                    <p class="font-secondary font-normal text-sm md:text-base mb-3 md:mb-6" style="color:rgba(255,255,255,0.85);">{!! $s['text'] !!}</p>
                    @if(!empty($s['cta']))
                    <a href="{{ $s['cta_href'] ?? '/contact-us' }}" title="{{ $s['cta'] }}" class="red-arrow-btn group mt-4 pr-10 bg-bodybg text-primary rounded-[6px] h-[40px] w-max px-4 flex items-center justify-center hover:px-6 focus:px-7 transition-all duration-300">{{ $s['cta'] }}</a>
                    @endif
                </div>
            </div>
        </div>
        @if(!empty($s['cards']))
        @php
            $problemIcons = [
                '<path d="M8 16s6-5.686 6-10A6 6 0 0 0 2 6c0 4.314 6 10 6 10m0-7a3 3 0 1 1 0-6 3 3 0 0 1 0 6"/>',
                '<path d="M2.97 1.35A1 1 0 0 1 3.73 1h8.54a1 1 0 0 1 .76.35l2.609 3.044A1.5 1.5 0 0 1 16 5.37v.255a2.375 2.375 0 0 1-4.25 1.458A2.37 2.37 0 0 1 9.875 8 2.37 2.37 0 0 1 8 7.083 2.37 2.37 0 0 1 6.125 8a2.37 2.37 0 0 1-1.875-.917A2.375 2.375 0 0 1 0 5.625V5.37a1.5 1.5 0 0 1 .361-.976zm1.36 1.15-.094.08.094-.08zm-.094.08a.5.5 0 0 0-.094.08L1.5 5.37v.255a1.375 1.375 0 0 0 2.75 0V5h1.5v.625a1.375 1.375 0 0 0 2.75 0V5h1.5v.625a1.375 1.375 0 0 0 2.75 0V5.37l-1.736-2.79A.05.05 0 0 0 12.27 2H3.73a.05.05 0 0 0-.028.01L2.236 4.79z"/><path d="M1.5 8.5A.5.5 0 0 1 2 8h12a.5.5 0 0 1 .5.5v6a1.5 1.5 0 0 1-1.5 1.5H2.5A1.5 1.5 0 0 1 1 15z"/>',
                '<path d="M14 1a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1H2a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1zM2 0a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2z"/><path d="M6.854 4.646a.5.5 0 1 0-.708.708L7.293 6.5 6.146 7.646a.5.5 0 1 0 .708.708l1.5-1.5a.5.5 0 0 0 0-.708zm2.292 0a.5.5 0 0 0 0 .708L7.707 6.5l1.439 1.438a.5.5 0 0 0 .708-.708l-1.5-1.5a.5.5 0 0 0-.708 0"/><path d="M4 10a.5.5 0 0 1 .5-.5h7a.5.5 0 0 1 0 1h-7A.5.5 0 0 1 4 10m0 2a.5.5 0 0 1 .5-.5h4a.5.5 0 0 1 0 1h-4A.5.5 0 0 1 4 12"/>',
                '<path d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"/>',
                '<path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001q.044.06.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1 1 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0"/>',
            ];
            $topCards = array_slice($s['cards'], 0, 3);
            $bottomCards = array_slice($s['cards'], 3);
        @endphp
        <div class="mt-5 md:mt-6 space-y-4 lg:space-y-5">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 lg:gap-5">
                @foreach($topCards as $i => $card)
                <div class="svc-hover-card bg-white rounded-[6px] p-4 md:p-5 flex flex-col h-full relative">
                    <div class="mb-3 w-10 h-10 rounded-full flex items-center justify-center" style="background:rgba(255,178,55,0.15);">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#FFB237" viewBox="0 0 16 16">{!! $problemIcons[$i] !!}</svg>
                    </div>
                    <h3 class="text-base md:text-lg text-primary font-semibold mb-2">{{ $card['title'] }}</h3>
                    <p class="font-secondary font-normal text-sm text-primary/80 m-0">{{ $card['text'] }}</p>
                </div>
                @endforeach
            </div>
            @if(count($bottomCards))
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 lg:gap-5">
                @foreach($bottomCards as $i => $card)
                <div class="svc-hover-card bg-white rounded-[6px] p-4 md:p-5 flex flex-col h-full relative">
                    <div class="mb-3 w-10 h-10 rounded-full flex items-center justify-center" style="background:rgba(255,178,55,0.15);">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#FFB237" viewBox="0 0 16 16">{!! $problemIcons[$i + 3] !!}</svg>
                    </div>
                    <h3 class="text-base md:text-lg text-primary font-semibold mb-2">{{ $card['title'] }}</h3>
                    <p class="font-secondary font-normal text-sm text-primary/80 m-0">{{ $card['text'] }}</p>
                </div>
                @endforeach
            </div>
            @endif
        </div>
        @endif
    </div>
</section>
