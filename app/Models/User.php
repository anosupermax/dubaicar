<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    public const MENU_GROUPS = [
        [
            'label' => null,
            'items' => [
                ['key' => 'dashboard', 'label' => '📊 Dashboard', 'route' => 'dashboard'],
                ['key' => 'global_search', 'label' => '🔎 Global Search', 'route' => 'search'],
            ],
        ],
        [
            'label' => 'Workshop',
            'items' => [
                ['key' => 'job_cards', 'label' => '🧾 Job Cards', 'route' => 'jobs.index', 'active' => 'jobs.*'],
                ['key' => 'in_workshop', 'label' => '🚗 Cars in Workshop', 'route' => 'workshop.index'],
                ['key' => 'returns', 'label' => '↩️ Return Jobs', 'route' => 'returns.index', 'active' => 'returns.*'],
                ['key' => 'warranty', 'label' => '🛡️ Warranty', 'route' => 'warranty.index', 'active' => 'warranty.*'],
                ['key' => 'technicians', 'label' => '🔧 Technicians', 'route' => 'technicians.index', 'active' => 'technicians.*'],
            ],
        ],
        [
            'label' => 'Finance',
            'items' => [
                ['key' => 'payments', 'label' => '💳 Payments', 'route' => 'payments.index', 'active' => 'payments.*'],
                ['key' => 'financing', 'label' => '📑 60/40 Financing', 'route' => 'financing.index', 'active' => 'financing.*'],
                ['key' => 'outstanding', 'label' => '⚠️ Outstanding', 'route' => 'financing.outstanding'],
                ['key' => 'loan_applications', 'label' => '📝 Loan Applications', 'route' => 'loan-applications.index', 'active' => 'loan-applications.*'],
                ['key' => 'expenses', 'label' => '🧾 Expenses', 'route' => 'expenses.index', 'active' => 'expenses.*'],
            ],
        ],
        [
            'label' => 'Inventory',
            'items' => [
                ['key' => 'inventory_parts', 'label' => '⚙️ Parts', 'route' => 'inventory.parts'],
                ['key' => 'stock_movement', 'label' => '📦 Stock Movement', 'route' => 'inventory.movements'],
                ['key' => 'inventory_daily', 'label' => '📋 Daily Report', 'route' => 'inventory.daily'],
                ['key' => 'physical_count', 'label' => '🧮 Physical Count', 'route' => 'inventory.counts'],
                ['key' => 'tools', 'label' => '🛠️ Tools', 'route' => 'tools.index'],
                ['key' => 'suppliers', 'label' => '🏭 Suppliers', 'route' => 'inventory.suppliers'],
            ],
        ],
        [
            'label' => 'Sales',
            'items' => [
                ['key' => 'sales_vehicles', 'label' => '🏷️ Car Sales', 'route' => 'sales.vehicles', 'active' => 'sales.vehicle-*'],
                ['key' => 'sales_purchases', 'label' => '🤝 Buy Cars', 'route' => 'sales.purchases'],
                ['key' => 'sales_swaps', 'label' => '🔁 Car Swap', 'route' => 'sales.swaps'],
            ],
        ],
        [
            'label' => 'Customers',
            'items' => [
                ['key' => 'customers', 'label' => '👥 Customers', 'route' => 'customers.index', 'active' => 'customers.*'],
                ['key' => 'vehicles', 'label' => '🚙 Vehicles', 'route' => 'vehicles.index', 'active' => 'vehicles.*'],
                ['key' => 'disputes', 'label' => '⚖️ Disputes', 'route' => 'disputes.index', 'active' => 'disputes.*'],
            ],
        ],
        [
            'label' => 'Reports',
            'items' => [
                ['key' => 'reports_daily', 'label' => '📅 Daily Financial', 'route' => 'reports.daily'],
                ['key' => 'reports_financial', 'label' => '💰 Financial', 'route' => 'reports.financial'],
                ['key' => 'reports_workshop', 'label' => '🏭 Workshop', 'route' => 'reports.workshop'],
                ['key' => 'reports_workshop_daily', 'label' => '📝 Workshop Daily', 'route' => 'reports.workshop-daily'],
                ['key' => 'reports_inventory', 'label' => '📊 Inventory', 'route' => 'reports.inventory'],
                ['key' => 'reports_sales', 'label' => '🧾 Sales', 'route' => 'reports.sales'],
            ],
        ],
        [
            'label' => 'Admin',
            'owner_only' => true,
            'items' => [
                ['key' => 'admin_dashboard', 'label' => '🛡️ Admin Dashboard', 'route' => 'admin.dashboard'],
                ['key' => 'admin_car_loans', 'label' => '🚘 Car Loan', 'route' => 'admin.car-loans.index', 'active' => 'admin.car-loans.*'],
                ['key' => 'inspection_reports', 'label' => '🧾 Inspection Report', 'route' => 'admin.inspection-reports.index', 'active' => 'admin.inspection-reports.*'],
                ['key' => 'inspection_letters', 'label' => '✉️ Inspection Letter', 'route' => 'admin.inspection-letters.index', 'active' => 'admin.inspection-letters.*'],
                ['key' => 'kyc', 'label' => '🪪 KYC', 'route' => 'admin.kyc.index', 'active' => 'admin.kyc.*'],
                ['key' => 'users', 'label' => '👤 Users', 'route' => 'admin.users'],
                ['key' => 'audit', 'label' => '📜 Audit Logs', 'route' => 'admin.audit'],
                ['key' => 'settings', 'label' => '⚙️ Settings', 'route' => 'admin.settings'],
            ],
        ],
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'role',
        'phone',
        'is_active',
        'menu_permissions',
    ];

    protected $attributes = [
        'role' => 'service_adviser',
        'is_active' => true,
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'menu_permissions' => 'array',
        ];
    }

    public static function menuPermissionOptions(): array
    {
        $options = [];

        foreach (self::MENU_GROUPS as $group) {
            foreach ($group['items'] as $item) {
                $options[$item['key']] = $item['label'];
            }
        }

        return $options;
    }

    public function shouldShowMenu(string $menuKey): bool
    {
        if ($this->role === Role::OWNER || $this->menu_permissions === null) {
            return true;
        }

        return in_array($menuKey, $this->menu_permissions, true);
    }
}
