{{-- Một mục trong danh sách lặp ở /admin/content. Tham số: $kind = 'list'|'hero', $uid, $def (cấu hình danh sách), $name (tên danh sách), $item (mảng dữ liệu hoặc []) --}}
@php
  $item = $item ?? []; $kind = $kind ?? 'list'; $isHero = $kind === 'hero';
  $pfx = match ($kind) { 'hero' => "h[$uid]", 'video' => "v[$uid]", 'review' => "r[$uid]", 'faq' => "q[$uid]", default => 'l['.str_replace('.', '_', $name)."][$uid]" };
  $activeSw = fn () => '<div class="form-check form-switch mb-0 ms-2"><input class="form-check-input" type="checkbox" name="'.$pfx.'[is_active]" value="1" id="act-'.$uid.'-'.$kind.'" '.(($item['is_active'] ?? true) ? 'checked' : '').'><label class="form-check-label small" for="act-'.$uid.'-'.$kind.'">'.e(__('Hiển thị')).'</label></div>';
@endphp
<div class="mx-item border rounded p-3 mb-2 bg-body" data-mx-item>
  <div class="d-flex align-items-center gap-2 mb-2">
    <span class="badge text-bg-primary mx-no">1</span>
    <span class="fw-semibold text-truncate text-muted small mx-sum"></span>
    @if (in_array($kind, ['video', 'review', 'faq'])){!! $activeSw() !!}@endif
    <div class="ms-auto btn-group btn-group-sm" role="group">
      <button type="button" class="btn btn-outline-secondary" data-mx-up title="{{ __('Lên') }}"><i class="bi bi-arrow-up"></i></button>
      <button type="button" class="btn btn-outline-secondary" data-mx-down title="{{ __('Xuống') }}"><i class="bi bi-arrow-down"></i></button>
      <button type="button" class="btn btn-outline-danger" data-mx-del title="{{ __('Xóa mục này') }}"><i class="bi bi-trash"></i></button>
    </div>
  </div>
  @if ($kind === 'video')
    <input type="hidden" name="{{ $pfx }}[id]" value="{{ $item['id'] ?? '' }}">
    <div class="row g-3">
      <div class="col-md-4">
        @include('admin.partials.file-picker', ['id' => 'vid-img-'.$uid, 'name' => $pfx.'[image]', 'value' => $item['image'] ?? '', 'type' => 'image', 'label' => 'Ảnh bìa', 'help' => __('Để trống: hệ thống tự lấy ảnh bìa từ link video khi lưu.')])
      </div>
      <div class="col-md-8">
        <div class="mb-3">
          <label class="form-label fw-semibold">{{ __('Link video (YouTube, Facebook video/reel, Vimeo)') }}</label>
          <div class="input-group">
            <input class="form-control" name="{{ $pfx }}[url]" value="{{ $item['url'] ?? '' }}" placeholder="https://www.facebook.com/reel/…  hoặc  https://www.youtube.com/watch?v=…" data-mx-url>
            <button type="button" class="btn btn-outline-primary" data-mx-vid-fetch><i class="bi bi-magic me-1"></i> {{ __('Lấy thông tin tự động') }}</button>
          </div>
          <div class="form-text mx-vid-note">{{ __('Dán link rồi bấm nút: điền thời lượng, ảnh bìa (YouTube/Vimeo còn lấy cả tiêu đề).') }}</div>
        </div>
        @include('admin.partials.tri-field', ['name' => $pfx.'[title]', 'label' => 'Tiêu đề', 'value' => $item['title'] ?? [], 'type' => 'text'])
        @include('admin.partials.tri-field', ['name' => $pfx.'[description]', 'label' => 'Mô tả', 'value' => $item['description'] ?? [], 'type' => 'textarea'])
        <div class="mb-0" style="max-width:220px"><label class="form-label fw-semibold">{{ __('Thời lượng (VD 02:45)') }}</label><input class="form-control" name="{{ $pfx }}[duration]" value="{{ $item['duration'] ?? '' }}" data-mx-dur></div>
      </div>
    </div>
  @elseif ($kind === 'review')
    <input type="hidden" name="{{ $pfx }}[id]" value="{{ $item['id'] ?? '' }}">
    <div class="row g-3">
      <div class="col-md-4"><label class="form-label fw-semibold">{{ __('Tên người đánh giá') }}</label><input class="form-control" name="{{ $pfx }}[author]" value="{{ $item['author'] ?? '' }}" data-mx-sum>
        <label class="form-label fw-semibold mt-3">{{ __('Số sao (1-5)') }}</label><input type="number" min="1" max="5" class="form-control" name="{{ $pfx }}[rating]" value="{{ $item['rating'] ?? 5 }}" style="max-width:120px"></div>
      <div class="col-md-8">
        @include('admin.partials.tri-field', ['name' => $pfx.'[role]', 'label' => 'Chức danh / nơi ở', 'value' => $item['role'] ?? [], 'type' => 'text'])
        @include('admin.partials.tri-field', ['name' => $pfx.'[content]', 'label' => 'Nội dung', 'value' => $item['content'] ?? [], 'type' => 'textarea'])
      </div>
    </div>
  @elseif ($kind === 'faq')
    <input type="hidden" name="{{ $pfx }}[id]" value="{{ $item['id'] ?? '' }}">
    @include('admin.partials.tri-field', ['name' => $pfx.'[question]', 'label' => 'Câu hỏi', 'value' => $item['question'] ?? [], 'type' => 'text'])
    @include('admin.partials.tri-field', ['name' => $pfx.'[answer]', 'label' => 'Câu trả lời', 'value' => $item['answer'] ?? [], 'type' => 'textarea'])
  @elseif ($isHero)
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
