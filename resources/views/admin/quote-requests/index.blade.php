@extends('admin.layouts.app')
@section('title', 'Yêu cầu báo giá')
@section('breadcrumb')<li class="breadcrumb-item active">Yêu cầu báo giá</li>@endsection

@section('content')
<div class="card mb-3"><div class="card-body">
    <form method="GET" class="row g-2">
        <div class="col-md-4"><input name="q" value="{{ request('q') }}" class="form-control" placeholder="Số điện thoại hoặc tên"></div>
        <div class="col-md-3"><select name="status" class="form-select"><option value="">Mọi trạng thái</option>@foreach (\App\Models\QuoteRequest::STATUSES as $k => $v)<option value="{{ $k }}" @selected(request('status') === $k)>{{ $v }}</option>@endforeach</select></div>
        <div class="col-md-3"><select name="source" class="form-select"><option value="">Mọi nguồn</option>@foreach (\App\Models\QuoteRequest::SOURCES as $k => $v)<option value="{{ $k }}" @selected(request('source') === $k)>{{ $v }}</option>@endforeach</select></div>
        <div class="col-md-2"><button class="btn btn-primary w-100"><i class="bi bi-search"></i> Lọc</button></div>
    </form>
</div></div>
<div class="card"><div class="card-body"><div class="table-responsive">
    <table class="table table-hover align-middle">
        <thead><tr><th>#</th><th>Khách</th><th>Sản phẩm chọn</th><th>Nguồn</th><th>Trạng thái</th><th>Phụ trách</th><th>Thời gian</th></tr></thead>
        <tbody>
        @forelse ($rows as $r)
            <tr>
                <td>{{ $r->id }}</td>
                <td><a href="{{ route('admin.quote-requests.show', $r) }}" class="fw-bold">{{ $r->phone }}</a><div class="small text-muted">{{ $r->name ?: $r->email }}</div></td>
                <td style="max-width:320px">{{ $r->items->pluck('product_name')->take(3)->implode(', ') ?: '—' }}@if ($r->items->count() > 3) <span class="text-muted">+{{ $r->items->count() - 3 }}</span>@endif</td>
                <td>{{ \App\Models\QuoteRequest::SOURCES[$r->source] ?? $r->source }}</td>
                <td>@include('admin.quote-requests.status', ['s' => $r->status])</td>
                <td>{{ $r->assignee?->name ?? '—' }}</td>
                <td class="text-muted">{{ $r->created_at->format('d/m H:i') }}</td>
            </tr>
        @empty<tr><td colspan="7" class="text-center text-muted">Chưa có yêu cầu nào.</td></tr>@endforelse
        </tbody>
    </table></div>{{ $rows->links() }}</div></div>
@endsection
