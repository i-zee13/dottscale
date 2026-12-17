@php
    $lineIcons = [
        'search' => '<circle cx="7" cy="7" r="4.2" fill="none" stroke="currentColor" stroke-width="1.4"/><path d="m10.2 10.2 3.3 3.3" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/>',
        'pin' => '<path d="M8 14.5s-4.5-4.2-4.5-7.2A4.5 4.5 0 0 1 8 2.8a4.5 4.5 0 0 1 4.5 4.5c0 3-4.5 7.2-4.5 7.2Z" fill="none" stroke="currentColor" stroke-width="1.4"/><circle cx="8" cy="7.3" r="1.5" fill="none" stroke="currentColor" stroke-width="1.4"/>',
        'competitors' => '<circle cx="5.2" cy="5" r="1.8" fill="none" stroke="currentColor" stroke-width="1.3"/><circle cx="10.8" cy="5" r="1.8" fill="none" stroke="currentColor" stroke-width="1.3"/><path d="M2.6 13c.3-2 1.6-3.2 2.6-3.2.7 0 1.3.4 1.8 1 .5-.6 1.1-1 1.8-1 1 0 2.3 1.2 2.6 3.2" fill="none" stroke="currentColor" stroke-width="1.3" stroke-linecap="round"/>',
        'page' => '<path d="M4.2 2.5h5.2L12 5.2v8.3H4.2V2.5Z" fill="none" stroke="currentColor" stroke-width="1.3" stroke-linejoin="round"/><path d="M9.2 2.6v2.8H12M5.8 8h4.4M5.8 10.4h3.2" fill="none" stroke="currentColor" stroke-width="1.3" stroke-linecap="round"/>',
        'link' => '<path d="M7.2 9.6 5.8 11a2.2 2.2 0 1 1-3.1-3.1l1.8-1.8a2.2 2.2 0 0 1 3.1 0" fill="none" stroke="currentColor" stroke-width="1.3" stroke-linecap="round"/><path d="M8.8 6.4 10.2 5a2.2 2.2 0 1 1 3.1 3.1L11.5 9.9a2.2 2.2 0 0 1-3.1 0" fill="none" stroke="currentColor" stroke-width="1.3" stroke-linecap="round"/><path d="m6.4 9.6 3.2-3.2" fill="none" stroke="currentColor" stroke-width="1.3" stroke-linecap="round"/>',
        'type' => '<path d="M3.2 4.2h9.6M8 4.2v8.2M5.4 12.4h5.2" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/>',
        'building' => '<path d="M3.2 13.5V4.2L8 2.5l4.8 1.7v9.3H3.2Z" fill="none" stroke="currentColor" stroke-width="1.3" stroke-linejoin="round"/><path d="M6 7h1.2M8.8 7H10M6 9.4h1.2M8.8 9.4H10M7.2 13.5V11h1.6v2.5" fill="none" stroke="currentColor" stroke-width="1.3" stroke-linecap="round"/>',
        'list' => '<path d="M6.2 4.2H13M6.2 8H13M6.2 11.8H13" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/><path d="M3.2 4.2h.01M3.2 8h.01M3.2 11.8h.01" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/>',
        'copy' => '<rect x="5.2" y="5" width="7.2" height="8.2" rx="1.2" fill="none" stroke="currentColor" stroke-width="1.3"/><path d="M3.8 10.2V3.8A1.2 1.2 0 0 1 5 2.6h5.4" fill="none" stroke="currentColor" stroke-width="1.3" stroke-linecap="round"/>',
    ];
@endphp
<section class="py-5 md:py-10 relative">
    <div class="pointer-events-none absolute inset-0" style="backdrop-filter:blur(18px);-webkit-backdrop-filter:blur(18px);background:rgba(8,5,1,0.06);"></div>
    <div class="container mx-auto px-3 sm:px-4 relative z-[1]">
        <div class="w-full" style="padding:48px 0 56px;box-sizing:border-box;">
            <div class="text-center mb-8 md:mb-12 max-w-3xl mx-auto">
                <p class="font-primary text-[11px] uppercase tracking-[2px] mb-3" style="color:#FFB237;">{{ $s['badge'] ?? 'See it in action' }}</p>
                <h2 class="font-primary font-bold text-2xl sm:text-3xl md:text-4xl mb-3 text-bodybg">{{ $s['h2'] }}</h2>
                <p class="font-secondary text-sm sm:text-base text-bodybg/70">{{ $s['text'] ?? '' }}</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5 md:gap-6">
                @foreach(($s['cards'] ?? []) as $card)
                <div class="flex flex-col">
                    <div class="overflow-hidden flex flex-col h-full" style="box-sizing:border-box;border-radius:16px;border:1px solid #554222;border-top:0;background:rgba(255,178,55,0.10);backdrop-filter:blur(22px);-webkit-backdrop-filter:blur(22px);">
                        <div class="mac-window-bar" style="background:rgba(255,255,255,0.06);border-bottom:1px solid rgba(85,66,34,0.55);border-radius:16px 16px 0 0;backdrop-filter:blur(18px);-webkit-backdrop-filter:blur(18px);">
                            <span class="dot" style="background:#FF5F57;"></span><span class="dot" style="background:#FFB237;"></span><span class="dot" style="background:#28C840;"></span>
                            <span class="ml-2 font-secondary text-[11px] text-bodybg/70">{{ $card['bar'] ?? 'dashboard' }}</span>
                        </div>
                        <div class="flex-1" style="padding:16px;box-sizing:border-box;background:transparent;">
                            @foreach(($card['lines'] ?? []) as $line)
                            @php
                                $lineText = is_array($line) ? ($line['text'] ?? '') : $line;
                                $iconKey = is_array($line) ? ($line['icon'] ?? 'search') : 'search';
                                $iconSvg = $lineIcons[$iconKey] ?? $lineIcons['search'];
                            @endphp
                            <div class="flex items-center" style="gap:10px;border-radius:12px;border:1px solid #554222;background:rgba(255,178,55,0.20);backdrop-filter:blur(14px);-webkit-backdrop-filter:blur(14px);padding:10px 12px;margin-bottom:8px;box-sizing:border-box;width:100%;">
                                <span class="shrink-0 flex items-center justify-center text-white" style="width:20px;height:20px;border-radius:50%;background:#1FA97A;">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 16 16" fill="none">{!! $iconSvg !!}</svg>
                                </span>
                                <span class="text-xs font-medium text-bodybg">{{ $lineText }}</span>
                            </div>
                            @endforeach
                            @if(!empty($card['badge']))
                            <div style="margin-top:12px;"><span class="inline-flex rounded-full text-[11px] font-semibold text-white" style="background:#FFB237;padding:6px 12px;">{{ $card['badge'] }}</span></div>
                            @endif
                        </div>
                    </div>
                    <h3 class="font-primary font-bold text-base md:text-lg mt-4 mb-1 text-bodybg">{{ $card['title'] }}</h3>
                    <p class="font-secondary text-sm m-0 text-bodybg/70">{{ $card['text'] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
