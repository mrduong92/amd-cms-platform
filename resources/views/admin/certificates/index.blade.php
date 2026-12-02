@extends('admin.layouts.app')
@section('title', 'Chứng chỉ & hồ sơ chất lượng')
@section('breadcrumb')<li class="breadcrumb-item active">Chứng chỉ</li>@endsection

@section('content')
<div class="row g-3">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title mb-0">{{ __('Chứng chỉ & hồ sơ chất lượng') }} ({{ $rows->count() }})</h3>
                <a href="{{ route('admin.certificates.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-circle me-1"></i> Thêm chứng chỉ</a>
            </div>
            <div class="card-body">
                @if ($rows->isEmpty())
                    <p class="text-muted mb-0">Chưa có chứng chỉ nào — website đang hiển thị khung giữ chỗ. Thêm ảnh scan ở khung bên phải để hiện lên trang chủ.</p>
                @else
                <div class="row row-cols-2 row-cols-md-3 g-3">
                    @foreach ($rows as $c)
                    @php $pdf = str_ends_with(strtolower($c->file), '.pdf'); @endphp
                    <div class="col">
                        <div class="card h-100 border">
                            <div class="bg-light d-flex align-items-center justify-content-center" style="height:190px;overflow:hidden">
                                @if ($c->previewUrl())<a href="{{ $c->url() }}" target="_blank" class="position-relative"><img src="{{ $c->previewUrl() }}" alt="" style="max-height:190px;max-width:100%;object-fit:contain">@if ($pdf)<span class="badge text-bg-danger position-absolute top-0 end-0 m-1">PDF</span>@endif</a>
                                @else<a href="{{ $c->url() }}" target="_blank" class="text-center text-danger text-decoration-none"><i class="bi bi-file-earmark-pdf" style="font-size:3.5rem"></i><div class="small">PDF — chưa có ảnh xem trước</div></a>@endif
                            </div>
                            <div class="card-body p-2">
                                <div class="fw-semibold small">{{ $c->t('title', $adminLang) }}</div>
                                <div class="text-muted small">{{ __('Thứ tự: :n', ['n' => $c->sort]) }}</div>
                            </div>
                            <div class="card-footer p-2 d-flex gap-1">
                                <a href="{{ route('admin.certificates.edit', $c) }}" class="btn btn-sm btn-info flex-fill"><i class="bi bi-pencil"></i> Sửa</a>
                                <form action="{{ route('admin.certificates.destroy', $c) }}" method="POST" onsubmit="return confirm('Xóa chứng chỉ này?')">@csrf @method('DELETE')<button class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button></form>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @endif
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header"><h3 class="card-title mb-0">Tải nhiều file cùng lúc</h3></div>
            <div class="card-body">
                <form action="{{ route('admin.certificates.bulk') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="file" name="files[]" multiple accept=".jpg,.jpeg,.png,.webp,.pdf,image/*,application/pdf" class="form-control @error('files') is-invalid @enderror @error('files.*') is-invalid @enderror" required>
                    @error('files')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    @error('files.*')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    <small class="text-muted d-block mt-2">Chọn nhiều ảnh scan (JPG/PNG/WEBP, khổ A4 dọc là đẹp nhất) hoặc PDF, tối đa 30 file, mỗi file 12MB. Tên lấy từ tên file — bấm "Sửa" để đặt tên chuẩn và thêm bản dịch.</small>
                    <button class="btn btn-primary w-100 mt-3"><i class="bi bi-upload me-1"></i> Tải lên</button>
                </form>
            </div>
        </div>
        <div class="alert alert-info small mt-3 mb-0"><i class="bi bi-info-circle me-1"></i> Chứng chỉ hiện ở khối <b>"Chứng chỉ &amp; hồ sơ chất lượng"</b> trên trang chủ (bấm vào ảnh để xem lớn) và ở trang Tài liệu. Tiêu đề khối sửa ở <b>Trang chủ &amp; menu → Nội dung trang chủ</b>.</div>
    </div>
</div>
@endsection
