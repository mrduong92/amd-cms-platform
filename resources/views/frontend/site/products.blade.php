@extends('frontend.layouts.site')
@section('title', __('Sản phẩm'))
@section('content')
<div class="max-w-[1440px] mx-auto px-4 sm:px-6 py-10 space-y-8">
  <div><p class="text-sm text-on-surface-variant"><a href="{{ route('home') }}" class="hover:text-primary">{{ __('Trang chủ') }}</a> / {{ __('Sản phẩm') }}@if($current) / {{ $current->t('name') }}@endif</p>
    <h1 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-on-surface mt-2">{{ $current ? $current->t('name') : __('Tất cả sản phẩm') }}</h1></div>
  <form method="GET" class="flex flex-wrap gap-3 items-center">
    <div class="flex flex-wrap gap-2">
      <a href="{{ route('products', request()->except(['nhom','page'])) }}" class="px-4 py-2 rounded-full text-sm font-semibold {{ $current ? 'bg-white border border-outline-variant text-on-surface-variant hover:border-primary' : 'bg-primary text-white' }}">{{ __('Tất cả') }}</a>
      @foreach ($categories as $c)<a href="{{ route('products', array_merge(request()->except('page'), ['nhom' => $c->slug])) }}" class="px-4 py-2 rounded-full text-sm font-semibold {{ $current?->id === $c->id ? 'bg-primary text-white' : 'bg-white border border-outline-variant text-on-surface-variant hover:border-primary' }}">{{ $c->t('name') }}</a>@endforeach
    </div>
    @if ($current)<input type="hidden" name="nhom" value="{{ $current->slug }}">@endif
    <div class="ml-auto flex gap-2">
      <select name="van-de" onchange="this.form.submit()" class="rounded-full border-outline-variant text-sm"><option value="">{{ __('Ứng dụng / vấn đề') }}</option>@foreach ($problems as $pr)<option value="{{ $pr->slug }}" @selected(request('van-de') === $pr->slug)>{{ $pr->t('name') }}</option>@endforeach</select>
      <input type="search" name="q" value="{{ request('q') }}" placeholder="{{ __('Tìm sản phẩm') }}" class="rounded-full border-outline-variant text-sm w-48 sm:w-64">
      <button class="rounded-full bg-primary text-white px-5 text-sm font-semibold"><span class="material-symbols-outlined text-[20px]">search</span></button>
    </div>
  </form>
  @if ($products->count())
    <p class="text-sm text-on-surface-variant">{{ __('Hiển thị :a - :b trên tổng số :t sản phẩm', ['a' => $products->firstItem(), 'b' => $products->lastItem(), 't' => $products->total()]) }}</p>
    <div class="grid sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">@foreach ($products as $p) @include('frontend.partials.product-card', ['p' => $p]) @endforeach</div>
    {{ $products->links('frontend.partials.pagination') }}
  @else
    <div class="text-center py-20 space-y-4"><span class="material-symbols-outlined text-[48px] text-outline">search_off</span><p class="font-semibold">{{ __('Không tìm thấy sản phẩm phù hợp') }}</p>
      <a href="{{ route('products') }}" class="inline-flex px-6 py-2.5 rounded-full bg-primary text-white font-semibold">{{ __('Đặt lại bộ lọc') }}</a></div>
  @endif
</div>
@endsection
