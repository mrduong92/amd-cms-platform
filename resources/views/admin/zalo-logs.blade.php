@extends('admin.layouts.app')
@section('title', 'Nhật ký Zalo')
@section('breadcrumb')<li class="breadcrumb-item active">Nhật ký Zalo</li>@endsection

@section('content')
<p class="text-muted">Mọi tin báo yêu cầu mới được ghi lại ở đây: sent = đã gửi, failed = lỗi (xem lý do màu đỏ), dry-run = chế độ thử (ZALO_DRY_RUN=true), chưa gửi thật.</p>
<div class="card"><ul class="list-group list-group-flush">
  @forelse ($rows as $z)
    <li class="list-group-item">
      <div class="d-flex justify-content-between"><b>{{ $z->recipient }} @if ($z->quote_request_id)· <a href="{{ route('admin.quote-requests.show', $z->quote_request_id) }}">yêu cầu #{{ $z->quote_request_id }}</a>@endif</b>
        <span class="text-muted">{{ $z->created_at->format('d/m H:i') }} · <span class="badge bg-{{ $z->status === 'sent' ? 'success' : ($z->status === 'failed' ? 'danger' : 'secondary') }}">{{ $z->status }}</span></span></div>
      @if ($z->response && $z->status === 'failed')<div class="small text-danger">{{ $z->response }}</div>@endif
      <pre class="small text-muted mb-0" style="white-space:pre-wrap;font-family:inherit">{{ $z->message }}</pre>
    </li>
  @empty<li class="list-group-item text-center text-muted">Chưa có thông báo.</li>@endforelse
</ul></div>{{ $rows->links() }}
@endsection
