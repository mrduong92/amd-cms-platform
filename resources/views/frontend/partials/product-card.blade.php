<article class="group bg-white rounded-2xl border border-outline-variant overflow-hidden flex flex-col hover:shadow-lg transition">
  <a href="{{ route('product', $p->slug) }}" class="block bg-surface-container-low"><img src="{{ $p->imageUrl() }}" alt="{{ $p->t('name') }}" loading="lazy" class="w-full h-52 object-contain p-3"></a>
  <div class="p-5 flex flex-col gap-3 flex-1">
    <span class="text-xs font-semibold text-primary">{{ $p->category?->t('name') }}</span>
    <h3 class="font-bold leading-snug"><a href="{{ route('product', $p->slug) }}" class="hover:text-primary">{{ $p->t('name') }}</a></h3>
    <p class="text-sm text-on-surface-variant line-clamp-2">{{ $p->t('short_description') }}</p>
    @if ($p->sizes)<p class="text-xs text-on-surface-variant tabular-nums">{{ __('Quy cách') }}: {{ $p->sizes }}</p>@endif
    <div class="mt-auto flex gap-2 pt-2">
      <a href="{{ route('product', $p->slug) }}" class="flex-1 text-center rounded-full border border-outline-variant px-4 py-2 text-sm font-semibold hover:bg-primary-container">{{ __('Chi tiết') }}</a>
      <button type="button" data-id="{{ $p->id }}" onclick="addToQuote(this)" class="flex-1 inline-flex items-center justify-center gap-1 rounded-full bg-primary text-white px-4 py-2 text-sm font-semibold hover:bg-primary-hover"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">add</span><span>{{ __('Thêm vào báo giá') }}</span></button>
    </div>
  </div>
</article>
