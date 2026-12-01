@extends('admin.layouts.app')

@section('title', $tag->exists ?? false ? 'Sửa tag' : 'Thêm tag')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.tags.index') }}">Tags</a></li>
    <li class="breadcrumb-item active">{{ ($tag->exists ?? false) ? 'Sửa' : 'Thêm mới' }}</li>
@endsection

@section('content')
    @php $t = $tag ?? new \App\Models\Tag; $isEdit = $t->exists; @endphp
    <form action="{{ $isEdit ? route('admin.tags.update', $t) : route('admin.tags.store') }}" method="POST">
        @csrf
        @if ($isEdit) @method('PUT') @endif
        <div class="row">
            <div class="col-md-7">
                <div class="card">
                    <div class="card-header"><h3 class="card-title">Thông tin tag</h3></div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="name" class="form-label">Tên tag <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $t->name) }}" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="form-check form-switch mb-3">
                            <input class="form-check-input" type="checkbox" id="is_problem" name="is_problem" value="1" @checked(old('is_problem', $t->is_problem))>
                            <label class="form-check-label" for="is_problem"><b>Là tình huống tư vấn</b> — hiện trong "Bạn đang gặp vấn đề gì?" trên website; sản phẩm gắn tag này sẽ được gợi ý.</label>
                        </div>
                        <div class="row">
                            <div class="col-md-5 mb-3">
                                <label for="icon" class="form-label">Icon (Material Symbols)</label>
                                <input type="text" class="form-control" id="icon" name="icon" value="{{ old('icon', $t->icon) }}" placeholder="roofing, build, layers…">
                                <small class="text-muted">Tên icon tại <a href="https://fonts.google.com/icons" target="_blank">fonts.google.com/icons</a></small>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label for="sort" class="form-label">Thứ tự</label>
                                <input type="number" min="0" class="form-control" id="sort" name="sort" value="{{ old('sort', $t->sort ?? 0) }}">
                            </div>
                            <div class="col-md-4 mb-3 d-flex align-items-end">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" @checked(old('is_active', $isEdit ? $t->is_active : true))>
                                    <label class="form-check-label" for="is_active">Hiển thị</label>
                                </div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="hint" class="form-label">Mô tả ngắn (dưới tên tình huống)</label>
                            <input type="text" class="form-control" id="hint" name="hint" value="{{ old('hint', $t->hint) }}">
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-5">
                @include('admin.partials.translations', ['model' => $t, 'fields' => \App\Models\Tag::TRANSLATABLE])
                <div class="card"><div class="card-body">
                    <button type="submit" class="btn btn-primary"><i class="bi bi-check-circle me-1"></i> Lưu</button>
                    <a href="{{ route('admin.tags.index') }}" class="btn btn-secondary"><i class="bi bi-x-circle me-1"></i> Hủy</a>
                </div></div>
            </div>
        </div>
    </form>
@endsection
