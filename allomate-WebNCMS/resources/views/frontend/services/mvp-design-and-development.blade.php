@extends('layouts.Frontend.app')

@section('title')
Google Ads & PPC Agency Austin, TX | Dott Scale
@endsection

@section('meta_description')
Google Ads and PPC services for Austin service businesses. Dott Scale builds targeted paid campaigns that reach people actively searching for your services and turn clicks into enquiries.
@endsection

@section('meta_keywords')
Google Ads Austin, PPC agency Austin, Google Ads for local businesses, paid search Austin, PPC management Austin TX
@endsection

@section('og_description')
Reach customers actively searching for your services with focused Google Ads and PPC campaigns built for Austin local businesses.
@endsection

@section('content')
@php
    $plus = '<svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="currentColor" viewBox="0 0 16 16" class="inline-flex plus-icon2 z-[10]"><path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4"></path></svg>';
    $processSteps = [
        ['n' => '01', 'title' => 'Discovery & Strategy', 'text' => 'We clarify your services, service areas, goals, and budget so campaigns focus on the searches and locations that can actually create opportunities for your business.'],
        ['n' => '02', 'title' => 'Campaign Architecture', 'text' => 'We structure accounts around relevant keywords, locations, ad groups, and landing paths so your budget reaches people with clear buying intent—not broad, wasteful traffic.'],
        ['n' => '03', 'title' => 'Ads & Landing Alignment', 'text' => 'Ad copy, extensions, and landing pages are aligned around the service being offered so visitors understand what you do and how to get in touch.'],
        ['n' => '04', 'title' => 'Launch, Measure & Improve', 'text' => 'After launch we review search terms, conversion paths, and spend. Then we refine targeting, messaging, and structure as performance data comes in.'],
    ];
    $outcomes = [
        ['title' => 'Intent-Driven Reach', 'text' => 'Show up when people are actively searching for the services you provide—not when they are casually browsing.'],
        ['title' => 'Local Market Focus', 'text' => 'Target the cities, zip codes, and service areas that matter to your business so spend stays tied to real opportunity.'],
        ['title' => 'Clearer Enquiries', 'text' => 'Campaigns and landing experiences are built to attract relevant clicks and make the next step—call, form, or quote—easy.'],
        ['title' => 'Transparent Optimization', 'text' => 'You see what is working, what is not, and where budget should move as search demand and competition change.'],
    ];
    $useCases = [
        ['title' => 'Home Services', 'text' => 'Reach homeowners searching for repairs, installs, and emergency help in your service area.'],
        ['title' => 'Contractors & Construction', 'text' => 'Capture project and service enquiries from people actively comparing local providers.'],
        ['title' => 'Roofing & Exterior', 'text' => 'Target high-intent searches for roofing, siding, windows, and exterior repairs.'],
        ['title' => 'Plumbing & HVAC', 'text' => 'Connect with customers looking for heating, cooling, plumbing, and maintenance services.'],
        ['title' => 'Electrical Services', 'text' => 'Appear for electrical repairs, upgrades, and service calls when demand is live.'],
        ['title' => 'Emergency & Same-Day Work', 'text' => 'Build campaigns around urgent searches where speed and visibility win the call.'],
        ['title' => 'Quote & Estimate Requests', 'text' => 'Drive traffic to pages designed to collect quotes, bookings, and qualified form fills.'],
        ['title' => 'Multi-Location Targeting', 'text' => 'Organize campaigns by city or service area so each market gets focused messaging and budget.'],
        ['title' => 'Seasonal Demand Spikes', 'text' => 'Scale spend around weather, seasons, and peak search windows without wasting off-season budget.'],
    ];
    $engagements = [
        ['title' => 'Campaign Launch Sprint', 'text' => 'A focused setup for a defined set of services and locations—account structure, ads, tracking, and launch.'],
        ['title' => 'Ongoing PPC Management', 'text' => 'Continuous optimization of keywords, bids, creatives, and landing paths as your market and goals evolve.'],
        ['title' => 'Scale With Proven Winners', 'text' => 'Start lean on your strongest services, then expand budget and coverage as campaigns prove they create opportunities.'],
    ];
    $faqs = [
        ['q' => 'Are Google Ads suitable for local service businesses?', 'a' => 'Yes. Google Ads can help local businesses reach people actively searching for specific services. Results depend on search demand, targeting, competition, budget, landing-page experience, and campaign management.'],
        ['q' => 'How quickly can paid ads generate traffic?', 'a' => 'Paid advertising can generate traffic soon after a campaign launches. The quality of that traffic—and whether it turns into enquiries—depends on targeting, messaging, landing pages, and ongoing optimization.'],
        ['q' => 'Do I need a new website before running Google Ads?', 'a' => 'Not always. Some businesses need a stronger landing experience first, while others can improve results by clarifying services, calls to action, and page speed. We assess whether your current site helps or limits campaign performance.'],
        ['q' => 'How much should a local business budget for PPC?', 'a' => 'Budget depends on your services, competition, geography, and goals. We recommend starting with a level that can gather useful data, then scaling the campaigns that produce relevant enquiries.'],
        ['q' => 'What does Dott Scale manage in a Google Ads engagement?', 'a' => 'Typical work includes account strategy, campaign structure, keyword and location targeting, ad copy, conversion tracking alignment, performance review, and ongoing refinements based on results.'],
        ['q' => 'How do we get started?', 'a' => 'Start by booking a strategy call. Tell us about your services, service areas, and goals. We will discuss whether paid search is a fit and what a focused first campaign could look like.'],
    ];
    $faqSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => array_map(fn ($faq) => [
            '@type' => 'Question',
            'name' => $faq['q'],
            'acceptedAnswer' => ['@type' => 'Answer', 'text' => $faq['a']],
        ], $faqs),
    ];
    $serviceSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'Service',
        'name' => 'Google Ads & PPC Services in Austin, TX',
        'provider' => [
            '@type' => 'Organization',
            'name' => 'Dott Scale',
            'url' => url('/'),
            'areaServed' => ['@type' => 'City', 'name' => 'Austin'],
        ],
        'description' => 'Google Ads and PPC services for Austin service businesses to reach high-intent local customers and generate qualified enquiries.',
        'serviceType' => 'Google Ads & PPC',
        'url' => url('/services/mvp-design-and-development'),
    ];
