{{-- Một mục trong danh sách lặp ở /admin/content. Tham số: $kind = 'list'|'hero', $uid, $def (cấu hình danh sách), $name (tên danh sách), $item (mảng dữ liệu hoặc []) --}}
@php $item = $item ?? []; $isHero = ($kind ?? 'list') === 'hero'; $pfx = $isHero ? "h[$uid]" : 'l['.str_replace('.', '_', $name)."][$uid]"; @endphp
<div class="mx-item border rounded p-3 mb-2 bg-body" data-mx-item>
  <div class="d-flex align-items-center gap-2 mb-2">
    <span class="badge text-bg-primary mx-no">1</span>
    <span class="fw-semibold text-truncate text-muted small mx-sum"></span>
    <div class="ms-auto btn-group btn-group-sm" role="group">
      <button type="button" class="btn btn-outline-secondary" data-mx-up title="{{ __('Lên') }}"><i class="bi bi-arrow-up"></i></button>
      <button type="button" class="btn btn-outline-secondary" data-mx-down title="{{ __('Xuống') }}"><i class="bi bi-arrow-down"></i></button>
      <button type="button" class="btn btn-outline-danger" data-mx-del title="{{ __('Xóa mục này') }}"><i class="bi bi-trash"></i></button>
    </div>
  </div>
  @if ($isHero)
    <input type="hidden" name="{{ $pfx }}[id]" value="{{ $item['id'] ?? '' }}">
    <div class="row g-3">
      <div class="col-md-4">
        @include('admin.partials.file-picker', ['id' => 'hero-img-'.$uid, 'name' => $pfx.'[image]', 'value' => $item['image'] ?? '', 'type' => 'image', 'label' => 'Ảnh (nên vuông hoặc 4:3)'])
      </div>
      <div class="col-md-8">
        @include('admin.partials.tri-field', ['name' => $pfx.'[subtitle]', 'label' => 'Dòng nhỏ phía trên', 'value' => $item['subtitle'] ?? [], 'type' => 'text'])
        @include('admin.partials.tri-field', ['name' => $pfx.'[title]', 'label' => 'Tiêu đề (đặt *cụm từ nổi bật* giữa hai dấu *)', 'value' => $item['title'] ?? [], 'type' => 'text'])
        @include('admin.partials.tri-field', ['name' => $pfx.'[description]', 'label' => 'Mô tả ngắn', 'value' => $item['description'] ?? [], 'type' => 'textarea'])
      </div>
    </div>
  @else
    <div class="row g-3">
      @foreach ($def['fields'] as $f => [$label, $fk])
        @if ($fk === 'icon')
          <div class="col-md-4 col-lg-3">
            <label class="form-label fw-semibold">{{ $label }}</label>
            <div class="input-group">
              <span class="input-group-text"><span class="material-symbols-outlined mx-ic" style="font-size:22px;line-height:1">{{ $item[$f] ?? '' }}</span></span>
              <input type="text" class="form-control mx-icon-in" list="mx-icons" name="{{ $pfx }}[{{ $f }}]" value="{{ $item[$f] ?? '' }}" placeholder="sell" autocomplete="off">
              <button type="button" class="btn btn-outline-secondary" data-mx-icon-pick title="{{ __('Chọn icon') }}"><i class="bi bi-grid-3x3-gap"></i></button>
            </div>
          </div>
        @endif
      @endforeach
      @php $texts = collect($def['fields'])->filter(fn ($x) => $x[1] !== 'icon'); $hasIcon = collect($def['fields'])->contains(fn ($x) => $x[1] === 'icon'); @endphp
      <div class="{{ $hasIcon ? 'col-md-8 col-lg-9' : 'col-12' }}">
        <div class="row g-0 column-gap-3">
          @foreach ($texts as $f => [$label, $fk])
            <div class="{{ $fk === 'text' || $texts->count() === 1 ? 'col-12' : 'col-md' }}">
              @include('admin.partials.tri-field', ['name' => $pfx.'['.$f.']', 'label' => $label, 'value' => $item[$f] ?? [], 'type' => $fk === 'text' ? 'textarea' : 'text'])
            </div>
          @endforeach
        </div>
      </div>
    </div>
  @endif
</div>
