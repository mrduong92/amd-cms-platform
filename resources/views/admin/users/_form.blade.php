{{-- Form người dùng dùng chung cho Thêm / Sửa. Tham số: $user (model, có thể chưa lưu) --}}
@php $isEdit = $user->exists; $fid = 'user-form'; @endphp
<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header"><h3 class="card-title">{{ $isEdit ? 'Thông tin: '.$user->name : 'Thông tin người dùng mới' }}</h3></div>
            <form id="{{ $fid }}" action="{{ $isEdit ? route('admin.users.update', $user) : route('admin.users.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @if ($isEdit) @method('PUT') @endif
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3"><label for="name" class="form-label">Họ tên <span class="text-danger">*</span></label><input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $user->name) }}" required>@error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                        <div class="col-md-6 mb-3"><label for="phone" class="form-label">Số điện thoại</label><input type="text" class="form-control" id="phone" name="phone" value="{{ old('phone', $user->phone) }}"></div>
                        <div class="col-12 mb-3"><label for="email" class="form-label">Email đăng nhập <span class="text-danger">*</span></label><input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $user->email) }}" required>@error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                        <div class="col-md-6 mb-3"><label for="password" class="form-label">{{ $isEdit ? 'Mật khẩu mới' : 'Mật khẩu' }} @unless ($isEdit)<span class="text-danger">*</span>@endunless</label><input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" autocomplete="new-password" @required(!$isEdit)>@if ($isEdit)<small class="text-muted">Để trống nếu không đổi</small>@endif @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                        <div class="col-md-6 mb-3"><label for="password_confirmation" class="form-label">Xác nhận mật khẩu @unless ($isEdit)<span class="text-danger">*</span>@endunless</label><input type="password" class="form-control" id="password_confirmation" name="password_confirmation" autocomplete="new-password" @required(!$isEdit)></div>
                        <div class="col-12">
                            <label for="avatar" class="form-label">Ảnh đại diện</label>
                            <div class="d-flex align-items-center gap-3">
                                @if ($user->avatar)<img src="{{ asset('storage/'.$user->avatar) }}" alt="" class="rounded-circle" style="width:64px;height:64px;object-fit:cover">@endif
                                <input type="file" class="form-control" id="avatar" name="avatar" accept="image/*">
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        @if ($isEdit)
        {{-- Hai form Zalo đứng riêng (không lồng trong form chính) --}}
        <div class="card">
            <div class="card-header"><h3 class="card-title"><i class="bi bi-bell me-1"></i> Liên kết Zalo nhận thông báo</h3></div>
            <div class="card-body">
                @if ($user->zalo_id)
                    <p class="text-success mb-2"><i class="bi bi-check-circle me-1"></i> Đã gắn Zalo (chat_id: <code>{{ $user->zalo_id }}</code>).</p>
                    <form method="POST" action="{{ route('admin.users.zalo-unlink', $user) }}" onsubmit="return confirm('Gỡ Zalo của người này?')">@csrf @method('DELETE')<button class="btn btn-outline-danger btn-sm">Gỡ Zalo</button></form>
                @else
                    <p class="text-muted small">Bấm "Tạo mã Zalo", rồi người này nhắn cho <b>bot Zalo của Mixiang</b> đúng nội dung <code>/noti &lt;mã&gt;</code>. Mã dùng một lần, có hạn vài ngày.</p>
                    @if ($user->zalo_bind_code && $user->zalo_bind_expires_at?->isFuture())<p>Mã hiện tại: <code class="fs-6 user-select-all">/noti {{ $user->zalo_bind_code }}</code> <span class="text-muted small">(hết hạn {{ $user->zalo_bind_expires_at->format('d/m H:i') }})</span></p>@endif
                    <form method="POST" action="{{ route('admin.users.zalo-code', $user) }}">@csrf<button class="btn btn-primary btn-sm">Tạo mã Zalo</button></form>
                @endif
            </div>
        </div>
        @endif
    </div>

    <div class="col-lg-4">
        <div class="mx-side-sticky">
            @include('admin.partials.save-card', ['sticky' => false, 'back' => route('admin.users.index'), 'label' => $isEdit ? 'Cập nhật' : 'Lưu', 'form' => $fid])
            <div class="card">
                <div class="card-header"><h3 class="card-title">Phân quyền &amp; thông báo</h3></div>
                <div class="card-body">
                    <div class="form-check form-switch mb-3"><input class="form-check-input" type="checkbox" id="is_admin" name="is_admin" value="1" form="{{ $fid }}" @checked(old('is_admin', $isEdit ? $user->is_admin : true))><label class="form-check-label" for="is_admin">Cho phép đăng nhập trang quản trị</label></div>
                    <div class="mb-3"><label for="role" class="form-label">Vai trò</label><select class="form-select" id="role" name="role" form="{{ $fid }}"><option value="staff" @selected(old('role', $user->role ?: 'staff') === 'staff')>Nhân viên (xử lý yêu cầu, sửa nội dung)</option><option value="admin" @selected(old('role', $user->role) === 'admin')>Quản trị (thêm Cài đặt, Người dùng)</option></select></div>
                    <div class="form-check form-switch"><input class="form-check-input" type="checkbox" id="notify_zalo" name="notify_zalo" value="1" form="{{ $fid }}" @checked(old('notify_zalo', $user->notify_zalo))><label class="form-check-label" for="notify_zalo">Nhận thông báo Zalo khi có yêu cầu mới</label></div>
                </div>
            </div>
        </div>
    </div>
</div>
