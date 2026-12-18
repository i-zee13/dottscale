<section class="py-5 md:py-10 relative" id="svc-see-action">
    <div class="pointer-events-none absolute inset-0" style="backdrop-filter:blur(18px);-webkit-backdrop-filter:blur(18px);background:rgba(8,5,1,0.06);"></div>
    <div class="container mx-auto px-3 sm:px-4 relative z-[1]">
        <div class="w-full" style="padding:48px 0 56px;box-sizing:border-box;">
            <div class="text-center mb-8 md:mb-12 max-w-3xl mx-auto">
                <p class="font-primary text-[11px] uppercase tracking-[2px] mb-3" style="color:#FFB237;">{{ $s['badge'] ?? 'See it in action' }}</p>
                <h2 class="font-primary font-bold text-2xl sm:text-3xl md:text-4xl mb-3 text-bodybg">{{ $s['h2'] }}</h2>
                <p class="font-secondary text-sm sm:text-base text-bodybg/70">{{ $s['text'] ?? '' }}</p>
            </div>

            <div class="svc-sa-grid" id="svc-see-action-grid">
                {{-- Card 1: Map pack --}}
                <div class="flex flex-col">
                    <div class="svc-sa-card overflow-hidden flex flex-col h-full">
                        <div class="mac-window-bar svc-sa-bar">
                            <span class="dot" style="background:#FF5F57;"></span><span class="dot" style="background:#FFB237;"></span><span class="dot" style="background:#28C840;"></span>
                            <span class="svc-sa-url font-secondary">google.com/maps</span>
                        </div>
                        <div class="flex-1 svc-sa-body">
                            <div class="svc-sa-inner">
                                <div class="svc-sa-map">
                                    <div class="svc-sa-search">“HVAC repair near me” <span>Austin · 2.1 mi</span></div>
                                    <span class="svc-sa-pin" style="left:22%;top:52%;"></span>
                                    <span class="svc-sa-pin svc-sa-pin-hot" style="left:48%;top:40%;"></span>
                                    <span class="svc-sa-pin" style="left:68%;top:58%;"></span>
                                </div>
                                <div class="svc-sa-ranks" id="svc-sa-ranks">
                                    <div class="svc-sa-rank" data-id="comp-a">
                                        <span class="svc-sa-num">1</span>
                                        <div class="svc-sa-rank-main">
                                            <p>Generic HVAC Co.</p>
                                            <div class="svc-sa-meta">★ 4.6 · 412 reviews</div>
                                        </div>
                                    </div>
                                    <div class="svc-sa-rank" data-id="comp-b">
                                        <span class="svc-sa-num">2</span>
                                        <div class="svc-sa-rank-main">
                                            <p>AustinAir Services</p>
                                            <div class="svc-sa-meta">★ 4.7 · 287 reviews</div>
                                        </div>
                                    </div>
                                    <div class="svc-sa-rank" data-id="you">
                                        <span class="svc-sa-num">3</span>
                                        <div class="svc-sa-rank-main">
                                            <p>Your Business</p>
                                            <div class="svc-sa-meta">★ 4.9 · 198 reviews</div>
                                        </div>
                                        <span class="svc-sa-delta" hidden>↑ 6</span>
                                    </div>
                                </div>
                                <div class="svc-sa-foot-bar">Map-pack rank · #7 → #1 in 90 days</div>
                            </div>
                        </div>
                    </div>
                    <h3 class="font-primary font-bold text-base md:text-lg mt-4 mb-1 text-bodybg">{{ $s['cards'][0]['title'] ?? 'Climbing the map pack.' }}</h3>
                    <p class="font-secondary text-sm m-0 text-bodybg/70">{{ $s['cards'][0]['text'] ?? '' }}</p>
                </div>

                {{-- Card 2: GBP --}}
                <div class="flex flex-col">
                    <div class="svc-sa-card overflow-hidden flex flex-col h-full">
                        <div class="mac-window-bar svc-sa-bar">
                            <span class="dot" style="background:#FF5F57;"></span><span class="dot" style="background:#FFB237;"></span><span class="dot" style="background:#28C840;"></span>
                            <span class="svc-sa-url font-secondary">business.google.com</span>
                        </div>
                        <div class="flex-1 svc-sa-body">
                            <div class="svc-sa-inner" style="padding:12px;">
                                <div class="svc-sa-gbp-head">
                                    <div>
                                        <div class="svc-sa-gbp-title">Your Business</div>
                                        <div class="svc-sa-gbp-sub">Austin, TX</div>
                                    </div>
                                    <div class="svc-sa-gbp-pct">
                                        <div class="svc-sa-pct-num" id="svc-sa-pct">0%</div>
                                        <div class="svc-sa-pct-label">optimized</div>
                                    </div>
                                </div>
                                <div id="svc-sa-gbp-rows">
                                    @foreach([
                                        ['Categories', 'needs attention', 'HVAC + 3 secondary'],
                                        ['Photos', 'needs attention', '47 added'],
                                        ['Hours', 'needs attention', 'Open now · 24/7'],
                                        ['Weekly post', 'needs attention', 'Summer AC tune-up special'],
                                        ['Reviews this month', 'needs attention', '+18 (4.9★ avg)'],
                                    ] as $i => $row)
                                    <div class="svc-sa-gbp-row" data-i="{{ $i }}" data-done="{{ $row[2] }}">
                                        <div>
                                            <div class="svc-sa-gbp-row-title">{{ $row[0] }}</div>
                                            <div class="svc-sa-gbp-row-status">{{ $row[1] }}</div>
                                        </div>
                                        <span class="svc-sa-gbp-check">!</span>
                                    </div>
                                    @endforeach
                                </div>
                                <div class="svc-sa-gbp-foot">
                                    <span>Posts · Photos · Q&amp;A · Reviews</span>
                                    <span class="svc-sa-active">all active</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <h3 class="font-primary font-bold text-base md:text-lg mt-4 mb-1 text-bodybg">{{ $s['cards'][1]['title'] ?? 'A profile Google rewards.' }}</h3>
                    <p class="font-secondary text-sm m-0 text-bodybg/70">{{ $s['cards'][1]['text'] ?? '' }}</p>
                </div>

                {{-- Card 3: Citations --}}
                <div class="flex flex-col">
                    <div class="svc-sa-card overflow-hidden flex flex-col h-full">
                        <div class="mac-window-bar svc-sa-bar">
                            <span class="dot" style="background:#FF5F57;"></span><span class="dot" style="background:#FFB237;"></span><span class="dot" style="background:#28C840;"></span>
                            <span class="svc-sa-url font-secondary">yourbusiness · 200 directories</span>
                        </div>
                        <div class="flex-1 svc-sa-body">
                            <div class="svc-sa-inner" style="padding:12px;">
                                <div class="svc-sa-cit-head">
                                    <div class="svc-sa-cit-title-wrap">
                                        <span class="svc-sa-spin" id="svc-sa-spin" aria-hidden="true" style="display:inline-flex;width:16px;height:16px;flex-shrink:0;transform-origin:50% 50%;">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#FFB237" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" style="display:block;width:16px;height:16px;"><path d="M3 12a9 9 0 0 1 9-9 9.75 9.75 0 0 1 6.74 2.74L21 8"/><path d="M21 3v5h-5"/><path d="M21 12a9 9 0 0 1-9 9 9.75 9.75 0 0 1-6.74-2.74L3 16"/><path d="M8 16H3v5"/></svg>
                                        </span>
                                        <span class="svc-sa-cit-title">Citation cleanup</span>
                                    </div>
                                    <span class="svc-sa-cit-count" id="svc-sa-cit-count">0/8</span>
                                </div>
                                <p class="svc-sa-cit-sub">Name, address and phone fixed across 200+ directories.</p>
                                <div class="svc-sa-cit-grid" id="svc-sa-cit-grid">
                                    @foreach(['Google Business','Yelp','Apple Maps','Bing Places','Angi','BBB','Facebook','+ 193 more'] as $dir)
                                    <div class="svc-sa-cit-tile">
                                        <span>{{ $dir }}</span>
                                        <svg class="svc-sa-cit-ok" hidden xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#1FA97A" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                                    </div>
                                    @endforeach
                                </div>
                                <div class="svc-sa-cit-compare">
                                    <div class="svc-sa-cit-before">
                                        <div>Before</div>
                                        <strong>58% match</strong>
                                    </div>
                                    <div class="svc-sa-cit-after">
                                        <div>After</div>
                                        <strong>100% match</strong>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <h3 class="font-primary font-bold text-base md:text-lg mt-4 mb-1 text-bodybg">{{ $s['cards'][2]['title'] ?? 'Clean citations across 200+ sites.' }}</h3>
                    <p class="font-secondary text-sm m-0 text-bodybg/70">{{ $s['cards'][2]['text'] ?? '' }}</p>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
