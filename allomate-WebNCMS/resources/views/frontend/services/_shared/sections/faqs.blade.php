@if(($s['layout'] ?? '') === 'split')
<section class="py-5 md:py-10">
    <div class="container mx-auto px-3 sm:px-4">
        <div class="svc-faq-split">
            <div class="svc-faq-split-copy">
                @include('frontend.services._shared.badge', ['label' => $s['badge'] ?? 'FAQ'])
                <h2 class="text-xl sm:text-2xl md:text-3xl lg:text-4xl font-bold text-white font-primary mb-2">{{ $s['h2'] ?? 'Frequently Asked Question' }}</h2>
                @if(!empty($s['text']))
                <p class="font-secondary font-normal text-sm sm:text-base text-bodybg/70 mb-4 md:mb-5">{{ $s['text'] }}</p>
                @endif
                @if(!empty($s['cta']))
                <a href="{{ $s['cta_href'] ?? '#svc-contact' }}" title="{{ $s['cta'] }}" class="svc-white-btn red-arrow-btn group bg-bodybg text-primary rounded-[6px] inline-flex items-center justify-center transition-all duration-300">{{ $s['cta'] }}</a>
                @endif
            </div>
            <div class="svc-faq-split-list faq">
                @foreach(($s['items'] ?? []) as $faq)
                <div class="faq-item {{ $loop->first ? 'active' : '' }} bg-bodybg/10 border border-white/10 rounded-[6px] px-4">
                    <button type="button" class="faq-question w-full flex justify-between items-center gap-3 py-4 text-left font-primary text-bodybg text-sm sm:text-base md:text-lg">
                        <span>{{ $faq['q'] }}</span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 16 16" class="shrink-0"><path fill-rule="evenodd" d="M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708"/></svg>
                    </button>
                    <div class="faq-content"><p class="font-secondary text-sm text-bodybg/70 pb-4 m-0">{{ $faq['a'] }}</p></div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
