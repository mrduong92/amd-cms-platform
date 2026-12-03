{{-- Favicon và biểu tượng thiết bị. Ô Cài đặt → Giao diện → Favicon (nếu có) ghi đè bộ biểu tượng mặc định (logo Mixiang). --}}
@php $fav = setting('site_favicon') ? storage_url(setting('site_favicon')) : null; @endphp
@if ($fav)
<link rel="icon" href="{{ $fav }}">
@else
<link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
<link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
<link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}">
@endif
<link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
<link rel="manifest" href="{{ asset('site.webmanifest') }}">
<meta name="theme-color" content="#0F4C81">
