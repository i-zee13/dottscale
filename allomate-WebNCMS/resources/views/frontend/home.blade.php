@extends('layouts.Frontend.app')

@section('title')
Dott Scale — Digital Marketing Agency in Austin, TX
@endsection

@section('meta_description')
We help businesses grow through SEO, web development, paid advertising, social media, reputation management, branding, and AI automation.
@endsection

@section('meta_keywords')
Dott Scale, digital marketing agency Austin, local SEO, Google Ads, web design, Austin TX
@endsection

@section('og_description')
Digital marketing agency in Austin, TX — SEO, ads, websites, and reputation built to grow local businesses.
@endsection

@section('content')
@php
    $homeImg = function ($path, $fallback) {
        if (empty($path)) {
            return $fallback;
        }
        if (str_starts_with($path, 'http') || str_starts_with($path, '/')) {
            return $path;
        }
        return '/storage/' . ltrim($path, '/');
    };
    $homeJson = function ($raw, $fallback = []) {
        if (empty($raw)) {
            return $fallback;
        }
        $decoded = is_string($raw) ? json_decode($raw, true) : $raw;
        return is_array($decoded) && count($decoded) ? $decoded : $fallback;
    };
    $heroHeading = $home?->heading_1 ?? 'Digital Marketing Agency in Austin, TX';
    $heroParagraph = $home?->heading_2 ?? 'We help businesses grow through SEO, web development, paid advertising, social media, reputation management, branding, and AI automation.';
    $heroCtaPrimary = $home?->hero_cta_primary ?? 'Get a Free Strategy Call';
    $heroCtaSecondary = $home?->hero_cta_secondary ?? 'Get Started';
    $aboutHeading = $home?->large_heading ?? 'Digital marketing for businesses in Austin, TX';
    $aboutParagraph = $home?->paragraph ?? "Austin's business market is crowded and search-driven — customers decide who to call largely based on who shows up first in Google Search and Maps. We build that visibility from the ground up: a Google Business Profile that ranks, a website that converts once someone clicks, and a reputation that holds up under scrutiny. Local SEO and paid advertising work together so you're found in the moment someone's ready to hire, and every channel feeds a website built to close the deal, not just collect a visit.";
    $aboutCta = $home?->award_heading ?? 'Learn More About Us';
    $aboutEyebrow = $home?->about_eyebrow ?? 'Local to Austin';
    $desktopImg = $homeImg($home?->desktop_img, '/images/hero-orange-source.jpg') . '?v=16';
    $mobileImg = $homeImg($home?->mobile_img, '/images/hero-orange-source.jpg') . '?v=16';
    $aboutImg = '/images/about-local-austin.jpg?v=2';
    $stats = $homeJson($home?->stats_json ?? null, [
        ['value' => '40+', 'label' => 'Businesses helped'],
        ['value' => '5+', 'label' => 'Years of experience'],
        ['value' => '120+', 'label' => 'Projects completed'],
        ['value' => '4.9★', 'label' => 'Average client rating'],
    ]);
    $servicesEyebrow = $home?->services_eyebrow ?? 'What we do';
    $servicesHeading = $home?->services_heading ?? 'Digital marketing services for Austin businesses';
    $whyEyebrow = $home?->why_eyebrow ?? 'Why Dott Scale';
    $whyHeading = $home?->why_heading ?? 'A growth partner, not just another marketing agency';
    $whyItems = $homeJson($home?->why_json ?? null, [
        ['title' => 'Strategy before execution', 'text' => 'We map the plan before we touch a single ad or page.'],
        ['title' => 'Data-driven decisions', 'text' => 'Every move is backed by numbers, not guesswork.'],
        ['title' => 'SEO, paid, and web working together', 'text' => 'Channels are built to reinforce each other, not compete.'],
        ['title' => 'Transparent reporting', 'text' => "You'll always know what's working and what isn't."],
        ['title' => 'Conversion-focused approach', 'text' => "Traffic that doesn't turn into calls isn't the goal."],
        ['title' => 'Scalable systems', 'text' => 'Built to grow with you, from one market to many.'],
    ]);
    $aboutList = $homeJson($home?->about_list_json ?? null, [
        'Austin market positioning', 'Local search visibility', 'Google Business Profile', 'Search engine optimization',
        'Paid advertising', 'Website conversion', 'Reputation management', 'Local customer acquisition',
    ]);
    $processEyebrow = $home?->process_eyebrow ?? 'Process';
    $processHeading = $home?->process_heading ?? 'How we grow your business';
    $processItems = $homeJson($home?->process_json ?? null, [
        ['n' => '01', 'title' => 'Discover', 'text' => 'Understand your business, market, competitors, and goals.'],
        ['n' => '02', 'title' => 'Build', 'text' => 'Website, SEO foundations, campaigns, branding, and systems.'],
        ['n' => '03', 'title' => 'Optimize', 'text' => 'Use data to improve rankings, traffic, leads, and conversions.'],
        ['n' => '04', 'title' => 'Scale', 'text' => 'Expand the strategies and channels that are proving out.'],
    ]);
    $proofEyebrow = 'Tangible Results';
    $proofHeading = 'Proof across industries, not pitches';
    $proofIntro = 'From local SEO growth to paid ads to websites that convert, our work shows up in the numbers. Every result here is earned, measured, and real.';
    $proofStatLeftTitle = '3× MORE CALLS';
    $proofStatLeftText = 'The average lift local businesses see after Google Business Profile and map-pack optimization.';
    $proofMidTitle = 'Local Growth Is in Our DNA';
    $proofMidText = 'We build visibility where Austin customers actually search — Maps, Google, and high-intent ads — then land them on pages designed to book the job. SEO, paid, and web work as one system.';
    $proofStatRightTitle = '75% FASTER';
    $proofStatRightText = 'How quickly leads get answered when tracking, CTAs, and follow-up systems replace guesswork.';
    $proofLeftImg = '/images/proof-left.jpg?v=3';
    $proofRightImg = '/images/proof-celebration.jpg?v=2';
    $proofItems = $homeJson($home?->proof_json ?? null, []);
    $industriesEyebrow = $home?->industries_eyebrow ?? 'Who we work with';
    $industriesHeading = $home?->industries_heading ?? 'Industries we serve';
    $industries = $homeJson($home?->industries_json ?? null, [
        'Home Services', 'Professional Services', 'Local Businesses', 'E-commerce', 'Healthcare', 'Real Estate', 'B2B',
    ]);
    $visibilityEyebrow = $home?->visibility_eyebrow ?? 'Local visibility';
    $visibilityHeading = $home?->visibility_heading ?? 'Get found where Austin customers are searching';
    $visibilityList = $homeJson($home?->visibility_list_json ?? null, [
        'Google Search & Maps rankings', 'Google Business Profile optimization', 'Reviews and reputation signals',
        'Local citations and listings', 'Local landing pages built to convert',
    ]);
    $visibilityCtaText = $home?->visibility_cta_text ?? 'See our Local SEO service';
    $visibilityCtaLink = $home?->visibility_cta_link ?? 'services/local-seo';
    $visibilityCardTitle = $home?->visibility_card_title ?? 'Dott Scale';
    $visibilityCardSubtitle = $home?->visibility_card_subtitle ?? 'Austin, Texas';
    $visibilityCardRating = $home?->visibility_card_rating ?? '★★★★★ 4.9 on Google · 40+ reviews';
    $ctaHeading = $home?->cta_heading ?? 'Ready to grow your business?';
    $ctaParagraph = $home?->cta_paragraph ?? "Tell us about your business and we'll map out where the fastest wins are.";
    $ctaPrimary = $home?->cta_primary_text ?? 'Book Your Free Strategy Call';
    $ctaSecondary = $home?->cta_secondary_text ?? 'Explore Our Services';
    $defaultSectionOrder = [
        'hero' => 1, 'stats' => 2, 'services' => 3, 'about' => 4, 'why' => 5,
        'industries' => 6, 'visibility' => 7, 'process' => 8, 'proof' => 9, 'horizon' => 10, 'cta' => 110,
    ];
    $sectionOrder = $homeJson($home?->sections_order_json ?? null, $defaultSectionOrder);
    foreach ($defaultSectionOrder as $key => $priority) {
        $sectionOrder[$key] = isset($sectionOrder[$key]) && is_numeric($sectionOrder[$key])
            ? (int) $sectionOrder[$key]
            : $priority;
    }
    $sectionOrder['industries'] = 6;
    $sectionOrder['visibility'] = 7;
    $sectionOrder['process'] = 8;
    $sectionOrder['proof'] = 9;
    $so = fn ($key) => (int) ($sectionOrder[$key] ?? $defaultSectionOrder[$key] ?? 99);
    $homeSchema = '';
    if (!empty($home?->page_meta_tags)) {
        $metaDecoded = is_string($home->page_meta_tags) ? json_decode($home->page_meta_tags) : $home->page_meta_tags;
        if (is_array($metaDecoded) || is_object($metaDecoded)) {
            foreach ($metaDecoded as $meta) {
                $meta = (object) $meta;
                if (!empty($meta->meta_structure_tags)) {
                    $homeSchema = trim($meta->meta_structure_tags);
                }
            }
        }
    }
