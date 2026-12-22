<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $table = 'productdata';

    protected $primaryKey = 'product_id';

    protected $fillable = [
        'productName',
        'brand',
        'size',
        'type',
        'load_index',
        'speed_rating',
        'productPrice',
        'productDesc', 'published', 'stock',
        'productImage',
        'bestseller',
    ];

    protected function casts(): array
    {
        return [
            'productPrice' => 'decimal:2',
            'bestseller' => 'boolean',
            'published' => 'boolean',
            'stock' => 'integer',
        ];
    }

    public function scopeListed($query)
    {
        return $query->where('published', true);
    }

    public function scopeAvailable($query)
    {
        return $query->listed()->where(fn ($q) => $q->whereNull('stock')->orWhere('stock', '>', 0));
    }

    public function scopeSearch($query, ?string $term)
    {
        if (blank($term)) {
            return $query;
        }

        return $query->where(function ($q) use ($term) {
            foreach (['productName', 'brand', 'size', 'type'] as $field) {
                $q->orWhere($field, 'like', '%'.$term.'%');
            }
        });
    }

    public function limitPerOrder(): int
    {
        return $this->published ? min($this->stock ?? 99, 99) : 0;
    }

    public function imageUrl(): string
    {
        return asset('storage/uploads/'.rawurlencode($this->productImage));
    }

    public function cartItems()
    {
        return $this->hasMany(Cart::class, 'product_id', 'product_id');
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class, 'product_id', 'product_id');
    }
}
