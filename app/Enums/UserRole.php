<?php

namespace App\Enums;

enum UserRole: string
{
    case Admin = 'admin';
    case BusinessOwner = 'business_owner';

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Admin',
            self::BusinessOwner => 'Business Owner',
        };
    }
}
