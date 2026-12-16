{{-- small-card: 3 capability cards + lead --}}
<section class="relative text-bodybg py-5 md:py-10 flex items-center">
    <div class="container mx-auto px-3 sm:px-4">
        <div class="mb-2 sm:mb-8 md:mb-16 max-w-4xl">
            <h2 class="capitalize text-xl sm:text-2xl md:text-3xl lg:text-4xl font-bold text-white font-primary">{{ $s['h2'] }}</h2>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="flex flex-col justify-between h-full px-0 sm:px-5 py-4 sm:py-6">
                <div class="h-auto sm:h-[280px] lg:h-[380px] flex flex-col justify-between">
                    <h3 class="mb-3 text-lg sm:text-xl md:text-2xl text-bodybg font-semibold font-primary">{{ $s['lead_title'] ?? 'Our Capabilities' }}</h3>
                    <figure class="relative">
                        @if(!empty($s['lead_image']))
                        <img src="{{ $s['lead_image'] }}" width="400" height="330" alt="{{ $s['lead_alt'] ?? '' }}" class="w-full h-auto sm:h-[230px] lg:h-[330px] rounded-[6px] object-cover">
                        @else
                        <div class="svc-ph w-full h-[230px] lg:h-[330px] rounded-[6px]"><!-- SLOT: {{ $s['lead_slot'] ?? 'Capabilities lead image' }} -->{{ $s['lead_slot'] ?? 'Capabilities image' }}</div>
                        @endif
                        <a href="/contact-us" title="Get Started" class="absolute bottom-2 left-3 group bg-bodybg rounded-[6px] w-[40px] h-[40px] flex items-center justify-center hover:w-[70px] transition-all duration-300">
                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 16 16" fill="currentColor" class="bi bi-arrow-right-short text-[#212529]"><path fill-rule="evenodd" d="M4 8a.5.5 0 0 1 .5-.5h5.793L8.146 5.354a.5.5 0 1 1 .708-.708l3 3a.5.5 0 0 1 0 .708l-3 3a.5.5 0 0 1-.708-.708L10.293 8.5H4.5A.5.5 0 0 1 4 8"></path></svg>
                        </a>
                    </figure>
                </div>
            </div>
            @foreach(($s['cards'] ?? []) as $card)
            <div class="svc-hover-card svc-hover-black flex flex-col justify-between h-full px-5 py-4 sm:py-6 rounded-[6px] bg-bodybg/10 border border-white/10 shadow-[inset_0_0_50px_rgba(255,255,255,0.1)] backdrop-blur-[15px] relative">
                @include('frontend.services._shared.plus')
                <div class="h-[200px] sm:h-[280px] lg:h-[380px] flex flex-col justify-between">
                    <div class="w-[40px] sm:w-[60px] h-[40px] sm:h-[60px] mb-1 rounded-full flex items-center justify-center" style="background:rgba(255,178,55,0.15);">
                        <span class="text-[#FFB237] font-bold text-lg">{{ $loop->iteration }}</span>
                    </div>
                    <div>
                        <h3 class="text-lg sm:text-xl md:text-2xl text-white font-semibold mb-1">{{ $card['title'] }}</h3>
                        <p class="font-secondary font-normal text-sm sm:text-base text-bodybg/70">{{ $card['text'] }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
