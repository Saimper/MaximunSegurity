<?php

namespace App\Enums;

enum ClientStatus: string
{
    case Active   = 'active';
    case Inactive = 'inactive';
    case Suspended = 'suspended';

    public function label(): string
    {
        return match($this) {
            self::Active    => 'Activo',
            self::Inactive  => 'Inactivo',
            self::Suspended => 'Suspendido',
        };
    }

    public function color(): string
    {
        return match($this) {
            self::Active    => 'success',
            self::Inactive  => 'gray',
            self::Suspended => 'warning',
        };
    }
}