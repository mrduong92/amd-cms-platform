{{-- Ô nhập đa ngôn ngữ cho cột JSON {"vi","en","zh"}: chỉ hiện MỘT ô theo ngôn ngữ đang chọn ở công tắc trên thanh đầu trang; cả 3 ô vẫn được gửi đi.
     Tham số: $name, $label, $value (mảng|null), $type = text|textarea, $required, $placeholder (gợi ý cho tiếng Việt) --}}
@php $val = old($name, is_array($value ?? null) ? $value : []); $type = $type ?? 'text'; @endphp
<div class="mb-3 tri-field" data-mx-group>
  <label class="form-label fw-semibold">{{ $label }} @if (!empty($required))<span class="text-danger">*</span>@endif</label>
  @foreach (['vi' => 'Tiếng Việt', 'en' => 'English', 'zh' => '中文'] as $code => $ln)
    <div class="mx-lang-row" data-mx-l="{{ $code }}">
      @if ($type === 'textarea')<textarea class="form-control" rows="2" name="{{ $name }}[{{ $code }}]" data-lang="{{ $code }}" @if ($code === 'vi' && !empty($required)) required @endif @if ($code === 'vi' && !empty($placeholder)) placeholder="{{ $placeholder }}" @endif>{{ $val[$code] ?? '' }}</textarea>
      @else<input type="text" class="form-control" name="{{ $name }}[{{ $code }}]" value="{{ $val[$code] ?? '' }}" data-lang="{{ $code }}" @if ($code === 'vi' && !empty($required)) required @endif @if ($code === 'vi' && !empty($placeholder)) placeholder="{{ $placeholder }}" @endif>@endif
    </div>
  @endforeach
</div>
