<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Expense;
use App\Models\FinancingAgreement;
use App\Models\InventoryMovement;
use App\Models\JobCard;
use App\Models\Part;
use App\Models\PartCategory;
use App\Models\Payment;
use App\Models\PaymentSchedule;
use App\Models\Role;
use App\Models\Setting;
use App\Models\Supplier;
use App\Models\Technician;
use App\Models\Tool;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\VehicleSale;
use App\Models\Warranty;
use App\Services\FinancingService;
use App\Services\Money;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (Role::allRoles() as $name => $label) {
            Role::firstOrCreate(['name' => $name], ['label' => $label, 'description' => $label . ' role (seeded)']);
        }

        $users = [
            ['Owner Admin', 'owner@dubaicarclinic.ng', 'owner', '08030000001', 'admin'],
            ['Fatima Accountant', 'accountant@dubaicarclinic.ng', 'accountant', '08030000002', null],
            ['Emeka Workshop', 'workshop@dubaicarclinic.ng', 'workshop_manager', '08030000003', null],
            ['Aisha Adviser', 'adviser@dubaicarclinic.ng', 'service_adviser', '08030000004', null],
            ['Tunde Tech', 'tech1@dubaicarclinic.ng', 'technician', '08030000005', null],
            ['Musa Tech', 'tech2@dubaicarclinic.ng', 'technician', '08030000006', null],
            ['Bola Inventory', 'inventory@dubaicarclinic.ng', 'inventory_officer', '08030000007', null],
            ['Chidi Sales', 'sales@dubaicarclinic.ng', 'sales_officer', '08030000008', null],
        ];
        foreach ($users as [$name, $email, $role, $phone, $username]) {
            $u = User::firstOrCreate(['email' => $email], [
                'name' => $name, 'username' => $username,
                'password' => Hash::make($role === 'owner' ? 'admin' : 'password123'),
                'role' => $role, 'phone' => $phone, 'is_active' => true,
            ]);
            if ($role === 'technician') {
                Technician::firstOrCreate(['user_id' => $u->id], ['name' => $name, 'phone' => $phone, 'specialization' => 'General', 'status' => 'Active']);
            }
        }
        $owner = User::where('role', 'owner')->first();
        $techs = Technician::all();

        Setting::updateOrCreate(['key' => 'company_name'], ['value' => 'Dubai Car Clinic Ltd', 'label' => 'Company Name']);
        Setting::updateOrCreate(['key' => 'location'], ['value' => 'Abuja, Nigeria', 'label' => 'Location']);

        // Customers (marked seeded in notes)
        $c1 = Customer::firstOrCreate(['phone' => '08011111111'], [
            'full_name' => 'Alhaji Sani Bello', 'email' => 'sani@example.com', 'address' => '12 Garki Avenue', 'state' => 'FCT', 'lga' => 'AMAC',
            'id_type' => "Driver's Licence", 'id_number' => 'ABC12345', 'guarantor_name' => 'Ibrahim Bello', 'guarantor_phone' => '08019999999',
            'notes' => '[SEEDED DEMO RECORD]', 'created_by' => $owner->id,
        ]);
        $c2 = Customer::firstOrCreate(['phone' => '08022222222'], [
            'full_name' => 'Mrs. Ngozi Okafor', 'email' => 'ngozi@example.com', 'address' => '45 Wuse Zone 4', 'state' => 'FCT', 'lga' => 'AMAC',
            'id_type' => 'NIN', 'id_number' => 'NIN98765', 'notes' => '[SEEDED DEMO RECORD]', 'created_by' => $owner->id,
        ]);

        $v1 = Vehicle::firstOrCreate(['plate_number' => 'ABC-123-XY'], [
            'customer_id' => $c1->id, 'vin' => 'JT2BG22K9V0123456', 'make' => 'Toyota', 'model' => 'Camry', 'year' => 2019,
            'vehicle_type' => 'Sedan', 'color' => 'Silver', 'mileage' => '85000', 'fuel_level' => '1/2', 'transmission' => 'Automatic',
            'notes' => '[SEEDED DEMO RECORD]',
        ]);
        $v2 = Vehicle::firstOrCreate(['plate_number' => 'BENZ-007-AB'], [
            'customer_id' => $c2->id, 'vin' => 'WDDHF5KB7EA765432', 'make' => 'Mercedes-Benz', 'model' => 'C300', 'year' => 2016,
            'vehicle_type' => 'Sedan', 'color' => 'Black', 'mileage' => '120000', 'fuel_level' => '3/4', 'transmission' => 'Automatic',
            'notes' => '[SEEDED DEMO RECORD]',
        ]);

        // Categories / suppliers / parts
        $cat = PartCategory::firstOrCreate(['name' => 'AC Parts'], ['description' => 'Seeded']);
        PartCategory::firstOrCreate(['name' => 'Filters'], ['description' => 'Seeded']);
        PartCategory::firstOrCreate(['name' => 'Oils & Fluids'], ['description' => 'Seeded']);
        $sup = Supplier::firstOrCreate(['name' => 'Abuja Auto Spares Ltd'], ['phone' => '08055555555', 'address' => 'Ladipo Market']);
        $parts = [
            ['AC Compressor (Toyota)', 'CMP-TY-001', 1, 45000000, 52000000, 8, 3],
            ['AC Gas R134a (can)', 'GAS-R134A', 0, 850000, 1200000, 20, 5],
            ['Toyota Oil Filter', 'FLT-TY-02', 1, 350000, 500000, 30, 10],
            ['Benz Engine Oil 5W-30', 'OIL-BZ-5W30', 0, 1800000, 2200000, 15, 5],
        ];
        foreach ($parts as [$name, $num, $risk, $cost, $sell, $qty, $reorder]) {
            Part::firstOrCreate(['part_number' => $num], [
                'name' => $name, 'category_id' => $cat->id, 'supplier_id' => $sup->id,
                'cost_price_kobo' => $cost, 'selling_price_kobo' => $sell, 'quantity' => $qty,
                'reorder_level' => $reorder, 'location' => 'Shelf A', 'is_high_risk' => (bool) $risk,
            ]);
        }

        // Job card (seeded)
        $job = JobCard::firstWhere('job_card_number', 'like', 'DCC-JC-%');
        if (! $job) {
            $job = JobCard::create([
                'job_card_number' => JobCard::nextNumber(), 'customer_id' => $c1->id, 'vehicle_id' => $v1->id,
                'plate_number' => $v1->plate_number, 'technician_id' => $techs->first()?->id,
                'date_in' => now()->toDateString(), 'expected_delivery' => now()->addDays(3)->toDateString(),
                'mileage' => '85000', 'fuel_level' => '1/2', 'customer_complaint' => 'AC not cooling (seeded demo)',
                'diagnosis' => 'Low gas + weak compressor', 'recommended_work' => 'Regas + compressor check',
                'estimated_cost_kobo' => 100000000, 'final_cost_kobo' => 100000000, 'status' => 'Approved',
                'service_adviser_id' => $owner->id, 'created_by' => $owner->id,
            ]);
        }

        // 60/40 financing (seeded, integer math)
        if (FinancingAgreement::count() === 0) {
            $service = app(FinancingService::class);
            $agreement = $service->createAgreement([
                'customer_id' => $c1->id, 'vehicle_id' => $v1->id, 'job_card_id' => $job->id,
                'total_cost_kobo' => 100000000, 'start_date' => now()->toDateString(), 'status' => 'Approved',
                'guarantor_name' => 'Ibrahim Bello', 'guarantor_phone' => '08019999999', 'notes' => '[SEEDED DEMO RECORD]',
            ]);
            $agreement->update(['approved_by' => $owner->id, 'approved_at' => now()]);
            Payment::create([
                'receipt_number' => Payment::nextReceipt(), 'payment_reference' => 'SEED-DEP-001',
                'customer_id' => $c1->id, 'vehicle_id' => $v1->id, 'job_card_id' => $job->id,
                'financing_agreement_id' => $agreement->id, 'payment_type' => '60% Deposit',
                'amount_kobo' => $agreement->deposit_kobo, 'payment_method' => 'Transfer',
                'payment_date' => now()->toDateString(), 'received_by' => $owner->id, 'status' => 'Confirmed',
                'notes' => '[SEEDED DEMO RECORD]',
            ]);
        }

        // Warranty (seeded)
        if (Warranty::count() === 0) {
            $j = JobCard::first();
            $j->update(['status' => 'Quality Check', 'qc_completed_at' => now(), 'qc_by' => $owner->id]);
            Warranty::create([
                'warranty_number' => Warranty::nextNumber(), 'customer_id' => $j->customer_id, 'vehicle_id' => $j->vehicle_id,
                'job_card_id' => $j->id, 'repair_description' => 'AC compressor service + regas (seeded)',
                'covered_component' => 'AC Compressor', 'start_date' => now()->toDateString(),
                'expiry_date' => now()->addYear()->toDateString(), 'status' => 'Active', 'activated_by' => $owner->id,
            ]);
        }

        // Tools
        foreach ([['SCAN-001', 'OBD Scanner'], ['GAS-001', 'AC Gas Machine'], ['JACK-001', 'Hydraulic Jack']] as [$tid, $name]) {
            Tool::firstOrCreate(['tool_id' => $tid], ['name' => $name, 'condition' => 'Good', 'location' => 'Workshop', 'status' => 'Available']);
        }

        // Showroom listings (with photography)
        $listings = [
            ['Toyota', 'Camry', 2019, 'Silver', '68000 km', 'Executive sedan. Verified, fully inspected, AC ice-cold.', 1250000000, 'images/car-audi.jpg'],
            ['Mercedes-Benz', 'C300', 2016, 'Black', '95000 km', 'Luxury comfort with clean papers and fresh service.', 1480000000, 'images/car-bmw.jpg'],
            ['Toyota', 'Corolla', 2018, 'White', '95000 km', 'Verified, inspected (seeded demo listing).', 850000000, 'images/car-red.jpg'],
            ['Mercedes-Benz', 'GLK 350', 2015, 'Grey', '110000 km', 'Premium SUV, workshop-certified, ready for nationwide delivery.', 1620000000, 'images/car-porsche.jpg'],
        ];
        foreach ($listings as $i => [$make, $model, $year, $color, $mileage, $desc, $price, $img]) {
            VehicleSale::firstOrCreate(['stock_number' => 'DCC-STK-' . date('Y') . '-' . str_pad((string) ($i + 1), 5, '0', STR_PAD_LEFT)], [
                'make' => $make, 'model' => $model, 'year' => $year, 'color' => $color, 'mileage' => $mileage,
                'description' => $desc, 'image_path' => $img, 'price_kobo' => $price,
                'deposit_kobo' => 0, 'balance_kobo' => $price, 'payment_status' => 'Unpaid', 'sale_status' => 'Available',
            ]);
        }

        Expense::firstOrCreate(['reference' => 'SEED-EXP-001'], [
            'expense_date' => now()->toDateString(), 'category' => 'Utilities', 'description' => 'Seeded demo expense',
            'amount_kobo' => 5000000, 'payment_method' => 'Cash', 'recorded_by' => $owner->id,
        ]);

        $this->command->info('Seeded: 8 staff (password: password123; admin login: admin / admin), 2 customers, 2 vehicles, parts, job card, 60/40 agreement + deposit, warranty, tools, listing.');
    }
}
