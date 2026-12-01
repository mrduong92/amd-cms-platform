@extends('frontend.layouts.site')
@section('title', 'Mixiang Paint — '.__('Chống thấm. Bảo vệ. Giá tận xưởng.'))
@section('content')
@if ($banners->count())
      <section class="hero-pattern text-white relative overflow-hidden">
        <div class="max-w-[1440px] mx-auto px-page-margin py-12 lg:py-16 grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
          <div class="lg:col-span-7 flex flex-col gap-6 z-10">
            <div class="flex items-center gap-3">
              <span class="w-10 h-10 rounded-lg bg-white text-brand font-display font-extrabold text-[14px] flex items-center justify-center shrink-0">MX</span>
              <span id="hero-eyebrow" class="font-label text-[12px] font-bold tracking-[0.16em] uppercase text-white/90">{{ $banners[0]->t('subtitle') }}</span>
            </div>
            <h1 id="hero-title" class="font-display text-[34px] leading-[40px] lg:text-[52px] lg:leading-[58px] font-extrabold tracking-[-0.02em]">{!! preg_replace('/([^.<>]+\.)(\s+|$)/u', '<span class="inline-block">$1</span> ', hl($banners[0]->t('title'), 'hero-hl')) !!}</h1>
            <div class="rounded-2xl bg-white/10 border border-white/15 p-5 max-w-[620px]">
              <span class="inline-flex items-center gap-1.5 px-2.5 py-1 mb-2 rounded-full bg-white text-brand font-label text-[11px] font-bold tracking-wider uppercase"><span class="material-symbols-outlined text-[14px]" aria-hidden="true">bolt</span>{{ __('Trả lời nhanh') }}</span>
              <p id="hero-desc" class="text-body-lg text-white/90 text-pretty">{{ $banners[0]->t('description') }}</p>
            </div>
            <ul class="flex flex-wrap gap-2.5 max-w-[780px]" aria-label="{{ __('Điểm nổi bật') }}">
              @foreach ([1 => 'category', 2 => 'inventory_2', 3 => 'verified', 4 => 'warehouse'] as $k => $icon)
              <li class="inline-flex items-center gap-2 px-3.5 py-2 rounded-full bg-white/10 border border-white/15 font-label text-label-md text-white whitespace-nowrap"><span class="material-symbols-outlined text-[18px] text-white/80" aria-hidden="true">{{ $icon }}</span>{{ ct('hero.k'.$k) }}</li>
              @endforeach
            </ul>
            <div class="flex flex-wrap items-center gap-3">
              <a href="#lien-he" class="inline-flex items-center justify-center gap-2 min-h-[52px] px-7 rounded-full bg-white text-brand font-label text-label-lg font-bold shadow-lg hover:bg-brand-soft">{{ __('Nhận báo giá') }}<span class="material-symbols-outlined text-[20px]" aria-hidden="true">arrow_forward</span></a>
              <a href="tel:{{ hotline_tel() }}" class="inline-flex items-center justify-center gap-2 min-h-[52px] px-6 rounded-full border border-white/50 text-white font-label text-label-lg hover:bg-white/10"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">call</span><span class="tabular-nums">{{ setting('contact_hotline') ?: setting('contact_phone') }}</span></a>
              <a href="#san-pham" class="font-label text-label-lg text-white/90 underline underline-offset-4 hover:text-white">{{ __('Xem sản phẩm') }}</a>
            </div>
            <div class="flex items-center gap-4">
              <div class="flex items-center gap-2">
                <button type="button" onclick="prevSlide()" aria-label="Slide trước" class="w-10 h-10 rounded-full border border-white/40 text-white flex items-center justify-center hover:bg-white/10"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">arrow_back</span></button>
                <button type="button" onclick="nextSlide()" aria-label="Slide tiếp theo" class="w-10 h-10 rounded-full border border-white/40 text-white flex items-center justify-center hover:bg-white/10"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">arrow_forward</span></button>
              </div>
              <div class="flex items-center gap-2" role="tablist" aria-label="Chọn slide">
                @foreach ($banners as $i => $b)
                <button type="button" onclick="goToSlide({{ $i }})" aria-label="Slide {{ $i + 1 }}" class="hero-dot {{ $i === 0 ? 'w-7 bg-white' : 'w-2.5 bg-white/40' }} h-2.5 rounded-full"></button>
                @endforeach
              </div>
            </div>
          </div>
          <div class="lg:col-span-5 relative flex items-center justify-center">
            <div class="hero-plate relative w-full max-w-[500px] aspect-square">
              <div class="hero-glow absolute -inset-[7%] rounded-full" aria-hidden="true"></div>
              <span class="hero-spark" style="left:12%;--dx:-18px;animation-delay:0s" aria-hidden="true"></span>
              <span class="hero-spark" style="left:30%;--dx:14px;animation-delay:1.1s" aria-hidden="true"></span>
              <span class="hero-spark" style="left:52%;--dx:-10px;animation-delay:2.2s" aria-hidden="true"></span>
              <span class="hero-spark" style="left:70%;--dx:20px;animation-delay:3.3s" aria-hidden="true"></span>
              <span class="hero-spark" style="left:86%;--dx:-14px;animation-delay:4.4s" aria-hidden="true"></span>
              <img id="hero-image" src="{{ $banners[0]->imageUrl() }}" alt="{{ $banners[0]->t('title') }}" class="hero-spin absolute inset-0 w-full h-full rounded-full object-cover ring-[10px] ring-white/25 shadow-2xl">
            </div>
            <span class="absolute top-4 left-0 lg:-left-4 inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white text-brand shadow-lg font-label text-label-md font-bold"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">sell</span>{{ ct('usp.1') }}</span>
          </div>
        </div>
      </section>
@endif


      <!-- 3. 3 ô danh mục lớn với ảnh full-width -->
      <section class="bg-surface py-section-sm lg:py-section">
        <div class="max-w-[1440px] mx-auto px-page-margin flex flex-col gap-gutter-xl">
          <div class="flex flex-col gap-1"><span class="font-label text-[12px] font-bold tracking-[0.18em] uppercase text-primary">{{ ct('h.cats.e') }}</span><h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-on-surface text-balance">{!! hl(ct('h.cats.t')) !!}</h2><svg class="text-primary mt-1" width="64" height="8" viewBox="0 0 64 8" fill="none" aria-hidden="true"><path d="M1 4c5-6 10-6 15 0s10 6 15 0 10-6 15 0 10 6 15 0" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg></div>

          <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">
            @foreach ($mxCategories as $c)
<a href="#tat-ca-san-pham" onclick="MXCat.filter('{{ $c['slug'] }}')" class="group bg-surface-container-low rounded-2xl overflow-hidden flex flex-col justify-between hover:bg-primary-container border border-outline-variant">
              <div class="p-6 pb-4">
                <h3 class="font-headline text-headline-md text-on-surface">{{ $c['name'] }}</h3>
              </div>
              <img src="{{ $c['image'] }}" alt="{{ $c['name'] }}" class="w-full h-60 object-cover">
            </a>
@endforeach
          </div>
        </div>
      </section>

      <!-- 4. Sản phẩm nổi bật — Orbit: sản phẩm bay trên cung tròn, kéo "bánh xe" để xoay (kiểu Runway / Nike Orbit) -->
@if ($featured->count())
      <section id="san-pham" class="so-sec" aria-labelledby="so-heading">
        <h2 id="so-heading" class="sr-only">Sản phẩm nổi bật</h2>
        <div class="so-rings" data-so-rings aria-hidden="true">
          <div class="so-ring" data-so-ring></div>
          <div class="so-ring so-ring-in" data-so-ring2></div>
        </div>
        <div class="so-stage" data-so-stage>
          @foreach ($featured as $f)
<button type="button" class="so-shoe" data-so-shoe data-name="{{ $f->t('name') }}" data-tag="{{ $f->category?->t('name') }}" aria-label="{{ $f->t('name') }}" tabindex="-1">
            <img class="so-img" src="{{ storage_url($f->thumb ?: $f->image) ?: asset('images/mixiang/hero-1.svg') }}" alt="{{ $f->t('name') }}" draggable="false">
          </button>
@endforeach
        </div>

        <div class="so-ui">
          <div class="so-info" aria-live="polite">
            <div class="so-meta"><span data-so-idx></span><span class="so-meta-line" aria-hidden="true"></span><span data-so-tag></span></div>
            <h3 class="so-name" data-so-name></h3>
            <div class="so-spec" data-so-spec></div>
            <a class="so-view" href="#tat-ca-san-pham" id="so-view-link">Xem chi tiết
              <svg viewBox="0 0 16 10" fill="none" stroke="currentColor" stroke-width="1.4" aria-hidden="true"><path d="M1 5h13M10 1l4 4-4 4"/></svg></a>
          </div>

          <div class="so-bottom">
            <div class="so-wheel-wrap">
              <div class="so-wheel" data-so-wheel role="slider" tabindex="0" aria-label="Kéo bánh xe để đổi sản phẩm" aria-valuemin="1" aria-valuemax="{{ $featured->count() }}" aria-valuenow="1">
                <div class="so-roller">
                  <div class="so-ridges" data-so-ridges></div>
                  <div class="so-roller-shade"></div>
                  <div class="so-roller-gloss"></div>
                </div>
                <span class="so-notch" aria-hidden="true"></span>
              </div>
              <div class="so-wheel-labels" aria-hidden="true"><span>01</span><span>Kéo bánh xe</span><span>{{ str_pad($featured->count(), 2, '0', STR_PAD_LEFT) }}</span></div>
            </div>

            <div class="so-buy">
              <div class="so-buy-label">Quy cách</div>
              <div class="so-sizes" data-so-sizes role="group" aria-label="Chọn quy cách"></div>
              <button type="button" id="wheel-add-btn" data-id="{{ $featured->first()?->id }}" onclick="addToQuote(this)" class="so-add inline-flex items-center justify-center gap-2 min-h-[48px] px-6 rounded-full bg-primary text-on-primary font-label text-label-lg hover:bg-primary-hover">
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">add</span>
                <span>Thêm vào báo giá</span>
              </button>
            </div>
          </div>
        </div>
      </section>

      <!-- 4b. Toàn bộ sản phẩm theo bảng giá đại lý -->
