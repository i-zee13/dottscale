@php
    $colIcons = [
        // phone — buyers on mobile
        '<path d="M11 1a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1zM5 0a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2z"/><path d="M8 14a1 1 0 1 0 0-2 1 1 0 0 0 0 2"/>',
        // map — map results
        '<path fill-rule="evenodd" d="M15.817.113A.5.5 0 0 1 16 .5v14a.5.5 0 0 1-.402.49l-5 1a.5.5 0 0 1-.196 0L5.5 15.01l-4.902.98A.5.5 0 0 1 0 15.5v-14a.5.5 0 0 1 .402-.49l5-1a.5.5 0 0 1 .196 0L10.5.99l4.902-.98a.5.5 0 0 1 .415.103M10 1.91l-4-.8v12.98l4 .8zm1 12.98 4-.8V1.11l-4 .8zm-6-.8V1.11l-4 .8v12.98z"/>',
        // soundwave — voice search
        '<path fill-rule="evenodd" d="M8.5 1.5A.5.5 0 0 1 9 2v12a.5.5 0 0 1-1 0V2a.5.5 0 0 1 .5-.5m-3 2A.5.5 0 0 1 6 4v8a.5.5 0 0 1-1 0V4a.5.5 0 0 1 .5-.5m6 0a.5.5 0 0 1 .5.5v8a.5.5 0 0 1-1 0V4a.5.5 0 0 1 .5-.5m-9 2A.5.5 0 0 1 3 6v4a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m12 0a.5.5 0 0 1 .5.5v4a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5"/>',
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
            <div class="overflow-hidden rounded-[6px] h-full min-h-[240px] md:min-h-0">
                @if(!empty($s['image']))
                <img src="{{ $s['image'] }}" alt="{{ $s['image_alt'] ?? '' }}" width="735" height="490" class="w-full h-full object-cover rounded-[6px]" style="object-position:{{ $s['image_position'] ?? 'center' }};">
                @else
                <div class="svc-ph w-full h-full min-h-[240px] rounded-[6px]"><!-- SLOT: {{ $s['image_slot'] ?? 'Connect image' }} -->{{ $s['image_slot'] ?? 'Connect image' }}</div>
                @endif
            </div>
            <div class="border border-white/10 shadow-[inset_0_0_50px_rgba(255,255,255,0.06)] backdrop-blur-[30px] rounded-[6px] p-5 md:p-7 flex flex-col relative h-full" style="background:rgba(8,5,1,0.55);">
                @include('frontend.services._shared.plus')
                @if(!empty($s['cols']))
                <div class="flex flex-col gap-6 md:gap-8 h-full">
                    @foreach($s['cols'] as $i => $col)
                    <div class="flex items-stretch gap-4">
                        <div class="shrink-0 flex items-center justify-center self-stretch">
                            <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="#FF8A00" viewBox="0 0 16 16" class="shrink-0">{!! $colIcons[$i % count($colIcons)] !!}</svg>
                        </div>
                        <div class="min-w-0 flex-1">
                            <h3 class="text-lg md:text-xl text-bodybg font-semibold m-0 leading-snug mb-2">{{ $col['title'] }}</h3>
                            <p class="font-secondary font-normal text-sm md:text-base text-bodybg/70 m-0">{!! $col['text'] !!}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
                @endif
            </div>
        </div>
    </div>
</section>
