@extends('admin.layouts.app')
@section('title', 'Tài liệu')
@section('breadcrumb')<li class="breadcrumb-item active">Tài liệu</li>@endsection

@section('content')
<div class="card">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">
            <h3 class="card-title">Tài liệu</h3>
            <a href="{{ route('admin.documents.create') }}" class="btn btn-primary"><i class="bi bi-plus-circle me-1"></i> Thêm tài liệu</a>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead><tr><th>Tên tài liệu</th><th>Loại</th><th>Sản phẩm</th><th>File</th><th>Thứ tự</th><th width="130">Thao tác</th></tr></thead>
                <tbody>
                    @forelse($rows as $row)
                    <tr>
                        <td><strong>{{ $row->t('title', $adminLang) }}</strong></td>
                        <td><span class="badge bg-info">{{ config('mixiang.document_types')[$row->type] ?? $row->type }}</span></td>
                        <td>{{ $row->product?->t('name', $adminLang) ?: '—' }}</td>
                        <td><a href="{{ $row->url() }}" target="_blank"><i class="bi bi-file-earmark-arrow-down"></i> Xem</a></td>
                        <td>{{ $row->sort }}</td>
                        <td>
                            <a href="{{ route('admin.documents.edit', $row) }}" class="btn btn-sm btn-info"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('admin.documents.destroy', $row) }}" method="POST" class="d-inline" onsubmit="return confirm('Xóa mục này?')">@csrf @method('DELETE')<button class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button></form>
                        </td>
                    </tr>
                    @empty<tr><td colspan="9" class="text-center text-muted">Chưa có tài liệu</td></tr>@endforelse
                </tbody>
            </table>
        </div>
        {{ $rows->links() }}
    </div>
</div>
@endsection
