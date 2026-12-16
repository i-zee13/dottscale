<section class="py-5 md:py-10">
    <div class="container mx-auto px-3 sm:px-4">
        <div class="grid grid-cols-12 gap-3 sm:gap-5">
            <div class="col-span-12 sm:col-span-5">
                <div class="sticky top-20">
                    @include('frontend.services._shared.badge', ['label' => $s['badge'] ?? 'FAQs'])
                    <h2 class="capitalize text-xl sm:text-2xl md:text-3xl lg:text-4xl font-bold text-white font-primary mb-2">{{ $s['h2'] ?? 'Frequently Asked Questions' }}</h2>
                    <p class="font-secondary font-normal text-sm sm:text-base text-bodybg/70 mb-3">{{ $s['text'] ?? '' }}</p>
                    @if(!empty($s['cta']))
                    <a href="{{ $s['cta_href'] ?? '/contact-us' }}" title="{{ $s['cta'] }}" class="red-arrow-btn group bg-bodybg text-primary rounded-[6px] h-[40px] w-max px-4 flex items-center justify-center hover:px-6 transition-all duration-300">{{ $s['cta'] }}</a>
                    @endif
                </div>
            </div>
            <div class="col-span-12 sm:col-span-7">
                <div class="faq space-y-2">
                    @foreach(($s['items'] ?? []) as $faq)
                    <div class="faq-item {{ $loop->first ? 'active' : '' }} bg-bodybg/10 border border-white/10 rounded-[6px] px-4">
                        <button type="button" class="faq-question w-full flex justify-between items-center py-4 text-left font-primary text-bodybg text-base md:text-lg">
                            {{ $faq['q'] }}
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 16 16"><path fill-rule="evenodd" d="M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708"/></svg>
                        </button>
                        <div class="faq-content"><p class="font-secondary text-sm text-bodybg/70 pb-4">{{ $faq['a'] }}</p></div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
