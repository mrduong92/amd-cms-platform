{{-- Thanh Lưu / Hủy dính ở cuối màn hình cho MỌI form (tạo mới, sửa, cài đặt). Layout in nó ra cuối nội dung qua @stack('mx-formbar').
     Tham số: $back (URL quay lại), $label = 'Lưu', $form (id form chính nếu có nhiều form trên trang), $model (hiện ngày tạo/cập nhật khi đã lưu), $flat (giữ để tương thích). --}}
@php $label = $label ?? 'Lưu'; $m = $model ?? null; @endphp
@push('mx-formbar')
<div class="mx-form-bar">
    <button type="button" data-mx-submit @if (!empty($form)) data-form="{{ $form }}" @endif class="btn btn-primary"><i class="bi bi-check-circle me-1"></i> {{ $label }}</button>
    <a href="{{ $back }}" class="btn btn-outline-secondary">{{ __('Hủy') }}</a>
    @if ($m && $m->exists)
        <span class="ms-auto small text-muted d-none d-md-inline">
            @if ($m->created_at)<i class="bi bi-calendar-plus me-1"></i>{{ __('Tạo lúc') }}: {{ $m->created_at->format('d/m/Y H:i') }}@endif
            @if ($m->updated_at)<span class="ms-3"><i class="bi bi-clock-history me-1"></i>{{ __('Cập nhật lần cuối') }}: {{ $m->updated_at->format('d/m/Y H:i') }}</span>@endif
        </span>
    @endif
</div>
@endpush
