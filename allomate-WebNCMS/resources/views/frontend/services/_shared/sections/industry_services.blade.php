{{-- small-card: industry SEO — text cards or image cards --}}
@php $textMode = !empty($s['mode']) && $s['mode'] === 'text'; @endphp
<section class="py-5 md:py-10">
    <div class="container mx-auto px-3 sm:px-4">
        @if($textMode)
        <div class="w-full">
            <div class="text-center mb-8 md:mb-10 max-w-3xl mx-auto">
                <h2 class="font-primary font-bold text-2xl sm:text-3xl md:text-4xl mb-3 text-bodybg">{{ $s['h2'] }}</h2>
                @if(!empty($s['text']))
                <p class="font-secondary text-sm sm:text-base text-bodybg/70 m-0">{{ $s['text'] }}</p>
                @endif
            </div>
            <div class="svc-ind-text-grid">
                @foreach(($s['cards'] ?? []) as $card)
                <div class="svc-ind-text-card relative">
                    @include('frontend.services._shared.plus')
                    <h3 class="font-primary font-bold text-base md:text-lg m-0 mb-2" style="color:#0B1B33;">{{ $card['title'] }}</h3>
                    <p class="font-secondary text-sm m-0" style="color:#5A6578;">{{ $card['text'] ?? '' }}</p>
                </div>
                @endforeach
            </div>
            @if(!empty($s['footer']))
            <p class="font-secondary text-sm sm:text-base text-bodybg/70 text-center mt-8 md:mt-10 m-0">{!! $s['footer'] !!}</p>
            @endif
        </div>
        <style>
        .svc-ind-text-grid{display:grid;grid-template-columns:1fr;gap:16px}
        @media (min-width:640px){
          .svc-ind-text-grid{grid-template-columns:1fr 1fr;gap:18px}
        }
        @media (min-width:1024px){
          .svc-ind-text-grid{grid-template-columns:1fr 1fr 1fr;gap:20px}
        }
        .svc-ind-text-card{
          background:#fff;
          border-radius:10px;
          padding:22px 36px 22px 26px;
          box-sizing:border-box;
          height:100%;
          border-left:4px solid #FFB237;
          box-shadow:0 8px 28px rgba(0,0,0,.18);
        }
        .svc-ind-text-card .plus-icon2{fill:#FFB237;color:#FFB237;opacity:1}
        </style>
        @else
        <div class="w-full rounded-[16px] border border-white/10 bg-bodybg/10 shadow-[inset_0_0_50px_rgba(255,255,255,0.06)] backdrop-blur-[30px] p-6 sm:p-8 md:p-12 box-border">
            <div class="text-center mb-8 md:mb-12 max-w-3xl mx-auto">
                <h2 class="font-primary font-bold text-xl sm:text-2xl md:text-3xl uppercase tracking-wide mb-3 text-bodybg">{{ $s['h2'] }}</h2>
                <p class="font-secondary text-sm sm:text-base text-bodybg/70">{{ $s['text'] ?? '' }}</p>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 md:gap-6">
                @foreach(($s['cards'] ?? []) as $i => $card)
                <div class="svc-hover-card industry-card group overflow-hidden rounded-[16px] border border-white/10 bg-bodybg/10 backdrop-blur-[20px] shadow-[inset_0_0_40px_rgba(255,255,255,0.04)] p-4 md:p-5 flex flex-col items-center text-center transition-all duration-300" style="border-radius:16px;">
                    <h3 class="font-primary font-bold text-sm md:text-base uppercase tracking-wide mb-3 text-bodybg">{{ $card['title'] }}</h3>
                    <div class="relative w-full mb-2 overflow-hidden rounded-[14px]">
                        @if(!empty($card['image']))
                        <img src="{{ $card['image'] }}" alt="{{ $card['image_alt'] ?? $card['title'] }}" class="w-full h-[160px] sm:h-[180px] object-cover rounded-[14px]" width="640" height="360" style="border-radius:14px;">
                        @else
                        <div class="svc-ph w-full h-[160px] sm:h-[180px] rounded-[14px]"><!-- SLOT: {{ $card['image_slot'] ?? ('Industry '.($i+1)) }} -->{{ $card['image_slot'] ?? $card['title'] }}</div>
                        @endif
                        <a href="{{ $card['href'] ?? '/contact-us' }}" title="Learn more" class="industry-cta absolute left-1/2 -translate-x-1/2 -bottom-4 inline-flex items-center justify-center rounded-full bg-[#0B1B33] text-white text-[11px] font-primary font-semibold uppercase tracking-wide px-5 h-[34px] transition-colors duration-300">Learn More</a>
                    </div>
                    <div class="h-5"></div>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</section>