@endif
      <section id="tat-ca-san-pham" class="bg-surface py-section-sm lg:py-section border-t border-outline-variant scroll-mt-20">
        <div class="max-w-[1440px] mx-auto px-page-margin flex flex-col gap-gutter-lg">
          <div class="flex flex-wrap items-end justify-between gap-gutter-md">
            <div class="flex flex-col gap-1">
              <span class="font-label text-[12px] font-bold tracking-[0.18em] uppercase text-primary">{{ ct('h.all.e') }}</span>
              <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-on-surface text-balance">{!! hl(ct('h.all.t')) !!}</h2>
<svg class="text-primary mt-1" width="64" height="8" viewBox="0 0 64 8" fill="none" aria-hidden="true"><path d="M1 4c5-6 10-6 15 0s10 6 15 0 10-6 15 0 10 6 15 0" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
              <p class="text-on-surface-variant">{{ ct('h.all.d') }}</p>
            </div>
          </div>
          <div id="cat-tabs" class="flex gap-2 overflow-x-auto pb-1 -mx-1 px-1" role="tablist" aria-label="Nhóm sản phẩm"></div>
          <div id="cat-grid" class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3 sm:gap-gutter-md"></div>
        </div>
      </section>
      <script>
      (function () {
        var tabs = document.getElementById('cat-tabs'), grid = document.getElementById('cat-grid'), g = 'all';
        function tabsHtml() {
          var defs = [{ id: 'all', name: 'Tất cả' }].concat(MX_GROUPS);
          return defs.map(function (d) {
            var n = d.id === 'all' ? MX_PRODUCTS.length : MX_PRODUCTS.filter(function (p) { return p.g === d.id; }).length, on = d.id === g;
            return '<button type="button" role="tab" aria-selected="' + on + '" data-g="' + d.id + '" class="shrink-0 inline-flex items-center gap-2 min-h-[40px] px-4 rounded-full font-label text-label-md whitespace-nowrap border ' +
              (on ? 'bg-primary text-on-primary border-primary' : 'bg-surface text-on-surface border-outline-variant hover:border-primary') + '">' + mxEsc(d.name) +
              ' <span class="tabular-nums ' + (on ? 'text-on-primary/80' : 'text-on-surface-variant') + '">' + n + '</span></button>';
          }).join('');
        }
        function card(p) {
          var gname = (MX_GROUPS.filter(function (x) { return x.id === p.g; })[0] || {}).name || '';
          var pic = p.img
            ? '<img src="' + p.img + '" alt="' + mxEsc(p.name) + '" loading="lazy" class="max-w-full max-h-full object-contain p-4 mix-blend-multiply">'
            : '<span class="flex flex-col items-center gap-2 text-on-surface-variant"><span class="w-10 h-10 rounded-full bg-on-surface text-surface flex items-center justify-center font-display">M</span><span class="font-label text-label-sm">Ảnh đang cập nhật</span></span>';
          var sizes = p.sizes.map(function (s, k) {
            return '<button type="button" data-s="' + mxEsc(s) + '" aria-pressed="' + (k === 0) + '" class="cat-size px-2.5 py-1 rounded-full border font-label text-label-sm transition-colors ' +
              (k === 0 ? 'bg-primary-container border-primary text-on-surface' : 'bg-surface border-outline-variant text-on-surface-variant hover:border-primary') + '">' + mxEsc(s) + '</button>';
          }).join('');
          return '<article class="cat-card mx-card bg-surface rounded-2xl border border-outline-variant overflow-hidden flex flex-col" data-id="' + p.id + '">' +
            '<div class="mx-img bg-gradient-to-b from-brand-soft to-white border-b border-outline-variant"><span class="mx-glare" aria-hidden="true"></span><a href="' + p.url + '" tabindex="-1" aria-hidden="true" class="w-full h-full flex items-center justify-center">' + pic + '</a></div>' +
            '<div class="p-3 sm:p-4 flex flex-col gap-2.5 flex-1">' +
              '<div><span class="block font-label text-label-sm text-primary">' + mxEsc(gname) + '</span><h3 class="font-title text-title-md text-on-surface leading-snug"><a href="' + p.url + '" class="hover:text-primary">' + mxEsc(p.name) + '</a></h3></div>' +
              '<div class="flex flex-wrap gap-1.5" role="group" aria-label="Quy cách">' + sizes + '</div>' +
              '<div class="mt-auto pt-1"><button type="button" data-add aria-label="' + T('Nhận báo giá') + ': ' + mxEsc(p.name) + '" class="w-full inline-flex items-center justify-center gap-2 h-11 px-4 rounded-full bg-brand text-white font-label text-label-md hover:bg-brand-dark transition-colors">' +
                  '<span class="material-symbols-outlined text-[18px]" aria-hidden="true">shopping_cart</span><span>' + T('Nhận báo giá') + '</span></button></div>' +
            '</div></article>';
        }
        function render() {
          tabs.innerHTML = tabsHtml();
          grid.innerHTML = MX_PRODUCTS.filter(function (p) { return g === 'all' || p.g === g; }).map(card).join('');
        }
        tabs.addEventListener('click', function (e) { var b = e.target.closest('[data-g]'); if (b) { g = b.dataset.g; render(); } });
        grid.addEventListener('click', function (e) {
          var c = e.target.closest('.cat-card'); if (!c) return;
          var s = e.target.closest('.cat-size'), a = e.target.closest('[data-add]');
          if (s) {
            c.querySelectorAll('.cat-size').forEach(function (b) {
              var on = b === s; b.setAttribute('aria-pressed', on);
              b.classList.toggle('bg-primary-container', on); b.classList.toggle('border-primary', on); b.classList.toggle('text-on-surface', on);
              b.classList.toggle('bg-surface', !on); b.classList.toggle('border-outline-variant', !on); b.classList.toggle('text-on-surface-variant', !on);
            });
          } else if (a) {
            var picked = c.querySelector('.cat-size[aria-pressed="true"]');
            a.setAttribute('data-id', c.dataset.id);
            a.setAttribute('data-size', picked ? picked.dataset.s : '');
            mxQuoteNow(a);
          }
        });
        window.MXCat = { filter: function (id) { g = id; render(); } };
        render();
      })();
      </script>
      <section id="giai-phap-pin" class="bg-surface-container-low py-section-sm lg:py-section border-y border-outline-variant">
        <div class="max-w-[1440px] mx-auto px-page-margin flex flex-col gap-gutter-xl">
          <div class="flex flex-col gap-1">
            <span class="font-label text-[12px] font-bold tracking-[0.18em] uppercase text-primary">{{ ct('h.advisor.e') }}</span>
            <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-on-surface text-balance">{!! hl(ct('h.advisor.t')) !!}</h2>
