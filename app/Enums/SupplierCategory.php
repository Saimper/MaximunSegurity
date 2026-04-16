<?php

namespace App\Enums;

enum SupplierCategory: string
{
    case Equipment  = 'equipment';
    case Software   = 'software';
    case Consulting = 'consulting';
    case Maintenance = 'maintenance';
    case Other      = 'other';

    public function label(): string
    {
        return match($this) {
            self::Equipment   => 'Equipos',
            self::Software    => 'Software',
            self::Consulting  => 'Consultoría',
            self::Maintenance => 'Mantenimiento',
            self::Other       => 'Otro',
        };
    }
}