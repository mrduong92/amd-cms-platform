@extends('frontend.layouts.site')
@section('title', __('Đại lý'))
@section('content')
<div class="max-w-[1000px] mx-auto px-4 sm:px-6 py-10 space-y-12">
  <div class="space-y-3"><span class="text-sm font-semibold text-primary">{{ __('Chính sách đại lý & sỉ') }}</span><h1 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-on-surface">{{ __('Trở thành đại lý Mixiang') }}</h1>
    <p class="text-on-surface-variant">{{ __('Giá sỉ tận xưởng, chiết khấu theo sản lượng, hỗ trợ kỹ thuật và tài liệu bán hàng.') }}</p></div>
  <div class="grid sm:grid-cols-3 gap-4">@foreach ([['Chiết khấu theo sản lượng','Mức chiết khấu, đơn tối thiểu và công nợ do Mixiang cung cấp và cập nhật.'],['Hỗ trợ kỹ thuật','Đào tạo thi công, tài liệu TDS/MSDS cho từng sản phẩm.'],['OEM & xuất khẩu','Gia công nhãn riêng, bao bì theo yêu cầu.']] as [$a,$b])
    <div class="rounded-2xl border border-outline-variant p-5"><p class="font-bold">{{ __($a) }}</p><p class="text-sm text-on-surface-variant mt-1">{{ __($b) }}</p></div>@endforeach</div>
  <section class="space-y-4"><h2 class="font-headline text-headline-md text-on-surface">{{ __('Quy trình 4 bước') }}</h2>
    <ol class="grid sm:grid-cols-4 gap-4">@foreach (['Đăng ký thông tin','Nhân viên gọi tư vấn','Nhận bảng giá đại lý','Đặt hàng & giao hàng'] as $i => $s)<li class="rounded-2xl bg-surface-container-low border border-outline-variant p-5"><span class="w-8 h-8 rounded-full bg-primary text-white text-sm font-bold flex items-center justify-center mb-3">{{ $i+1 }}</span><p class="font-semibold">{{ __($s) }}</p></li>@endforeach</ol></section>
  <section class="bg-white rounded-2xl border border-outline-variant p-6 space-y-4"><h2 class="font-headline text-headline-md text-on-surface">{{ __('Đăng ký làm đại lý') }}</h2>
    <form method="POST" action="{{ route('agent.register') }}" class="space-y-4">@csrf
      <div class="grid md:grid-cols-2 gap-4">
        <label class="block"><span class="text-sm font-semibold">{{ __('Số điện thoại') }} *</span><input name="phone" type="tel" required value="{{ old('phone') }}" class="mt-1 w-full rounded-xl border-outline-variant focus:border-primary focus:ring-primary">@error('phone')<span class="text-sm text-error">{{ $message }}</span>@enderror</label>
        <label class="block"><span class="text-sm font-semibold">{{ __('Họ và tên (không bắt buộc)') }}</span><input name="name" value="{{ old('name') }}" class="mt-1 w-full rounded-xl border-outline-variant focus:border-primary focus:ring-primary"></label>
        <label class="block"><span class="text-sm font-semibold">{{ __('Công ty / cửa hàng (không bắt buộc)') }}</span><input name="company" value="{{ old('company') }}" class="mt-1 w-full rounded-xl border-outline-variant focus:border-primary focus:ring-primary"></label>
        <label class="block"><span class="text-sm font-semibold">{{ __('Khu vực (không bắt buộc)') }}</span><input name="area" value="{{ old('area') }}" class="mt-1 w-full rounded-xl border-outline-variant focus:border-primary focus:ring-primary"></label></div>
      <label class="block"><span class="text-sm font-semibold">{{ __('Ghi chú (không bắt buộc)') }}</span><textarea name="note" rows="2" class="mt-1 w-full rounded-xl border-outline-variant focus:border-primary focus:ring-primary">{{ old('note') }}</textarea></label>
      <button class="min-h-[48px] px-8 rounded-full bg-primary text-white font-semibold hover:bg-primary-hover">{{ __('Gửi đăng ký') }}</button></form></section>
</div>
@endsection
