<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    use HasTranslations;

    protected $guarded = [];
    protected $casts = ['title' => 'array'];

    public function product() { return $this->belongsTo(Product::class); }
    public function url(): string { return storage_url($this->file); }
    public function isPdf(): bool { return str_ends_with(strtolower((string) $this->file), '.pdf'); }
    /** Ảnh dùng để hiển thị: ảnh xem trước nếu có, nếu file là ảnh thì chính file đó, PDF không có ảnh xem trước thì rỗng. */
    public function previewUrl(): string { return $this->preview ? storage_url($this->preview) : ($this->isPdf() ? '' : $this->url()); }
}