<style>
.svc-faq-split{display:flex;flex-direction:column;gap:24px}
.svc-faq-split-copy,.svc-faq-split-list{width:100%;min-width:0}
.svc-faq-split-list{display:flex;flex-direction:column;gap:10px}
@media (min-width:900px){
  .svc-faq-split{flex-direction:row;align-items:flex-start;gap:40px}
  .svc-faq-split-copy{width:38%;flex:0 0 38%;padding-top:8px}
  .svc-faq-split-list{width:62%;flex:1}
}
</style>
@else
<section class="py-5 md:py-10">
    <div class="container mx-auto px-3 sm:px-4">
        <div class="mb-6 md:mb-8 max-w-3xl">
            @include('frontend.services._shared.badge', ['label' => $s['badge'] ?? 'FAQs'])
            <h2 class="capitalize text-xl sm:text-2xl md:text-3xl lg:text-4xl font-bold text-white font-primary mb-2">{{ $s['h2'] ?? 'Frequently Asked Questions' }}</h2>
            @if(!empty($s['text']))
            <p class="font-secondary font-normal text-sm sm:text-base text-bodybg/70 m-0">{{ $s['text'] }}</p>
            @endif
        </div>

        <div class="svc-faq-row">
            <div class="svc-faq-list-col">
                <div class="svc-faq-card svc-faq-list-card bg-bodybg/10 border border-white/10 shadow-[inset_0_0_50px_rgba(255,255,255,0.08)] backdrop-blur-[30px] rounded-[6px] p-3 md:p-4">
                    <div class="faq space-y-2 h-full">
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

            <div class="svc-faq-form-col">
                <div class="svc-faq-card relative bg-bodybg/10 border border-white/10 shadow-[inset_0_0_50px_rgba(255,255,255,0.08)] backdrop-blur-[30px] rounded-[6px] p-4 md:p-6">
                    @include('frontend.services._shared.plus')
                    <h3 class="text-lg sm:text-xl md:text-2xl font-semibold text-bodybg mb-4 font-primary">Send us a message.</h3>
                    <form id="contact-form">
                        <input type="hidden" class="contact_last_name" value="">
                        <div class="svc-faq-fields-grid">
                            <div class="svc-faq-field">
                                <label class="block mb-2 text-sm font-medium text-bodybg/70">Full name*</label>
                                <input type="text" name="name" placeholder="Enter full name" class="only_alphabets inquiry-required contact_first_name w-full px-3 sm:px-4 py-[10px] h-[40px] text-sm rounded-[6px] bg-transparent border text-bodybg border-white/80 focus:ring-0 focus:outline-none">
                            </div>
                            <div class="svc-faq-field">
                                <label class="block mb-2 text-sm font-medium text-bodybg/70">Email*</label>
                                <input type="text" name="email" placeholder="Example@gmail.com" class="inquiry-required contact_email w-full px-3 sm:px-4 py-[10px] h-[40px] text-sm rounded-[6px] bg-transparent border text-bodybg border-white/80 focus:ring-0 focus:outline-none">
                            </div>
                            <div class="svc-faq-field">
                                <label class="block mb-2 text-sm font-medium text-bodybg/70">Phone*</label>
                                <input type="text" name="phone" placeholder="Enter phone number" class="only_numerics inquiry-required contact_phone w-full px-3 sm:px-4 py-[10px] h-[40px] text-sm rounded-[6px] bg-transparent border text-bodybg border-white/80 focus:ring-0 focus:outline-none">
                            </div>
                            <div class="svc-faq-field">
                                <label class="block mb-2 text-sm font-medium text-bodybg/70">Service*</label>
                                <select name="subject" class="svc-faq-select inquiry-required w-full px-3 sm:px-4 py-[10px] h-[40px] text-sm rounded-[6px] bg-transparent border text-bodybg border-white/80 focus:ring-0 focus:outline-none">
                                    <option value="" disabled selected>Select a service</option>
                                    <option value="Local SEO">Local SEO</option>
                                    <option value="Google Ads & PPC">Google Ads &amp; PPC</option>
                                    <option value="Website Design & Development">Website Design &amp; Development</option>
                                    <option value="Google Business Profile Optimization">Google Business Profile Optimization</option>
                                    <option value="Social Media Marketing">Social Media Marketing</option>
                                    <option value="Branding & Creative Design">Branding &amp; Creative Design</option>
                                    <option value="Reputation Management">Reputation Management</option>
                                    <option value="AI Automation">AI Automation</option>
                                </select>
                            </div>
                            <div class="svc-faq-field svc-faq-field-full">
                                <label class="block mb-2 text-sm font-medium text-bodybg/70">Message*</label>
                                <textarea name="message" placeholder="Enter Description" rows="5" class="inquiry-required contact_message w-full h-[110px] px-4 py-3 text-sm rounded-[6px] bg-transparent border text-bodybg border-white/80 focus:ring-0 focus:outline-none"></textarea>
                            </div>
                            <div class="svc-faq-field svc-faq-field-full">
                                <label class="inline-flex items-start gap-2">
                                    <input type="checkbox" id="contact-accept-agreement" class="mt-1 shrink-0">
                                    <span class="text-sm text-bodybg/70">By submitting this form, you agree to receive electronic communications from us, such as marketing emails. You can opt out at any time.</span>
                                </label>
                            </div>
                        </div>
                        <div class="pt-4 mt-auto">
                            <button type="button" class="save-contact flex items-center justify-center px-8 h-[38px] bg-transparent border border-bodybg hover:bg-bodybg text-bodybg hover:text-secondary font-primary rounded-[6px] font-semibold text-xs sm:text-sm transition">SUBMIT</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
.svc-faq-row{display:flex;flex-direction:column;gap:20px}
.svc-faq-form-col,.svc-faq-list-col{width:100%;min-width:0;display:flex}
.svc-faq-card{width:100%;box-sizing:border-box;display:flex;flex-direction:column}
.svc-faq-card form{display:flex;flex-direction:column;flex:1}
.svc-faq-fields-grid{display:grid;grid-template-columns:1fr 1fr;gap:14px}
.svc-faq-field{min-width:0}
.svc-faq-field-full{grid-column:1/-1}
.svc-faq-select{appearance:none;-webkit-appearance:none;background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' fill='%23ffffff' viewBox='0 0 16 16'%3E%3Cpath d='M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708'/%3E%3C/svg%3E");background-repeat:no-repeat;background-position:right 12px center;padding-right:36px;color:#fff}
.svc-faq-select option{background:#0B1B33;color:#fff}
@media (min-width:900px){
  .svc-faq-row{flex-direction:row;align-items:stretch;gap:24px}
  .svc-faq-form-col,.svc-faq-list-col{width:50%;flex:1}
  .svc-faq-card{height:100%;min-height:560px}
  .svc-faq-list-card .faq{overflow:auto}
}
</style>
@endif
