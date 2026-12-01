@if ($paginator->hasPages())
<nav class="flex justify-center gap-2 pt-4" aria-label="pagination">
  @if ($paginator->onFirstPage())<span class="px-4 py-2 rounded-full border border-outline-variant text-outline">{{ __('Trước') }}</span>@else<a href="{{ $paginator->previousPageUrl() }}" class="px-4 py-2 rounded-full border border-outline-variant hover:border-primary">{{ __('Trước') }}</a>@endif
  @foreach ($elements as $el)
    @if (is_string($el))<span class="px-2 py-2">…</span>@endif
    @if (is_array($el))@foreach ($el as $page => $url)<a href="{{ $url }}" class="w-10 h-10 flex items-center justify-center rounded-full text-sm font-semibold {{ $page == $paginator->currentPage() ? 'bg-primary text-white' : 'border border-outline-variant hover:border-primary' }}">{{ $page }}</a>@endforeach @endif
  @endforeach
  @if ($paginator->hasMorePages())<a href="{{ $paginator->nextPageUrl() }}" class="px-4 py-2 rounded-full border border-outline-variant hover:border-primary">{{ __('Tiếp') }}</a>@else<span class="px-4 py-2 rounded-full border border-outline-variant text-outline">{{ __('Tiếp') }}</span>@endif
</nav>
@endif
