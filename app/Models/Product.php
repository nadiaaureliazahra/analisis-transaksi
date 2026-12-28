<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    protected $fillable = [
        'name',
        'category',
        'price',
        'stock',
        'description',
    ];

    // Relasi produk dengan toko
    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }
}
