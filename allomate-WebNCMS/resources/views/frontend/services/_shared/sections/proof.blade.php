<section class="py-5 md:py-10 home-video-3-section">
    <div class="container mx-auto px-3 sm:px-4">
        <div class="w-full md:w-[70%] lg:w-[60%] m-auto text-center mb-3 md:mb-8 flex items-center justify-center flex-col">
            @include('frontend.services._shared.badge', ['label' => $s['badge'] ?? 'Built Around Real Business Needs'])
            <h2 class="capitalize text-xl sm:text-2xl md:text-3xl lg:text-4xl font-bold text-white font-primary mb-1.5 md:mb-3">{{ $s['h2'] }}</h2>
            <p class="font-secondary font-normal text-sm sm:text-base text-bodybg/70 mb-2">{{ $s['text'] ?? '' }}</p>
        </div>
        <div class="proof-bento grid grid-cols-1 gap-3 md:gap-6 m-auto">
            @foreach(['challenge','fix','outcome','approach'] as $key)
            @php $card = $s[$key] ?? null; @endphp
            @if($card)
            <div class="svc-hover-card proof-{{ $key === 'challenge' ? 'stat-left' : ($key === 'fix' ? 'img-left' : ($key === 'outcome' ? 'stat-right' : 'img-right')) }} order-{{ $loop->iteration }} justify-between bg-bodybg/10 border border-white/10 shadow-[inset_0_0_50px_rgba(255,255,255,0.1)] backdrop-blur-[30px] rounded-[6px] p-[14px] md:p-[20px] flex flex-col content-baseline relative text-left {{ in_array($key, ['fix','approach']) ? 'min-h-[230px]' : '' }}">
                <span class="text-[#FFB237]">@include('frontend.services._shared.plus')</span>
                <h2 class="uppercase text-[20px] md:text-[24px] font-semibold text-bodybg mb-1">{{ $card['title'] }}</h2>
                <p class="font-secondary font-normal text-sm sm:text-base text-bodybg/70">{{ $card['text'] }}</p>
            </div>
            @endif
            @endforeach
            <div class="proof-mid order-5 relative w-full min-h-[230px] sm:min-h-[288px] overflow-hidden rounded-[6px]">
                @if(!empty($s['mid_image']))
                <img src="{{ $s['mid_image'] }}" alt="{{ $s['mid_alt'] ?? '' }}" class="w-full h-full object-cover" style="object-position:center 20%" width="736" height="1308">
                @else
                <div class="svc-ph w-full h-full min-h-[230px]"><!-- SLOT: {{ $s['mid_slot'] ?? 'Proof mid image' }} -->{{ $s['mid_slot'] ?? 'Proof mid image' }}</div>
                @endif
            </div>
        </div>
        @if(!empty($s['cta']))
        <div class="mt-5 md:mt-8 text-center">
            <a href="{{ $s['cta_href'] ?? '/contact-us' }}" title="{{ $s['cta'] }}" class="red-arrow-btn group bg-bodybg text-primary rounded-[6px] h-[40px] px-6 inline-flex items-center justify-center hover:px-8 transition-all duration-300">{{ $s['cta'] }}</a>
        </div>
        @endif
    </div>
</section>
