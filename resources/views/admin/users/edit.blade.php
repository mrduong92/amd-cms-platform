@extends('admin.layouts.app')
@section('title', 'Sửa người dùng')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('admin.users.index') }}">Người dùng</a></li><li class="breadcrumb-item active">Sửa</li>@endsection

@section('content')
<div class="row"><div class="col-md-6">
    <div class="card">
        <div class="card-header"><h3 class="card-title">Sửa người dùng: {{ $user->name }}</h3></div>
        <form action="{{ route('admin.users.update', $user) }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div class="card-body">
                <div class="mb-3"><label for="name" class="form-label">Họ tên <span class="text-danger">*</span></label><input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $user->name) }}" required>@error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                <div class="mb-3"><label for="email" class="form-label">Email <span class="text-danger">*</span></label><input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $user->email) }}" required>@error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                <div class="mb-3"><label for="phone" class="form-label">Số điện thoại</label><input type="text" class="form-control" id="phone" name="phone" value="{{ old('phone', $user->phone) }}"></div>
                <div class="mb-3"><label for="password" class="form-label">Mật khẩu mới</label><input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password"><small class="text-muted">Để trống nếu không đổi</small>@error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                <div class="mb-3"><label for="password_confirmation" class="form-label">Xác nhận mật khẩu</label><input type="password" class="form-control" id="password_confirmation" name="password_confirmation"></div>
                <div class="mb-3">
                    <label for="avatar" class="form-label">Ảnh đại diện</label>
                    @if($user->avatar)<div class="mb-2"><img src="{{ asset('storage/' . $user->avatar) }}" class="rounded-circle" style="width:80px;height:80px;object-fit:cover;"></div>@endif
                    <input type="file" class="form-control" id="avatar" name="avatar" accept="image/*">
                </div>
                <div class="mb-3"><div class="form-check form-switch"><input class="form-check-input" type="checkbox" id="is_admin" name="is_admin" value="1" {{ old('is_admin', $user->is_admin) ? 'checked' : '' }}><label class="form-check-label" for="is_admin">Cho phép đăng nhập trang quản trị</label></div></div>
                <div class="mb-3"><label for="role" class="form-label">Vai trò</label><select class="form-select" id="role" name="role"><option value="staff" {{ old('role', $user->role) === 'staff' ? 'selected' : '' }}>Nhân viên (xử lý yêu cầu, sửa nội dung)</option><option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>Quản trị (thêm Cài đặt, Người dùng)</option></select></div>
                <div class="mb-3"><div class="form-check form-switch"><input class="form-check-input" type="checkbox" id="notify_zalo" name="notify_zalo" value="1" {{ old('notify_zalo', $user->notify_zalo) ? 'checked' : '' }}><label class="form-check-label" for="notify_zalo">Nhận thông báo Zalo khi có yêu cầu mới</label></div></div>
            </div>
            <div class="card-footer"><button type="submit" class="btn btn-primary"><i class="bi bi-check-circle me-1"></i> Cập nhật</button><a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Hủy</a></div>
        </form>
    </div>
</div></div>

<div class="card mt-3"><div class="card-header"><h3 class="card-title"><i class="bi bi-bell me-1"></i> Liên kết Zalo nhận thông báo</h3></div>
  <div class="card-body">
    @if ($user->zalo_id)
      <p class="text-success mb-2"><i class="bi bi-check-circle me-1"></i> Đã gắn Zalo (chat_id: <code>{{ $user->zalo_id }}</code>).</p>
      <form method="POST" action="{{ route('admin.users.zalo-unlink', $user) }}" onsubmit="return confirm('Gỡ Zalo của người này?')">@csrf @method('DELETE')<button class="btn btn-outline-danger btn-sm">Gỡ Zalo</button></form>
    @else
      <p class="text-muted small">Bấm "Tạo mã Zalo", rồi người này nhắn cho <b>bot Zalo của Mixiang</b> đúng nội dung <code>/noti &lt;mã&gt;</code>. Mã dùng một lần, có hạn vài ngày.</p>
      @if ($user->zalo_bind_code && $user->zalo_bind_expires_at?->isFuture())<p>Mã hiện tại: <code class="fs-6 user-select-all">/noti {{ $user->zalo_bind_code }}</code> <span class="text-muted small">(hết hạn {{ $user->zalo_bind_expires_at->format('d/m H:i') }})</span></p>@endif
      <form method="POST" action="{{ route('admin.users.zalo-code', $user) }}">@csrf<button class="btn btn-primary btn-sm">Tạo mã Zalo</button></form>
    @endif
  </div></div>
@endsection
