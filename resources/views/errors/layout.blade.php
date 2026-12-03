{{-- Trang lỗi dùng chung (độc lập, không phụ thuộc database nên lỗi 500 vẫn hiển thị được). Tham số: $code, $title, $message --}}
@php
    try { $hotline = setting('contact_hotline') ?: setting('contact_phone'); $logo = setting('site_logo'); $name = setting('site_name') ?: 'MIXIANG'; }
    catch (\Throwable $e) { $hotline = null; $logo = null; $name = 'MIXIANG'; }
    $tel = $hotline ? preg_replace('/[^0-9+]/', '', $hotline) : null;
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex">
  <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}"><link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
  <title>{{ $code }} — {{ $title }} — {{ $name }}</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com/3.4.17"></script>
  <script>tailwind.config={theme:{extend:{fontFamily:{sans:['Inter','system-ui','sans-serif']},colors:{brand:'#0F4C81','brand-dark':'#0A3A64','brand-soft':'#F1F6FA'}}}}</script>
</head>
<body class="font-sans antialiased bg-brand-soft text-slate-800 min-h-screen flex flex-col">
  <header class="bg-brand-dark text-white">
    <div class="max-w-[1100px] mx-auto px-6 h-16 flex items-center justify-between">
      <a href="{{ url('/') }}" class="flex items-center gap-3">
        @if ($logo)<img src="{{ asset('storage/'.ltrim($logo, '/')) }}" alt="" class="w-9 h-9 rounded-full bg-white object-contain">@else<span class="w-9 h-9 rounded-full bg-white text-brand font-extrabold flex items-center justify-center">M</span>@endif
        <span class="font-extrabold tracking-widest">{{ strtoupper($name) }}</span>
      </a>
      @if ($tel)<a href="tel:{{ $tel }}" class="text-sm font-semibold text-white/90 hover:text-white">{{ __('Hotline') }}: {{ $hotline }}</a>@endif
    </div>
  </header>
  <main class="flex-1 flex items-center justify-center px-6 py-16">
    <div class="max-w-xl w-full text-center">
      <p class="text-[120px] leading-none font-extrabold tracking-[-0.04em] text-brand/15 select-none">{{ $code }}</p>
      <h1 class="-mt-5 text-3xl sm:text-4xl font-extrabold text-brand tracking-[-0.02em]">{{ $title }}</h1>
      <span class="block w-14 h-1 rounded-full bg-sky-300 mx-auto mt-4"></span>
      <p class="mt-5 text-lg text-slate-600">{{ $message }}</p>
      <div class="mt-8 flex flex-wrap items-center justify-center gap-3">
        <a href="{{ url('/') }}" class="inline-flex items-center justify-center min-h-[48px] px-7 rounded-full bg-brand text-white font-semibold shadow-md hover:bg-brand-dark">{{ __('Về trang chủ') }}</a>
        <a href="{{ url('/san-pham') }}" class="inline-flex items-center justify-center min-h-[48px] px-7 rounded-full border border-brand/30 bg-white text-brand font-semibold hover:bg-brand-soft">{{ __('Xem sản phẩm') }}</a>
        @if ($tel)<a href="tel:{{ $tel }}" class="inline-flex items-center justify-center min-h-[48px] px-7 rounded-full border border-brand/30 bg-white text-brand font-semibold hover:bg-brand-soft">{{ __('Gọi hotline') }}</a>@endif
      </div>
    </div>
  </main>
  <footer class="py-6 text-center text-sm text-slate-500">© {{ date('Y') }} {{ setting('company_name') ?? 'Mixiang' }}</footer>
</body>
</html>
