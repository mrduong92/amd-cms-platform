@extends('frontend.layouts.site')
@section('title', __('Liên hệ'))
@section('content')
<div class="max-w-[1000px] mx-auto px-4 sm:px-6 py-10">
  <div class="space-y-6"><h1 class="text-3xl lg:text-4xl font-extrabold tracking-tight">{{ __('Liên hệ') }}</h1>
    <div class="space-y-4 text-sm">
      <p class="flex gap-3"><span class="material-symbols-outlined text-primary">call</span><span><b>Hotline:</b> <a href="tel:{{ hotline_tel() }}" class="text-primary font-semibold">{{ setting('contact_hotline') ?: setting('contact_phone') }}</a>@if(setting('contact_hotlines_extra')) · {{ str_replace('|', ' · ', setting('contact_hotlines_extra')) }}@endif</span></p>
      <p class="flex gap-3"><span class="material-symbols-outlined text-primary">mail</span><span>{{ setting('contact_email') }}</span></p>
      <p class="flex gap-3"><span class="material-symbols-outlined text-primary">location_on</span><span>{{ setting('contact_warehouse_address') }}</span></p>
      <p class="flex gap-3"><span class="material-symbols-outlined text-primary">schedule</span><span>{{ __('Giờ làm việc') }}: 08:00 – 21:00</span></p></div>
    <div class="rounded-2xl overflow-hidden border border-outline-variant"><iframe title="map" class="w-full h-72" loading="lazy" src="https://maps.google.com/maps?q={{ urlencode(setting('contact_warehouse_address')) }}&output=embed"></iframe></div></div>
</div>
@include('frontend.partials.lead-form')
@endsection
