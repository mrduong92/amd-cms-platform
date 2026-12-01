<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuoteRequest extends Model
{
    public const STATUSES = ['new' => 'Mới', 'contacted' => 'Đã gọi lại', 'quoted' => 'Đã báo giá', 'won' => 'Chốt đơn', 'lost' => 'Không chốt'];
    public const SOURCES = ['quote' => 'Danh sách báo giá', 'contact' => 'Form liên hệ', 'agent' => 'Đăng ký đại lý'];

    protected $guarded = [];
    protected $casts = ['extra' => 'array'];

    public function items() { return $this->hasMany(QuoteRequestItem::class); }
    public function assignee() { return $this->belongsTo(User::class, 'assigned_to'); }
    public function zaloLogs() { return $this->hasMany(ZaloLog::class); }
}
