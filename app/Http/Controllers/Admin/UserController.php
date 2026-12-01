<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query();

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                    ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }

        $users = $query->latest()->paginate(15);

        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => ['required', 'confirmed', Password::defaults()],
            'phone' => 'nullable|string|max:20',
            'is_admin' => 'boolean',
            'role' => 'required|in:admin,staff',
            'notify_zalo' => 'boolean',
            'avatar' => 'nullable|string|max:500',
        ]);

        $validated['is_admin'] = $request->boolean('is_admin');
        $validated['notify_zalo'] = $request->boolean('notify_zalo');
        $validated['password'] = Hash::make($validated['password']);

        $validated['avatar'] = $this->avatarPath($request->input('avatar'));

        User::create($validated);

        return redirect()->route('admin.users.index')
            ->with('success', 'Người dùng đã được tạo thành công.');
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', Rule::unique('users')->ignore($user->id)],
            'password' => ['nullable', 'confirmed', Password::defaults()],
            'phone' => 'nullable|string|max:20',
            'is_admin' => 'boolean',
            'role' => 'required|in:admin,staff',
            'notify_zalo' => 'boolean',
            'avatar' => 'nullable|string|max:500',
        ]);

        $validated['is_admin'] = $request->boolean('is_admin');
        $validated['notify_zalo'] = $request->boolean('notify_zalo');

        // Only update password if provided
        if (empty($validated['password'])) {
            unset($validated['password']);
        } else {
            $validated['password'] = Hash::make($validated['password']);
        }

        $validated['avatar'] = $this->avatarPath($request->input('avatar'));
        if ($user->avatar && $user->avatar !== $validated['avatar'] && str_starts_with($user->avatar, 'avatars/')) {
            Storage::disk('public')->delete($user->avatar);   // chỉ xóa ảnh do chức năng tải lên cũ tạo ra; ảnh chọn từ thư viện giữ nguyên
        }

        $user->update($validated);

        return redirect()->route('admin.users.index')
            ->with('success', 'Người dùng đã được cập nhật.');
    }

    public function destroy(User $user)
    {
        // Prevent deleting yourself
        if ($user->id === auth()->id()) {
            return redirect()->route('admin.users.index')
                ->with('error', 'Bạn không thể xóa tài khoản của chính mình.');
        }

        if ($user->avatar && str_starts_with($user->avatar, 'avatars/')) {
            Storage::disk('public')->delete($user->avatar);
        }

        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', 'Người dùng đã được xóa.');
    }

    /** Tạo mã dùng một lần để nhân viên nhắn cho bot Zalo (/noti <mã>) và nhận thông báo yêu cầu mới. */
    public function zaloCode(User $user)
    {
        if ($user->zalo_id) {
            return back()->with('error', 'Tài khoản đã gắn Zalo. Bấm "Gỡ Zalo" trước khi tạo mã mới.');
        }
        $user->issueZaloCode();

        return back()->with('success', 'Đã tạo mã Zalo cho '.$user->name.'.');
    }

    public function zaloUnlink(User $user)
    {
        $user->update(['zalo_id' => null, 'zalo_bind_code' => null, 'zalo_bind_expires_at' => null]);

        return back()->with('success', 'Đã gỡ Zalo của '.$user->name.'.');
    }

    /** URL do File Manager trả về -> đường dẫn tương đối trong storage (ảnh đã chọn trước đó giữ nguyên). */
    private function avatarPath(?string $url): ?string
    {
        if (is_string($url) && str_starts_with($url, '/images/')) {
            return $url;   // ảnh mẫu nằm trong public/images, không phải file trong storage
        }
        if (empty($url)) {
            return null;
        }
        if (!str_starts_with($url, 'http')) {
            return ltrim(preg_replace('#^/?storage/#', '', $url), '/');
        }

        return ltrim(preg_replace('#^/storage/#', '', parse_url($url)['path'] ?? ''), '/');
    }
}
