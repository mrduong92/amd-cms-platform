@extends('admin.layouts.app')
@section('title', $item->exists ? 'Sửa đánh giá' : 'Thêm đánh giá')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('admin.reviews.index') }}">đánh giá</a></li><li class="breadcrumb-item active">{{ $item->exists ? 'Sửa' : 'Thêm mới' }}</li>@endsection

@section('content')
<form action="{{ $item->exists ? route('admin.reviews.update', $item) : route('admin.reviews.store') }}" method="POST">
    @csrf
    @if ($item->exists) @method('PUT') @endif
    <div class="row"><div class="col-lg-8"><div class="card"><div class="card-body">
        <div class="mb-3"><label class="form-label fw-semibold" for="author">Tên người đánh giá <span class="text-danger">*</span></label><input class="form-control" id="author" name="author" value="{{ old('author', $item->author) }}" required></div>
        @include('admin.partials.tri-field', ['name' => 'role', 'label' => 'Chức danh / nơi ở', 'value' => $item->role])
        @include('admin.partials.tri-field', ['name' => 'content', 'label' => 'Nội dung', 'value' => $item->content, 'type' => 'textarea', 'required' => true])
        <div class="row">
            <div class="col-md-3 mb-3"><label class="form-label fw-semibold" for="rating">Số sao (1-5)</label><input type="number" min="1" max="5" class="form-control" id="rating" name="rating" value="{{ old('rating', $item->rating ?? 5) }}"></div>
            <div class="col-md-3 mb-3"><label class="form-label fw-semibold" for="sort">Thứ tự</label><input type="number" min="0" class="form-control" id="sort" name="sort" value="{{ old('sort', $item->sort ?? 0) }}"></div>
            <div class="col-md-4 mb-3 d-flex align-items-end"><div class="form-check form-switch"><input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" @checked(old('is_active', $item->exists ? $item->is_active : true))><label class="form-check-label" for="is_active">Hiển thị</label></div></div>
        </div>
    </div></div></div>
    <div class="col-lg-4"><div class="card mx-side-sticky"><div class="card-body">
        <button type="submit" class="btn btn-primary w-100 mb-2"><i class="bi bi-check-circle me-1"></i> Lưu</button>
        <a href="{{ route('admin.reviews.index') }}" class="btn btn-secondary w-100"><i class="bi bi-x-circle me-1"></i> Hủy</a>
    </div></div></div></div>
</form>
@endsection
