<?php

namespace Tests\Feature;

use App\Models\Warranty;
use Tests\TestCase;

class WarrantyTest extends TestCase
{
    public function test_valid_active_warranty(): void
    {
        $w = new Warranty(['status' => 'Active', 'expiry_date' => now()->addMonth()->toDateString()]);
        $w->setDateFormat('Y-m-d');
        $this->assertTrue($w->isValid());
    }

    public function test_expired_warranty_invalid(): void
    {
        $w = new Warranty(['status' => 'Active', 'expiry_date' => now()->subDay()->toDateString()]);
        $this->assertFalse($w->isValid());
    }

    public function test_voided_warranty_invalid(): void
    {
        $w = new Warranty(['status' => 'Voided', 'expiry_date' => now()->addYear()->toDateString()]);
        $this->assertFalse($w->isValid());
    }
}