<svg class="text-primary mt-1" width="64" height="8" viewBox="0 0 64 8" fill="none" aria-hidden="true"><path d="M1 4c5-6 10-6 15 0s10 6 15 0 10-6 15 0 10 6 15 0" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
            <p class="text-on-surface-variant max-w-[560px]">{{ ct('h.advisor.d') }}</p>
          </div>

          <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
            <div id="pb-list" class="lg:col-span-6 grid grid-cols-1 sm:grid-cols-2 gap-3" role="tablist" aria-label="Vấn đề thường gặp"></div>

            <div class="lg:col-span-6 lg:sticky lg:top-24 bg-surface rounded-2xl border border-outline-variant p-6 flex flex-col gap-4">
              <div class="flex items-center justify-between gap-3">
                <span id="pb-label" class="font-label text-label-md text-primary"></span>
                <span class="font-label text-label-sm text-on-surface-variant">Gợi ý tham khảo</span>
              </div>
              <div id="pb-items" class="flex flex-col gap-3" aria-live="polite"></div>
              <div class="flex flex-col sm:flex-row gap-3">
                <button type="button" id="pb-bundle" onclick="pbAddAll(this)" class="flex-1 inline-flex items-center justify-center min-h-[44px] px-6 py-2.5 rounded-full bg-primary text-on-primary font-label text-label-lg hover:bg-primary-hover"><span></span></button>
                <a href="#lien-he" class="inline-flex items-center justify-center min-h-[44px] px-6 py-2.5 rounded-full border border-outline-variant text-on-surface font-label text-label-lg hover:bg-surface-container-low">Hỏi kỹ thuật</a>
              </div>
              <p class="font-label text-label-sm text-on-surface-variant">{{ ct('advisor.note') }}</p>
            </div>
          </div>
        </div>
      </section>
      <script>
      (function () {
        var Q = {!! $advisor->toJson(JSON_UNESCAPED_UNICODE) !!};
        var cur = 0, list = document.getElementById('pb-list'), box = document.getElementById('pb-items'),
            lab = document.getElementById('pb-label'), bun = document.getElementById('pb-bundle');
        function renderList() {
          list.innerHTML = Q.map(function (q, i) {
            var on = i === cur;
            return '<button type="button" role="tab" aria-selected="' + on + '" data-i="' + i + '" class="text-left flex items-center gap-3 p-3.5 rounded-xl border ' +
              (on ? 'bg-primary-container border-primary' : 'bg-surface border-outline-variant hover:border-primary') + '">' +
              '<span class="w-10 h-10 rounded-full flex items-center justify-center shrink-0 ' + (on ? 'bg-primary text-on-primary' : 'bg-surface-container-low text-primary') + '"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">' + q.ic + '</span></span>' +
              '<span><span class="block font-title text-title-md text-on-surface">' + mxEsc(q.t) + '</span><span class="block font-label text-label-sm text-on-surface-variant">' + mxEsc(q.d) + '</span></span></button>';
          }).join('');
        }
        function renderItems() {
          var q = Q[cur];
          lab.textContent = @json(__(':n vật tư gợi ý cho: :t')).replace(':n', q.k.length).replace(':t', q.t.toLowerCase());
          box.innerHTML = q.k.map(function (id) {
            var p = mxProduct(id), pic = p.thumb || p.img;
            return '<div class="p-3.5 rounded-xl bg-surface-container-low border border-outline-variant flex items-center justify-between gap-3">' +
              '<div class="flex items-center gap-3 min-w-0"><span class="w-14 h-14 rounded-lg bg-surface border border-outline-variant flex items-center justify-center shrink-0 overflow-hidden">' +
              (pic ? '<img src="' + pic + '" alt="" class="max-w-[85%] max-h-[85%] object-contain">' : '<span class="font-display text-on-surface-variant">M</span>') + '</span>' +
              '<div class="min-w-0"><a href="' + p.url + '" class="block font-title text-title-md text-on-surface hover:text-primary">' + mxEsc(p.name) + '</a><p class="font-label text-label-sm text-on-surface-variant">' + mxEsc(p.sizes.join(' · ')) + '</p></div></div>' +
              '<button type="button" onclick="addToQuote(this)" data-id="' + p.id + '" aria-label="' + T('Thêm vào báo giá') + ': ' + mxEsc(p.name) + '" class="w-9 h-9 rounded-full bg-primary text-on-primary flex items-center justify-center shrink-0 hover:bg-primary-hover"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">add</span></button></div>';
          }).join('');
          bun.classList.remove('bg-success');
          bun.firstChild.textContent = q.k.length > 1 ? @json(__('Thêm trọn bộ :n vật tư vào báo giá')).replace(':n', q.k.length) : @json(__('Thêm vật tư vào báo giá'));
        }
        window.pbAddAll = function (btn) {
          var ids = Q[cur].k;
          ids.forEach(function (id) { MXQ.add(id, null, 1); });
          if (window.mxToast) mxToast(ids.length + ' ' + @json(__('vật tư')));
          btn.firstChild.textContent = @json(__('Đã thêm :n vật tư')).replace(':n', ids.length);
          btn.classList.add('bg-success');
        };
        list.addEventListener('click', function (e) {
          var b = e.target.closest('[data-i]'); if (!b) return;
          cur = +b.dataset.i; renderList(); renderItems();
        });
        renderList(); renderItems();
      })();
      </script>
      <!-- Vì sao chọn Mixiang -->
      <section class="bg-brand-soft py-section-sm lg:py-section border-y border-outline-variant">
        <div class="max-w-[1440px] mx-auto px-page-margin flex flex-col gap-gutter-xl">
          <div class="flex flex-col gap-1 max-w-[980px]"><span class="font-label text-[12px] font-bold tracking-[0.18em] uppercase text-primary">{{ ct('why.e') }}</span><h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-on-surface text-balance">{!! hl(ct('why.t')) !!}</h2><svg class="text-primary mt-1" width="64" height="8" viewBox="0 0 64 8" fill="none" aria-hidden="true"><path d="M1 4c5-6 10-6 15 0s10 6 15 0 10-6 15 0 10 6 15 0" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg></div>
          <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-gutter-md">
            @foreach ([1 => 'sell', 2 => 'inventory_2', 3 => 'description', 4 => 'support_agent', 5 => 'warehouse', 6 => 'construction'] as $k => $icon)
            <article class="bg-surface rounded-2xl border border-outline-variant p-6 flex flex-col gap-3 shadow-sm hover:shadow-md transition">
              <span class="w-12 h-12 rounded-xl bg-brand text-white flex items-center justify-center"><span class="material-symbols-outlined" aria-hidden="true">{{ $icon }}</span></span>
              <h3 class="font-title text-title-md text-on-surface">{{ ct('why.c'.$k.'.t') }}</h3>
              <p class="text-body-md text-on-surface-variant">{{ ct('why.c'.$k.'.d') }}</p>
            </article>
            @endforeach
          </div>
        </div>
      </section>

      <section id="dai-ly" class="bg-surface py-section-sm lg:py-section scroll-mt-20">
        <div class="max-w-[1440px] mx-auto px-page-margin grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
          <div class="lg:col-span-7 flex flex-col gap-gutter-lg">
            <div class="flex flex-col gap-2">
              <span class="font-label text-[12px] font-bold tracking-[0.18em] uppercase text-primary">{{ ct('dealer.eyebrow') }}</span>
              <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-on-surface text-balance">{!! hl(ct('dealer.title')) !!}</h2>
<svg class="text-primary mt-1" width="64" height="8" viewBox="0 0 64 8" fill="none" aria-hidden="true"><path d="M1 4c5-6 10-6 15 0s10 6 15 0 10-6 15 0 10 6 15 0" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
              <p class="text-body-lg text-on-surface-variant text-pretty">{{ ct('dealer.intro') }}</p>
            </div>

            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-3">
              <div class="p-4 rounded-xl bg-surface-container-low border border-outline-variant">
                <dt class="flex items-center gap-2 font-title text-title-md text-on-surface"><span class="material-symbols-outlined text-[20px] text-primary" aria-hidden="true">sell</span>{{ ct('dealer.b1.t') }}</dt>
                <dd class="mt-1 text-body-md text-on-surface-variant">{{ ct('dealer.b1.d') }}</dd>
              </div>
              <div class="p-4 rounded-xl bg-surface-container-low border border-outline-variant">
                <dt class="flex items-center gap-2 font-title text-title-md text-on-surface"><span class="material-symbols-outlined text-[20px] text-primary" aria-hidden="true">percent</span>{{ ct('dealer.b2.t') }}</dt>
                <dd class="mt-1 text-body-md text-on-surface-variant">{{ ct('dealer.b2.d') }}</dd>
              </div>
              <div class="p-4 rounded-xl bg-surface-container-low border border-outline-variant">
                <dt class="flex items-center gap-2 font-title text-title-md text-on-surface"><span class="material-symbols-outlined text-[20px] text-primary" aria-hidden="true">inventory_2</span>{{ ct('dealer.b3.t') }}</dt>
                <dd class="mt-1 text-body-md text-on-surface-variant">{{ ct('dealer.b3.d') }}</dd>
              </div>
              <div class="p-4 rounded-xl bg-surface-container-low border border-outline-variant">
                <dt class="flex items-center gap-2 font-title text-title-md text-on-surface"><span class="material-symbols-outlined text-[20px] text-primary" aria-hidden="true">local_shipping</span>{{ ct('dealer.b4.t') }}</dt>
                <dd class="mt-1 text-body-md text-on-surface-variant">{{ ct('dealer.b4.d') }}</dd>
              </div>
              <div class="p-4 rounded-xl bg-surface-container-low border border-outline-variant">
                <dt class="flex items-center gap-2 font-title text-title-md text-on-surface"><span class="material-symbols-outlined text-[20px] text-primary" aria-hidden="true">account_balance_wallet</span>{{ ct('dealer.b5.t') }}</dt>
                <dd class="mt-1 text-body-md text-on-surface-variant">{{ ct('dealer.b5.d') }}</dd>
              </div>
              <div class="p-4 rounded-xl bg-surface-container-low border border-outline-variant">
                <dt class="flex items-center gap-2 font-title text-title-md text-on-surface"><span class="material-symbols-outlined text-[20px] text-primary" aria-hidden="true">support_agent</span>{{ ct('dealer.b6.t') }}</dt>
                <dd class="mt-1 text-body-md text-on-surface-variant">{{ ct('dealer.b6.d') }}</dd>
              </div>
            </dl>

            
          </div>

          <div class="lg:col-span-5 lg:sticky lg:top-24">
            <form id="dl-form" novalidate class="bg-surface-container-low rounded-2xl border border-outline-variant p-6 flex flex-col gap-gutter-md">
              <div>
                <h3 class="font-headline text-headline-md text-on-surface">{{ ct('dealer.form.t') }}</h3>
                <p class="text-body-md text-on-surface-variant mt-1">{{ ct('dealer.form.d') }}</p>
              </div>
              <label class="flex flex-col gap-1.5">
                <span class="font-label text-label-md text-on-surface">Số điện thoại *</span>
                <input name="phone" type="tel" required inputmode="tel" autocomplete="tel" placeholder="09xx xxx xxx" class="w-full min-h-[44px] px-4 py-2.5 rounded-full border border-outline-variant bg-surface text-body-md tabular-nums focus:border-primary focus:ring-1 focus:ring-primary">
                <span class="dl-err hidden font-label text-label-sm text-error">Số điện thoại chưa hợp lệ.</span>
              </label>
              <label class="flex flex-col gap-1.5">
                <span class="font-label text-label-md text-on-surface">Tên cửa hàng / công ty</span>
                <input name="shop" type="text" autocomplete="organization" placeholder="Ví dụ: VLXD Minh Phát" class="w-full min-h-[44px] px-4 py-2.5 rounded-full border border-outline-variant bg-surface text-body-md focus:border-primary focus:ring-1 focus:ring-primary">
              </label>
              <label class="flex flex-col gap-1.5">
                <span class="font-label text-label-md text-on-surface">Tỉnh / thành phố</span>
                <input name="province" type="text" autocomplete="address-level1" placeholder="Ví dụ: Bắc Ninh" class="w-full min-h-[44px] px-4 py-2.5 rounded-full border border-outline-variant bg-surface text-body-md focus:border-primary focus:ring-1 focus:ring-primary">
              </label>
              <button type="submit" class="w-full inline-flex items-center justify-center gap-2 min-h-[48px] px-6 rounded-full bg-primary text-on-primary font-label text-label-lg hover:bg-primary-hover transition-colors">
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">download</span>Đăng ký &amp; tải bảng giá
              </button>
              <div id="dl-files" hidden class="flex flex-col gap-2 pt-1">
                <p class="font-label text-label-md text-success">Cảm ơn! Mixiang sẽ gọi lại tư vấn. Tải bảng giá:</p>
                @foreach ($docs['pricelists'] as $d)
