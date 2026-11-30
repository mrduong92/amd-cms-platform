<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'is_admin',
        'avatar',
        'phone',
        'role',
        'zalo_id',
        'notify_zalo',
        'zalo_bind_code',
        'zalo_bind_expires_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_admin' => 'boolean',
            'notify_zalo' => 'boolean',
            'zalo_bind_expires_at' => 'datetime',
        ];
    }

    /**
     * Check if user is admin
     */
    public function isAdmin(): bool
    {
        return $this->is_admin;
    }

    public const ZALO_CODE_TTL_DAYS = 3;

    /** Quản trị cấp cao (xem Cài đặt, Người dùng); nhân viên chỉ xử lý yêu cầu và nội dung. */
    public function isSuperAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /** Sinh mã gắn Zalo dùng một lần (bỏ ký tự dễ nhầm 0/O/1/I). */
    public function issueZaloCode(): string
    {
        $alphabet = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        do {
            $code = '';
            for ($i = 0; $i < 8; $i++) {
                $code .= $alphabet[random_int(0, strlen($alphabet) - 1)];
            }
        } while (static::where('zalo_bind_code', $code)->exists());
        $this->update(['zalo_bind_code' => $code, 'zalo_bind_expires_at' => now()->addDays(self::ZALO_CODE_TTL_DAYS)]);

        return $code;
    }

    /**
     * Get the posts written by this user
     */
    public function posts()
    {
        return $this->hasMany(Post::class);
    }
}
