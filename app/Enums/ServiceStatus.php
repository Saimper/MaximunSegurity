<?php

namespace App\Enums;

enum ServiceStatus: string
{
    case Active   = 'active';
    case Inactive = 'inactive';
    case Finished = 'finished';

    public function label(): string
    {
        return match($this) {
            self::Active   => 'Activo',
            self::Inactive => 'Inactivo',
            self::Finished => 'Finalizado',
        };
    }

    public function color(): string
    {
        return match($this) {
            self::Active   => 'success',
            self::Inactive => 'warning',
            self::Finished => 'danger',
        };
    }
}