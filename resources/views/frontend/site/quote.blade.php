@extends('frontend.layouts.site')
@section('title', __('Danh sách báo giá'))
@section('noindex', '1')
@section('content')
@include('frontend.partials.page-head', ['crumbs' => [__('Danh sách báo giá') => null]])
<h1 class="sr-only">{{ __('Danh sách báo giá') }}</h1>
@include('frontend.partials.lead-form')
@endsection
