{{-- Thẻ Lưu / Hủy dùng chung cho form. Tham số: $back (URL quay lại), $label = 'Lưu', $form (id form nếu nút nằm ngoài thẻ <form>), $sticky = true --}}
@php $label = $label ?? 'Lưu'; $sticky = $sticky ?? true; @endphp
<div class="card {{ $sticky ? 'mx-side-sticky' : '' }}">
    <div class="card-body">
        <button type="submit" @if (!empty($form)) form="{{ $form }}" @endif class="btn btn-primary w-100 mb-2"><i class="bi bi-check-circle me-1"></i> {{ $label }}</button>
        <a href="{{ $back }}" class="btn btn-secondary w-100"><i class="bi bi-x-circle me-1"></i> Hủy</a>
    </div>
</div>
