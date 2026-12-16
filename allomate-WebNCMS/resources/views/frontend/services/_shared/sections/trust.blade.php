<section class="py-5 md:py-10">
    <div class="container mx-auto px-3 sm:px-4">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-3 md:gap-6 items-stretch">
            <div class="min-h-[450px] md:min-h-[600px] bg-bodybg/10 border border-white/10 shadow-[inset_0_0_50px_rgba(255,255,255,0.1)] backdrop-blur-[30px] rounded-[6px] p-5 md:p-8 flex flex-col justify-between relative">
                <div>
                    @include('frontend.services._shared.badge', ['label' => $s['badge'] ?? 'Trust First', 'tone' => 'light'])
                    <h2 class="leading-none capitalize text-2xl md:text-3xl lg:text-4xl font-bold text-bodybg font-primary mb-3 sm:mb-5">{{ $s['h2'] }}</h2>
                    <p class="font-secondary font-normal text-sm md:text-base text-bodybg/70 mb-4 md:mb-6">{{ $s['text'] ?? '' }}</p>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">
                    @foreach(($s['points'] ?? []) as $pt)
                    <div class="svc-hover-card rounded-[6px] border border-white/10 bg-bodybg/10 p-3 md:p-4">
                        <h3 class="text-base md:text-lg text-bodybg font-semibold mb-1.5 md:mb-2">{{ $pt['title'] }}</h3>
                        <p class="font-secondary font-normal text-sm text-bodybg/70 m-0">{{ $pt['text'] }}</p>
                    </div>
                    @endforeach
                </div>
            </div>
            <div class="min-h-[350px] sm:min-h-[480px] md:min-h-[600px]">
                @if(!empty($s['image']))
                <img width="500" height="600" src="{{ $s['image'] }}" alt="{{ $s['image_alt'] ?? '' }}" class="w-full h-full object-cover rounded-[6px]">
                @else
                <div class="svc-ph w-full h-full min-h-[350px] rounded-[6px]"><!-- SLOT: {{ $s['image_slot'] ?? 'Trust image' }} -->{{ $s['image_slot'] ?? 'Trust image' }}</div>
                @endif
            </div>
        </div>
    </div>
</section>
