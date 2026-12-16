<section class="relative z-[1] mx-3 sm:mx-4 md:mx-6 lg:mx-auto lg:max-w-[1200px] xl:max-w-[1280px] my-5 md:my-10" style="background:#F7F8FA;border-radius:16px;padding:48px 20px 56px;">
    <div class="container mx-auto px-3 sm:px-4 md:px-6">
        <h2 class="font-primary font-bold text-2xl sm:text-3xl md:text-4xl text-center mb-8 md:mb-12"><span style="color:#0B1B33;">{{ $s['h2_a'] ?? 'Why' }}</span> <span style="color:#FFB237;">{{ $s['h2_b'] ?? 'Partner With Us' }}</span></h2>
        @php
            $partnerIcons = [
                '<path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14m0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16"/><path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4"/>',
                '<path d="M4 11H2v3h2zm5-4H7v7h2zm5-5h-2v12h2zm-2-1a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1h2a1 1 0 0 0 1-1V2a1 1 0 0 0-1-1zM7 7a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v7a1 1 0 0 1-1 1H8a1 1 0 0 1-1-1zm-5 4a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v3a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1z"/>',
                '<path d="M8 0c-.69 0-1.843.265-2.928.56-1.11.3-2.229.655-2.887.87a1.54 1.54 0 0 0-1.044 1.262c-.596 4.477.787 7.795 2.465 9.99a11.8 11.8 0 0 0 2.517 2.453c.386.273.744.482 1.048.625.28.132.581.24.829.24s.548-.108.829-.24a7 7 0 0 0 1.048-.625 11.8 11.8 0 0 0 2.517-2.453c1.678-2.195 3.061-5.513 2.465-9.99a1.54 1.54 0 0 0-1.044-1.263 62.5 62.5 0 0 0-2.887-.87C9.843.266 8.69 0 8 0m2.146 5.146a.5.5 0 0 1 .708.708l-3 3a.5.5 0 0 1-.708 0l-1.5-1.5a.5.5 0 1 1 .708-.708L7.5 7.793z"/>',
                '<path fill-rule="evenodd" d="M0 0h1v15h15v1H0zm10 3.5a.5.5 0 0 1 .5-.5h4a.5.5 0 0 1 .5.5v4a.5.5 0 0 1-1 0V4.9l-3.613 4.417a.5.5 0 0 1-.74.037L7.06 6.767l-3.656 5.027a.5.5 0 0 1-.808-.588l4-5.5a.5.5 0 0 1 .758-.06l2.609 2.61L13.445 4H10.5a.5.5 0 0 1-.5-.5"/>',
            ];
        @endphp
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-12 items-center">
            <div class="space-y-0 max-w-xl mx-auto lg:mx-0 w-full">
                @foreach(($s['items'] ?? []) as $item)
                <div class="svc-hover-card flex gap-4 items-start py-5 {{ !$loop->last ? 'border-b border-[#E6E8EE]' : '' }} rounded-[6px] px-2 -mx-2">
                    <div class="partner-icon w-11 h-11 rounded-full flex items-center justify-center shrink-0" style="background:rgba(255,178,55,0.15);">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#FFB237" viewBox="0 0 16 16">{!! $partnerIcons[($loop->index) % count($partnerIcons)] !!}</svg>
                    </div>
                    <div>
                        <h3 class="font-primary font-bold text-base md:text-lg mb-1" style="color:#0B1B33;">{{ $item['title'] }}</h3>
                        <p class="font-secondary text-sm m-0" style="color:#5A6578;">{{ $item['text'] }}</p>
                    </div>
                </div>
                @endforeach
            </div>
            <div class="relative flex justify-center items-center">
                @if(!empty($s['image']))
                <img src="{{ $s['image'] }}" alt="{{ $s['image_alt'] ?? 'Why partner with Dott Scale' }}" class="w-full max-w-[380px] h-auto object-contain mx-auto" width="380" height="500">
                @else
                <div class="svc-ph w-full max-w-[380px] h-[420px] rounded-[12px] mx-auto" style="color:#5A6578;"><!-- SLOT: {{ $s['image_slot'] ?? 'Partner illustration' }} -->{{ $s['image_slot'] ?? 'Partner illustration' }}</div>
                @endif
            </div>
        </div>
    </div>
</section>
