<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Category extends Model
{
    protected $fillable = [
        'parent_id',
        'name',
        'slug',
        'description',
        'icon',
        'image',
        'meta_title',
        'meta_description',
        'canonical_url',
        'og_title',
        'og_description',
        'og_image',
        'robots',
        'schema_script',
        'display_order',
        'is_featured',
        'is_active',
        'attributes_schema',
    ];

    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'display_order' => 'integer',
            'attributes_schema' => 'array',
        ];
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    public function getParentAttribute()
    {
        if ($this->relationLoaded('parentRecursive')) {
            return $this->parentRecursive;
        }
        if ($this->relationLoaded('parent')) {
            return $this->getRelation('parent');
        }
        return $this->getRelationValue('parent');
    }

    public function getChildrenAttribute()
    {
        if ($this->relationLoaded('childrenRecursive')) {
            return $this->childrenRecursive;
        }
        if ($this->relationLoaded('children')) {
            return $this->getRelation('children');
        }
        return $this->getRelationValue('children');
    }

    public function children(): HasMany
    {
        return $this->hasMany(Category::class, 'parent_id')->orderBy('display_order');
    }

    // Unlimited nesting recursive relations
    public function childrenRecursive(): HasMany
    {
        return $this->children()->with('childrenRecursive');
    }

    public function parentRecursive(): BelongsTo
    {
        return $this->parent()->with('parentRecursive');
    }

    /**
     * Get all ancestor IDs of the category up to root
     */
    public function getAncestorIds(): array
    {
        $ancestors = [];
        $current = $this->parent;
        while ($current) {
            $ancestors[] = $current->id;
            $current = $current->parent;
        }
        return $ancestors;
    }

    /**
     * Get all descendant IDs of the category down to leaves
     */
    public function getAllDescendantIds(): array
    {
        $ids = [];
        $children = $this->relationLoaded('childrenRecursive') ? $this->childrenRecursive : $this->children;
        foreach ($children as $child) {
            $ids[] = $child->id;
            $ids = array_merge($ids, $child->getAllDescendantIds());
        }
        return $ids;
    }

    /**
     * Get breadcrumb array from root to this category
     */
    public function getBreadcrumbs(): array
    {
        $crumbs = [];
        $current = $this;
        while ($current) {
            array_unshift($crumbs, $current);
            $current = $current->relationLoaded('parentRecursive') ? $current->parentRecursive : $current->parent;
        }
        return $crumbs;
    }

    /**
     * Get hierarchical full name e.g. "Switches > Smart Switches > Touch"
     */
    public function getHierarchicalNameAttribute(): string
    {
        return collect($this->getBreadcrumbs())->pluck('name')->implode(' › ');
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function pivotProducts(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'category_product')->withTimestamps();
    }

    public function getTotalProductsCountAttribute(): int
    {
        $children = $this->relationLoaded('childrenRecursive') ? $this->childrenRecursive : $this->children;
        $childIds = collect($this->getAllDescendantIds())->push($this->id);
        
        return Product::where('is_active', true)
            ->where(function ($q) use ($childIds) {
                $q->whereIn('category_id', $childIds)
                  ->orWhereHas('categories', fn ($c) => $c->whereIn('categories.id', $childIds));
            })
            ->distinct()
            ->count('products.id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true)->where('is_active', true);
    }

    public function scopeParentsOnly($query)
    {
        return $query->whereNull('parent_id');
    }
}
