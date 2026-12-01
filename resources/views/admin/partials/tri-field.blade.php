{{-- Ô nhập 3 ngôn ngữ cho cột JSON {"vi","en","zh"}. Tham số: $name, $label, $value (mảng|null), $type = text|textarea, $required --}}
@php $val = old($name, is_array($value ?? null) ? $value : []); $type = $type ?? 'text'; $uid = 'tri-'.preg_replace('/\W/', '', $name).substr(md5($name.microtime()), 0, 4); @endphp
<div class="mb-3 tri-field" data-tri="{{ $uid }}">
  <label class="form-label fw-semibold">{{ $label }} @if (!empty($required))<span class="text-danger">*</span>@endif</label>
  @foreach (['vi' => 'Tiếng Việt', 'en' => 'English', 'zh' => '中文'] as $code => $ln)
    <div class="input-group mb-1">
      <span class="input-group-text" style="width: 110px;">{{ $ln }}</span>
      @if ($type === 'textarea')<textarea class="form-control" rows="2" name="{{ $name }}[{{ $code }}]" data-lang="{{ $code }}" @if ($code === 'vi' && !empty($required)) required @endif>{{ $val[$code] ?? '' }}</textarea>
      @else<input type="text" class="form-control" name="{{ $name }}[{{ $code }}]" value="{{ $val[$code] ?? '' }}" data-lang="{{ $code }}" @if ($code === 'vi' && !empty($required)) required @endif>@endif
    </div>
  @endforeach
  <button type="button" class="btn btn-link btn-sm p-0" data-tri-translate><i class="bi bi-magic"></i> Dịch tự động từ tiếng Việt</button> <span class="text-danger small" data-msg></span>
</div>
@once
@push('scripts')
<script>
  document.addEventListener('click', async function (e) {
    const b = e.target.closest('[data-tri-translate]'); if (!b) return;
    const box = b.closest('.tri-field'), msg = box.querySelector('[data-msg]'), vi = box.querySelector('[data-lang=vi]').value.trim(); msg.textContent = '';
    if (!vi) { msg.textContent = 'Hãy nhập tiếng Việt trước.'; return; }
    const res = await fetch(@json(route('admin.translate')), { method: 'POST', headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': window.csrfToken }, body: JSON.stringify({ texts: [vi] }) });
    const d = await res.json(); if (!res.ok) { msg.textContent = d.error || 'Lỗi dịch.'; return; }
    box.querySelector('[data-lang=en]').value = d.en[0]; box.querySelector('[data-lang=zh]').value = d.zh[0];
  });
</script>
@endpush
@endonce
