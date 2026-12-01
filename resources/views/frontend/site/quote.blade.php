@extends('frontend.layouts.site')
@section('title', __('Danh sách báo giá'))
@section('content')
@include('frontend.partials.page-head', ['title' => __('Danh sách báo giá'), 'crumbs' => [__('Danh sách báo giá') => null], 'eyebrow' => ct('h.lead.e')])
@include('frontend.partials.lead-form')
@endsection
