<section class="py-5 md:py-10" id="svc-contact">
    <div class="container mx-auto px-3 sm:px-4">
        <div class="svc-contact-row">
            <div class="svc-contact-info relative bg-bodybg/10 border border-white/10 shadow-[inset_0_0_50px_rgba(255,255,255,0.08)] backdrop-blur-[30px] rounded-[6px] p-5 md:p-8 flex flex-col">
                @include('frontend.services._shared.plus')
                @include('frontend.services._shared.badge', ['label' => $s['badge'] ?? 'Get In Touch'])
                <h2 class="capitalize text-xl sm:text-2xl md:text-3xl lg:text-4xl font-bold text-bodybg font-primary mb-3">{{ $s['h2'] ?? 'Share the details of your project with us' }}</h2>
                <p class="font-secondary font-normal text-sm sm:text-base text-bodybg/70 mb-0 max-w-md">{{ $s['text'] ?? '' }}</p>
                <div class="svc-contact-meta mt-auto pt-8">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 mb-6">
                        @foreach(($s['locations'] ?? []) as $loc)
                        <div>
                            <div class="font-primary text-base font-semibold text-bodybg mb-1">{{ $loc['title'] }}</div>
                            <p class="font-secondary text-sm text-bodybg/70 m-0">{{ $loc['text'] }}</p>
                        </div>
                        @endforeach
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <div class="font-primary text-sm text-bodybg mb-1">Say Hello</div>
                            <a href="tel:{{ $s['phone_href'] ?? '+15125648959' }}" class="block text-sm text-bodybg/80 hover:text-[#FFB237]">{{ $s['phone'] ?? '+1 (512) 564-8959' }}</a>
                            <a href="mailto:{{ $s['email'] ?? 'info@dottscale.com' }}" class="block text-sm text-bodybg/80 hover:text-[#FFB237]">{{ $s['email'] ?? 'info@dottscale.com' }}</a>
                        </div>
                        <div>
                            <div class="font-primary text-sm text-bodybg mb-2">Our Messengers:</div>
                            <div class="svc-contact-social">
                                <a href="https://www.facebook.com/dottscalee/" aria-label="Facebook" target="_blank" rel="noopener noreferrer"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16"><path d="M16 8.049c0-4.446-3.582-8.05-8-8.05C3.58 0-.002 3.603-.002 8.05c0 4.017 2.926 7.347 6.75 7.951v-5.625h-2.03V8.05H6.75V6.275c0-2.017 1.195-3.131 3.022-3.131.876 0 1.791.157 1.791.157v1.98h-1.009c-.993 0-1.303.621-1.303 1.258v1.51h2.218l-.354 2.326H9.25V16c3.824-.604 6.75-3.934 6.75-7.951z"/></svg></a>
                                <a href="https://www.pinterest.com/dottscale" aria-label="Pinterest" target="_blank" rel="noopener noreferrer"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16"><path d="M8 0a8 8 0 0 0-2.915 15.452c-.07-.633-.134-1.606.027-2.297.146-.625.938-3.977.938-3.977s-.239-.479-.239-1.187c0-1.113.645-1.943 1.448-1.943.682 0 1.012.512 1.012 1.127 0 .686-.437 1.712-.663 2.663-.188.796.4 1.446 1.185 1.446 1.422 0 2.515-1.5 2.515-3.664 0-1.915-1.377-3.254-3.342-3.254-2.276 0-3.612 1.707-3.612 3.471 0 .688.265 1.425.595 1.826a.24.24 0 0 1 .056.23c-.061.252-.196.796-.222.907-.035.146-.116.177-.268.107-1-.465-1.624-1.926-1.624-3.1 0-2.523 1.834-4.84 5.286-4.84 2.775 0 4.932 1.977 4.932 4.62 0 2.757-1.739 4.976-4.151 4.976-.811 0-1.573-.421-1.834-.919l-.498 1.902c-.181.695-.669 1.566-.995 2.097A8 8 0 1 0 8 0"/></svg></a>
                                <a href="https://www.linkedin.com/company/dottscale/" aria-label="Linkedin" target="_blank" rel="noopener noreferrer"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16"><path d="M0 1.146C0 .513.526 0 1.175 0h13.65C15.474 0 16 .513 16 1.146v13.708c0 .633-.526 1.146-1.175 1.146H1.175C.526 16 0 15.487 0 14.854V1.146zm4.943 12.248V6.169H2.542v7.225h2.401zm-1.2-8.212c.837 0 1.358-.554 1.358-1.248-.015-.709-.52-1.248-1.342-1.248-.822 0-1.359.54-1.359 1.248 0 .694.521 1.248 1.327 1.248h.016zm4.908 8.212V9.359c0-.216.016-.432.08-.586.173-.431.568-.878 1.232-.878.869 0 1.216.662 1.216 1.634v3.865h2.401V9.25c0-2.22-1.184-3.252-2.764-3.252-1.274 0-1.845.7-2.165 1.193v.025h-.016a5.54 5.54 0 0 1 .016-.025V6.169h-2.4c.03.678 0 7.225 0 7.225h2.4z"/></svg></a>
                                <a href="https://www.instagram.com/dottscale" aria-label="Instagram" target="_blank" rel="noopener noreferrer"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16"><path d="M8 0C5.829 0 5.556.01 4.703.048 3.85.088 3.269.222 2.76.42a3.917 3.917 0 0 0-1.417.923A3.927 3.927 0 0 0 .42 2.76C.222 3.268.087 3.85.048 4.7.01 5.555 0 5.827 0 8.001c0 2.172.01 2.444.048 3.297.04.852.174 1.433.372 1.942.205.526.478.972.923 1.417.444.445.89.719 1.416.923.51.198 1.09.333 1.942.372C5.555 15.99 5.827 16 8 16s2.444-.01 3.298-.048c.851-.04 1.434-.174 1.943-.372a3.916 3.916 0 0 0 1.416-.923c.445-.445.718-.891.923-1.417.197-.509.332-1.09.372-1.942C15.99 10.445 16 10.173 16 8s-.01-2.445-.048-3.299c-.04-.851-.175-1.433-.372-1.941a3.926 3.926 0 0 0-.923-1.417A3.911 3.911 0 0 0 13.24.42c-.51-.198-1.092-.333-1.943-.372C10.443.01 10.172 0 7.998 0h.003zm-.717 1.442h.718c2.136 0 2.389.007 3.232.046.78.035 1.204.166 1.486.275.373.145.64.319.92.599.28.28.453.546.598.92.11.281.24.705.275 1.485.039.843.047 1.096.047 3.231s-.008 2.389-.047 3.232c-.035.78-.166 1.203-.275 1.485a2.47 2.47 0 0 1-.599.919c-.28.28-.546.453-.92.598-.28.11-.704.24-1.485.276-.843.038-1.096.047-3.232.047s-2.39-.009-3.233-.047c-.78-.036-1.203-.166-1.485-.276a2.478 2.478 0 0 1-.92-.598 2.48 2.48 0 0 1-.6-.92c-.109-.281-.24-.705-.275-1.485-.038-.843-.046-1.096-.046-3.233 0-2.136.008-2.388.046-3.231.036-.78.166-1.204.276-1.486.145-.373.319-.64.599-.92.28-.28.546-.453.92-.598.282-.11.705-.24 1.485-.276.738-.034 1.024-.044 2.515-.045v.002zm4.988 1.328a.96.96 0 1 0 0 1.92.96.96 0 0 0 0-1.92zm-4.27 1.122a4.109 4.109 0 1 0 0 8.217 4.109 4.109 0 0 0 0-8.217zm0 1.441a2.667 2.667 0 1 1 0 5.334 2.667 2.667 0 0 1 0-5.334z"/></svg></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="svc-contact-form relative bg-bodybg/10 border border-white/10 shadow-[inset_0_0_50px_rgba(255,255,255,0.08)] backdrop-blur-[30px] rounded-[6px] p-4 md:p-6">
                @include('frontend.services._shared.plus')
                <h3 class="text-lg sm:text-xl md:text-2xl font-semibold text-bodybg mb-4 font-primary">Send us a message.</h3>
                <form id="contact-form">
                    <div class="svc-contact-fields">
                        <div>
                            <label class="block mb-2 text-sm font-medium text-bodybg/70">First name*</label>
                            <input type="text" name="contact_first_name" placeholder="Enter First Name" class="only_alphabets inquiry-required contact_first_name w-full px-3 sm:px-4 py-[10px] h-[40px] text-sm rounded-[6px] bg-transparent border text-bodybg border-white/80 focus:ring-0 focus:outline-none">
                        </div>
                        <div>
                            <label class="block mb-2 text-sm font-medium text-bodybg/70">Last name*</label>
                            <input type="text" name="contact_last_name" placeholder="Enter Last name" class="only_alphabets inquiry-required contact_last_name w-full px-3 sm:px-4 py-[10px] h-[40px] text-sm rounded-[6px] bg-transparent border text-bodybg border-white/80 focus:ring-0 focus:outline-none">
                        </div>
                        <div>
                            <label class="block mb-2 text-sm font-medium text-bodybg/70">Email Address*</label>
                            <input type="text" name="contact_email" placeholder="Example@gmail.com" class="inquiry-required contact_email w-full px-3 sm:px-4 py-[10px] h-[40px] text-sm rounded-[6px] bg-transparent border text-bodybg border-white/80 focus:ring-0 focus:outline-none">
                        </div>
                        <div>
                            <label class="block mb-2 text-sm font-medium text-bodybg/70">Phone number</label>
                            <input type="text" name="contact_phone" placeholder="Enter phone number" class="only_numerics contact_phone w-full px-3 sm:px-4 py-[10px] h-[40px] text-sm rounded-[6px] bg-transparent border text-bodybg border-white/80 focus:ring-0 focus:outline-none">
                        </div>
                        <div class="svc-contact-full">
                            <label class="block mb-2 text-sm font-medium text-bodybg/70">Message*</label>
                            <textarea name="contact_message" placeholder="Enter Description" rows="5" class="inquiry-required contact_message w-full h-[110px] px-4 py-3 text-sm rounded-[6px] bg-transparent border text-bodybg border-white/80 focus:ring-0 focus:outline-none"></textarea>
                        </div>
                        <div class="svc-contact-full">
                            <label class="inline-flex items-start gap-2">
                                <input type="checkbox" id="contact-accept-agreement" class="mt-1 shrink-0">
                                <span class="text-sm text-bodybg/70">By submitting this form, you agree to receive electronic communications from us, such as marketing emails. You can opt out at any time.</span>
                            </label>
                        </div>
                    </div>
                    <div class="pt-4">
                        <button type="button" class="save-contact flex items-center justify-center px-8 h-[38px] bg-transparent border border-bodybg hover:bg-bodybg text-bodybg hover:text-secondary font-primary rounded-[6px] font-semibold text-xs sm:text-sm transition">SUBMIT</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<style>
.svc-contact-row{display:flex;flex-direction:column;gap:20px}
.svc-contact-info,.svc-contact-form{width:100%;min-width:0}
.svc-contact-fields{display:grid;grid-template-columns:1fr 1fr;gap:14px}
.svc-contact-full{grid-column:1/-1}
.svc-contact-social{display:flex;align-items:center;gap:12px}
.svc-contact-social a{color:rgba(255,255,255,.75)}
.svc-contact-social a:hover{color:#FFB237}
@media (max-width:639px){
  .svc-contact-fields{grid-template-columns:1fr}
}
@media (min-width:900px){
  .svc-contact-row{flex-direction:row;align-items:stretch;gap:24px}
  .svc-contact-info,.svc-contact-form{width:50%;flex:1}
}
</style>
