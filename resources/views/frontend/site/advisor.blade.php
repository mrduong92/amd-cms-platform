@extends('frontend.layouts.site')
@section('title', __('Tư vấn theo vấn đề'))
@section('content')
@include('frontend.partials.page-head', ['title' => __('Công trình của bạn đang gặp vấn đề gì?'), 'crumbs' => [__('Tư vấn theo vấn đề') => null], 'eyebrow' => __('Tư vấn theo vấn đề'), 'sub' => __('Chọn tình huống, website gợi ý vật tư phù hợp để bạn thêm vào danh sách báo giá.')])
<div class="max-w-[1440px] mx-auto px-page-margin py-10 space-y-10">
  <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
    @foreach ($problems as $pr) @php $k = $pr->slug; @endphp
    <a href="{{ route('advisor', ['van-de' => $k]) }}" class="mx-card rounded-2xl border p-5 flex flex-col gap-3 {{ $key === $k ? 'bg-brand text-white border-brand' : 'bg-surface border-outline-variant' }}">
      <span class="w-11 h-11 rounded-full flex items-center justify-center {{ $key === $k ? 'bg-white/20' : 'bg-primary-container text-primary' }}"><span class="material-symbols-outlined">{{ $pr->icon ?: 'help' }}</span></span>
      <span class="font-bold">{{ $pr->t('name') }}</span><span class="text-sm {{ $key === $k ? 'text-white/80' : 'text-on-surface-variant' }}">{{ $pr->t('hint') }}</span></a>
    @endforeach
  </div>
  @if ($key && $problems->firstWhere('slug', $key))
  <section class="space-y-6"><div class="flex flex-wrap items-center justify-between gap-3"><h2 class="font-headline text-headline-md text-on-surface">{{ __('Vật tư gợi ý cho') }}: {{ $problems->firstWhere('slug', $key)->t('name') }}</h2>
    @if ($matches->count())<button onclick=\"{{ 'mxAddAll('.$matches->pluck('id')->toJson().', this)' }}\" class=\"min-h-[44px] px-6 rounded-full bg-primary text-white font-semibold hover:bg-primary-hover\"><span>{{ __('Thêm tất cả vào báo giá') }}</span></button>@endif</div>
    @if ($matches->count())<div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">@foreach ($matches as $p) @include('frontend.partials.product-card', ['p' => $p]) @endforeach</div>
    @else<p class="text-on-surface-variant">{{ __('Chưa có vật tư gợi ý. Hãy gọi hotline để được tư vấn trực tiếp.') }}</p>@endif
  </section>
  @endif
</div>
@endsection
@push('scripts')
<script>function mxAddAll(ids, btn) { ids.forEach(function (i) { MXQ.add(String(i), null, 1); }); if (window.mxToast) mxToast(ids.length + ' ' + @json(__('vật tư'))); btn.classList.add('!bg-success'); }</script>
@endpush
