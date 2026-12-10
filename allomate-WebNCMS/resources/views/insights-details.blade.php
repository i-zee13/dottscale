@extends('layouts.Frontend.app')

@section('title')
{{ $blog_details->title ?? 'Blog' }} | Dott Scale
@endsection

@section('meta_description')
{{ $blog_details->short_description ?? 'Dott Scale insights on digital marketing, SEO, and growth for local service businesses.' }}
@endsection

@section('content')
@php
    $heroImg = $blog_details->after_header_image ?: ($blog_details->image ?: '/images/blogs/ds-thumb-seo.webp');
    try {
        $formattedDate = (new DateTime($blog_details->blog_date))->format('d F Y');
    } catch (\Throwable $e) {
        $formattedDate = '';
    }
@endphp
<section class="py-5 md:py-10">
    <div class="container mx-auto px-3 sm:px-4 mt-20 sm:mt-24">
        <nav class="font-secondary text-sm text-bodybg/60 mb-4 md:mb-6 flex flex-wrap gap-2 items-center">
            <a href="/" class="hover:text-bodybg">Home</a>
            <span>/</span>
            <a href="/blogs" class="hover:text-bodybg">Blog</a>
            <span>/</span>
            <span class="text-bodybg/80">{{ $service_name ?: 'General' }}</span>
        </nav>
        <div class="max-w-4xl">
            <div class="font-primary inline-block bg-bodybg/20 backdrop-blur-[40px] text-bodybg text-[11px] rounded-[6px] pr-4 pl-2 py-1 mb-3 md:mb-5 uppercase tracking-[2px]">
                <p data-raw-content="true"><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="#FFB237" viewBox="0 0 16 16" class="inline-flex"><path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4"></path></svg> {{ $service_name ?: 'Insights' }}</p>
            </div>
            <h1 class="leading-tight text-[26px] sm:text-[30px] md:text-[34px] lg:text-[40px] font-primary font-bold text-bodybg mb-3 md:mb-4">{{ $blog_details->title }}</h1>
            @if(!empty($blog_details->short_description))
            <p class="font-secondary text-sm sm:text-base text-bodybg/70 mb-3 md:mb-4">{{ $blog_details->short_description }}</p>
            @endif
            @if($formattedDate)
            <p class="font-secondary text-xs sm:text-sm text-bodybg/50">{{ $formattedDate }}</p>
            @endif
        </div>
    </div>
</section>

<section class="pb-6 md:pb-10">
    <div class="container mx-auto px-3 sm:px-4">
        <figure class="mb-6 md:mb-10 overflow-hidden rounded-[6px]">
            <img src="{{ $heroImg }}" alt="{{ $blog_details->title }}" class="w-full max-h-[480px] object-cover" onerror="this.onerror=null;this.src='/images/blogs/ds-thumb-seo.webp';">
        </figure>
        <div class="max-w-3xl font-secondary text-sm sm:text-base text-bodybg/80 leading-relaxed blog-details-content prose prose-invert max-w-none">
            {!! $blog_details->blog_details ?? '' !!}
        </div>
    </div>
</section>

@if(($all_related_blogs ?? collect())->count())
<section class="py-6 md:py-10">
    <div class="container mx-auto px-3 sm:px-4">
        <h2 class="capitalize text-xl sm:text-2xl md:text-3xl font-bold text-bodybg font-primary mb-4 md:mb-6">Related Insights</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 md:gap-6">
            @foreach($all_related_blogs as $blog)
            @php
                try {
                    $relDate = (new DateTime($blog->blog_date))->format('d F Y');
                } catch (\Throwable $e) {
                    $relDate = '';
                }
                $relImg = $blog->after_header_image ?: ($blog->image ?: '/images/blogs/ds-thumb-seo.webp');
            @endphp
            <a href="/blogs/blog-details/{{ $blog->slug }}" class="group bg-bodybg/10 border border-white/10 rounded-[6px] overflow-hidden hover:border-white/25 transition-colors">
                <img src="{{ $relImg }}" alt="{{ $blog->title }}" class="w-full h-44 object-cover" onerror="this.onerror=null;this.src='/images/blogs/ds-thumb-seo.webp';">
                <div class="p-4">
                    @if($relDate)
                    <p class="font-secondary text-xs text-bodybg/50 mb-2">{{ $relDate }}</p>
                    @endif
                    <h3 class="font-primary text-base md:text-lg font-semibold text-bodybg group-hover:text-secondary transition-colors">{{ $blog->title }}</h3>
                </div>
            </a>
            @endforeach
        </div>
    </div>
</section>
@endif
@endsection