<a href="{{ $d['url'] }}" download class="flex items-center gap-3 p-3 rounded-xl bg-surface border border-outline-variant hover:border-primary"><span class="material-symbols-outlined text-primary" aria-hidden="true">picture_as_pdf</span><span class="flex-1 font-title text-title-md">{{ $d['title'] }}</span><span class="material-symbols-outlined text-on-surface-variant" aria-hidden="true">download</span></a>
@endforeach
                
                
              </div>
            </form>
          </div>
        </div>
      </section>


      <script>
      (function () {
        // Đăng ký đại lý -> hiện link tải bảng giá
        var f = document.getElementById('dl-form');
        f.addEventListener('submit', function (e) {
          e.preventDefault();
          var ph = f.elements['phone'], ok = mxPhoneOk(ph.value);
          f.querySelector('.dl-err').classList.toggle('hidden', ok);
          ph.classList.toggle('border-error', !ok);
          if (!ok) { ph.focus(); return; }
          mxSend({ type: 'dang-ky-dai-ly', phone: ph.value.trim(), shop: f.elements['shop'].value.trim(), province: f.elements['province'].value.trim() });
          document.getElementById('dl-files').hidden = false;
          f.querySelector('button[type=submit]').hidden = true;
        });
      })();
      </script>
      <!-- Quy trình đặt hàng -->
      <section class="bg-brand-dark text-white py-section-sm lg:py-section">
        <div class="max-w-[1440px] mx-auto px-page-margin flex flex-col gap-10">
          <div class="flex flex-col items-center text-center gap-1">
            <span class="font-label text-[12px] font-bold tracking-[0.18em] uppercase text-accent-light">{{ ct('process.e') }}</span>
            <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-white text-balance">{!! hl(ct('process.t'), 'text-accent-light') !!}</h2>
            <svg class="text-accent-light mt-1" width="64" height="8" viewBox="0 0 64 8" fill="none" aria-hidden="true"><path d="M1 4c5-6 10-6 15 0s10 6 15 0 10-6 15 0 10 6 15 0" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
          </div>
          <ol class="process-line relative grid grid-cols-1 md:grid-cols-5 gap-8 md:gap-4">
            @foreach ([1 => 'shopping_bag', 2 => 'call', 3 => 'description', 4 => 'handshake', 5 => 'local_shipping'] as $k => $icon)
            <li class="relative flex md:flex-col items-start md:items-center gap-4 md:gap-3 md:text-center">
              <span class="relative w-[68px] h-[68px] rounded-full {{ $k <= 2 ? 'bg-white text-brand' : 'bg-brand text-white ring-1 ring-white/40' }} flex items-center justify-center shrink-0 shadow-lg">
                <span class="material-symbols-outlined text-[28px]" aria-hidden="true">{{ $icon }}</span>
                <span class="absolute -top-1 -right-1 w-6 h-6 rounded-full bg-white text-brand text-[12px] font-bold flex items-center justify-center shadow">{{ $k }}</span>
              </span>
              <div><h3 class="font-title text-title-md">{{ ct('process.s'.$k.'.t') }}</h3><p class="text-body-md text-white/80 mt-1">{{ ct('process.s'.$k.'.d') }}</p></div>
            </li>
            @endforeach
          </ol>
        </div>
      </section>

      <section id="tai-lieu" class="bg-surface-container-low py-section-sm lg:py-section border-y border-outline-variant scroll-mt-20">
        <div class="max-w-[1440px] mx-auto px-page-margin flex flex-col gap-gutter-xl">
          <div class="flex flex-col gap-1">
            <span class="font-label text-[12px] font-bold tracking-[0.18em] uppercase text-primary">{{ ct('h.docs.e') }}</span>
            <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-on-surface text-balance">{!! hl(ct('h.docs.t')) !!}</h2>
