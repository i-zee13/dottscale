@php
    $steps = array_values($s['steps'] ?? []);
    $palette = ['#F0D35A', '#F0D35A', '#F0D35A', '#F0D35A'];
    $icons = [
        // target + arrow
        '<circle cx="8" cy="8.2" r="5.2" fill="none" stroke="currentColor" stroke-width="1.25"/><circle cx="8" cy="8.2" r="2.6" fill="none" stroke="currentColor" stroke-width="1.25"/><circle cx="8" cy="8.2" r="0.9" fill="currentColor"/><path d="m11.4 4.6 2.8-2.7M14.2 1.9h-2.3M14.2 1.9v2.3" fill="none" stroke="currentColor" stroke-width="1.25" stroke-linecap="round"/>',
        // bulb
        '<path d="M8 1.8c2.3 0 4.1 1.8 4.1 4.1 0 1.7-1 3.1-2.4 3.7v1.1H6.3V9.6C4.9 9 3.9 7.6 3.9 5.9 3.9 3.6 5.7 1.8 8 1.8Z" fill="none" stroke="currentColor" stroke-width="1.25"/><path d="M6.4 12.2h3.2M6.8 13.6h2.4" fill="none" stroke="currentColor" stroke-width="1.25" stroke-linecap="round"/>',
        // people
        '<circle cx="8" cy="4.8" r="2" fill="none" stroke="currentColor" stroke-width="1.25"/><circle cx="3.8" cy="6.2" r="1.5" fill="none" stroke="currentColor" stroke-width="1.25"/><circle cx="12.2" cy="6.2" r="1.5" fill="none" stroke="currentColor" stroke-width="1.25"/><path d="M2.6 13.4c.2-1.9 1.5-3 3-3 .8 0 1.4.3 1.9.7.5-.4 1.1-.7 1.9-.7 1.5 0 2.8 1.1 3 3" fill="none" stroke="currentColor" stroke-width="1.25" stroke-linecap="round"/>',
        // chart up
        '<path d="M2.8 12.8V9.4M5.8 12.8V7.2M8.8 12.8V5.4M11.8 12.8V8.4" fill="none" stroke="currentColor" stroke-width="1.25" stroke-linecap="round"/><path d="m8.2 5.8 2.4 2.2 3.2-3.8" fill="none" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/><path d="M12.2 4.2h2.2v2.2" fill="none" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>',
    ];
@endphp
<section class="py-5 md:py-10 relative">
    <div class="pointer-events-none absolute inset-0" style="backdrop-filter:blur(18px);-webkit-backdrop-filter:blur(18px);background:rgba(8,5,1,0.28);"></div>
    <div class="container mx-auto px-3 sm:px-4 relative z-[1]">
        <div class="mb-10 md:mb-12 max-w-3xl">
            @include('frontend.services._shared.badge', ['label' => $s['badge'] ?? 'Search Presence'])
            <h2 class="text-[26px] sm:text-[30px] md:text-[34px] lg:text-[40px] leading-none font-primary font-bold text-bodybg mb-2">{{ $s['h2'] }}</h2>
            @if(!empty($s['text']))
            <p class="font-secondary font-normal text-sm sm:text-base text-bodybg/70">{{ $s['text'] }}</p>
            @endif
        </div>

        <div class="svc-cpc">
            <div class="svc-cpc-row">
                <div class="svc-cpc-line" aria-hidden="true"></div>

                @foreach($steps as $i => $step)
                @php $c = $palette[$i % 4]; @endphp
                <article class="svc-cpc-item">
                    <span class="svc-cpc-dot svc-cpc-dot-left" style="background:{{ $c }}"></span>
                    @if(!$loop->last)
                    <span class="svc-cpc-dot svc-cpc-dot-right" style="background:{{ $c }}"></span>
                    <span class="svc-cpc-vlink" style="background:{{ $c }}"></span>
                    @endif

                    <div class="svc-cpc-icon" style="border-color:{{ $c }}; color:{{ $c }}">
                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 16 16" fill="none">{!! $icons[$i] !!}</svg>
                    </div>

                    <div class="svc-cpc-num" style="border-color:{{ $c }}; color:{{ $c }}">
                        {{ $step['n'] ?? str_pad((string)($i+1), 2, '0', STR_PAD_LEFT) }}
                        <i style="border-top-color:{{ $c }}"></i>
                    </div>

                    <div class="svc-cpc-card" style="--c:{{ $c }}">
                        <h3 style="color:{{ $c }}">{{ $step['title'] }}</h3>
                        <span class="svc-cpc-rule" style="background:{{ $c }}"></span>
                        <p>{{ $step['text'] }}</p>
                        <b class="svc-cpc-foot" style="background:{{ $c }}"></b>
                    </div>
                </article>
                @endforeach
            </div>
        </div>
    </div>
</section>

