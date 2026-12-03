<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}"><meta name="robots" content="noindex">
  <title>{{ $title ?? __('Đăng nhập') }} — {{ setting('site_name') ?: 'Mixiang' }} CMS</title>
  @include('partials.favicons')
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com/3.4.17"></script>
  <script>tailwind.config={theme:{extend:{fontFamily:{sans:['Inter','system-ui','sans-serif']},colors:{brand:'#0F4C81','brand-dark':'#0A3A64','brand-soft':'#F1F6FA'}}}}</script>
</head>
<body class="font-sans antialiased text-slate-800 min-h-screen bg-gradient-to-br from-brand-dark via-brand to-sky-700 flex items-center justify-center px-4 py-10">
  <div class="w-full max-w-[420px]">
    <a href="{{ url('/') }}" class="flex flex-col items-center gap-3 mb-6 text-white">
      @if (setting('site_logo'))<img src="{{ asset('storage/'.ltrim(setting('site_logo'), '/')) }}" alt="" class="w-16 h-16 rounded-full bg-white object-contain">@else<span class="w-16 h-16 rounded-full bg-white text-brand text-2xl font-extrabold flex items-center justify-center">M</span>@endif
      <span class="text-xl font-extrabold tracking-[0.2em]">{{ strtoupper(setting('site_name') ?: 'Mixiang') }}</span>
    </a>
    <div class="bg-white rounded-2xl shadow-2xl p-7 sm:p-8">{{ $slot }}</div>
    <p class="text-center text-sm text-white/70 mt-5"><a href="{{ url('/') }}" class="hover:text-white">&larr; {{ __('Về trang web') }}</a></p>
  </div>
</body>
</html>
