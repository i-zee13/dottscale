<section class="py-5 md:py-10">
    <div class="container mx-auto px-3 sm:px-4">
        <div class="rounded-[16px] border border-white/10 bg-bodybg/10 backdrop-blur-[30px] shadow-[inset_0_0_50px_rgba(255,255,255,0.06)] p-6 sm:p-8 md:p-12">
            <div class="text-center mb-6 md:mb-10 max-w-2xl mx-auto">
                <h2 class="font-primary font-bold text-2xl sm:text-3xl md:text-4xl mb-2"><span class="text-bodybg">{{ $s['h2_a'] ?? 'Tools' }}</span> <span style="color:#FFB237;">{{ $s['h2_b'] ?? 'Powering Our Work' }}</span></h2>
                <p class="font-secondary text-sm sm:text-base text-bodybg/70 m-0">{{ $s['text'] ?? '' }}</p>
            </div>
            <div class="svc-tools-row">
                @foreach(($s['items'] ?? []) as $item)
                @php $label = is_array($item) ? ($item['name'] ?? '') : $item; $letter = is_array($item) ? ($item['letter'] ?? strtoupper(substr($label, 0, 1))) : strtoupper(substr($label, 0, 1)); $icon = is_array($item) ? ($item['icon'] ?? null) : null; @endphp
                <div class="svc-hover-card svc-tools-card inline-flex items-center gap-3 rounded-[10px] border border-white/10 bg-bodybg/10 backdrop-blur-[20px] px-4 py-3">
                    <span class="w-8 h-8 rounded-[6px] flex items-center justify-center text-xs font-bold" style="background:rgba(255,178,55,0.2);color:#FFB237;">
                        @if($icon)
                        <img src="{{ $icon }}" alt="" width="18" height="18" class="w-[18px] h-[18px] object-contain">
                        @else
                        {{ $letter }}
                        @endif
                    </span>
                    <span class="w-px h-6 bg-white/15"></span>
                    <span class="font-primary text-sm text-bodybg whitespace-nowrap">{{ $label }}</span>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
<style>
.svc-tools-row{display:grid;grid-template-columns:1fr 1fr;gap:12px}
.svc-tools-card{width:100%;min-width:0;justify-content:flex-start}
@media (min-width:768px){
  .svc-tools-row{display:flex;flex-wrap:wrap;justify-content:center;gap:16px}
  .svc-tools-card{width:auto;min-width:160px}
}
</style>