@endphp

<script type="application/ld+json">{!! json_encode($serviceSchema, JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE) !!}</script>
<script type="application/ld+json">{!! json_encode($faqSchema, JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE) !!}</script>

{{-- 1. Hero --}}
<section class="py-5 md:py-10">
    <div class="container mx-auto px-3 sm:px-4 mt-20 sm:mt-24">
        <div class="w-full md:w-[80%] lg:w-[60%] m-auto text-center flex items-center justify-center flex-col">
            <div class="font-primary inline-block border border-white/10 backdrop-blur-[20px] text-bodybg text-[11px] rounded-[6px] pr-4 pl-2 py-1 mb-4 lg:mb-5 uppercase tracking-[2px]">
                <p data-raw-content="true"><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="currentColor" viewBox="0 0 16 16" class="inline-flex text-secondary"><path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4"></path></svg> Google Ads &amp; PPC</p>
            </div>
            <h1 data-raw-content="true" class="!leading-[1.2] text-[26px] sm:text-[30px] md:text-[34px] lg:text-[40px] xl:text-[46px] font-primary font-bold text-bodybg mb-3">Reach People Already Searching for Your Services.</h1>
            <p data-raw-content="true" class="font-secondary font-normal text-sm sm:text-base text-bodybg/70 mb-5 md:mb-7">Dott Scale builds Google Ads and PPC campaigns for Austin service businesses—focused on relevant searches, local targeting, and landing experiences that turn clicks into enquiries.</p>
            <a href="/contact-us" title="Start a PPC Campaign" class="red-arrow-btn group bg-bodybg text-primary rounded-[6px] h-[40px] px-6 inline-flex items-center justify-center hover:px-8 focus:px-8 transition-all duration-300 ease-in-out">Start a PPC Campaign</a>
        </div>
    </div>
