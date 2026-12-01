<?php

namespace App\Models;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Model;

class Tag extends Model
{
    /** Trường có bản dịch EN/中文 (kiểu ô nhập trong form quản trị). */
    public const TRANSLATABLE = ['name' => 'text', 'hint' => 'text'];

    use HasTranslations, HasFactory, Sluggable;

    protected $casts = ['translations' => 'array', 'is_problem' => 'boolean', 'is_active' => 'boolean'];

    protected $fillable = ['translations', 'name', 'slug', 'is_problem', 'icon', 'hint', 'sort', 'is_active'];

    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'name'
            ]
        ];
    }

    public function products()
    {
        return $this->belongsToMany(Product::class);
    }
}
