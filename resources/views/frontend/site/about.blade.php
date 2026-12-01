@extends('frontend.layouts.site')
@section('title', __('Về Mixiang'))
@section('content')
<div class="max-w-[1000px] mx-auto px-4 sm:px-6 py-10 space-y-12">
  <div class="space-y-3"><span class="text-sm font-semibold text-primary">{{ __('Về Mixiang · Đối tác sỉ quốc tế') }}</span><h1 class="text-3xl lg:text-4xl font-extrabold tracking-tight">{{ __('Nhà máy sản xuất & cung ứng sỉ toàn cầu') }}</h1>
    <p class="text-on-surface-variant text-lg">{{ __('Mixiang trực tiếp cung cấp đơn hàng số lượng lớn cho đại lý, nhà thầu trong nước và nhà phân phối nước ngoài, hỗ trợ xuất khẩu và gia công nhãn riêng (OEM).') }}</p></div>
  <img src="{{ asset('images/mixiang/factory.svg') }}" alt="Mixiang" class="w-full h-[340px] object-cover rounded-2xl border border-outline-variant">
  <section class="rounded-2xl border border-outline-variant p-6 grid sm:grid-cols-2 gap-4 text-sm">
    <div><p class="text-on-surface-variant">{{ __('Tên công ty') }}</p><p class="font-bold">{{ setting('company_name') }}</p></div>
    <div><p class="text-on-surface-variant">{{ __('Mã số thuế') }}</p><p class="font-bold">{{ setting('company_tax_code') }}</p></div>
    <div><p class="text-on-surface-variant">{{ __('Kho') }}</p><p class="font-bold">{{ setting('contact_warehouse_address') }}</p></div>
    <div><p class="text-on-surface-variant">Hotline</p><p class="font-bold">{{ setting('contact_hotline') ?: setting('contact_phone') }}</p></div></section>
  <section id="xuat-khau" class="space-y-3"><h2 class="text-2xl font-extrabold">{{ __('Xuất khẩu & OEM') }}</h2><p class="text-on-surface-variant">{{ __('Hỗ trợ đơn hàng container FOB/CIF, bao bì in nhãn riêng và tài liệu kỹ thuật đi kèm (TDS, MSDS, COA).') }}</p>
    <a href="{{ route('documents') }}" class="inline-flex px-6 py-2.5 rounded-full bg-primary text-white font-semibold">{{ __('Tài liệu') }}</a></section>
</div>
@endsection
