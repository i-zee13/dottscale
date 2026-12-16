<section class="py-5 md:py-10">
    <div class="container mx-auto px-3 sm:px-4">
        <div class="w-full rounded-[16px]" style="background:#F7F8FA;padding:48px 24px 56px;box-sizing:border-box;">
            <h2 class="font-primary font-bold text-2xl sm:text-3xl md:text-4xl text-center mb-8 md:mb-12"><span style="color:#0B1B33;">{{ $s['h2_a'] ?? 'Why' }}</span> <span style="color:#FFB237;">{{ $s['h2_b'] ?? 'Partner With Us' }}</span></h2>
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-12 items-stretch">
                <div class="space-y-0">
                    @foreach(($s['items'] ?? []) as $item)
                    <div class="svc-hover-card flex gap-4 items-start py-5 {{ !$loop->last ? 'border-b border-[#E6E8EE]' : '' }} rounded-[6px] px-2 -mx-2">
                        <div class="partner-icon w-11 h-11 rounded-full flex items-center justify-center shrink-0" style="background:rgba(255,178,55,0.15);">
                            <span class="font-bold" style="color:#FFB237;">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        </div>
                        <div>
                            <h3 class="font-primary font-bold text-base md:text-lg mb-1" style="color:#0B1B33;">{{ $item['title'] }}</h3>
                            <p class="font-secondary text-sm m-0" style="color:#5A6578;">{{ $item['text'] }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
                <div class="relative flex justify-center lg:justify-end items-stretch min-h-0">
                    @if(!empty($s['image']))
                    <img src="{{ $s['image'] }}" alt="{{ $s['image_alt'] ?? 'Why partner with Dott Scale' }}" class="rounded-[12px] object-cover w-full h-full max-w-[420px]" style="max-height:100%;">
                    @else
                    <div class="svc-ph w-full max-w-[420px] h-full min-h-[280px] rounded-[12px]" style="color:#5A6578;"><!-- SLOT: {{ $s['image_slot'] ?? 'Partner illustration' }} -->{{ $s['image_slot'] ?? 'Partner illustration' }}</div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
