@php
    $colIcons = [
        '<path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14m0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16"/><path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4"/>',
        '<path d="M8 16s6-5.686 6-10A6 6 0 0 0 2 6c0 4.314 6 10 6 10m0-7a3 3 0 1 1 0-6 3 3 0 0 1 0 6"/>',
        '<path d="M3.5 6.5A.5.5 0 0 1 4 7v1a4 4 0 0 0 8 0V7a.5.5 0 0 1 1 0v1a5 5 0 0 1-4.5 4.975V15h3a.5.5 0 0 1 0 1h-7a.5.5 0 0 1 0-1h3v-2.025A5 5 0 0 1 3 8V7a.5.5 0 0 1 .5-.5"/><path d="M10 8a2 2 0 1 1-4 0V3a2 2 0 1 1 4 0zM8 0a3 3 0 0 0-3 3v5a3 3 0 0 0 6 0V3a3 3 0 0 0-3-3"/>',
    ];
@endphp
<section class="py-5 md:py-10">
    <div class="container mx-auto px-3 sm:px-4">
        <div class="mb-4 md:mb-8">
            @include('frontend.services._shared.badge', ['label' => $s['badge'] ?? 'Local Connection'])
            <h2 class="text-[26px] sm:text-[30px] md:text-[34px] lg:text-[40px] leading-none font-primary font-bold text-bodybg mb-2">{{ $s['h2'] }}</h2>
            @if(!empty($s['text']))
            <p class="font-secondary font-normal text-sm sm:text-base text-bodybg/70 max-w-3xl">{!! $s['text'] !!}</p>
            @endif
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-3 md:gap-6 items-stretch">
            <div class="min-h-[320px] md:min-h-[520px] overflow-hidden rounded-[6px]">
                @if(!empty($s['image']))
                <img src="{{ $s['image'] }}" alt="{{ $s['image_alt'] ?? '' }}" width="800" height="600" class="w-full h-full object-cover rounded-[6px]" style="min-height:320px;object-position:{{ $s['image_position'] ?? 'center' }};">
                @else
                <div class="svc-ph w-full h-full min-h-[320px] rounded-[6px]"><!-- SLOT: {{ $s['image_slot'] ?? 'Connect image' }} -->{{ $s['image_slot'] ?? 'Connect image' }}</div>
                @endif
            </div>
            <div class="bg-bodybg/10 border border-white/10 shadow-[inset_0_0_50px_rgba(255,255,255,0.1)] backdrop-blur-[30px] rounded-[6px] p-5 md:p-7 flex flex-col relative h-full">
                @include('frontend.services._shared.plus')
                @if(!empty($s['cols']))
                <div class="flex flex-col gap-5 md:gap-6 justify-center h-full">
                    @foreach($s['cols'] as $i => $col)
                    <div>
                        <div class="flex items-center gap-2.5 mb-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="#FFB237" viewBox="0 0 16 16" class="shrink-0">{!! $colIcons[$i % count($colIcons)] !!}</svg>
                            <h3 class="text-base md:text-lg text-bodybg font-semibold m-0">{{ $col['title'] }}</h3>
                        </div>
                        <p class="font-secondary font-normal text-sm text-bodybg/70 m-0">{!! $col['text'] !!}</p>
                    </div>
                    @endforeach
                </div>
                @endif
            </div>
        </div>
    </div>
</section>
