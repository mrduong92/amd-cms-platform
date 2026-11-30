{{-- Popup toàn màn hình cho "Sản phẩm nổi bật" (kiểu trang runway / nike-orbit). Mở bằng MXPopup.open(id, trigger, {ids, onClose}). --}}
<style>
  #px { padding: 0; border: 0; margin: 0; width: 100vw; max-width: none; height: 100vh; height: 100dvh; max-height: none; background: #fff; color: #0E1116; overflow: hidden; }
  #px[open] { display: block; animation: px-in .28s cubic-bezier(.2,.8,.3,1) both; }
  #px.px-closing { animation: px-out .18s ease-in both; }
  #px::backdrop { background: #fff; }
  @keyframes px-in { from { opacity: 0; transform: scale(.985); } to { opacity: 1; transform: none; } }
  @keyframes px-out { to { opacity: 0; transform: scale(.99); } }
  #px-body { height: 100%; display: grid; grid-template-columns: minmax(0, 1.15fr) minmax(0, .85fr); }
  .px-stage { background: radial-gradient(ellipse at 50% 55%, #fff 0%, #F1F6FA 55%, #D5E7F2 100%); display: flex; flex-direction: column; align-items: center; padding: 88px 48px 28px; gap: 20px; position: relative; min-height: 0; }
  .px-main { flex: 1; min-height: 0; width: 100%; display: flex; align-items: center; justify-content: center; }
  .px-main img { max-width: 100%; max-height: 100%; width: min(100%, 560px); height: auto; object-fit: contain; animation: px-img .45s cubic-bezier(.2,.8,.3,1) both; }
  .px-main img.px-cut { mix-blend-mode: multiply; filter: drop-shadow(0 28px 22px rgba(14,17,22,.16)); }
  .px-main img.px-photo { width: auto; max-height: 100%; border-radius: 12px; box-shadow: 0 12px 40px rgba(14,17,22,.14); background: #fff; }
  .px-thumbs { display: flex; gap: 10px; justify-content: center; flex-wrap: nowrap; overflow-x: auto; max-width: 100%; padding: 4px; }
  .px-thumb { flex: none; width: 64px; height: 64px; border-radius: 12px; border: 2px solid transparent; background: #fff; padding: 0; overflow: hidden; cursor: pointer; opacity: .7; transition: opacity .15s, border-color .15s, transform .15s; }
  .px-thumb img { width: 100%; height: 100%; object-fit: cover; object-position: top; display: block; }
  .px-thumb.px-cut img { object-fit: contain; padding: 4px; }
  .px-thumb:hover { opacity: 1; }
  .px-thumb[aria-current="true"] { opacity: 1; border-color: #0E1116; }
  .px-thumb:focus-visible { outline: 2px solid #1261A6; outline-offset: 2px; }
  @keyframes px-img { from { opacity: 0; transform: translateY(16px) scale(.96); } to { opacity: 1; transform: none; } }
  .px-info { overflow-y: auto; padding: 96px 56px 48px 48px; display: flex; flex-direction: column; gap: 24px; }
  @media (max-width: 899.98px) {
    #px-body { grid-template-columns: 1fr; grid-template-rows: minmax(200px, 38vh) 1fr; }
    .px-stage { padding: 72px 20px 12px; gap: 12px; }
    .px-thumb { width: 52px; height: 52px; }
    .px-info { padding: 24px 20px 40px; }
  }
  @media (prefers-reduced-motion: reduce) { #px[open], #px.px-closing, .px-stage img { animation: none; } }
</style>
<dialog id="px" aria-labelledby="px-title">
  <div class="absolute top-0 inset-x-0 z-10 flex items-center justify-between gap-3 px-4 sm:px-8 h-20 pointer-events-none">
    <div class="flex items-center gap-2 pointer-events-auto">
      <button type="button" data-px-nav="-1" id="px-prev" aria-label="Sản phẩm trước" class="w-11 h-11 rounded-full bg-surface/90 border border-outline-variant flex items-center justify-center hover:border-primary active:scale-95 transition"><span class="material-symbols-outlined" aria-hidden="true">arrow_back</span></button>
      <button type="button" data-px-nav="1" id="px-next" aria-label="Sản phẩm tiếp theo" class="w-11 h-11 rounded-full bg-surface/90 border border-outline-variant flex items-center justify-center hover:border-primary active:scale-95 transition"><span class="material-symbols-outlined" aria-hidden="true">arrow_forward</span></button>
      <span id="px-count" class="ml-2 font-label text-label-md text-on-surface-variant tabular-nums"></span>
    </div>
    <button type="button" data-px-close aria-label="Đóng" class="pointer-events-auto w-11 h-11 rounded-full bg-surface/90 border border-outline-variant flex items-center justify-center hover:bg-surface-container-low active:scale-95 transition"><span class="material-symbols-outlined" aria-hidden="true">close</span></button>
  </div>
  <div id="px-body"></div>
</dialog>
<script>
(function () {
  var dlg = document.getElementById('px'), body = document.getElementById('px-body'), last = null, cur = null, size = null, ids = null, idx = 0, onClose = null;
  function pill(s, on) {
    return '<button type="button" data-size="' + mxEsc(s) + '" aria-pressed="' + on + '" class="px-size px-4 py-2 rounded-full border font-label text-label-md transition-colors ' +
      (on ? 'bg-on-surface text-surface border-on-surface' : 'bg-surface text-on-surface border-outline-variant hover:border-on-surface') + '">' + mxEsc(s) + '</button>';
  }
  var gal = [];
  function mainImg(p, u) {
    if (!u) return '<span class="flex flex-col items-center gap-2 text-on-surface-variant"><span class="w-14 h-14 rounded-full bg-on-surface text-surface flex items-center justify-center font-display">M</span><span class="font-label text-label-sm">' + T('Ảnh đang cập nhật') + '</span></span>';
    var cut = u === p.img || u === p.thumb;
    return '<img src="' + u + '" alt="' + mxEsc(p.name) + '" class="' + (cut ? 'px-cut' : 'px-photo') + '"' + (cut ? ' onload="if (this.naturalWidth < 600) this.style.maxWidth = Math.round(this.naturalWidth * 2.2) + \'px\'"' : '') + '>';
  }
  function render(p) {
    gal = (p.gallery && p.gallery.length) ? p.gallery : [];
    var thumbs = gal.length > 1 ? '<div class="px-thumbs" role="group" aria-label="' + T('Ảnh sản phẩm') + '">' + gal.map(function (u, k) {
      var cut = u === p.img || u === p.thumb;
      return '<button type="button" class="px-thumb' + (cut ? ' px-cut' : '') + '" data-gal="' + k + '" aria-current="' + (k === 0) + '" aria-label="' + T('Ảnh') + ' ' + (k + 1) + '"><img src="' + u + '" alt="" loading="lazy"></button>';
    }).join('') + '</div>' : '';
    var media = '<div class="px-main" id="px-main">' + mainImg(p, gal[0]) + '</div>' + thumbs;
    var specs = (p.specs || []).map(function (r) {
      return '<div class="flex justify-between gap-4 py-2 border-b border-outline-variant/70 text-body-md"><dt class="text-on-surface-variant shrink-0">' + mxEsc(r[0]) + '</dt><dd class="text-right font-semibold">' + mxEsc(r[1]) + '</dd></div>';
    }).join('');
    var docs = (p.docs || []).map(function (d) {
      return '<a href="' + d.url + '" target="_blank" rel="noopener" class="flex items-center gap-2 px-3 py-2 rounded-xl border border-outline-variant hover:border-primary font-label text-label-md"><span class="material-symbols-outlined text-primary text-[18px]" aria-hidden="true">picture_as_pdf</span><span class="flex-1">' + mxEsc(d.title) + '</span><span class="material-symbols-outlined text-[18px]" aria-hidden="true">download</span></a>';
    }).join('');
    body.innerHTML =
      '<div class="px-stage">' + media + '</div>' +
      '<div class="px-info">' +
        '<div class="flex flex-col gap-2"><span class="font-label text-label-md text-primary">' + mxEsc(p.cat || '') + '</span>' +
        '<h2 id="px-title" class="font-headline text-headline-lg-mobile lg:text-headline-lg text-on-surface text-balance">' + mxEsc(p.name) + '</h2>' +
        (p.ex ? '<p class="text-body-lg text-on-surface-variant">' + mxEsc(p.ex) + '</p>' : '') + '</div>' +
        '<div class="flex flex-col gap-2"><span class="font-label text-label-md text-on-surface">' + T('Quy cách') + '</span><div class="flex flex-wrap gap-2" role="group">' +
          p.sizes.map(function (s, k) { return pill(s, k === 0); }).join('') + '</div></div>' +
        '<div class="flex items-center gap-3">' +
          '<div class="mx-qty flex items-center rounded-full border border-outline-variant h-12"><button type="button" data-q="-1" aria-label="' + T('Giảm số lượng') + '" class="w-11 h-12 text-xl text-on-surface-variant hover:text-primary">−</button>' +
          '<input id="px-qty" type="number" min="1" value="1" inputmode="numeric" aria-label="' + T('Số lượng') + '" class="w-12 h-12 p-0 border-0 bg-transparent text-center text-body-md tabular-nums focus:ring-0">' +
          '<button type="button" data-q="1" aria-label="' + T('Tăng số lượng') + '" class="w-11 h-12 text-xl text-on-surface-variant hover:text-primary">+</button></div>' +
          '<button type="button" id="px-add" class="flex-1 inline-flex items-center justify-center gap-2 min-h-[48px] px-6 rounded-full bg-primary text-on-primary font-label text-label-lg hover:bg-primary-hover transition-colors"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">add</span><span>' + T('Thêm vào báo giá') + '</span></button></div>' +
        '<p id="px-done" hidden class="flex items-center gap-2 text-success font-label text-label-md"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">check_circle</span>' + T('Đã thêm vào danh sách') +
          ' · <button type="button" id="px-open-list" class="underline">' + T('Xem danh sách') + '</button></p>' +
        (specs ? '<div><h3 class="font-title text-title-md text-on-surface mb-1">' + T('Thông số kỹ thuật') + '</h3><dl>' + specs + '</dl></div>' : '') +
        (p.guide ? '<div><h3 class="font-title text-title-md text-on-surface mb-1">' + T('Hướng dẫn thi công') + '</h3><p class="text-body-md text-on-surface-variant whitespace-pre-line leading-7">' + mxEsc(p.guide) + '</p></div>' : '') +
        (docs ? '<div class="flex flex-col gap-2"><h3 class="font-title text-title-md text-on-surface">' + T('Tài liệu') + '</h3>' + docs + '</div>' : '') +
        '<a href="' + p.url + '" class="inline-flex items-center gap-1 font-label text-label-lg text-primary hover:underline self-start">' + T('Xem trang chi tiết đầy đủ') + '<span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span></a>' +
      '</div>';
    var nav = ids && ids.length > 1;
    document.getElementById('px-prev').hidden = document.getElementById('px-next').hidden = !nav;
    document.getElementById('px-count').textContent = nav ? ((idx + 1 < 10 ? '0' : '') + (idx + 1) + ' / ' + (ids.length < 10 ? '0' : '') + ids.length) : '';
  }
  function show(id) {
    var p = mxProduct(String(id)); if (!p) return false;
    cur = p; size = p.sizes[0]; render(p); return true;
  }
  function open(id, trigger, opt) {
    opt = opt || {};
    ids = opt.ids || null; onClose = opt.onClose || null;
    idx = ids ? Math.max(0, ids.indexOf(String(id))) : 0;
    last = trigger || document.activeElement;
    if (!show(id)) return false;
    if (!dlg.open) dlg.showModal();
    document.body.style.overflow = 'hidden';
    return true;
  }
  function step(d) {
    if (!ids || ids.length < 2) return;
    idx = (idx + d + ids.length) % ids.length; show(ids[idx]);
    var info = body.querySelector('.px-info'); if (info) info.scrollTop = 0;
  }
  function close() {
    if (!dlg.open) return;
    dlg.classList.add('px-closing');
    setTimeout(function () {
      dlg.classList.remove('px-closing'); dlg.close(); document.body.style.overflow = '';
      if (onClose && ids) onClose(idx);
      if (last && last.focus && document.contains(last)) { try { last.focus({ preventScroll: true }); } catch (e) {} }
    }, 170);
  }
  dlg.addEventListener('cancel', function (e) { e.preventDefault(); close(); });                       // Esc
  dlg.addEventListener('keydown', function (e) { if (e.key === 'ArrowRight') step(1); else if (e.key === 'ArrowLeft') step(-1); });
  dlg.addEventListener('click', function (e) {
    var t = e.target;
    if (t.closest('[data-px-close]')) { close(); return; }
    var nv = t.closest('[data-px-nav]'); if (nv) { step(+nv.dataset.pxNav); return; }
    var gb = t.closest('[data-gal]');
    if (gb) {
      var k = +gb.dataset.gal;
      document.getElementById('px-main').innerHTML = mainImg(cur, gal[k]);
      [].forEach.call(body.querySelectorAll('.px-thumb'), function (b, j) { b.setAttribute('aria-current', j === k); });
      return;
    }
    var sz = t.closest('.px-size');
    if (sz) { size = sz.dataset.size; [].forEach.call(body.querySelectorAll('.px-size'), function (b) { var on = b === sz; b.setAttribute('aria-pressed', on); b.className = 'px-size px-4 py-2 rounded-full border font-label text-label-md transition-colors ' + (on ? 'bg-on-surface text-surface border-on-surface' : 'bg-surface text-on-surface border-outline-variant hover:border-on-surface'); }); return; }
    var q = t.closest('[data-q]');
    if (q) { var i = document.getElementById('px-qty'); i.value = Math.max(1, (parseInt(i.value, 10) || 1) + (+q.dataset.q)); return; }
    if (t.closest('#px-add')) {
      MXQ.add(cur.id, size, Math.max(1, parseInt(document.getElementById('px-qty').value, 10) || 1));
      var b = document.getElementById('px-add'); b.classList.add('!bg-success'); b.querySelector('.material-symbols-outlined').textContent = 'check';
      document.getElementById('px-done').hidden = false; return;
    }
    if (t.closest('#px-open-list')) { close(); setTimeout(function () { mxOpenQuote(); }, 190); }
  });
  window.MXPopup = { open: open, close: close };
})();
</script>
