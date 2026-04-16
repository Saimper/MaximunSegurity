<?php

namespace App\Enums;

enum InvoiceStatus: string
{
    case Pending  = 'pending';
    case Paid     = 'paid';
    case Overdue  = 'overdue';
    case Canceled = 'canceled';

    public function label(): string
    {
        return match($this) {
            self::Pending  => 'Pendiente',
            self::Paid     => 'Pagado',
            self::Overdue  => 'Vencido',
            self::Canceled => 'Cancelado',
        };
    }

    public function color(): string
    {
        return match($this) {
            self::Pending  => 'warning',
            self::Paid     => 'success',
            self::Overdue  => 'danger',
            self::Canceled => 'gray',
        };
    }
}