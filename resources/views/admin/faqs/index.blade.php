@extends('admin.layouts.app')
@section('title', 'Hỏi đáp (FAQ)')
@section('breadcrumb')<li class="breadcrumb-item active">Hỏi đáp (FAQ)</li>@endsection

@section('content')
<div class="card">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">
            <h3 class="card-title">Hỏi đáp thường gặp</h3>
            <a href="{{ route('admin.faqs.create') }}" class="btn btn-primary"><i class="bi bi-plus-circle me-1"></i> Thêm câu hỏi</a>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead><tr><th>Câu hỏi</th><th>Thứ tự</th><th>Trạng thái</th><th width="130">Thao tác</th></tr></thead>
                <tbody>
                    @forelse($rows as $row)
                    <tr>
                        <td><strong>{{ $row->t('question', $adminLang) }}</strong><div class="small text-muted">{{ \Illuminate\Support\Str::limit($row->t('answer', $adminLang), 100) }}</div></td>
                        <td>{{ $row->sort }}</td>
                        <td>@if($row->is_active)<span class="badge bg-success">Hiện</span>@else<span class="badge bg-secondary">Ẩn</span>@endif</td>
                        <td>
                            <a href="{{ route('admin.faqs.edit', $row) }}" class="btn btn-sm btn-info"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('admin.faqs.destroy', $row) }}" method="POST" class="d-inline" onsubmit="return confirm('Xóa câu hỏi này?')">@csrf @method('DELETE')<button class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button></form>
                        </td>
                    </tr>
                    @empty<tr><td colspan="4" class="text-center text-muted">Chưa có câu hỏi</td></tr>@endforelse
                </tbody>
            </table>
        </div>
        {{ $rows->links() }}
    </div>
</div>
@endsection
