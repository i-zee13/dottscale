@extends('layouts.Frontend.app')

@php
$cfg = require resource_path('views/frontend/services/content/web-and-mobile-development.php');
$meta = $cfg['meta'] ?? [];
@endphp

@section('title')
{{ $meta['title'] }}
@endsection

@section('meta_description')
{{ $meta['description'] }}
@endsection

@section('meta_keywords')
{{ $meta['keywords'] }}
@endsection

@section('og_title')
{{ $meta['og_title'] ?? $meta['title'] }}
@endsection

@section('og_description')
{{ $meta['og_description'] ?? $meta['description'] }}
@endsection

@section('og_image')
{{ url($meta['og_image'] ?? '/images/dottscale-logo-alt.png') }}
@endsection

@section('og_image_alt')
{{ $meta['og_image_alt'] ?? 'Dott Scale' }}
@endsection

@section('og_image_type')
{{ $meta['og_image_type'] ?? 'image/jpeg' }}
@endsection

@section('og_image_width')
{{ $meta['og_image_width'] ?? '1200' }}
@endsection

@section('og_image_height')
{{ $meta['og_image_height'] ?? '630' }}
@endsection

@push('head')
@if(!empty($cfg['schema']))
<script type="application/ld+json">{!! json_encode($cfg['schema'], JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE) !!}</script>
@endif
@endpush

@section('content')
@include('frontend.services._shared.page', ['cfg' => $cfg])
@endsection
