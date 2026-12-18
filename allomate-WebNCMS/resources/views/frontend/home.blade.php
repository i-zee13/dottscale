@extends('layouts.Frontend.app')

@section('title')
Digital Marketing Agency Austin, TX | Dott Scale
@endsection

@section('meta_description')
Looking for a digital marketing agency in Austin, TX? Dott Scale helps local service businesses attract customers through SEO, Google Ads and conversion-focused websites.
@endsection

@section('meta_keywords')
Digital Marketing Agency Austin, Austin Digital Marketing Agency, Digital Marketing Company Austin, Marketing Agency Austin, Digital Marketing Services Austin, Digital Marketing Agency for Small Businesses Austin
@endsection

@section('og_description')
Looking for a digital marketing agency in Austin, TX? Dott Scale helps local service businesses attract customers through SEO, Google Ads and conversion-focused websites.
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
    $heroHeading = 'Ads and Websites That Turn Clicks Into Clients.';
    $heroParagraph = 'Your next customer is already searching. Make sure they find your business, trust what they see, and know exactly how to get in touch.';
    $heroCtaPrimary = 'Book a Growth Call';
    $heroCtaSecondary = 'Explore Our Services';
    $heroMicrocopy = 'More visibility. Better enquiries. A stronger online presence.';
    $aboutHeading = 'Digital Marketing for Businesses Ready to Grow.';
    $aboutParagraphs = [
        'Growing a local business online takes more than having a website or running a few ads. It takes a connected approach to getting found, earning trust, and turning interest into action.',
        'Dott Scale helps businesses strengthen their digital presence through practical marketing strategies and execution across search, advertising, and website experiences.',
        'We believe good marketing should make it easier for the right customers to discover your business—and easier for them to choose you.',
        "Whether you're improving your local search presence, launching paid campaigns, or building a website that better represents your services, our focus stays on helping your business move forward.",
    ];
    $aboutCta = 'More About Dott Scale';
    $aboutEyebrow = 'Get to Know Dott Scale';
    $desktopImg = $homeImg($home?->desktop_img, '/images/hero-orange-source.jpg') . '?v=16';
    $mobileImg = $homeImg($home?->mobile_img, '/images/hero-orange-source.jpg') . '?v=16';
    $aboutImg = '/images/about-local-austin.jpg?v=2';
    $statsEyebrow = 'Built Around Business Growth';
    $stats = [
        ['value' => 'Strategy First', 'label' => 'Understand the business before recommending where to invest.'],
        ['value' => 'Local Market Focus', 'label' => 'Built for businesses that serve customers nearby.'],
        ['value' => 'Conversion-Focused Execution', 'label' => 'Visibility that leads to enquiries, not just traffic.'],
        ['value' => 'Transparent Reporting', 'label' => 'Clear progress on the outcomes that matter.'],
    ];
    $servicesEyebrow = 'What We Do';
    $servicesHeading = 'Digital Marketing Services for Austin Businesses';
    $servicesIntro = 'Getting noticed online is only the first step. Your marketing needs to bring the right people to your business and make it easy for them to take action.';
    $servicesIntro2 = 'We bring together the key digital channels your business needs to improve visibility, attract potential customers, and generate more opportunities.';
    $whyEyebrow = 'A Different Kind of Growth Partner';
    $whyHeading = 'A Growth Partner, Not Just Another Marketing Agency.';
    $whyIntro = "Your business doesn't need disconnected marketing activities. It needs a clear strategy that connects visibility, advertising, your website, and the customer journey.";
    $whyIntro2 = 'At Dott Scale, we look at how people discover your business, what they see when they find you, and what encourages them to get in touch.';
    $whyItems = [
        ['title' => 'Strategy Before Activity', 'text' => 'We start by understanding your business, services, audience, and goals before recommending where to invest your marketing effort.'],
        ['title' => 'Marketing With a Purpose', 'text' => 'Every campaign, page, and marketing activity should have a clear role in helping your business attract and convert potential customers.'],
        ['title' => 'Connected Digital Channels', 'text' => 'Your website, search presence, paid campaigns, and brand experience should work together—not compete for attention.'],
        ['title' => 'Focus on Meaningful Progress', 'text' => 'We look beyond surface-level activity and focus on the outcomes that matter to your business: visibility, relevant traffic, enquiries, and opportunities.'],
    ];
    $processEyebrow = 'Our Approach';
    $processHeading = 'A Clearer Process. A Smarter Way to Grow.';
    $processItems = [
        ['n' => '01', 'title' => 'Discover', 'text' => 'We learn about your business, services, target customers, market, and current digital presence.'],
        ['n' => '02', 'title' => 'Strategize', 'text' => 'We identify opportunities and build a focused plan around your goals, audience, and available marketing channels.'],
        ['n' => '03', 'title' => 'Execute', 'text' => 'We put the strategy into action through the relevant combination of SEO, paid advertising, website improvements, and digital marketing.'],
        ['n' => '04', 'title' => 'Improve', 'text' => 'We review performance, identify what can be improved, and refine the approach as your business and market evolve.'],
    ];
    $proofEyebrow = 'Built Around Real Business Needs';
    $proofHeading = 'Proven Work. Practical Digital Strategies.';
    $proofIntro = "Every business has a different market, audience, and growth challenge. That's why we focus on understanding the problem before choosing the solution.";
    $proofIntro2 = 'Explore how our work brings together digital strategy, creative execution, and customer-focused experiences.';
    $proofStatLeftTitle = 'The Challenge';
    $proofStatLeftText = 'Every engagement starts with the real business problem — market, audience, and growth pressure.';
    $proofMidTitle = 'Our Approach';
    $proofMidText = 'We connect digital strategy, creative execution, and customer-focused experiences around that challenge.';
    $proofStatRightTitle = 'The Outcome';
    $proofStatRightText = 'Verified results where available — or a clear deliverable that moves the business forward.';
    $proofLeftImg = '/images/proof-left.jpg?v=3';
    $proofRightImg = '/images/proof-celebration.jpg?v=2';
    $proofItems = [];
    $industriesEyebrow = 'Who We Work With';
    $industriesHeading = 'Digital Growth for Businesses That Serve Local Customers.';
    $industriesIntro = 'Different industries have different customers, buying decisions, and search behaviours. Your marketing should reflect the way people actually look for and choose services in your market.';
    $industriesIntro2 = 'We work with local service businesses that want to improve their online visibility and generate more opportunities.';
    $industries = [
        ['title' => 'Home Services', 'text' => 'Help local homeowners find and contact service providers when they need professional help.'],
        ['title' => 'Contractors & Construction', 'text' => 'Build a stronger online presence for businesses competing for local projects and service enquiries.'],
        ['title' => 'Roofing & Exterior Services', 'text' => 'Improve visibility when property owners search for roofing, repairs, and exterior solutions.'],
        ['title' => 'Plumbing & HVAC', 'text' => 'Reach customers looking for dependable plumbing, heating, and cooling services.'],
        ['title' => 'Electrical Services', 'text' => 'Make it easier for local customers to discover your electrical services and request assistance.'],
        ['title' => 'Other Local Service Businesses', 'text' => 'Develop a digital marketing strategy around your services, market, and growth goals.'],
    ];
    $visibilityEyebrow = 'Be Visible When It Matters';
    $visibilityHeading = 'Get Found Where Austin Customers Are Searching.';
    $visibilityLead = "When people need a local service, they often begin with a Google search. If your business isn't visible for the services and locations you serve, potential customers may find another provider instead.";
    $visibilityListIntro = 'Your local search presence should help customers understand:';
    $visibilityList = [
        'What services your business offers.',
        'Which areas you serve.',
        'Why your business is relevant to their search.',
        'How they can contact you or request a quote.',
    ];
    $visibilityClose = 'We help strengthen the foundations of your local visibility through relevant SEO, Google Business Profile optimization, and a website that clearly communicates your services.';
    $visibilitySupport = 'Make it easier for the right customers to find your business.';
    $visibilityCtaText = 'Improve Your Local Visibility';
    $visibilityCtaLink = 'local-seo-austin';
    $visibilityCardTitle = 'Dott Scale';
    $visibilityCardSubtitle = 'Austin, Texas';
    $visibilityCardRating = 'Serving Austin, TX and the surrounding market';
    $ctaHeading = 'Ready to Turn More Searches Into Business Opportunities?';
    $ctaParagraph = "Your next stage of growth starts with understanding what's working, what's missing, and where the best opportunities are. Let's talk about your business and build a digital marketing approach around your goals.";
    $ctaPrimary = 'Book a Strategy Call';
    $ctaSecondary = 'Contact Our Team';
    $ctaMicrocopy = "Tell us about your business. We'll discuss your goals and the opportunities worth exploring.";
    $horizonEyebrow = 'Our Thinking';
    $horizonHeading = "Your Business Doesn't Need More Noise. It Needs the Right Direction.";
    $horizonText = 'Digital marketing changes. Customer expectations change. Your business needs a strategy that can adapt without losing sight of what matters.';
    $horizonText2 = 'We focus on building a strong connection between how customers find you, what they experience, and how they become enquiries.';
    $horizonItems = [
        ['title' => 'Built Around Your Business', 'text' => 'Your goals, services, and market shape the strategy—not a one-size-fits-all package.'],
        ['title' => 'Focused on the Customer Journey', 'text' => 'We consider what happens before and after someone visits your website or sees your campaign.'],
        ['title' => 'Connected Marketing Execution', 'text' => 'We bring the relevant digital channels together so your online presence works as a more cohesive system.'],
        ['title' => 'Continuous Improvement', 'text' => 'We use performance insights to identify opportunities and make better-informed decisions over time.'],
    ];
    $horizonCta = 'Build a Smarter Growth Strategy';
    $footerCtaHeading = "Let's Build What's Next for Your Business.";
    $footerCtaText = 'A stronger online presence starts with a clear plan. Tell us where your business is today and where you want to go.';
    $footerCtaButton = 'Get in Touch';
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
            'eyebrow' => 'Digital Growth for Local Businesses',
            'heading' => 'Ads and Websites That Turn Clicks Into Clients.',
            'text' => 'Your next customer is already searching. Make sure they find your business, trust what they see, and know exactly how to get in touch.',
            'text2' => 'Dott Scale helps Austin service businesses grow through strategic digital marketing, search visibility, paid advertising, and websites built to turn visitors into enquiries.',
            'microcopy' => 'More visibility. Better enquiries. A stronger online presence.',
            'cta1' => 'Book a Growth Call',
            'cta1_href' => '/contact-us',
            'cta2' => 'Explore Our Services',
            'cta2_href' => '#services',
        ],
        [
            'img_lg' => '/images/hero-slide-2-lg.jpg?v=1',
            'img_md' => '/images/hero-slide-2-md.jpg?v=1',
            'img_sm' => '/images/hero-slide-2-sm.jpg?v=1',
            'eyebrow' => 'Be Visible When It Matters',
            'heading' => 'Get Found Where Austin Customers Are Searching.',
            'text' => "When people need a local service, they often begin with a Google search. If your business isn't visible, potential customers may find another provider instead.",
            'text2' => 'We strengthen local visibility through SEO, Google Business Profile optimization, and websites that clearly communicate your services.',
            'microcopy' => 'Make it easier for the right customers to find your business.',
            'cta1' => 'Improve Your Local Visibility',
            'cta1_href' => '/local-seo-austin',
            'cta2' => 'Explore Our Services',
            'cta2_href' => '#services',
        ],
        [
            'img_lg' => '/images/hero-slide-3-lg.jpg?v=1',
            'img_md' => '/images/hero-slide-3-md.jpg?v=1',
            'img_sm' => '/images/hero-slide-3-sm.jpg?v=1',
            'eyebrow' => 'A Different Kind of Growth Partner',
            'heading' => 'A Growth Partner, Not Just Another Marketing Agency.',
            'text' => "Your business doesn't need disconnected marketing activities. It needs a clear strategy that connects visibility, advertising, your website, and the customer journey.",
            'text2' => 'At Dott Scale, we look at how people discover your business, what they see when they find you, and what encourages them to get in touch.',
            'microcopy' => 'Strategy first. Connected channels. Meaningful progress.',
            'cta1' => "Let's Talk About Your Growth",
            'cta1_href' => '/contact-us',
            'cta2' => 'More About Dott Scale',
            'cta2_href' => '/about-us',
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
                        <p id="heroBodyText" class="hero-text font-secondary font-normal text-sm sm:text-base text-bodybg mb-2 md:mb-3 opacity-70">{{ $heroSlides[0]['text'] }}</p>
                        <p id="heroBodyText2" class="hero-text font-secondary font-normal text-sm sm:text-base text-bodybg mb-2 md:mb-4 opacity-70">{{ $heroSlides[0]['text2'] }}</p>
                        <div class="hero-ctas flex flex-wrap gap-3">
                            <a id="heroCta1" href="{{ $heroSlides[0]['cta1_href'] }}" title="{{ $heroSlides[0]['cta1'] }}" class="red-arrow-btn group bg-bodybg text-primary rounded-[6px] h-[40px] w-max px-4 flex items-center justify-center transition-all duration-300 ease-in-out">{{ $heroSlides[0]['cta1'] }}</a>
                            <a id="heroCta2" href="{{ $heroSlides[0]['cta2_href'] }}" title="{{ $heroSlides[0]['cta2'] }}" class="group border border-white/20 text-bodybg rounded-[6px] h-[40px] w-max px-4 flex items-center justify-center hover:bg-bodybg/10 transition-all duration-300 ease-in-out">{{ $heroSlides[0]['cta2'] }}</a>
                        </div>
                        <p id="heroMicrocopyText" class="font-secondary text-xs sm:text-sm text-bodybg/60 mt-3 md:mt-4">{{ $heroSlides[0]['microcopy'] }}</p>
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
    var body2 = document.getElementById('heroBodyText2');
    var micro = document.getElementById('heroMicrocopyText');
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
        if (body2) body2.textContent = s.text2 || '';
        if (micro) micro.textContent = s.microcopy || '';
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
        <div class="font-primary inline-block bg-bodybg/20 backdrop-blur-[40px] text-bodybg text-[11px] rounded-[6px] pr-4 pl-2 py-1 mb-3 md:mb-5 uppercase tracking-[2px]">
            <p data-raw-content="true"><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="#FFB237" viewBox="0 0 16 16" class="inline-flex"><path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4"></path></svg> {{ $statsEyebrow }}</p>
        </div>
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 md:gap-4">
            @foreach($stats as $stat)
            <div class="bg-bodybg/10 border border-white/10 shadow-[inset_0_0_50px_rgba(255,255,255,0.1)] backdrop-blur-[30px] rounded-[6px] p-4 md:p-6 text-center">
                <div class="font-primary text-base sm:text-lg md:text-xl font-bold text-secondary mb-1">{{ $stat['value'] ?? '' }}</div>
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
        <h2 data-raw-content="true" class="capitalize text-xl sm:text-2xl md:text-3xl lg:text-4xl font-bold text-white font-primary mb-3 md:mb-4">{{ $servicesHeading }}</h2>
        <p data-raw-content="true" class="font-secondary font-normal text-sm sm:text-base text-bodybg/70 max-w-4xl mb-3">{{ $servicesIntro }}</p>
        <p data-raw-content="true" class="font-secondary font-normal text-sm sm:text-base text-bodybg/70 max-w-4xl mb-4 md:mb-7">{{ $servicesIntro2 }}</p>
        @if($svcList->isEmpty())
        <p class="font-secondary text-sm text-bodybg/70">Services coming soon.</p>
        @else
        @php
            $svcExplore = [
                0 => 'Explore Local SEO',
                1 => 'Explore Google Ads',
                2 => 'Explore Website Design',
                3 => 'Explore Google Business Profile Optimization',
                4 => 'Explore Social Media Marketing',
                5 => 'Explore Branding & Design',
            ];
            $svcTitle = fn ($i) => $svcExplore[$i] ?? ('Explore ' . (optional($svc($i))->service_name ?? 'Service'));
        @endphp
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
                    <div class="w-full flex justify-end xl:justify-start"><a href="{{ $svcHref(0) }}" title="{{ $svcTitle(0) }}" class="group bg-bodybg rounded-[6px] w-[40px] h-[40px] flex items-center justify-center hover:w-[70px] focus:w-[70px] transition-all duration-300 ease-in-out">{!! $arrow !!}</a></div>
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
                                    <div class="w-[100px]"><a href="{{ $svcHref($i) }}" title="{{ $svcTitle($i) }}" class="float-right group bg-bodybg rounded-[6px] w-[40px] h-[40px] flex items-center justify-center hover:w-[70px] focus:w-[70px] transition-all duration-300 ease-in-out">{!! $arrow !!}</a></div>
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
                                    <div class="w-[100px]"><a href="{{ $svcHref(4) }}" title="{{ $svcTitle(4) }}" class="float-right group bg-bodybg rounded-[6px] w-[40px] h-[40px] flex items-center justify-center hover:w-[70px] focus:w-[70px] transition-all duration-300 ease-in-out">{!! $arrow !!}</a></div>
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
                                    <div class="w-[100px]"><a href="{{ $svcHref(5) }}" title="{{ $svcTitle(5) }}" class="float-right group bg-bodybg rounded-[6px] w-[40px] h-[40px] flex items-center justify-center hover:w-[70px] focus:w-[70px] transition-all duration-300 ease-in-out">{!! $arrow !!}</a></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
        <div class="mt-5 md:mt-8">
            <a href="/services" title="View All Services" class="red-arrow-btn group bg-bodybg text-primary rounded-[6px] h-[40px] px-6 inline-flex items-center justify-center hover:px-8 focus:px-8 transition-all duration-300 ease-in-out">View All Services</a>
        </div>
        @endif
    </div>
</section>

<section class="py-4 md:py-10" style="order:{{ $so('why') }}">
    <div class="container mx-auto px-3 sm:px-4">
        <div class="font-primary inline-block bg-bodybg/20 backdrop-blur-[40px] text-bodybg text-[11px] rounded-[6px] pr-4 pl-2 py-1 mb-3 md:mb-5 uppercase tracking-[2px]">
            <p data-raw-content="true"><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="#FFB237" viewBox="0 0 16 16" class="inline-flex"><path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4"></path></svg> {{ $whyEyebrow }}</p>
        </div>
        <h2 data-raw-content="true" class="capitalize text-xl sm:text-2xl md:text-3xl lg:text-4xl font-bold text-white font-primary mb-3 md:mb-4">{{ $whyHeading }}</h2>
        <p data-raw-content="true" class="font-secondary font-normal text-sm sm:text-base text-bodybg/70 max-w-4xl mb-3">{{ $whyIntro }}</p>
        <p data-raw-content="true" class="font-secondary font-normal text-sm sm:text-base text-bodybg/70 max-w-4xl mb-4 md:mb-7">{{ $whyIntro2 }}</p>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 md:gap-4">
            @foreach($whyItems as $item)
            <div class="bg-bodybg/10 border border-white/10 shadow-[inset_0_0_50px_rgba(255,255,255,0.1)] backdrop-blur-[30px] rounded-[6px] p-4 md:p-6 pl-4 border-l-2 border-l-secondary">
                <h3 data-raw-content="true" class="font-primary text-base md:text-lg font-semibold text-bodybg mb-2">{{ $item['title'] ?? '' }}</h3>
                <p data-raw-content="true" class="font-secondary text-sm text-bodybg/70 m-0">{{ $item['text'] ?? '' }}</p>
            </div>
            @endforeach
        </div>
        <div class="mt-5 md:mt-8">
            <a href="/contact-us" title="Let's Talk About Your Growth" class="red-arrow-btn group bg-bodybg text-primary rounded-[6px] h-[40px] px-6 inline-flex items-center justify-center hover:px-8 focus:px-8 transition-all duration-300 ease-in-out">Let's Talk About Your Growth</a>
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
                    @foreach($aboutParagraphs as $aboutParagraph)
                    <p data-raw-content="true" class="font-secondary font-normal text-sm md:text-base text-bodybg/70 mb-2 md:mb-3">{{ $aboutParagraph }}</p>
                    @endforeach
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
        <h2 data-raw-content="true" class="capitalize text-xl sm:text-2xl md:text-3xl lg:text-4xl font-bold text-white font-primary mb-3 md:mb-4">{{ $processHeading }}</h2>
        <p data-raw-content="true" class="font-secondary font-normal text-sm sm:text-base text-bodybg/70 max-w-4xl mb-4 md:mb-7">Good marketing starts with understanding where your business is today and identifying what will make the biggest difference next.</p>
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
        <div class="mt-5 md:mt-8">
            <a href="/contact-us" title="Start Your Growth Journey" class="red-arrow-btn group bg-bodybg text-primary rounded-[6px] h-[40px] px-6 inline-flex items-center justify-center hover:px-8 focus:px-8 transition-all duration-300 ease-in-out">Start Your Growth Journey</a>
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
            <p data-raw-content="true" class="font-secondary font-normal text-sm sm:text-base text-bodybg/70 mb-2">{{ $proofIntro }}</p>
            <p data-raw-content="true" class="font-secondary font-normal text-sm sm:text-base text-bodybg/70 mb-2 md:mb-5">{{ $proofIntro2 }}</p>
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
                        <a href="/our-work" title="Explore Our Projects" class="float-right group bg-bodybg rounded-[6px] w-[40px] h-[40px] flex items-center justify-center hover:w-[70px] focus:w-[70px] transition-all duration-300 ease-in-out">
                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 16 16" fill="currentColor" class="bi bi-arrow-right-short text-[#212529]"><path fill-rule="evenodd" d="M4 8a.5.5 0 0 1 .5-.5h5.793L8.146 5.354a.5.5 0 1 1 .708-.708l3 3a.5.5 0 0 1 0 .708l-3 3a.5.5 0 0 1-.708-.708L10.293 8.5H4.5A.5.5 0 0 1 4 8"></path></svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <div class="mt-5 md:mt-8 text-center">
            <a href="/our-work" title="Explore Our Projects" class="red-arrow-btn group bg-bodybg text-primary rounded-[6px] h-[40px] px-6 inline-flex items-center justify-center hover:px-8 focus:px-8 transition-all duration-300 ease-in-out">Explore Our Projects</a>
        </div>
    </div>
</section>

<section class="py-4 md:py-10" style="order:{{ $so('industries') }}">
    <div class="container mx-auto px-3 sm:px-4">
        <div class="font-primary inline-block bg-bodybg/20 backdrop-blur-[40px] text-bodybg text-[11px] rounded-[6px] pr-4 pl-2 py-1 mb-3 md:mb-5 uppercase tracking-[2px]">
            <p data-raw-content="true"><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="#FFB237" viewBox="0 0 16 16" class="inline-flex"><path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4"></path></svg> {{ $industriesEyebrow }}</p>
        </div>
        <h2 data-raw-content="true" class="capitalize text-xl sm:text-2xl md:text-3xl lg:text-4xl font-bold text-white font-primary mb-3 md:mb-4">{{ $industriesHeading }}</h2>
        <p data-raw-content="true" class="font-secondary font-normal text-sm sm:text-base text-bodybg/70 max-w-4xl mb-3">{{ $industriesIntro }}</p>
        <p data-raw-content="true" class="font-secondary font-normal text-sm sm:text-base text-bodybg/70 max-w-4xl mb-4 md:mb-6">{{ $industriesIntro2 }}</p>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 md:gap-4">
            @foreach($industries as $industry)
            <div class="bg-bodybg/10 border border-white/10 shadow-[inset_0_0_50px_rgba(255,255,255,0.1)] backdrop-blur-[30px] rounded-[6px] p-4 md:p-6">
                <h3 data-raw-content="true" class="font-primary text-base md:text-lg font-semibold text-bodybg mb-2">{{ $industry['title'] ?? '' }}</h3>
                <p data-raw-content="true" class="font-secondary text-sm text-bodybg/70 m-0">{{ $industry['text'] ?? '' }}</p>
            </div>
            @endforeach
        </div>
        <div class="mt-5 md:mt-8">
            <a href="/contact-us" title="Find the Right Strategy for Your Business" class="red-arrow-btn group bg-bodybg text-primary rounded-[6px] h-[40px] px-6 inline-flex items-center justify-center hover:px-8 focus:px-8 transition-all duration-300 ease-in-out">Find the Right Strategy for Your Business</a>
        </div>
    </div>
</section>

<section class="py-4 md:py-10" style="order:{{ $so('visibility') }}">
    <div class="container mx-auto px-3 sm:px-4">
        <div class="relative flex flex-col md:flex-row items-stretch justify-between gap-4 md:gap-8 rounded-[6px] p-3 md:p-6 bg-bodybg/10 border border-white/10 shadow-[inset_0_0_50px_rgba(255,255,255,0.1)] backdrop-blur-[30px]">
            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="currentColor" viewBox="0 0 16 16" class="inline-flex plus-icon2"><path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4"></path></svg>
            <div class="w-full md:w-5/12 order-2 md:order-1">
                <figure class="overflow-hidden rounded-[6px] h-full min-h-[280px] md:min-h-[360px]">
                    <img src="/images/dottscale-woman-logo-on-shirt.jpg" alt="{{ $visibilityHeading }}" class="w-full h-full object-cover object-center">
                </figure>
            </div>
            <div class="w-full md:w-7/12 order-1 md:order-2 flex flex-col justify-center">
                <div class="font-primary inline-block bg-bodybg/20 text-bodybg text-[11px] rounded-[6px] pr-4 pl-2 py-1 mb-4 uppercase tracking-[2px]">
                    <p data-raw-content="true"><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="#FFB237" viewBox="0 0 16 16" class="inline-flex"><path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4"></path></svg> {{ $visibilityEyebrow }}</p>
                </div>
                <h2 data-raw-content="true" class="leading-none capitalize text-2xl md:text-3xl lg:text-4xl font-bold text-bodybg font-primary mb-3 md:mb-5">{{ $visibilityHeading }}</h2>
                <p data-raw-content="true" class="font-secondary text-sm md:text-base text-bodybg/70 mb-3">{{ $visibilityLead }}</p>
                <p data-raw-content="true" class="font-secondary text-sm md:text-base text-bodybg/70 mb-3">{{ $visibilityListIntro }}</p>
                <ul class="font-secondary text-sm md:text-base text-bodybg/70 space-y-2 mb-4 list-disc pl-5">
                    @foreach($visibilityList as $item)
                    <li>{{ is_array($item) ? ($item['label'] ?? '') : $item }}</li>
                    @endforeach
                </ul>
                <p data-raw-content="true" class="font-secondary text-sm md:text-base text-bodybg/70 mb-3">{{ $visibilityClose }}</p>
                <p data-raw-content="true" class="font-secondary text-sm text-bodybg/70 mb-5">{{ $visibilitySupport }}</p>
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
                            <p data-raw-content="true"><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="#FFB237" viewBox="0 0 16 16" class="inline-flex"><path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4"></path></svg> {{ $horizonEyebrow }}</p>
                        </div>
                        <h2 data-raw-content="true" class="leading-none capitalize text-2xl md:text-3xl lg:text-4xl xl:text-5xl font-bold text-bodybg font-primary mb-3 sm:mb-5 md:mb-7 flex">{{ $horizonHeading }}</h2>
                        <p data-raw-content="true" class="font-secondary font-normal text-sm sm:text-base md:text-xl text-bodybg/70 mb-3">{{ $horizonText }}</p>
                        <p data-raw-content="true" class="font-secondary font-normal text-sm sm:text-base md:text-xl text-bodybg/70 mb-3 sm:mb-5 md:mb-7">{{ $horizonText2 }}</p>
                        <a href="/contact-us" title="{{ $horizonCta }}" class="red-arrow-btn group bg-bodybg text-primary rounded-[6px] h-[40px] w-max px-4 flex items-center justify-center transition-all duration-300">{{ $horizonCta }}</a>
                    </div>
                </div>
                <div class="w-full md:w-8/12 relative">
                    <figure class="float-right relative overflow-hidden" style="-webkit-mask-image:linear-gradient(90deg,transparent 0%,#000 14%,#000 100%),linear-gradient(180deg,#000 62%,transparent 100%);mask-image:linear-gradient(90deg,transparent 0%,#000 14%,#000 100%),linear-gradient(180deg,#000 62%,transparent 100%);-webkit-mask-composite:source-in;mask-composite:intersect;">
                        <img id="horizon-preview-img" width="864" height="1152" src="/images/horizon-vr-closeup.jpg?v=6" alt="{{ $horizonHeading }}" class="w-full h-full sm:h-[400px] md:h-[550px] xl:h-[700px] 2xl:h-[830px] object-cover object-top" style="object-position:58% 14%; transform:scale(1.18); transform-origin:55% 20%; filter:brightness(1.12) contrast(1.06) saturate(1.08);">
                        <div class="pointer-events-none absolute inset-0" style="background:linear-gradient(90deg,#080501 0%,rgba(8,5,1,0.35) 10%,rgba(8,5,1,0.08) 28%,transparent 42%),linear-gradient(180deg,transparent 58%,rgba(8,5,1,0.45) 84%,#080501 100%);"></div>
                    </figure>
                </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 md:gap-4 mt-4 md:mt-6 pb-3 md:pb-6 relative z-10">
                @foreach($horizonItems as $item)
                <div class="bg-bodybg/10 border border-white/10 shadow-[inset_0_0_50px_rgba(255,255,255,0.1)] backdrop-blur-[30px] rounded-[6px] p-4 md:p-5">
                    <h3 data-raw-content="true" class="font-primary text-base md:text-lg font-semibold text-bodybg mb-2">{{ $item['title'] ?? '' }}</h3>
                    <p data-raw-content="true" class="font-secondary text-sm text-bodybg/70 m-0">{{ $item['text'] ?? '' }}</p>
                </div>
                @endforeach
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
@endphp
<section class="pt-4 pb-4 md:pt-10 md:pb-8 main-portfolio-div-homepage" style="order:99">
    <div class="container mx-auto px-3 sm:px-4">
        <div class="mb-3 sm:mb-5 lg:mb-8 text-left">
            <div class="font-primary inline-block bg-bodybg/20 backdrop-blur-[40px] text-bodybg text-[11px] rounded-[6px] pr-4 pl-2 py-1 mb-2 lg:mb-4 uppercase tracking-[2px]">
                <p data-raw-content="true"><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="#FFB237" viewBox="0 0 16 16" class="inline-flex"><path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4"></path></svg> Selected Work</p>
            </div>
            <h2 data-raw-content="true" class="leading-none capitalize text-xl sm:text-2xl md:text-3xl lg:text-4xl font-bold text-bodybg font-primary mb-2">Digital Experiences Built With Purpose.</h2>
            <p data-raw-content="true" class="font-secondary font-normal text-sm sm:text-base text-bodybg/70 max-w-3xl">Explore a selection of our website, marketing, and creative projects. Each one reflects a different business objective and a different digital challenge.</p>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3 md:gap-6 items-stretch list-portfolio-append-div-homepage">
            <p data-raw-content="true" class="text-white/50">Loading projects…</p>
        </div>
        <div class="mt-5 md:mt-8">
            <a href="/our-work" title="View all projects" class="red-arrow-btn group bg-bodybg text-primary rounded-[6px] h-[40px] px-6 inline-flex items-center justify-center hover:px-8 focus:px-8 transition-all duration-300 ease-in-out">View All Projects</a>
        </div>
    </div>
</section>

@if($clientLogos->count())
<section class="pt-4 pb-0 md:pt-10 md:pb-0 IDMFDSYSGNP32GC1 all-client-logos-main" style="order:100">
    <div class="container mx-auto px-3 sm:px-4">
        <div class="flex items-center justify-center text-center w-full md:w-[70%] xl:w-[50%] m-auto mb-3 md:mb-5">
            <div>
                <div class="font-primary inline-block bg-bodybg/20 backdrop-blur-[40px] text-bodybg text-[11px] rounded-[6px] pr-4 pl-2 py-1 mb-2 lg:mb-4 uppercase tracking-[2px]">
                    <p data-raw-content="true"><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="#FFB237" viewBox="0 0 16 16" class="inline-flex"><path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4"></path></svg> Relationships That Matter</p>
                </div>
                <h2 data-raw-content="true" class="leading-none capitalize text-xl sm:text-2xl md:text-3xl lg:text-4xl font-bold text-bodybg font-primary mb-2">Trusted by Businesses We Work With.</h2>
                <p data-raw-content="true" class="font-secondary font-normal text-sm sm:text-base text-bodybg/70">We value the businesses that trust us with their digital presence and growth goals.</p>
            </div>
        </div>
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
    </div>
</section>
@endif

@if($homeReviews->count())
<section class="pt-4 pb-4 md:py-10 mainReviewsClient IDMETKFAGPVDDW31" style="order:102">
    <div class="container mx-auto px-3 sm:px-4">
        <div class="mb-3 sm:mb-5 lg:mb-8 text-left">
            <div class="font-primary inline-block bg-bodybg/20 backdrop-blur-[40px] text-bodybg text-[11px] rounded-[6px] pr-4 pl-2 py-1 mb-2 lg:mb-4 uppercase tracking-[2px]">
                <p data-raw-content="true"><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="#FFB237" viewBox="0 0 16 16" class="inline-flex"><path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4"></path></svg> What They Think</p>
            </div>
            <h2 data-raw-content="true" class="uppercase text-xl sm:text-2xl md:text-3xl lg:text-4xl font-bold text-bodybg font-primary">Real Experiences. Real Client Perspectives.</h2>
            <p data-raw-content="true" class="font-secondary font-normal text-sm sm:text-base text-bodybg/70">The best way to understand our work is through the experience of the people we work with.</p>
        </div>
        <div class="hasClientReviews all-reviews-section-list">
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
        </div>
    </div>
</section>
@endif

<section class="pt-4 pb-4 md:py-10" style="order:103">
        <div class="container mx-auto px-3 sm:px-4">
        <div class="font-primary inline-block bg-bodybg/20 backdrop-blur-[40px] text-bodybg text-[11px] rounded-[6px] pr-4 pl-2 py-1 mb-2 md:mb-5 uppercase tracking-[2px]">
            <p data-raw-content="true"><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="#FFB237" viewBox="0 0 16 16" class="inline-flex"><path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4"></path></svg> Have Questions?</p>
        </div>
        <h2 data-raw-content="true" class="capitalize text-xl sm:text-2xl md:text-3xl lg:text-4xl font-bold text-white font-primary mb-3 md:mb-6">Common Questions About Digital Marketing.</h2>
        <div class="faq space-y-2">
            <div class="faq-item active bg-bodybg/10 border border-white/10 rounded-[6px] px-4">
                <button type="button" class="faq-question w-full flex justify-between items-center py-4 text-left font-primary text-bodybg text-base md:text-lg">What does a digital marketing agency do?<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 16 16"><path fill-rule="evenodd" d="M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708"/></svg></button>
                <div class="faq-content"><p class="font-secondary text-sm text-bodybg/70 pb-4">A digital marketing agency helps businesses attract and engage customers through online channels. This can include search engine optimization, paid advertising, website development, social media, and other digital marketing activities. At Dott Scale, we focus on connecting these activities to help local service businesses improve their online visibility and generate business opportunities.</p></div>
            </div>
            <div class="faq-item bg-bodybg/10 border border-white/10 rounded-[6px] px-4">
                <button type="button" class="faq-question w-full flex justify-between items-center py-4 text-left font-primary text-bodybg text-base md:text-lg">Do you work with small and local businesses in Austin?<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 16 16"><path fill-rule="evenodd" d="M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708"/></svg></button>
                <div class="faq-content"><p class="font-secondary text-sm text-bodybg/70 pb-4">Yes. Our current geographic focus is Austin and its local business market. We work with service businesses looking to improve their digital presence and reach customers searching for their services.</p></div>
            </div>
            <div class="faq-item bg-bodybg/10 border border-white/10 rounded-[6px] px-4">
                <button type="button" class="faq-question w-full flex justify-between items-center py-4 text-left font-primary text-bodybg text-base md:text-lg">What digital marketing services does Dott Scale offer?<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 16 16"><path fill-rule="evenodd" d="M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708"/></svg></button>
                <div class="faq-content"><p class="font-secondary text-sm text-bodybg/70 pb-4">Our services include Local SEO, Google Ads and PPC, website design and development, Google Business Profile optimization, social media marketing, and branding and creative design. The right combination depends on your business, market, and objectives.</p></div>
            </div>
            <div class="faq-item bg-bodybg/10 border border-white/10 rounded-[6px] px-4">
                <button type="button" class="faq-question w-full flex justify-between items-center py-4 text-left font-primary text-bodybg text-base md:text-lg">How can SEO help my local business?<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 16 16"><path fill-rule="evenodd" d="M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708"/></svg></button>
                <div class="faq-content"><p class="font-secondary text-sm text-bodybg/70 pb-4">Local SEO helps your business become more visible when people search online for relevant services in your area. It can improve how your business appears in local search results and help potential customers discover your services. SEO is a long-term activity, and results depend on your market, competition, website, and the work involved.</p></div>
            </div>
            <div class="faq-item bg-bodybg/10 border border-white/10 rounded-[6px] px-4">
                <button type="button" class="faq-question w-full flex justify-between items-center py-4 text-left font-primary text-bodybg text-base md:text-lg">Are Google Ads suitable for local service businesses?<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 16 16"><path fill-rule="evenodd" d="M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708"/></svg></button>
                <div class="faq-content"><p class="font-secondary text-sm text-bodybg/70 pb-4">Google Ads can help local businesses reach people actively searching for specific services. Campaign performance depends on factors such as search demand, targeting, competition, advertising budget, landing-page experience, and campaign management.</p></div>
            </div>
            <div class="faq-item bg-bodybg/10 border border-white/10 rounded-[6px] px-4">
                <button type="button" class="faq-question w-full flex justify-between items-center py-4 text-left font-primary text-bodybg text-base md:text-lg">Do I need a new website to improve my digital marketing?<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 16 16"><path fill-rule="evenodd" d="M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708"/></svg></button>
                <div class="faq-content"><p class="font-secondary text-sm text-bodybg/70 pb-4">Not necessarily. Some businesses need a new website, while others can improve results through better content, structure, speed, calls to action, and user experience. The first step is understanding whether your current website is helping or limiting your marketing goals.</p></div>
            </div>
            <div class="faq-item bg-bodybg/10 border border-white/10 rounded-[6px] px-4">
                <button type="button" class="faq-question w-full flex justify-between items-center py-4 text-left font-primary text-bodybg text-base md:text-lg">How long does digital marketing take to produce results?<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 16 16"><path fill-rule="evenodd" d="M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708"/></svg></button>
                <div class="faq-content"><p class="font-secondary text-sm text-bodybg/70 pb-4">It depends on the channel and your starting position. Paid advertising can generate traffic soon after a campaign launches, while SEO generally requires sustained work over time. We recommend setting realistic expectations based on your business, competition, and marketing objectives.</p></div>
            </div>
            <div class="faq-item bg-bodybg/10 border border-white/10 rounded-[6px] px-4">
                <button type="button" class="faq-question w-full flex justify-between items-center py-4 text-left font-primary text-bodybg text-base md:text-lg">How do we get started with Dott Scale?<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 16 16"><path fill-rule="evenodd" d="M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708"/></svg></button>
                <div class="faq-content"><p class="font-secondary text-sm text-bodybg/70 pb-4">Start by booking a strategy call or contacting our team. Tell us about your business, the services you offer, and what you want to improve. We'll discuss your goals and the potential next steps.</p></div>
            </div>
        </div>
        <div class="mt-5 md:mt-8">
            <a href="/contact-us" title="Let's Discuss Your Business" class="red-arrow-btn group bg-bodybg text-primary rounded-[6px] h-[40px] px-6 inline-flex items-center justify-center hover:px-8 focus:px-8 transition-all duration-300 ease-in-out">Let's Discuss Your Business</a>
        </div>
    </div>
</section>

<section id="contact" class="py-4 md:py-10" style="order:{{ $so('cta') }}">
    <div class="container mx-auto px-3 sm:px-4">
        <div class="relative rounded-[6px] p-5 md:p-10 bg-bodybg/10 border border-white/10 shadow-[inset_0_0_50px_rgba(255,255,255,0.1)] backdrop-blur-[30px]">
            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="currentColor" viewBox="0 0 16 16" class="inline-flex plus-icon2"><path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4"></path></svg>
            <h2 data-raw-content="true" class="capitalize text-2xl md:text-3xl lg:text-4xl font-bold text-bodybg font-primary mb-3">{{ $ctaHeading }}</h2>
            <p data-raw-content="true" class="font-secondary text-sm md:text-base text-bodybg/70 mb-5 max-w-2xl">{{ $ctaParagraph }}</p>
            <p data-raw-content="true" class="font-secondary text-xs sm:text-sm text-bodybg/60 mb-5">{{ $ctaMicrocopy }}</p>
            <div class="flex flex-wrap gap-3">
                <a href="/contact-us" title="{{ $ctaPrimary }}" class="red-arrow-btn group bg-bodybg text-primary rounded-[6px] h-[40px] w-max px-4 flex items-center justify-center transition-all duration-300">{{ $ctaPrimary }}</a>
                <a href="/contact-us" title="{{ $ctaSecondary }}" class="group border border-white/20 text-bodybg rounded-[6px] h-[40px] w-max px-4 flex items-center justify-center hover:bg-bodybg/10 transition-all duration-300">{{ $ctaSecondary }}</a>
            </div>
        </div>
    </div>
</section>

<section class="pt-4 pb-2 md:pt-10 md:pb-4 IDMEQRUU5ALEO671" style="order:104">
    <div class="container mx-auto px-3 sm:px-4">
        <div class="font-primary inline-block bg-bodybg/20 backdrop-blur-[40px] text-bodybg text-[11px] rounded-[6px] pr-4 pl-2 py-1 mb-2 lg:mb-4 uppercase tracking-[2px]">
            <p data-raw-content="true"><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="#FFB237" viewBox="0 0 16 16" class="inline-flex"><path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4"></path></svg> Ideas That Move Businesses Forward</p>
        </div>
        <h2 data-raw-content="true" class="leading-none capitalize text-xl sm:text-2xl md:text-3xl lg:text-4xl font-bold text-bodybg font-primary">Insights for Smarter Digital Growth.</h2>
        <p data-raw-content="true" class="font-secondary font-normal text-sm sm:text-base text-bodybg/70">Explore practical guidance on local SEO, digital advertising, website performance, and the strategies that help service businesses compete online.</p>
    </div>
</section>
<section class="pt-2 pb-4 md:py-10 has-latest-blogs-main IDMEQRTEKNJ4WTN4" style="order:105">
    <div class="container mx-auto px-3 sm:px-4 has-latest-blogs">
        <div class="grid grid-cols-12 gap-3 sm:gap-4 latest-blogs-list">
            <p data-raw-content="true" class="text-white">Latest Blogs here...</p>
        </div>
        <div class="mt-5 md:mt-8">
            <a href="/blogs" title="Explore All Insights" class="red-arrow-btn group bg-bodybg text-primary rounded-[6px] h-[40px] px-6 inline-flex items-center justify-center hover:px-8 focus:px-8 transition-all duration-300 ease-in-out">Explore All Insights</a>
        </div>
    </div>
</section>

<section class="py-4 md:py-10" style="order:106">
    <div class="container mx-auto px-3 sm:px-4">
        <div class="relative rounded-[6px] p-5 md:p-10 bg-bodybg/10 border border-white/10 shadow-[inset_0_0_50px_rgba(255,255,255,0.1)] backdrop-blur-[30px]">
            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="currentColor" viewBox="0 0 16 16" class="inline-flex plus-icon2"><path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4"></path></svg>
            <h2 data-raw-content="true" class="capitalize text-2xl md:text-3xl lg:text-4xl font-bold text-bodybg font-primary mb-3">{{ $footerCtaHeading }}</h2>
            <p data-raw-content="true" class="font-secondary text-sm md:text-base text-bodybg/70 mb-5 max-w-2xl">{{ $footerCtaText }}</p>
            <a href="/contact-us" title="{{ $footerCtaButton }}" class="red-arrow-btn group bg-bodybg text-primary rounded-[6px] h-[40px] w-max px-4 flex items-center justify-center transition-all duration-300">{{ $footerCtaButton }}</a>
        </div>
    </div>
</section>
</div>
@endsection
