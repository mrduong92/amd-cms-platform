<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Slider extends Model
{
    /** Trường có bản dịch EN/中文 (kiểu ô nhập trong form quản trị). */
    public const TRANSLATABLE = ['title' => 'text', 'subtitle' => 'text', 'description' => 'textarea'];

    use HasTranslations, HasFactory, SoftDeletes;

    protected $fillable = [
        'translations',
        'title',
        'subtitle',
        'description',
        'button_text',
        'button_url',
        'image',
        'order',
        'is_active',
    ];

    protected $casts = [
        'translations' => 'array',
        'is_active' => 'boolean',
    ];

    /**
     * Scope for active sliders
     */
    public function imageUrl(): string
    {
        return $this->image ? storage_url($this->image) : asset('images/mixiang/hero-1.svg');
    }


    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope ordered by order field
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('order', 'asc');
    }

    /**
     * Get the image URL
     */
    public function getImageUrlAttribute()
    {
        if ($this->image) {
            return asset('storage/' . $this->image);
        }
        return asset('images/placeholder-slider.jpg');
    }
}
