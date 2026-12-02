<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Product extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'sku',
        'subtitle',
        'motif',
        'origin',
        'description',
        'material',
        'fit',
        'care',
        'price',
        'stock',
        'low_stock_threshold',
        'image_path',
        'tags',
        'colorways',
        'sizes',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'is_active' => 'boolean',
            'tags' => 'array',
            'colorways' => 'array',
            'sizes' => 'array',
        ];
    }

    public function getImageUrlAttribute(): string
    {
        if (! $this->image_path) {
            return asset('image/5.webp');
        }

        if (str_starts_with($this->image_path, 'image/')) {
            return asset($this->image_path);
        }

        return Storage::disk('public')->url($this->image_path);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}
