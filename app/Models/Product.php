<?php

namespace App\Models;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    /** Trường có bản dịch EN/中文 (kiểu ô nhập trong form quản trị). */
    public const TRANSLATABLE = ['name' => 'text', 'short_description' => 'textarea', 'description' => 'editor', 'guide' => 'textarea', 'specs' => 'textarea'];

    use HasTranslations, HasFactory, SoftDeletes, Sluggable;

    protected $fillable = [
        'translations',
        'category_id',
        'name',
        'slug',
        'sku',
        'sizes',
        'thumb',
        'guide',
        'short_description',
        'description',
        'image',
        'badge',
        'price',
        'sale_price',
        'is_featured',
        'featured_order',
        'order',
        'is_active',
        'meta_title',
        'meta_description',
    ];

    protected $casts = [
        'translations' => 'array',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
        'price' => 'decimal:2',
        'sale_price' => 'decimal:2',
    ];

    /**
     * Return the sluggable configuration array for this model.
     */
    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'name'
            ]
        ];
    }

    /**
     * Scope for active products
     */
    public function documents()
    {
        return $this->hasMany(Document::class);
    }

    /** Ảnh đại diện (đường dẫn lưu trong storage). */
    public function imageUrl(): string
    {
        return $this->image ? storage_url($this->image) : asset('images/mixiang/placeholder.svg');
    }


    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope for featured products
     */
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    /**
     * Scope ordered by order field
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('order', 'asc');
    }

    /**
     * Get the category this product belongs to
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Get product specifications
     */
    public function specs()
    {
        return $this->hasMany(ProductSpec::class)->orderBy('order');
    }

    /**
     * Get product images
     */
    public function images()
    {
        return $this->hasMany(ProductImage::class)->orderBy('order');
    }

    /**
     * Get primary image
     */
    public function primaryImage()
    {
        return $this->hasOne(ProductImage::class)->where('is_primary', true);
    }

    /**
     * Scope for featured products ordered by featured_order
     */
    public function scopeFeaturedOrdered($query)
    {
        return $query->where('is_featured', true)->orderBy('featured_order');
    }

    /**
     * Get tags for this product
     */
    public function tags()
    {
        return $this->belongsToMany(Tag::class);
    }

    /**
     * Get the image URL
     */
    public function getImageUrlAttribute()
    {
        if ($this->image) {
            return asset('storage/' . $this->image);
        }
        return asset('images/placeholder-product.jpg');
    }

    /** Quy cách: "5kg;20kg;25kg" -> ['5kg','20kg','25kg'] */
    public function sizeList(): array
    {
        return array_values(array_filter(array_map('trim', explode(';', (string) $this->sizes))));
    }

    /** Thông số theo ngôn ngữ: tiếng Việt lấy từ bảng product_specs; EN/中文 lấy từ translations[locale][specs] (mỗi dòng "Tên: giá trị"). */
    public function specRows(): array
    {
        $locale = app()->getLocale();
        $text = $locale === 'vi' ? '' : (string) ($this->translations[$locale]['specs'] ?? '');
        if ($text === '') {
            return $this->specs->mapWithKeys(fn ($s) => [$s->spec_name => $s->spec_value])->all();
        }
        $rows = [];
        foreach (preg_split('/\R/', $text) as $line) {
            if (preg_match('/^(.+?)\s*[:：]\s*(.*)$/u', $line, $m)) {
                $rows[trim($m[1])] = trim($m[2]);
            }
        }

        return $rows;
    }

    /**
     * Check if product is on sale
     */
    public function isOnSale(): bool
    {
        return $this->sale_price && $this->sale_price < $this->price;
    }

    /**
     * Get current price (sale price if on sale, otherwise regular price)
     */
    public function getCurrentPriceAttribute()
    {
        return $this->isOnSale() ? $this->sale_price : $this->price;
    }
}