<svg class="text-primary mt-1" width="64" height="8" viewBox="0 0 64 8" fill="none" aria-hidden="true"><path d="M1 4c5-6 10-6 15 0s10 6 15 0 10-6 15 0 10 6 15 0" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
            <p class="text-on-surface-variant max-w-[640px]">{{ ct('h.docs.d') }}</p>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-md">
            <!-- Catalog -->
            <article class="bg-surface rounded-2xl border border-outline-variant p-5 flex flex-col gap-3">
              <span class="w-11 h-11 rounded-xl bg-primary-container text-primary flex items-center justify-center"><span class="material-symbols-outlined" aria-hidden="true">menu_book</span></span>
              <h3 class="font-title text-title-md text-on-surface">{{ ct('docs.catalog.t') }}</h3>
              <p class="text-body-md text-on-surface-variant flex-1">{{ ct('docs.catalog.d', ['n' => $mxProducts->count()]) }}</p>
              <a href="#" id="doc-catalog" class="inline-flex items-center justify-center gap-2 min-h-[44px] px-5 rounded-full bg-primary text-on-primary font-label text-label-lg hover:bg-primary-hover"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">download</span>Tải catalog (PDF)</a>
            </article>

            <!-- MSDS theo sản phẩm -->
            <article class="bg-surface rounded-2xl border border-outline-variant p-5 flex flex-col gap-3">
              <span class="w-11 h-11 rounded-xl bg-primary-container text-primary flex items-center justify-center"><span class="material-symbols-outlined" aria-hidden="true">health_and_safety</span></span>
              <h3 class="font-title text-title-md text-on-surface">{{ ct('docs.msds.t') }}</h3>
              <p class="text-body-md text-on-surface-variant">{{ ct('docs.msds.d') }}</p>
              <label class="sr-only" for="msds-pick">Chọn sản phẩm</label>
              <select id="msds-pick" class="w-full h-11 pl-4 pr-9 rounded-full border border-outline-variant bg-surface text-body-md focus:border-primary focus:ring-1 focus:ring-primary"></select>
              <a href="#" id="msds-dl" class="mt-auto inline-flex items-center justify-center gap-2 min-h-[44px] px-5 rounded-full border border-primary text-primary font-label text-label-lg hover:bg-primary-container"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">download</span>Tải MSDS</a>
            </article>

            <!-- Hướng dẫn thi công -->
            <article class="bg-surface rounded-2xl border border-outline-variant p-5 flex flex-col gap-3">
              <span class="w-11 h-11 rounded-xl bg-primary-container text-primary flex items-center justify-center"><span class="material-symbols-outlined" aria-hidden="true">construction</span></span>
              <h3 class="font-title text-title-md text-on-surface">{{ ct('docs.guide.t') }}</h3>
              <p class="text-body-md text-on-surface-variant flex-1">{{ ct('docs.guide.d') }}</p>
              <a href="#video-thi-cong" class="inline-flex items-center justify-center gap-2 min-h-[44px] px-5 rounded-full border border-outline-variant text-on-surface font-label text-label-lg hover:border-primary"><span class="material-symbols-outlined text-[18px] text-primary" aria-hidden="true">play_circle</span>Xem video thi công</a>
            </article>
          </div>

          <!-- Chứng chỉ: dạng thư viện ảnh A4 như Zukoplast (ảnh upload vào 1 thư mục, tự hiện) -->
          <div id="chung-chi" class="flex flex-col gap-gutter-md scroll-mt-24">
            <div class="flex flex-wrap items-end justify-between gap-3">
              <div>
                <h3 class="font-headline text-headline-md text-on-surface">{{ ct('docs.cert.t') }}</h3>
                <p class="text-body-md text-on-surface-variant">{{ ct('docs.cert.d') }}</p>
              </div>
              <div class="hidden sm:flex gap-2">
                <button type="button" data-cert-scroll="-1" aria-label="Xem chứng chỉ trước" class="w-11 h-11 rounded-full border border-outline-variant bg-surface flex items-center justify-center hover:border-primary"><span class="material-symbols-outlined" aria-hidden="true">arrow_back</span></button>
                <button type="button" data-cert-scroll="1" aria-label="Xem chứng chỉ tiếp" class="w-11 h-11 rounded-full border border-outline-variant bg-surface flex items-center justify-center hover:border-primary"><span class="material-symbols-outlined" aria-hidden="true">arrow_forward</span></button>
              </div>
            </div>
            <div id="cert-track" class="flex gap-gutter-md overflow-x-auto snap-x snap-mandatory pb-2 -mx-1 px-1" tabindex="0" aria-label="Danh sách chứng chỉ"></div>
          </div>
        </div>
      </section>

      <!-- Xem chứng chỉ phóng to -->
      <div id="cert-box" hidden class="fixed inset-0 z-[70] bg-black/80 flex items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="cert-box-title">
        <button type="button" data-cert-close aria-label="Đóng" class="absolute top-4 right-4 w-11 h-11 rounded-full bg-white/15 text-white flex items-center justify-center hover:bg-white/25"><span class="material-symbols-outlined" aria-hidden="true">close</span></button>
        <figure class="max-w-[min(92vw,720px)] max-h-[90vh] flex flex-col items-center gap-3">
          <img id="cert-box-img" src="" alt="" class="max-h-[80vh] w-auto rounded-lg bg-white">
          <figcaption id="cert-box-title" class="text-white font-title text-title-md text-center"></figcaption>
          <a id="cert-box-pdf" hidden href="#" target="_blank" rel="noopener" class="inline-flex items-center gap-2 min-h-[44px] px-5 rounded-full bg-white text-brand font-label text-label-lg font-bold hover:bg-brand-soft"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">picture_as_pdf</span>{{ __('Mở PDF đầy đủ') }}</a>
        </figure>
      </div>

      <script>
      (function () {
        // ===== Dữ liệu tài liệu — điền khi Mixiang gửi file (sau này lấy từ CMS) =====
        var DOCS = {!! json_encode($docs->except('pricelists'), JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES|JSON_FORCE_OBJECT) !!};
        if (Array.isArray(DOCS.msds)) DOCS.msds = {};
        var MISSING = @json(__('Tài liệu đang cập nhật — nhắn Zalo :n để nhận file', ['n' => setting('contact_hotline')]));

        function bindDoc(a, url) {
          if (url) { a.href = url; a.setAttribute('download', ''); a.onclick = null; }
          else { a.removeAttribute('download'); a.href = '#'; a.onclick = function (e) { e.preventDefault(); mxToast(MISSING, true); }; }
        }
        bindDoc(document.getElementById('doc-catalog'), DOCS.catalog);

        // MSDS: sản phẩm hóa chất (nhóm sơn & keo, keo PU)
        var pick = document.getElementById('msds-pick'), dl = document.getElementById('msds-dl');
        var chem = MX_PRODUCTS.filter(function (p) { return p.g === 'son' || /^(Keo )?PU/i.test(p.name); });
        pick.innerHTML = chem.map(function (p) { return '<option value="' + p.id + '">' + mxEsc(p.name) + '</option>'; }).join('');
        function syncMsds() { bindDoc(dl, DOCS.msds[pick.value]); }
        pick.addEventListener('change', syncMsds); syncMsds();

        // Chứng chỉ
        var track = document.getElementById('cert-track'), box = document.getElementById('cert-box'),
            bImg = document.getElementById('cert-box-img'), bTitle = document.getElementById('cert-box-title'), last;
        DOCS.certs = Object.keys(DOCS.certs || {}).map(function (k) { return DOCS.certs[k]; });
        track.innerHTML = DOCS.certs.map(function (c, i) {
          var inner = c.img
            ? '<img src="' + c.img + '" alt="' + mxEsc(c.title) + '" loading="lazy" class="w-full h-full object-cover">' + (c.pdf ? '<span class="absolute top-2 right-2 px-2 py-0.5 rounded-full bg-brand text-white font-label text-label-sm">PDF</span>' : '')
            : c.pdf
            ? '<span class="flex flex-col items-center justify-center gap-2 h-full text-on-surface-variant p-4 text-center"><span class="material-symbols-outlined text-[40px] text-primary" aria-hidden="true">picture_as_pdf</span><span class="font-label text-label-sm">PDF</span></span>'
            : '<span class="flex flex-col items-center justify-center gap-2 h-full text-on-surface-variant p-4 text-center"><span class="material-symbols-outlined text-[40px]" aria-hidden="true">workspace_premium</span><span class="font-label text-label-sm">Ảnh scan A4</span></span>';
          return '<button type="button" data-cert="' + i + '" class="snap-start shrink-0 w-[62%] sm:w-[38%] md:w-[28%] lg:w-[calc(25%-18px)] text-left flex flex-col gap-2 group">' +
            '<span class="relative block aspect-[210/297] rounded-xl overflow-hidden bg-surface border border-outline-variant shadow-sm group-hover:border-primary transition-colors">' + inner + '</span>' +
            '<span class="font-label text-label-md text-on-surface">' + mxEsc(c.title) + '</span></button>';
        }).join('');
        track.addEventListener('click', function (e) {
          var b = e.target.closest('[data-cert]'); if (!b) return;
          var c = DOCS.certs[+b.dataset.cert];
          if (!c.img && c.pdf) { window.open(c.pdf, '_blank', 'noopener'); return; }
          if (!c.img) { mxToast('Chứng chỉ đang cập nhật', true); return; }
          last = b; bImg.src = c.img; bImg.alt = c.title; bTitle.textContent = c.title;
          var pl = document.getElementById('cert-box-pdf'); if (c.pdf) { pl.href = c.pdf; pl.hidden = false; } else { pl.hidden = true; }
          box.hidden = false; box.querySelector('[data-cert-close]').focus();
        });
        function closeBox() { box.hidden = true; if (last) last.focus(); }
        box.addEventListener('click', function (e) { if (e.target === box || e.target.closest('[data-cert-close]')) closeBox(); });
        document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && !box.hidden) closeBox(); });
        document.querySelectorAll('[data-cert-scroll]').forEach(function (b) {
          b.addEventListener('click', function () { track.scrollBy({ left: +b.dataset.certScroll * track.clientWidth * 0.8, behavior: 'smooth' }); });
        });
      })();
      </script>
      <section id="ve-mixiang" class="bg-surface py-section-sm lg:py-section">
        <div class="max-w-[1440px] mx-auto px-page-margin grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center">
          <div class="lg:col-span-6 rounded-2xl overflow-hidden border border-outline-variant bg-surface-container-low">
            <img src="{{ setting('about_image') ? storage_url(setting('about_image')) : asset('images/mixiang/factory.svg') }}" alt="{{ setting('company_name') }}" loading="lazy" class="w-full h-[360px] lg:h-[440px] object-cover">
          </div>

          <div class="lg:col-span-6 flex flex-col gap-gutter-md">
            <span class="font-label text-[12px] font-bold tracking-[0.18em] uppercase text-primary">{{ ct('about.eyebrow') }}</span>
            <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-on-surface text-balance">{!! hl(ct('about.title')) !!}</h2>
<svg class="text-primary mt-1" width="64" height="8" viewBox="0 0 64 8" fill="none" aria-hidden="true"><path d="M1 4c5-6 10-6 15 0s10 6 15 0 10-6 15 0 10 6 15 0" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
            <p class="font-body text-body-lg text-on-surface-variant text-pretty">{{ ct('about.text') }}</p>

            <div class="grid grid-cols-2 gap-gutter-md pt-2">
              <div class="bg-surface-container-low rounded-xl p-4 border border-outline-variant">
                <p class="font-headline text-headline-md text-primary tabular-nums">{{ ct('about.k1.v', ['n' => $mxProducts->count()]) }}</p>
                <p class="font-label text-label-md text-on-surface-variant mt-1">{{ ct('about.k1.l') }}</p>
              </div>
              <div class="bg-surface-container-low rounded-xl p-4 border border-outline-variant">
                <p class="font-headline text-headline-md text-primary">{{ ct('about.k2.v') }}</p>
                <p class="font-label text-label-md text-on-surface-variant mt-1">{{ ct('about.k2.l') }}</p>
              </div>
              <div class="bg-surface-container-low rounded-xl p-4 border border-outline-variant">
                <p class="font-headline text-headline-md text-primary">{{ ct('about.k3.v') }}</p>
                <p class="font-label text-label-md text-on-surface-variant mt-1">{{ ct('about.k3.l') }}</p>
              </div>
              <div class="bg-surface-container-low rounded-xl p-4 border border-outline-variant">
                <p class="font-headline text-headline-md text-primary">{{ ct('about.k4.v') }}</p>
                <p class="font-label text-label-md text-on-surface-variant mt-1">{{ ct('about.k4.l') }}</p>
              </div>
            </div>

            <div class="flex flex-wrap items-center gap-gutter-md pt-2">
              <a href="#dai-ly" class="inline-flex items-center justify-center min-h-[44px] px-6 py-2.5 rounded-full bg-primary text-on-primary font-label text-label-lg whitespace-nowrap hover:bg-primary-hover">
                <span>Nhận bảng giá đại lý</span>
              </a>
              <a href="{{ route('about') }}" class="inline-flex items-center gap-1 font-label text-label-lg text-primary hover:text-primary-hover whitespace-nowrap">{{ __('Tìm hiểu thêm') }}<span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span></a>
            </div>
          </div>
        </div>
      </section>

      <!-- 7. Video thi công thực tế -->
@if ($videos->count())
      <section id="video-thi-cong" class="bg-surface-container-low py-section-sm lg:py-section border-y border-outline-variant">
        <div class="max-w-[1440px] mx-auto px-page-margin flex flex-col gap-gutter-xl">
          <div class="flex flex-wrap items-end justify-between gap-gutter-md">
            <div class="flex flex-col gap-1"><h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-on-surface text-balance">{!! hl(ct('h.video.t')) !!}</h2><svg class="text-primary mt-1" width="64" height="8" viewBox="0 0 64 8" fill="none" aria-hidden="true"><path d="M1 4c5-6 10-6 15 0s10 6 15 0 10-6 15 0 10 6 15 0" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg></div>
            <a href="{{ setting('social_facebook') }}" target="_blank" rel="noopener noreferrer" class="font-label text-label-lg text-primary hover:text-primary-hover inline-flex items-center gap-1 whitespace-nowrap">
              {{ ct('h.video.link') }}
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">open_in_new</span>
            </a>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">
            @foreach ($videos as $v)
