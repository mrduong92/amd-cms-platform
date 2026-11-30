<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasTranslations;

    protected $guarded = [];
    protected $casts = ['role' => 'array', 'content' => 'array', 'is_active' => 'boolean'];
}
