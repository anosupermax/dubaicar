<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\JobCard;
use App\Models\JobCardItem;
use App\Models\Part;
use App\Models\Technician;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class JobCardDocumentTest extends TestCase
{
    use RefreshDatabase;

    public function test_job_card_form_and_saved_document_use_the_pdf_fields_and_item_totals(): void
    {
        $owner = User::factory()->create(['role' => 'owner']);
        $customer = Customer::create(['full_name' => 'Jane Customer', 'phone' => '08012345678']);
        $vehicle = Vehicle::create([
            'customer_id' => $customer->id,
            'plate_number' => 'ABC728CH',
            'vin' => 'WDC0G4JB7GF017334',
            'make' => 'Mercedes Benz',
            'model' => 'C 300',
            'year' => 2020,
            'color' => 'Black',
        ]);
        $technician = Technician::create(['name' => 'Mr Moses', 'status' => 'Active']);
        $stockItem = Part::create([
            'name' => 'Bumper Paint',
            'cost_price_kobo' => 100000,
            'selling_price_kobo' => 150000,
            'quantity' => 8,
            'reorder_level' => 2,
        ]);

        $this->actingAs($owner)
            ->get(route('jobs.create'))
            ->assertOk()
            ->assertSee('Service assistant name')
            ->assertSee('Day work')
            ->assertSee('Materials, Parts & Work', false)
            ->assertSee('Customer Complaint');

        $this->actingAs($owner)
            ->post(route('jobs.store'), [
                'customer_id' => $customer->id,
                'vehicle_id' => $vehicle->id,
                'technician_id' => $technician->id,
                'date_in' => '2026-01-14',
                'customer_complaint' => 'Repair and paint the front bumper.',
                'service_adviser_name' => 'Moses',
                'service_assistant_name' => 'Jasmine',
                'location' => 'Abuja',
                'day_work' => 'Repair',
                'content' => 'Painting',
                'extra' => 'Inspection',
                'items' => [
                    ['description' => 'Repair front bumper', 'quantity' => '2', 'unit_price' => '10000'],
                    ['description' => 'Paint materials', 'quantity' => '1', 'unit_price' => '150.25'],
                ],
            ])
            ->assertRedirect();

        $job = JobCard::firstOrFail();
        $this->assertSame(2_015_025, $job->final_cost_kobo);
        $this->assertSame(2_015_025, $job->estimated_cost_kobo);
        $this->assertSame(2, $job->items()->count());
        $this->assertSame('service', $job->items()->first()->type);
        $this->assertNull($job->items()->first()->part_id);
        $this->assertSame(8, $stockItem->fresh()->quantity);

        $this->actingAs($owner)
            ->get(route('jobs.show', $job))
            ->assertOk()
            ->assertSee('DUBAI CAR CLINIC LTD')
            ->assertSee('TIN: 22540297-0001')
            ->assertSee('14/01/2026')
            ->assertSee('Jane Customer')
            ->assertSee('08012345678')
            ->assertSee('Mr Moses')
            ->assertSee('Moses')
            ->assertSee('Jasmine')
            ->assertSee('Repair front bumper')
            ->assertSee('10,000')
            ->assertSee('20,000')
            ->assertSee('20,150.25');
    }

    public function test_incomplete_material_line_is_rejected_without_creating_a_job(): void
    {
        $owner = User::factory()->create(['role' => 'owner']);
        $customer = Customer::create(['full_name' => 'Jane Customer', 'phone' => '08012345678']);
        $vehicle = Vehicle::create([
            'customer_id' => $customer->id,
            'plate_number' => 'ABC728CH',
            'make' => 'Mercedes Benz',
            'model' => 'C 300',
            'year' => 2020,
        ]);

        $this->actingAs($owner)
            ->post(route('jobs.store'), [
                'customer_id' => $customer->id,
                'vehicle_id' => $vehicle->id,
                'date_in' => '2026-01-14',
                'customer_complaint' => 'Repair the vehicle.',
                'items' => [
                    ['description' => 'Repair bumper', 'quantity' => '1', 'unit_price' => ''],
                ],
            ])
            ->assertSessionHasErrors('items.0.unit_price');

        $this->assertDatabaseCount('job_cards', 0);
        $this->assertDatabaseCount('job_card_items', 0);
    }

    public function test_editing_job_card_keeps_existing_item_lines_and_costs(): void
    {
        $owner = User::factory()->create(['role' => 'owner']);
        $customer = Customer::create(['full_name' => 'Jane Customer', 'phone' => '08012345678']);
        $vehicle = Vehicle::create([
            'customer_id' => $customer->id,
            'plate_number' => 'ABC728CH',
            'make' => 'Mercedes Benz',
            'model' => 'C 300',
            'year' => 2020,
        ]);
        $job = JobCard::create([
            'job_card_number' => 'DCC-JC-2026-000001',
            'customer_id' => $customer->id,
            'vehicle_id' => $vehicle->id,
            'plate_number' => $vehicle->plate_number,
            'date_in' => '2026-01-14',
            'customer_complaint' => 'Repair the vehicle.',
            'estimated_cost_kobo' => 500000,
            'final_cost_kobo' => 500000,
        ]);
        JobCardItem::create([
            'job_card_id' => $job->id,
            'description' => 'Repair bumper',
            'quantity' => 1,
            'unit_price_kobo' => 500000,
            'total_kobo' => 500000,
            'type' => 'service',
        ]);

        $this->actingAs($owner)
            ->put(route('jobs.update', $job), [
                'customer_id' => $customer->id,
                'vehicle_id' => $vehicle->id,
                'date_in' => '2026-01-14',
                'customer_complaint' => 'Repair and repaint the bumper.',
                'service_adviser_name' => 'Moses',
                'location' => 'Abuja',
            ])
            ->assertRedirect(route('jobs.show', $job));

        $this->assertSame(1, $job->items()->count());
        $this->assertSame(500000, $job->fresh()->final_cost_kobo);
    }
}
