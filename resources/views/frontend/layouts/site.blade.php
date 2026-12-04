<!DOCTYPE html>
<html lang="{{ app()->getLocale() === 'zh' ? 'zh-CN' : app()->getLocale() }}">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  @php
    $seoTitle = trim($__env->yieldContent('title')) ?: (setting('seo_meta_title') ?: setting('site_name', 'Mixiang'));
    $seoDesc = trim($__env->yieldContent('description')) ?: (setting('seo_meta_description') ?: setting('site_description'));
    $seoImg = setting('seo_og_image') ? storage_url(setting('seo_og_image')) : asset('images/mixiang/og-default.jpg');
    // SEO: mỗi ngôn ngữ một URL (?lang=en|zh; tiếng Việt là URL gốc), canonical tự trỏ đúng bản đang xem; bỏ các tham số lọc/tìm kiếm khỏi canonical
    $seoKeep = collect(request()->query())->only(['nhom', 'muc', 'van-de', 'page'])->all();
    $seoBase = url()->current().(parse_url(url()->current(), PHP_URL_PATH) === null ? '/' : '');
    $seoUrl = fn (string $l) => $seoBase.(($qs = http_build_query($seoKeep + ($l === 'vi' ? [] : ['lang' => $l]))) ? '?'.$qs : '');
    $seoNoindex = $__env->hasSection('noindex') || request()->filled('q');
  @endphp
  <title>{{ $seoTitle }} — {{ setting('company_name', 'Mixiang') }}</title>
  <meta name="description" content="{{ $seoDesc }}">
  @if (setting('seo_meta_keywords'))<meta name="keywords" content="{{ setting('seo_meta_keywords') }}">@endif
  <meta property="og:type" content="website"><meta property="og:site_name" content="{{ setting('site_name', 'Mixiang') }}">
  <meta property="og:title" content="{{ $seoTitle }}"><meta property="og:description" content="{{ $seoDesc }}"><meta property="og:image" content="{{ $seoImg }}"><meta property="og:url" content="{{ $seoUrl(app()->getLocale()) }}">
  <meta name="twitter:card" content="summary_large_image">
  <link rel="canonical" href="{{ $seoUrl(app()->getLocale()) }}">
  @foreach (['vi' => 'vi', 'en' => 'en', 'zh' => 'zh-CN'] as $hl => $hc)<link rel="alternate" hreflang="{{ $hc }}" href="{{ $seoUrl($hl) }}">@endforeach
  <link rel="alternate" hreflang="x-default" href="{{ $seoUrl('vi') }}">
  <meta property="og:locale" content="{{ ['vi' => 'vi_VN', 'en' => 'en_US', 'zh' => 'zh_CN'][app()->getLocale()] ?? 'vi_VN' }}">
  @if ($seoNoindex)<meta name="robots" content="noindex, follow">@endif
  <script type="application/ld+json">{!! json_encode(['@context' => 'https://schema.org', '@graph' => [
    ['@type' => 'Organization', '@id' => url('/').'#org', 'name' => setting('company_name') ?: setting('site_name'), 'url' => url('/'), 'logo' => setting('site_logo') ? storage_url(setting('site_logo')) : asset('images/mixiang/logo.png'),
      'telephone' => setting('contact_hotline') ?: setting('contact_phone'), 'email' => setting('contact_email'),
      'address' => ['@type' => 'PostalAddress', 'streetAddress' => setting('contact_warehouse_address') ?: setting('contact_address'), 'addressCountry' => 'VN'],
      'sameAs' => array_values(array_filter([setting('social_facebook'), setting('social_youtube'), setting('social_tiktok')]))],
    ['@type' => 'WebSite', '@id' => url('/').'#site', 'url' => url('/'), 'name' => setting('site_name'), 'inLanguage' => ['vi', 'en', 'zh-CN'],
      'potentialAction' => ['@type' => 'SearchAction', 'target' => url('/san-pham').'?q={search_term_string}', 'query-input' => 'required name=search_term_string']],
  ]], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
  @include('partials.favicons')
  @if (setting('google_site_verification'))<meta name="google-site-verification" content="{{ setting('google_site_verification') }}">@endif
  @php
    $ga4 = preg_match('/^G-[A-Z0-9]{4,14}$/', (string) setting('ga4_id')) ? setting('ga4_id') : null;
    $gads = preg_match('/^AW-\d{6,14}$/', (string) setting('google_ads_id')) ? setting('google_ads_id') : null;
    $gtm = preg_match('/^GTM-[A-Z0-9]{4,10}$/', (string) setting('gtm_id')) ? setting('gtm_id') : null;
    $ttq = preg_match('/^[A-Z0-9]{10,30}$/', (string) setting('tiktok_pixel_id')) ? setting('tiktok_pixel_id') : null;
    $clarity = preg_match('/^[a-z0-9]{8,12}$/', (string) setting('clarity_id')) ? setting('clarity_id') : null;
    $adsLabel = preg_match('/^[A-Za-z0-9_\-]{6,40}$/', (string) setting('google_ads_lead_label')) ? setting('google_ads_lead_label') : null;
  @endphp
  @if ($gtm)
  <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer',@json($gtm));</script>
  @endif
  @if ($ga4 || $gads)
  <script async src="https://www.googletagmanager.com/gtag/js?id={{ $ga4 ?: $gads }}"></script>
  <script>window.dataLayer = window.dataLayer || []; function gtag(){dataLayer.push(arguments);} gtag('js', new Date());@if ($ga4) gtag('config', @json($ga4));@endif @if ($gads) gtag('config', @json($gads));@endif</script>
  @endif
  @if ($clarity)
  <script>(function(c,l,a,r,i,t,y){c[a]=c[a]||function(){(c[a].q=c[a].q||[]).push(arguments)};t=l.createElement(r);t.async=1;t.src="https://www.clarity.ms/tag/"+i;y=l.getElementsByTagName(r)[0];y.parentNode.insertBefore(t,y);})(window,document,"clarity","script",@json($clarity));</script>
  @endif
  @if ($ttq)
  <script>!function (w, d, t) {w.TiktokAnalyticsObject=t;var ttq=w[t]=w[t]||[];ttq.methods=["page","track","identify","instances","debug","on","off","once","ready","alias","group","enableCookie","disableCookie"],ttq.setAndDefer=function(t,e){t[e]=function(){t.push([e].concat(Array.prototype.slice.call(arguments,0)))}};for(var i=0;i<ttq.methods.length;i++)ttq.setAndDefer(ttq,ttq.methods[i]);ttq.instance=function(t){for(var e=ttq._i[t]||[],n=0;n<ttq.methods.length;n++)ttq.setAndDefer(e,ttq.methods[n]);return e},ttq.load=function(e,n){var i="https://analytics.tiktok.com/i18n/pixel/events.js";ttq._i=ttq._i||{},ttq._i[e]=[],ttq._i[e]._u=i,ttq._t=ttq._t||{},ttq._t[e]=+new Date,ttq._o=ttq._o||{},ttq._o[e]=n||{};var o=document.createElement("script");o.type="text/javascript",o.async=!0,o.src=i+"?sdkid="+e+"&lib="+t;var a=document.getElementsByTagName("script")[0];a.parentNode.insertBefore(o,a)};ttq.load(@json($ttq));ttq.page();}(window, document, 'ttq');</script>
  @endif
  @if (preg_match('/^\d{6,20}$/', (string) setting('fb_pixel_id')))
  <script>!function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,document,'script','https://connect.facebook.net/en_US/fbevents.js');fbq('init', @json(setting('fb_pixel_id'))); fbq('track', 'PageView');</script>
  @endif
  {!! setting('custom_head_code') !!}
  @if (request()->query('cdn') === '1' && app()->isLocal())
  {{-- chỉ để so sánh khi phát triển: bản Tailwind CDN --}}
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <script id="tailwind-config">/** @type {import('tailwindcss').Config} */
globalThis.tailwind = globalThis.tailwind || {};
globalThis.tailwind.config = {
  darkMode: 'class',
  theme: {
    extend: {
      colors: {
        'brand': '#0F4C81',
        'brand-dark': '#0A3A64',
        'brand-soft': '#F4F8FB',
        'primary': '#1261A6',
        'on-primary': '#FFFFFF',
        'primary-hover': '#126DA6',
        'primary-container': '#D5E7F2',
        'on-primary-container': '#0E1116',
        'secondary': '#2A95BF',
        'on-secondary': '#242424',
        'accent-light': '#73C6D9',
        'surface': '#FFFFFF',
        'on-surface': '#0E1116',
        'surface-container-low': '#F1F6FA',
        'surface-container': '#D5E7F2',
        'on-surface-variant': '#5B6670',
        'outline': '#8C9198',
        'outline-variant': '#D5E7F2',
        'success': '#1B7A4B',
        'on-success': '#FFFFFF',
        'error': '#BA1A1A',
        'on-error': '#FFFFFF',
      },
      borderRadius: {
        'sm': '8px',
        'DEFAULT': '12px',
        'md': '16px',
        'lg': '20px',
        'xl': '24px',
        '2xl': '28px',
        'full': '9999px',
      },
      spacing: {
        'gutter-xs': '4px',
        'gutter-sm': '8px',
        'gutter-md': '16px',
        'gutter-lg': '24px',
        'gutter-xl': '32px',
        'section-sm': '48px',
        'section': '80px',
        'page-margin': '24px',
      },
      fontFamily: {
        'display': ['Inter', '"Noto Sans SC"', 'system-ui', 'sans-serif'],
        'headline': ['Inter', '"Noto Sans SC"', 'system-ui', 'sans-serif'],
        'title': ['Inter', '"Noto Sans SC"', 'system-ui', 'sans-serif'],
        'body': ['Inter', '"Noto Sans SC"', 'system-ui', 'sans-serif'],
        'label': ['Inter', '"Noto Sans SC"', 'system-ui', 'sans-serif'],
      },
      fontSize: {
        'display-lg': ['50.4px', { lineHeight: '56.4px', letterSpacing: '-0.025em', fontWeight: '800' }],
        'display-lg-mobile': ['32px', { lineHeight: '38px', letterSpacing: '-0.02em', fontWeight: '800' }],
        'headline-lg': ['38.4px', { lineHeight: '46px', letterSpacing: '-0.02em', fontWeight: '800' }],
        'headline-lg-mobile': ['28px', { lineHeight: '34px', letterSpacing: '-0.02em', fontWeight: '800' }],
        'headline-md': ['20.8px', { lineHeight: '27px', letterSpacing: '-0.015em', fontWeight: '800' }],
        'title-md': ['18px', { lineHeight: '24px', letterSpacing: '-0.02em', fontWeight: '700' }],
        'body-lg': ['18px', { lineHeight: '28px', fontWeight: '400' }],
        'body-md': ['16px', { lineHeight: '24px', fontWeight: '400' }],
        'label-lg': ['15px', { lineHeight: '20px', fontWeight: '600' }],
        'label-md': ['14px', { lineHeight: '20px', fontWeight: '600' }],
        'label-sm': ['12px', { lineHeight: '16px', fontWeight: '600' }],
      },
      transitionDuration: {
        'state-change': '150ms',
      },
      transitionDelay: {
        'state-change': '0ms',
      },
      transitionTimingFunction: {
        'state-change': 'ease-out',
      },
    },
  },
};
if (typeof module !== 'undefined') module.exports = globalThis.tailwind.config;
</script>
  @endif
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Noto+Sans+SC:wght@400;500;700&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
  <style>
    .material-symbols-outlined, .material-symbols-rounded, .material-symbols-sharp, .material-icons {
      display: inline-block;
      width: 1em;
      height: 1em;
      line-height: 1 !important;
      box-sizing: content-box;
      overflow: hidden;
      white-space: nowrap;
      direction: ltr;
      vertical-align: middle;
    }
  </style>
<style id="so-style">
  .sr-only{position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0 0 0 0);white-space:nowrap}
  .so-sec{--so-acc:#1261A6;--so-ink:#0E1116;--so-size:300px;position:relative;width:100%;height:clamp(640px,92vh,860px);overflow:hidden;background:#fff;color:var(--so-ink);isolation:isolate}
  .so-rings{position:absolute;inset:0;pointer-events:none}
  .so-ring{position:absolute;left:0;top:0;border-radius:50%;pointer-events:none;border:1px solid rgba(14,17,22,.13)}
  .so-ring-in{border-style:dashed;border-color:rgba(14,17,22,.09)}
  .so-stage{position:absolute;inset:0;z-index:1;touch-action:pan-y;cursor:grab;user-select:none;-webkit-user-select:none}
  .so-stage.so-dragging{cursor:grabbing}
  .so-shoe{position:absolute;left:0;top:0;width:var(--so-size);padding:0;margin:0;border:0;background:none;color:inherit;cursor:pointer;transform-origin:50% 62%;will-change:transform,opacity;visibility:hidden}
  .so-ready .so-shoe{visibility:visible}
  .so-img{display:block;width:100%;height:auto;max-width:none;pointer-events:none;-webkit-user-drag:none;mix-blend-mode:multiply;filter:drop-shadow(0 28px 22px rgba(14,17,22,.16))}
  .so-shoe:focus-visible{outline:2px solid var(--so-acc);outline-offset:6px;border-radius:8px}
  .so-ui{position:absolute;inset:0;z-index:5;pointer-events:none;display:flex;flex-direction:column;justify-content:space-between;padding:112px 64px 48px}
  .so-info{pointer-events:auto;align-self:flex-start;max-width:460px;display:flex;flex-direction:column;gap:10px}
  .so-meta{display:flex;align-items:center;gap:12px;min-height:16px;font-size:12px;font-weight:600;letter-spacing:1.6px;text-transform:uppercase;color:var(--so-ink);opacity:.75;font-variant-numeric:tabular-nums}
  .so-meta-line{width:40px;height:1px;background:currentColor;opacity:.6}
  .so-name{margin:0;font-size:44px;line-height:1.08;font-weight:800;letter-spacing:-.02em;text-transform:uppercase;text-wrap:balance}
  .so-spec{font-size:19px;font-weight:600;font-variant-numeric:tabular-nums}
  .so-view{align-self:flex-start;display:inline-flex;align-items:center;gap:8px;margin-top:4px;font-size:13px;font-weight:600;letter-spacing:.3px;color:var(--so-ink);text-decoration:none;padding-bottom:3px;border-bottom:1px solid currentColor}
  .so-view svg{width:14px;height:10px;transition:transform .3s cubic-bezier(.2,.8,.3,1)}
  .so-view:hover svg{transform:translateX(4px)}
  .so-name,.so-spec,.so-meta{transition:opacity .3s ease,transform .4s cubic-bezier(.2,.8,.3,1)}
  .so-info.so-swap .so-name,.so-info.so-swap .so-spec,.so-info.so-swap .so-meta{opacity:0;transform:translateY(8px)}
  .so-bottom{display:grid;grid-template-columns:minmax(0,1fr) auto minmax(0,1fr);align-items:end;gap:24px}
  .so-wheel-wrap{grid-column:2;pointer-events:auto;display:flex;flex-direction:column;align-items:center;gap:10px}
  .so-buy{grid-column:3;justify-self:end;pointer-events:auto;width:min(360px,100%);display:flex;flex-direction:column;align-items:stretch;gap:12px}
  .so-buy-label{font-size:11px;font-weight:600;letter-spacing:1.6px;text-transform:uppercase;opacity:.75;text-align:right}
  .so-wheel{--r1:#3a3a3a;--r2:#9a9a9a;--r3:#e2e2e2;--r4:#fafafa;--r5:#b4b4b4;--r6:#444;position:relative;width:320px;max-width:100%;height:28px;border-radius:14px;background:rgba(14,17,22,.05);box-shadow:inset 0 0 0 1px rgba(14,17,22,.14);cursor:grab;touch-action:none;outline:none}
  .so-wheel::before{content:'';position:absolute;inset:-14px -8px}
  .so-wheel:active{cursor:grabbing}
  .so-wheel:focus-visible{box-shadow:inset 0 0 0 1px var(--so-acc),0 0 0 3px rgba(18,97,166,.25)}
  .so-roller{position:absolute;left:5px;right:5px;top:5px;bottom:5px;border-radius:9px;overflow:hidden;background:linear-gradient(180deg,var(--r1) 0%,var(--r2) 20%,var(--r3) 40%,var(--r4) 50%,var(--r5) 72%,var(--r6) 100%)}
  .so-ridges{position:absolute;inset:0}
  .so-ridges i{position:absolute;top:0;bottom:0;left:0;width:2px;background:linear-gradient(180deg,rgba(0,0,0,.55),rgba(0,0,0,.2) 50%,rgba(0,0,0,.6));will-change:transform,opacity}
  .so-roller-shade{position:absolute;inset:0;background:linear-gradient(90deg,rgba(0,0,0,.7) 0%,rgba(0,0,0,0) 20%,rgba(255,255,255,.05) 50%,rgba(0,0,0,0) 80%,rgba(0,0,0,.7) 100%)}
  .so-roller-gloss{position:absolute;left:0;right:0;top:42%;height:1px;background:rgba(255,255,255,.6)}
  .so-notch{position:absolute;left:50%;top:-9px;width:4px;height:4px;margin-left:-2px;border-radius:50%;background:var(--so-acc)}
  .so-wheel-labels{display:flex;justify-content:space-between;width:320px;max-width:100%;font-size:9px;font-weight:600;letter-spacing:1.6px;text-transform:uppercase;opacity:.6;font-variant-numeric:tabular-nums}
  .so-sizes{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:8px;width:100%}
  .so-size{height:48px;padding:0 6px;border-radius:4px;border:1px solid rgba(14,17,22,.18);background:rgba(255,255,255,.55);color:var(--so-ink);font:inherit;font-size:14px;font-weight:600;cursor:pointer;-webkit-backdrop-filter:blur(6px);backdrop-filter:blur(6px);transition:background .2s,color .2s,border-color .2s,transform .15s}
  .so-size:hover{border-color:var(--so-ink)}
  .so-size:active{transform:scale(.96)}
  .so-size:focus-visible{outline:2px solid var(--so-acc);outline-offset:2px}
  .so-size.so-on{background:var(--so-ink);color:#fff;border-color:var(--so-ink)}
  .so-size.so-wide{grid-column:1/-1}
  @media (max-width:1023px){.so-ui{padding:104px 32px 40px}.so-name{font-size:38px}}
  @media (max-width:749.98px){
    .so-sec{height:clamp(640px,96svh,760px);--so-size:190px}
    .so-ui{padding:92px 20px 28px}
    .so-name{font-size:28px}
    .so-spec{font-size:16px}
    .so-bottom{grid-template-columns:minmax(0,1fr);gap:16px}
    .so-buy{grid-column:1;grid-row:1;width:min(300px,100%);justify-self:end}
    .so-buy-label{display:none}
    .so-wheel-wrap{grid-column:1;grid-row:2}
    .so-wheel,.so-wheel-labels{width:min(320px,72%)}
    .so-size{height:44px}
    .so-rings{-webkit-mask-image:linear-gradient(to bottom,#000 calc(var(--so-fy,100%) - 120px),transparent calc(var(--so-fy,100%) - 12px));mask-image:linear-gradient(to bottom,#000 calc(var(--so-fy,100%) - 120px),transparent calc(var(--so-fy,100%) - 12px))}
  }
</style>
  <style id="mx-style">
    /* Nút gọi nổi: vòng sóng nháy + chuông rung */
    /* Hero: ảnh tròn xoay chậm như chiếc đĩa, quầng sáng "thở", đốm sáng bay lên */
    .hero-spin { animation: hero-spin 60s linear infinite; }
    .hero-float { animation: hero-float 7s ease-in-out infinite; }
    @keyframes hero-float { 0%, 100% { transform: translateY(0) rotate(-1deg); } 50% { transform: translateY(-8px) rotate(1deg); } }
    .hero-glow { background: radial-gradient(closest-side, rgb(255 255 255 / .28), rgb(255 255 255 / 0) 72%); animation: hero-breathe 6s ease-in-out infinite alternate; }
    .hero-spark { position: absolute; bottom: 8%; width: 4px; height: 4px; border-radius: 9999px; background: #fff; opacity: 0; animation: hero-rise 5.5s linear infinite; }
    @keyframes hero-spin { to { transform: rotate(360deg); } }
    @keyframes hero-breathe { from { transform: scale(.92); opacity: .7; } to { transform: scale(1.06); opacity: 1; } }
    @keyframes hero-rise { 0% { transform: translate3d(0,0,0) scale(1); opacity: 0; } 15% { opacity: 1; } 100% { transform: translate3d(var(--dx,0),-240px,0) scale(.3); opacity: 0; } }
    @media (prefers-reduced-motion: reduce) { .hero-spin, .hero-float, .hero-glow, .hero-spark { animation: none; } }
    /* Thẻ sản phẩm: nâng lên, ảnh phóng nhẹ, vệt sáng chạy theo con trỏ */
    .mx-card { position: relative; transition: transform .6s cubic-bezier(.2,.8,.2,1), box-shadow .5s, border-color .3s; }
    .mx-card .mx-img { position: relative; overflow: hidden; height: 232px; }
    .mx-card .mx-img img { transition: transform .6s cubic-bezier(.2,.8,.2,1); }
    .mx-glare { position: absolute; inset: 0; z-index: 2; pointer-events: none; opacity: 0; transition: opacity .4s;
      background: radial-gradient(260px at var(--gx,50%) var(--gy,30%), rgba(255,255,255,.7), rgba(255,255,255,0) 62%); }
    @media (hover: hover) {
      .mx-card:hover { transform: translateY(-8px); border-color: rgb(15 76 129 / .35); box-shadow: 0 0 0 1px rgb(15 76 129 / .08), 0 30px 50px -30px rgb(15 76 129 / .45); }
      .mx-card:hover .mx-img img { transform: scale(1.06); }
      .mx-card:hover .mx-glare { opacity: 1; }
    }
    @media (prefers-reduced-motion: reduce) { .mx-card, .mx-card .mx-img img { transition: none; } .mx-card:hover { transform: none; } .mx-card:hover .mx-img img { transform: none; } }
    .mx-call { position: relative; isolation: isolate; }
    .mx-call::before, .mx-call::after {
      content: ''; position: absolute; inset: 0; border-radius: 9999px; background: #1261A6; z-index: -1;
      animation: mx-pulse 1.8s ease-out infinite;
    }
    .mx-call::after { animation-delay: .9s; }
    .mx-call .mx-ring { animation: mx-ring 1.8s ease-in-out infinite; transform-origin: 50% 50%; }
    @keyframes mx-pulse { 0% { transform: scale(1); opacity: .55; } 100% { transform: scale(1.9); opacity: 0; } }
    @keyframes mx-ring {
      0%, 50%, 100% { transform: rotate(0); }
      5%, 15%, 25% { transform: rotate(-16deg); }
      10%, 20%, 30% { transform: rotate(16deg); }
    }
    .mx-blink { animation: mx-blink 1.2s steps(2, start) infinite; }
    @keyframes mx-blink { to { visibility: hidden; } }
    @media (prefers-reduced-motion: reduce) {
      .mx-call::before, .mx-call::after, .mx-call .mx-ring, .mx-blink { animation: none; }
    }
    [hidden] { display: none !important; }
    .mx-qty input::-webkit-outer-spin-button, .mx-qty input::-webkit-inner-spin-button { -webkit-appearance: none; margin: 0; }
    .mx-qty input { -moz-appearance: textfield; }
  </style>
  <style>
    .hero-pattern{background-color:#0F4C81;background-image:radial-gradient(circle at 88% 15%,rgba(115,198,217,.28),transparent 42%),radial-gradient(circle at 8% 95%,rgba(255,255,255,.07),transparent 38%),repeating-radial-gradient(circle at 50% 135%,rgba(255,255,255,.05) 0 2px,transparent 2px 30px)}
    .hero-hl{text-decoration:underline;text-decoration-thickness:3px;text-underline-offset:10px;text-decoration-color:rgba(255,255,255,.75)}
    @media (min-width:768px){.process-line{grid-template-columns:repeat(var(--n,5),minmax(0,1fr))}}
    .process-line::before{content:'';position:absolute;left:8%;right:8%;top:34px;height:2px;background:rgba(255,255,255,.35)}
    .faq-item summary{list-style:none}.faq-item summary::-webkit-details-marker{display:none}
    .faq-item[open] .faq-ico:before{content:'remove'}.faq-ico:before{content:'add'}
    .prose-mx h2{font-size:1.5rem;font-weight:800;margin:1.6rem 0 .6rem}.prose-mx h3{font-size:1.15rem;font-weight:700;margin:1.2rem 0 .4rem}
    .prose-mx p{margin:.7rem 0;line-height:1.8;color:#34404a}.prose-mx ul{list-style:disc;padding-left:1.4rem}
    .prose-mx ol{list-style:decimal;padding-left:1.4rem;margin:.7rem 0}.prose-mx li{margin:.25rem 0;line-height:1.75}.prose-mx a{color:#1261A6;text-decoration:underline}
    .prose-mx img{max-width:100%;height:auto;border-radius:12px;margin:1rem 0}.prose-mx blockquote{border-left:4px solid #D5E7F2;background:#F1F6FA;padding:.6rem 1rem;margin:1rem 0;border-radius:8px}
    .prose-mx table{border-collapse:collapse;width:100%;margin:1rem 0}.prose-mx td,.prose-mx th{border:1px solid #D5E7F2;padding:.5rem .75rem;text-align:left}.prose-mx th{background:#F1F6FA}
  </style>
@php
  $h = request()->routeIs('home') ? '' : route('home');
  $zaloNo = preg_replace('/\D/', '', setting('contact_zalo_phone') ?: setting('contact_hotline', '0393265582'));
  if (trim((string) setting('social_zalo_oa_id')) !== '') { $zaloNo = trim(setting('social_zalo_oa_id')); }
@endphp
  <script id="mx-core">
    (function () {
      window.MX_GROUPS = {!! $mxCategories->map(fn ($c) => ['id' => $c['slug'], 'name' => $c['name']])->values()->toJson(JSON_UNESCAPED_UNICODE) !!};
      window.MX_PRODUCTS = {!! $mxProducts->toJson(JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES) !!};
      window.T = function (s) { return s; };
      window.MX_HOME = @json($h);
      window.MX_ZALO = @json($zaloNo);
      window.MX_T = { added: @json(__('Đã thêm :n vào báo giá')) };
      window.mxProduct = function (id) {
        for (var i = 0; i < MX_PRODUCTS.length; i++) if (MX_PRODUCTS[i].id === id) return MX_PRODUCTS[i];
        return null;
      };
      window.mxEsc = function (s) {
        return String(s).replace(/[&<>"']/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]; });
      };

      // Danh sách báo giá: [{id, size, qty}] — lưu trong trình duyệt (nếu được phép)
      var KEY = 'mx-quote-v1', items = [], subs = [];
      try { items = JSON.parse(localStorage.getItem(KEY) || '[]') || []; } catch (e) { items = []; }
      items = items.filter(function (x) { var p = x && mxProduct(x.id); return p && p.sizes.indexOf(x.size) > -1 && x.qty > 0; });
      function save() {
        try { localStorage.setItem(KEY, JSON.stringify(items)); } catch (e) {}
        subs.forEach(function (f) { f(items); });
      }
      function clampQty(q) { q = Math.round(+q || 1); return q < 1 ? 1 : (q > 99999 ? 99999 : q); }
      window.MXQ = {
        get: function () { return items.slice(); },
        lines: function () { return items.length; },
        add: function (id, size, qty) {
          var p = mxProduct(id); if (!p) return null;
          if (p.sizes.indexOf(size) < 0) size = p.sizes[0];
          qty = clampQty(qty);
          for (var i = 0; i < items.length; i++) {
            if (items[i].id === id && items[i].size === size) { items[i].qty = clampQty(items[i].qty + qty); save(); return p; }
          }
          items.push({ id: id, size: size, qty: qty }); save(); return p;
        },
        setQty: function (i, q) { if (items[i]) { items[i].qty = clampQty(q); save(); } },
        setSize: function (i, s) {
          var it = items[i]; if (!it) return;
          for (var k = 0; k < items.length; k++) {
            if (k !== i && items[k].id === it.id && items[k].size === s) { items[k].qty = clampQty(items[k].qty + it.qty); items.splice(i, 1); save(); return; }
          }
          it.size = s; save();
        },
        remove: function (i) { items.splice(i, 1); save(); },
        clear: function () { items = []; save(); },
        on: function (f) { subs.push(f); f(items); },
        text: function () {
          return items.map(function (x, i) { return (i + 1) + '. ' + mxProduct(x.id).name + ' — ' + x.size + ' × ' + x.qty; }).join('\n');
        }
      };
    })();

    window.mxEmailOk = function (v) { return /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(String(v).trim()); };
    window.mxPhoneOk = function (v) { v = String(v).replace(/[\s.\-()]/g, ''); return /^(0|\+?84)(3|5|7|8|9)\d{8}$/.test(v) || /^\+?\d{8,15}$/.test(v); };
    // URL nhận dữ liệu form (Google Apps Script / API của Mixiang). Để trống = chỉ ghi ra console.
    window.MX_ENDPOINT = @json(route('lead'));
    // CAPTCHA (Cloudflare Turnstile / Google reCAPTCHA v3): chạy ẩn, chỉ bật khi đã cấu hình ở Cài đặt → Chống spam
    window.MX_CAPTCHA = @json(\App\Support\Captcha::config());
    (function () {
      var C = window.MX_CAPTCHA; if (!C) return;
      var s = document.createElement('script'); s.async = true; s.defer = true;
      s.src = C.provider === 'turnstile' ? 'https://challenges.cloudflare.com/turnstile/v0/api.js?render=explicit' : 'https://www.google.com/recaptcha/api.js?render=' + encodeURIComponent(C.site_key);
      document.head.appendChild(s);
    })();
    window.mxCaptcha = function () {
      var C = window.MX_CAPTCHA; if (!C) return Promise.resolve('');
      return new Promise(function (resolve) {
        var done = false, tries = 0, fin = function (t) { if (!done) { done = true; resolve(t || ''); } };
        setTimeout(function () { fin(''); }, 12000);
        (function go() {
          if (C.provider === 'turnstile') {
            if (!window.turnstile) { if (++tries < 50) return setTimeout(go, 200); return fin(''); }
            var box = document.getElementById('mx-cf');
            if (!box) { box = document.createElement('div'); box.id = 'mx-cf'; box.style.cssText = 'position:fixed;left:12px;bottom:12px;z-index:70'; document.body.appendChild(box); }
            box.innerHTML = '';
            turnstile.render(box, { sitekey: C.site_key, appearance: 'interaction-only', callback: fin, 'error-callback': function () { fin(''); } });
          } else {
            if (!window.grecaptcha || !grecaptcha.execute) { if (++tries < 50) return setTimeout(go, 200); return fin(''); }
            grecaptcha.ready(function () { grecaptcha.execute(C.site_key, { action: 'lead' }).then(fin, function () { fin(''); }); });
          }
        })();
      });
    };
    // ---- Nguồn khách (tracking): lưu lần đầu và lần gần nhất đến website (UTM, gclid/fbclid, trang giới thiệu) trong trình duyệt, gửi kèm khi khách để lại số
    (function () {
      var KEY = 'mx_src', P = ['utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content', 'gclid', 'fbclid', 'ttclid', 'zarsrc'];
      try {
        var q = new URLSearchParams(location.search), touch = { landing: location.origin + location.pathname, at: new Date().toISOString() }, hasParam = false;
        P.forEach(function (k) { var v = q.get(k); if (v) { touch[k] = v.slice(0, 200); hasParam = true; } });
        var ref = ''; try { ref = document.referrer && new URL(document.referrer).host !== location.host ? document.referrer.slice(0, 300) : ''; } catch (e) {}
        if (ref) touch.referrer = ref;
        var st = JSON.parse(localStorage.getItem(KEY) || 'null') || {};
        if (!st.first) st.first = touch;
        if (hasParam || ref || !st.last) st.last = touch;   // chỉ ghi đè "lần gần nhất" khi có UTM hoặc đến từ trang ngoài
        localStorage.setItem(KEY, JSON.stringify(st));
      } catch (e) {}
    })();
    window.mxTracking = function () { try { var st = JSON.parse(localStorage.getItem('mx_src') || 'null') || {}; st.page = location.href.slice(0, 300); return st; } catch (e) { return { page: location.href }; } };
    // Sự kiện chuyển đổi khi khách gửi yêu cầu thành công: GA4 / GTM / Google Ads / Facebook / TikTok (chỉ kích hoạt cái nào đã cấu hình)
    window.MX_ADS = @json(['id' => $gads ?? null, 'label' => $adsLabel ?? null]);
    window.mxTrackLead = function (kind) {
      try {
        var p = { form_type: kind || 'bao-gia', value: 1, currency: 'VND' };
        (window.dataLayer = window.dataLayer || []).push({ event: 'generate_lead', form_type: p.form_type });
        if (window.gtag) { gtag('event', 'generate_lead', p); if (MX_ADS.id && MX_ADS.label) gtag('event', 'conversion', { send_to: MX_ADS.id + '/' + MX_ADS.label }); }
        if (window.fbq) fbq('track', 'Lead');
        if (window.ttq) ttq.track('SubmitForm');
      } catch (e) {}
    };
    window.mxSend = function (data) {
      data.page = location.href; data.tracking = window.mxTracking(); data.time = new Date().toISOString();
      return mxCaptcha().then(function (tok) {
        if (tok) data.captcha_token = tok;
        return fetch(MX_ENDPOINT, { method: 'POST', headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content }, body: JSON.stringify(data) });
      }).then(function (r) {
        if (r && r.ok && data.type) mxTrackLead(data.type);
        if (r && r.status === 422) r.json().then(function (j) { if (window.mxToast) mxToast(j.message || @json(__('Chưa gửi được yêu cầu. Vui lòng thử lại.')), true); }).catch(function () {});
        return r;
      }).catch(function () { if (window.mxToast) mxToast(@json(__('Chưa gửi được yêu cầu. Vui lòng thử lại.')), true); });
    };

    // Nhận báo giá: thêm sản phẩm (quy cách đang chọn, SL 1) rồi mở danh sách để nhập số điện thoại / chỉnh số lượng
    function mxQuoteNow(btn) {
      var p = MXQ.add(btn.getAttribute('data-id'), btn.getAttribute('data-size'), 1);
      if (!p) return;
      mxOpenQuote();
    }
    document.addEventListener('pointermove', function (e) {
      var c = e.target.closest && e.target.closest('.mx-card'); if (!c) return;
      var r = c.getBoundingClientRect(); c.style.setProperty('--gx', (e.clientX - r.left) + 'px'); c.style.setProperty('--gy', (e.clientY - r.top) + 'px');
    }, { passive: true });

    // Nút "Thêm vào báo giá" dùng chung: data-id, data-size (tuỳ chọn), data-qty (tuỳ chọn)
  
    function addToQuote(btn) {
      var p = MXQ.add(btn.getAttribute('data-id'), btn.getAttribute('data-size'), btn.getAttribute('data-qty') || 1);
      if (!p) return;
      if (window.mxToast) mxToast(p.name);
      var icon = btn.querySelector('.material-symbols-outlined');
      if (icon) icon.textContent = 'check';
      btn.classList.add('bg-success');
      clearTimeout(btn._mxT);
      btn._mxT = setTimeout(function () { if (icon) icon.textContent = 'add'; btn.classList.remove('bg-success'); }, 1400);
    }


  </script>
  @stack('head')
  @unless (request()->query('cdn') === '1' && app()->isLocal())
  {{-- Tailwind đã build sẵn; đặt SAU các khối <style> riêng để utility luôn thắng (giống bản CDN) --}}
  <link rel="stylesheet" href="{{ asset('css/site.css') }}?v={{ @filemtime(public_path('css/site.css')) }}">
  @endunless
</head>
<body class="bg-surface text-on-surface font-body antialiased">
@if ($gtm)<noscript><iframe src="https://www.googletagmanager.com/ns.html?id={{ $gtm }}" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>@endif
<div class="min-h-screen flex flex-col">
    <!-- Tầng 1: thanh thông tin -->
    <div class="bg-brand-dark text-white">
      <div class="max-w-[1440px] mx-auto px-page-margin py-1.5 flex flex-wrap md:flex-nowrap items-center justify-between gap-x-4 gap-y-1 text-[13px]">
        <p class="order-2 md:order-none w-full md:w-auto text-center md:text-left truncate text-[12px] md:text-[13px] text-white/85">{!! hl(ct('top.msg'), 'font-bold text-white') !!}</p>
        <div class="order-1 md:order-none w-full md:w-auto flex items-center justify-between md:justify-end gap-2 sm:gap-3 md:ml-auto">
          <a href="tel:{{ hotline_tel() }}" class="inline-flex items-center gap-1.5 text-white/90 hover:text-white"><span class="material-symbols-outlined text-[16px]" aria-hidden="true">call</span><span class="tabular-nums whitespace-nowrap"><span class="hidden md:inline">{{ __('Hotline') }}: </span><b>{{ setting('contact_hotline') ?: setting('contact_phone') }}</b></span></a>
          @if (!empty($mxCatalog))<a href="{{ $mxCatalog }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 min-h-[30px] px-3 rounded-full border border-white/25 bg-white/10 hover:bg-white/20 font-label text-label-md"><span class="material-symbols-outlined text-[16px]" aria-hidden="true">download</span>Catalogue</a>@endif
          <!-- Language select (dropdown) -->
          <div class="relative" id="lang-box">
            <button type="button" id="lang-btn" aria-haspopup="listbox" aria-expanded="false" aria-label="Chọn ngôn ngữ" class="inline-flex items-center gap-1.5 min-h-[30px] pl-2 pr-1.5 rounded-full border border-white/25 bg-white/10 font-label text-label-md text-white hover:bg-white/20">
              <span id="lang-flag" class="inline-flex">@switch(app()->getLocale())@case('en')<svg class="w-5 h-5 rounded-full shrink-0" viewBox="0 0 24 24" aria-hidden="true"><clipPath id="uk-clip"><circle cx="12" cy="12" r="12"></circle></clipPath><g clip-path="url(#uk-clip)"><rect width="24" height="24" fill="#012169"></rect><path d="M0,0 L24,24 M24,0 L0,24" stroke="#FFFFFF" stroke-width="4"></path><path d="M0,0 L24,24 M24,0 L0,24" stroke="#C8102E" stroke-width="2"></path><path d="M12,0 V24 M0,12 H24" stroke="#FFFFFF" stroke-width="6"></path><path d="M12,0 V24 M0,12 H24" stroke="#C8102E" stroke-width="3.5"></path></g></svg>@break @case('zh')<svg class="w-5 h-5 rounded-full shrink-0" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="12" fill="#DE2910"></circle><polygon points="7,5.5 7.9,8.2 10.7,8.2 8.4,9.8 9.3,12.5 7,10.8 4.7,12.5 5.6,9.8 3.3,8.2 6.1,8.2" fill="#FFDE00"></polygon></svg>@break @default <svg class="w-5 h-5 rounded-full shrink-0" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="12" fill="#DA251D"></circle><polygon points="12,5 13.8,10.5 19.6,10.5 14.9,13.9 16.7,19.4 12,16 7.3,19.4 9.1,13.9 4.4,10.5 10.2,10.5" fill="#FFFF00"></polygon></svg>@endswitch</span>
              <span id="lang-code" class="hidden sm:inline">{{ config('mixiang.locales')[app()->getLocale()] }}</span>
              <span class="material-symbols-outlined text-[18px] text-white/80" aria-hidden="true">expand_more</span>
            </button>
            <ul id="lang-menu" role="listbox" aria-label="Ngôn ngữ" hidden class="absolute right-0 top-[calc(100%+6px)] w-44 p-1.5 rounded-xl border border-outline-variant bg-surface shadow-lg z-40">
              @foreach (['vi' => 'Tiếng Việt', 'en' => 'English', 'zh' => '中文'] as $code => $label)
              <li role="option" aria-selected="{{ app()->getLocale() === $code ? 'true' : 'false' }}" class="lang-opt">
                <a href="{{ request()->fullUrlWithQuery(['lang' => $code]) }}" hreflang="{{ $code }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg font-label text-label-md text-on-surface hover:bg-surface-container-low {{ app()->getLocale() === $code ? 'bg-primary-container' : '' }}">
                  @if ($code === 'vi')<svg class="w-5 h-5 rounded-full shrink-0" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="12" fill="#DA251D"></circle><polygon points="12,5 13.8,10.5 19.6,10.5 14.9,13.9 16.7,19.4 12,16 7.3,19.4 9.1,13.9 4.4,10.5 10.2,10.5" fill="#FFFF00"></polygon></svg>@elseif ($code === 'en')<svg class="w-5 h-5 rounded-full shrink-0" viewBox="0 0 24 24" aria-hidden="true"><clipPath id="uk-clip2"><circle cx="12" cy="12" r="12"></circle></clipPath><g clip-path="url(#uk-clip2)"><rect width="24" height="24" fill="#012169"></rect><path d="M0,0 L24,24 M24,0 L0,24" stroke="#FFFFFF" stroke-width="4"></path><path d="M0,0 L24,24 M24,0 L0,24" stroke="#C8102E" stroke-width="2"></path><path d="M12,0 V24 M0,12 H24" stroke="#FFFFFF" stroke-width="6"></path><path d="M12,0 V24 M0,12 H24" stroke="#C8102E" stroke-width="3.5"></path></g></svg>@else <svg class="w-5 h-5 rounded-full shrink-0" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="12" fill="#DE2910"></circle><polygon points="7,5.5 7.9,8.2 10.7,8.2 8.4,9.8 9.3,12.5 7,10.8 4.7,12.5 5.6,9.8 3.3,8.2 6.1,8.2" fill="#FFDE00"></polygon></svg>@endif
                  <span class="flex-1">{{ $label }}</span><span class="material-symbols-outlined text-[18px] text-primary lang-check" aria-hidden="true">check</span></a>
              </li>
              @endforeach
            </ul>
          </div>
          <style>.lang-opt[aria-selected="false"] .lang-check{visibility:hidden}</style>
          <script>
          (function () {
            var box = document.getElementById('lang-box'), btn = document.getElementById('lang-btn'), menu = document.getElementById('lang-menu');
            function open(v) { menu.hidden = !v; btn.setAttribute('aria-expanded', v); }
            btn.addEventListener('click', function () { open(menu.hidden); });
            document.addEventListener('click', function (e) { if (!box.contains(e.target)) open(false); });
            document.addEventListener('keydown', function (e) { if (e.key === 'Escape') open(false); });
          })();
          </script>

          
        </div>
      </div>
    </div>

    <!-- Tầng 2: logo, tìm kiếm, hotline, báo giá -->
    <div class="bg-surface border-b border-outline-variant">
      <div class="max-w-[1440px] mx-auto px-page-margin py-2.5 sm:py-3 flex items-center justify-between gap-2 sm:gap-4 lg:gap-6">
        <a href="{{ route('home') }}" class="flex items-center gap-2 sm:gap-2.5 min-w-0 shrink" aria-label="Mixiang">
          @if (setting('header_logo'))
          <img src="{{ storage_url(setting('header_logo')) }}" alt="{{ setting('company_name') }}" class="h-10 sm:h-[52px] w-auto max-w-[150px] sm:max-w-[240px] object-contain">
          @else
          @if (setting('site_logo'))<img src="{{ storage_url(setting('site_logo')) }}" alt="{{ setting('company_name') }}" class="w-10 h-10 sm:w-11 sm:h-11 rounded-full object-contain bg-white">@else<span class="w-10 h-10 sm:w-11 sm:h-11 rounded-full bg-on-surface text-surface flex items-center justify-center font-display text-title-md">M</span>@endif
          <span class="flex flex-col leading-none"><span class="font-display text-[17px] sm:text-[20px] font-extrabold tracking-wider sm:tracking-widest text-on-surface">MIXIANG</span><span class="hidden sm:block font-label text-[10px] tracking-wide text-on-surface-variant mt-1">{{ __('Sơn & vật tư chống thấm') }}</span></span>
          @endif
        </a>
        <form action="{{ route('products') }}" method="GET" role="search" class="flex-1 min-w-0 hidden md:flex items-center h-12 pl-4 pr-1.5 rounded-full border border-outline-variant bg-surface-container-low focus-within:border-primary focus-within:bg-surface">
          <span class="material-symbols-outlined text-[20px] text-on-surface-variant mr-2" aria-hidden="true">search</span>
          <input type="search" name="q" value="{{ request('q') }}" placeholder="{{ __('Tìm sơn, keo, màng chống thấm…') }}" aria-label="{{ __('Tìm sản phẩm') }}" class="flex-1 min-w-0 bg-transparent border-0 focus:ring-0 p-0 text-body-md placeholder:text-outline">
          <button type="submit" class="h-9 px-5 rounded-full bg-brand text-white font-label text-label-md hover:bg-brand-dark">{{ __('Tìm kiếm') }}</button>
        </form>
        <div class="flex items-center gap-2 shrink-0">
          <a href="{{ route('quote') }}" onclick="event.preventDefault();mxOpenQuote()" aria-label="Danh sách báo giá" class="inline-flex items-center gap-1.5 sm:gap-2 min-h-[44px] px-2.5 sm:px-3.5 py-2 rounded-full bg-surface-container-low text-on-surface hover:bg-primary-container">
            <span class="material-symbols-outlined text-[20px] text-primary" aria-hidden="true">shopping_cart</span>
            <span id="quote-count-badge" class="inline-flex items-center justify-center min-w-6 h-6 px-1.5 rounded-full bg-primary text-on-primary font-label text-label-sm tabular-nums">0</span>
          </a>
          <a href="{{ $h }}#lien-he" class="inline-flex items-center justify-center min-h-[44px] sm:min-h-[48px] px-3 sm:px-7 rounded-full bg-brand text-white font-label text-label-md sm:text-label-lg whitespace-nowrap shadow-md hover:bg-brand-dark">{{ __('Nhận báo giá') }}</a>
        </div>
      </div>
    </div>

    <!-- Tầng 3: thanh menu màu thương hiệu (dính khi cuộn) -->
    <header class="sticky top-0 z-30 bg-brand text-white shadow-md">
      <div class="max-w-[1440px] mx-auto px-page-margin">
        @php
          $navPath = rtrim(request()->getPathInfo(), '/') ?: '/';
          $navOn = function ($u) use ($navPath) {
            if (str_contains($u, '#')) { return false; }
            $p = rtrim((string) parse_url($u, PHP_URL_PATH), '/') ?: '/';
            return $p === '/' ? $navPath === '/' : ($navPath === $p || str_starts_with($navPath, $p.'/'));
          };
        @endphp
        <nav aria-label="Điều hướng chính" class="hidden lg:flex items-center justify-between h-[52px] font-label text-[13.5px] font-semibold uppercase tracking-[0.03em]">
          @foreach ($mxNav as $it)
          @php $on = $navOn($it['url']) || collect($it['children'])->contains(fn ($c) => $navOn($c['url'])); @endphp
          @if ($it['children'] && collect($it['children'])->contains(fn ($c) => !empty($c['products'])))
          {{-- Mega menu Sản phẩm: cột trái chọn nhóm, cột phải hiện sản phẩm của nhóm --}}
          <div class="group h-full" data-mega>
            <a href="{{ $it['url'] }}" class="h-full inline-flex items-center gap-1 border-b-[3px] {{ $on ? 'border-white' : 'border-transparent group-hover:border-white/50' }}" aria-haspopup="true">{{ $it['name'] }}<span class="material-symbols-outlined text-[18px] transition-transform group-hover:rotate-180" aria-hidden="true">expand_more</span></a>
            <div class="invisible opacity-0 translate-y-1 group-hover:visible group-hover:opacity-100 group-hover:translate-y-0 group-focus-within:visible group-focus-within:opacity-100 group-focus-within:translate-y-0 transition duration-150 absolute left-0 right-0 top-full bg-surface text-on-surface border-t-4 border-accent-light shadow-2xl normal-case tracking-normal font-normal">
              <div class="max-w-[1440px] mx-auto px-page-margin py-7 grid grid-cols-12 gap-8">
                <div class="col-span-3 flex flex-col gap-1.5" role="tablist" aria-label="{{ __('Nhóm sản phẩm') }}">
                  @foreach ($it['children'] as $ci => $c)
                  <a href="{{ $c['url'] }}" role="tab" data-mega-tab="{{ $ci }}" aria-selected="{{ $ci === 0 ? 'true' : 'false' }}" class="mega-tab flex items-center gap-3 p-2.5 rounded-xl border border-transparent {{ $ci === 0 ? 'bg-brand-soft border-outline-variant' : '' }} hover:bg-brand-soft">
                    @if ($c['image'])<img src="{{ $c['image'] }}" alt="" loading="lazy" class="w-12 h-12 rounded-lg object-cover bg-surface-container-low shrink-0">@endif
                    <span class="min-w-0 flex-1"><span class="block font-label text-label-lg text-on-surface leading-tight">{{ $c['name'] }}</span>@if (!empty($c['count']))<span class="block font-label text-label-sm text-on-surface-variant mt-0.5">{{ __(':n sản phẩm', ['n' => $c['count']]) }}</span>@endif</span>
                    <span class="material-symbols-outlined text-[18px] text-outline" aria-hidden="true">chevron_right</span>
                  </a>
                  @endforeach
                  <div class="mt-3 pt-3 border-t border-outline-variant flex flex-col gap-1">
                    <a href="{{ route('advisor') }}" class="flex items-center gap-2 px-2.5 py-2 rounded-lg font-label text-label-md text-primary hover:bg-brand-soft"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">tips_and_updates</span>{{ __('Tư vấn theo vấn đề') }}</a>
                    <a href="{{ route('documents') }}" class="flex items-center gap-2 px-2.5 py-2 rounded-lg font-label text-label-md text-primary hover:bg-brand-soft"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">description</span>Catalog &amp; MSDS</a>
                  </div>
                </div>
                <div class="col-span-9 min-w-0">
                  @foreach ($it['children'] as $ci => $c)
                  <div data-mega-pane="{{ $ci }}" role="tabpanel" class="{{ $ci === 0 ? '' : 'hidden' }}">
                    <div class="flex items-end justify-between gap-4 mb-4">
                      <p class="font-headline text-[20px] font-extrabold text-on-surface tracking-[-0.01em]">{{ $c['name'] }}</p>
                      <a href="{{ $c['url'] }}" class="inline-flex items-center gap-1 font-label text-label-md text-primary hover:underline">{{ __('Xem tất cả sản phẩm') }}<span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span></a>
                    </div>
                    @if (!empty($c['products']))
                    <div class="grid grid-cols-4 gap-4">
                      @foreach ($c['products'] as $p)
                      <a href="{{ $p['url'] }}" class="group/p flex gap-3 p-2.5 rounded-xl border border-outline-variant hover:border-primary hover:shadow-md transition bg-surface">
                        <span class="w-[72px] h-[72px] shrink-0 rounded-lg bg-white border border-outline-variant flex items-center justify-center overflow-hidden"><img src="{{ $p['image'] }}" alt="" loading="lazy" class="max-w-full max-h-full object-contain p-1"></span>
                        <span class="min-w-0 flex flex-col justify-center"><span class="font-label text-[13.5px] leading-snug text-on-surface group-hover/p:text-primary line-clamp-2">{{ $p['name'] }}</span>@if ($p['sizes'])<span class="font-body text-[12px] text-on-surface-variant mt-1 truncate">{{ $p['sizes'] }}</span>@endif</span>
                      </a>
                      @endforeach
                    </div>
                    @else
                    <p class="text-on-surface-variant py-6">{{ __('Đang cập nhật sản phẩm.') }}</p>
                    @endif
                  </div>
                  @endforeach
                </div>
              </div>
            </div>
          </div>
          @elseif ($it['children'])
          <div class="group relative h-full">
            <a href="{{ $it['url'] }}" class="h-full inline-flex items-center gap-1 border-b-[3px] {{ $on ? 'border-white' : 'border-transparent group-hover:border-white/50' }}">{{ $it['name'] }}<span class="material-symbols-outlined text-[18px]" aria-hidden="true">expand_more</span></a>
            <div class="invisible opacity-0 group-hover:visible group-hover:opacity-100 group-focus-within:visible group-focus-within:opacity-100 transition absolute left-0 top-full min-w-[280px] bg-surface text-on-surface rounded-b-xl shadow-xl border border-outline-variant py-2 normal-case tracking-normal font-normal">
              @foreach ($it['children'] as $c)
              <a href="{{ $c['url'] }}" target="{{ $c['target'] }}" class="flex items-center gap-3 px-4 py-2.5 hover:bg-brand-soft">@if ($c['image'])<img src="{{ $c['image'] }}" alt="" class="w-9 h-9 rounded-lg object-cover bg-surface-container-low">@endif<span class="font-label text-label-lg">{{ $c['name'] }}</span></a>
              @endforeach
              <a href="{{ $it['url'] }}" class="flex items-center gap-1 px-4 py-2.5 mt-1 border-t border-outline-variant text-primary font-label text-label-md hover:bg-brand-soft">{{ __('Xem tất cả sản phẩm') }}<span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span></a>
            </div>
          </div>
          @else
          <a href="{{ $it['url'] }}" target="{{ $it['target'] }}" class="h-full inline-flex items-center border-b-[3px] {{ $on ? 'border-white' : 'border-transparent hover:border-white/50' }}">{{ $it['name'] }}</a>
          @endif
          @endforeach
        </nav>
        <!-- Mobile -->
        <div class="lg:hidden flex items-center h-12">
          <button type="button" id="mnav-btn" aria-expanded="false" aria-controls="mnav" class="inline-flex items-center gap-1.5 shrink-0 min-h-[44px] font-label text-[13.5px] font-semibold uppercase tracking-[0.03em]"><span class="material-symbols-outlined" aria-hidden="true">menu</span>Menu</button>
          <form action="{{ route('products') }}" method="GET" role="search" class="flex flex-1 min-w-0 ml-3 items-center h-9 pl-3 pr-1 rounded-full bg-white/15"><input type="search" name="q" placeholder="{{ __('Tìm sản phẩm') }}" aria-label="{{ __('Tìm sản phẩm') }}" class="w-full min-w-0 bg-transparent border-0 focus:ring-0 p-0 text-[14px] text-white placeholder:text-white/70"><button class="w-8 h-8 flex items-center justify-center" aria-label="{{ __('Tìm kiếm') }}"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">search</span></button></form>
          <a href="tel:{{ hotline_tel() }}" aria-label="{{ __('Hotline') }}" class="ml-2 w-9 h-9 shrink-0 inline-flex items-center justify-center rounded-full bg-white/15"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">call</span></a>
        </div>
        <div id="mnav" hidden class="lg:hidden pb-3 max-h-[calc(100vh-7rem)] overflow-y-auto font-label text-[13.5px] font-semibold uppercase tracking-[0.03em]">
          @foreach ($mxNav as $it)
          @if ($it['children'])
          <details class="border-t border-white/15 group/m">
            <summary class="flex items-center justify-between py-3 cursor-pointer list-none [&::-webkit-details-marker]:hidden">{{ $it['name'] }}<span class="material-symbols-outlined transition group-open/m:rotate-180" aria-hidden="true">expand_more</span></summary>
            <div class="pb-2 grid gap-1">
              @foreach ($it['children'] as $c)
              @if (!empty($c['products']))
              <details class="rounded-xl bg-white/10 group/c">
                <summary class="flex items-center justify-between px-3 py-2.5 cursor-pointer list-none normal-case font-semibold [&::-webkit-details-marker]:hidden">{{ $c['name'] }}<span class="material-symbols-outlined text-[20px] transition group-open/c:rotate-180" aria-hidden="true">expand_more</span></summary>
                <div class="px-2 pb-2 grid gap-1.5">
                  @foreach ($c['products'] as $p)
                  <a href="{{ $p['url'] }}" class="flex items-center gap-3 p-1.5 rounded-lg bg-white text-on-surface normal-case">
                    <span class="w-12 h-12 shrink-0 rounded-md border border-outline-variant flex items-center justify-center overflow-hidden"><img src="{{ $p['image'] }}" alt="" loading="lazy" class="max-w-full max-h-full object-contain"></span>
                    <span class="min-w-0"><span class="block text-[13.5px] leading-snug font-medium line-clamp-2">{{ $p['name'] }}</span>@if ($p['sizes'])<span class="block text-[12px] font-normal text-on-surface-variant truncate">{{ $p['sizes'] }}</span>@endif</span>
                  </a>
                  @endforeach
                  <a href="{{ $c['url'] }}" class="px-2 py-2 text-center rounded-lg border border-white/40 normal-case">{{ __('Xem tất cả sản phẩm') }} →</a>
                </div>
              </details>
              @else
              <a href="{{ $c['url'] }}" class="px-3 py-2.5 rounded-xl bg-white/10 normal-case font-semibold">{{ $c['name'] }}</a>
              @endif
              @endforeach
              <a href="{{ $it['url'] }}" class="px-3 py-2 normal-case underline underline-offset-2">{{ __('Xem tất cả sản phẩm') }}</a>
            </div>
          </details>
          @else
          <a href="{{ $it['url'] }}" target="{{ $it['target'] }}" class="block py-3 border-t border-white/15">{{ $it['name'] }}</a>
          @endif
          @endforeach
        </div>
      </div>
    </header>
    <script>
      // Mega menu: rê chuột / focus / chạm vào nhóm bên trái thì hiện sản phẩm của nhóm đó
      (function () {
        document.querySelectorAll('[data-mega]').forEach(function (root) {
          var tabs = root.querySelectorAll('[data-mega-tab]'), panes = root.querySelectorAll('[data-mega-pane]');
          function show(i) {
            tabs.forEach(function (t) { var on = t.dataset.megaTab === i; t.setAttribute('aria-selected', on); t.classList.toggle('bg-brand-soft', on); t.classList.toggle('border-outline-variant', on); t.classList.toggle('border-transparent', !on); });
            panes.forEach(function (p) { p.classList.toggle('hidden', p.dataset.megaPane !== i); });
          }
          tabs.forEach(function (t) { ['mouseenter', 'focus'].forEach(function (ev) { t.addEventListener(ev, function () { show(t.dataset.megaTab); }); }); });
        });
      })();
      (function () { var b = document.getElementById('mnav-btn'), m = document.getElementById('mnav'); if (!b) return; b.addEventListener('click', function () { m.hidden = !m.hidden; b.setAttribute('aria-expanded', !m.hidden); }); })();
    </script>

<main id="top" class="flex-1">
@yield('content')
</main>

    @php
      $mxHot = collect([setting('contact_hotline') ?: setting('contact_phone')])->merge(array_filter(array_map('trim', explode('|', (string) setting('contact_hotlines_extra')))))->filter()->unique()->values();
      $mxFan = fanpage_src(500, 380); $mxMap = map_src();
      $mxAddr = setting('contact_address'); $mxWh = setting('contact_warehouse_address');
    @endphp
    <footer class="bg-brand-dark text-surface">
      <!-- Hàng 1: thông tin công ty (ngang) -->
      <div class="max-w-[1440px] mx-auto px-page-margin pt-14 pb-10 flex flex-col gap-gutter-xl">
        <div class="flex flex-wrap items-start justify-between gap-gutter-lg">
          <div class="max-w-[520px] flex flex-col gap-3">
            <div class="flex items-center gap-3">
              @php $flogo = setting('footer_logo') ?: setting('header_logo'); @endphp
              @if ($flogo)
              <img src="{{ storage_url($flogo) }}" alt="{{ setting('company_name') }}" class="h-12 w-auto max-w-[240px] object-contain">
              @else
              @if (setting('site_logo'))<img src="{{ storage_url(setting('site_logo')) }}" alt="{{ setting('company_name') }}" class="w-11 h-11 rounded-full object-contain bg-white shrink-0">@else<span class="w-11 h-11 rounded-full bg-surface text-on-surface flex items-center justify-center font-display text-title-md shrink-0">M</span>@endif
              <div>
                <p class="font-display text-[18px] font-extrabold tracking-widest leading-none">MIXIANG</p>
                <p class="font-label text-label-md text-surface/75 mt-1 uppercase">{{ setting('company_name') }}</p>
              </div>
              @endif
            </div>
            @if (setting('footer_about'))<p class="text-body-md text-surface/75 text-pretty">{{ setting('footer_about') }}</p>@endif
          </div>
          <div class="flex items-center gap-2" aria-label="{{ __('Liên hệ') }}">
            <a href="tel:{{ preg_replace('/[^0-9+]/', '', (string) $mxHot->first()) }}" aria-label="{{ __('Gọi') }} {{ $mxHot->first() }}" class="w-11 h-11 rounded-xl bg-white/10 hover:bg-white/20 flex items-center justify-center"><span class="material-symbols-outlined text-[22px]" aria-hidden="true">call</span></a>
            <a href="https://zalo.me/{{ $zaloNo }}" target="_blank" rel="noopener" aria-label="Zalo" class="w-11 h-11 rounded-xl bg-white/10 hover:bg-white/20 flex items-center justify-center font-display text-[13px] font-bold">Zalo</a>
            @if (setting('contact_email'))<a href="mailto:{{ setting('contact_email') }}" aria-label="Email" class="w-11 h-11 rounded-xl bg-white/10 hover:bg-white/20 flex items-center justify-center"><span class="material-symbols-outlined text-[22px]" aria-hidden="true">mail</span></a>@endif
            @if ($mxCatalog ?? null)<a href="{{ $mxCatalog }}" target="_blank" rel="noopener" aria-label="Catalogue" class="w-11 h-11 rounded-xl bg-white/10 hover:bg-white/20 flex items-center justify-center"><span class="material-symbols-outlined text-[22px]" aria-hidden="true">download</span></a>@endif
          </div>
        </div>

        <ul class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-x-gutter-lg gap-y-gutter-md border-t border-surface/15 pt-gutter-xl">
          <li class="flex items-start gap-3"><span class="w-10 h-10 rounded-full bg-white/10 text-accent-light flex items-center justify-center shrink-0"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">call</span></span><span class="flex flex-col gap-1"><span class="font-label text-label-sm text-surface/65">Hotline</span>@foreach ($mxHot as $hn)<a href="tel:{{ preg_replace('/[^0-9+]/', '', $hn) }}" class="font-title text-title-md tabular-nums hover:underline">{{ $hn }}</a>@endforeach</span></li>
          <li class="flex items-start gap-3"><span class="w-10 h-10 rounded-full bg-white/10 text-accent-light flex items-center justify-center shrink-0"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">mail</span></span><span class="flex flex-col gap-1 min-w-0"><span class="font-label text-label-sm text-surface/65">Email &amp; Zalo</span>@if (setting('contact_email'))<a href="mailto:{{ setting('contact_email') }}" class="font-title text-title-md hover:underline break-all">{{ setting('contact_email') }}</a>@endif<a href="https://zalo.me/{{ $zaloNo }}" target="_blank" rel="noopener" class="font-title text-title-md tabular-nums hover:underline">Zalo: {{ setting('contact_zalo_phone') ?: $mxHot->first() }}</a></span></li>
          <li class="flex items-start gap-3"><span class="w-10 h-10 rounded-full bg-white/10 text-accent-light flex items-center justify-center shrink-0"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">location_on</span></span><span class="flex flex-col gap-1"><span class="font-label text-label-sm text-surface/65">{{ __('Địa chỉ') }}</span>@if ($mxAddr)<span class="font-label text-label-lg text-surface">{{ $mxAddr }}</span>@endif @if ($mxWh && $mxWh !== $mxAddr)<span class="font-label text-label-md text-surface/80"><span class="text-surface/65">{{ __('Kho') }}:</span> {{ $mxWh }}</span>@endif</span></li>
          <li class="flex items-start gap-3"><span class="w-10 h-10 rounded-full bg-white/10 text-accent-light flex items-center justify-center shrink-0"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">schedule</span></span><span class="flex flex-col gap-1"><span class="font-label text-label-sm text-surface/65">{{ __('Giờ làm việc') }}</span><span class="font-title text-title-md tabular-nums">{{ setting('contact_working_hours') }}</span></span></li>
        </ul>
      </div>

      <!-- Hàng 2: Danh mục | Chính sách | Fanpage | Bản đồ -->
      <div class="border-t border-surface/15">
        <div class="max-w-[1440px] mx-auto px-page-margin py-10 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-[1fr_1fr_1.35fr_1.35fr] gap-gutter-xl items-start">
          <div class="flex flex-col gap-2.5">
            <h3 class="font-label text-label-lg text-surface mb-1 uppercase tracking-wider">Danh mục</h3>
            @foreach ($mxCategories as $c)
            <a href="{{ route('products', ['nhom' => $c['slug']]) }}" class="text-body-md text-surface/75 hover:text-surface">{{ $c['name'] }}</a>
            @endforeach
          </div>

          <div class="flex flex-col gap-2.5">
            <h3 class="font-label text-label-lg text-surface mb-1 uppercase tracking-wider">Chính sách &amp; Hỗ trợ</h3>
            @foreach ($mxFooterNav as $it)
            <a href="{{ $it['url'] }}" target="{{ $it['target'] }}" class="text-body-md text-surface/75 hover:text-surface">{{ $it['name'] }}</a>
            @endforeach
          </div>

          <div class="flex flex-col gap-3 min-w-0">
            <h3 class="font-label text-label-lg text-surface mb-1 uppercase tracking-wider">Fanpage Mixiang</h3>
            @if ($mxFan)
            <div id="fb-box" class="rounded-xl overflow-hidden bg-surface/10 border border-surface/20 h-[380px]">
              <iframe id="fb-frame" title="Facebook Fanpage Mixiang" data-src="{{ $mxFan }}" height="380" class="block border-0" style="max-width:100%;overflow:hidden" scrolling="no" allow="encrypted-media" referrerpolicy="origin-when-cross-origin"></iframe>
            </div>
            <script>
            (function () {
              var f = document.getElementById('fb-frame'); if (!f) return;
              function load() {
                var w = Math.min(500, Math.max(180, Math.floor(f.parentElement.clientWidth))), u = new URL(f.getAttribute('data-src'));
                u.searchParams.set('width', w); f.width = w; f.src = u.toString();
              }
              if ('IntersectionObserver' in window) { new IntersectionObserver(function (e, o) { if (e[0].isIntersecting) { o.disconnect(); load(); } }, { rootMargin: '400px' }).observe(f); } else { load(); }
            })();
            </script>
            @endif
            @if (setting('social_facebook'))
            <a href="{{ setting('social_facebook') }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 self-start px-4 py-2 rounded-full bg-primary text-on-primary font-label text-label-md hover:bg-primary-hover"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">open_in_new</span><span>{{ __('Mở Fanpage') }}</span></a>
            @endif
            @php $mxSocial = array_filter(['YouTube' => setting('social_youtube'), 'TikTok' => setting('social_tiktok'), 'WhatsApp' => setting('social_whatsapp') ? 'https://wa.me/'.preg_replace('/\D/', '', setting('social_whatsapp')) : null]); @endphp
            @if ($mxSocial || setting('social_wechat'))
            <div class="flex flex-wrap gap-2">@foreach ($mxSocial as $nm => $lk)<a href="{{ $lk }}" target="_blank" rel="noopener noreferrer" class="px-3 py-1.5 rounded-full border border-surface/25 text-surface/85 hover:bg-white/10 font-label text-label-md">{{ $nm }}</a>@endforeach @if (setting('social_wechat'))<span class="px-3 py-1.5 rounded-full border border-surface/25 text-surface/85 font-label text-label-md">WeChat: <b class="select-all">{{ setting('social_wechat') }}</b></span>@endif</div>
            @endif
          </div>

          <div class="flex flex-col gap-3 min-w-0">
            <h3 class="font-label text-label-lg text-surface mb-1 uppercase tracking-wider">{{ __('Bản đồ kho Hà Nội') }}</h3>
            @if ($mxMap)
            <div class="rounded-xl overflow-hidden border border-surface/20 h-[380px]">
              <iframe title="{{ __('Bản đồ') }}" src="{{ $mxMap }}" class="block w-full h-full border-0" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
            </div>
            @endif
            @if (map_link())
            <a href="{{ map_link() }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 self-start px-4 py-2 rounded-full bg-surface text-on-surface font-label text-label-md hover:bg-primary-container"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">map</span><span>{{ __('Mở Google Maps') }}</span></a>
            @endif
          </div>
        </div>
      </div>

      <div class="border-t border-surface/15">
        <div class="max-w-[1440px] mx-auto px-page-margin py-5 flex flex-wrap items-center justify-between gap-x-gutter-lg gap-y-2 text-surface/65">
          <p class="font-label text-label-md">{{ setting('footer_copyright') ?: '© '.date('Y').' '.setting('company_name') }}@if (setting('company_tax_code')) · {{ __('Mã số thuế') }}: <span class="tabular-nums">{{ setting('company_tax_code') }}</span>@endif @if (setting('company_license')) · {{ setting('company_license') }}@endif @if (setting('company_legal_rep')) · {{ __('Người đại diện') }}: {{ setting('company_legal_rep') }}@endif</p>
          <p class="font-label text-label-md">{{ setting('site_domain') }}</p>
        </div>
      </div>
    </footer>

  </div>

</div>

  <!-- Nút nổi bên phải: Gọi (nháy) + Zalo -->
  <div class="fixed right-3 bottom-4 sm:right-5 sm:bottom-6 z-40 flex flex-col items-end gap-3">
    <a href="tel:{{ hotline_tel() }}" aria-label="Gọi Mixiang {{ setting('contact_hotline') ?: setting('contact_phone') }}" class="group flex flex-row-reverse items-center gap-2">
      <span class="mx-call w-[52px] h-[52px] rounded-full bg-surface text-brand ring-2 ring-brand ring-offset-2 ring-offset-white shadow-lg flex items-center justify-center">
        <span class="material-symbols-outlined mx-ring text-[26px]" style="font-variation-settings: 'FILL' 1;" aria-hidden="true">call</span>
      </span>
      <span class="hidden group-hover:sm:inline-flex group-focus-visible:sm:inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-surface text-on-surface border border-outline-variant shadow-md font-label text-label-lg tabular-nums"><span class="w-2 h-2 rounded-full bg-error mx-blink" aria-hidden="true"></span>{{ setting('contact_hotline') ?: setting('contact_phone') }}</span>
    </a>
    <a href="https://zalo.me/{{ $zaloNo }}" target="_blank" rel="noopener" aria-label="Nhắn Zalo Mixiang" class="w-[52px] h-[52px] rounded-full bg-surface text-[#0068FF] ring-2 ring-[#0068FF] ring-offset-2 ring-offset-white shadow-lg flex items-center justify-center font-display text-[13px] font-bold tracking-tight hover:scale-105 transition-transform">Zalo</a>
  </div>

  <!-- Thông báo nhỏ khi thêm vào báo giá -->
  <div id="mx-toast" hidden role="status" aria-live="polite" class="fixed left-1/2 -translate-x-1/2 bottom-24 sm:bottom-8 z-50 max-w-[calc(100vw-32px)] flex items-center gap-3 pl-4 pr-2 py-2 rounded-full bg-on-surface text-surface shadow-xl">
    <span class="material-symbols-outlined text-[20px] text-success-light" aria-hidden="true">check_circle</span>
    <span id="mx-toast-text" class="font-label text-label-md truncate"></span>
    <button type="button" id="mx-toast-btn" onclick="mxOpenQuote()" class="shrink-0 px-3 py-1.5 rounded-full bg-surface/15 font-label text-label-md hover:bg-surface/25">Xem danh sách</button>
  </div>

  <!-- Ngăn kéo danh sách báo giá -->
  <div id="qd" hidden class="fixed inset-0 z-[60]">
    <div data-qd-close class="absolute inset-0 bg-black/40"></div>
    <aside role="dialog" aria-modal="true" aria-labelledby="qd-title" class="absolute right-0 top-0 h-full w-full max-w-[440px] bg-surface flex flex-col shadow-2xl">
      <div class="flex items-center justify-between gap-3 px-5 h-16 border-b border-outline-variant">
        <h2 id="qd-title" class="font-title text-title-md text-on-surface">Danh sách báo giá <span id="qd-count" class="text-on-surface-variant tabular-nums"></span></h2>
        <button type="button" data-qd-close aria-label="Đóng" class="w-10 h-10 rounded-full hover:bg-surface-container-low flex items-center justify-center"><span class="material-symbols-outlined" aria-hidden="true">close</span></button>
      </div>
      <div id="qd-list" class="flex-1 overflow-y-auto p-4 flex flex-col gap-3"></div>
      <div class="p-4 border-t border-outline-variant flex flex-col gap-3">
        <p class="font-label text-label-sm text-on-surface-variant">{{ ct('quote.note') }}</p>
        <div class="flex items-center gap-2">
          <button type="button" id="qd-clear" class="min-h-[48px] px-4 rounded-full font-label text-label-md text-on-surface-variant hover:text-error">Xóa hết</button>
          <button type="button" id="qd-go" class="flex-1 inline-flex items-center justify-center gap-2 min-h-[48px] px-5 rounded-full bg-primary text-on-primary font-label text-label-lg hover:bg-primary-hover">Điền thông tin nhận báo giá<span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span></button>
        </div>
      </div>
    </aside>
  </div>
  <script id="mx-ui">
    (function () {
      // ---- toast
      var toast = document.getElementById('mx-toast'), tt = document.getElementById('mx-toast-text'), tb = document.getElementById('mx-toast-btn'), timer;
      window.mxToast = function (name, info) {
        tt.textContent = info ? name : MX_T.added.replace(':n', name);
        tb.hidden = !!info;
        toast.hidden = false;
        clearTimeout(timer); timer = setTimeout(function () { toast.hidden = true; }, info ? 4000 : 3000);
      };

      // ---- ngăn kéo
      var qd = document.getElementById('qd'), list = document.getElementById('qd-list'), lastFocus = null;
      window.mxOpenQuote = function () {
        lastFocus = document.activeElement; toast.hidden = true;
        qd.hidden = false; document.body.style.overflow = 'hidden';
        qd.querySelector('[data-qd-close].w-10').focus();
      };
      function close() { qd.hidden = true; document.body.style.overflow = ''; if (lastFocus && lastFocus.focus) lastFocus.focus(); }
      qd.addEventListener('click', function (e) { if (e.target.closest('[data-qd-close]')) close(); });
      document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && !qd.hidden) close(); });
      document.getElementById('qd-go').addEventListener('click', function () {
        close(); var tgt = document.getElementById('lien-he'); if (!tgt) { location.href = @json(route('quote')); return; } tgt.scrollIntoView({ behavior: 'smooth' });
        setTimeout(function () { var p = document.querySelector('#lead-form [name=phone]'); if (p) p.focus({ preventScroll: true }); }, 500);
      });
      document.getElementById('qd-clear').addEventListener('click', function () { if (MXQ.lines() && confirm('Xóa toàn bộ danh sách báo giá?')) MXQ.clear(); });

      function thumb(p) {
        var pic = p.thumb || p.img;
        return '<span class="w-14 h-14 rounded-lg bg-surface-container-low border border-outline-variant flex items-center justify-center shrink-0 overflow-hidden">' +
          (pic ? '<img src="' + pic + '" alt="" class="max-w-[85%] max-h-[85%] object-contain">' : '<span class="font-display text-on-surface-variant">M</span>') + '</span>';
      }
      function emptyHtml(compact) {
        return '<div class="flex flex-col items-center justify-center text-center gap-2 ' + (compact ? 'py-4' : 'py-12') + ' text-on-surface-variant">' +
          '<span class="material-symbols-outlined text-[32px]" aria-hidden="true">shopping_cart</span>' +
          '<span class="text-body-md">' + T('Chưa chọn sản phẩm nào.') + (compact ? ' ' + T('Bạn có thể ghi nhu cầu vào ô Ghi chú.') : '') + '</span>' +
          '<a href="' + MX_HOME + '#tat-ca-san-pham" ' + (compact ? '' : 'data-qd-close ') + 'class="font-label text-label-md text-primary hover:underline">Xem tất cả sản phẩm</a></div>';
      }
      function renderDrawer(items) {
        document.getElementById('qd-count').textContent = items.length ? '(' + items.length + ')' : '';
        if (!items.length) { list.innerHTML = emptyHtml(false); return; }
        list.innerHTML = items.map(function (x, i) {
          var p = mxProduct(x.id);
          var size = p.sizes.length > 1
            ? '<select data-i="' + i + '" data-act="size" aria-label="Quy cách" class="mt-1 w-full max-w-[220px] h-9 pl-3 pr-8 py-0 rounded-full border border-outline-variant bg-surface text-label-md focus:border-primary focus:ring-1 focus:ring-primary">' +
                p.sizes.map(function (s) { return '<option' + (s === x.size ? ' selected' : '') + '>' + mxEsc(s) + '</option>'; }).join('') + '</select>'
            : '<span class="block mt-1 font-label text-label-sm text-on-surface-variant">' + mxEsc(x.size) + '</span>';
          return '<div class="flex gap-3 p-3 rounded-xl border border-outline-variant">' + thumb(p) +
            '<div class="flex-1 min-w-0"><div class="flex items-start justify-between gap-2"><a href="' + p.url + '" class="font-title text-title-md text-on-surface leading-snug hover:text-primary">' + mxEsc(p.name) + '</a>' +
            '<button type="button" data-i="' + i + '" data-act="del" aria-label="' + T('Xóa') + ' ' + mxEsc(p.name) + '" class="w-8 h-8 -mt-1 -mr-1 rounded-full text-on-surface-variant hover:text-error hover:bg-surface-container-low flex items-center justify-center shrink-0"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">delete</span></button></div>' +
            size +
            '<div class="mx-qty mt-2 inline-flex items-center rounded-full border border-outline-variant h-9">' +
              '<button type="button" data-i="' + i + '" data-act="dec" aria-label="Giảm" class="w-9 h-9 text-on-surface-variant hover:text-primary">−</button>' +
              '<input type="number" min="1" data-i="' + i + '" data-act="qty" value="' + x.qty + '" inputmode="numeric" aria-label="Số lượng" class="w-14 h-9 p-0 border-0 bg-transparent text-center text-body-md tabular-nums focus:ring-0">' +
              '<button type="button" data-i="' + i + '" data-act="inc" aria-label="Tăng" class="w-9 h-9 text-on-surface-variant hover:text-primary">+</button>' +
            '</div></div></div>';
        }).join('');
      }
      list.addEventListener('click', function (e) {
        var b = e.target.closest('button[data-act]'); if (!b) return;
        var i = +b.dataset.i, it = MXQ.get()[i]; if (!it) return;
        if (b.dataset.act === 'del') MXQ.remove(i);
        if (b.dataset.act === 'inc') MXQ.setQty(i, it.qty + 1);
        if (b.dataset.act === 'dec') MXQ.setQty(i, it.qty - 1);
      });
      list.addEventListener('change', function (e) {
        var t = e.target, i = +t.dataset.i;
        if (t.dataset.act === 'qty') MXQ.setQty(i, t.value);
        if (t.dataset.act === 'size') MXQ.setSize(i, t.value);
      });

      // ---- tóm tắt trong form liên hệ
      var lfCart = document.getElementById('lf-cart'), lfCount = document.getElementById('lf-count');
      function renderForm(items) {
        if (!lfCart) return;
        lfCount.textContent = items.length ? '(' + items.length + ')' : '';
        if (!items.length) { lfCart.innerHTML = emptyHtml(true); return; }
        lfCart.innerHTML = items.map(function (x) {
          var p = mxProduct(x.id);
          return '<div class="flex items-center gap-3 p-2 rounded-lg bg-surface">' + thumb(p).replace('w-14 h-14', 'w-10 h-10') +
            '<div class="flex-1 min-w-0"><p class="font-label text-label-lg text-on-surface truncate">' + mxEsc(p.name) + '</p><p class="font-label text-label-sm text-on-surface-variant">' + mxEsc(x.size) + '</p></div>' +
            '<span class="font-title text-title-md text-on-surface tabular-nums">× ' + x.qty + '</span></div>';
        }).join('');
      }

      // ---- badge header
      var badge = document.getElementById('quote-count-badge');
      MXQ.on(function (items) {
        if (badge) badge.textContent = String(items.length);
        renderDrawer(items); renderForm(items);
      });

      // ---- gửi form báo giá
      var form = document.getElementById('lead-form'), lastText = '';
      if (form) form.addEventListener('submit', function (e) {
        e.preventDefault();
        var ph = form.elements['phone'], ok = mxPhoneOk(ph.value);
        form.querySelector('.lf-err').classList.toggle('hidden', ok);
        ph.classList.toggle('border-error', !ok);
        var em = form.elements['email'], eok = mxEmailOk(em.value);
        form.querySelector('.lf-err-mail').classList.toggle('hidden', eok);
        em.classList.toggle('border-error', !eok);
        if (!ok) { ph.focus(); return; }
        if (!eok) { em.focus(); return; }
        var ctype = (form.querySelector('[name=ctype]:checked') || {}).value || '';
        var data = {
          type: 'bao-gia', website: form.elements['website'] ? form.elements['website'].value : '', phone: ph.value.trim(), email: em.value.trim(), ctype: ctype,
          shop: form.elements['shop'].value.trim(), note: form.elements['note'].value.trim(),
          items: MXQ.get().map(function (x) { return { id: x.id, name: mxProduct(x.id).name, size: x.size, qty: x.qty }; })
        };
        lastText = 'Yêu cầu báo giá Mixiang\n' +
          'SĐT: ' + data.phone + '\nEmail: ' + data.email + '\n' +
          (ctype ? 'Khách: ' + ctype + '\n' : '') +
          (data.shop ? 'Cửa hàng/Công ty: ' + data.shop + '\n' : '') +
          (data.items.length ? 'Sản phẩm:\n' + MXQ.text() + '\n' : '') +
          (data.note ? 'Ghi chú: ' + data.note : '');
        mxSend(data).then(function (r) {
          if (!r || !r.ok) return;
          document.getElementById('lead-phone').textContent = data.phone;
          document.getElementById('lead-done').hidden = false;
          MXQ.clear(); form.elements['note'].value = '';
        });
      });
      var zb = document.getElementById('lead-zalo');
      if (zb) zb.addEventListener('click', function () {
        var go = function () { window.open('https://zalo.me/' + MX_ZALO, '_blank', 'noopener'); };
        if (navigator.clipboard && lastText) navigator.clipboard.writeText(lastText).then(function () { mxToast('Đã sao chép nội dung — dán vào Zalo để gửi', true); go(); }, go);
        else go();
      });
    })();
  </script>
@include('frontend.partials.product-popup')
@stack('scripts')
  {!! setting('custom_body_code') !!}
</body>
</html>
