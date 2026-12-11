<?php

namespace App\Enums;

enum PaymentMethod: string
{
    case Mtn = 'mtn';
    case Airtel = 'airtel';
    case Bank = 'bank';
    case Other = 'other';

    public function label(): string
    {
        return match ($this) {
            self::Mtn => 'MTN Mobile Money',
            self::Airtel => 'Airtel Money',
            self::Bank => 'Bank transfer',
            self::Other => 'Other',
        };
    }
}
