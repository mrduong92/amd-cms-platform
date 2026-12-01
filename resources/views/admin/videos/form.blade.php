@extends('admin.layouts.app')
@section('title', $item->exists ? 'Sửa video' : 'Thêm video')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('admin.videos.index') }}">video</a></li><li class="breadcrumb-item active">{{ $item->exists ? 'Sửa' : 'Thêm mới' }}</li>@endsection
@push('scripts')
<script>
(function () {
    var T = { needUrl: @json(__('Vui lòng dán link video trước.')), loading: @json(__('Đang lấy…')), filled: @json(__('Đã điền:')), nothing: @json(__('Không lấy được thông tin nào.')), neterr: @json(__('Lỗi kết nối, thử lại sau.')), duration: @json(__('thời lượng')), cover: @json(__('ảnh bìa')), title: @json(__('tiêu đề')) };
    function esc(t) { var d = document.createElement('div'); d.textContent = t; return d.innerHTML; }
    document.getElementById('vid-fetch').addEventListener('click', async function () {
        var btn = this, url = document.getElementById('url').value.trim(), note = document.getElementById('vid-note');
        if (!url) { note.textContent = T.needUrl; return; }
        btn.disabled = true; var old = btn.innerHTML; btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> ' + esc(T.loading);
        try {
            var r = await fetch(@json(route('admin.videos.meta')), { method: 'POST', headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content }, body: JSON.stringify({ url: url }) });
            var m = await r.json(), got = [];
            if (m.duration) { document.getElementById('duration').value = m.duration; got.push(T.duration + ' ' + m.duration); }
            if (m.image) { document.getElementById('image').value = m.image; var pv = document.getElementById('image_preview'); pv.src = m.image_url; pv.style.display = ''; got.push(T.cover); }
            var t = document.querySelector('[name="title[vi]"]'); if (m.title && t && !t.value.trim()) { t.value = m.title; got.push(T.title); }
            note.innerHTML = (got.length ? '<span class="text-success">' + esc(T.filled + ' ' + got.join(', ') + '.') + '</span> ' : '<span class="text-danger">' + esc(T.nothing) + '</span> ') + esc((m.notes || []).join(' '));
        } catch (e) { note.innerHTML = '<span class="text-danger">' + esc(T.neterr) + '</span>'; }
        btn.disabled = false; btn.innerHTML = old;
    });
})();
</script>
@endpush

@section('content')
<form action="{{ $item->exists ? route('admin.videos.update', $item) : route('admin.videos.store') }}" method="POST">
    @csrf
    @if ($item->exists) @method('PUT') @endif
    <div class="row"><div class="col-lg-8"><div class="card"><div class="card-body">
        @include('admin.partials.tri-field', ['name' => 'title', 'label' => 'Tiêu đề', 'value' => $item->title, 'required' => true])
        @include('admin.partials.tri-field', ['name' => 'description', 'label' => 'Mô tả', 'value' => $item->description, 'type' => 'textarea'])
        <div class="mb-3">
            <label class="form-label fw-semibold" for="url">Link video (YouTube, Facebook video/reel, Vimeo)</label>
            <div class="input-group">
                <input class="form-control" id="url" name="url" value="{{ old('url', $item->url) }}" placeholder="https://www.facebook.com/reel/…  hoặc  https://www.youtube.com/watch?v=…">
                <button type="button" class="btn btn-outline-primary" id="vid-fetch"><i class="bi bi-magic me-1"></i> Lấy thông tin tự động</button>
            </div>
            <div id="vid-note" class="form-text">Dán link rồi bấm nút: hệ thống điền <b>thời lượng</b> và <b>ảnh bìa</b> (YouTube/Vimeo còn lấy cả tiêu đề). Facebook không cung cấp tiêu đề nên cần tự nhập. Nếu bỏ trống, hệ thống cũng thử lấy khi bấm Lưu.</div>
        </div>
        <div class="row">
            <div class="col-md-4 mb-3"><label class="form-label fw-semibold" for="duration">Thời lượng (VD 02:45)</label><input class="form-control" id="duration" name="duration" value="{{ old('duration', $item->duration) }}"></div>
        </div>
        @include('admin.partials.file-picker', ['id' => 'image', 'name' => 'image', 'value' => $item->image, 'type' => 'image', 'label' => 'Ảnh bìa'])
        <div class="row">
            <div class="col-md-3 mb-3"><label class="form-label fw-semibold" for="sort">Thứ tự</label><input type="number" min="0" class="form-control" id="sort" name="sort" value="{{ old('sort', $item->sort ?? 0) }}"></div>
            <div class="col-md-4 mb-3 d-flex align-items-end"><div class="form-check form-switch"><input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" @checked(old('is_active', $item->exists ? $item->is_active : true))><label class="form-check-label" for="is_active">Hiển thị</label></div></div>
        </div>
    </div></div></div>
    <div class="col-lg-4 mx-side">
        @include('admin.partials.publish-box', ['back' => route('admin.videos.index'), 'label' => 'Lưu', 'model' => $item])
    </div>
    </div>
</form>
@endsection
