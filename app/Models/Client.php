<?php

namespace App\Models;

use App\Enums\ClientStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Client extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'document_type',
        'document_number',
        'email',
        'phone',
        'mobile',
        'address',
        'city',
        'department',
        'contact_name',
        'contact_phone',
        'status',
        'notes',
    ];

    protected $casts = [
        'status' => ClientStatus::class,
    ];

    public function services(): HasMany
    {
        return $this->hasMany(Service::class);
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }

    public function activeServices(): HasMany
    {
        return $this->hasMany(Service::class)->where('status', 'active');
    }

    public function pendingInvoices(): HasMany
    {
        return $this->hasMany(Invoice::class)->where('status', 'pending');
    }

    public function getTotalDebtAttribute(): float
    {
        return $this->invoices()
            ->whereIn('status', ['pending', 'overdue'])
            ->sum('total');
    }
}