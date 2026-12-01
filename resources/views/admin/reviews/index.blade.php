@extends('admin.layouts.app')
@section('title', 'Đánh giá khách hàng')
@section('breadcrumb')<li class="breadcrumb-item active">Đánh giá khách hàng</li>@endsection

@section('content')
<div class="card">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">
            <h3 class="card-title">Đánh giá khách hàng</h3>
            <a href="{{ route('admin.reviews.create') }}" class="btn btn-primary"><i class="bi bi-plus-circle me-1"></i> Thêm đánh giá</a>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead><tr><th>Người đánh giá</th><th>Chức danh</th><th>Sao</th><th>Thứ tự</th><th>Trạng thái</th><th width="130">Thao tác</th></tr></thead>
                <tbody>
                    @forelse($rows as $row)
                    <tr>
                        <td><strong>{{ $row->author }}</strong><div class="small text-muted">{{ \Illuminate\Support\Str::limit($row->t('content', $adminLang), 80) }}</div></td>
                        <td>{{ $row->t('role', $adminLang) }}</td><td>{{ $row->rating }} ★</td><td>{{ $row->sort }}</td>
                        <td>@if($row->is_active)<span class="badge bg-success">Hiện</span>@else<span class="badge bg-secondary">Ẩn</span>@endif</td>
                        <td>
                            <a href="{{ route('admin.reviews.edit', $row) }}" class="btn btn-sm btn-info"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('admin.reviews.destroy', $row) }}" method="POST" class="d-inline" onsubmit="return confirm('Xóa mục này?')">@csrf @method('DELETE')<button class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button></form>
                        </td>
                    </tr>
                    @empty<tr><td colspan="9" class="text-center text-muted">Chưa có đánh giá</td></tr>@endforelse
                </tbody>
            </table>
        </div>
        {{ $rows->links() }}
    </div>
</div>
@endsection
