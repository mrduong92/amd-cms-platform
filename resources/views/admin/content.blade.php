@extends('admin.layouts.app')
@section('title', 'Nội dung trang chủ')
@section('breadcrumb')<li class="breadcrumb-item active">Nội dung trang chủ</li>@endsection

@section('content')
@php $langs = ['vi' => 'Tiếng Việt', 'en' => 'English', 'zh' => '中文']; @endphp
<p class="text-muted">Sửa các đoạn chữ cố định trên trang chủ. <b>Để trống</b> ô nào thì website dùng chữ mặc định (hiện mờ trong ô). Ô English/中文 để trống sẽ dùng bản dịch có sẵn hoặc bản tiếng Việt.
  <span class="ms-2">{{ __('Dịch tự động đã dùng tháng này: :a / :b ký tự.', ['a' => number_format($usage['chars']), 'b' => number_format($usage['limit'])]) }}</span></p>
<style>
  /* Tiêu đề mỗi nhóm có nền riêng để tách khỏi phần nội dung bên dưới */
  #contentAcc .accordion-item { border: 1px solid #c9d8e8; border-radius: .5rem; overflow: hidden; margin-bottom: .6rem; }
  #contentAcc .accordion-button { background: #e8f0f8; color: #0f3a64; font-weight: 600; box-shadow: none; }
  #contentAcc .accordion-button:hover { background: #dde9f5; }
  #contentAcc .accordion-button:not(.collapsed) { background: #cfe0f1; color: #0a2f55; border-bottom: 1px solid #b7cde3; }
  #contentAcc .accordion-body { background: #fff; padding-top: 1.25rem; }
  #contentAcc .accordion-button .text-muted { color: #5a7590 !important; }
</style>
<form method="POST" action="{{ route('admin.content.update') }}">@csrf @method('PUT')
  <div class="accordion" id="contentAcc">
  @foreach ($groups as $gname => $items)
    <div class="accordion-item">
      <h2 class="accordion-header"><button class="accordion-button {{ $loop->first ? '' : 'collapsed' }}" type="button" data-bs-toggle="collapse" data-bs-target="#g{{ $loop->index }}">{{ $gname }} <span class="text-muted ms-2 small">({{ __(':n mục', ['n' => count($items)]) }})</span></button></h2>
      <div id="g{{ $loop->index }}" class="accordion-collapse collapse {{ $loop->first ? 'show' : '' }}" data-bs-parent="#contentAcc">
        <div class="accordion-body">
        @foreach ($items as $key => [$label, $default, $kind])
          @php $raw = setting('content.'.$key); $val = is_string($raw) && $raw !== '' ? (json_decode($raw, true) ?: []) : []; @endphp
          <div class="mb-4">
            @include('admin.partials.tri-field', ['name' => 'c['.$key.']', 'label' => $label, 'value' => $val, 'type' => $kind === 'text' ? 'textarea' : 'text', 'placeholder' => $default])
          </div>
        @endforeach
        </div>
      </div>
    </div>
  @endforeach
  </div>
  <div class="mt-3"><button class="btn btn-primary"><i class="bi bi-check-circle me-1"></i> Lưu nội dung</button></div>
</form>

@endsection