@endphp
<div class="IDL70G23RUJ9HEB4"></div>
@if(!empty($homeSchema))
<script type="application/ld+json">{!! $homeSchema !!}</script>
@endif

<div class="home-sections-stack" style="display:flex;flex-direction:column;">
@php
    $heroSlides = [
        [
            'img_lg' => '/images/hero-slide-1-lg.jpg?v=1',
            'img_md' => '/images/hero-slide-1-md.jpg?v=1',
            'img_sm' => '/images/hero-slide-1-sm.jpg?v=1',
            'eyebrow' => 'Local SEO · Austin',
            'heading' => 'Get found where Austin customers search',
            'text' => 'Local SEO, Google Business Profile, and Maps rankings that put your business in front of ready-to-buy customers.',
            'cta1' => $heroCtaPrimary,
            'cta1_href' => '/contact-us',
            'cta2' => 'Local SEO',
            'cta2_href' => '#services',
        ],
        [
            'img_lg' => '/images/hero-slide-2-lg.jpg?v=1',
            'img_md' => '/images/hero-slide-2-md.jpg?v=1',
            'img_sm' => '/images/hero-slide-2-sm.jpg?v=1',
            'eyebrow' => 'PPC · Web · Growth',
            'heading' => 'Ads and websites that turn clicks into clients',
            'text' => 'Google Ads, conversion-focused web design, and AI automation — built so traffic becomes calls, leads, and revenue.',
            'cta1' => 'Book Your Free Strategy Call',
            'cta1_href' => '/contact-us',
            'cta2' => 'Our Services',
            'cta2_href' => '#services',
        ],
        [
            'img_lg' => '/images/hero-slide-3-lg.jpg?v=1',
            'img_md' => '/images/hero-slide-3-md.jpg?v=1',
            'img_sm' => '/images/hero-slide-3-sm.jpg?v=1',
            'eyebrow' => 'Branding · Social · Reputation',
            'heading' => 'Stand out in a crowded Austin market',
            'text' => 'Brand identity, social media, and reputation management that make your business look as strong as it performs.',
            'cta1' => 'Get a Free Strategy Call',
            'cta1_href' => '/contact-us',
            'cta2' => 'Explore Services',
            'cta2_href' => '#services',
        ],
    ];
@endphp
<section class="z-[1] min-h-screen flex items-center relative IDMEJHT2SVHL8J813 IDMEJIKW527FZEE0" style="order:{{ $so('hero') }}">
    <div class="relative w-full h-screen overflow-hidden bg-[#080501]">
        <div class="swiper heroSwiper absolute inset-0 h-full w-full z-0">
            <div class="swiper-wrapper">
                @foreach($heroSlides as $slide)
                <div class="swiper-slide hero-panel">
                    <div class="hero-panel-media">
                        <picture>
                            <source media="(max-width: 767px)" srcset="{{ $slide['img_sm'] }}" width="1080" height="1920">
                            <source media="(max-width: 1199px)" srcset="{{ $slide['img_md'] }}" width="1440" height="900">
                            <img width="1920" height="1080" src="{{ $slide['img_lg'] }}" alt="{{ $slide['heading'] }}" title="{{ $slide['heading'] }}">
                        </picture>
                    </div>
                    <div class="pointer-events-none absolute inset-0 z-[1] hero-fog"></div>
                </div>
                @endforeach
            </div>
            <div class="swiper-pagination hero-swiper-pagination !bottom-6 z-[3]"></div>
        </div>
        <div class="absolute inset-0 z-[2] flex items-center pointer-events-none">
            <div class="container mx-auto px-3 sm:px-4">
                <div id="heroPersistentCard" class="pointer-events-auto text-bodybg bg-black/45 border border-white/15 shadow-[inset_0_0_50px_rgba(255,255,255,0.08)] rounded-[6px] backdrop-blur-[30px] p-[20px] sm:p-10 w-full md:w-[790px]">
                    <div class="hero-copy">
                        <div class="hero-eyebrow font-primary inline-block bg-bodybg/20 text-bodybg text-[11px] rounded-[6px] pr-4 pl-2 py-1 mb-4 uppercase tracking-[2px]">
                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="#FFB237" viewBox="0 0 16 16" class="inline-flex"><path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4"></path></svg> <span id="heroEyebrowText">{{ $heroSlides[0]['eyebrow'] }}</span>
                        </div>
                        <h1 id="heroHeadingText" class="hero-heading leading-none text-[26px] sm:text-[30px] md:text-[34px] lg:text-[40px] xl:text-[46px] font-primary font-bold text-white uppercase mb-3 md:mb-5">{{ $heroSlides[0]['heading'] }}</h1>
                        <p id="heroBodyText" class="hero-text font-secondary font-normal text-sm sm:text-base text-bodybg mb-2 md:mb-4 opacity-70">{{ $heroSlides[0]['text'] }}</p>
                        <div class="hero-ctas flex flex-wrap gap-3">
                            <a id="heroCta1" href="{{ $heroSlides[0]['cta1_href'] }}" title="{{ $heroSlides[0]['cta1'] }}" class="red-arrow-btn group bg-bodybg text-primary rounded-[6px] h-[40px] w-max px-4 flex items-center justify-center transition-all duration-300 ease-in-out">{{ $heroSlides[0]['cta1'] }}</a>
                            <a id="heroCta2" href="{{ $heroSlides[0]['cta2_href'] }}" title="{{ $heroSlides[0]['cta2'] }}" class="group border border-white/20 text-bodybg rounded-[6px] h-[40px] w-max px-4 flex items-center justify-center hover:bg-bodybg/10 transition-all duration-300 ease-in-out">{{ $heroSlides[0]['cta2'] }}</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<style>
