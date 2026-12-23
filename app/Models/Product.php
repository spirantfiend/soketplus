<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use SoftDeletes;

    protected $fillable = [
        // Identification & Core
        'name',
        'slug',
        'sku',
        'barcode',
        'short_description',
        'description',

        // Categorization & Origin
        'category_id',
        'subcategory_id',
        'brand_id',
        'product_type',
        'model_number',
        'manufacturer',
        'country_of_origin',

        // Pricing & Tax
        'price',
        'sale_price',
        'compare_at_price',
        'wholesale_price',
        'cost_price',
        'tax_rate',

        // Inventory & Logistics
        'stock_quantity', // Treated as Physical Stock
        'reserved_stock',
        'damaged_stock',
        'low_stock_threshold',
        'stock_status',
        'weight',
        'length',
        'width',
        'height',

        // Warranty
        'warranty',

        // Electrical & Technical Specifications
        'specifications',
        'features',
        'applications',

        // Media & Documentation
        'video_url',
        'datasheet_pdf',
        'documents',

        // SEO & Discoverability
        'meta_title',
        'meta_description',
        'meta_keywords',
        'canonical_url',
        'og_title',
        'og_description',
        'og_image',
        'robots',
        'schema_script',

        // Status & Merchandising Flags
        'is_active',
        'is_featured',
        'is_best_seller',
        'is_new_arrival',
        'is_deal',
        'deal_ends_at',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            // Pricing & Tax
            'price' => 'decimal:2',
            'sale_price' => 'decimal:2',
            'compare_at_price' => 'decimal:2',
            'wholesale_price' => 'decimal:2',
            'cost_price' => 'decimal:2',
            'tax_rate' => 'decimal:2',

            // Inventory & Dimensions
            'stock_quantity' => 'integer',
            'reserved_stock' => 'integer',
            'damaged_stock' => 'integer',
            'low_stock_threshold' => 'integer',
            'weight' => 'decimal:2',
            'length' => 'decimal:2',
            'width' => 'decimal:2',
            'height' => 'decimal:2',

            // Booleans & Flags
            'warranty' => 'boolean',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
            'is_best_seller' => 'boolean',
            'is_new_arrival' => 'boolean',
            'is_deal' => 'boolean',

            // Dates
            'deal_ends_at' => 'datetime',
            'published_at' => 'datetime',

            // JSON Structures
            'specifications' => 'array',
            'features' => 'array',
            'applications' => 'array',
            'documents' => 'array',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function subcategory(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'subcategory_id');
    }

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class, 'category_product')->withTimestamps();
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('display_order');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class)->where('status', 'approved');
    }

    public function questions(): HasMany
    {
        return $this->hasMany(ProductQuestion::class)->where('is_approved', true);
    }

    public function inventoryMovements(): HasMany
    {
        return $this->hasMany(InventoryMovement::class)->latest();
    }

    public function getAvailableStockAttribute(): int
    {
        return max(0, $this->stock_quantity - $this->reserved_stock);
    }

    public function getPhysicalStockAttribute(): int
    {
        return $this->stock_quantity;
    }

    public function primaryImage()
    {
        return $this->hasOne(ProductImage::class)->ofMany([
            'is_primary' => 'max',
            'id' => 'min',
        ]);
    }

    public function promotions()
    {
        return $this->belongsToMany(Promotion::class, 'promotion_product')
            ->withPivot('special_price', 'required_quantity')
            ->withTimestamps();
    }


    public function getPrimaryImageUrlAttribute(): string
    {
        return $this->primaryImage?->image_url ?? asset('images/products/harmony-switch.svg');
    }

    public function getEffectivePriceAttribute(): float
    {
        if ($this->sale_price && $this->sale_price > 0 && $this->sale_price < $this->price) {
            return (float) $this->sale_price;
        }
        return (float) $this->price;
    }

    public function getDiscountPercentageAttribute(): int
    {
        $comp = $this->compare_at_price ?: ($this->sale_price && $this->sale_price < $this->price ? $this->price : 0);
        $curr = $this->effective_price;
        if ($comp && $comp > $curr) {
            return (int) round((($comp - $curr) / $comp) * 100);
        }
        return 0;
    }

    public function getFormattedDimensionsAttribute(): ?string
    {
        if ($this->length && $this->width && $this->height) {
            return "{$this->length} × {$this->width} × {$this->height} cm";
        }
        return null;
    }

    public function getAverageRatingAttribute(): float
    {
        return round((float) $this->reviews()->avg('rating'), 1) ?: 5.0;
    }

    public function getReviewsCountAttribute(): int
    {
        return $this->reviews()->count();
    }

    public function getIsInStockAttribute(): bool
    {
        return $this->stock_status === 'in_stock' && $this->stock_quantity > 0;
    }

    public function getIsLowStockAttribute(): bool
    {
        return $this->stock_quantity > 0 && $this->stock_quantity <= $this->low_stock_threshold;
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true)->where('is_active', true);
    }

    public function scopeDeals($query)
    {
        return $query->where('is_deal', true)->where('is_active', true);
    }

    public function scopeBestSellers($query)
    {
        return $query->where('is_best_seller', true)->where('is_active', true);
    }

    public function scopeNewArrivals($query)
    {
        return $query->where('is_new_arrival', true)->where('is_active', true);
    }
}