</section>

{{-- 2. Why PPC (image + glass card) --}}
<section class="py-5 md:py-10">
    <div class="container mx-auto px-3 sm:px-4">
        <div class="relative">
            {!! $plus !!}
            <figure>
                <img width="1600" height="1000" src="/images/blogs/ds-ppc.webp" alt="Google Ads and PPC for Austin service businesses" class="w-full h-[450px] md:h-[600px] lg:h-[800px] object-cover rounded-[6px]">
            </figure>
            <div class="absolute bottom-[30px] left-0 sm:left-[10px] md:left-[30px] w-full sm:w-[50%] lg:w-[45%] p-3 md:p-6 bg-bodybg/5 sm:bg-bodybg/10 backdrop-blur-[15px] sm:backdrop-blur-[40px] rounded-[6px]">
                <div class="min-h-[250px] md:min-h-[300px] flex flex-col justify-between items-start">
                    <div class="font-primary inline-block bg-bodybg/20 backdrop-blur-[40px] text-bodybg text-[11px] rounded-[6px] pr-4 pl-2 py-1 mb-3 md:mb-5 uppercase tracking-[2px]">
                        <p data-raw-content="true"><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="#FFB237" viewBox="0 0 16 16" class="inline-flex"><path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4"></path></svg> Why Google Ads?</p>
                    </div>
                    <h2 data-raw-content="true" class="leading-none capitalize text-2xl md:text-3xl lg:text-4xl xl:text-5xl font-bold text-bodybg font-primary mb-3 sm:mb-5 flex">Intent Beats Guesswork.</h2>
                    <p data-raw-content="true" class="font-secondary font-normal text-sm md:text-base text-bodybg mb-3 md:mb-4"><strong>Reach customers when they are ready to act.</strong></p>
                    <p data-raw-content="true" class="font-secondary font-normal text-sm md:text-base text-bodybg/70 mb-3 md:mb-6">Broad awareness alone does not fill the calendar. Paid search puts your business in front of people typing the services you offer—so your budget works against real demand, not hope.</p>
                    <a href="/contact-us" title="Build a Focused Campaign" class="red-arrow-btn group mt-4 bg-bodybg text-primary rounded-[6px] h-[40px] w-max px-4 flex items-center justify-center hover:px-6 focus:px-7 transition-all duration-300 ease-in-out">Build a Focused Campaign</a>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 3. Process --}}
<section class="py-5 md:py-10">
    <div class="container mx-auto px-3 sm:px-4">
        <div class="grid grid-cols-12 gap-3 sm:gap-5">
            <div class="group col-span-12 sm:col-span-5">
                <div class="sticky top-20">
                    <div class="inline-block">
                        <div class="font-primary inline-block bg-bodybg/20 backdrop-blur-[40px] text-bodybg text-[11px] rounded-[6px] pr-4 pl-2 py-1 mb-2 lg:mb-4 uppercase tracking-[2px]">
                            <p data-raw-content="true"><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="#FFB237" viewBox="0 0 16 16" class="inline-flex"><path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4"></path></svg> Our Process</p>
                        </div>
                        <h2 data-raw-content="true" class="capitalize text-xl sm:text-2xl md:text-3xl lg:text-4xl font-bold text-bodybg font-primary mb-2 flex">From Search Intent to Enquiries</h2>
                        <p data-raw-content="true" class="font-secondary font-normal text-sm sm:text-base text-bodybg/70 mb-3">A clear path from strategy to launch—and continuous improvement after.</p>
                        <a href="/contact-us" title="Start Your Campaign" class="red-arrow-btn group bg-bodybg text-primary rounded-[6px] h-[40px] w-max px-4 flex items-center justify-center hover:px-6 focus:px-7 transition-all duration-300 ease-in-out">Start Your Campaign</a>
                    </div>
                </div>
            </div>
            <div class="group col-span-12 sm:col-span-7">
                @foreach($processSteps as $step)
                <div class="relative stick-tab flex flex-col p-3 md:p-6 bg-bodybg/10 border border-white/10 shadow-[inset_0_0_50px_rgba(255,255,255,0.1)] backdrop-blur-[30px] rounded-[6px] mb-3">
                    {!! $plus !!}
                    <div class="flex items-center mb-3">
                        <div class="flex justify-center items-center w-[50px] md:w-[60px] h-[50px] md:h-[60px] bg-bodybg/10 backdrop-blur-[20px] font-semibold text-bodybg text-lg sm:text-xl rounded-full">{{ $step['n'] }}</div>
                        <h3 data-raw-content="true" class="text-lg sm:text-xl md:text-2xl text-bodybg ml-2 md:ml-3">{{ $step['title'] }}</h3>
                    </div>
                    <p data-raw-content="true" class="font-secondary font-normal text-base md:text-lg text-bodybg/70">{{ $step['text'] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- 4. Core Outcomes --}}
