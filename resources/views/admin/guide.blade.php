@extends('admin.layouts.app')
@section('title', 'Hướng dẫn sử dụng')
@section('breadcrumb')<li class="breadcrumb-item active">Hướng dẫn sử dụng</li>@endsection

@section('content')
<style>
  .guide h1{font-size:1.6rem;font-weight:800;margin-bottom:.5rem}.guide h2{font-size:1.25rem;font-weight:800;margin:2rem 0 .6rem;padding-top:1rem;border-top:1px solid #e2e8f0}.guide h3{font-size:1.05rem;font-weight:700;margin:1.2rem 0 .4rem}
  .guide p,.guide li{line-height:1.75}.guide ul{list-style:disc;padding-left:1.4rem;margin:.5rem 0}.guide ol{list-style:decimal;padding-left:1.4rem;margin:.5rem 0}
  .guide table{width:100%;border-collapse:collapse;margin:.8rem 0;font-size:.9rem}.guide th,.guide td{border:1px solid #e2e8f0;padding:.5rem .75rem;text-align:left;vertical-align:top}.guide th{background:#f8fafc}
  .guide blockquote{border-left:4px solid #0d6efd;background:#eff6ff;padding:.6rem 1rem;margin:1rem 0;border-radius:.25rem}.guide code{background:#f1f5f9;padding:.1rem .35rem;border-radius:.25rem;font-size:.85em}
</style>
<div class="card"><div class="card-body p-4 guide" style="max-width:960px">{!! $html !!}</div></div>
@endsection
