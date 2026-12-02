@extends('admin.layouts.app')
@section('title', __('Yêu cầu #:n', ['n' => $r->id]))
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('admin.quote-requests.index') }}">Yêu cầu báo giá</a></li><li class="breadcrumb-item active">#{{ $r->id }}</li>@endsection

@section('content')
<div class="row">
  <div class="col-lg-8">
    <div class="card"><div class="card-header"><h3 class="card-title">Thông tin khách @include('admin.quote-requests.status', ['s' => $r->status])</h3></div>
      <div class="card-body">
        <p><b>SĐT:</b> <a href="tel:{{ $r->phone }}">{{ $r->phone }}</a> · <a target="_blank" href="https://zalo.me/{{ preg_replace('/\D/', '', $r->phone) }}">Mở Zalo</a></p>
        <p><b>Tên:</b> <span>{{ $r->name ?: '—' }}</span> · <b>Email:</b> {{ $r->email ?: '—' }}</p>
        <p><b>Nguồn:</b> <span>{{ \App\Models\QuoteRequest::SOURCES[$r->source] ?? $r->source }}</span> · <b>Ngôn ngữ:</b> {{ strtoupper($r->lang) }} · <b>Gửi lúc:</b> {{ $r->created_at->format('d/m/Y H:i') }}</p>
        @if ($r->note)<p><b>Ghi chú của khách:</b> {{ $r->note }}</p>@endif
        @if ($r->extra)<p><b>Thông tin thêm:</b> @foreach ($r->extra as $k => $v)@if ($v)<span class="badge bg-light text-dark border">{{ ['shop' => 'Cửa hàng', 'province' => 'Tỉnh', 'ctype' => 'Loại khách'][$k] ?? $k }}: {{ $v }}</span> @endif @endforeach</p>@endif
      </div></div>
    @if ($r->tracking)
    @php $t = $r->tracking; $lbl = fn ($k) => \App\Models\QuoteRequest::CHANNELS[$k] ?? $k; @endphp
    <div class="card"><div class="card-header"><h3 class="card-title"><i class="bi bi-signpost-split me-1"></i> Nguồn khách (tracking)</h3></div>
      <div class="card-body small">
        <p class="mb-2"><b>Kênh gần nhất:</b> <span class="badge {{ str_ends_with($t['channel'] ?? '', '-ads') ? 'text-bg-warning' : 'text-bg-light border' }}">{{ $lbl($t['channel'] ?? 'direct') }}</span>
          @if (!empty($t['first_channel']) && $t['first_channel'] !== ($t['channel'] ?? null)) · <b>Lần đầu đến từ:</b> {{ $lbl($t['first_channel']) }}@endif</p>
        @foreach (['last' => 'Lần gần nhất', 'first' => 'Lần đầu tiên'] as $k => $title)
          @if (!empty($t[$k]))
          <p class="mb-1 fw-semibold">{{ $title }}</p>
          <ul class="list-unstyled ms-2 text-muted">
            @foreach (['utm_source' => 'utm_source', 'utm_medium' => 'utm_medium', 'utm_campaign' => 'utm_campaign', 'utm_term' => 'utm_term', 'utm_content' => 'utm_content', 'gclid' => 'gclid', 'fbclid' => 'fbclid', 'ttclid' => 'ttclid', 'referrer' => 'Trang giới thiệu', 'landing' => 'Trang đầu vào', 'at' => 'Thời điểm'] as $f => $fl)
              @if (!empty($t[$k][$f]))<li><span class="text-body">{{ $fl }}:</span> <span class="text-break">{{ $t[$k][$f] }}</span></li>@endif
            @endforeach
          </ul>
          @endif
        @endforeach
        @if (!empty($t['page']))<p class="mb-0"><b>Trang gửi form:</b> <span class="text-break">{{ $t['page'] }}</span></p>@endif
      </div></div>
    @endif
    <div class="card"><div class="card-header"><h3 class="card-title">Sản phẩm khách đã chọn</h3></div>
      <table class="table mb-0"><tbody>
        @forelse ($r->items as $i)<tr><td>{{ $i->product_name }}@if ($i->product)<a class="ms-2 small" target="_blank" href="{{ route('product', $i->product->slug) }}">xem</a>@endif</td><td>{{ $i->spec ?: '—' }}</td><td class="text-end fw-bold">x{{ $i->quantity }}</td></tr>
        @empty<tr><td class="text-center text-muted">Khách không chọn sản phẩm.</td></tr>@endforelse
      </tbody></table></div>
    <div class="card"><div class="card-header"><h3 class="card-title">Thông báo Zalo</h3></div>
      <ul class="list-group list-group-flush">
        @forelse ($r->zaloLogs as $z)<li class="list-group-item"><b>{{ $z->recipient }}</b> <span class="badge bg-{{ $z->status === 'sent' ? 'success' : ($z->status === 'failed' ? 'danger' : 'secondary') }}">{{ $z->status }}</span>@if ($z->response && $z->status === 'failed')<div class="small text-danger">{{ $z->response }}</div>@endif<pre class="small text-muted mb-0" style="white-space:pre-wrap;font-family:inherit">{{ $z->message }}</pre></li>
        @empty<li class="list-group-item text-center text-muted">Chưa có thông báo.</li>@endforelse
      </ul></div>
  </div>
  <div class="col-lg-4">
    <form method="POST" action="{{ route('admin.quote-requests.update', $r) }}" class="card">@csrf @method('PUT')
      <div class="card-header"><h3 class="card-title">Xử lý</h3></div>
      <div class="card-body">
        <div class="mb-3"><label class="form-label fw-semibold">Trạng thái</label><select name="status" class="form-select">@foreach (\App\Models\QuoteRequest::STATUSES as $k => $v)<option value="{{ $k }}" @selected($r->status === $k)>{{ $v }}</option>@endforeach</select></div>
        <div class="mb-3"><label class="form-label fw-semibold">Nhân viên phụ trách</label><select name="assigned_to" class="form-select"><option value="">— Chưa giao —</option>@foreach ($staff as $u)<option value="{{ $u->id }}" @selected($r->assigned_to === $u->id)>{{ $u->name }}</option>@endforeach</select></div>
        <div class="mb-3"><label class="form-label fw-semibold">Ghi chú nội bộ (khách không thấy)</label><textarea name="staff_note" rows="5" class="form-control">{{ $r->staff_note }}</textarea></div>
        <button class="btn btn-primary w-100"><i class="bi bi-check-circle me-1"></i> Lưu</button>
      </div>
    </form>
  </div>
</div>
@endsection
