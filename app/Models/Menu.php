<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'icon',
        'url',
        'link_type',
        'linkable_type',
        'linkable_id',
        'target',
        'parent_id',
        'order',
        'is_active',
        'location',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Link type options
     */
    public const LINK_TYPES = [
        'custom' => 'URL tùy chỉnh',
        'home' => 'Trang chủ',
        'product' => 'Sản phẩm',
        'product_category' => 'Danh mục sản phẩm',
        'post' => 'Bài viết',
        'page' => 'Trang tĩnh',
    ];

    /**
     * Get the linkable model
     */
    public function linkable()
    {
        return $this->morphTo();
    }

    /**
     * Get the computed URL
     */
    public function getComputedUrlAttribute()
    {
        $slug = $this->linkable?->slug;

        switch ($this->link_type) {
            case 'home':
                return route('home');
            case 'product':
                return $slug ? route('product', $slug) : route('products');
            case 'product_category':
                return $slug ? route('products', ['nhom' => $slug]) : route('products');
            case 'post':
                return $slug ? route('post', $slug) : route('blog');
            case 'page':
                return $slug ? route('pages.show', $slug) : '#';
            default:
                return $this->url ?: '#';
        }
    }

    /** Tên hiển thị theo ngôn ngữ: mục gắn với sản phẩm/danh mục/bài/trang lấy bản dịch của chính đối tượng đó. */
    public function getDisplayNameAttribute(): string
    {
        $l = $this->linkable;
        if ($l && method_exists($l, 't')) {
            $field = in_array($this->link_type, ['post', 'page'], true) ? 'title' : 'name';
            $t = $l->t($field);
            if ($t) {
                return $t;
            }
        }

        return $this->name;
    }

    /**
     * Scope for active menus
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope for header menus
     */
    public function scopeHeader($query)
    {
        return $query->where('location', 'header');
    }

    /**
     * Scope for footer menus
     */
    public function scopeFooter($query)
    {
        return $query->where('location', 'footer');
    }

    /**
     * Scope for top-level menus
     */
    public function scopeTopLevel($query)
    {
        return $query->whereNull('parent_id');
    }

    /**
     * Scope ordered by order field
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('order', 'asc');
    }

    /**
     * Get parent menu
     */
    public function parent()
    {
        return $this->belongsTo(Menu::class, 'parent_id');
    }

    /**
     * Get children menus
     */
    public function children()
    {
        return $this->hasMany(Menu::class, 'parent_id')->orderBy('order');
    }

    /**
     * Get all active children
     */
    public function activeChildren()
    {
        return $this->children()->where('is_active', true);
    }

    /**
     * Get URL for menu item
     */
    public function getUrl(): string
    {
        return $this->computed_url;
    }
}
