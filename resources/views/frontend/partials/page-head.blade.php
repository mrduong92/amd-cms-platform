{{-- Dải tiêu đề dùng chung cho các trang trong. Tham số: $title (h1, bỏ trống = chỉ breadcrumb), $crumbs [nhãn => link|null], $eyebrow, $sub --}}
@php $crumbs = $crumbs ?? []; $slim = empty($title); @endphp
@php $mxHeadBg = setting('page_head_image') ? storage_url(setting('page_head_image')) : null; @endphp
<section class="bg-brand-soft border-b border-outline-variant" @if ($mxHeadBg) style="background-image: linear-gradient(90deg, rgba(244,248,251,.96) 0%, rgba(244,248,251,.84) 55%, rgba(244,248,251,.55) 100%), url('{{ $mxHeadBg }}'); background-size: cover; background-position: center;" @endif>
  <div class="max-w-[1440px] mx-auto px-page-margin {{ $slim ? 'py-4' : 'py-8 lg:py-12' }}">
    <nav aria-label="breadcrumb" class="font-label text-label-md text-on-surface-variant {{ $slim ? '' : 'mb-3' }}">
      <a href="{{ route('home') }}" class="hover:text-primary">{{ __('Trang chủ') }}</a>
      @foreach ($crumbs as $label => $url)
        <span aria-hidden="true"> / </span>@if ($url)<a href="{{ $url }}" class="hover:text-primary">{{ $label }}</a>@else<span class="text-on-surface">{{ $label }}</span>@endif
      @endforeach
    </nav>
    @unless ($slim)
      @if (!empty($eyebrow))<span class="block font-label text-[12px] font-bold tracking-[0.18em] uppercase text-primary mb-1">{{ $eyebrow }}</span>@endif
      <h1 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-on-surface text-balance max-w-[980px]">{{ $title }}</h1>
      <svg class="text-primary mt-2" width="64" height="8" viewBox="0 0 64 8" fill="none" aria-hidden="true"><path d="M1 4c5-6 10-6 15 0s10 6 15 0 10-6 15 0 10 6 15 0" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
      @if (!empty($sub))<p class="text-body-lg text-on-surface-variant mt-3 max-w-[720px]">{{ $sub }}</p>@endif
    @endunless
  </div>
</section>
