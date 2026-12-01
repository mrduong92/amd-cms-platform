@extends('frontend.layouts.site')
@section('title', __('Sản phẩm'))
@section('content')
@include('frontend.partials.page-head', ['title' => $current ? $current->t('name') : __('Tất cả sản phẩm'), 'crumbs' => $current ? [__('Sản phẩm') => route('products'), $current->t('name') => null] : [__('Sản phẩm') => null]])
<div class="max-w-[1440px] mx-auto px-page-margin py-10 space-y-8">
  <form method="GET" class="flex flex-wrap gap-3 items-center">
    <div class="flex flex-wrap gap-2">
      <a href="{{ route('products', request()->except(['nhom','page'])) }}" class="px-4 py-2 rounded-full text-sm font-semibold {{ $current ? 'bg-white border border-outline-variant text-on-surface-variant hover:border-primary' : 'bg-primary text-white' }}">{{ __('Tất cả') }}</a>
      @foreach ($categories as $c)<a href="{{ route('products', array_merge(request()->except('page'), ['nhom' => $c->slug])) }}" class="px-4 py-2 rounded-full text-sm font-semibold {{ $current?->id === $c->id ? 'bg-primary text-white' : 'bg-white border border-outline-variant text-on-surface-variant hover:border-primary' }}">{{ $c->t('name') }}</a>@endforeach
    </div>
    @if ($current)<input type="hidden" name="nhom" value="{{ $current->slug }}">@endif
    <div class="w-full sm:w-auto sm:ml-auto flex gap-2">
      <select name="van-de" onchange="this.form.submit()" class="rounded-full border-outline-variant text-sm max-w-[44%] sm:max-w-none"><option value="">{{ __('Ứng dụng / vấn đề') }}</option>@foreach ($problems as $pr)<option value="{{ $pr->slug }}" @selected(request('van-de') === $pr->slug)>{{ $pr->t('name') }}</option>@endforeach</select>
      <input type="search" name="q" value="{{ request('q') }}" placeholder="{{ __('Tìm sản phẩm') }}" class="rounded-full border-outline-variant text-sm flex-1 min-w-0 sm:w-64 sm:flex-none">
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
