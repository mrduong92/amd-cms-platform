{{-- Form danh mục dùng chung Thêm / Sửa. Tham số: $category (model, có thể chưa lưu), $parents --}}
@php $isEdit = $category->exists; @endphp
<form action="{{ $isEdit ? route('admin.categories.update', $category) : route('admin.categories.store') }}" method="POST">
    @csrf
    @if ($isEdit) @method('PUT') @endif
    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header"><h3 class="card-title">@if ($isEdit){{ __('Danh mục') }}: <b>{{ $category->t('name') }}</b>@else{{ __('Thông tin danh mục') }}@endif</h3></div>
                <div class="card-body">
                    <div class="mb-3">
                        <label for="name" class="form-label">Tên danh mục <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $category->name) }}" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Mô tả</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="3">{{ old('description', $category->description) }}</textarea>
                        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="type" class="form-label">Loại danh mục <span class="text-danger">*</span></label>
                            <select class="form-select @error('type') is-invalid @enderror" id="type" name="type" required>
                                @foreach (['product' => 'Sản phẩm (nhóm sản phẩm)', 'post' => 'Bài viết (chuyên mục)', 'service' => 'Dịch vụ'] as $k => $l)<option value="{{ $k }}" @selected(old('type', $category->type ?: 'product') == $k)>{{ $l }}</option>@endforeach
                            </select>
                            @error('type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="parent_id" class="form-label">Danh mục cha</label>
                            <select class="form-select @error('parent_id') is-invalid @enderror" id="parent_id" name="parent_id">
                                <option value="">-- Không có --</option>
                                @foreach ($parents as $parent)<option value="{{ $parent->id }}" @selected(old('parent_id', $category->parent_id) == $parent->id)>{{ $parent->name }}</option>@endforeach
                            </select>
                            @error('parent_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6 mb-1">
                            <label for="icon" class="form-label">Icon (Material Symbols)</label>
                            <input type="text" class="form-control @error('icon') is-invalid @enderror" id="icon" name="icon" value="{{ old('icon', $category->icon) }}" placeholder="vd: roofing">
                            <small class="text-muted">Xem icon tại <a href="https://fonts.google.com/icons" target="_blank">Google Fonts Icons</a></small>
                            @error('icon')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>
            </div>

            @include('admin.partials.translations', ['model' => $category, 'fields' => \App\Models\Category::TRANSLATABLE])
        </div>

        <div class="col-lg-4 mx-side">
                @include('admin.partials.publish-box', ['back' => route('admin.categories.index'), 'label' => $isEdit ? 'Cập nhật' : 'Lưu', 'model' => $category])
            <div class="mx-side-sticky">
                <div class="card">
                    <div class="card-header"><h3 class="card-title">Hiển thị</h3></div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="image" class="form-label">Ảnh đại diện (hiện ở trang chủ)</label>
                            <div class="input-group">
                                <input type="text" class="form-control" id="image" name="image" value="{{ old('image', $category->image) }}" readonly>
                                <button type="button" class="btn btn-outline-secondary" onclick="openFileBrowser('image', 'image')"><i class="bi bi-folder2-open"></i> Chọn</button>
                            </div>
                            <img id="image_preview" src="{{ old('image', $category->image) ? storage_url(old('image', $category->image)) : '' }}" alt="" class="img-thumbnail mt-2 w-100" style="max-width:240px; {{ old('image', $category->image) ? '' : 'display:none;' }}">
                        </div>
                        <div class="form-check form-switch {{ $isEdit ? 'mb-3' : '' }}">
                            <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" @checked(old('is_active', $isEdit ? $category->is_active : true))>
                            <label class="form-check-label" for="is_active">Kích hoạt</label>
                        </div>
                        @if ($isEdit)
                        <p class="text-muted small mb-1">Slug: <code>{{ $category->slug }}</code></p>
                        <p class="text-muted small mb-0">Tạo: <span>{{ $category->created_at->format('d/m/Y H:i') }}</span></p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
