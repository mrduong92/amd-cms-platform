{{-- Hộp "Xuất bản" kiểu WordPress, đặt ở ĐẦU cột phải của form.
     Tham số: $back (URL quay lại), $label = 'Lưu', $form (id form nếu hộp nằm ngoài thẻ <form>), $model (hiện ngày tạo/cập nhật khi đã lưu),
     $flat = true: không có cột phải (trang Cài đặt) → chỉ hiện nút Lưu ngay dưới form, căn trái như WordPress --}}
@php $label = $label ?? 'Lưu'; $m = $model ?? null; @endphp
@if (!empty($flat))
    <div class="mb-4 d-flex align-items-center gap-3">
        <button type="submit" @if (!empty($form)) form="{{ $form }}" @endif class="btn btn-primary"><i class="bi bi-check-circle me-1"></i> {{ $label }}</button>
        <a href="{{ $back }}" class="link-secondary">Hủy</a>
    </div>
@elseif (!($m && $m->exists))
    {{-- Tạo mới: chưa có gì để "xuất bản" → thanh Lưu / Hủy dính ở cuối form (layout in ra cuối nội dung) --}}
    @push('mx-formbar')
    <div class="mx-form-bar">
        <button type="button" data-mx-submit @if (!empty($form)) data-form="{{ $form }}" @endif class="btn btn-primary"><i class="bi bi-check-circle me-1"></i> {{ $label }}</button>
        <a href="{{ $back }}" class="btn btn-outline-secondary">{{ __('Hủy') }}</a>
    </div>
    @endpush
@else
    <div class="card mx-publish">
        <div class="card-header"><h3 class="card-title"><i class="bi bi-send me-1"></i> Xuất bản</h3></div>
        @if ($m && $m->exists)
        <div class="card-body py-2 small text-muted">
            @if ($m->created_at)<div><i class="bi bi-calendar-plus me-1"></i> Tạo: <span class="text-body">{{ $m->created_at->format('d/m/Y H:i') }}</span></div>@endif
            @if ($m->updated_at)<div><i class="bi bi-clock-history me-1"></i> Cập nhật: <span class="text-body">{{ $m->updated_at->format('d/m/Y H:i') }}</span></div>@endif
        </div>
        @endif
        <div class="card-footer d-flex justify-content-between align-items-center bg-body-tertiary">
            <a href="{{ $back }}" class="link-secondary text-decoration-none"><i class="bi bi-arrow-left me-1"></i> Hủy</a>
            <button type="submit" @if (!empty($form)) form="{{ $form }}" @endif class="btn btn-primary"><i class="bi bi-check-circle me-1"></i> {{ $label }}</button>
        </div>
    </div>
@endif
