      <section id="lien-he" class="bg-surface-container-low py-section-sm lg:py-section border-t border-outline-variant scroll-mt-20">
        <div class="max-w-[1000px] mx-auto px-page-margin flex flex-col gap-gutter-lg">
          <div class="flex flex-col gap-2 text-center">
            <span class="font-label text-[12px] font-bold tracking-[0.18em] uppercase text-primary">{{ ct('h.lead.e') }}</span><h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-on-surface text-balance">{!! hl(ct('h.lead.t')) !!}</h2>
<svg class="text-primary mt-1 self-center" width="64" height="8" viewBox="0 0 64 8" fill="none" aria-hidden="true"><path d="M1 4c5-6 10-6 15 0s10 6 15 0 10-6 15 0 10 6 15 0" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
            <p class="font-body text-body-md text-on-surface-variant">Gửi danh sách sản phẩm và khu vực giao hàng, Mixiang gọi lại báo giá. Giá đã gồm VAT, chưa gồm vận chuyển.</p>
          </div>

          <form id="lead-form" novalidate class="w-full bg-surface rounded-2xl p-5 sm:p-8 border border-outline-variant grid grid-cols-1 lg:grid-cols-2 gap-gutter-lg text-left">
            <!-- Cột trái: danh sách đang chọn -->
            <div class="flex flex-col gap-3">
              <div class="flex items-center justify-between gap-3">
                <span class="font-label text-label-lg text-on-surface">Sản phẩm đang chọn <span id="lf-count" class="text-on-surface-variant tabular-nums"></span></span>
                <button type="button" onclick="mxOpenQuote()" class="font-label text-label-md text-primary hover:underline">Sửa danh sách</button>
              </div>
              <div id="lf-cart" class="flex flex-col gap-2 rounded-xl bg-surface-container-low border border-outline-variant p-3 min-h-[120px]"></div>
              <label class="flex flex-col gap-1.5">
                <span class="font-label text-label-md text-on-surface">Ghi chú</span>
                <textarea name="note" rows="4" placeholder="Địa chỉ giao hàng, khu vực, thời gian cần hàng, yêu cầu thêm… (VD: Giao về Từ Sơn, Bắc Ninh; cần xuất hóa đơn công ty)" class="w-full px-4 py-3 rounded-2xl border border-outline-variant bg-surface text-body-md text-on-surface placeholder:text-outline focus:border-primary focus:ring-1 focus:ring-primary resize-y"></textarea>
              </label>
            </div>

            <!-- Cột phải: thông tin liên hệ -->
            <div class="flex flex-col gap-gutter-md">
              <label class="flex flex-col gap-1.5">
                <span class="font-label text-label-md text-on-surface">Số điện thoại *</span>
                <div class="relative flex items-center">
                  <span class="material-symbols-outlined text-[20px] text-on-surface-variant absolute left-4 pointer-events-none" aria-hidden="true">call</span>
                  <input name="phone" type="tel" required inputmode="tel" autocomplete="tel" placeholder="09xx xxx xxx" class="w-full min-h-[44px] pl-11 pr-4 py-2.5 rounded-full border border-outline-variant bg-surface text-body-md text-on-surface tabular-nums placeholder:text-outline focus:border-primary focus:ring-1 focus:ring-primary">
                </div>
                <span class="lf-err hidden font-label text-label-sm text-error">Số điện thoại chưa hợp lệ.</span>
              </label>
              <fieldset class="flex flex-col gap-1.5">
                <legend class="font-label text-label-md text-on-surface mb-1.5">Bạn là</legend>
                <div class="flex flex-wrap gap-2">
                  <label class="cursor-pointer"><input type="radio" name="ctype" value="Đại lý / cửa hàng VLXD" class="peer sr-only" checked><span class="inline-flex px-3.5 py-2 rounded-full border border-outline-variant font-label text-label-md text-on-surface-variant peer-checked:bg-primary-container peer-checked:border-primary peer-checked:text-on-surface peer-focus-visible:ring-2 peer-focus-visible:ring-primary">Đại lý / cửa hàng</span></label>
                  <label class="cursor-pointer"><input type="radio" name="ctype" value="Nhà thầu / đội thợ" class="peer sr-only"><span class="inline-flex px-3.5 py-2 rounded-full border border-outline-variant font-label text-label-md text-on-surface-variant peer-checked:bg-primary-container peer-checked:border-primary peer-checked:text-on-surface peer-focus-visible:ring-2 peer-focus-visible:ring-primary">Nhà thầu / đội thợ</span></label>
                  <label class="cursor-pointer"><input type="radio" name="ctype" value="Chủ nhà / khách lẻ" class="peer sr-only"><span class="inline-flex px-3.5 py-2 rounded-full border border-outline-variant font-label text-label-md text-on-surface-variant peer-checked:bg-primary-container peer-checked:border-primary peer-checked:text-on-surface peer-focus-visible:ring-2 peer-focus-visible:ring-primary">Chủ nhà / khách lẻ</span></label>
                </div>
              </fieldset>
              <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                <label class="flex flex-col gap-1.5">
                  <span class="font-label text-label-md text-on-surface">Họ tên</span>
                  <input name="name" type="text" autocomplete="name" placeholder="Ví dụ: Anh Minh" class="w-full min-h-[44px] px-4 py-2.5 rounded-full border border-outline-variant bg-surface text-body-md text-on-surface placeholder:text-outline focus:border-primary focus:ring-1 focus:ring-primary">
                </label>
                <label class="flex flex-col gap-1.5">
                  <span class="font-label text-label-md text-on-surface">Tỉnh / thành phố</span>
                  <input name="province" type="text" autocomplete="address-level1" placeholder="Ví dụ: Hà Nội" class="w-full min-h-[44px] px-4 py-2.5 rounded-full border border-outline-variant bg-surface text-body-md text-on-surface placeholder:text-outline focus:border-primary focus:ring-1 focus:ring-primary">
                </label>
              </div>
              <label class="flex flex-col gap-1.5">
                <span class="font-label text-label-md text-on-surface">Tên cửa hàng / công ty</span>
                <input name="shop" type="text" autocomplete="organization" placeholder="Không bắt buộc" class="w-full min-h-[44px] px-4 py-2.5 rounded-full border border-outline-variant bg-surface text-body-md text-on-surface placeholder:text-outline focus:border-primary focus:ring-1 focus:ring-primary">
              </label>
              <button type="submit" class="mt-auto w-full inline-flex items-center justify-center min-h-[48px] px-6 py-2.5 rounded-full bg-primary text-on-primary font-label text-label-lg whitespace-nowrap hover:bg-primary-hover">
                <span>Gửi yêu cầu báo giá</span>
              </button>
            </div>

            <div id="lead-done" hidden class="lg:col-span-2 rounded-xl bg-primary-container border border-primary p-4 flex flex-col sm:flex-row sm:items-center gap-3">
              <span class="material-symbols-outlined text-success" aria-hidden="true">check_circle</span>
              <p class="flex-1 text-body-md text-on-surface">Mixiang đã nhận yêu cầu và sẽ gọi lại số <strong id="lead-phone" class="tabular-nums"></strong>. Muốn nhanh hơn, gửi luôn danh sách qua Zalo.</p>
              <button type="button" id="lead-zalo" class="inline-flex items-center justify-center gap-2 min-h-[44px] px-5 rounded-full bg-[#0068FF] text-white font-label text-label-md">Sao chép &amp; mở Zalo</button>
            </div>
          </form>

          <div class="flex flex-wrap items-center justify-center gap-gutter-md">
            <a href="tel:{{ hotline_tel() }}" class="inline-flex items-center gap-2 min-h-[44px] px-5 py-2 rounded-full bg-surface border border-outline-variant text-on-surface font-label text-label-md hover:border-primary">
              <span class="material-symbols-outlined text-[18px] text-primary" aria-hidden="true">call</span>
              <span class="tabular-nums">{{ __('Gọi') }} {{ setting('contact_hotline') ?: setting('contact_phone') }}</span>
            </a>
            <a href="https://zalo.me/{{ zalo_no() }}" target="_blank" rel="noopener" class="inline-flex items-center gap-2 min-h-[44px] px-5 py-2 rounded-full bg-surface border border-outline-variant text-on-surface font-label text-label-md hover:border-primary">
              <span class="material-symbols-outlined text-[18px] text-primary" aria-hidden="true">chat</span>
              <span>Nhắn Zalo</span>
            </a>
          </div>
        </div>
      </section>
    </main>
