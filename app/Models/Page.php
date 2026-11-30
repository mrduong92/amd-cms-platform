<?php

namespace App\Models;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Page extends Model
{
    /** Trường có bản dịch EN/中文 (kiểu ô nhập trong form quản trị). */
    public const TRANSLATABLE = ['title' => 'text', 'content' => 'editor'];

    use HasTranslations, HasFactory, SoftDeletes, Sluggable;

    protected $fillable = [
        'translations',
        'title',
        'slug',
        'content',
        'image',
        'meta_title',
        'meta_description',
        'template',
        'is_active',
    ];

    protected $casts = [
        'translations' => 'array',
        'is_active' => 'boolean',
    ];

    /**
     * Return the sluggable configuration array for this model.
     */
    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'title'
            ]
        ];
    }

    /**
     * Scope for active pages
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Get meta title for SEO
     */
    public function getMetaTitleForSeoAttribute()
    {
        return $this->meta_title ?: $this->title;
    }

    /**
     * Get meta description for SEO
     */
    public function getMetaDescriptionForSeoAttribute()
    {
        return $this->meta_description;
    }
}
