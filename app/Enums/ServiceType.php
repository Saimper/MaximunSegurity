<?php

namespace App\Enums;

enum ServiceType: string
{
    case Surveillance = 'surveillance';
    case Cameras      = 'cameras';
    case Monitoring   = 'monitoring';

    public function label(): string
    {
        return match($this) {
            self::Surveillance => 'Vigilancia',
            self::Cameras      => 'Cámaras',
            self::Monitoring   => 'Monitoreo',
        };
    }

    public function icon(): string
    {
        return match($this) {
            self::Surveillance => 'heroicon-o-shield-check',
            self::Cameras      => 'heroicon-o-video-camera',
            self::Monitoring   => 'heroicon-o-eye',
        };
    }
}