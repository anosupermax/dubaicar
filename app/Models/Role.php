<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    protected $fillable = ['name', 'label', 'description', 'permissions'];

    protected $casts = ['permissions' => 'array'];

    public const OWNER = 'owner';
    public const ACCOUNTANT = 'accountant';
    public const WORKSHOP_MANAGER = 'workshop_manager';
    public const SERVICE_ADVISER = 'service_adviser';
    public const TECHNICIAN = 'technician';
    public const INVENTORY_OFFICER = 'inventory_officer';
    public const SALES_OFFICER = 'sales_officer';

    public static function allRoles(): array
    {
        return [
            self::OWNER => 'Owner / Super Admin',
            self::ACCOUNTANT => 'Accountant',
            self::WORKSHOP_MANAGER => 'Workshop Manager',
            self::SERVICE_ADVISER => 'Service Adviser',
            self::TECHNICIAN => 'Technician',
            self::INVENTORY_OFFICER => 'Inventory Officer',
            self::SALES_OFFICER => 'Sales Officer',
        ];
    }
}
