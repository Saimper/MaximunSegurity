<?php

namespace App\Models;

use App\Enums\ServiceStatus;
use App\Enums\ServiceType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Service extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'client_id',
        'name',
        'type',
        'status',
        'assigned_personnel',
        'monthly_value',
        'start_date',
        'end_date',
        'location',
        'description',
    ];

    protected $casts = [
        'type'       => ServiceType::class,
        'status'     => ServiceStatus::class,
        'start_date' => 'date',
        'end_date'   => 'date',
        'monthly_value' => 'decimal:2',
    ];

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }

    public function isActive(): bool
    {
        return $this->status === ServiceStatus::Active;
    }

    public function getAnnualValueAttribute(): float
    {
        return $this->monthly_value * 12;
    }
}