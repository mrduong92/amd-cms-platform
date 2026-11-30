{{-- Bản dịch EN / 中文 cho một model. Tham số: $model (có thể chưa lưu), $fields = Model::TRANSLATABLE, $note (tuỳ chọn) --}}
@php
  $tr = $model->translations ?? [];
  $uid = 'tr'.substr(md5(uniqid('', true)), 0, 6);
  $langs = ['en' => 'English', 'zh' => '中文'];
  $labels = ['name' => 'Tên', 'title' => 'Tiêu đề', 'short_description' => 'Mô tả ngắn', 'description' => 'Mô tả chi tiết', 'guide' => 'Hướng dẫn thi công', 'specs' => 'Thông số kỹ thuật (mỗi dòng "Tên: giá trị")', 'excerpt' => 'Tóm tắt', 'content' => 'Nội dung', 'subtitle' => 'Dòng nhỏ phía trên', 'hint' => 'Mô tả ngắn'];
@endphp
<div class="card translations-card" id="{{ $uid }}">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h3 class="card-title mb-0"><i class="bi bi-translate me-1"></i> Bản dịch (English / 中文)</h3>
    <button type="button" class="btn btn-sm btn-outline-primary" data-autotranslate><i class="bi bi-magic me-1"></i> Dịch tự động từ tiếng Việt</button>
  </div>
  <div class="card-body">
    <p class="text-muted small mb-2">Bản tiếng Việt là phần nhập chính ở trên. Ô nào để trống thì website dùng bản tiếng Việt. <span class="text-danger" data-msg></span></p>
    <ul class="nav nav-tabs" role="tablist">
      @foreach ($langs as $code => $ln)
        <li class="nav-item"><button type="button" class="nav-link {{ $loop->first ? 'active' : '' }}" data-bs-toggle="tab" data-bs-target="#{{ $uid }}-{{ $code }}" data-lang-tab="{{ $code }}">{{ $ln }}</button></li>
      @endforeach
    </ul>
    <div class="tab-content pt-3">
      @foreach ($langs as $code => $ln)
        <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}" id="{{ $uid }}-{{ $code }}">
          @foreach ($fields as $name => $type)
            @php $val = old("translations.$code.$name", $tr[$code][$name] ?? ''); $fid = "$uid-$code-$name"; @endphp
            <div class="mb-3">
              <label class="form-label" for="{{ $fid }}">{{ $labels[$name] ?? $name }}</label>
              @if ($type === 'text')<input class="form-control" id="{{ $fid }}" name="translations[{{ $code }}][{{ $name }}]" value="{{ $val }}" data-field="{{ $name }}" data-lang="{{ $code }}">
              @else<textarea class="form-control {{ $type === 'editor' ? 'tr-editor' : '' }}" id="{{ $fid }}" rows="{{ $type === 'editor' ? 8 : 3 }}" name="translations[{{ $code }}][{{ $name }}]" data-field="{{ $name }}" data-lang="{{ $code }}" data-type="{{ $type }}">{{ $val }}</textarea>@endif
            </div>
          @endforeach
        </div>
      @endforeach
    </div>
  </div>
</div>
@once
@push('scripts')
<script>
  // Soạn thảo trong tab dịch chỉ khởi tạo khi mở tab (TinyMCE không vẽ đúng trong tab đang ẩn)
  document.addEventListener('shown.bs.tab', function (e) {
    const pane = document.querySelector(e.target.dataset.bsTarget);
    if (pane) pane.querySelectorAll('textarea.tr-editor').forEach(t => { if (window.tinymce && !tinymce.get(t.id)) initTinyMCE('#' + t.id); });
  });
  document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.translations-card').forEach(card => {
      const first = card.querySelector('.tab-pane.active');
      if (first) first.querySelectorAll('textarea.tr-editor').forEach(t => { if (window.tinymce && !tinymce.get(t.id)) initTinyMCE('#' + t.id); });
      card.querySelector('[data-autotranslate]').addEventListener('click', async function () {
        const msg = card.querySelector('[data-msg]'); msg.textContent = '';
        const form = card.closest('form'), keys = [], texts = [], types = [];
        const fieldNames = [...new Set([...card.querySelectorAll('[data-field]')].map(e => e.dataset.field))];
        for (const f of fieldNames) {
          const src = form.querySelector(`[name="${f}"]:not([name^="translations"])`); if (!src) continue;
          const v = (window.tinymce && tinymce.get(src.id)) ? tinymce.get(src.id).getContent() : src.value;
          if (v && v.replace(/<[^>]*>/g, '').trim()) { keys.push(f); texts.push(v); types.push(src.classList.contains('tinymce-editor') ? 'html' : 'text'); }
        }
        if (!texts.length) { msg.textContent = 'Hãy nhập tiếng Việt trước.'; return; }
        const call = async (fmt) => {
          const idx = types.map((t, i) => t === fmt ? i : -1).filter(i => i >= 0); if (!idx.length) return {};
          const res = await fetch(@json(route('admin.translate')), { method: 'POST', headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': window.csrfToken }, body: JSON.stringify({ texts: idx.map(i => texts[i]), format: fmt }) });
          const d = await res.json(); if (!res.ok) throw (d.error || 'Lỗi dịch.');
          const out = {}; idx.forEach((i, j) => out[keys[i]] = { en: d.en[j], zh: d.zh[j] }); return out;
        };
        try {
          const r = Object.assign({}, await call('text'), await call('html'));
          for (const [f, v] of Object.entries(r)) for (const l of ['en', 'zh']) {
            const el = card.querySelector(`[data-field="${f}"][data-lang="${l}"]`); if (!el) continue;
            if (window.tinymce && tinymce.get(el.id)) tinymce.get(el.id).setContent(v[l]); else el.value = v[l];
          }
        } catch (e) { msg.textContent = String(e); }
      });
    });
  });
</script>
@endpush
@endonce
