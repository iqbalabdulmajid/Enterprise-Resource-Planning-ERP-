<?php

namespace App\Shared\Enums;

enum UserRole: string
{
    case ADMIN = 'admin';
    case MASTER = 'master';
    case INVENTORY = 'inventory';
    case PROCUREMENT = 'procurement';
    case SALES = 'sales';
    case FINANCE = 'finance';

    public function label(): string
    {
        return match ($this) {
            self::ADMIN => 'Admin',
            self::MASTER => 'Master Data',
            self::INVENTORY => 'Inventory',
            self::PROCUREMENT => 'Procurement',
            self::SALES => 'Sales',
            self::FINANCE => 'Finance',
        };
    }

    public function homeRouteName(): string
    {
        return match ($this) {
            self::ADMIN => 'admin.dashboard',
            self::MASTER => 'master.dashboard',
            self::INVENTORY => 'inventory.index',
            self::PROCUREMENT => 'procurement.index',
            self::SALES => 'sales.dashboard',
            self::FINANCE => 'finance.index',
        };
    }
}
