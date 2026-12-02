<article class="mx-card group bg-white rounded-2xl border border-outline-variant overflow-hidden flex flex-col">
  <div class="mx-img bg-gradient-to-b from-brand-soft to-white border-b border-outline-variant">
    <span class="mx-glare" aria-hidden="true"></span>
    <a href="{{ route('product', $p->slug) }}" tabindex="-1" aria-hidden="true" class="w-full h-full flex items-center justify-center"><img src="{{ $p->imageUrl() }}" alt="{{ $p->t('name') }}" loading="lazy" class="max-w-full max-h-full object-contain p-4 mix-blend-multiply"></a>
  </div>
  <div class="p-5 flex flex-col gap-3 flex-1">
    <span class="text-xs font-semibold text-primary">{{ $p->category?->t('name') }}</span>
    <h3 class="font-bold leading-snug"><a href="{{ route('product', $p->slug) }}" class="hover:text-primary">{{ $p->t('name') }}</a></h3>
    <p class="text-sm text-on-surface-variant line-clamp-2">{{ $p->t('short_description') }}</p>
    @if ($p->sizes)<p class="text-xs text-on-surface-variant tabular-nums">{{ __('Quy cách') }}: {{ $p->sizes }}</p>@endif
    <div class="mt-auto pt-2">
      <button type="button" data-id="{{ $p->id }}" onclick="mxQuoteNow(this)" class="w-full inline-flex items-center justify-center gap-2 h-11 px-4 rounded-full bg-brand text-white font-label text-label-md hover:bg-brand-dark transition-colors"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">shopping_cart</span><span>{{ __('Nhận báo giá') }}</span></button>
    </div>
  </div>
</article>
