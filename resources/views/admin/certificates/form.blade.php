@extends('admin.layouts.app')
@section('title', $item->exists ? 'Sửa chứng chỉ' : 'Thêm chứng chỉ')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('admin.certificates.index') }}">Chứng chỉ</a></li><li class="breadcrumb-item active">{{ $item->exists ? 'Sửa' : 'Thêm mới' }}</li>@endsection

@section('content')
<form action="{{ $item->exists ? route('admin.certificates.update', $item) : route('admin.certificates.store') }}" method="POST">
    @csrf
    @if ($item->exists) @method('PUT') @endif
    <div class="row"><div class="col-lg-8"><div class="card"><div class="card-body">
        @include('admin.partials.tri-field', ['name' => 'title', 'label' => 'Tên chứng chỉ', 'value' => $item->title, 'required' => true])
        @include('admin.partials.file-picker', ['id' => 'file', 'name' => 'file', 'value' => $item->file, 'type' => 'file', 'label' => 'File chứng chỉ (ảnh scan hoặc PDF)', 'help' => 'Ảnh JPG/PNG khổ A4 dọc hiển thị đẹp nhất. Nếu chọn PDF, khách bấm sẽ mở PDF ở tab mới.'])
        @include('admin.partials.file-picker', ['id' => 'preview', 'name' => 'preview', 'value' => $item->preview, 'type' => 'image', 'label' => 'Ảnh xem trước (dành cho file PDF)', 'help' => 'Nếu file là PDF, chọn một ảnh chụp trang đầu (hoặc trang giấy chứng nhận) để hiện ở trang chủ; khách bấm vào ảnh sẽ có nút "Mở PDF đầy đủ". Bỏ trống: hiện biểu tượng PDF.'])
        <div class="mb-3"><label class="form-label fw-semibold" for="sort">Thứ tự (số nhỏ hiện trước)</label><input type="number" min="0" class="form-control" id="sort" name="sort" value="{{ old('sort', $item->sort ?? 0) }}" style="max-width:120px"></div>
    </div></div></div>
    <div class="col-lg-4"><div class="card mx-side-sticky"><div class="card-body">
        <button type="submit" class="btn btn-primary w-100 mb-2"><i class="bi bi-check-circle me-1"></i> Lưu</button>
        <a href="{{ route('admin.certificates.index') }}" class="btn btn-secondary w-100"><i class="bi bi-x-circle me-1"></i> Hủy</a>
    </div></div></div></div>
</form>
@endsection