.svc-sa-grid{display:grid;grid-template-columns:1fr;gap:16px}
@media (min-width:768px){
  .svc-sa-grid{grid-template-columns:repeat(3,minmax(0,1fr));gap:12px}
}
#svc-see-action-grid > .flex.flex-col{display:flex;flex-direction:column;min-width:0;height:100%}
.svc-sa-card{border-radius:16px;border:1px solid rgba(255,255,255,.12);background:#fff;box-shadow:0 12px 40px rgba(0,0,0,.28);flex:1 1 auto;display:flex;flex-direction:column;min-height:420px}
@media (min-width:768px){
  .svc-sa-card{min-height:500px}
}
.svc-sa-bar{background:#F3F4F6;border-bottom:1px solid #E6E8EE;border-radius:16px 16px 0 0;gap:8px}
.svc-sa-url{display:inline-flex;align-items:center;margin-left:6px;padding:3px 10px;border-radius:6px;background:#E5E7EB;color:#4B5563;font-size:11px;line-height:1.3;max-width:calc(100% - 70px);overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.svc-sa-body{background:#fff;flex:1;display:flex;flex-direction:column}
.svc-sa-inner{border:1px solid #E6E8EE;border-radius:12px;overflow:hidden;margin:14px;box-sizing:border-box;flex:1;display:flex;flex-direction:column}
.svc-sa-map{background:linear-gradient(135deg,#e8f0e4 0%,#dfe8f2 55%,#f0ebe3 100%);height:96px;position:relative}
.svc-sa-search{position:absolute;left:10px;right:10px;top:10px;background:#fff;border-radius:999px;padding:6px 12px;font-size:11px;color:#0B1B33;box-shadow:0 1px 4px rgba(0,0,0,.08);display:flex;justify-content:space-between;gap:8px}
.svc-sa-search span{color:#8A93A3;white-space:nowrap}
.svc-sa-pin{position:absolute;width:12px;height:12px;border-radius:50% 50% 50% 0;background:#9AA3AF;transform:rotate(-45deg)}
.svc-sa-pin-hot{width:16px;height:16px;background:#FFB237;box-shadow:0 0 0 3px rgba(255,178,55,.35)}
.svc-sa-ranks{padding:10px}
.svc-sa-rank{display:flex;align-items:center;gap:10px;border:1px solid #E6E8EE;background:#fff;border-radius:10px;padding:8px 10px;margin-bottom:6px;transition:all .5s ease}
.svc-sa-rank.is-you{border-color:#FFB237;background:#FFF6E5;box-shadow:0 1px 0 rgba(255,178,55,.2)}
.svc-sa-rank.is-you .svc-sa-num{background:#FFB237;color:#fff}
.svc-sa-rank.is-you p{color:#B45309}
.svc-sa-num{width:22px;height:22px;border-radius:6px;background:#EEF1F5;color:#5A6578;font-size:11px;font-weight:700;display:flex;align-items:center;justify-content:center;flex-shrink:0}
.svc-sa-rank-main{flex:1;min-width:0}
.svc-sa-rank-main p{margin:0;font-size:12px;font-weight:700;color:#0B1B33;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.svc-sa-meta{font-size:10px;color:#8A93A3;margin-top:2px}
.svc-sa-delta{color:#1FA97A;font-size:11px;font-weight:800;white-space:nowrap}
.svc-sa-foot-bar{background:#FFB237;color:#fff;font-size:11px;font-weight:700;padding:10px 12px;text-align:center}
.svc-sa-gbp-head{display:flex;justify-content:space-between;gap:8px;margin-bottom:12px}
.svc-sa-gbp-title{font-size:13px;font-weight:700;color:#0B1B33}
.svc-sa-gbp-sub{font-size:11px;color:#5A6578}
.svc-sa-pct-num{font-size:22px;font-weight:800;line-height:1;color:#8A93A3;transition:color .3s;text-align:right}
.svc-sa-pct-num.is-done{color:#1FA97A}
.svc-sa-pct-label{font-size:10px;font-weight:600;color:#8A93A3;text-align:right}
.svc-sa-pct-num.is-done + .svc-sa-pct-label{color:#1FA97A}
.svc-sa-gbp-row{display:flex;align-items:center;justify-content:space-between;gap:8px;border-radius:10px;padding:8px 10px;margin-bottom:6px;background:#F7F8FA;transition:background .35s}
.svc-sa-gbp-row.is-done{background:#E8F7F1}
.svc-sa-gbp-row:nth-child(even).is-done{background:#EAF4FF}
.svc-sa-gbp-row-title{font-size:12px;font-weight:700;color:#0B1B33}
.svc-sa-gbp-row-status{font-size:10px;color:#8A93A3;margin-top:1px}
.svc-sa-gbp-row.is-done .svc-sa-gbp-row-status{color:#5A6578}
.svc-sa-gbp-check{width:18px;height:18px;border-radius:50%;background:#E5E7EB;color:#8A93A3;font-size:10px;font-weight:700;display:flex;align-items:center;justify-content:center;flex-shrink:0}
.svc-sa-gbp-row.is-done .svc-sa-gbp-check{background:#1FA97A;color:#fff}
.svc-sa-gbp-foot{display:flex;justify-content:space-between;gap:8px;margin-top:10px;padding-top:8px;border-top:1px solid #E6E8EE;font-size:10px;color:#8A93A3}
.svc-sa-active{color:#1FA97A;font-weight:700}
.svc-sa-cit-head{display:flex;align-items:center;justify-content:space-between;gap:8px;margin-bottom:6px}
.svc-sa-cit-title-wrap{display:flex;align-items:center;gap:8px}
.svc-sa-cit-title{font-size:12px;font-weight:700;color:#0B1B33}
.svc-sa-cit-count{font-size:12px;font-weight:800;color:#8A93A3;font-variant-numeric:tabular-nums}
.svc-sa-cit-sub{margin:0 0 10px;font-size:11px;color:#5A6578}
.svc-sa-cit-grid{display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-bottom:12px}
.svc-sa-cit-tile{border:1px solid #E6E8EE;border-radius:10px;padding:10px 8px;font-size:11px;font-weight:600;color:#0B1B33;background:#FAFBFC;display:flex;align-items:center;justify-content:space-between;gap:6px;min-height:40px;transition:background .3s,border-color .3s}
.svc-sa-cit-tile.is-done{background:#E8F7F1;border-color:#B7E4D0}
.svc-sa-cit-compare{display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-top:auto}
.svc-sa-foot-bar,.svc-sa-gbp-foot{margin-top:auto}
.svc-sa-cit-before,.svc-sa-cit-after{border-radius:10px;padding:10px;text-align:center}
.svc-sa-cit-before{border:1px solid #F5C518;background:#FFF8E6}
.svc-sa-cit-after{border:1px solid #1FA97A;background:#E8F7F1}
.svc-sa-cit-before div,.svc-sa-cit-after div{font-size:10px;color:#8A93A3;margin-bottom:2px}
.svc-sa-cit-before strong{font-size:14px;color:#D97706}
.svc-sa-cit-after strong{font-size:14px;color:#1FA97A}
.svc-sa-spin{display:inline-flex;width:16px;height:16px;flex-shrink:0;transform-origin:50% 50%;will-change:transform}
.svc-sa-spin svg{display:block;width:16px;height:16px}
@media (prefers-reduced-motion:reduce){
  .svc-sa-rank{transition:none}
}
</style>

<script>
(function () {
  var root = document.getElementById('svc-see-action');
  if (!root) return;
  var started = false;

  (function spinIcon() {
    var el = document.getElementById('svc-sa-spin');
    if (!el) return;
    var deg = 0;
    function frame() {
      deg = (deg + 6) % 360;
      el.style.transform = 'rotate(' + deg + 'deg)';
      requestAnimationFrame(frame);
    }
    requestAnimationFrame(frame);
  })();

  function runMap() {
    var list = document.getElementById('svc-sa-ranks');
    if (!list) return;
    var you = list.querySelector('[data-id="you"]');
    var a = list.querySelector('[data-id="comp-a"]');
    var b = list.querySelector('[data-id="comp-b"]');
    var delta = you.querySelector('.svc-sa-delta');

    function paint() {
      var rows = [].slice.call(list.children);
      rows.forEach(function (row, i) {
        var num = row.querySelector('.svc-sa-num');
        if (num) num.textContent = String(i + 1);
        row.classList.toggle('is-you', row.getAttribute('data-id') === 'you');
      });
    }

    function toTop() {
      list.insertBefore(you, list.firstChild);
      if (delta) delta.hidden = false;
      paint();
    }

    function toBottom() {
      list.appendChild(you);
      if (a) list.insertBefore(a, list.firstChild);
      if (b && a) list.insertBefore(b, a.nextSibling);
      if (delta) delta.hidden = true;
      paint();
    }

    paint();
    setTimeout(toTop, 900);

    // soft loop like reference feel
    setInterval(function () {
      toBottom();
      setTimeout(toTop, 1200);
    }, 7000);
  }

  function runGbp() {
    var pctEl = document.getElementById('svc-sa-pct');
    var rows = [].slice.call(document.querySelectorAll('#svc-sa-gbp-rows .svc-sa-gbp-row'));
    if (!pctEl) return;
    var target = 100;
    var current = 0;
    var i = 0;

    function tick() {
      current += 4;
      if (current > target) current = target;
      pctEl.textContent = current + '%';
      if (current >= 20 && i === 0) fill(0);
      if (current >= 40 && i === 1) fill(1);
      if (current >= 55 && i === 2) fill(2);
      if (current >= 70 && i === 3) fill(3);
      if (current >= 85 && i === 4) fill(4);
      if (current < target) requestAnimationFrame(function () { setTimeout(tick, 28); });
      else pctEl.classList.add('is-done');
    }

    function fill(idx) {
      if (i !== idx) return;
      var row = rows[idx];
      if (!row) return;
      row.classList.add('is-done');
      var status = row.querySelector('.svc-sa-gbp-row-status');
      var check = row.querySelector('.svc-sa-gbp-check');
      if (status) status.textContent = row.getAttribute('data-done');
      if (check) check.textContent = '✓';
      i++;
    }

    setTimeout(tick, 400);
  }

  function runCitations() {
    var countEl = document.getElementById('svc-sa-cit-count');
    var tiles = [].slice.call(document.querySelectorAll('#svc-sa-cit-grid .svc-sa-cit-tile'));
    if (!countEl) return;
    var n = 0;

    function step() {
      if (n >= tiles.length) {
        // spin keeps moving; reset tiles and loop
        setTimeout(function () {
          n = 0;
          tiles.forEach(function (t) {
            t.classList.remove('is-done');
            var ok = t.querySelector('.svc-sa-cit-ok');
            if (ok) ok.hidden = true;
          });
          countEl.textContent = '0/8';
          setTimeout(step, 500);
        }, 3500);
        return;
      }
      var tile = tiles[n];
      tile.classList.add('is-done');
      var ok = tile.querySelector('.svc-sa-cit-ok');
      if (ok) ok.hidden = false;
      n++;
      countEl.textContent = n + '/8';
      setTimeout(step, 420);
    }

    setTimeout(step, 500);
  }

  function start() {
    if (started) return;
    started = true;
    runMap();
    runGbp();
    runCitations();
  }

  if ('IntersectionObserver' in window) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (e) {
        if (e.isIntersecting) {
          start();
          io.disconnect();
        }
      });
    }, { threshold: 0.35 });
    io.observe(root);
  } else {
    start();
  }
})();
</script>
