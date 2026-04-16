<?php

namespace App\Models;

use App\Enums\InvoiceStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Invoice extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'invoice_number',
        'client_id',
        'service_id',
        'status',
        'subtotal',
        'tax_rate',
        'tax_amount',
        'total',
        'amount_paid',
        'issue_date',
        'due_date',
        'paid_date',
        'notes',
    ];

    protected $casts = [
        'status'      => InvoiceStatus::class,
        'issue_date'  => 'date',
        'due_date'    => 'date',
        'paid_date'   => 'date',
        'subtotal'    => 'decimal:2',
        'tax_amount'  => 'decimal:2',
        'total'       => 'decimal:2',
        'amount_paid' => 'decimal:2',
    ];

    protected static function booted(): void
    {
        static::creating(function (Invoice $invoice) {
            if (empty($invoice->invoice_number)) {
                $invoice->invoice_number = static::generateInvoiceNumber();
            }
        });
    }

    public static function generateInvoiceNumber(): string
    {
        $year  = now()->format('Y');
        $month = now()->format('m');
        $last  = static::whereYear('created_at', $year)
            ->whereMonth('created_at', $month)
            ->count() + 1;

        return sprintf('FV-%s%s-%04d', $year, $month, $last);
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function getBalanceAttribute(): float
    {
        return (float) $this->total - (float) $this->amount_paid;
    }

    public function isOverdue(): bool
    {
        return $this->status === InvoiceStatus::Pending
            && $this->due_date->isPast();
    }
    public function recalculatePaymentStatus(): void
{
    $totalPaid = $this->payments()->sum('amount');
    $this->amount_paid = $totalPaid;

    if ($totalPaid <= 0) {
        $this->status = $this->due_date->isPast()
            ? InvoiceStatus::Overdue
            : InvoiceStatus::Pending;
    } elseif ($totalPaid >= $this->total) {
        $this->status   = InvoiceStatus::Paid;
        $this->paid_date = now();
    } else {
        $this->status = InvoiceStatus::Pending;
    }

    $this->saveQuietly();
}
}