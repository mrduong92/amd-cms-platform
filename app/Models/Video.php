<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Model;

class Video extends Model
{
    use HasTranslations;

    protected $guarded = [];
    protected $casts = ['title' => 'array', 'description' => 'array', 'is_active' => 'boolean'];

    public function imageUrl(): string { return ($this->image ? storage_url($this->image) : asset('images/mixiang/vid-1.svg')); }
}
