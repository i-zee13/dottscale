@extends('layouts.Frontend.app')

@php
$cfg = require resource_path('views/frontend/services/content/local-seo.php');
@endphp

@section('title')
{{ $cfg['meta']['title'] }}
@endsection

@section('meta_description')
{{ $cfg['meta']['description'] }}
@endsection

@section('meta_keywords')
{{ $cfg['meta']['keywords'] }}
@endsection

@section('og_description')
{{ $cfg['meta']['og'] }}
@endsection

@section('content')
@if(!empty($cfg['schema']))
<script type="application/ld+json">{!! json_encode($cfg['schema'], JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE) !!}</script>
@endif
@include('frontend.services._shared.page', ['cfg' => $cfg])
@endsection
