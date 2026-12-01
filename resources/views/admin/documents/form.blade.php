@extends('admin.layouts.app')
@section('title', $item->exists ? 'Sửa tài liệu' : 'Thêm tài liệu')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('admin.documents.index') }}">tài liệu</a></li><li class="breadcrumb-item active">{{ $item->exists ? 'Sửa' : 'Thêm mới' }}</li>@endsection

@section('content')
<form action="{{ $item->exists ? route('admin.documents.update', $item) : route('admin.documents.store') }}" method="POST">
    @csrf
    @if ($item->exists) @method('PUT') @endif
    <div class="row"><div class="col-lg-8"><div class="card"><div class="card-body">
        @include('admin.partials.tri-field', ['name' => 'title', 'label' => 'Tên tài liệu', 'value' => $item->title, 'required' => true])
        <div class="mb-3">
            <label class="form-label fw-semibold" for="type">Loại</label>
            <select class="form-select" id="type" name="type">
                @foreach (collect(config('mixiang.document_types'))->except('cert') as $k => $l)<option value="{{ $k }}" @selected(old('type', $item->type) === $k)>{{ $l }}</option>@endforeach
            </select>
            <small class="text-muted">Chứng chỉ có màn riêng ở menu <b>Sản phẩm → Chứng chỉ</b>. Bảng giá đại lý chỉ hiện sau khi khách đăng ký đại lý.</small>
        </div>
        @include('admin.partials.file-picker', ['id' => 'file', 'name' => 'file', 'value' => $item->file, 'type' => 'file', 'label' => 'File (PDF hoặc ảnh scan)'])
        <div class="mb-3">
            <label class="form-label fw-semibold" for="product_id">Gắn với sản phẩm (không bắt buộc)</label>
            <select class="form-select" id="product_id" name="product_id"><option value="">— Không —</option>
                @foreach (\App\Models\Product::orderBy('order')->get() as $p)<option value="{{ $p->id }}" @selected((string) old('product_id', $item->product_id) === (string) $p->id)>{{ $p->name }}</option>@endforeach
            </select>
            <small class="text-muted">MSDS / TDS gắn với sản phẩm để khách tải đúng tài liệu.</small>
        </div>
        <div class="mb-3"><label class="form-label fw-semibold" for="sort">Thứ tự</label><input type="number" min="0" class="form-control" id="sort" name="sort" value="{{ old('sort', $item->sort ?? 0) }}" style="max-width:120px"></div>
    </div></div></div>
    <div class="col-lg-4"><div class="card mx-side-sticky"><div class="card-body">
        <button type="submit" class="btn btn-primary w-100 mb-2"><i class="bi bi-check-circle me-1"></i> Lưu</button>
        <a href="{{ route('admin.documents.index') }}" class="btn btn-secondary w-100"><i class="bi bi-x-circle me-1"></i> Hủy</a>
    </div></div></div></div>
</form>
@endsection
