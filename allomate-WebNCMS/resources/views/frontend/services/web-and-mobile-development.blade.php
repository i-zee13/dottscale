@extends('layouts.Frontend.app')

@php
$cfg = require resource_path('views/frontend/services/content/web-and-mobile-development.php');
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
@include('frontend.services._shared.page', ['cfg' => $cfg])
@endsection
