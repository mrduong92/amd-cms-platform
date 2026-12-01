@extends('admin.layouts.app')
@section('title', $item->exists ? 'Sửa video' : 'Thêm video')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('admin.videos.index') }}">video</a></li><li class="breadcrumb-item active">{{ $item->exists ? 'Sửa' : 'Thêm mới' }}</li>@endsection

@section('content')
<form action="{{ $item->exists ? route('admin.videos.update', $item) : route('admin.videos.store') }}" method="POST">
    @csrf
    @if ($item->exists) @method('PUT') @endif
    <div class="row"><div class="col-lg-8"><div class="card"><div class="card-body">
        @include('admin.partials.tri-field', ['name' => 'title', 'label' => 'Tiêu đề', 'value' => $item->title, 'required' => true])
        @include('admin.partials.tri-field', ['name' => 'description', 'label' => 'Mô tả', 'value' => $item->description, 'type' => 'textarea'])
        <div class="row">
            <div class="col-md-4 mb-3"><label class="form-label fw-semibold" for="duration">Thời lượng (VD 02:45)</label><input class="form-control" id="duration" name="duration" value="{{ old('duration', $item->duration) }}"></div>
            <div class="col-md-8 mb-3"><label class="form-label fw-semibold" for="url">Link video (Facebook/YouTube)</label><input class="form-control" id="url" name="url" value="{{ old('url', $item->url) }}"></div>
        </div>
        @include('admin.partials.file-picker', ['id' => 'image', 'name' => 'image', 'value' => $item->image, 'type' => 'image', 'label' => 'Ảnh bìa'])
        <div class="row">
            <div class="col-md-3 mb-3"><label class="form-label fw-semibold" for="sort">Thứ tự</label><input type="number" min="0" class="form-control" id="sort" name="sort" value="{{ old('sort', $item->sort ?? 0) }}"></div>
            <div class="col-md-4 mb-3 d-flex align-items-end"><div class="form-check form-switch"><input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" @checked(old('is_active', $item->exists ? $item->is_active : true))><label class="form-check-label" for="is_active">Hiển thị</label></div></div>
        </div>
    </div></div></div>
    <div class="col-lg-4"><div class="card"><div class="card-body">
        <button type="submit" class="btn btn-primary w-100 mb-2"><i class="bi bi-check-circle me-1"></i> Lưu</button>
        <a href="{{ route('admin.videos.index') }}" class="btn btn-secondary w-100"><i class="bi bi-x-circle me-1"></i> Hủy</a>
    </div></div></div></div>
</form>
@endsection
