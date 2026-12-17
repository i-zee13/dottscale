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
                @php $type = $card['type'] ?? 'map_pack'; @endphp
                <div class="flex flex-col">
                    <div class="overflow-hidden flex flex-col h-full" style="box-sizing:border-box;border-radius:16px;border:1px solid rgba(255,255,255,0.12);background:#fff;box-shadow:0 12px 40px rgba(0,0,0,0.28);">
                        <div class="mac-window-bar" style="background:#F3F4F6;border-bottom:1px solid #E6E8EE;border-radius:16px 16px 0 0;">
                            <span class="dot" style="background:#FF5F57;"></span><span class="dot" style="background:#FFB237;"></span><span class="dot" style="background:#28C840;"></span>
                            <span class="ml-2 font-secondary text-[11px]" style="color:#8A93A3;">{{ $card['bar'] ?? 'dashboard' }}</span>
                        </div>

                        <div class="flex-1" style="padding:14px;box-sizing:border-box;background:#fff;">
                            @if($type === 'map_pack')
                            <div style="border:1px solid #E6E8EE;border-radius:12px;overflow:hidden;">
                                <div style="background:linear-gradient(135deg,#e8f0e4 0%,#dfe8f2 55%,#f0ebe3 100%);height:88px;position:relative;">
                                    <span style="position:absolute;left:22%;top:38%;width:14px;height:14px;border-radius:50% 50% 50% 0;background:#EA4335;transform:rotate(-45deg);"></span>
                                    <span style="position:absolute;left:48%;top:28%;width:18px;height:18px;border-radius:50% 50% 50% 0;background:#FFB237;transform:rotate(-45deg);box-shadow:0 0 0 3px rgba(255,178,55,0.35);"></span>
                                    <span style="position:absolute;left:68%;top:48%;width:14px;height:14px;border-radius:50% 50% 50% 0;background:#EA4335;transform:rotate(-45deg);"></span>
                                    <div style="position:absolute;left:12px;right:12px;top:10px;background:#fff;border-radius:999px;padding:6px 12px;font-size:11px;color:#5A6578;box-shadow:0 1px 4px rgba(0,0,0,0.08);">HVAC repair near me</div>
                                </div>
                                <div style="padding:10px;">
                                    <div style="display:flex;align-items:center;gap:10px;border:1.5px solid #FFB237;background:#FFF6E5;border-radius:10px;padding:8px 10px;margin-bottom:8px;">
                                        <span style="width:22px;height:22px;border-radius:50%;background:#FFB237;color:#fff;font-size:11px;font-weight:700;display:flex;align-items:center;justify-content:center;">1</span>
                                        <div style="flex:1;min-width:0;">
                                            <div style="font-size:12px;font-weight:700;color:#0B1B33;">Your Business</div>
                                            <div style="font-size:10px;color:#5A6578;">Austin, TX · Open now</div>
                                        </div>
                                        <span style="color:#1FA97A;font-size:12px;font-weight:700;">↑</span>
                                    </div>
                                    <div style="display:flex;align-items:center;gap:10px;border:1px solid #E6E8EE;border-radius:10px;padding:8px 10px;margin-bottom:6px;">
                                        <span style="width:22px;height:22px;border-radius:50%;background:#EEF1F5;color:#5A6578;font-size:11px;font-weight:700;display:flex;align-items:center;justify-content:center;">2</span>
                                        <div style="font-size:12px;color:#5A6578;">Competitor A</div>
                                    </div>
                                    <div style="display:flex;align-items:center;gap:10px;border:1px solid #E6E8EE;border-radius:10px;padding:8px 10px;">
                                        <span style="width:22px;height:22px;border-radius:50%;background:#EEF1F5;color:#5A6578;font-size:11px;font-weight:700;display:flex;align-items:center;justify-content:center;">3</span>
                                        <div style="font-size:12px;color:#5A6578;">Competitor B</div>
                                    </div>
                                </div>
                                <div style="background:#FFB237;color:#fff;font-size:11px;font-weight:700;padding:10px 12px;text-align:center;">Map-pack rank: #7 → #1 in 90 days</div>
                            </div>

                            @elseif($type === 'gbp_profile')
                            <div style="border:1px solid #E6E8EE;border-radius:12px;overflow:hidden;padding:12px;">
                                <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:8px;margin-bottom:12px;">
                                    <div>
                                        <div style="font-size:13px;font-weight:700;color:#0B1B33;">Your Business</div>
                                        <div style="font-size:11px;color:#5A6578;">Austin, TX</div>
                                    </div>
                                    <div style="text-align:right;">
                                        <div style="font-size:18px;font-weight:800;color:#1FA97A;line-height:1;">100%</div>
                                        <div style="font-size:10px;color:#1FA97A;font-weight:600;">optimized</div>
                                    </div>
                                </div>
                                @foreach([
                                    ['Categories', '#E8F7F1'],
                                    ['Photos', '#EAF4FF'],
                                    ['Hours', '#E8F7F1'],
                                    ['Weekly post', '#EAF4FF'],
                                    ['Reviews this month', '#E8F7F1'],
                                ] as $row)
                                <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;background:{{ $row[1] }};border-radius:10px;padding:8px 10px;margin-bottom:6px;">
                                    <span style="font-size:12px;font-weight:600;color:#0B1B33;">{{ $row[0] }}</span>
                                    <span style="width:18px;height:18px;border-radius:50%;background:#1FA97A;color:#fff;font-size:10px;display:flex;align-items:center;justify-content:center;">✓</span>
                                </div>
                                @endforeach
                                <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;margin-top:10px;padding-top:8px;border-top:1px solid #E6E8EE;">
                                    <span style="font-size:10px;color:#8A93A3;">Posts · Photos · Q&amp;A · Reviews</span>
                                    <span style="font-size:10px;font-weight:700;color:#1FA97A;">all active</span>
                                </div>
                            </div>

                            @else
                            <div style="border:1px solid #E6E8EE;border-radius:12px;overflow:hidden;padding:12px;">
                                <div style="font-size:12px;font-weight:700;color:#0B1B33;margin-bottom:10px;">Citation cleanup</div>
                                <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-bottom:12px;">
                                    @foreach(['Google Business','Yelp','Apple Maps','Bing Places','Angi','BBB','Facebook','+193 more'] as $dir)
                                    <div style="border:1px solid #E6E8EE;border-radius:10px;padding:10px 8px;text-align:center;font-size:11px;font-weight:600;color:#0B1B33;background:#FAFBFC;">{{ $dir }}</div>
                                    @endforeach
                                </div>
                                <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;">
                                    <div style="border:1px solid #F5C518;background:#FFF8E6;border-radius:10px;padding:10px;text-align:center;">
                                        <div style="font-size:10px;color:#8A93A3;margin-bottom:2px;">Before</div>
                                        <div style="font-size:14px;font-weight:800;color:#D97706;">58% match</div>
                                    </div>
                                    <div style="border:1px solid #1FA97A;background:#E8F7F1;border-radius:10px;padding:10px;text-align:center;">
                                        <div style="font-size:10px;color:#8A93A3;margin-bottom:2px;">After</div>
                                        <div style="font-size:14px;font-weight:800;color:#1FA97A;">100% match</div>
                                    </div>
                                </div>
                            </div>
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
