{{-- Chọn file/ảnh từ File Manager (lfm). Tham số: $id, $name, $value, $type = image|file, $label --}}
@php $type = $type ?? 'image'; @endphp
<div class="mb-3">
  <label for="{{ $id }}" class="form-label fw-semibold">{{ $label }}</label>
  <div class="input-group">
    <input type="text" class="form-control" id="{{ $id }}" name="{{ $name }}" value="{{ old($name, $value ?? '') }}" readonly>
    <button type="button" class="btn btn-outline-secondary" onclick="openFileBrowser('{{ $id }}', '{{ $type }}')"><i class="bi bi-folder2-open"></i> Chọn {{ $type === 'image' ? 'ảnh' : 'file' }}</button>
  </div>
  @if (!empty($help))<small class="text-muted">{{ $help }}</small>@endif
  @if ($type === 'image')<img id="{{ $id }}_preview" src="{{ old($name, $value ?? '') ? storage_url(old($name, $value ?? '')) : '' }}" alt="" class="img-thumbnail mt-2" style="max-width: 180px; {{ old($name, $value ?? '') ? '' : 'display:none;' }}">@endif
</div>
