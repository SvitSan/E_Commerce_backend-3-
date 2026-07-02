<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'dec',
        'image',
    ];

    protected $appends = [
        'description',
    ];

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    /**
     * Prevent infinite recursion when serializing category with products.
     */
    protected array $hide = ['products'];

    public function getDescriptionAttribute(): ?string
    {
        return $this->dec;
    }
}
