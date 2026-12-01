@extends('admin.layouts.app')
@section('title', 'Video thi công')
@section('breadcrumb')<li class="breadcrumb-item active">Video thi công</li>@endsection

@section('content')
<div class="card">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">
            <h3 class="card-title">Video thi công</h3>
            <a href="{{ route('admin.videos.create') }}" class="btn btn-primary"><i class="bi bi-plus-circle me-1"></i> Thêm video</a>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead><tr><th>Ảnh bìa</th><th>Tiêu đề</th><th>Thời lượng</th><th>Thứ tự</th><th>Trạng thái</th><th width="130">Thao tác</th></tr></thead>
                <tbody>
                    @forelse($rows as $row)
                    <tr>
                        <td><img src="{{ $row->imageUrl() }}" class="img-thumbnail" style="width:110px;height:64px;object-fit:cover"></td>
                        <td><strong>{{ $row->t('title', $adminLang) }}</strong></td><td>{{ $row->duration }}</td><td>{{ $row->sort }}</td>
                        <td>@if($row->is_active)<span class="badge bg-success">Hiện</span>@else<span class="badge bg-secondary">Ẩn</span>@endif</td>
                        <td>
                            <a href="{{ route('admin.videos.edit', $row) }}" class="btn btn-sm btn-info"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('admin.videos.destroy', $row) }}" method="POST" class="d-inline" onsubmit="return confirm('Xóa mục này?')">@csrf @method('DELETE')<button class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button></form>
                        </td>
                    </tr>
                    @empty<tr><td colspan="9" class="text-center text-muted">Chưa có video</td></tr>@endforelse
                </tbody>
            </table>
        </div>
        {{ $rows->links() }}
    </div>
</div>
@endsection
