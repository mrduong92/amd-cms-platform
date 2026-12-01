<a href="{{ route('post', $po->slug) }}" class="mx-card group rounded-2xl border border-outline-variant overflow-hidden bg-surface flex flex-col">
  <span class="mx-img block bg-brand-soft"><span class="mx-glare" aria-hidden="true"></span><img src="{{ $po->imageUrl() }}" alt="{{ $po->t('title') }}" loading="lazy" class="w-full h-full object-cover"></span>
  <div class="p-5 space-y-2"><span class="text-xs font-semibold text-primary">{{ $po->category?->t('name') }} · {{ $po->published_at?->format('d/m/Y') }}</span>
    <h3 class="font-bold leading-snug group-hover:text-primary">{{ $po->t('title') }}</h3><p class="text-sm text-on-surface-variant line-clamp-2">{{ $po->t('excerpt') }}</p></div></a>
