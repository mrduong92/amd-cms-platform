@extends('frontend.layouts.site')
@section('title', $product->t('name'))
@section('description', $product->t('short_description'))
@php
  $name = $product->t('name');
  $imgs = collect([$product->image])->merge($product->images->pluck('image'))->filter()->unique()->map(fn ($i) => storage_url($i))->values()->all();
  if (!$imgs) { $imgs = [$product->imageUrl()]; }
  $sizes = $product->sizeList();
  $specs = $product->specRows();
  $steps = collect(preg_split('/\r\n|\r|\n/', (string) $product->t('guide')))->map(fn ($l) => trim(preg_replace('/^\s*(?:\d+[\.\)]|[-•*])\s*/u', '', $l)))->filter()->values();
  $zl = preg_replace('/\D/', '', setting('contact_zalo_phone') ?: (setting('zalo_phone') ?: setting('contact_hotline')));
  $hot = setting('contact_hotline') ?: setting('contact_phone');
  $tabs = [];
  if (trim(strip_tags((string) $product->t('description'))) !== '') { $tabs['mo-ta'] = __('Mô tả sản phẩm'); }
  if ($steps->count()) { $tabs['thi-cong'] = __('Hướng dẫn thi công'); }
  if ($product->documents->count()) { $tabs['tai-lieu'] = __('Tài liệu'); }
  $firstTab = array_key_first($tabs);
