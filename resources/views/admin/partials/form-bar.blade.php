{{-- Thanh Lưu / Hủy ở CUỐI form (dính đáy màn hình khi form dài). Tham số: $back, $label = 'Lưu', $form (id form nếu đặt ngoài thẻ <form>) --}}
@php $label = $label ?? 'Lưu'; @endphp
<div class="mx-form-bar">
    <a href="{{ $back }}" class="btn btn-secondary"><i class="bi bi-x-circle me-1"></i> Hủy</a>
    <button type="submit" @if (!empty($form)) form="{{ $form }}" @endif class="btn btn-primary"><i class="bi bi-check-circle me-1"></i> {{ $label }}</button>
</div>
