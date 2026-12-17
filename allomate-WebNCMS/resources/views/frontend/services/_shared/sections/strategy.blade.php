@php
    $icons = [
        '/cms-uploads/f3339662476fec39b666d65806de8eaa31e35b52/resource-allocation.svg',
        '/cms-uploads/bff9a0521debe6d2337eabd5c337fecd004e4af5/retailer.svg',
        '/cms-uploads/cd23a56b81256350930a3a8671a239f9ba034785/proptech.svg',
        '/cms-uploads/0842435680d5069cb3be5dad293f55d6eb8a1e01/planning-(1).svg',
        '/cms-uploads/46003e3fe7d032fbe54695de2a524aed0ae743ff/dash.svg',
        '/cms-uploads/1e3275d6cf97c5a59dd339c71a514884f705c98f/training.svg',
    ];
@endphp
<section class="py-5 md:py-10">
    <div class="container mx-auto px-3 sm:px-4">
        <div class="mb-4 md:mb-8">
            @include('frontend.services._shared.badge', ['label' => $s['badge'] ?? 'Local Strategy'])
            <h2 class="text-[26px] sm:text-[30px] md:text-[34px] lg:text-[40px] leading-none font-primary font-bold text-bodybg mb-2">{{ $s['h2'] }}</h2>
            <p class="font-secondary font-normal text-sm sm:text-base text-bodybg/70 max-w-3xl">{{ $s['text'] ?? '' }}</p>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 md:gap-6">
            @foreach(($s['cards'] ?? []) as $i => $card)
            <div class="svc-hover-card bg-bodybg/10 backdrop-blur-[40px] rounded-[6px] p-[20px] md:p-[30px] flex flex-col h-full relative">
                @include('frontend.services._shared.plus')
                <div class="mb-6 flex">
                    <figure>
                        <img width="30" height="30" src="{{ $card['icon'] ?? $icons[$i % count($icons)] }}" alt="" class="w-[30px] h-[30px]">
                    </figure>
                </div>
                <h3 class="text-base sm:text-xl font-semibold text-bodybg font-primary mb-1">{{ $card['title'] }}</h3>
                <p class="font-secondary font-normal text-sm sm:text-base text-bodybg m-0">{!! $card['text'] !!}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>
