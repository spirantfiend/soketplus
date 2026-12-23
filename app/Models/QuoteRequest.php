<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QuoteRequest extends Model
{
    protected $fillable = [
        'product_id',
        'customer_name',
        'company_name',
        'phone',
        'email',
        'estimated_quantity',
        'project_type',
        'project_details',
        'status',
        'admin_notes',
    ];

    protected function casts(): array
    {
        return [
            'estimated_quantity' => 'integer',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
