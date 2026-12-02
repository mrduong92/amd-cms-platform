@extends('admin.layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="row">
        @foreach ([['Yêu cầu hôm nay', $today, 'primary', 'telephone-inbound'], ['Mới, chưa gọi lại', $counts['new'] ?? 0, 'danger', 'exclamation-circle'], ['Đã báo giá', $counts['quoted'] ?? 0, 'warning', 'receipt'], ['Chốt đơn', $counts['won'] ?? 0, 'success', 'check2-circle']] as [$label, $value, $color, $icon])
        <div class="col-lg-3 col-6">
            <div class="small-box text-bg-{{ $color }}">
                <div class="inner"><h3>{{ $value }}</h3><p><i class="bi bi-{{ $icon }}"></i> {{ $label }}</p></div>
                <a href="{{ route('admin.quote-requests.index') }}" class="small-box-footer">Xem chi tiết <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>
        @endforeach
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between"><h3 class="card-title">Yêu cầu mới nhất</h3><a href="{{ route('admin.quote-requests.index') }}">Xem tất cả</a></div>
                <div class="table-responsive"><table class="table mb-0 align-middle"><tbody>
                    @forelse ($latest as $r)
                        <tr>
                            <td><a href="{{ route('admin.quote-requests.show', $r) }}" class="fw-bold">#{{ $r->id }} · {{ $r->phone }}</a><div class="small text-muted"><span>{{ $r->name }}</span> · {{ __(':n sản phẩm', ['n' => $r->items->count()]) }}</div></td>
                            <td>@include('admin.quote-requests.status', ['s' => $r->status])</td>
                            <td class="text-end text-muted">{{ $r->created_at->diffForHumans() }}</td>
                        </tr>
                    @empty<tr><td class="text-center text-muted py-4">Chưa có yêu cầu.</td></tr>@endforelse
                </tbody></table></div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header"><h3 class="card-title">Sản phẩm được quan tâm nhiều nhất</h3></div>
                <ul class="list-group list-group-flush">
                    @forelse ($topProducts as $t)<li class="list-group-item d-flex justify-content-between"><span>{{ $t->product_name }}</span><b>{{ __(':n lượt', ['n' => $t->n]) }}</b></li>
                    @empty<li class="list-group-item text-center text-muted py-4">Chưa có dữ liệu.</li>@endforelse
                </ul>
            </div>
            <div class="card"><div class="card-body d-flex gap-2 flex-wrap">
                <a href="{{ route('admin.products.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-circle"></i> Thêm sản phẩm</a>
                <a href="{{ route('admin.posts.create') }}" class="btn btn-outline-primary btn-sm"><i class="bi bi-plus-circle"></i> Thêm bài viết</a>
                <a href="{{ route('home') }}" target="_blank" class="btn btn-outline-secondary btn-sm"><i class="bi bi-box-arrow-up-right"></i> Xem website</a>
            </div></div>
        </div>
    </div>
@endsection
