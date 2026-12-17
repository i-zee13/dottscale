<section class="py-5 md:py-10">
    <div class="container mx-auto px-3 sm:px-4">
        <div class="w-full rounded-[16px]" style="background-color:#ffffff;padding:48px 24px 56px;box-sizing:border-box;">
            <div class="text-center mb-8 md:mb-12 max-w-3xl mx-auto">
                <p class="font-primary text-[11px] uppercase tracking-[2px] mb-3" style="color:#FFB237;">{{ $s['badge'] ?? 'See it in action' }}</p>
                <h2 class="font-primary font-bold text-2xl sm:text-3xl md:text-4xl mb-3" style="color:#0B1B33;">{{ $s['h2'] }}</h2>
                <p class="font-secondary text-sm sm:text-base" style="color:#5A6578;">{{ $s['text'] ?? '' }}</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5 md:gap-6">
                @foreach(($s['cards'] ?? []) as $card)
                <div class="flex flex-col">
                    <div class="border border-[#E6E8EE] bg-white overflow-hidden shadow-[0_8px_30px_rgba(11,27,51,0.06)] flex flex-col h-full" style="box-sizing:border-box;border-radius:16px;">
                        <div class="mac-window-bar">
                            <span class="dot" style="background:#FF5F57;"></span><span class="dot" style="background:#FFB237;"></span><span class="dot" style="background:#28C840;"></span>
                            <span class="ml-2 font-secondary text-[11px] text-[#8A93A3]">{{ $card['bar'] ?? 'dashboard' }}</span>
                        </div>
                        <div class="flex-1" style="padding:16px;box-sizing:border-box;">
                            @foreach(($card['lines'] ?? []) as $line)
                            <div class="flex items-center" style="gap:10px;border-radius:12px;border:1px solid #E6E8EE;padding:10px 12px;margin-bottom:8px;box-sizing:border-box;width:100%;">
                                <span class="shrink-0 flex items-center justify-center text-white text-[10px]" style="width:20px;height:20px;border-radius:50%;background:#1FA97A;">✓</span>
                                <span class="text-xs font-medium text-[#0B1B33]">{{ $line }}</span>
                            </div>
                            @endforeach
                            @if(!empty($card['badge']))
                            <div style="margin-top:12px;"><span class="inline-flex rounded-full text-[11px] font-semibold text-white" style="background:#FFB237;padding:6px 12px;">{{ $card['badge'] }}</span></div>
                            @endif
                        </div>
                    </div>
                    <h3 class="font-primary font-bold text-base md:text-lg mt-4 mb-1" style="color:#0B1B33;">{{ $card['title'] }}</h3>
                    <p class="font-secondary text-sm m-0" style="color:#5A6578;">{{ $card['text'] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