.heroSwiper .swiper-pagination-bullet{background:#fff;opacity:.45}
.heroSwiper .swiper-pagination-bullet-active{background:#FFB237;opacity:1}
.heroSwiper,
.heroSwiper .swiper-wrapper,
.heroSwiper .hero-panel{
  height:100%;
  width:100%;
}
.hero-panel{position:relative;background:#080501;overflow:hidden}
.hero-panel-media{
  position:absolute;inset:0;z-index:0;
  background:#080501;
}
.hero-panel-media picture,
.hero-panel-media img{
  width:100%;
  height:100%;
  display:block;
}
.hero-panel-media img{
  object-fit:cover;
  object-position:center center;
}
.hero-fog{
  background:
    linear-gradient(180deg,#080501 0%,#080501 10%,rgba(8,5,1,.95) 16%,rgba(8,5,1,.55) 26%,transparent 38%),
    linear-gradient(0deg,#080501 0%,#080501 10%,rgba(8,5,1,.95) 16%,rgba(8,5,1,.55) 26%,transparent 38%),
    linear-gradient(90deg,#080501 0%,#080501 36%,rgba(8,5,1,.92) 50%,rgba(8,5,1,.4) 66%,transparent 82%),
    radial-gradient(80% 65% at 82% 50%,transparent 32%,rgba(8,5,1,.22) 68%,rgba(8,5,1,.55) 100%);
}
@media (max-width:767px){
  .hero-fog{
    background:none;
  }
}
#heroPersistentCard{opacity:1}
#heroPersistentCard .hero-eyebrow,
#heroPersistentCard .hero-text,
#heroPersistentCard .hero-ctas{
  opacity:0;
  transform:translateX(-20px);
}
#heroPersistentCard .hero-word{
  opacity:0;
  transform:translateX(-28px);
  filter:blur(6px);
  display:inline-block;
}
#heroPersistentCard.is-ready .hero-eyebrow{
  opacity:1;transform:translateX(0);
  transition:opacity .4s ease .08s, transform .5s cubic-bezier(.22,1,.36,1) .08s;
}
#heroPersistentCard.is-ready .hero-word{
  opacity:1;transform:translateX(0);filter:blur(0);
  transition:opacity .45s ease, transform .55s cubic-bezier(.22,1,.36,1), filter .55s ease;
  transition-delay:calc(.18s + var(--i) * .06s);
}
#heroPersistentCard.is-ready .hero-text{
  opacity:1;transform:translateX(0);
  transition:opacity .45s ease .55s, transform .55s cubic-bezier(.22,1,.36,1) .55s;
}
#heroPersistentCard.is-ready .hero-ctas{
  opacity:1;transform:translateX(0);
  transition:opacity .45s ease .7s, transform .55s cubic-bezier(.22,1,.36,1) .7s;
}
.svc-hover-card{
  transition:background .35s ease,border-color .35s ease,box-shadow .35s ease,transform .35s ease;
  cursor:pointer;
}
.svc-hover-card h3,
.svc-hover-card h4,
.svc-hover-card p,
.svc-hover-card img,
.svc-hover-card .text-secondary,
.svc-hover-card .plus-icon2,
.svc-hover-card>div>a,
.svc-hover-card a.group{
  transition:color .35s ease,opacity .35s ease,background .35s ease,filter .35s ease,fill .35s ease;
}
.svc-hover-card:hover{
  background:#FFB237!important;
  border-color:#FFB237!important;
  box-shadow:none!important;
  transform:translateY(-4px);
}
.svc-hover-card:hover h3,
.svc-hover-card:hover h4,
.svc-hover-card:hover p,
.svc-hover-card:hover .text-secondary{
  color:#fff!important;
  opacity:1!important;
}
.svc-hover-card:hover .plus-icon2{
  color:#fff!important;
  fill:#fff!important;
}
.svc-hover-card:hover img{
  filter:brightness(0) invert(1)!important;
  opacity:1!important;
}
.svc-hover-card:hover a.group{
  background:#080501!important;
}
.svc-hover-card:hover a.group svg{
  color:#FFB237!important;
  fill:#FFB237!important;
}
.faq .faq-item{
  position:relative;
  overflow:hidden;
  isolation:isolate;
  transition:border-color .35s ease;
}
.faq .faq-item::before{
  content:"";
  position:absolute;
  inset:0;
  background:#FFB237;
  transform:scaleX(0);
  transform-origin:left center;
  transition:transform .45s cubic-bezier(.22,1,.36,1);
  z-index:0;
  pointer-events:none;
}
.faq .faq-item:hover::before,
.faq .faq-item.active:hover::before{
  transform:scaleX(1);
}
.faq .faq-item:hover{
  border-color:#FFB237!important;
}
.faq .faq-item > *{
  position:relative;
  z-index:1;
}
.faq .faq-item:hover .faq-question,
.faq .faq-item:hover .faq-question svg,
.faq .faq-item:hover .faq-content p{
  color:#fff!important;
  transition:color .3s ease;
}
.faq .faq-question,
.faq .faq-content p{
  transition:color .3s ease;
}
.client-logos-marquee .client-logo-img{
  display:block;
  mix-blend-mode:normal;
  filter:none!important;
  background:transparent!important;
  max-width:100%;
  height:auto;
}
.client-logos-marquee .marquee__track > div{
  min-width:100px;
  width:100px;
  flex:0 0 100px;
  box-sizing:border-box;
}
@media (min-width:640px){
  .client-logos-marquee .marquee__track > div{
    min-width:140px;
    width:140px;
    flex-basis:140px;
  }
}
@media (min-width:768px){
  .client-logos-marquee .marquee__track > div{
    min-width:160px;
    width:160px;
    flex-basis:160px;
  }
}
@media (min-width:1024px){
  .proof-bento{
    grid-template-columns:1fr 1fr 1fr;
    grid-template-rows:200px 1fr;
    height:500px;
    grid-template-areas:
      "statL mid imgR"
      "imgL mid statR";
  }
  .proof-stat-left{grid-area:statL;order:unset!important}
  .proof-img-left{grid-area:imgL;order:unset!important;height:100%}
  .proof-mid{grid-area:mid;order:unset!important;height:100%}
  .proof-img-right{grid-area:imgR;order:unset!important;height:100%}
  .proof-stat-right{grid-area:statR;order:unset!important}
}
</style>
<script>
document.addEventListener('DOMContentLoaded', function () {
    if (typeof Swiper === 'undefined') return;
    var slides = @json($heroSlides);
    var card = document.getElementById('heroPersistentCard');
    var eyebrow = document.getElementById('heroEyebrowText');
    var heading = document.getElementById('heroHeadingText');
    var body = document.getElementById('heroBodyText');
    var cta1 = document.getElementById('heroCta1');
    var cta2 = document.getElementById('heroCta2');
    var lastIndex = 0;

    function renderHeading(text) {
        var words = String(text || '').trim().split(/\s+/);
        heading.innerHTML = words.map(function (w, i) {
            return '<span class="hero-word" style="--i:' + i + '">' + w + '</span>' + (i < words.length - 1 ? ' ' : '');
        }).join('');
    }

    function applySlide(i, animate) {
        var s = slides[i];
        if (!s || !card) return;
        if (animate) card.classList.remove('is-ready');
        eyebrow.textContent = s.eyebrow;
        renderHeading(s.heading);
        body.textContent = s.text;
        cta1.textContent = s.cta1;
        cta1.href = s.cta1_href;
        cta1.title = s.cta1;
        cta2.textContent = s.cta2;
        cta2.href = s.cta2_href;
        cta2.title = s.cta2;
        requestAnimationFrame(function () {
            requestAnimationFrame(function () {
                card.classList.add('is-ready');
            });
        });
    }

    renderHeading(slides[0].heading);
    card.classList.add('is-ready');

    new Swiper('.heroSwiper', {
        loop: true,
        effect: 'fade',
        fadeEffect: { crossFade: true },
        autoplay: { delay: 5200, disableOnInteraction: false },
        speed: 900,
        pagination: { el: '.hero-swiper-pagination', clickable: true },
        on: {
            slideChange: function () {
                var i = this.realIndex;
                if (i === lastIndex) return;
                lastIndex = i;
                applySlide(i, true);
            }
        }
    });

    if (document.querySelector('.reviewSwiper .swiper-slide')) {
        new Swiper('.reviewSwiper', {
            slidesPerView: 1,
            spaceBetween: 16,
            loop: true,
            speed: 800,
            autoplay: { delay: 3000, disableOnInteraction: false, pauseOnMouseEnter: true },
            breakpoints: {
                640: { slidesPerView: 1, spaceBetween: 16 },
                768: { slidesPerView: 2, spaceBetween: 20 },
                1024: { slidesPerView: 3, spaceBetween: 20 },
                1280: { slidesPerView: 4, spaceBetween: 20 }
            }
        });
    }
});
</script>

