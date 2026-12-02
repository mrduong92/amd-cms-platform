<a href="{{ route('post', $po->slug) }}" class="mx-card group rounded-2xl border border-outline-variant overflow-hidden bg-surface flex flex-col h-full">
  <span class="mx-img block bg-brand-soft relative"><span class="mx-glare" aria-hidden="true"></span><img src="{{ $po->imageUrl() }}" alt="{{ $po->t('title') }}" loading="lazy" class="w-full h-full object-cover">
    @if ($po->category)<span class="absolute left-3 top-3 px-3 py-1 rounded-full bg-black/55 text-white font-label text-[11px] font-bold tracking-wider uppercase backdrop-blur">{{ $po->category->t('name') }}</span>@endif</span>
  <div class="p-5 flex flex-col gap-2 flex-1">
    <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-on-surface-variant"><span class="material-symbols-outlined text-[16px]" aria-hidden="true">calendar_month</span>{{ $po->published_at?->format('d/m/Y') }}</span>
    <h3 class="font-bold text-[17px] leading-snug text-on-surface group-hover:text-primary">{{ $po->t('title') }}</h3>
    <p class="text-sm text-on-surface-variant line-clamp-2">{{ $po->t('excerpt') }}</p>
    <span class="mt-auto pt-2 inline-flex items-center gap-1 font-label text-label-md font-bold text-primary">{{ __('Đọc tiếp') }}<span class="material-symbols-outlined text-[18px] group-hover:translate-x-0.5 transition-transform" aria-hidden="true">arrow_forward</span></span>
  </div>
</a>
