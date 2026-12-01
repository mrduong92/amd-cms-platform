@extends('frontend.layouts.site')
@section('title', $product->t('name'))
@section('description', $product->t('short_description'))
@section('content')
@include('frontend.partials.page-head', ['crumbs' => array_filter([__('Sản phẩm') => route('products'), ($product->category?->t('name')) => $product->category ? route('products', ['nhom' => $product->category->slug]) : null, $product->t('name') => null], fn ($v, $k) => $k !== '', ARRAY_FILTER_USE_BOTH)])
<div class="max-w-[1440px] mx-auto px-page-margin py-10 space-y-12">
  <div class="grid lg:grid-cols-2 gap-10">
    <div class="space-y-3">
      <div class="rounded-2xl bg-surface-container-low border border-outline-variant p-6"><img id="main-img" src="{{ $product->imageUrl() }}" alt="{{ $product->t('name') }}" class="w-full h-[420px] object-contain"></div>
      @php $imgs = collect([$product->image])->merge($product->images->pluck('image'))->filter()->unique()->map(fn ($i) => storage_url($i))->values()->all(); @endphp
      @if (count($imgs) > 1)<div class="flex gap-2">@foreach ($imgs as $im)<button type="button" onclick="document.getElementById('main-img').src='{{ $im }}'" class="w-20 h-20 rounded-xl border border-outline-variant overflow-hidden bg-white"><img src="{{ $im }}" class="w-full h-full object-contain"></button>@endforeach</div>@endif
    </div>
    <div class="space-y-6">
      <span class="text-sm font-semibold text-primary">{{ $product->category->t('name') }}</span>
      <h1 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-on-surface">{{ $product->t('name') }}</h1>
      <p class="text-lg text-on-surface-variant">{{ $product->t('short_description') }}</p>
      <div class="rounded-2xl bg-primary-container/60 p-4 flex items-center gap-3"><span class="material-symbols-outlined text-primary">shopping_cart</span><p class="text-sm font-semibold">{{ __('Giá theo số lượng và khu vực — thêm vào danh sách để nhận báo giá từ nhân viên.') }}</p></div>
      @if ($product->sizeList())
      <div><p class="text-sm font-bold mb-2">{{ __('Quy cách') }}</p><div class="flex flex-wrap gap-2" id="sizes">
        @foreach ($product->sizeList() as $i => $sz)<button type="button" data-size="{{ $sz }}" class="size-btn px-4 py-2 rounded-full border text-sm font-semibold {{ $i === 0 ? 'bg-primary text-white border-primary' : 'border-outline-variant hover:border-primary' }}">{{ $sz }}</button>@endforeach</div></div>
      @endif
      <div class="flex items-center gap-3">
        <div class="flex items-center rounded-full border border-outline-variant"><button type="button" onclick="qty(-1)" class="w-10 h-10 text-xl">−</button><input id="qty" value="1" class="w-12 text-center border-0 focus:ring-0 p-0 tabular-nums"><button type="button" onclick="qty(1)" class="w-10 h-10 text-xl">+</button></div>
        <button type="button" onclick="addNow(this)" class="flex-1 min-h-[48px] rounded-full bg-brand text-white font-semibold hover:bg-brand-dark inline-flex items-center justify-center gap-2"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">shopping_cart</span><span>{{ __('Nhận báo giá') }}</span></button>
      </div>
      <div class="flex gap-3"><a href="tel:{{ hotline_tel() }}" class="inline-flex items-center gap-2 text-sm font-semibold text-primary"><span class="material-symbols-outlined">call</span>{{ setting('contact_hotline') ?: setting('contact_phone') }}</a>
        <a href="{{ route('quote') }}" onclick="event.preventDefault();mxOpenQuote()" class="inline-flex items-center gap-2 text-sm font-semibold text-primary"><span class="material-symbols-outlined">list_alt</span>{{ __('Xem danh sách báo giá') }}</a></div>
    </div>
  </div>

  <div class="grid lg:grid-cols-3 gap-10">
    <div class="lg:col-span-2 space-y-8">
      @if ($product->t('description'))<section><h2 class="font-headline text-headline-md text-on-surface mb-3">{{ __('Mô tả sản phẩm') }}</h2><div class="prose-mx">{!! $product->t('description') !!}</div></section>@endif
      @if ($product->t('guide'))<section><h2 class="font-headline text-headline-md text-on-surface mb-3">{{ __('Hướng dẫn thi công') }}</h2><div class="rounded-2xl bg-surface-container-low border border-outline-variant p-5 whitespace-pre-line leading-8">{{ $product->t('guide') }}</div></section>@endif
    </div>
    <div class="space-y-8">
      @if ($product->specRows())<section><h2 class="font-headline text-headline-md text-on-surface mb-3">{{ __('Thông số kỹ thuật') }}</h2>
        <div class="rounded-2xl border border-outline-variant divide-y divide-outline-variant overflow-hidden">@foreach ($product->specRows() as $k => $v)<div class="flex justify-between gap-4 px-4 py-3 text-sm"><span class="text-on-surface-variant">{{ $k }}</span><span class="font-semibold text-right">{{ $v }}</span></div>@endforeach</div></section>@endif
      @if ($product->documents->count())<section><h2 class="font-headline text-headline-md text-on-surface mb-3">{{ __('Tài liệu') }}</h2><div class="space-y-2">
        @foreach ($product->documents as $d)<a href="{{ $d->url() }}" target="_blank" class="flex items-center gap-3 rounded-xl border border-outline-variant p-3 hover:bg-primary-container"><span class="material-symbols-outlined text-primary">picture_as_pdf</span><span class="text-sm font-semibold flex-1">{{ $d->t('title') }}</span><span class="material-symbols-outlined text-[20px]">download</span></a>@endforeach</div></section>@endif
    </div>
  </div>

  @if ($related->count())<section class="space-y-6"><h2 class="font-headline text-headline-md text-on-surface">{{ __('Sản phẩm liên quan') }}</h2><div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">@foreach ($related as $p) @include('frontend.partials.product-card', ['p' => $p]) @endforeach</div></section>@endif
</div>
@endsection
@push('scripts')
<script>
  let size = document.querySelector('.size-btn')?.dataset.size || null;
  document.querySelectorAll('.size-btn').forEach(b => b.onclick = () => { size = b.dataset.size; document.querySelectorAll('.size-btn').forEach(x => x.className = 'size-btn px-4 py-2 rounded-full border text-sm font-semibold ' + (x === b ? 'bg-primary text-white border-primary' : 'border-outline-variant hover:border-primary')); });
  function qty(d) { const i = document.getElementById('qty'); i.value = Math.max(1, (+i.value || 1) + d); }
  function addNow(btn) { var p = MXQ.add('{{ $product->id }}', size, +document.getElementById('qty').value || 1); if (p) mxOpenQuote(); }
</script>
@endpush