<section class="py-5 md:py-10">
    <div class="container mx-auto px-3 sm:px-4">
        <div class="grid grid-cols-12 gap-2 sm:gap-4 items-center mb-4">
            <div class="group col-span-12 sm:col-span-6 lg:col-span-8">
                <div class="inline-block">
                    <div class="font-primary inline-block border border-white/10 backdrop-blur-[20px] text-bodybg text-[11px] rounded-[6px] pr-4 pl-2 py-1 mb-4 lg:mb-5 uppercase tracking-[2px]">
                        <p data-raw-content="true"><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="currentColor" viewBox="0 0 16 16" class="inline-flex text-secondary"><path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4"></path></svg> Core Outcomes</p>
                    </div>
                    <h2 data-raw-content="true" class="text-xl sm:text-2xl md:text-3xl lg:text-4xl font-bold text-bodybg font-primary flex">Built to Create Business Opportunities</h2>
                </div>
            </div>
            <div class="group col-span-12 sm:col-span-6 lg:col-span-4">
                <p data-raw-content="true" class="font-secondary font-normal text-sm sm:text-base text-bodybg/80">Every campaign should move you closer to relevant traffic and clearer enquiries.</p>
            </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 lg:gap-5">
            @foreach($outcomes as $outcome)
            <div class="bg-white rounded-[6px] p-4 md:p-6 transition-all duration-400 flex flex-col h-full relative">
                {!! $plus !!}
                <h3 data-raw-content="true" class="text-lg sm:text-xl md:text-[22px] text-primary font-semibold mb-3">{{ $outcome['title'] }}</h3>
                <p data-raw-content="true" class="font-secondary font-normal text-sm sm:text-base text-primary/80">{{ $outcome['text'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- 5. Use cases --}}
<section class="py-5 md:py-10">
    <div class="container mx-auto px-3 sm:px-4">
        <div class="flex items-center justify-center text-center w-full md:w-[70%] xl:w-[55%] m-auto mb-4 md:mb-6 lg:mb-10">
            <div>
                <div class="font-primary inline-block border border-white/10 backdrop-blur-[20px] text-bodybg text-[11px] rounded-[6px] pr-4 pl-2 py-1 mb-4 lg:mb-5 uppercase tracking-[2px]">
                    <p data-raw-content="true"><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="currentColor" viewBox="0 0 16 16" class="inline-flex text-secondary"><path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4"></path></svg> Where Paid Search Fits</p>
                </div>
                <h2 data-raw-content="true" class="text-[26px] sm:text-[30px] md:text-[34px] lg:text-[40px] xl:text-[46px] leading-none font-primary font-bold text-bodybg mb-2">Campaigns Built for Local Service Demand</h2>
                <p data-raw-content="true" class="font-secondary font-normal text-sm sm:text-base text-bodybg/70">These are the kinds of businesses and opportunities we typically support with Google Ads and PPC.</p>
            </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 md:gap-6">
            @foreach($useCases as $item)
            <div class="bg-bodybg/10 backdrop-blur-[40px] rounded-[6px] p-[20px] md:p-[30px] flex flex-col h-full relative hover:-mt-[10px] transition-all duration-300">
                {!! $plus !!}
                <h3 data-raw-content="true" class="text-base sm:text-xl font-semibold text-bodybg font-primary mb-1">{{ $item['title'] }}</h3>
                <p data-raw-content="true" class="font-secondary font-normal text-sm sm:text-base text-bodybg/80">{{ $item['text'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- 6. Engagement models --}}
<section class="py-5 md:py-10">
    <div class="container mx-auto px-3 sm:px-4">
        <div class="mb-4 w-full sm:w-3/5 xl:w-[40%]">
            <h2 data-raw-content="true" class="capitalize text-xl sm:text-2xl md:text-3xl lg:text-4xl font-bold text-white font-primary mb-1 md:mb-2 lg:mb-3">Different businesses need different starting points. Here’s how we can work together.</h2>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 md:gap-6">
            @foreach($engagements as $i => $eng)
            <div class="{{ $i === 0 ? 'mt-0 md:mt-20 lg:mt-[100px]' : ($i === 1 ? 'mt-0 md:mt-10 lg:mt-[50px]' : 'mt-0') }}">
                <div class="bg-bodybg/10 border border-white/10 shadow-[inset_0_0_50px_rgba(255,255,255,0.1)] backdrop-blur-[30px] hover:bg-bodybg/15 transition rounded-[6px] p-4 md:p-8 flex flex-col relative">
                    {!! $plus !!}
                    <h3 data-raw-content="true" class="text-white text-lg sm:text-xl md:text-2xl mb-2 md:mb-4 font-semibold">{{ $eng['title'] }}</h3>
                    <p data-raw-content="true" class="font-secondary font-normal text-sm sm:text-base text-bodybg/70">{{ $eng['text'] }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- 7. FAQ --}}
<section class="py-5 md:py-10">
    <div class="container mx-auto px-3 sm:px-4">
        <div class="grid grid-cols-12 gap-3 sm:gap-5">
            <div class="group col-span-12 sm:col-span-5">
                <div class="inline-block">
                    <div class="font-primary inline-block bg-bodybg/10 backdrop-blur-[40px] text-bodybg/70 text-[11px] rounded-[6px] pr-4 pl-2 py-1 mb-3 md:mb-5 uppercase tracking-[2px]">
                        <p data-raw-content="true"><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="#FFB237" viewBox="0 0 16 16" class="inline-flex"><path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4"></path></svg> FAQs</p>
                    </div>
                    <h2 data-raw-content="true" class="capitalize text-xl sm:text-2xl md:text-3xl lg:text-4xl font-bold text-bodybg font-primary mb-2 flex">Frequently Asked Questions</h2>
                    <p data-raw-content="true" class="font-secondary font-normal text-sm sm:text-base text-bodybg/70 mb-3">Common questions about Google Ads and PPC for local service businesses.</p>
                    <a href="/contact-us" title="Get In Touch" class="red-arrow-btn group bg-bodybg text-primary rounded-[6px] h-[40px] w-max px-4 flex items-center justify-center hover:px-6 focus:px-7 transition-all duration-300 ease-in-out">Get In Touch</a>
                </div>
            </div>
            <div class="group col-span-12 sm:col-span-7">
                <div class="faq space-y-2">
                    @foreach($faqs as $i => $faq)
                    <div class="faq-item {{ $i === 0 ? 'active' : '' }} bg-bodybg/10 border border-white/10 rounded-[6px] px-4">
                        <button type="button" class="faq-question w-full flex justify-between items-center py-4 text-left font-primary text-bodybg text-base md:text-lg">{{ $faq['q'] }}<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 16 16"><path fill-rule="evenodd" d="M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708"/></svg></button>
                        <div class="faq-content"><p class="font-secondary text-sm text-bodybg/70 pb-4">{{ $faq['a'] }}</p></div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
