@extends('admin.layouts.app')
@section('title', 'Nội dung trang chủ')
@section('breadcrumb')<li class="breadcrumb-item active">Nội dung trang chủ</li>@endsection

@section('content')
@php $langs = ['vi' => 'Tiếng Việt', 'en' => 'English', 'zh' => '中文']; @endphp
<p class="text-muted">Sửa các đoạn chữ cố định trên trang chủ. <b>Để trống</b> ô nào thì website dùng chữ mặc định (hiện mờ trong ô). Ô English/中文 để trống sẽ dùng bản dịch có sẵn hoặc bản tiếng Việt.
  <span class="ms-2">Dịch tự động đã dùng tháng này: {{ number_format($usage['chars']) }} / {{ number_format($usage['limit']) }} ký tự.</span></p>
<form method="POST" action="{{ route('admin.content.update') }}">@csrf @method('PUT')
  <div class="accordion" id="contentAcc">
  @foreach ($groups as $gname => $items)
    <div class="accordion-item">
      <h2 class="accordion-header"><button class="accordion-button {{ $loop->first ? '' : 'collapsed' }}" type="button" data-bs-toggle="collapse" data-bs-target="#g{{ $loop->index }}">{{ $gname }} <span class="text-muted ms-2 small">({{ count($items) }} mục)</span></button></h2>
      <div id="g{{ $loop->index }}" class="accordion-collapse collapse {{ $loop->first ? 'show' : '' }}" data-bs-parent="#contentAcc">
        <div class="accordion-body">
        @foreach ($items as $key => [$label, $default, $kind])
          @php $raw = setting('content.'.$key); $val = is_string($raw) && $raw !== '' ? (json_decode($raw, true) ?: []) : []; @endphp
          <div class="mb-4 tri-field" data-tri="c-{{ $key }}">
            <label class="form-label fw-semibold">{{ $label }}</label>
            @foreach ($langs as $code => $ln)
              <div class="input-group mb-1"><span class="input-group-text" style="width:110px">{{ $ln }}</span>
                @if ($kind === 'text')<textarea class="form-control" rows="2" name="c[{{ $key }}][{{ $code }}]" data-lang="{{ $code }}" placeholder="{{ $code === 'vi' ? $default : '' }}">{{ $val[$code] ?? '' }}</textarea>
                @else<input class="form-control" name="c[{{ $key }}][{{ $code }}]" value="{{ $val[$code] ?? '' }}" data-lang="{{ $code }}" placeholder="{{ $code === 'vi' ? $default : '' }}">@endif
              </div>
            @endforeach
            <button type="button" class="btn btn-link btn-sm p-0" data-tri-translate><i class="bi bi-magic"></i> Dịch tự động từ tiếng Việt</button> <span class="text-danger small" data-msg></span>
          </div>
        @endforeach
        </div>
      </div>
    </div>
  @endforeach
  </div>
  <div class="mt-3"><button class="btn btn-primary"><i class="bi bi-check-circle me-1"></i> Lưu nội dung</button></div>
</form>
@push('scripts')
<script>
  // Dịch tự động: lấy chữ tiếng Việt đang nhập, hoặc chữ mặc định (placeholder) nếu để trống
  document.addEventListener('click', async function (e) {
    const b = e.target.closest('[data-tri-translate]'); if (!b || !b.closest('form[action*="content"]')) return;
    e.stopImmediatePropagation();
    const box = b.closest('.tri-field'), viEl = box.querySelector('[data-lang=vi]'), vi = (viEl.value || viEl.placeholder).trim(), msg = box.querySelector('[data-msg]'); msg.textContent = '';
    const res = await fetch(@json(route('admin.translate')), { method: 'POST', headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': window.csrfToken }, body: JSON.stringify({ texts: [vi] }) });
    const d = await res.json(); if (!res.ok) { msg.textContent = d.error || 'Lỗi dịch.'; return; }
    box.querySelector('[data-lang=en]').value = d.en[0]; box.querySelector('[data-lang=zh]').value = d.zh[0];
  }, true);
</script>
@endpush
@endsection
