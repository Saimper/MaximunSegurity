<?php

namespace App\Models;

use App\Enums\SupplierCategory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Supplier extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'document_number',
        'category',
        'email',
        'phone',
        'contact_name',
        'contact_phone',
        'address',
        'city',
        'products_services',
        'is_active',
        'notes',
    ];

    protected $casts = [
        'category'  => SupplierCategory::class,
        'is_active' => 'boolean',
    ];

    public function purchases(): HasMany
    {
        return $this->hasMany(Purchase::class);
    }

    public function getTotalSpentAttribute(): float
    {
        return $this->purchases()->sum('amount');
    }
}