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
}
