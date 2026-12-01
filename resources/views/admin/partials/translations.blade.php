{{-- Các ô bản dịch EN / 中文 của một model. Không hiện thành thẻ riêng: nằm trong kho ẩn, JS (layout) đặt từng ô ngay cạnh ô tiếng Việt tương ứng
     và chỉ hiện ô của ngôn ngữ đang chọn ở công tắc trên thanh đầu trang. Tham số: $model (có thể chưa lưu), $fields = Model::TRANSLATABLE --}}
@php
  $tr = $model->translations ?? [];
  $uid = 'tr'.substr(md5(uniqid('', true)), 0, 6);
  $labels = ['name' => 'Tên', 'title' => 'Tiêu đề', 'short_description' => 'Mô tả ngắn', 'description' => 'Mô tả chi tiết', 'guide' => 'Hướng dẫn thi công', 'specs' => 'Thông số kỹ thuật (mỗi dòng "Tên: giá trị")', 'excerpt' => 'Tóm tắt', 'content' => 'Nội dung', 'subtitle' => 'Dòng nhỏ phía trên', 'hint' => 'Mô tả ngắn'];
@endphp
<div class="d-none" data-mx-translations id="{{ $uid }}">
  @foreach (['en', 'zh'] as $code)
    @foreach ($fields as $name => $type)
      @php $val = old("translations.$code.$name", $tr[$code][$name] ?? ''); $fid = "$uid-$code-$name"; @endphp
      <div class="mb-3 mx-tr-block" data-mx-l="{{ $code }}" data-mx-field="{{ $name }}">
        <label class="form-label" for="{{ $fid }}">{{ $labels[$name] ?? $name }}</label>
        @if ($type === 'text')<input class="form-control" id="{{ $fid }}" name="translations[{{ $code }}][{{ $name }}]" value="{{ $val }}" data-field="{{ $name }}" data-lang="{{ $code }}">
        @else<textarea class="form-control {{ $type === 'editor' ? 'tr-editor' : '' }}" id="{{ $fid }}" rows="{{ $type === 'editor' ? 8 : 3 }}" name="translations[{{ $code }}][{{ $name }}]" data-field="{{ $name }}" data-lang="{{ $code }}" data-type="{{ $type }}">{{ $val }}</textarea>@endif
      </div>
    @endforeach
  @endforeach
</div>
