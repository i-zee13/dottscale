<section class="py-5 md:py-10">
    <div class="container mx-auto px-3 sm:px-4">
        <div class="grid grid-cols-12 gap-3 sm:gap-5">
            <div class="col-span-12 sm:col-span-5">
                <div class="sticky top-20">
                    @include('frontend.services._shared.badge', ['label' => $s['badge'] ?? 'FAQs'])
                    <h2 class="capitalize text-xl sm:text-2xl md:text-3xl lg:text-4xl font-bold text-bodybg font-primary mb-2">{{ $s['h2'] ?? 'Frequently Asked Questions' }}</h2>
                    <p class="font-secondary font-normal text-sm sm:text-base text-bodybg/70 mb-3">{{ $s['text'] ?? '' }}</p>
                    @if(!empty($s['cta']))
                    <a href="{{ $s['cta_href'] ?? '/contact-us' }}" title="{{ $s['cta'] }}" class="red-arrow-btn group bg-bodybg text-primary rounded-[6px] h-[40px] w-max px-4 flex items-center justify-center hover:px-6 transition-all duration-300">{{ $s['cta'] }}</a>
                    @endif
                </div>
            </div>
            <div class="col-span-12 sm:col-span-7">
                <div class="space-y-3">
                    @foreach(($s['items'] ?? []) as $faq)
                    <details class="group bg-bodybg/10 border border-white/10 shadow-[inset_0_0_50px_rgba(255,255,255,0.1)] backdrop-blur-[30px] rounded-[6px] p-4 md:p-5 open:pb-4" @if($loop->first) open @endif>
                        <summary class="flex items-center justify-between cursor-pointer list-none font-primary text-base md:text-lg text-bodybg font-semibold">
                            <span>{{ $faq['q'] }}</span>
                            <span class="ml-3 text-bodybg/70 group-open:rotate-180 transition-transform">▾</span>
                        </summary>
                        <p class="font-secondary text-sm md:text-base text-bodybg/70 mt-3 mb-0">{{ $faq['a'] }}</p>
                    </details>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