<section class="py-4 md:py-8" style="order:{{ $so('stats') }}">
    <div class="container mx-auto px-3 sm:px-4">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 md:gap-4">
            @foreach($stats as $stat)
            <div class="bg-bodybg/10 border border-white/10 shadow-[inset_0_0_50px_rgba(255,255,255,0.1)] backdrop-blur-[30px] rounded-[6px] p-4 md:p-6 text-center">
                <div class="font-primary text-2xl md:text-4xl font-bold text-secondary mb-1">{{ $stat['value'] ?? '' }}</div>
                <p class="font-secondary text-xs sm:text-sm text-bodybg/70 m-0">{{ $stat['label'] ?? '' }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

<section id="services" class="py-4 md:py-10 home-our-services IDMEH5PS2RJVLE01" style="order:{{ $so('services') }}">
    @php
        $svcList = ($services ?? collect())->values()->take(6)->values();
        $svc = fn ($i) => $svcList->get($i);
        $svcHref = fn ($i) => ltrim(optional($svc($i))->route ?? '#', '/');
        $arrow = '<svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 16 16" fill="currentColor" class="bi bi-arrow-right-short text-[#212529]"><path fill-rule="evenodd" d="M4 8a.5.5 0 0 1 .5-.5h5.793L8.146 5.354a.5.5 0 1 1 .708-.708l3 3a.5.5 0 0 1 0 .708l-3 3a.5.5 0 0 1-.708-.708L10.293 8.5H4.5A.5.5 0 0 1 4 8"></path></svg>';
    @endphp
    <div class="container mx-auto px-3 sm:px-4">
        <div class="font-primary inline-block bg-bodybg/20 backdrop-blur-[40px] text-bodybg text-[11px] rounded-[6px] pr-4 pl-2 py-1 mb-3 md:mb-5 uppercase tracking-[2px]">
            <p data-raw-content="true"><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="#FFB237" viewBox="0 0 16 16" class="inline-flex"><path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4"></path></svg> {{ $servicesEyebrow }}</p>
        </div>
        <h2 data-raw-content="true" class="capitalize text-xl sm:text-2xl md:text-3xl lg:text-4xl font-bold text-white font-primary mb-3 md:mb-5 lg:mb-7">{{ $servicesHeading }}</h2>
        @if($svcList->isEmpty())
        <p class="font-secondary text-sm text-bodybg/70">Services coming soon.</p>
        @else
        <div class="grid grid-cols-12 gap-4 sm:gap-6">
            @if($svc(0))
            <div class="group col-span-12 xl:col-span-3">
                <div class="svc-hover-card bg-bodybg/10 border border-white/10 shadow-[inset_0_0_50px_rgba(255,255,255,0.1)] backdrop-blur-[30px] text-bodybg flex flex-wrap justify-start content-between text-sm h-full p-[15px] md:p-6 rounded-[6px] space-y-4">
                    <div class="w-full">
                        <div class="flex justify-between items-start">
                            <div>
                                <h3 data-raw-content="true" class="font-primary text-lg md:text-xl font-semibold text-bodybg capitalize mr-3">{{ $svc(0)->service_name }}</h3>
                            </div>
                            @if(!empty($svc(0)->icon))
                            <div class="pl-0">
                                <div class="shrink-0"><img src="{{ $svc(0)->icon }}" alt="" width="100" height="100" class="w-[26px] md:w-[30px] h-[26px] md:h-[30px] object-contain filter invert brightness-0 opacity-50"></div>
                            </div>
                            @endif
                        </div>
                    </div>
                    <p data-raw-content="true" class="font-secondary font-normal text-sm sm:text-base text-bodybg/70">{{ $svc(0)->description }}</p>
                    <div><a href="{{ $svcHref(0) }}" title="Learn More" class="group bg-bodybg rounded-[6px] w-[40px] h-[40px] flex items-center justify-center hover:w-[70px] focus:w-[70px] transition-all duration-300 ease-in-out">{!! $arrow !!}</a></div>
                </div>
            </div>
            @endif
            <div class="group col-span-12 xl:col-span-9">
                <div class="grid grid-cols-12 gap-4 sm:gap-6 mb-4 md:mb-6">
                    @foreach([1,2,3] as $i)
                    @if($svc($i))
                    <div class="group col-span-12 md:col-span-4">
                        <div class="svc-hover-card min-h-[150px] md:min-h-[200px] p-[15px] md:p-[20px] bg-bodybg/10 border border-white/10 shadow-[inset_0_0_50px_rgba(255,255,255,0.1)] backdrop-blur-[30px] flex flex-col justify-between content-baseline rounded-[6px]">
                            <div class="flex flex-row items-start justify-between">
                                <h3 data-raw-content="true" class="font-primary text-lg md:text-xl font-semibold text-bodybg capitalize mr-3">{{ $svc($i)->service_name }}</h3>
                                @if(!empty($svc($i)->icon))
                                <div class="shrink-0"><img src="{{ $svc($i)->icon }}" alt="" width="100" height="100" class="w-[26px] md:w-[30px] h-[26px] md:h-[30px] object-contain filter invert brightness-0 opacity-50"></div>
                                @endif
                            </div>
                            <div class="flex flex-row items-end justify-between">
                                <p data-raw-content="true" class="font-secondary font-normal text-xs sm:text-sm text-bodybg/70 mr-3">{{ $svc($i)->description }}</p>
                                <div>
                                    <div class="w-[100px]"><a href="{{ $svcHref($i) }}" title="Learn More" class="float-right group bg-bodybg rounded-[6px] w-[40px] h-[40px] flex items-center justify-center hover:w-[70px] focus:w-[70px] transition-all duration-300 ease-in-out">{!! $arrow !!}</a></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                    @endforeach
                </div>
                <div class="grid grid-cols-12 gap-4 sm:gap-6 mb-4 md:mb-6">
                    @if($svc(4))
                    <div class="group col-span-12 sm:col-span-6 md:col-span-8">
                        <div class="svc-hover-card min-h-[150px] md:min-h-[200px] p-[15px] md:p-[20px] bg-bodybg/10 border border-white/10 shadow-[inset_0_0_50px_rgba(255,255,255,0.1)] backdrop-blur-[30px] flex flex-col justify-between content-baseline rounded-[6px]">
                            <div class="flex flex-row items-start justify-between">
                                <h3 data-raw-content="true" class="font-primary text-lg md:text-xl font-semibold text-bodybg capitalize mr-3">{{ $svc(4)->service_name }}</h3>
                                @if(!empty($svc(4)->icon))
                                <div class="shrink-0"><img src="{{ $svc(4)->icon }}" alt="" width="100" height="100" class="w-[26px] md:w-[30px] h-[26px] md:h-[30px] object-contain filter invert brightness-0 opacity-50"></div>
                                @endif
                            </div>
                            <div class="flex flex-row items-end justify-between">
                                <p data-raw-content="true" class="font-secondary font-normal text-xs sm:text-sm text-bodybg/70 mr-3">{{ $svc(4)->description }}</p>
                                <div>
                                    <div class="w-[100px]"><a href="{{ $svcHref(4) }}" title="Learn More" class="float-right group bg-bodybg rounded-[6px] w-[40px] h-[40px] flex items-center justify-center hover:w-[70px] focus:w-[70px] transition-all duration-300 ease-in-out">{!! $arrow !!}</a></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                    @if($svc(5))
                    <div class="group col-span-12 sm:col-span-6 md:col-span-4">
                        <div class="svc-hover-card min-h-[150px] md:min-h-[200px] p-[15px] md:p-[20px] bg-bodybg/10 border border-white/10 shadow-[inset_0_0_50px_rgba(255,255,255,0.1)] backdrop-blur-[30px] flex flex-col justify-between content-baseline rounded-[6px]">
                            <div class="flex flex-row items-start justify-between">
                                <h3 data-raw-content="true" class="font-primary text-lg md:text-xl font-semibold text-bodybg capitalize mr-3">{{ $svc(5)->service_name }}</h3>
                                @if(!empty($svc(5)->icon))
                                <div class="shrink-0"><img src="{{ $svc(5)->icon }}" alt="" width="100" height="100" class="w-[26px] md:w-[30px] h-[26px] md:h-[30px] object-contain filter invert brightness-0 opacity-50"></div>
                                @endif
                            </div>
                            <div class="flex flex-row items-end justify-between">
                                <p data-raw-content="true" class="font-secondary font-normal text-xs sm:text-sm text-bodybg/70 mr-3">{{ $svc(5)->description }}</p>
                                <div>
                                    <div class="w-[100px]"><a href="{{ $svcHref(5) }}" title="Learn More" class="float-right group bg-bodybg rounded-[6px] w-[40px] h-[40px] flex items-center justify-center hover:w-[70px] focus:w-[70px] transition-all duration-300 ease-in-out">{!! $arrow !!}</a></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
        @endif
    </div>
</section>

<section class="py-4 md:py-10" style="order:{{ $so('why') }}">
    <div class="container mx-auto px-3 sm:px-4">
        <div class="font-primary inline-block bg-bodybg/20 backdrop-blur-[40px] text-bodybg text-[11px] rounded-[6px] pr-4 pl-2 py-1 mb-3 md:mb-5 uppercase tracking-[2px]">
            <p data-raw-content="true"><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="#FFB237" viewBox="0 0 16 16" class="inline-flex"><path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4"></path></svg> {{ $whyEyebrow }}</p>
        </div>
        <h2 data-raw-content="true" class="capitalize text-xl sm:text-2xl md:text-3xl lg:text-4xl font-bold text-white font-primary mb-4 md:mb-7">{{ $whyHeading }}</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 md:gap-4">
            @foreach($whyItems as $item)
            <div class="bg-bodybg/10 border border-white/10 shadow-[inset_0_0_50px_rgba(255,255,255,0.1)] backdrop-blur-[30px] rounded-[6px] p-4 md:p-6 pl-4 border-l-2 border-l-secondary">
                <h3 data-raw-content="true" class="font-primary text-base md:text-lg font-semibold text-bodybg mb-2">{{ $item['title'] ?? '' }}</h3>
                <p data-raw-content="true" class="font-secondary text-sm text-bodybg/70 m-0">{{ $item['text'] ?? '' }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

<section class="py-4 md:py-10 IDMELHLKGP4KI8K1" style="order:{{ $so('about') }}">
    <div class="container mx-auto px-3 sm:px-4">
        <div class="relative flex flex-col gap-3 md:block">
            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="currentColor" viewBox="0 0 16 16" class="hidden md:inline-flex plus-icon1 z-[10]">
                <path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4"></path>
            </svg>
            <figure class="m-0">
                <img width="1200" height="800" src="{{ $aboutImg }}" alt="{{ $aboutHeading }}" class="w-full h-[260px] sm:h-[360px] md:h-[600px] lg:h-[800px] object-cover rounded-[6px]" style="object-position:22% center">
            </figure>
            <div class="relative md:absolute md:bottom-[30px] md:right-[30px] w-full md:w-[50%] lg:w-[40%] p-4 md:p-6 bg-bodybg/10 md:bg-black/60 border border-white/10 shadow-[inset_0_0_50px_rgba(255,255,255,0.08)] backdrop-blur-[30px] md:backdrop-blur-[40px] rounded-[6px] IDMELHLKGT9FEAJ2">
                <div class="flex flex-col justify-between items-start md:min-h-[300px]">
                    <div class="font-primary inline-block bg-bodybg/20 backdrop-blur-[40px] text-bodybg text-[11px] rounded-[6px] pr-4 pl-2 py-1 mb-3 md:mb-5 uppercase tracking-[2px] IDMELHLKGTZ46X23">
                        <p data-raw-content="true"> <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="#FFB237" viewBox="0 0 16 16" class="inline-flex">
                                <path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4"></path>
                            </svg> {{ $aboutEyebrow }}</p>
                    </div>
                    <h2 data-raw-content="true" class="leading-none capitalize text-xl sm:text-2xl md:text-3xl lg:text-4xl font-bold text-bodybg font-primary mb-3 sm:mb-5 flex">{{ $aboutHeading }}</h2>
                    <p data-raw-content="true" class="font-secondary font-normal text-sm md:text-base text-bodybg/70 mb-3 md:mb-4">{{ $aboutParagraph }}</p>
                    <ul class="font-secondary text-xs sm:text-sm text-bodybg/70 grid grid-cols-1 sm:grid-cols-2 gap-x-4 gap-y-1.5 mb-3 md:mb-5 list-disc pl-5 w-full">
                        @foreach($aboutList as $item)
                        <li>{{ is_array($item) ? ($item['label'] ?? '') : $item }}</li>
                        @endforeach
                    </ul>
                    <a href="about-us" title="{{ $aboutCta }}" class="red-arrow-btn group mt-2 bg-bodybg text-primary rounded-[6px] h-[40px] w-max px-4 flex items-center justify-center transition-all duration-300 ease-in-out IDMELHLKH0Z6SKJ4">{{ $aboutCta }}</a>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-4 md:py-10" style="order:{{ $so('process') }}">
    <div class="container mx-auto px-3 sm:px-4">
        <div class="font-primary inline-block bg-bodybg/20 backdrop-blur-[40px] text-bodybg text-[11px] rounded-[6px] pr-4 pl-2 py-1 mb-3 md:mb-5 uppercase tracking-[2px]">
            <p data-raw-content="true"><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="#FFB237" viewBox="0 0 16 16" class="inline-flex"><path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4"></path></svg> {{ $processEyebrow }}</p>
        </div>
        <h2 data-raw-content="true" class="capitalize text-xl sm:text-2xl md:text-3xl lg:text-4xl font-bold text-white font-primary mb-4 md:mb-7">{{ $processHeading }}</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 md:gap-4">
            @foreach($processItems as $item)
            <div class="svc-hover-card relative bg-bodybg/10 border border-white/10 shadow-[inset_0_0_50px_rgba(255,255,255,0.1)] backdrop-blur-[30px] rounded-[6px] p-4 md:p-6">
                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="currentColor" viewBox="0 0 16 16" class="inline-flex plus-icon2"><path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4"></path></svg>
                <div class="text-secondary font-primary text-sm mb-2">{{ $item['n'] ?? '' }}</div>
                <h3 data-raw-content="true" class="font-primary text-lg font-semibold text-bodybg mb-2">{{ $item['title'] ?? '' }}</h3>
                <p data-raw-content="true" class="font-secondary text-sm text-bodybg/70 m-0">{{ $item['text'] ?? '' }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

<section class="py-4 md:py-10 home-video-3-section" style="order:{{ $so('proof') }}">
    <div class="container mx-auto px-3 sm:px-4">
        <div class="w-full md:w-[70%] lg:w-[60%] m-auto text-center mb-3 md:mb-8 flex items-center justify-center flex-col">
            <div class="font-primary inline-block bg-bodybg/20 backdrop-blur-[40px] text-bodybg text-[11px] rounded-[6px] pr-4 pl-2 py-1 mb-2 lg:mb-4 uppercase tracking-[2px]">
                <p data-raw-content="true"><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="#FFB237" viewBox="0 0 16 16" class="inline-flex"><path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4"></path></svg> {{ $proofEyebrow }}</p>
            </div>
            <h2 data-raw-content="true" class="capitalize text-xl sm:text-2xl md:text-3xl lg:text-4xl font-bold text-white font-primary mb-1.5 md:mb-3">{{ $proofHeading }}</h2>
            <p data-raw-content="true" class="font-secondary font-normal text-sm sm:text-base text-bodybg/70 mb-2 md:mb-5">{{ $proofIntro }}</p>
        </div>
        <div class="proof-bento grid grid-cols-1 gap-3 md:gap-6 m-auto">
            <div class="proof-stat-left order-1 justify-between bg-bodybg/10 border border-white/10 shadow-[inset_0_0_50px_rgba(255,255,255,0.1)] backdrop-blur-[30px] rounded-[6px] p-[14px] md:p-[20px] flex flex-col content-baseline relative text-left">
                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="currentColor" viewBox="0 0 16 16" class="inline-flex plus-icon2"><path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4"></path></svg>
                <h2 data-raw-content="true" class="uppercase text-[20px] md:text-[24px] font-semibold text-bodybg mb-1">{{ $proofStatLeftTitle }}</h2>
                <p data-raw-content="true" class="font-secondary font-normal text-sm sm:text-base text-bodybg/70">{{ $proofStatLeftText }}</p>
            </div>
            <div class="proof-img-left order-2 relative w-full h-[240px] sm:h-[288px] overflow-hidden rounded-[6px] bg-[#FFB237]">
                <img src="{{ $proofLeftImg }}" alt="Modern yellow architecture" class="w-full h-full object-cover" style="object-position:center 72%" width="800" height="1200">
            </div>
            <div class="proof-stat-right order-3 justify-between bg-bodybg/10 border border-white/10 shadow-[inset_0_0_50px_rgba(255,255,255,0.1)] backdrop-blur-[30px] rounded-[6px] p-[14px] md:p-[20px] flex flex-col content-baseline relative text-left">
                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="currentColor" viewBox="0 0 16 16" class="inline-flex plus-icon2"><path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4"></path></svg>
                <h2 data-raw-content="true" class="uppercase text-[20px] md:text-[24px] font-semibold text-bodybg mb-1">{{ $proofStatRightTitle }}</h2>
                <p data-raw-content="true" class="font-secondary font-normal text-sm sm:text-base text-bodybg/70">{{ $proofStatRightText }}</p>
            </div>
            <div class="proof-img-right order-4 relative w-full h-[240px] sm:h-[288px] overflow-hidden rounded-[6px]">
                <img src="{{ $proofRightImg }}" alt="Celebrating digital growth results" class="w-full h-full object-cover" style="object-position:center 38%" width="1200" height="1600">
            </div>
            <div class="proof-mid order-5">
                <div class="relative flex flex-col justify-between h-full min-h-[230px] rounded-[6px] p-3 md:p-6 bg-bodybg/10 border border-white/10 shadow-[inset_0_0_50px_rgba(255,255,255,0.1)] backdrop-blur-[30px] transition duration-300">
                    <h3 data-raw-content="true" class="text-lg sm:text-xl md:text-2xl text-white font-semibold">{{ $proofMidTitle }}</h3>
                    <div>
                        <p data-raw-content="true" class="font-secondary font-normal text-sm sm:text-base text-bodybg/70 mb-3">{{ $proofMidText }}</p>
                        <a href="/contact-us" title="Get a Free Strategy Call" class="float-right group bg-bodybg rounded-[6px] w-[40px] h-[40px] flex items-center justify-center hover:w-[70px] focus:w-[70px] transition-all duration-300 ease-in-out">
                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 16 16" fill="currentColor" class="bi bi-arrow-right-short text-[#212529]"><path fill-rule="evenodd" d="M4 8a.5.5 0 0 1 .5-.5h5.793L8.146 5.354a.5.5 0 1 1 .708-.708l3 3a.5.5 0 0 1 0 .708l-3 3a.5.5 0 0 1-.708-.708L10.293 8.5H4.5A.5.5 0 0 1 4 8"></path></svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-4 md:py-10" style="order:{{ $so('industries') }}">
    <div class="container mx-auto px-3 sm:px-4">
        <div class="font-primary inline-block bg-bodybg/20 backdrop-blur-[40px] text-bodybg text-[11px] rounded-[6px] pr-4 pl-2 py-1 mb-3 md:mb-5 uppercase tracking-[2px]">
            <p data-raw-content="true"><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="#FFB237" viewBox="0 0 16 16" class="inline-flex"><path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4"></path></svg> {{ $industriesEyebrow }}</p>
        </div>
        <h2 data-raw-content="true" class="capitalize text-xl sm:text-2xl md:text-3xl lg:text-4xl font-bold text-white font-primary mb-4 md:mb-6">{{ $industriesHeading }}</h2>
        <div class="flex flex-wrap gap-2 md:gap-3">
            @foreach($industries as $label)
            <span class="border border-white/15 bg-bodybg/10 text-bodybg text-sm rounded-[6px] px-4 py-2">{{ is_array($label) ? ($label['label'] ?? '') : $label }}</span>
            @endforeach
        </div>
    </div>
</section>

<section class="py-4 md:py-10" style="order:{{ $so('visibility') }}">
    <div class="container mx-auto px-3 sm:px-4">
        <div class="relative flex flex-col md:flex-row items-stretch justify-between gap-4 md:gap-8 rounded-[6px] p-3 md:p-6 bg-bodybg/10 border border-white/10 shadow-[inset_0_0_50px_rgba(255,255,255,0.1)] backdrop-blur-[30px]">
            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="currentColor" viewBox="0 0 16 16" class="inline-flex plus-icon2"><path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4"></path></svg>
            <div class="w-full md:w-5/12 order-2 md:order-1">
                <figure class="overflow-hidden rounded-[6px] h-full min-h-[280px] md:min-h-[360px]">
                    <img src="/images/3 Ways Forgetful People Have An Advantage Over_.jpeg" alt="{{ $visibilityHeading }}" class="w-full h-full object-cover object-center">
                </figure>
            </div>
            <div class="w-full md:w-7/12 order-1 md:order-2 flex flex-col justify-center">
                <div class="font-primary inline-block bg-bodybg/20 text-bodybg text-[11px] rounded-[6px] pr-4 pl-2 py-1 mb-4 uppercase tracking-[2px]">
                    <p data-raw-content="true"><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="#FFB237" viewBox="0 0 16 16" class="inline-flex"><path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4"></path></svg> {{ $visibilityEyebrow }}</p>
                </div>
                <h2 data-raw-content="true" class="leading-none capitalize text-2xl md:text-3xl lg:text-4xl font-bold text-bodybg font-primary mb-3 md:mb-5">{{ $visibilityHeading }}</h2>
                <ul class="font-secondary text-sm md:text-base text-bodybg/70 space-y-2 mb-5 list-disc pl-5">
                    @foreach($visibilityList as $item)
                    <li>{{ is_array($item) ? ($item['label'] ?? '') : $item }}</li>
                    @endforeach
                </ul>
                <a href="{{ ltrim($visibilityCtaLink, '/') }}" title="{{ $visibilityCtaText }}" class="red-arrow-btn group bg-bodybg text-primary rounded-[6px] h-[40px] w-max px-4 flex items-center justify-center transition-all duration-300">{{ $visibilityCtaText }}</a>
            </div>
        </div>
    </div>
</section>

<section class="py-4 md:py-10" style="order:{{ $so('horizon') }}" id="next-horizon-preview">
    <div class="container mx-auto px-3 sm:px-4">
        <div class="relative flex flex-col justify-between h-full overflow-hidden rounded-[6px] px-3 md:px-6 pt-3 md:pt-6 bg-bodybg/5 border border-white/10 shadow-[inset_0_0_50px_rgba(255,255,255,0.06)] backdrop-blur-[20px]">
            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="currentColor" viewBox="0 0 16 16" class="inline-flex plus-icon2"><path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4"></path></svg>
            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="currentColor" viewBox="0 0 16 16" class="inline-flex plus-icon3"><path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4"></path></svg>
            <div class="flex flex-col md:flex-row items-start md:items-center justify-center gap-3 md:gap-4">
                <div class="w-full md:w-4/12 relative z-10 text-left">
                    <div class="inline-block w-full">
                        <div class="font-primary inline-block bg-bodybg/15 backdrop-blur-[40px] text-bodybg text-[11px] rounded-[6px] pr-4 pl-2 py-1 mb-3 md:mb-7 tracking-[2px]">
                            <p data-raw-content="true"><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="#FFB237" viewBox="0 0 16 16" class="inline-flex"><path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4"></path></svg> The Next Horizon</p>
                        </div>
                        <h2 data-raw-content="true" class="leading-none capitalize text-2xl md:text-3xl lg:text-4xl xl:text-5xl font-bold text-bodybg font-primary mb-3 sm:mb-5 md:mb-7 flex">Nothing Stays the Same</h2>
                        <p data-raw-content="true" class="font-secondary font-normal text-sm sm:text-base md:text-xl text-bodybg/70 mb-3 sm:mb-5 md:mb-7">Markets shift. Search changes. Customers expect more. AI, automation, and smarter local marketing are not optional anymore — they are how Austin businesses stay visible and keep growing.</p>
                        <a href="/contact-us" title="Get Started" class="group bg-bodybg rounded-[6px] w-[40px] h-[40px] flex items-center justify-center hover:w-[70px] focus:w-[70px] transition-all duration-300 ease-in-out">
                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 16 16" fill="currentColor" class="bi bi-arrow-right-short text-[#212529]"><path fill-rule="evenodd" d="M4 8a.5.5 0 0 1 .5-.5h5.793L8.146 5.354a.5.5 0 1 1 .708-.708l3 3a.5.5 0 0 1 0 .708l-3 3a.5.5 0 0 1-.708-.708L10.293 8.5H4.5A.5.5 0 0 1 4 8"></path></svg>
                        </a>
                    </div>
                </div>
                <div class="w-full md:w-8/12 relative">
                    <figure class="float-right relative overflow-hidden" style="-webkit-mask-image:linear-gradient(90deg,transparent 0%,#000 14%,#000 100%),linear-gradient(180deg,#000 62%,transparent 100%);mask-image:linear-gradient(90deg,transparent 0%,#000 14%,#000 100%),linear-gradient(180deg,#000 62%,transparent 100%);-webkit-mask-composite:source-in;mask-composite:intersect;">
                        <img id="horizon-preview-img" width="864" height="1152" src="/images/horizon-vr-closeup.jpg?v=6" alt="Nothing Stays the Same" class="w-full h-full sm:h-[400px] md:h-[550px] xl:h-[700px] 2xl:h-[830px] object-cover object-top" style="object-position:58% 14%; transform:scale(1.18); transform-origin:55% 20%; filter:brightness(1.12) contrast(1.06) saturate(1.08);">
                        <div class="pointer-events-none absolute inset-0" style="background:linear-gradient(90deg,#080501 0%,rgba(8,5,1,0.35) 10%,rgba(8,5,1,0.08) 28%,transparent 42%),linear-gradient(180deg,transparent 58%,rgba(8,5,1,0.45) 84%,#080501 100%);"></div>
                    </figure>
                </div>
            </div>
        </div>
    </div>
</section>

@php
    $clientLogos = \Illuminate\Support\Facades\Schema::hasTable('client_logos')
        ? \Illuminate\Support\Facades\DB::table('client_logos')->orderBy('sequence', 'ASC')->get()
        : collect();
    $homeReviews = \Illuminate\Support\Facades\Schema::hasTable('testimonials')
        ? \App\Models\ClientReviews::where('status', 1)->get()
        : collect();
    if ($homeReviews->isEmpty()) {
        $homeReviews = collect([
            (object) ['rating' => 5, 'author_name' => 'Jason Rice', 'author_description' => 'Local Guide', 'review_content' => 'Great experience with Dott Scale! Professional team and excellent service. Highly recommended!', 'user_image' => '/images/client-img01.webp'],
            (object) ['rating' => 5, 'author_name' => 'Akhunzada', 'author_description' => 'Owner, V-Fix Phone Repair', 'review_content' => 'Our Berkeley phone repair shop needed a site that makes screen and battery repairs easy to find. DottScale built a clean, mobile-first website that turns searchers into calls and walk-ins.', 'user_image' => '/images/client-img01.webp'],
            (object) ['rating' => 5, 'author_name' => 'Owen Richards', 'author_description' => 'Owner, Tywi Valley Paving', 'review_content' => 'As a family-run paving company in Swansea, we needed a website that shows finished driveways and makes free quotes simple. DottScale delivered exactly that — clear services, trust signals, and leads.', 'user_image' => '/images/client-img01.webp'],
            (object) ['rating' => 5, 'author_name' => 'Marcus Hale', 'author_description' => 'Owner, Affordable Towing', 'review_content' => 'When people need a tow in Sacramento, they search fast on their phone. DottScale gave us a site built for that moment — clear coverage, strong CTAs, and a professional look that matches the work we do.', 'user_image' => '/images/client-img01.webp'],
            (object) ['rating' => 5, 'author_name' => 'Daniel Ortiz', 'author_description' => 'Owner, Top Star Air Pros', 'review_content' => 'Our air duct and HVAC site finally explains every service the way Houston homeowners search. Calls are clearer, the pages look trustworthy, and the team kept everything practical.', 'user_image' => '/images/client-img01.webp'],
            (object) ['rating' => 5, 'author_name' => 'Elena Brooks', 'author_description' => 'Owner, Moda Kitchen and Bath', 'review_content' => 'We wanted a website that feels as refined as our kitchen and bath work. DottScale nailed the design, layout, and lead flow.', 'user_image' => '/images/client-img01.webp'],
            (object) ['rating' => 5, 'author_name' => 'Ryan Cole', 'author_description' => 'Owner, BoxStar Movers', 'review_content' => 'Moving companies live and die by phone calls. DottScale built a fast site with clear services and booking paths — it helps us convert search traffic into booked moves.', 'user_image' => '/images/client-img01.webp'],
        ]);
    }
@endphp
<section class="pt-4 pb-4 md:pt-10 md:pb-8 main-portfolio-div-homepage" style="order:99">
    <div class="container mx-auto px-3 sm:px-4">
        <div class="mb-3 sm:mb-5 lg:mb-8 text-left">
            <div class="font-primary inline-block bg-bodybg/20 backdrop-blur-[40px] text-bodybg text-[11px] rounded-[6px] pr-4 pl-2 py-1 mb-2 lg:mb-4 uppercase tracking-[2px]">
                <p data-raw-content="true"><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="#FFB237" viewBox="0 0 16 16" class="inline-flex"><path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4"></path></svg> Latest</p>
            </div>
            <h2 data-raw-content="true" class="leading-none capitalize text-xl sm:text-2xl md:text-3xl lg:text-4xl font-bold text-bodybg font-primary mb-2">Our Latest Project</h2>
            <p data-raw-content="true" class="font-secondary font-normal text-sm sm:text-base text-bodybg/70 max-w-3xl">Recent builds across local services, SaaS, and growth websites — designed for performance, clarity, and conversion.</p>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3 md:gap-6 items-stretch list-portfolio-append-div-homepage">
            <p data-raw-content="true" class="text-white/50">Loading projects…</p>
        </div>
        <div class="mt-5 md:mt-8">
            <a href="/our-work" title="View all projects" class="red-arrow-btn group bg-bodybg text-primary rounded-[6px] h-[40px] px-6 inline-flex items-center justify-center hover:px-8 focus:px-8 transition-all duration-300 ease-in-out">View All Projects</a>
        </div>
    </div>
</section>

<section class="pt-4 pb-0 md:pt-10 md:pb-0 IDMFDSYSGNP32GC1 all-client-logos-main" style="order:100">
    <div class="container mx-auto px-3 sm:px-4">
        <div class="flex items-center justify-center text-center w-full md:w-[70%] xl:w-[50%] m-auto mb-3 md:mb-5">
            <div>
                <div class="font-primary inline-block bg-bodybg/20 backdrop-blur-[40px] text-bodybg text-[11px] rounded-[6px] pr-4 pl-2 py-1 mb-2 lg:mb-4 uppercase tracking-[2px]">
                    <p data-raw-content="true"><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="#FFB237" viewBox="0 0 16 16" class="inline-flex"><path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4"></path></svg> Clients</p>
                </div>
                <h2 data-raw-content="true" class="leading-none capitalize text-xl sm:text-2xl md:text-3xl lg:text-4xl font-bold text-bodybg font-primary mb-2">Our Trusted Clients</h2>
                <p data-raw-content="true" class="font-secondary font-normal text-sm sm:text-base text-bodybg/70">We are proud to have collaborated with industry leaders and innovative startups worldwide.</p>
            </div>
        </div>
        @if($clientLogos->count())
        <div class="grid place-content-center pb-4 md:pb-8 client-logos-marquee">
            <div class="overflow-hidden relative [mask-image:linear-gradient(to_right,hsl(0_0%_0%/0),hsl(0_0%_0%/1)_10%,hsl(0_0%_0%/1)_90%,hsl(0_0%_0%/0))]">
                <div class="flex w-max marquee__ctn">
                    <div class="flex items-center marquee__track all-client-logos">
                        @foreach($clientLogos as $logo)
                        <div class="flex items-center justify-center flex-shrink-0 w-[100px] sm:w-[140px] md:w-[160px] px-2 sm:px-3 me-2 sm:me-6">
                            <img src="/storage/{{ $logo->logo }}" alt="{{ $logo->alt_text ?? $logo->name }}" class="client-logo-img max-h-[36px] sm:max-h-[52px] md:max-h-[60px] max-w-[92px] sm:max-w-full w-auto h-auto object-contain opacity-90">
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
        @endif
    </div>
</section>

<section class="pt-4 pb-4 md:py-10 mainReviewsClient IDMETKFAGPVDDW31" style="order:102">
    <div class="container mx-auto px-3 sm:px-4">
        <div class="mb-3 sm:mb-5 lg:mb-8 text-left">
            <div class="font-primary inline-block bg-bodybg/20 backdrop-blur-[40px] text-bodybg text-[11px] rounded-[6px] pr-4 pl-2 py-1 mb-2 lg:mb-4 uppercase tracking-[2px]">
                <p data-raw-content="true"><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="#FFB237" viewBox="0 0 16 16" class="inline-flex"><path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4"></path></svg> Client Reviews</p>
            </div>
            <h2 data-raw-content="true" class="uppercase text-xl sm:text-2xl md:text-3xl lg:text-4xl font-bold text-bodybg font-primary">What they think</h2>
            <p data-raw-content="true" class="font-secondary font-normal text-sm sm:text-base text-bodybg/70">From startups to local brands, we’ve delivered impactful solutions. Explore what clients say about working with us.</p>
        </div>
        <div class="hasClientReviews all-reviews-section-list">
            @if($homeReviews->count())
            <div class="swiper reviewSwiper">
                <div class="swiper-wrapper client-reviews">
                    @foreach($homeReviews as $review)
                    <div class="swiper-slide">
                        <div class="linear-gradient relative r-b-card flex flex-col justify-between min-h-[220px] sm:min-h-[350px] md:min-h-[470px] rounded-[6px] p-3 md:p-4 bg-bodybg backdrop-blur-[40px] transition duration-300">
                            <svg xmlns="http://www.w3.org/2000/svg" class="inline-flex plus-icon1" width="22" height="22" fill="#000000" viewBox="0 0 16 16"><path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4"></path></svg>
                            <svg xmlns="http://www.w3.org/2000/svg" class="inline-flex plus-icon4" width="22" height="22" fill="#000000" viewBox="0 0 16 16"><path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4"></path></svg>
                            <div class="flex items-center justify-between">
                                <div class="mb-3">
                                    <p class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-bold text-primary font-primary flex items-end">{{ (int) $review->rating }}<span class="text-xl"> /5</span></p>
                                    <div class="flex mt-1 sm:mt-3 gap-1 text-lg">
                                        @for($s = 0; $s < (int) $review->rating; $s++)
                                        <div>
                                            <svg class="w-4 h-auto" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 22.311 20.917"><path fill="#212529" d="M5.036,21.337A.74.74,0,0,1,4,20.512l1.157-6.6L.241,9.236A.776.776,0,0,1,.635,7.912l6.83-.971L10.511.907a.716.716,0,0,1,1.293,0l3.045,6.034,6.83.971a.775.775,0,0,1,.393,1.325l-4.911,4.68 1.157 6.6a.74.74,0,0,1-1.04.825l-6.123-3.146-6.12,3.146Z"></path></svg>
                                        </div>
                                        @endfor
                                    </div>
                                </div>
                                <div>
                                    <figure class="relative">
                                        <img src="{{ $review->user_image ?: '/images/client-img01.webp' }}" onerror="this.onerror=null;this.src='/images/client-img01.webp';" width="100" height="100" alt="{{ $review->author_name }} Image" class="w-[90px] md:w-[110px] h-[90px] md:h-[110px] rounded-[6px] object-cover">
                                    </figure>
                                </div>
                            </div>
                            <div class="my-3">
                                <h3 class="text-base sm:text-xl font-bold text-primary font-primary flex items-end">❝ {{ $review->review_content }} ❞</h3>
                            </div>
                            <div>
                                <h3 class="font-primary text-primary text-base sm:text-xl">
                                    {{ $review->author_name }}
                                    <span class="font-secondary font-normal text-sm sm:text-base text-primary/70 block">{{ $review->author_description }}</span>
                                </h3>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </div>
</section>

<section class="pt-4 pb-4 md:py-10" style="order:103">
        <div class="container mx-auto px-3 sm:px-4">
        <div class="font-primary inline-block bg-bodybg/20 backdrop-blur-[40px] text-bodybg text-[11px] rounded-[6px] pr-4 pl-2 py-1 mb-2 md:mb-5 uppercase tracking-[2px]">
            <p data-raw-content="true"><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="#FFB237" viewBox="0 0 16 16" class="inline-flex"><path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4"></path></svg> FAQ</p>
        </div>
        <h2 data-raw-content="true" class="capitalize text-xl sm:text-2xl md:text-3xl lg:text-4xl font-bold text-white font-primary mb-3 md:mb-6">Common questions</h2>
        <div class="faq space-y-2">
            <div class="faq-item active bg-bodybg/10 border border-white/10 rounded-[6px] px-4">
                <button type="button" class="faq-question w-full flex justify-between items-center py-4 text-left font-primary text-bodybg text-base md:text-lg">What does a digital marketing agency in Austin do?<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 16 16"><path fill-rule="evenodd" d="M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708"/></svg></button>
                <div class="faq-content"><p class="font-secondary text-sm text-bodybg/70 pb-4">We handle the channels that bring a business new customers — SEO, paid advertising, your website, social media, your Google Business Profile, and your online reputation — so leads come in consistently.</p></div>
            </div>
            <div class="faq-item bg-bodybg/10 border border-white/10 rounded-[6px] px-4">
                <button type="button" class="faq-question w-full flex justify-between items-center py-4 text-left font-primary text-bodybg text-base md:text-lg">How much does digital marketing cost in Austin?<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 16 16"><path fill-rule="evenodd" d="M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708"/></svg></button>
                <div class="faq-content"><p class="font-secondary text-sm text-bodybg/70 pb-4">It depends on your goals and channels. We'll build a plan and quote after understanding your business on a free strategy call.</p></div>
            </div>
            <div class="faq-item bg-bodybg/10 border border-white/10 rounded-[6px] px-4">
                <button type="button" class="faq-question w-full flex justify-between items-center py-4 text-left font-primary text-bodybg text-base md:text-lg">What services does Dott Scale offer?<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 16 16"><path fill-rule="evenodd" d="M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708"/></svg></button>
                <div class="faq-content"><p class="font-secondary text-sm text-bodybg/70 pb-4">Website design, local SEO, PPC advertising, social media marketing, branding, Google Business Profile management, reputation management, and AI automation.</p></div>
            </div>
            <div class="faq-item bg-bodybg/10 border border-white/10 rounded-[6px] px-4">
                <button type="button" class="faq-question w-full flex justify-between items-center py-4 text-left font-primary text-bodybg text-base md:text-lg">Do you work with businesses outside Austin?<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 16 16"><path fill-rule="evenodd" d="M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708"/></svg></button>
                <div class="faq-content"><p class="font-secondary text-sm text-bodybg/70 pb-4">Yes — while Austin is our home market, we also work with clients remotely across the country.</p></div>
            </div>
            <div class="faq-item bg-bodybg/10 border border-white/10 rounded-[6px] px-4">
                <button type="button" class="faq-question w-full flex justify-between items-center py-4 text-left font-primary text-bodybg text-base md:text-lg">How long does SEO take?<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 16 16"><path fill-rule="evenodd" d="M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708"/></svg></button>
                <div class="faq-content"><p class="font-secondary text-sm text-bodybg/70 pb-4">Most businesses see meaningful movement within 90 days, with stronger compounding results by month six.</p></div>
            </div>
            <div class="faq-item bg-bodybg/10 border border-white/10 rounded-[6px] px-4">
                <button type="button" class="faq-question w-full flex justify-between items-center py-4 text-left font-primary text-bodybg text-base md:text-lg">Do you offer ongoing SEO?<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 16 16"><path fill-rule="evenodd" d="M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708"/></svg></button>
                <div class="faq-content"><p class="font-secondary text-sm text-bodybg/70 pb-4">Yes — SEO is a monthly engagement, since rankings and visibility need to be maintained and built on over time.</p></div>
            </div>
            <div class="faq-item bg-bodybg/10 border border-white/10 rounded-[6px] px-4">
                <button type="button" class="faq-question w-full flex justify-between items-center py-4 text-left font-primary text-bodybg text-base md:text-lg">Can you manage Google Ads and SEO together?<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 16 16"><path fill-rule="evenodd" d="M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708"/></svg></button>
                <div class="faq-content"><p class="font-secondary text-sm text-bodybg/70 pb-4">Yes, and we usually recommend it — paid and organic working together shortens the time to your first leads.</p></div>
            </div>
        </div>
    </div>
</section>

<section id="contact" class="py-4 md:py-10" style="order:{{ $so('cta') }}">
    <div class="container mx-auto px-3 sm:px-4">
        <div class="relative rounded-[6px] p-5 md:p-10 bg-bodybg/10 border border-white/10 shadow-[inset_0_0_50px_rgba(255,255,255,0.1)] backdrop-blur-[30px]">
            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="currentColor" viewBox="0 0 16 16" class="inline-flex plus-icon2"><path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4"></path></svg>
            <h2 data-raw-content="true" class="capitalize text-2xl md:text-3xl lg:text-4xl font-bold text-bodybg font-primary mb-3">{{ $ctaHeading }}</h2>
            <p data-raw-content="true" class="font-secondary text-sm md:text-base text-bodybg/70 mb-5 max-w-2xl">{{ $ctaParagraph }}</p>
            <div class="flex flex-wrap gap-3">
                <a href="/contact-us" title="{{ $ctaPrimary }}" class="red-arrow-btn group bg-bodybg text-primary rounded-[6px] h-[40px] w-max px-4 flex items-center justify-center transition-all duration-300">{{ $ctaPrimary }}</a>
                <a href="#services" title="{{ $ctaSecondary }}" class="group border border-white/20 text-bodybg rounded-[6px] h-[40px] w-max px-4 flex items-center justify-center hover:bg-bodybg/10 transition-all duration-300">{{ $ctaSecondary }}</a>
            </div>
        </div>
    </div>
</section>

<section class="pt-4 pb-2 md:pt-10 md:pb-4 IDMEQRUU5ALEO671" style="order:104">
    <div class="container mx-auto px-3 sm:px-4">
        <div class="font-primary inline-block bg-bodybg/20 backdrop-blur-[40px] text-bodybg text-[11px] rounded-[6px] pr-4 pl-2 py-1 mb-2 lg:mb-4 uppercase tracking-[2px]">
            <p data-raw-content="true"><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="#FFB237" viewBox="0 0 16 16" class="inline-flex"><path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4"></path></svg> Blogs</p>
        </div>
        <h2 data-raw-content="true" class="leading-none capitalize text-xl sm:text-2xl md:text-3xl lg:text-4xl font-bold text-bodybg font-primary">Our Blogs</h2>
        <p data-raw-content="true" class="font-secondary font-normal text-sm sm:text-base text-bodybg/70">From startups to local brands, we’ve delivered impactful solutions. Explore some of our latest insights.</p>
    </div>
</section>
<section class="pt-2 pb-4 md:py-10 has-latest-blogs-main IDMEQRTEKNJ4WTN4" style="order:105">
    <div class="container mx-auto px-3 sm:px-4 has-latest-blogs">
        <div class="grid grid-cols-12 gap-3 sm:gap-4 latest-blogs-list">
            <p data-raw-content="true" class="text-white">Latest Blogs here...</p>
        </div>
    </div>
</section>
</div>
@endsection