<style>
.svc-cpc{width:100%}
.svc-cpc-row{
  position:relative;
  display:grid;
  grid-template-columns:1fr;
  gap:36px;
  padding:4px 0 12px;
  width:100%;
  max-width:100%;
}
.svc-cpc-line{display:none}
.svc-cpc-item{
  position:relative;
  z-index:1;
  display:flex;
  flex-direction:column;
  align-items:center;
  text-align:center;
  width:100%;
}
.svc-cpc-dot{display:none}
.svc-cpc-vlink{
  display:block;
  position:absolute;
  left:50%;
  bottom:-30px;
  transform:translateX(-50%);
  width:2px;
  height:28px;
  border-radius:2px;
  z-index:0;
  opacity:.85;
}
.svc-cpc-icon{
  width:72px; height:72px;
  border-radius:999px;
  border:3px solid;
  display:flex; align-items:center; justify-content:center;
  background:rgba(8,5,1,0.55);
  backdrop-filter:blur(20px);
  -webkit-backdrop-filter:blur(20px);
  margin-bottom:12px;
  position:relative; z-index:3;
}
.svc-cpc-num{
  position:relative;
  display:inline-block;
  border:1.5px solid;
  padding:3px 12px;
  font-size:12px;
  font-weight:700;
  letter-spacing:.04em;
  background:rgba(8,5,1,0.55);
  backdrop-filter:blur(20px);
  -webkit-backdrop-filter:blur(20px);
  margin-bottom:16px;
}
.svc-cpc-num i{
  position:absolute;
  left:50%;
  top:100%;
  transform:translateX(-50%);
  width:0; height:0;
  border-left:7px solid transparent;
  border-right:7px solid transparent;
  border-top:8px solid;
}
@property --svc-cpc-a{
  syntax:'<angle>';
  inherits:false;
  initial-value:0deg;
}
.svc-cpc-card{
  --c:#F0D35A;
  width:100%;
  min-height:0;
  border:1.5px solid color-mix(in srgb, #FFB237 42%, transparent);
  border-radius:12px;
  padding:20px 16px 26px;
  background:rgba(8,5,1,0.48);
  backdrop-filter:blur(28px);
  -webkit-backdrop-filter:blur(28px);
  box-shadow:inset 0 0 40px rgba(255,255,255,0.04);
  position:relative;
  isolation:isolate;
}
.svc-cpc-card::before{
  content:"";
  position:absolute;
  inset:0;
  border-radius:inherit;
  padding:1.5px;
  background:conic-gradient(from var(--svc-cpc-a), transparent 0 72%, #FFB237 86%, #ffd27a 92%, transparent 100%);
  -webkit-mask:linear-gradient(#000 0 0) content-box,linear-gradient(#000 0 0);
  -webkit-mask-composite:xor;
  mask-composite:exclude;
  pointer-events:none;
  z-index:0;
  animation:svc-cpc-run 3.6s linear infinite;
}
.svc-cpc-item:nth-child(3) .svc-cpc-card::before{animation-delay:.7s}
.svc-cpc-item:nth-child(4) .svc-cpc-card::before{animation-delay:1.4s}
.svc-cpc-item:nth-child(5) .svc-cpc-card::before{animation-delay:2.1s}
.svc-cpc-card > *:not(.svc-cpc-foot){position:relative;z-index:1}
.svc-cpc-card h3{
  margin:0 0 10px;
  font-size:14px;
  line-height:1.35;
  font-weight:700;
  text-transform:uppercase;
  letter-spacing:.03em;
}
.svc-cpc-rule{
  display:block;
  width:42px;
  height:2px;
  margin:0 auto 12px;
}
.svc-cpc-card p{
  margin:0;
  font-size:13px;
  line-height:1.55;
  color:rgba(255,255,255,.78);
}
.svc-cpc-foot{
  position:absolute;
  left:50%;
  bottom:-5px;
  transform:translateX(-50%);
  width:10px; height:10px;
  border-radius:999px;
  z-index:2;
}
@keyframes svc-cpc-run{
  to{--svc-cpc-a:360deg}
}
@media (prefers-reduced-motion:reduce){
  .svc-cpc-card::before{animation:none}
}
@media (min-width:768px){
  .svc-cpc-row{
    grid-template-columns:repeat(2, minmax(0, 1fr));
    gap:28px 24px;
    padding:8px 8px 18px;
  }
  .svc-cpc-vlink{display:none}
  .svc-cpc-icon{width:78px;height:78px}
  .svc-cpc-card{min-height:210px}
}
@media (min-width:1100px){
  .svc-cpc-row{
    grid-template-columns:repeat(4, minmax(0, 1fr));
    gap:28px;
    padding:8px 18px 18px;
  }
  .svc-cpc-line{
    display:block;
    position:absolute;
    left:18px; right:18px;
    top:50px;
    height:2px;
    background:#F0D35A;
    z-index:0;
  }
  .svc-cpc-dot{
    display:block;
    position:absolute;
    top:46px;
    width:10px; height:10px;
    border-radius:999px;
    z-index:2;
  }
  .svc-cpc-dot-left{left:0}
  .svc-cpc-dot-right{right:-19px}
  .svc-cpc-icon{width:84px;height:84px;margin-bottom:14px}
  .svc-cpc-card{min-height:220px;padding:22px 16px 28px}
}
</style>