<a href="{{ $v->url ?: '#' }}" data-video="{{ $v->url }}" data-video-title="{{ $v->t('title') }}" target="_blank" rel="noopener" class="mx-card group bg-surface rounded-2xl overflow-hidden border border-outline-variant flex flex-col">
              <div class="relative h-52 overflow-hidden bg-primary-container mx-img"><span class="mx-glare" aria-hidden="true"></span>
                <img src="{{ $v->imageUrl() }}" alt="{{ $v->t('title') }}" class="w-full h-full object-cover">
                <span class="w-12 h-12 rounded-full bg-primary text-on-primary flex items-center justify-center absolute inset-0 m-auto shadow-md">
                  <span class="material-symbols-outlined text-[26px]" style="font-variation-settings: &#39;FILL&#39; 1;" aria-hidden="true">play_arrow</span>
                </span>
                @if ($v->duration)<span class="absolute bottom-3 right-3 px-2.5 py-1 rounded-full bg-on-surface/80 text-surface font-label text-label-sm tabular-nums">{{ $v->duration }}</span>@endif
              </div>
              <div class="p-5 flex flex-col gap-1">
                <h3 class="font-title text-title-md text-on-surface">{{ $v->t('title') }}</h3>
                <p class="font-body text-body-md text-on-surface-variant text-pretty">{{ $v->t('description') }}</p>
              </div>
            </a>
@endforeach
          </div>
        </div>
      </section>
      <!-- Xem video ngay trên trang -->
      <div id="vid-modal" hidden class="fixed inset-0 z-[70] flex items-center justify-center p-4" role="dialog" aria-modal="true" aria-label="{{ __('Xem video') }}">
        <div data-vid-close class="absolute inset-0 bg-black/80"></div>
        <div class="relative w-full max-w-[960px]">
          <button type="button" data-vid-close aria-label="{{ __('Đóng') }}" class="absolute -top-12 right-0 w-10 h-10 rounded-full bg-white/15 text-white flex items-center justify-center hover:bg-white/25"><span class="material-symbols-outlined" aria-hidden="true">close</span></button>
          <div id="vid-box" class="aspect-video w-full max-h-[78vh] mx-auto rounded-2xl overflow-hidden bg-black shadow-2xl"></div>
          <p id="vid-title" class="mt-3 text-white font-title text-title-md"></p>
        </div>
      </div>
      <script>
      (function () {
        var modal = document.getElementById('vid-modal'), box = document.getElementById('vid-box'), ttl = document.getElementById('vid-title'), last = null;
        function embed(u) {
          var m;
          if ((m = u.match(/(?:youtube\.com\/(?:watch\?(?:.*&)?v=|embed\/|shorts\/|live\/)|youtu\.be\/)([\w-]{6,})/))) return { t: 'i', src: 'https://www.youtube-nocookie.com/embed/' + m[1] + '?autoplay=1&rel=0' };
          if ((m = u.match(/vimeo\.com\/(?:video\/)?(\d+)/))) return { t: 'i', src: 'https://player.vimeo.com/video/' + m[1] + '?autoplay=1' };
          if (/^https:\/\/(www\.|m\.|web\.)?(facebook\.com|fb\.watch)\//.test(u)) return { t: 'i', src: 'https://www.facebook.com/plugins/video.php?show_text=false&autoplay=true&href=' + encodeURIComponent(u) };
          if (/\.(mp4|webm|ogg)(\?|$)/i.test(u)) return { t: 'v', src: u };
          return null;
        }
        function open(a) {
          var u = a.getAttribute('data-video') || '', e = u && /^https:\/\//.test(u) ? embed(u) : null;
          if (!e) { if (u) window.open(u, '_blank', 'noopener'); return; }
          box.innerHTML = '';
          var el;
          if (e.t === 'v') { el = document.createElement('video'); el.controls = true; el.autoplay = true; el.playsInline = true; el.src = e.src; }
          else { el = document.createElement('iframe'); el.src = e.src; el.allow = 'autoplay; encrypted-media; picture-in-picture; fullscreen'; el.allowFullscreen = true; el.referrerPolicy = 'strict-origin-when-cross-origin'; el.title = a.getAttribute('data-video-title') || ''; }
          var portrait = /facebook\.com\/reel\/|\/shorts\//i.test(u);
          box.style.aspectRatio = portrait ? '9 / 16' : '16 / 9'; box.style.width = portrait ? 'min(100%, calc(78vh * 9 / 16))' : '';
          el.className = 'w-full h-full border-0'; box.appendChild(el);
          ttl.textContent = a.getAttribute('data-video-title') || '';
          last = a; modal.hidden = false; document.body.style.overflow = 'hidden';
          modal.querySelector('button[data-vid-close]').focus();
        }
        function close() { modal.hidden = true; box.innerHTML = ''; document.body.style.overflow = ''; if (last) last.focus(); }
        document.addEventListener('click', function (e) {
          var a = e.target.closest('[data-video]');
          if (a && !(e.metaKey || e.ctrlKey || e.shiftKey)) { e.preventDefault(); open(a); return; }
          if (e.target.closest('[data-vid-close]')) close();
        });
        document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && !modal.hidden) close(); });
      })();
      </script>


      <!-- 8. Đánh giá từ khách hàng & đối tác sỉ (Review) -->
@endif
@if ($reviews->count())
      <section class="bg-surface py-section-sm lg:py-section">
        <div class="max-w-[1440px] mx-auto px-page-margin flex flex-col gap-gutter-xl">
          <div class="flex flex-col gap-1"><span class="font-label text-[12px] font-bold tracking-[0.18em] uppercase text-primary">{{ ct('h.review.e') }}</span><h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-on-surface text-balance">{!! hl(ct('h.review.t')) !!}</h2><svg class="text-primary mt-1" width="64" height="8" viewBox="0 0 64 8" fill="none" aria-hidden="true"><path d="M1 4c5-6 10-6 15 0s10 6 15 0 10-6 15 0 10 6 15 0" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg></div>

          <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">
            @foreach ($reviews as $r)
<article class="bg-surface rounded-2xl p-6 flex flex-col justify-between gap-4 border border-outline-variant shadow-sm hover:shadow-md transition">
              <div class="flex flex-col gap-3">
                <div class="flex items-center gap-0.5 text-primary" aria-label="{{ $r->rating }}/5">@for ($i = 0; $i < $r->rating; $i++)<span class="material-symbols-outlined" style="font-variation-settings: &#39;FILL&#39; 1;" aria-hidden="true">star</span>@endfor</div>
                <p class="font-body text-body-md text-on-surface text-pretty">“{{ $r->t('content') }}”</p>
              </div>
              <div class="pt-3 border-t border-outline-variant flex items-center gap-3">
                <span class="w-11 h-11 rounded-full bg-brand text-white font-title text-title-md flex items-center justify-center shrink-0">{{ mb_strtoupper(mb_substr(preg_replace('/^(Ông|Bà|Anh|Chị|Mr\.?|Ms\.?)\s+/u', '', $r->author), 0, 1)) }}</span>
                <div><p class="font-title text-title-md text-on-surface">{{ $r->author }}</p>
                <p class="font-label text-label-md text-on-surface-variant">{{ $r->t('role') }}</p></div>
              </div>
            </article>
@endforeach
          </div>
        </div>
      </section>

      <!-- 9. Tin tức & Công trình -->
