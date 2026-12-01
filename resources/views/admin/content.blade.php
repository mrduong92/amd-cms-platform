@extends('admin.layouts.app')
@section('title', 'Nội dung trang chủ')
@section('breadcrumb')<li class="breadcrumb-item active">Nội dung trang chủ</li>@endsection

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet">
<datalist id="mx-icons">@foreach (['sell','inventory_2','description','support_agent','warehouse','construction','percent','local_shipping','account_balance_wallet','shopping_bag','call','handshake','verified','category','star','thumb_up','shield','water_drop','roofing','format_paint','build','payments','schedule','public','groups','workspace_premium','handyman','inventory','recycling','science'] as $ic)<option value="{{ $ic }}">@endforeach</datalist>
<style>
  .mx-sec { scroll-margin-top: 5rem; }
  .mx-sec > .card-header { background: #e8f0f8; border-bottom: 1px solid #c9d8e8; }
  .mx-sec > .card-header .card-title { color: #0f3a64; font-weight: 600; }
  .mx-subhead { font-weight: 600; color: #0f3a64; border-left: 3px solid #0F4C81; padding-left: .6rem; margin: 1.25rem 0 .75rem; display: flex; align-items: center; gap: .5rem; flex-wrap: wrap; }
  .mx-item:hover { border-color: #9db8d4 !important; }
  .mx-secnav a { font-size: .9rem; }
  .mx-secnav a.active { background: #0F4C81; border-color: #0F4C81; color: #fff; }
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

<script>
(function () {
  var uidN = 0;
  function items(list) { return list.querySelectorAll(':scope > .mx-items > .mx-item'); }
  function refresh(list) {
    var its = items(list), max = parseInt(list.dataset.max, 10) || 99;
    its.forEach(function (it, i) {
      it.querySelector('.mx-no').textContent = i + 1;
      var t = it.querySelector('[data-lang=vi]'); var s = it.querySelector('.mx-sum');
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
  // Menu bên trái: tô sáng khối đang xem
  var links = document.querySelectorAll('.mx-secnav a');
  function spy() {
    var cur = null; document.querySelectorAll('.mx-sec').forEach(function (s) { if (s.getBoundingClientRect().top < 140) cur = s.id; });
    links.forEach(function (a) { a.classList.toggle('active', a.getAttribute('href') === '#' + cur); });
  }
  window.addEventListener('scroll', spy, { passive: true }); spy();
})();
</script>
@endsection
