<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InspectionReport extends Model
{
    public const HISTORY_ITEMS = [
        'accident_history' => 'Accident history',
        'airbags_deployed' => 'All airbags deployed',
        'rollover' => 'Vehicle rollover / tumble',
        'chemical_damage' => 'Chemical damage',
        'front_airbag_deployment' => 'Front airbag deployment',
        'certificate_of_destruction' => 'Certificate of destruction',
        'front_impact_accident' => 'Front impact accident',
        'chassis_impact' => 'Chassis impact',
        'fire_damage' => 'Fire damage',
        'minor_accident' => 'Minor accident (side / rear impact)',
        'flood_history' => 'Flood history',
    ];

    public const CHECKLIST_SECTIONS = [
        'exterior' => [
            'label' => 'Exterior examination',
            'items' => [
                'body_dents' => 'Body dents',
                'windshield_cracks' => 'Windshield cracks',
                'exterior_scratches' => 'Exterior scratches',
                'headlights' => 'Headlights',
                'rear_brake_lights' => 'Rear and brake lights',
                'logos_emblems' => 'Logos / emblems',
                'rust_corrosion' => 'Rust or corrosion',
                'exhaust_condition' => 'Exhaust condition',
                'tires_tread_sidewall' => 'Tyres: tread and sidewall',
                'paint_condition' => 'Paint condition',
                'suspension_system' => 'Suspension system',
                'vehicle_colour_change' => 'Vehicle colour change',
                'engraved_registration' => 'Engraved registration number',
            ],
        ],
        'interior' => [
            'label' => 'Interior examination',
            'items' => [
                'dashboard' => 'Dashboard status',
                'steering' => 'Steering status',
                'seats' => 'Seats status',
                'roof' => 'Roof status',
                'carpets' => 'Carpets status',
                'mileage_accuracy' => 'Mileage accuracy check',
            ],
        ],
        'engine' => [
            'label' => 'Engine and transmission examination',
            'items' => [
                'engine_misfiring' => 'Engine misfiring / knocking',
                'engine_specification' => 'Engine specification',
                'gear_switching' => 'Gear switching',
                'engine_oil_leakage' => 'Engine oil leakage',
                'transmission_oil_leakage' => 'Transmission oil leakage',
                'battery_condition' => 'Battery condition',
                'timing_belts' => 'Timing belts',
                'engine_mounts' => 'Engine mounts',
                'catalyst_present' => 'Catalyst present',
                'engine_repair_present' => 'Engine repair present',
                'tampered_fuses' => 'Tampered / bridged fuses',
                'vehicle_test_driven' => 'Vehicle test driven',
            ],
        ],
        'electrical' => [
            'label' => 'Electrical examination',
            'items' => [
                'power_windows' => 'Power windows',
                'sunroof' => 'Sunroof / moonroof',
                'audio_system' => 'Audio system',
                'windshield_wipers' => 'Windshield wipers and washers',
                'dome_lights' => 'Inner dome / map lights',
            ],
        ],
        'comfort' => [
            'label' => 'Comfort and controls',
            'items' => [
                'seat_adjustments' => 'Seat adjustments',
                'air_conditioning' => 'Air conditioning and heating',
                'dashboard_indicators' => 'Dashboard indicators (static light)',
                'horn' => 'Horn functionality',
            ],
        ],
    ];

    public const CHECKLIST_STATUSES = [
        'pass' => 'Pass',
        'issue' => 'Issue found',
        'not_checked' => 'Not checked',
        'not_applicable' => 'Not applicable',
    ];

    public const ACCESSORY_ITEMS = [
        'jack' => 'Jack',
        'wheel_spanner' => 'Wheel spanner',
        'spare_tyre' => 'Spare tyre',
        'spare_key' => 'Spare key',
        'customs_paper' => 'Customs paper',
    ];

    public const FLUID_ITEMS = [
        'coolant' => 'Radiator, water and coolant level',
        'brake_fluid' => 'Brake fluid',
        'steering_fluid' => 'Steering fluid',
        'transmission_fluid' => 'Transmission fluid',
        'engine_oil' => 'Engine oil level, colour and thickness',
    ];

    protected $fillable = [
        'reference', 'vehicle_id', 'customer_id', 'inspected_by', 'created_by', 'cover_photo_path',
        'inspection_date', 'customer_name', 'customer_phone',
        'vehicle_make', 'vehicle_model', 'vehicle_trim', 'vehicle_year', 'vin',
        'plate_number', 'mileage', 'transmission', 'vehicle_condition', 'powertrain',
        'quality_rating', 'quality_label', 'recommendation', 'vehicle_history',
        'checklist', 'obd_report_url', 'key_issues', 'key_issue_photos', 'accessories', 'fluid_levels',
        'photos', 'inspector_name', 'inspector_signature',
        'customer_acceptance_name', 'customer_signature', 'customer_accepted',
        'inspector_declaration', 'independence_confirmed', 'accuracy_confirmed',
    ];

    protected $casts = [
        'inspection_date' => 'datetime',
        'quality_rating' => 'decimal:1',
        'vehicle_history' => 'array',
        'checklist' => 'array',
        'accessories' => 'array',
        'fluid_levels' => 'array',
        'photos' => 'array',
        'key_issue_photos' => 'array',
        'customer_accepted' => 'boolean',
        'inspector_declaration' => 'boolean',
        'independence_confirmed' => 'boolean',
        'accuracy_confirmed' => 'boolean',
    ];

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function inspector()
    {
        return $this->belongsTo(User::class, 'inspected_by');
    }
}