@endif
      <!-- Hỏi đáp (FAQ) + dữ liệu cấu trúc cho tìm kiếm -->
      @if ($faqs->count())
      <section id="hoi-dap" class="bg-surface-container-low py-section-sm lg:py-section border-y border-outline-variant scroll-mt-20">
        <div class="max-w-[1440px] mx-auto px-page-margin flex flex-col gap-gutter-xl">
          <div class="flex flex-col items-center text-center gap-1"><span class="font-label text-[12px] font-bold tracking-[0.18em] uppercase text-primary">{{ ct('faq.e') }}</span><h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-on-surface text-balance">{!! hl(ct('faq.t')) !!}</h2><svg class="text-primary mt-1" width="64" height="8" viewBox="0 0 64 8" fill="none" aria-hidden="true"><path d="M1 4c5-6 10-6 15 0s10 6 15 0 10-6 15 0 10 6 15 0" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg></div>
          <div class="grid grid-cols-1 lg:grid-cols-2 gap-x-8 gap-y-3 items-start">
            @foreach ($faqs as $f)
            <details class="faq-item group rounded-2xl border border-outline-variant bg-surface px-5 py-1 hover:border-primary" @if ($loop->first) open @endif>
              <summary class="flex items-center justify-between gap-4 py-4 cursor-pointer font-title text-title-md text-on-surface">
                <span>{{ $f->t('question') }}</span><span class="faq-ico material-symbols-outlined shrink-0 w-8 h-8 rounded-full bg-brand-soft text-brand flex items-center justify-center text-[20px]" aria-hidden="true"></span>
              </summary>
              <div class="pb-4 text-body-md text-on-surface-variant whitespace-pre-line">{{ $f->t('answer') }}</div>
            </details>
            @endforeach
          </div>
        </div>
      </section>
      @push('head')
      <script type="application/ld+json">{!! json_encode(['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => $faqs->map(fn ($f) => ['@type' => 'Question', 'name' => $f->t('question'), 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f->t('answer')]])->values()], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
      @endpush
      @endif

      <section id="tin-tuc" class="bg-surface pb-section-sm lg:pb-section">
        <div class="max-w-[1440px] mx-auto px-page-margin flex flex-col gap-gutter-xl">
          <div class="flex flex-wrap items-end justify-between gap-gutter-md">
            <div class="flex flex-col gap-1"><span class="font-label text-[12px] font-bold tracking-[0.18em] uppercase text-primary">{{ ct('h.news.e') }}</span><h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-on-surface text-balance">{!! hl(ct('h.news.t')) !!}</h2><svg class="text-primary mt-1" width="64" height="8" viewBox="0 0 64 8" fill="none" aria-hidden="true"><path d="M1 4c5-6 10-6 15 0s10 6 15 0 10-6 15 0 10 6 15 0" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg></div>
            <a href="{{ route('blog') }}" class="font-label text-label-lg text-primary hover:text-primary-hover inline-flex items-center gap-1 whitespace-nowrap">
              Xem tất cả bài viết
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
            </a>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">
            @foreach ($posts as $po)
<a href="{{ route('post', $po->slug) }}" class="bg-surface-container-low rounded-xl overflow-hidden border border-outline-variant flex flex-col hover:border-primary">
              <img src="{{ $po->imageUrl() }}" alt="{{ $po->t('title') }}" class="w-full h-52 object-cover">
              <div class="p-5 flex flex-col gap-2">
                <span class="font-label text-label-sm text-primary">{{ $po->category?->t('name') }} · {{ $po->published_at?->format('d/m/Y') }}</span>
                <h3 class="font-title text-title-md text-on-surface">{{ $po->t('title') }}</h3>
                <p class="font-body text-body-md text-on-surface-variant text-pretty">{{ $po->t('excerpt') }}</p>
              </div>
            </a>
@endforeach
          </div>
        </div>
      </section>

      <!-- 10. Form nhận báo giá: kèm danh sách sản phẩm đang chọn + ghi chú -->
@include('frontend.partials.lead-form')
@endsection
@push('scripts')
<script>
  function mxHl(t) { return mxEsc(t || '').replace(/\*(.+?)\*/g, '<span class="hero-hl">$1</span>'); }
  var currentSlide = 0;
  var slides = {!! $slides->toJson(JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES) !!};
  var FEATURED_URLS = {!! $featured->map(fn ($f) => route('product', $f->slug))->values()->toJson(JSON_UNESCAPED_SLASHES) !!};
    function renderSlide() {
      var s = slides[currentSlide];
      document.getElementById('hero-eyebrow').textContent = s.eyebrow;
      document.getElementById('hero-title').innerHTML = mxHl(s.title).replace(/([^.<>]+\.)(\s+|$)/g, '<span class="inline-block">$1</span> ');
      document.getElementById('hero-desc').textContent = s.desc;
      var img = document.getElementById('hero-image');
      img.src = s.image;
      img.alt = s.alt;

      var dots = document.querySelectorAll('.hero-dot');
      dots.forEach(function (dot, idx) {
        if (idx === currentSlide) {
          dot.classList.remove('w-2.5', 'bg-outline/40');
          dot.classList.add('w-7', 'bg-primary');
        } else {
          dot.classList.remove('w-7', 'bg-primary');
          dot.classList.add('w-2.5', 'bg-outline/40');
        }
      });
    }

  function nextSlide() { goToSlide(currentSlide + 1); }
  function prevSlide() { goToSlide(currentSlide - 1); }
  function goToSlide(index) { if (!slides.length) return; currentSlide = (index + slides.length) % slides.length; renderSlide(); }
    // Orbit: sản phẩm bay trên một cung tròn lớn; kéo "bánh xe" (hoặc kéo ngang trên sân khấu) để xoay.
    (function () {
      var sec = document.getElementById('san-pham');
      var stage = sec.querySelector('[data-so-stage]');
      var shoes = [].slice.call(sec.querySelectorAll('[data-so-shoe]'));
      var n = shoes.length;
      var wheel = sec.querySelector('[data-so-wheel]'), ridgeBox = sec.querySelector('[data-so-ridges]');
      var ring = sec.querySelector('[data-so-ring]'), ring2 = sec.querySelector('[data-so-ring2]');
      var info = sec.querySelector('.so-info');
      var elIdx = sec.querySelector('[data-so-idx]'), elTag = sec.querySelector('[data-so-tag]'), elName = sec.querySelector('[data-so-name]');
      var elSpec = sec.querySelector('[data-so-spec]'), elSizes = sec.querySelector('[data-so-sizes]'), addBtn = document.getElementById('wheel-add-btn');
      var ORBIT_IDS = {!! $featured->pluck('id')->map(fn ($i) => (string) $i)->toJson() !!};
      var SIZES = {!! $featured->map(fn ($f) => $f->sizeList())->toJson(JSON_UNESCAPED_UNICODE) !!};
      var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
      var mq = window.matchMedia('(max-width: 749.98px)');
      function clamp(x, a, b) { return x < a ? a : (x > b ? b : x); }
      function pad2(x) { return (x < 10 ? '0' : '') + x; }
      function wrapD(d) { d = ((d % n) + n) % n; return d > n / 2 ? d - n : d; }
      function idxOf(x) { return (((Math.round(x)) % n) + n) % n; }

      // hình học (số liệu lấy từ Nike Orbit: tâm cung, bán kính, góc anh hùng, bước góc, độ mờ dần)
      var W = 0, H = 0, G = null;
      function measure() {
        W = sec.clientWidth; H = sec.clientHeight;
        G = mq.matches
          ? { cx: W * 1.13, cy: H * 0.80, R: W * 0.95, hero: 128, step: 24, fade: 1.5 }
          : { cx: W * 0.80, cy: H * 1.17, R: H * 0.97, hero: 121, step: 21, fade: 2.5 };
        if (ring) { ring.style.width = ring.style.height = (G.R * 2) + 'px'; ring.style.transform = 'translate(' + (G.cx - G.R) + 'px,' + (G.cy - G.R) + 'px)'; }
        if (ring2) {
          var r2 = G.R - (shoes[0].offsetWidth || 300) * 0.32;
          ring2.style.width = ring2.style.height = (r2 * 2) + 'px';
          ring2.style.transform = 'translate(' + (G.cx - r2) + 'px,' + (G.cy - r2) + 'px)';
        }
        var rings = sec.querySelector('[data-so-rings]');
        if (rings) rings.style.setProperty('--so-fy', Math.round(wheel.getBoundingClientRect().top - sec.getBoundingClientRect().top) + 'px');
        kick();
      }

      var START = 1, v = START, target = START, vel = 0, dragV = START, dragging = false, wheelMode = false, active = -1, tNow = 0, moved = false;
      var TILT = 0.55, SIGN = -1;

      // gai bánh xe
      var RN = 44, ridges = [];
      for (var k = 0; k < RN; k++) { var r = document.createElement('i'); ridgeBox.appendChild(r); ridges.push(r); }
      function drawRidges() {
        var bw = ridgeBox.clientWidth || 1, off = -SIGN * v * 0.9;
        for (var k = 0; k < RN; k++) {
          var phi = ((k / RN) * Math.PI * 2 + off) % (Math.PI * 2);
          if (phi < 0) phi += Math.PI * 2;
          if (phi > Math.PI) phi -= Math.PI * 2;
          var el = ridges[k];
          if (Math.abs(phi) >= Math.PI / 2) { el.style.opacity = '0'; continue; }
          var c = Math.cos(phi), w = Math.max(1, 5 * c), x = bw * (0.5 + 0.5 * Math.sin(phi)) - w / 2;
          el.style.transform = 'translateX(' + x.toFixed(1) + 'px) scaleX(' + (w / 4).toFixed(3) + ')';
          el.style.opacity = (0.25 + 0.75 * c).toFixed(3);
        }
      }

      function render() {
        if (!G) return;
        for (var i = 0; i < n; i++) {
          var el = shoes[i], d = wrapD(i - v), ad = Math.abs(d);
          var ang = G.hero - d * G.step, rad = ang * Math.PI / 180;
          var x = G.cx + G.R * Math.cos(rad), y = G.cy - G.R * Math.sin(rad);
          var rot = -(ang - G.hero) * TILT;
          var sc = Math.max(0.3, 1 - 0.36 * ad);
          var op = ad > G.fade + 1.1 ? 0 : clamp(1 - (ad - G.fade) * 0.9, 0, 1);
          var bob = !reduce && ad < 0.5 ? Math.sin(tNow / 700) * 5 * (1 - ad * 2) : 0;
          el.style.transform = 'translate3d(' + x.toFixed(1) + 'px,' + (y + bob).toFixed(1) + 'px,0) translate(-50%,-62%) rotate(' + rot.toFixed(2) + 'deg) scale(' + sc.toFixed(4) + ')';
          el.style.opacity = op.toFixed(3);
          el.style.zIndex = 100 - Math.round(ad * 10);
          el.style.pointerEvents = op < 0.15 ? 'none' : '';
        }
        drawRidges();
        var a = idxOf(v);
        if (a !== active) setActive(a);
      }

      var raf = 0, lastTs = 0;
      function damp(goal, st, dt) {   // lò xo tắt dần tới hạn: không nảy, không giật
        var omega = 2 / st, x = omega * dt, e = 1 / (1 + x + 0.48 * x * x + 0.235 * x * x * x);
        var ch = v - goal, tmp = (vel + omega * ch) * dt;
        vel = (vel - omega * tmp) * e;
        v = goal + (ch + tmp) * e;
      }
      function tick(ts) {
        raf = 0;
        var dt = lastTs ? Math.min(0.05, (ts - lastTs) / 1000) : 1 / 60;
        lastTs = ts; tNow = ts;
        var goal = dragging ? dragV : target;
        damp(goal, dragging ? (wheelMode ? 0.16 : 0.08) : 0.70, dt);
        var still = !dragging && Math.abs(goal - v) < 0.0004 && Math.abs(vel) < 0.0004;
        if (still) { v = goal; vel = 0; }
        render();
        if (!still || dragging || (!reduce && !document.hidden)) raf = requestAnimationFrame(tick); else lastTs = 0;
      }
      function kick() { if (!raf) raf = requestAnimationFrame(tick); }
      function goTo(t) { target = t; kick(); }
      function step(dir) { goTo(Math.round(target) + dir); }
      function goToIndex(i) { goTo(Math.round(target + wrapD(i - target))); }

      // thông tin + quy cách của sản phẩm đang ở trước
      var picked = 0;
      function paintSizes(i) {
        var arr = SIZES[i]; picked = 0;
        addBtn.setAttribute('data-id', ORBIT_IDS[i]); addBtn.setAttribute('data-size', arr[0]);
        elSizes.innerHTML = '';
        arr.forEach(function (s, k) {
          var b = document.createElement('button');
          b.type = 'button';
          b.className = 'so-size' + (arr.length === 1 ? ' so-wide' : '') + (k === 0 ? ' so-on' : '');
          b.textContent = s;
          b.setAttribute('aria-pressed', k === 0 ? 'true' : 'false');
          b.addEventListener('click', function () {
            picked = k; addBtn.setAttribute('data-size', arr[k]);
            [].forEach.call(elSizes.children, function (c, j) { c.classList.toggle('so-on', j === k); c.setAttribute('aria-pressed', j === k ? 'true' : 'false'); });
            resetAdd();
          });
          elSizes.appendChild(b);
        });
      }
      function resetAdd() {
        var icon = addBtn.querySelector('.material-symbols-outlined');
        if (icon) icon.textContent = 'add';
        addBtn.classList.remove('bg-success');
        addBtn.classList.add('bg-primary', 'hover:bg-primary-hover');
      }
      function setActive(i) {
        var first = active < 0;
        active = i;
        shoes.forEach(function (s, k) { s.setAttribute('tabindex', k === i ? '0' : '-1'); });
        wheel.setAttribute('aria-valuenow', i + 1);
        wheel.setAttribute('aria-valuetext', shoes[i].getAttribute('data-name') + ', ' + (i + 1) + ' / ' + n);
        var fill = function () {
          elIdx.textContent = pad2(i + 1) + ' / ' + pad2(n);
          elTag.textContent = shoes[i].getAttribute('data-tag');
          elName.textContent = shoes[i].getAttribute('data-name');
          elSpec.textContent = SIZES[i].join(' · ');
          var lk = document.getElementById('so-view-link'); if (lk) { lk.href = FEATURED_URLS[i] || '#tat-ca-san-pham'; lk.onclick = function (e) { e.preventDefault(); MXPopup.open(ORBIT_IDS[i], lk, { ids: ORBIT_IDS, onClose: function (k) { goToIndex(k); } }); }; }
          paintSizes(i); resetAdd();
          info.classList.remove('so-swap');
        };
        if (first || reduce) fill();
        else { info.classList.add('so-swap'); setTimeout(fill, 220); }
        // đồng bộ với bộ đếm cũ trên trang (nếu có)
        var legacy = document.getElementById('wheel-counter'); if (legacy) legacy.textContent = pad2(i + 1);
      }

      // kéo bánh xe / kéo sân khấu
      var drag = null;
      // sản phẩm nằm dưới con trỏ: ưu tiên cái ở phía trước, bỏ qua cái đã mờ (hộp nút chồng lên nhau nên không dùng e.target)
      function shoeAt(x, y) {
        var best = null, bz = -1e9;
        shoes.forEach(function (s) {
          if (parseFloat(s.style.opacity || 1) < 0.2) return;
          var r = s.querySelector('img').getBoundingClientRect(), z = parseInt(s.style.zIndex || 0, 10);
          if (x >= r.left && x <= r.right && y >= r.top && y <= r.bottom && z > bz) { best = s; bz = z; }
        });
        return best;
      }
      function openProduct(i, trigger) {
        if (i < 0) return;
        MXPopup.open(ORBIT_IDS[i], trigger, { ids: ORBIT_IDS, onClose: function (k) { goToIndex(k); } });
      }
      function startDrag(e, src, pps) {
        if (e.button != null && e.button !== 0) return;
        drag = { id: e.pointerId, x: e.clientX, y: e.clientY, lx: e.clientX, lt: performance.now(), t0: performance.now(), vv: 0, pps: pps, live: false, v0: v, shoe: shoeAt(e.clientX, e.clientY) };
      }
      function moveDrag(e) {
        if (!drag || e.pointerId !== drag.id) return;
        var dx = e.clientX - drag.x, dy = e.clientY - drag.y;
        if (!drag.live) {
          if (Math.abs(dx) < 8 || Math.abs(dx) < Math.abs(dy)) { if (Math.abs(dy) > 10) drag = null; return; }
          drag.live = true; dragging = true; drag.v0 = dragV = v; drag.x = e.clientX;
          stage.classList.add('so-dragging');
          try { (drag.src || stage).setPointerCapture(e.pointerId); } catch (er) {}
        }
        moved = true;
        var now = performance.now(), dt = Math.max(1, now - drag.lt);
        drag.vv = drag.vv * 0.6 + (SIGN * (e.clientX - drag.lx) / drag.pps / dt) * 0.4;
        drag.lx = e.clientX; drag.lt = now;
        dragV = drag.v0 + SIGN * dx / drag.pps;
        kick();
      }
      function endDrag(e) {
        if (!drag || (e && e.pointerId !== drag.id)) return;
        var d = drag; drag = null;
        stage.classList.remove('so-dragging');
        if (!d.live) {                                  // không kéo (< 8px) = bấm: mở popup, KHÔNG xoay bánh xe
          if (d.shoe && e && e.type === 'pointerup' && performance.now() - d.t0 < 700) openProduct(shoes.indexOf(d.shoe), d.shoe);
          return;
        }
        dragging = false;
        var fresh = performance.now() - d.lt < 80;
        goTo(Math.round(dragV + (fresh ? clamp(d.vv * 110, -2.5, 2.5) : 0)));
        setTimeout(function () { moved = false; }, 0);
      }
      wheel.addEventListener('pointerdown', function (e) { startDrag(e, wheel, mq.matches ? 46 : 64); });
      stage.addEventListener('pointerdown', function (e) { startDrag(e, stage, mq.matches ? 130 : 220); });
      window.addEventListener('pointermove', moveDrag);
      window.addEventListener('pointerup', endDrag);
      window.addEventListener('pointercancel', endDrag);
      stage.addEventListener('dragstart', function (e) { e.preventDefault(); });
      shoes.forEach(function (el, i) {
        el.addEventListener('click', function (e) { if (e.detail === 0) openProduct(i, el); });   // phím Enter/Space; chuột & cảm ứng xử lý ở pointerup
      });

      // lăn chuột / trackpad
      var wTimer = null;
      function wheelMove(delta) {
        if (!wheelMode) { wheelMode = true; dragV = dragging ? dragV : v; }
        dragging = true;
        dragV += delta / 240;
        kick();
        if (wTimer) clearTimeout(wTimer);
        wTimer = setTimeout(function () { dragging = false; wheelMode = false; goTo(Math.round(dragV)); }, 160);
      }
      wheel.addEventListener('wheel', function (e) {
        e.preventDefault();
        var dlt = Math.abs(e.deltaX) > Math.abs(e.deltaY) ? e.deltaX : e.deltaY;
        if (e.deltaMode === 1) dlt *= 32;
        wheelMove(dlt);
      }, { passive: false });
      stage.addEventListener('wheel', function (e) {
        if (Math.abs(e.deltaX) <= Math.abs(e.deltaY) || Math.abs(e.deltaX) < 2) return;
        e.preventDefault();
        wheelMove(-SIGN * e.deltaX);
      }, { passive: false });
      wheel.addEventListener('keydown', function (e) {
        var k = e.key;
        if (k === 'ArrowRight' || k === 'ArrowDown') { e.preventDefault(); step(1); }
        else if (k === 'ArrowLeft' || k === 'ArrowUp') { e.preventDefault(); step(-1); }
        else if (k === 'Home') { e.preventDefault(); goToIndex(0); }
        else if (k === 'End') { e.preventDefault(); goToIndex(n - 1); }
      });

      // vào màn hình thì "rơi" xoay vào như Nike Orbit
      if (!reduce && 'IntersectionObserver' in window) {
        v = START + 2.4;
        var landed = false;
        var land = function () { if (landed) return; landed = true; goTo(START); if (io) io.disconnect(); };
        var io = new IntersectionObserver(function (es) {
          if (es[0].isIntersecting) land();
        }, { threshold: 0.35 });
        io.observe(sec);
        // trang mở thẳng tại #san-pham: nếu đã nằm trong màn hình mà observer chưa kịp báo thì vẫn dừng đúng chỗ
        setTimeout(function () {
          var r = sec.getBoundingClientRect();
          if (r.top < window.innerHeight * 0.65 && r.bottom > window.innerHeight * 0.35) land();
        }, 900);
      }

      window.addEventListener('resize', measure);
      if (mq.addEventListener) mq.addEventListener('change', measure);
      sec.classList.add('so-ready');
      measure();
      // font/ảnh tải xong có thể đổi kích thước
      window.addEventListener('load', measure);
    })();

</script>
@endpush