@endphp
@push('head')
<script type="application/ld+json">{!! json_encode(['@context' => 'https://schema.org', '@type' => 'Product', 'name' => $name, 'description' => $product->t('short_description'), 'image' => $imgs, 'category' => $product->category?->t('name'), 'brand' => ['@type' => 'Brand', 'name' => 'Mixiang']], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
@endpush
@section('content')
@include('frontend.partials.page-head', ['crumbs' => array_filter([__('Sản phẩm') => route('products'), ($product->category?->t('name')) => $product->category ? route('products', ['nhom' => $product->category->slug]) : null, $name => null], fn ($v, $k) => $k !== '', ARRAY_FILTER_USE_BOTH)])

<div class="max-w-[1440px] mx-auto px-page-margin py-8 lg:py-10 flex flex-col gap-gutter-xl">

  {{-- ===== Hàng 1: gallery + thông tin ===== --}}
  <div class="grid grid-cols-1 lg:grid-cols-2 gap-gutter-xl items-start">

    {{-- Gallery --}}
    <div id="pd-gallery" class="flex flex-col gap-3 min-w-0" data-images='@json($imgs)'>
      <div class="relative rounded-2xl border border-outline-variant bg-gradient-to-b from-brand-soft to-white overflow-hidden select-none" id="pd-stage" tabindex="0" aria-label="{{ __('Ảnh sản phẩm') }}">
        <div class="aspect-square flex items-center justify-center touch-pan-y" id="pd-slide">
          <img id="pd-main" src="{{ $imgs[0] }}" alt="{{ $name }}" class="max-w-full max-h-full w-full h-full object-contain p-6 mix-blend-multiply cursor-zoom-in transition-opacity duration-200" draggable="false">
        </div>
        <button type="button" id="pd-zoom" aria-label="{{ __('Phóng to ảnh') }}" class="absolute top-4 right-4 w-11 h-11 rounded-full bg-white/95 text-on-surface shadow-md flex items-center justify-center hover:bg-brand hover:text-white transition-colors"><span class="material-symbols-outlined" aria-hidden="true">zoom_in</span></button>
        @if (count($imgs) > 1)
        <button type="button" id="pd-prev" aria-label="{{ __('Ảnh trước') }}" class="absolute left-3 top-1/2 -translate-y-1/2 w-11 h-11 rounded-full bg-white/95 text-on-surface shadow-md flex items-center justify-center hover:bg-brand hover:text-white transition-colors"><span class="material-symbols-outlined" aria-hidden="true">chevron_left</span></button>
        <button type="button" id="pd-next" aria-label="{{ __('Ảnh sau') }}" class="absolute right-3 top-1/2 -translate-y-1/2 w-11 h-11 rounded-full bg-white/95 text-on-surface shadow-md flex items-center justify-center hover:bg-brand hover:text-white transition-colors"><span class="material-symbols-outlined" aria-hidden="true">chevron_right</span></button>
        <span id="pd-count" class="absolute bottom-4 right-4 px-3 py-1 rounded-full bg-on-surface/80 text-surface font-label text-label-sm tabular-nums">1/{{ count($imgs) }}</span>
        @endif
      </div>
      @if (count($imgs) > 1)
      <div class="flex gap-2.5 overflow-x-auto pb-1" id="pd-thumbs" role="tablist" aria-label="{{ __('Ảnh sản phẩm') }}">
        @foreach ($imgs as $i => $im)
        <button type="button" role="tab" data-i="{{ $i }}" aria-selected="{{ $i === 0 ? 'true' : 'false' }}" aria-label="{{ __('Ảnh') }} {{ $i + 1 }}" class="pd-thumb shrink-0 w-[84px] h-[84px] rounded-xl border-2 overflow-hidden bg-gradient-to-b from-brand-soft to-white {{ $i === 0 ? 'border-brand' : 'border-outline-variant hover:border-brand/60' }}"><img src="{{ $im }}" alt="" loading="lazy" class="w-full h-full object-contain p-1 mix-blend-multiply"></button>
        @endforeach
      </div>
      @endif
    </div>

    {{-- Thông tin --}}
    <div class="flex flex-col gap-5 min-w-0">
      @if ($product->category)<a href="{{ route('products', ['nhom' => $product->category->slug]) }}" class="self-start inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-brand-soft text-brand font-label text-label-md border border-brand/15"><span class="material-symbols-outlined text-[16px]" aria-hidden="true">category</span>{{ $product->category->t('name') }}</a>@endif
      <h1 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-brand">{{ $name }}</h1>
      @if ($product->t('short_description'))<p class="text-body-lg text-on-surface-variant text-pretty">{{ $product->t('short_description') }}</p>@endif

      <ul class="grid grid-cols-1 sm:grid-cols-2 gap-3">
        @php
          $facts = array_filter([
            ['inventory_2', __('Quy cách'), $sizes ? implode(' · ', $sizes) : null],
            ['category', __('Nhóm sản phẩm'), $product->category?->t('name')],
            ['sell', __('Giá'), ct('pd.price')],
            ['local_shipping', __('Giao hàng'), ct('pd.ship')],
          ], fn ($f) => $f[2]);
        @endphp
        @foreach ($facts as [$ic, $lb, $vl])
        <li class="flex items-center gap-3 rounded-xl border border-outline-variant bg-surface px-4 py-3">
          <span class="w-10 h-10 rounded-lg bg-brand-soft text-brand flex items-center justify-center shrink-0"><span class="material-symbols-outlined text-[22px]" aria-hidden="true">{{ $ic }}</span></span>
          <span class="min-w-0"><span class="block font-label text-label-sm text-on-surface-variant">{{ $lb }}</span><span class="block font-title text-[15px] leading-5 text-on-surface">{{ $vl }}</span></span>
        </li>
        @endforeach
      </ul>

      @if ($specs)
      <section class="rounded-2xl border border-outline-variant bg-surface overflow-hidden">
        <h2 class="font-title text-title-md text-on-surface px-5 pt-4 pb-2">{{ __('Thông số sản phẩm') }}</h2>
        <dl class="px-2.5 pb-2.5">
          @foreach ($specs as $k => $v)
          <div class="grid grid-cols-[38%_1fr] gap-x-4 rounded-lg px-2.5 py-2.5 text-[15px] {{ $loop->odd ? 'bg-brand-soft/60' : '' }}">
            <dt class="font-semibold text-on-surface">{{ $k }}</dt><dd class="text-on-surface-variant">{{ $v }}</dd>
          </div>
          @endforeach
        </dl>
      </section>
      @endif

      {{-- Chọn quy cách + số lượng --}}
      @if ($sizes)
      <div>
        <p class="font-label text-label-md text-on-surface mb-2">{{ __('Quy cách') }}</p>
        <div class="flex flex-wrap gap-2" id="sizes" role="group" aria-label="{{ __('Chọn quy cách') }}">
          @foreach ($sizes as $i => $sz)<button type="button" data-size="{{ $sz }}" aria-pressed="{{ $i === 0 ? 'true' : 'false' }}" class="size-btn px-4 py-2 rounded-full border font-label text-label-md transition-colors {{ $i === 0 ? 'bg-brand text-white border-brand' : 'bg-surface border-outline-variant hover:border-brand' }}">{{ $sz }}</button>@endforeach
        </div>
      </div>
      @endif

      <div class="grid grid-cols-1 sm:grid-cols-[auto_1fr_1fr] gap-3 items-stretch">
        <div class="flex items-center justify-between rounded-full border border-outline-variant bg-surface h-[52px] sm:w-[140px]" aria-label="{{ __('Số lượng') }}">
          <button type="button" onclick="pdQty(-1)" aria-label="{{ __('Giảm số lượng') }}" class="w-11 h-[52px] text-xl text-on-surface-variant hover:text-brand">−</button>
          <input id="qty" value="1" inputmode="numeric" aria-label="{{ __('Số lượng') }}" class="w-10 text-center border-0 bg-transparent focus:ring-0 p-0 tabular-nums font-title">
          <button type="button" onclick="pdQty(1)" aria-label="{{ __('Tăng số lượng') }}" class="w-11 h-[52px] text-xl text-on-surface-variant hover:text-brand">+</button>
        </div>
        <button type="button" onclick="pdQuote()" class="min-h-[52px] rounded-full bg-brand text-white font-label text-label-lg font-bold shadow-md hover:bg-brand-dark transition-colors inline-flex items-center justify-center gap-2"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">shopping_cart</span>{{ __('Nhận báo giá sỉ') }}<span class="material-symbols-outlined text-[20px]" aria-hidden="true">arrow_forward</span></button>
        <a href="https://zalo.me/{{ $zl }}" target="_blank" rel="noopener" class="min-h-[52px] rounded-full border-2 border-[#0068FF] text-[#0068FF] font-label text-label-lg font-bold hover:bg-[#0068FF] hover:text-white transition-colors inline-flex items-center justify-center gap-2"><span class="font-display text-[13px] font-extrabold">Zalo</span>{{ __('Tư vấn qua Zalo') }}</a>
      </div>

      <a href="tel:{{ hotline_tel() }}" class="group flex items-center gap-4 rounded-2xl border border-brand/15 bg-brand-soft px-4 py-3 hover:border-brand/40 transition-colors">
        <span class="w-12 h-12 rounded-full bg-brand text-white flex items-center justify-center shrink-0"><span class="material-symbols-outlined" aria-hidden="true">call</span></span>
        <span class="flex-1 min-w-0"><span class="block font-label text-label-sm text-on-surface-variant">{{ __('Liên hệ tư vấn và báo giá nhanh') }}</span><span class="block font-headline text-[22px] leading-7 text-brand tabular-nums">{{ $hot }}</span></span>
        @if (setting('contact_working_hours'))<span class="hidden sm:flex items-center gap-2 pl-4 border-l border-brand/15 font-label text-label-sm text-on-surface-variant"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">schedule</span><span>{{ __('Giờ làm việc') }}<br><b class="text-on-surface tabular-nums">{{ setting('contact_working_hours') }}</b></span></span>@endif
        <span class="material-symbols-outlined text-brand group-hover:translate-x-0.5 transition-transform" aria-hidden="true">chevron_right</span>
      </a>
    </div>
  </div>

  {{-- ===== Dải điểm mạnh ===== --}}
  <ul class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 rounded-2xl border border-outline-variant bg-surface divide-y sm:divide-y-0 lg:divide-x divide-outline-variant">
    @foreach (cl('pd.u') as $it)
    <li class="flex items-start gap-3 p-5"><span class="w-11 h-11 rounded-xl bg-brand-soft text-brand flex items-center justify-center shrink-0"><span class="material-symbols-outlined" aria-hidden="true">{{ $it['icon'] ?: 'check_circle' }}</span></span><span><span class="block font-title text-title-md text-on-surface">{{ $it['t'] }}</span><span class="block text-body-md text-on-surface-variant">{{ $it['d'] }}</span></span></li>
    @endforeach
  </ul>

  {{-- ===== Hàng 2: sidebar + nội dung chi tiết ===== --}}
  <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start lg:items-stretch">
    <aside class="lg:col-span-3 flex flex-col gap-gutter-md order-2 lg:order-1">
      <nav class="rounded-2xl border border-outline-variant bg-surface overflow-hidden" aria-label="{{ __('Danh mục sản phẩm') }}">
        <h2 class="flex items-center gap-2 bg-brand text-white px-4 py-3 font-label text-label-lg uppercase tracking-wider"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">menu</span>{{ __('Danh mục sản phẩm') }}</h2>
        <ul class="divide-y divide-outline-variant">
          @foreach ($cats as $c)
          <li><a href="{{ route('products', ['nhom' => $c->slug]) }}" class="flex items-center justify-between gap-3 px-4 py-3 text-body-md hover:bg-brand-soft hover:text-brand {{ $product->category_id === $c->id ? 'bg-brand-soft text-brand font-semibold' : 'text-on-surface' }}"><span>{{ $c->t('name') }}</span><span class="font-label text-label-sm tabular-nums text-on-surface-variant">{{ $counts[$c->id] ?? 0 }}</span></a></li>
          @endforeach
          <li><a href="{{ route('documents') }}" class="flex items-center justify-between gap-3 px-4 py-3 text-body-md text-on-surface hover:bg-brand-soft hover:text-brand"><span>Catalog &amp; MSDS</span><span class="material-symbols-outlined text-[18px]" aria-hidden="true">download</span></a></li>
        </ul>
      </nav>
      @if ($latestPosts->count())
      <section class="rounded-2xl border border-outline-variant bg-surface overflow-hidden">
        <h2 class="flex items-center gap-2 bg-brand text-white px-4 py-3 font-label text-label-lg uppercase tracking-wider"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">article</span>{{ __('Bài viết mới nhất') }}</h2>
        <ul class="divide-y divide-outline-variant">
          @foreach ($latestPosts as $po)
          <li><a href="{{ route('post', $po->slug) }}" class="flex gap-3 p-3 hover:bg-brand-soft"><img src="{{ $po->imageUrl() }}" alt="" loading="lazy" class="w-20 h-16 rounded-lg object-cover shrink-0"><span class="min-w-0"><span class="block font-title text-[14px] leading-5 text-on-surface line-clamp-2">{{ $po->t('title') }}</span><span class="block font-label text-label-sm text-on-surface-variant mt-1 tabular-nums">{{ $po->published_at?->format('d/m/Y') }}</span></span></a></li>
          @endforeach
        </ul>
      </section>
      @endif
    </aside>

    <div class="lg:col-span-9 order-1 lg:order-2 min-w-0 flex flex-col">
      @if ($tabs)
      <div class="flex-1 flex flex-col rounded-2xl border border-outline-variant bg-surface overflow-hidden">
        <div role="tablist" aria-label="{{ __('Chi tiết sản phẩm') }}" class="flex gap-1 overflow-x-auto border-b border-outline-variant bg-surface-container-low px-2 pt-2">
          @foreach ($tabs as $id => $label)
          <button type="button" role="tab" id="tab-{{ $id }}" aria-controls="panel-{{ $id }}" aria-selected="{{ $id === $firstTab ? 'true' : 'false' }}" data-tab="{{ $id }}" class="pd-tab shrink-0 px-5 py-3 rounded-t-xl font-label text-label-lg uppercase tracking-wide whitespace-nowrap {{ $id === $firstTab ? 'bg-brand text-white' : 'text-on-surface-variant hover:text-brand' }}">{{ $label }}</button>
          @endforeach
        </div>
        <div class="flex-1 p-5 sm:p-8">
          @if (isset($tabs['mo-ta']))
          <div role="tabpanel" id="panel-mo-ta" aria-labelledby="tab-mo-ta" class="pd-panel prose-mx max-w-none {{ $firstTab === 'mo-ta' ? '' : 'hidden' }}">{!! $product->t('description') !!}</div>
          @endif
          @if (isset($tabs['thi-cong']))
          <div role="tabpanel" id="panel-thi-cong" aria-labelledby="tab-thi-cong" class="pd-panel {{ $firstTab === 'thi-cong' ? '' : 'hidden' }}">
            <ol class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
              @foreach ($steps as $i => $st)
              <li class="flex gap-4 rounded-2xl border border-outline-variant bg-surface-container-low p-5"><span class="w-10 h-10 rounded-full bg-brand text-white font-title flex items-center justify-center shrink-0 tabular-nums">{{ $i + 1 }}</span><p class="text-body-md text-on-surface">{{ $st }}</p></li>
              @endforeach
            </ol>
          </div>
          @endif
          @if (isset($tabs['tai-lieu']))
          <div role="tabpanel" id="panel-tai-lieu" aria-labelledby="tab-tai-lieu" class="pd-panel {{ $firstTab === 'tai-lieu' ? '' : 'hidden' }}">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
              @foreach ($product->documents as $d)
              <a href="{{ $d->url() }}" target="_blank" rel="noopener" class="mx-card flex items-center gap-3 rounded-2xl border border-outline-variant bg-surface p-4"><span class="w-11 h-11 rounded-xl bg-brand-soft text-brand flex items-center justify-center shrink-0"><span class="material-symbols-outlined" aria-hidden="true">picture_as_pdf</span></span><span class="flex-1 font-title text-[15px] leading-5 text-on-surface">{{ $d->t('title') }}</span><span class="material-symbols-outlined text-[20px] text-brand" aria-hidden="true">download</span></a>
              @endforeach
            </div>
          </div>
          @endif
        </div>
      </div>
      @else
      <div class="flex-1 rounded-2xl border border-outline-variant bg-surface-container-low p-8 text-center text-on-surface-variant">{{ __('Nội dung chi tiết đang được cập nhật. Vui lòng liên hệ hotline để được tư vấn.') }}</div>
      @endif
    </div>
  </div>

  @if ($related->count())
  <section class="flex flex-col gap-gutter-md">
    <div class="flex flex-col gap-1"><h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-on-surface">{{ __('Sản phẩm liên quan') }}</h2><svg class="text-primary mt-1" width="64" height="8" viewBox="0 0 64 8" fill="none" aria-hidden="true"><path d="M1 4c5-6 10-6 15 0s10 6 15 0 10-6 15 0 10 6 15 0" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg></div>
    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-gutter-md">@foreach ($related as $p) @include('frontend.partials.product-card', ['p' => $p]) @endforeach</div>
  </section>
  @endif
</div>

{{-- ===== Lightbox phóng to ===== --}}
<div id="pd-lb" hidden class="fixed inset-0 z-[80] bg-[#0a0f16] flex flex-col" role="dialog" aria-modal="true" aria-label="{{ __('Ảnh sản phẩm') }}">
  <div class="flex items-center justify-between gap-3 px-4 py-3 text-white">
    <span id="pd-lb-count" class="font-label text-label-md tabular-nums"></span>
    <p class="hidden sm:block flex-1 text-center font-title text-title-md truncate">{{ $name }}</p>
    <div class="flex items-center gap-2">
      <button type="button" id="pd-lb-zoom" aria-label="{{ __('Phóng to ảnh') }}" class="w-11 h-11 rounded-full bg-white/15 hover:bg-white/25 flex items-center justify-center"><span class="material-symbols-outlined" aria-hidden="true">zoom_in</span></button>
      <button type="button" id="pd-lb-close" aria-label="{{ __('Đóng') }}" class="w-11 h-11 rounded-full bg-white/15 hover:bg-white/25 flex items-center justify-center"><span class="material-symbols-outlined" aria-hidden="true">close</span></button>
    </div>
  </div>
  <div class="relative flex-1 min-h-0 flex items-center justify-center overflow-hidden" id="pd-lb-stage">
    <img id="pd-lb-img" src="data:image/gif;base64,R0lGODlhAQABAAAAACH5BAEKAAEALAAAAAABAAEAAAICTAEAOw==" alt="{{ $name }}" class="max-w-full max-h-full object-contain bg-white rounded-lg transition-transform duration-200 cursor-zoom-in" draggable="false">
    @if (count($imgs) > 1)
    <button type="button" id="pd-lb-prev" aria-label="{{ __('Ảnh trước') }}" class="absolute left-3 top-1/2 -translate-y-1/2 w-12 h-12 rounded-full bg-white/15 hover:bg-white/30 text-white flex items-center justify-center"><span class="material-symbols-outlined" aria-hidden="true">chevron_left</span></button>
    <button type="button" id="pd-lb-next" aria-label="{{ __('Ảnh sau') }}" class="absolute right-3 top-1/2 -translate-y-1/2 w-12 h-12 rounded-full bg-white/15 hover:bg-white/30 text-white flex items-center justify-center"><span class="material-symbols-outlined" aria-hidden="true">chevron_right</span></button>
    @endif
  </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
  // ----- quy cách + số lượng + báo giá -----
  var size = (document.querySelector('.size-btn') || {}).dataset ? document.querySelector('.size-btn').dataset.size : null;
  document.querySelectorAll('.size-btn').forEach(function (b) {
    b.addEventListener('click', function () {
      size = b.dataset.size;
      document.querySelectorAll('.size-btn').forEach(function (x) {
        var on = x === b; x.setAttribute('aria-pressed', on);
        x.classList.toggle('bg-brand', on); x.classList.toggle('text-white', on); x.classList.toggle('border-brand', on);
        x.classList.toggle('bg-surface', !on); x.classList.toggle('border-outline-variant', !on);
      });
    });
  });
  window.pdQty = function (d) { var i = document.getElementById('qty'); i.value = Math.max(1, (parseInt(i.value, 10) || 1) + d); };
  window.pdQuote = function () { var p = MXQ.add('{{ $product->id }}', size, parseInt(document.getElementById('qty').value, 10) || 1); if (p) mxOpenQuote(); };

  // ----- tab nội dung -----
  var tabs = document.querySelectorAll('.pd-tab');
  tabs.forEach(function (t) {
    t.addEventListener('click', function () {
      tabs.forEach(function (x) {
        var on = x === t; x.setAttribute('aria-selected', on);
        x.classList.toggle('bg-brand', on); x.classList.toggle('text-white', on); x.classList.toggle('text-on-surface-variant', !on);
      });
      document.querySelectorAll('.pd-panel').forEach(function (p) { p.classList.toggle('hidden', p.id !== 'panel-' + t.dataset.tab); });
    });
  });

  // ----- gallery -----
  var g = document.getElementById('pd-gallery'); if (!g) return;
  var imgs = JSON.parse(g.getAttribute('data-images') || '[]'), cur = 0;
  var main = document.getElementById('pd-main'), cnt = document.getElementById('pd-count'), thumbs = document.querySelectorAll('.pd-thumb');
  var lb = document.getElementById('pd-lb'), lbImg = document.getElementById('pd-lb-img'), lbCnt = document.getElementById('pd-lb-count'), zoomed = false;

  function go(i) {
    cur = (i + imgs.length) % imgs.length;
    main.style.opacity = 0;
    setTimeout(function () { main.src = imgs[cur]; main.style.opacity = 1; }, 120);
    if (cnt) cnt.textContent = (cur + 1) + '/' + imgs.length;
    thumbs.forEach(function (t, k) {
      var on = k === cur; t.setAttribute('aria-selected', on);
      t.classList.toggle('border-brand', on); t.classList.toggle('border-outline-variant', !on);
      if (on) t.scrollIntoView({ block: 'nearest', inline: 'nearest' });
    });
    if (!lb.hidden) showLb();
  }
  function showLb() { setZoom(false); lbImg.src = imgs[cur]; lbCnt.textContent = (cur + 1) + ' / ' + imgs.length; }
  function openLb() { lb.hidden = false; document.body.style.overflow = 'hidden'; showLb(); document.getElementById('pd-lb-close').focus(); }
  function closeLb() { lb.hidden = true; document.body.style.overflow = ''; setZoom(false); }
  function setZoom(on) {
    zoomed = on; lbImg.style.transform = on ? 'scale(2.2)' : 'scale(1)';
    lbImg.classList.toggle('cursor-zoom-in', !on); lbImg.classList.toggle('cursor-zoom-out', on);
    document.getElementById('pd-lb-zoom').firstElementChild.textContent = on ? 'zoom_out' : 'zoom_in';
    if (!on) lbImg.style.transformOrigin = '50% 50%';
  }

  thumbs.forEach(function (t) { t.addEventListener('click', function () { go(+t.dataset.i); }); });
  var pv = document.getElementById('pd-prev'), nx = document.getElementById('pd-next');
  if (pv) pv.addEventListener('click', function () { go(cur - 1); });
  if (nx) nx.addEventListener('click', function () { go(cur + 1); });
  document.getElementById('pd-zoom').addEventListener('click', openLb);
  main.addEventListener('click', openLb);
  document.getElementById('pd-stage').addEventListener('keydown', function (e) {
    if (e.key === 'ArrowLeft') go(cur - 1); else if (e.key === 'ArrowRight') go(cur + 1); else if (e.key === 'Enter') openLb();
  });
  // vuốt trên điện thoại
  var sx = null, stage = document.getElementById('pd-slide');
  stage.addEventListener('pointerdown', function (e) { if (e.pointerType === 'touch') sx = e.clientX; });
  stage.addEventListener('pointerup', function (e) { if (sx !== null && imgs.length > 1) { var dx = e.clientX - sx; if (Math.abs(dx) > 45) go(cur + (dx < 0 ? 1 : -1)); } sx = null; });

  // lightbox
  document.getElementById('pd-lb-close').addEventListener('click', closeLb);
  document.getElementById('pd-lb-zoom').addEventListener('click', function () { setZoom(!zoomed); });
  lbImg.addEventListener('click', function (e) { if (!zoomed) { var r = lbImg.getBoundingClientRect(); lbImg.style.transformOrigin = ((e.clientX - r.left) / r.width * 100) + '% ' + ((e.clientY - r.top) / r.height * 100) + '%'; } setZoom(!zoomed); });
  lbImg.addEventListener('mousemove', function (e) { if (zoomed) { var r = lbImg.getBoundingClientRect(); lbImg.style.transformOrigin = ((e.clientX - r.left) / r.width * 100) + '% ' + ((e.clientY - r.top) / r.height * 100) + '%'; } });
  document.getElementById('pd-lb-stage').addEventListener('click', function (e) { if (e.target === this) closeLb(); });
  var lp = document.getElementById('pd-lb-prev'), ln = document.getElementById('pd-lb-next');
  if (lp) lp.addEventListener('click', function () { go(cur - 1); });
  if (ln) ln.addEventListener('click', function () { go(cur + 1); });
  document.addEventListener('keydown', function (e) {
    if (lb.hidden) return;
    if (e.key === 'Escape') closeLb(); else if (e.key === 'ArrowLeft') go(cur - 1); else if (e.key === 'ArrowRight') go(cur + 1);
  });
})();
</script>
@endpush
