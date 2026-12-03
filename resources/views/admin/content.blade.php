@extends('admin.layouts.app')
@section('title', 'Nội dung trang chủ')
@section('breadcrumb')<li class="breadcrumb-item active">Nội dung trang chủ</li>@endsection

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet">
<style>.mx-icg{display:grid;grid-template-columns:repeat(auto-fill,minmax(92px,1fr));gap:.4rem}.mx-icb{display:flex;flex-direction:column;align-items:center;gap:.25rem;padding:.55rem .25rem;border:1px solid var(--bs-border-color);border-radius:.5rem;background:var(--bs-body-bg);cursor:pointer;min-width:0}.mx-icb:hover,.mx-icb.on{border-color:#0F4C81;background:#e8f0f8}.mx-icb .material-symbols-outlined{font-size:28px;color:#0F4C81}.mx-icb small{font-size:.68rem;line-height:1.1;max-width:100%;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;color:#667}</style>
<style>
  .mx-subhead { font-weight: 600; color: #0f3a64; border-left: 3px solid #0F4C81; padding-left: .6rem; margin: 1.25rem 0 .75rem; display: flex; align-items: center; gap: .5rem; flex-wrap: wrap; }
  .mx-item:hover { border-color: #9db8d4 !important; }
</style>
<p class="text-muted mb-3">{{ __('Sửa chữ trên trang chủ theo từng khối, đúng thứ tự trên trang. Ô để trống = website dùng chữ mặc định (hiện mờ trong ô). Các mục lặp (lý do, quyền lợi, bước…) thêm/bớt/đổi thứ tự bằng nút bên dưới. Đổi ngôn ngữ ở góc trên để nhập bản English / 中文.') }}
  <span class="ms-1">{{ __('Dịch tự động đã dùng tháng này: :a / :b ký tự.', ['a' => number_format($usage['chars']), 'b' => number_format($usage['limit'])]) }}</span></p>

<form method="POST" action="{{ route('admin.content.update') }}" id="content-form">@csrf @method('PUT')
  <div class="row">
    <div class="col-lg-3 col-xl-2 mx-side d-none d-lg-block">
      <div class="list-group mx-secnav">
        @foreach ($sections as $sec)
          <a href="#sec-{{ $sec['id'] }}" class="list-group-item list-group-item-action py-2"><i class="bi {{ $sec['icon'] }} me-2"></i>{{ __($sec['title']) }}</a>
        @endforeach
      </div>
    </div>
    <div class="col-lg-9 col-xl-10">
      @foreach ($sections as $sec)
        <div class="card mx-sec" id="sec-{{ $sec['id'] }}">
          <div class="card-header"><h3 class="card-title"><i class="bi {{ $sec['icon'] }} me-2"></i>{{ __($sec['title']) }}</h3></div>
          <div class="card-body">
            @if (!empty($sec['hint']))<p class="text-muted small mb-3">{{ __($sec['hint']) }}</p>@endif

            @if (!empty($sec['hero']))
              <div class="mx-subhead">{{ __('Slide banner') }} <span class="badge text-bg-secondary mx-count"></span></div>
              <input type="hidden" name="has_hero" value="1">
              <div class="mx-list" data-mx-list data-max="8">
                <div class="mx-items">
                  @foreach ($slides as $s)
                    @include('admin.partials.content-item', ['kind' => 'hero', 'uid' => 's'.$s->id, 'item' => [
                      'id' => $s->id, 'image' => $s->image,
                      'subtitle' => ['vi' => $s->subtitle, 'en' => $s->translations['en']['subtitle'] ?? '', 'zh' => $s->translations['zh']['subtitle'] ?? ''],
                      'title' => ['vi' => $s->title, 'en' => $s->translations['en']['title'] ?? '', 'zh' => $s->translations['zh']['title'] ?? ''],
                      'description' => ['vi' => $s->description, 'en' => $s->translations['en']['description'] ?? '', 'zh' => $s->translations['zh']['description'] ?? ''],
                    ]])
                  @endforeach
                </div>
                <template>@include('admin.partials.content-item', ['kind' => 'hero', 'uid' => '__I__', 'item' => []])</template>
                <button type="button" class="btn btn-outline-primary btn-sm" data-mx-add><i class="bi bi-plus-lg me-1"></i> {{ __('Thêm slide') }}</button>
              </div>
              <hr class="my-4">
            @endif

            @if (!empty($sec['image']))
              <div class="row"><div class="col-md-6">
                @include('admin.partials.file-picker', ['id' => 'img-'.$sec['id'], 'name' => $sec['image'], 'value' => setting($sec['image']), 'type' => 'image', 'label' => $sec['image_label'] ?? 'Ảnh', 'help' => __('Để trống = dùng ảnh mặc định. Nên dùng ảnh ngang, tỉ lệ khoảng 4:3.')])
              </div></div>
            @endif

            @php $keys = $sec['keys'] ?? []; @endphp
            @if ($keys)
              <div class="row g-0 column-gap-3">
                @foreach ($keys as $key)
                  @php
                    [$label, $default, $kind] = $flat[$key];
                    if (!empty($sec['strip']) && str_contains($label, ' — ')) { $label = \Illuminate\Support\Str::after($label, ' — '); $label = mb_strtoupper(mb_substr($label, 0, 1)).mb_substr($label, 1); }
                    $raw = setting('content.'.$key); $val = is_string($raw) && $raw !== '' ? (json_decode($raw, true) ?: []) : [];
                  @endphp
                  <div class="{{ $kind === 'text' ? 'col-12' : 'col-md-6' }}">
                    @include('admin.partials.tri-field', ['name' => 'c['.$key.']', 'label' => $label, 'value' => $val, 'type' => $kind === 'text' ? 'textarea' : 'text', 'placeholder' => $default])
                  </div>
                @endforeach
              </div>
            @endif

            @if (!empty($sec['models']))
              @php
                $mk = $sec['models'];
                $mcfg = ['video' => ['Danh sách video', 'Thêm video', 'has_v', 12], 'review' => ['Danh sách đánh giá', 'Thêm đánh giá', 'has_r', 12], 'faq' => ['Danh sách câu hỏi', 'Thêm câu hỏi', 'has_q', 40]][$mk];
                $rows = ['video' => $videos, 'review' => $reviews, 'faq' => $faqs][$mk];
              @endphp
              <div class="mx-subhead">{{ __($mcfg[0]) }} <span class="badge text-bg-secondary mx-count"></span></div>
              <input type="hidden" name="{{ $mcfg[2] }}" value="1">
              <div class="mx-list" data-mx-list data-max="{{ $mcfg[3] }}">
                <div class="mx-items">
                  @foreach ($rows as $row)
                    @include('admin.partials.content-item', ['kind' => $mk, 'uid' => $mk[0].$row->id, 'item' => $row->toArray()])
                  @endforeach
                </div>
                <template>@include('admin.partials.content-item', ['kind' => $mk, 'uid' => '__I__', 'item' => []])</template>
                <button type="button" class="btn btn-outline-primary btn-sm" data-mx-add><i class="bi bi-plus-lg me-1"></i> {{ __($mcfg[1]) }}</button>
              </div>
            @endif

            @foreach ($sec['lists'] ?? [] as $ln)
              @php $def = $lists[$ln]; $lid = str_replace('.', '_', $ln); @endphp
              <div class="mx-subhead">{{ __($def['label']) }} <span class="badge text-bg-secondary mx-count"></span>
                <button type="button" class="btn btn-link btn-sm ms-auto p-0 text-decoration-none text-muted" data-mx-reset="{{ $lid }}"><i class="bi bi-arrow-counterclockwise me-1"></i>{{ __('Khôi phục mặc định') }}</button></div>
              <input type="hidden" name="has_list[{{ $lid }}]" value="1">
              <input type="hidden" name="reset[{{ $lid }}]" value="0" data-mx-reset-in="{{ $lid }}">
              <div class="mx-list" data-mx-list data-max="{{ $def['max'] }}">
                <div class="mx-items">
                  @foreach ($listItems[$ln] as $i => $it)
                    @include('admin.partials.content-item', ['kind' => 'list', 'uid' => 'i'.$i, 'def' => $def, 'name' => $ln, 'item' => $it])
                  @endforeach
                </div>
                <template>@include('admin.partials.content-item', ['kind' => 'list', 'uid' => '__I__', 'def' => $def, 'name' => $ln, 'item' => []])</template>
                <button type="button" class="btn btn-outline-primary btn-sm" data-mx-add><i class="bi bi-plus-lg me-1"></i> {{ __('Thêm :item', ['item' => mb_strtolower(__($def['item']))]) }}</button>
                <span class="text-muted small ms-2">{{ __('Tối đa :n mục', ['n' => $def['max']]) }}</span>
              </div>
            @endforeach
          </div>
        </div>
      @endforeach
    </div>
  </div>
  @include('admin.partials.publish-box', ['back' => route('admin.dashboard'), 'label' => 'Lưu nội dung', 'form' => 'content-form'])
</form>

<div class="modal fade" id="mx-icon-modal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title"><i class="bi bi-grid-3x3-gap me-2"></i>{{ __('Chọn icon') }}</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <input type="search" class="form-control mb-2" id="mx-icon-q" placeholder="{{ __('Tìm icon bằng tiếng Anh, ví dụ: truck, shield, phone, water…') }}" autocomplete="off">
        <div class="small text-muted mb-2" id="mx-icon-info"></div>
        <div class="mx-icg" id="mx-icon-grid"></div>
      </div>
      <div class="modal-footer small text-muted justify-content-between">
        <span>{{ __('Bộ icon Material Symbols (Google) — cùng bộ đang dùng trên website.') }}</span>
        <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">{{ __('Đóng') }}</button>
      </div>
    </div>
  </div>
</div>

<script>
(function () {
  var uidN = 0;
  function items(list) { return list.querySelectorAll(':scope > .mx-items > .mx-item'); }
  function refresh(list) {
    var its = items(list), max = parseInt(list.dataset.max, 10) || 99;
    its.forEach(function (it, i) {
      it.querySelector('.mx-no').textContent = i + 1;
      var t = it.querySelector('[data-mx-sum],[data-lang=vi]'); var s = it.querySelector('.mx-sum');
      if (s && t) s.textContent = (t.value || t.getAttribute('placeholder') || '').slice(0, 70);
      it.querySelector('[data-mx-up]').disabled = i === 0;
      it.querySelector('[data-mx-down]').disabled = i === its.length - 1;
    });
    var add = list.querySelector('[data-mx-add]'); if (add) add.disabled = its.length >= max;
    var head = list.previousElementSibling; while (head && !head.classList.contains('mx-subhead')) head = head.previousElementSibling;
    if (head) { var c = head.querySelector('.mx-count'); if (c) c.textContent = its.length; }
  }
  document.querySelectorAll('[data-mx-list]').forEach(refresh);

  document.addEventListener('click', function (e) {
    var add = e.target.closest('[data-mx-add]');
    if (add) {
      var list = add.closest('[data-mx-list]'), tpl = list.querySelector('template');
      var wrap = document.createElement('div'); wrap.innerHTML = tpl.innerHTML.split('__I__').join('n' + (++uidN) + Date.now().toString(36));
      var it = wrap.firstElementChild; list.querySelector('.mx-items').appendChild(it);
      if (window.mxRescan) window.mxRescan(it);
      refresh(list); var f = it.querySelector('input[type=text]:not([readonly]),textarea'); if (f) f.focus();
      return;
    }
    var it = e.target.closest('[data-mx-item]'); if (!it) {
      var r = e.target.closest('[data-mx-reset]');
      if (r && confirm(@json(__('Khôi phục danh sách này về nội dung mặc định? Các mục đã sửa sẽ mất sau khi bấm Lưu.')))) {
        document.querySelector('[data-mx-reset-in="' + r.dataset.mxReset + '"]').value = '1';
        document.getElementById('content-form').requestSubmit();
      }
      return;
    }
    var list = it.closest('[data-mx-list]');
    if (e.target.closest('[data-mx-del]')) { it.remove(); refresh(list); }
    else if (e.target.closest('[data-mx-up]') && it.previousElementSibling) { it.parentNode.insertBefore(it, it.previousElementSibling); refresh(list); }
    else if (e.target.closest('[data-mx-down]') && it.nextElementSibling) { it.parentNode.insertBefore(it.nextElementSibling, it); refresh(list); }
  });
  document.addEventListener('input', function (e) {
    var ic = e.target.closest('.mx-icon-in');
    if (ic) { ic.closest('.input-group').querySelector('.mx-ic').textContent = ic.value.trim(); return; }
    var it = e.target.closest('[data-mx-item]'); if (it) refresh(it.closest('[data-mx-list]'));
  });


  // ===== Video: lấy thời lượng / ảnh bìa / tiêu đề từ link =====
  document.addEventListener('click', async function (e) {
    var b = e.target.closest('[data-mx-vid-fetch]'); if (!b) return;
    var it = b.closest('[data-mx-item]'), url = it.querySelector('[data-mx-url]').value.trim(), note = it.querySelector('.mx-vid-note');
    function esc(t) { var d = document.createElement('div'); d.textContent = t; return d.innerHTML; }
    if (!url) { note.textContent = @json(__('Vui lòng dán link video trước.')); return; }
    b.disabled = true; var old = b.innerHTML; b.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> ' + esc(@json(__('Đang lấy…')));
    try {
      var r = await fetch(@json(route('admin.content.video-meta')), { method: 'POST', headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content }, body: JSON.stringify({ url: url }) });
      var m = await r.json(), got = [];
      if (m.url && m.url !== url) { it.querySelector('[data-mx-url]').value = m.url; got.push(@json(__('link video gốc'))); }
      if (m.duration) { it.querySelector('[data-mx-dur]').value = m.duration; got.push(@json(__('thời lượng')) + ' ' + m.duration); }
      if (m.image) { var inp = it.querySelector('input[name$="[image]"]'); inp.value = m.image; var pv = document.getElementById(inp.id + '_preview'); if (pv) { pv.src = m.image_url; pv.style.display = ''; } got.push(@json(__('ảnh bìa'))); }
      var t = it.querySelector('[data-lang=vi]'); if (m.title && t && !t.value.trim()) { t.value = m.title; t.dispatchEvent(new Event('input', { bubbles: true })); got.push(@json(__('tiêu đề'))); }
      note.innerHTML = (got.length ? '<span class="text-success">' + esc(@json(__('Đã điền:')) + ' ' + got.join(', ') + '.') + '</span> ' : '<span class="text-danger">' + esc(@json(__('Không lấy được thông tin nào.'))) + '</span> ') + esc((m.notes || []).join(' '));
    } catch (err) { note.innerHTML = '<span class="text-danger">' + esc(@json(__('Lỗi kết nối, thử lại.'))) + '</span>'; }
    b.disabled = false; b.innerHTML = old;
  });

  // ===== Bộ chọn icon (Material Symbols) =====
  var iconNames = null, iconTarget = null, iconModal = null;
  function renderIcons() {
    var q = document.getElementById('mx-icon-q').value.trim().toLowerCase().replace(/\s+/g, '_'), g = document.getElementById('mx-icon-grid');
    var cur = iconTarget ? iconTarget.value.trim() : '';
    var hit = (iconNames || []).filter(function (n) { return !q || n.indexOf(q) !== -1; });
    var show = hit.slice(0, 240);
    g.innerHTML = show.map(function (n) { return '<button type="button" class="mx-icb' + (n === cur ? ' on' : '') + '" data-name="' + n + '" title="' + n + '"><span class="material-symbols-outlined">' + n + '</span><small>' + n + '</small></button>'; }).join('');
    document.getElementById('mx-icon-info').textContent = hit.length > show.length ? (show.length + ' / ' + hit.length + ' — ' + @json(__('gõ thêm từ khóa để thu hẹp'))) : (hit.length + ' icon');
  }
  document.addEventListener('click', function (e) {
    var b = e.target.closest('[data-mx-icon-pick]');
    if (b) {
      iconTarget = b.closest('.input-group').querySelector('.mx-icon-in');
      iconModal = iconModal || new bootstrap.Modal(document.getElementById('mx-icon-modal'));
      iconModal.show();
      document.getElementById('mx-icon-q').value = '';
      (iconNames ? Promise.resolve() : fetch('/js/material-symbols.json').then(function (r) { return r.json(); }).then(function (j) { iconNames = j; })).then(renderIcons);
      return;
    }
    var p = e.target.closest('.mx-icb');
    if (p && iconTarget) {
      iconTarget.value = p.dataset.name; iconTarget.dispatchEvent(new Event('input', { bubbles: true }));
      iconModal.hide();
    }
  });
  document.getElementById('mx-icon-q').addEventListener('input', renderIcons);
  document.getElementById('mx-icon-modal').addEventListener('shown.bs.modal', function () { document.getElementById('mx-icon-q').focus(); });
})();
</script>
@endsection
