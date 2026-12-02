@extends('admin.layouts.app')
@section('title', 'Hướng dẫn sử dụng')
@section('breadcrumb')<li class="breadcrumb-item active">Hướng dẫn sử dụng</li>@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-2">
    <p class="text-muted mb-0 small">Hướng dẫn có ảnh minh họa cho từng màn hình. Dùng mục lục bên trái để chuyển nhanh.</p>
    <a href="{{ route('admin.guide.doc') }}" target="_blank" rel="noopener" class="btn btn-outline-primary btn-sm"><i class="bi bi-box-arrow-up-right me-1"></i> Mở toàn màn hình / in</a>
</div>
<div class="card"><iframe src="{{ route('admin.guide.doc') }}" title="Hướng dẫn sử dụng" style="width:100%;height:calc(100vh - 190px);min-height:480px;border:0;border-radius:.375rem"></iframe></div>
@endsection
