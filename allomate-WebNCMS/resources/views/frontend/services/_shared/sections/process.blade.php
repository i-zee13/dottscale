<section class="py-5 md:py-10">
    <div class="container mx-auto px-3 sm:px-4">
        <div class="grid grid-cols-12 gap-3 sm:gap-5">
            <div class="group col-span-12 sm:col-span-5">
                <div class="sticky top-20">
                    <div class="inline-block">
                        @include('frontend.services._shared.badge', ['label' => $s['badge'] ?? 'Our Process'])
                        <h2 class="capitalize text-xl sm:text-2xl md:text-3xl lg:text-4xl font-bold text-bodybg font-primary mb-2 flex">{{ $s['h2'] }}</h2>
                        <p class="font-secondary font-normal text-sm sm:text-base text-bodybg/70 mb-3">{{ $s['text'] ?? '' }}</p>
                        @if(!empty($s['cta']))
                        <a href="{{ $s['cta_href'] ?? '/contact-us' }}" title="{{ $s['cta'] }}" class="red-arrow-btn group bg-bodybg text-primary rounded-[6px] h-[40px] w-max px-4 flex items-center justify-center hover:px-6 transition-all duration-300">{{ $s['cta'] }}</a>
                        @endif
                    </div>
                </div>
            </div>
            <div class="group col-span-12 sm:col-span-7">
                @foreach(($s['steps'] ?? []) as $step)
                <div class="svc-hover-card relative stick-tab flex flex-col p-3 md:p-6 bg-bodybg/10 border border-white/10 shadow-[inset_0_0_50px_rgba(255,255,255,0.1)] backdrop-blur-[30px] rounded-[6px] mb-3">
                    @include('frontend.services._shared.plus', ['z' => true])
                    <div class="flex items-center mb-3">
                        <div class="flex justify-center items-center w-[50px] md:w-[60px] h-[50px] md:h-[60px] bg-bodybg/10 backdrop-blur-[20px] font-semibold text-bodybg text-lg sm:text-xl rounded-full">{{ $step['n'] }}</div>
                        <h3 class="text-lg sm:text-xl md:text-2xl text-bodybg ml-2 md:ml-3">{{ $step['title'] }}</h3>
                    </div>
                    <p class="font-secondary font-normal text-base md:text-lg text-bodybg/70">{{ $step['text'] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
