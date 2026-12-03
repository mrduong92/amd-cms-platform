<?php

namespace App\Models;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Post extends Model
{
    /** Trường có bản dịch EN/中文 (kiểu ô nhập trong form quản trị). */
    public const TRANSLATABLE = ['title' => 'text', 'excerpt' => 'textarea', 'content' => 'editor'];

    use HasTranslations, HasFactory, SoftDeletes, Sluggable;

    protected $fillable = [
        'translations',
        'category_id',
        'user_id',
        'title',
        'slug',
        'external_id',
        'excerpt',
        'content',
        'image',
        'type',
        'is_featured',
        'published_at',
        'is_active',
        'meta_title',
        'meta_description',
    ];

    protected $casts = [
        'translations' => 'array',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
        'published_at' => 'datetime',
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
     * Scope for active posts
     */
    public function imageUrl(): string
    {
        return $this->image ? storage_url($this->image) : asset('images/mixiang/post-1.svg');
    }


    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope for published posts
     */
    public function scopePublished($query)
    {
        return $query->where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('published_at')
                    ->orWhere('published_at', '<=', now());
            });
    }

    /**
     * Scope for featured posts
     */
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    /**
     * Scope for news type
     */
    public function scopeNews($query)
    {
        return $query->where('type', 'news');
    }

    /**
     * Scope for project type
     */
    public function scopeProjects($query)
    {
        return $query->where('type', 'project');
    }

    /**
     * Scope for success_story type
     */
    public function scopeSuccessStories($query)
    {
        return $query->where('type', 'success_story');
    }

    /**
     * Get the category this post belongs to
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Get the author of this post
     */
    public function author()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Get the image URL
     */
    public function getImageUrlAttribute()
    {
        if ($this->image) {
            return asset('storage/' . $this->image);
        }
        return asset('images/placeholder-post.jpg');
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
        return $this->meta_description ?: $this->excerpt;
    }
}
