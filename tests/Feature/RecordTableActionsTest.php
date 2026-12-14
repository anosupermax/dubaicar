<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Dispute;
use App\Models\InventoryMovement;
use App\Models\JobCard;
use App\Models\JobCardItem;
use App\Models\Part;
use App\Models\PartCategory;
use App\Models\Supplier;
use App\Models\Technician;
use App\Models\Tool;
use App\Models\ToolCheck;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\VehicleInspection;
use App\Models\VehiclePurchase;
use App\Models\VehicleSale;
use App\Models\VehicleSwap;
use App\Models\Warranty;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RecordTableActionsTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_table_actions_delete_only_unlinked_customers(): void
    {
        $owner = User::factory()->create(['role' => 'owner']);
        $customer = $this->customer('Delete Me');

        $this->actingAs($owner)
            ->get(route('customers.index'))
            ->assertOk()
            ->assertSee(route('customers.edit', $customer), false)
            ->assertSee('action="'.route('customers.destroy', $customer).'"', false);

        $this->actingAs($owner)
            ->delete(route('customers.destroy', $customer), ['reason' => 'Removed from the list'])
            ->assertRedirect(route('customers.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('customers', ['id' => $customer->id]);

        $linkedCustomer = $this->customer('Keep History');
        $this->vehicle($linkedCustomer);
        $this->actingAs($owner)
            ->delete(route('customers.destroy', $linkedCustomer), ['reason' => 'Removed from the list'])
            ->assertSessionHasErrors('customer');

        $this->assertDatabaseHas('customers', ['id' => $linkedCustomer->id]);
    }

    public function test_vehicle_table_actions_delete_only_vehicles_without_history(): void
    {
        $owner = User::factory()->create(['role' => 'owner']);
        $customer = $this->customer('Vehicle Owner');
        $vehicle = $this->vehicle($customer);

        $this->actingAs($owner)
            ->get(route('vehicles.index'))
            ->assertOk()
            ->assertSee(route('vehicles.edit', $vehicle), false)
            ->assertSee('action="'.route('vehicles.destroy', $vehicle).'"', false);

        $this->actingAs($owner)
            ->delete(route('vehicles.destroy', $vehicle))
            ->assertRedirect(route('vehicles.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('vehicles', ['id' => $vehicle->id]);

        $linkedVehicle = $this->vehicle($customer);
        VehicleInspection::create([
            'vehicle_id' => $linkedVehicle->id,
            'customer_id' => $customer->id,
            'plate_number' => $linkedVehicle->plate_number,
            'car_make' => $linkedVehicle->make,
            'car_model' => $linkedVehicle->model,
            'customer_complaint' => 'Inspection record retained.',
        ]);

        $this->actingAs($owner)
            ->delete(route('vehicles.destroy', $linkedVehicle))
            ->assertSessionHasErrors('vehicle');

        $this->assertDatabaseHas('vehicles', ['id' => $linkedVehicle->id]);
    }

    public function test_job_card_table_delete_is_limited_to_unstarted_records(): void
    {
        $owner = User::factory()->create(['role' => 'owner']);
        $customer = $this->customer('Job Owner');
        $vehicle = $this->vehicle($customer);
        $job = $this->job($customer, $vehicle);

        $this->actingAs($owner)
            ->get(route('jobs.index'))
            ->assertOk()
            ->assertSee(route('jobs.edit', $job), false)
            ->assertSee('action="'.route('jobs.destroy', $job).'"', false);

        $this->actingAs($owner)
            ->delete(route('jobs.destroy', $job))
            ->assertRedirect(route('jobs.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('job_cards', ['id' => $job->id]);

        $jobWithItems = $this->job($customer, $vehicle, 'DCC-JC-TEST-000002');
        JobCardItem::create([
            'job_card_id' => $jobWithItems->id,
            'description' => 'Recorded repair',
            'quantity' => 1,
            'unit_price_kobo' => 100,
            'total_kobo' => 100,
            'type' => 'service',
        ]);

        $this->actingAs($owner)
            ->delete(route('jobs.destroy', $jobWithItems))
            ->assertSessionHasErrors('job');

        $this->assertDatabaseHas('job_cards', ['id' => $jobWithItems->id]);
    }

    public function test_job_card_deletion_preserves_intake_inspection_and_dispute_history(): void
    {
        $owner = User::factory()->create(['role' => 'owner']);
        $customer = $this->customer('History Owner');
        $vehicle = $this->vehicle($customer);
        $inspectionLinkedJob = $this->job($customer, $vehicle, 'DCC-JC-TEST-000004');
        VehicleInspection::create([
            'vehicle_id' => $vehicle->id,
            'customer_id' => $customer->id,
            'job_card_id' => $inspectionLinkedJob->id,
            'plate_number' => $vehicle->plate_number,
            'car_make' => $vehicle->make,
            'car_model' => $vehicle->model,
            'customer_complaint' => 'Inspection linked to job.',
        ]);

        $this->actingAs($owner)
            ->delete(route('jobs.destroy', $inspectionLinkedJob))
            ->assertSessionHasErrors('job');
        $this->assertDatabaseHas('job_cards', ['id' => $inspectionLinkedJob->id]);

        $disputeLinkedJob = $this->job($customer, $vehicle, 'DCC-JC-TEST-000005');
        Dispute::create([
            'dispute_number' => 'DCC-DSP-TEST-000001',
            'customer_id' => $customer->id,
            'job_card_id' => $disputeLinkedJob->id,
            'description' => 'Dispute linked to job.',
            'status' => 'Open',
        ]);

        $this->actingAs($owner)
            ->delete(route('jobs.destroy', $disputeLinkedJob))
            ->assertSessionHasErrors('job');
        $this->assertDatabaseHas('job_cards', ['id' => $disputeLinkedJob->id]);
    }

    public function test_part_table_delete_preserves_inventory_history(): void
    {
        $owner = User::factory()->create(['role' => 'owner']);
        $part = $this->part('Unused part');

        $this->actingAs($owner)
            ->get(route('inventory.parts'))
            ->assertOk()
            ->assertSee(route('inventory.part-edit', $part), false)
            ->assertSee('action="'.route('inventory.part-destroy', $part).'"', false);

        $this->actingAs($owner)
            ->delete(route('inventory.part-destroy', $part))
            ->assertRedirect(route('inventory.parts'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('parts', ['id' => $part->id]);

        $trackedPart = $this->part('Tracked part');
        InventoryMovement::create([
            'part_id' => $trackedPart->id,
            'type' => 'Purchase',
            'quantity_change' => 1,
            'quantity_before' => 0,
            'quantity_after' => 1,
            'reference' => 'TEST-MOVE',
        ]);

        $this->actingAs($owner)
            ->delete(route('inventory.part-destroy', $trackedPart))
            ->assertSessionHasErrors('part');

        $this->assertDatabaseHas('parts', ['id' => $trackedPart->id]);
    }

    public function test_supplier_and_category_deletion_preserves_part_links(): void
    {
        $owner = User::factory()->create(['role' => 'owner']);
        $supplier = Supplier::create(['name' => 'Unused Supplier']);
        $category = PartCategory::create(['name' => 'Unused Category']);

        $this->actingAs($owner)
            ->get(route('inventory.suppliers'))
            ->assertOk()
            ->assertSee(route('inventory.supplier-update', $supplier), false)
            ->assertSee(route('inventory.category-update', $category), false);

        $this->actingAs($owner)
            ->delete(route('inventory.supplier-destroy', $supplier))
            ->assertSessionHas('success');
        $this->actingAs($owner)
            ->delete(route('inventory.category-destroy', $category))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('suppliers', ['id' => $supplier->id]);
        $this->assertDatabaseMissing('part_categories', ['id' => $category->id]);

        $linkedSupplier = Supplier::create(['name' => 'Linked Supplier']);
        $linkedCategory = PartCategory::create(['name' => 'Linked Category']);
        $part = $this->part('Referenced part');
        $part->update(['supplier_id' => $linkedSupplier->id, 'category_id' => $linkedCategory->id]);

        $this->actingAs($owner)
            ->delete(route('inventory.supplier-destroy', $linkedSupplier))
            ->assertSessionHasErrors('supplier');
        $this->actingAs($owner)
            ->delete(route('inventory.category-destroy', $linkedCategory))
            ->assertSessionHasErrors('category');

        $this->assertDatabaseHas('suppliers', ['id' => $linkedSupplier->id]);
        $this->assertDatabaseHas('part_categories', ['id' => $linkedCategory->id]);
    }

    public function test_tool_and_technician_deletion_is_blocked_by_history(): void
    {
        $owner = User::factory()->create(['role' => 'owner']);
        $tool = Tool::create(['tool_id' => 'TOOL-TEST-1', 'name' => 'Unused Tool']);
        $technician = Technician::create(['name' => 'Unused Technician', 'status' => 'Active']);

        $this->actingAs($owner)
            ->get(route('tools.index'))
            ->assertOk()
            ->assertSee(route('tools.edit', $tool), false)
            ->assertSee(route('tools.destroy', $tool), false);
        $this->actingAs($owner)->get(route('tools.edit', $tool))->assertOk();
        $this->actingAs($owner)
            ->get(route('technicians.index'))
            ->assertOk()
            ->assertSee(route('technicians.edit', $technician), false)
            ->assertSee(route('technicians.destroy', $technician), false);
        $this->actingAs($owner)->get(route('technicians.edit', $technician))->assertOk();

        $this->actingAs($owner)
            ->delete(route('tools.destroy', $tool))
            ->assertSessionHas('success');
        $this->actingAs($owner)
            ->delete(route('technicians.destroy', $technician))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('tools', ['id' => $tool->id]);
        $this->assertDatabaseMissing('technicians', ['id' => $technician->id]);

        $trackedTool = Tool::create(['tool_id' => 'TOOL-TEST-2', 'name' => 'Tracked Tool']);
        ToolCheck::create(['tool_id' => $trackedTool->id, 'status' => 'Available']);
        $assignedTechnician = Technician::create(['name' => 'Assigned Technician', 'status' => 'Active']);
        $customer = $this->customer('Assigned Customer');
        $vehicle = $this->vehicle($customer);
        $job = $this->job($customer, $vehicle, 'DCC-JC-TEST-000003');
        $job->update(['technician_id' => $assignedTechnician->id]);

        $this->actingAs($owner)
            ->delete(route('tools.destroy', $trackedTool))
            ->assertSessionHasErrors('tool');
        $this->actingAs($owner)
            ->delete(route('technicians.destroy', $assignedTechnician))
            ->assertSessionHasErrors('technician');

        $this->assertDatabaseHas('tools', ['id' => $trackedTool->id]);
        $this->assertDatabaseHas('technicians', ['id' => $assignedTechnician->id]);
    }

    public function test_sale_vehicle_listing_can_be_edited_and_only_unsold_unpaid_listings_deleted(): void
    {
        $owner = User::factory()->create(['role' => 'owner']);
        $vehicle = VehicleSale::create([
            'stock_number' => 'DCC-STK-TEST-00001',
            'make' => 'Toyota',
            'model' => 'Corolla',
            'price_kobo' => 100000,
            'balance_kobo' => 100000,
            'sale_status' => 'Available',
        ]);

        $this->actingAs($owner)
            ->get(route('sales.vehicles'))
            ->assertOk()
            ->assertSee('Car Sales')
            ->assertSee(route('sales.vehicle-edit', $vehicle), false)
            ->assertSee(route('sales.vehicle-destroy', $vehicle), false);
        $this->actingAs($owner)
            ->get(route('sales.vehicle-edit', $vehicle))
            ->assertOk();

        $this->actingAs($owner)
            ->put(route('sales.vehicle-update', $vehicle), [
                'make' => 'Toyota',
                'model' => 'Corolla',
                'price' => '1500.00',
            ])
            ->assertRedirect(route('sales.vehicle-show', $vehicle));

        $this->assertDatabaseHas('vehicle_sales', ['id' => $vehicle->id, 'price_kobo' => 150000]);
        $this->actingAs($owner)
            ->delete(route('sales.vehicle-destroy', $vehicle))
            ->assertSessionHas('success');
        $this->assertDatabaseMissing('vehicle_sales', ['id' => $vehicle->id]);

        $soldVehicle = VehicleSale::create([
            'stock_number' => 'DCC-STK-TEST-00002',
            'make' => 'Honda',
            'model' => 'Civic',
            'price_kobo' => 100000,
            'balance_kobo' => 0,
            'sale_status' => 'Sold',
        ]);
        $this->actingAs($owner)
            ->delete(route('sales.vehicle-destroy', $soldVehicle))
            ->assertSessionHasErrors('vehicle');
        $this->assertDatabaseHas('vehicle_sales', ['id' => $soldVehicle->id]);
    }

    public function test_new_car_stock_number_uses_highest_existing_sequence_not_row_count(): void
    {
        $owner = User::factory()->create(['role' => 'owner']);
        $yearPrefix = 'DCC-STK-'.now()->format('Y').'-';

        foreach ([1, 2, 4] as $sequence) {
            VehicleSale::create([
                'stock_number' => $yearPrefix.str_pad((string) $sequence, 5, '0', STR_PAD_LEFT),
                'make' => 'Toyota',
                'model' => 'Existing',
                'price_kobo' => 100000,
                'balance_kobo' => 100000,
                'sale_status' => 'Available',
            ]);
        }

        $this->actingAs($owner)
            ->post(route('sales.vehicle-store'), [
                'make' => 'Mercedes Benz',
                'model' => 'GLE350',
                'year' => now()->year,
                'price' => '95000000',
            ])
            ->assertRedirect(route('sales.vehicles'));

        $this->assertDatabaseHas('vehicle_sales', [
            'stock_number' => $yearPrefix.'00005',
            'make' => 'Mercedes Benz',
            'model' => 'GLE350',
        ]);
        $this->assertDatabaseCount('vehicle_sales', 4);
    }

    public function test_owner_can_save_car_owner_details_with_a_vehicle_listing(): void
    {
        $owner = User::factory()->create(['role' => 'owner']);

        $this->actingAs($owner)
            ->get(route('sales.vehicle-create'))
            ->assertOk()
            ->assertSee('Car Owner Details (optional)')
            ->assertSee('name="owner_full_name"', false)
            ->assertSee('name="owner_phone"', false)
            ->assertSee('name="owner_address"', false);

        $this->actingAs($owner)
            ->post(route('sales.vehicle-store'), [
                'make' => 'Toyota',
                'model' => 'Camry',
                'price' => '18500000',
                'owner_full_name' => 'Cyril Iyalagha',
                'owner_phone' => '08012345678',
                'owner_address' => 'Abuja, Nigeria',
            ])
            ->assertRedirect(route('sales.vehicles'));

        $vehicle = VehicleSale::where('make', 'Toyota')->firstOrFail();
        $this->assertSame('Cyril Iyalagha', $vehicle->owner_full_name);
        $this->assertSame('08012345678', $vehicle->owner_phone);
        $this->assertSame('Abuja, Nigeria', $vehicle->owner_address);

        $this->actingAs($owner)
            ->get(route('sales.vehicle-show', $vehicle))
            ->assertOk()
            ->assertSee('Car Owner Details')
            ->assertSee('Cyril Iyalagha')
            ->assertSee('08012345678')
            ->assertSee('Abuja, Nigeria');
    }

    public function test_vehicle_listing_photos_can_be_added_removed_and_kept_while_editing(): void
    {
        Storage::fake('public');
        $owner = User::factory()->create(['role' => 'owner']);

        $this->actingAs($owner)
            ->post(route('sales.vehicle-store'), [
                'make' => 'Toyota',
                'model' => 'Camry',
                'price' => '18500000',
                'photos' => [
                    UploadedFile::fake()->image('front.jpg'),
                    UploadedFile::fake()->image('interior.jpg'),
                ],
            ])
            ->assertRedirect(route('sales.vehicles'));

        $vehicle = VehicleSale::where('make', 'Toyota')->firstOrFail();
        $originalPaths = $vehicle->stored_image_paths;
        $this->assertCount(2, $originalPaths);
        $this->assertSame('storage/'.$originalPaths[0], $vehicle->image_path);
        Storage::disk('public')->assertExists($originalPaths[0]);
        Storage::disk('public')->assertExists($originalPaths[1]);

        $photoUrl = route('public.car-photo', [$vehicle, 0]);
        $this->actingAs($owner)
            ->get(route('sales.vehicles'))
            ->assertOk()
            ->assertSee($photoUrl, false);

        $this->actingAs($owner)
            ->get(route('sales.vehicle-edit', $vehicle))
            ->assertOk()
            ->assertSee('multiple', false)
            ->assertSee('data-photo-dropzone', false)
            ->assertSee('data-remove-existing-photo', false)
            ->assertSee($photoUrl, false)
            ->assertSee(route('public.car-photo', [$vehicle, 1]), false);

        $this->get(route('public.car-show', $vehicle))
            ->assertOk()
            ->assertSee($photoUrl, false)
            ->assertSee(route('public.car-photo', [$vehicle, 1]), false)
            ->assertSee('data-gallery-next', false)
            ->assertSee('data-gallery-previous', false)
            ->assertSee('aria-label="Previous photo"', false)
            ->assertSee('aria-label="Next photo"', false)
            ->assertDontSee('>Previous</button>', false)
            ->assertDontSee('>Next</button>', false)
            ->assertSee('Photo 1 of 2')
            ->assertSee('Car Details')
            ->assertDontSee('Stock Number')
            ->assertSee('Plate Number');

        $imageResponse = $this->get($photoUrl);
        $imageResponse->assertOk()->assertHeader('Content-Type', 'image/jpeg');
        $this->assertSame("\xFF\xD8\xFF", substr($imageResponse->streamedContent(), 0, 3));

        $this->actingAs($owner)
            ->put(route('sales.vehicle-update', $vehicle), [
                'make' => 'Toyota',
                'model' => 'Camry',
                'price' => '18500000',
                'existing_images' => [$originalPaths[1]],
                'photos' => [UploadedFile::fake()->image('rear.jpg')],
            ])
            ->assertRedirect(route('sales.vehicle-show', $vehicle));

        $vehicle->refresh();
        $this->assertCount(2, $vehicle->stored_image_paths);
        $this->assertSame($originalPaths[1], $vehicle->stored_image_paths[0]);
        $this->assertSame('storage/'.$originalPaths[1], $vehicle->image_path);
        Storage::disk('public')->assertMissing($originalPaths[0]);
        Storage::disk('public')->assertExists($originalPaths[1]);
        Storage::disk('public')->assertExists($vehicle->stored_image_paths[1]);
    }

    public function test_vehicle_listing_cover_image_can_be_selected_on_edit(): void
    {
        Storage::fake('public');
        $owner = User::factory()->create(['role' => 'owner']);

        $this->actingAs($owner)
            ->post(route('sales.vehicle-store'), [
                'make' => 'Toyota',
                'model' => 'Camry',
                'price' => '18500000',
                'photos' => [
                    UploadedFile::fake()->image('front.jpg'),
                    UploadedFile::fake()->image('interior.jpg'),
                    UploadedFile::fake()->image('rear.jpg'),
                ],
            ])
            ->assertRedirect(route('sales.vehicles'));

        $vehicle = VehicleSale::where('make', 'Toyota')->firstOrFail();
        $originalPaths = $vehicle->stored_image_paths;
        $originalCoverUrl = $vehicle->display_image;
        $this->assertCount(3, $originalPaths);

        $this->actingAs($owner)
            ->put(route('sales.vehicle-update', $vehicle), [
                'make' => 'Toyota',
                'model' => 'Camry',
                'price' => '18500000',
                'existing_images' => $originalPaths,
                'cover_image' => 'existing:'.$originalPaths[2],
            ])
            ->assertRedirect(route('sales.vehicle-show', $vehicle));

        $vehicle->refresh();
        $this->assertSame($originalPaths[2], $vehicle->stored_image_paths[0]);
        $this->assertSame('storage/'.$originalPaths[2], $vehicle->image_path);
        $this->assertNotSame($originalCoverUrl, $vehicle->display_image);
        $this->assertSame([$originalPaths[2], $originalPaths[0], $originalPaths[1]], $vehicle->stored_image_paths);

        $coverUrl = route('public.car-photo', [
            'car' => $vehicle,
            'index' => 0,
            'v' => substr(md5($originalPaths[2]), 0, 12),
        ]);
        $this->assertSame($coverUrl, $vehicle->display_image);
        $this->assertStringContainsString('/photos/0/', $vehicle->display_image);
        $this->get($coverUrl)->assertOk()->assertHeader('Content-Type', 'image/jpeg');
        $this->get($coverUrl.'?v=deadbeef1234')->assertOk();
        $this->get(route('public.car-photo', ['car' => $vehicle, 'index' => 0, 'v' => 'deadbeef1234']))->assertNotFound();

        $previousCover = $this->get(route('public.car-photo', [
            'car' => $vehicle,
            'index' => 0,
            'v' => substr(md5($originalPaths[0]), 0, 12),
        ]));
        $previousCover->assertOk();
        $this->assertStringContainsString(basename($originalPaths[0]), $previousCover->headers->get('Content-Disposition'));
        $this->actingAs($owner)->get(route('sales.vehicles'))->assertOk()->assertSee($coverUrl, false);
        $this->get(route('public.cars'))->assertOk()->assertSee($coverUrl, false);
        $this->get(route('home'))->assertOk()->assertSee($coverUrl, false);

        $this->actingAs($owner)
            ->get(route('sales.vehicle-edit', $vehicle))
            ->assertOk()
            ->assertSee('name="cover_image"', false)
            ->assertSee('data-auto-cover-submit', false)
            ->assertSee('value="existing:'.$originalPaths[2].'" class="h-4 w-4 accent-blue-600" checked', false)
            ->assertSeeInOrder([
                'data-cover-path="'.$originalPaths[2].'"',
                'data-cover-path="'.$originalPaths[0].'"',
                'data-cover-path="'.$originalPaths[1].'"',
            ], false);

        $this->actingAs($owner)
            ->put(route('sales.vehicle-update', $vehicle), [
                'make' => 'Toyota',
                'model' => 'Camry',
                'price' => '18500000',
                'existing_images' => $vehicle->stored_image_paths,
                'photos' => [UploadedFile::fake()->image('new-cover.jpg')],
                'cover_image' => 'new:0',
                'auto_cover_update' => '1',
            ])
            ->assertRedirect(route('sales.vehicle-edit', $vehicle))
            ->assertSessionHas('cover_image_updated', true);

        $vehicle->refresh();
        $this->assertCount(4, $vehicle->stored_image_paths);
        $this->assertSame('storage/'.$vehicle->stored_image_paths[0], $vehicle->image_path);
        Storage::disk('public')->assertExists($vehicle->stored_image_paths[0]);
        $this->actingAs($owner)
            ->get(route('sales.vehicle-edit', $vehicle))
            ->assertOk()
            ->assertSee('data-cover-success-modal', false)
            ->assertSee('This photo is now the default cover image.', false);
    }

    public function test_vehicle_listing_uses_first_gallery_image_as_cover_when_legacy_path_is_stale(): void
    {
        Storage::fake('public');
        $owner = User::factory()->create(['role' => 'owner']);
        $staleCoverPath = UploadedFile::fake()->image('old-cover.jpg')->store('listings', 'public');
        $selectedCoverPath = UploadedFile::fake()->image('selected-cover.jpg')->store('listings', 'public');
        $vehicle = VehicleSale::create([
            'stock_number' => 'DCC-STK-TEST-00003',
            'make' => 'Toyota',
            'model' => 'Camry',
            'price_kobo' => 18500000,
            'balance_kobo' => 18500000,
            'sale_status' => 'Available',
            'image_path' => 'storage/'.$staleCoverPath,
            'image_paths' => [$selectedCoverPath, $staleCoverPath],
        ]);
        $coverUrl = route('public.car-photo', [
            'car' => $vehicle,
            'index' => 0,
            'v' => substr(md5($selectedCoverPath), 0, 12),
        ]);

        $this->assertSame($coverUrl, $vehicle->display_image);
        $this->actingAs($owner)
            ->get(route('sales.vehicles'))
            ->assertOk()
            ->assertSee($coverUrl, false);
        $this->actingAs($owner)
            ->get(route('sales.vehicle-edit', $vehicle))
            ->assertOk()
            ->assertSee('value="existing:'.$selectedCoverPath.'" class="h-4 w-4 accent-blue-600" checked', false);
        $this->get(route('home'))
            ->assertOk()
            ->assertSee($coverUrl, false);
        $this->get($coverUrl)->assertOk()->assertHeader('Content-Type', 'image/jpeg');
    }

    public function test_vehicle_listing_rejects_more_than_twenty_photos(): void
    {
        Storage::fake('public');
        $owner = User::factory()->create(['role' => 'owner']);
        $photos = [];
        for ($index = 1; $index <= 21; $index++) {
            $photos[] = UploadedFile::fake()->image("vehicle-{$index}.jpg");
        }

        $this->actingAs($owner)
            ->post(route('sales.vehicle-store'), [
                'make' => 'Toyota',
                'model' => 'Camry',
                'price' => '18500000',
                'photos' => $photos,
            ])
            ->assertSessionHasErrors('photos');

        $this->assertDatabaseCount('vehicle_sales', 0);
    }

    public function test_pending_purchase_and_swap_records_have_safe_table_actions(): void
    {
        $owner = User::factory()->create(['role' => 'owner']);
        $purchase = VehiclePurchase::create([
            'seller_name' => 'Pending Seller',
            'make' => 'Toyota',
            'model' => 'Camry',
            'offer_price_kobo' => 100000,
            'agreed_price_kobo' => 100000,
            'status' => 'Under Review',
            'payment_status' => 'Pending',
        ]);
        $customer = $this->customer('Swap Customer');
        $swap = VehicleSwap::create([
            'customer_id' => $customer->id,
            'customer_vehicle_desc' => 'Old vehicle',
            'customer_vehicle_value_kobo' => 100000,
            'dcc_vehicle_desc' => 'New vehicle',
            'dcc_vehicle_value_kobo' => 150000,
            'difference_kobo' => 50000,
            'difference_paid_by' => 'Customer',
            'status' => 'Under Review',
            'payment_status' => 'Pending',
        ]);

        $this->actingAs($owner)
            ->get(route('sales.purchases'))
            ->assertOk()
            ->assertSee(route('sales.purchase-edit', $purchase), false)
            ->assertSee(route('sales.purchase-destroy', $purchase), false);
        $this->actingAs($owner)
            ->get(route('sales.swaps'))
            ->assertOk()
            ->assertSee(route('sales.swap-edit', $swap), false)
            ->assertSee(route('sales.swap-destroy', $swap), false);

        $this->actingAs($owner)
            ->get(route('sales.purchase-edit', $purchase))
            ->assertOk();
        $this->actingAs($owner)
            ->put(route('sales.purchase-update', $purchase), [
                'seller_name' => 'Updated Seller',
                'make' => 'Toyota',
                'model' => 'Camry',
                'offer_price' => '1200.00',
            ])
            ->assertRedirect(route('sales.purchases'));
        $this->assertDatabaseHas('vehicle_purchases', ['id' => $purchase->id, 'seller_name' => 'Updated Seller']);

        $this->actingAs($owner)
            ->get(route('sales.swap-edit', $swap))
            ->assertOk();
        $this->actingAs($owner)
            ->put(route('sales.swap-update', $swap), [
                'customer_id' => $customer->id,
                'customer_vehicle_desc' => 'Updated old vehicle',
                'customer_vehicle_value' => '1000.00',
                'dcc_vehicle_desc' => 'New vehicle',
                'dcc_vehicle_value' => '1500.00',
            ])
            ->assertRedirect(route('sales.swaps'));
        $this->assertDatabaseHas('vehicle_swaps', ['id' => $swap->id, 'difference_kobo' => 50000]);

        $this->actingAs($owner)
            ->delete(route('sales.purchase-destroy', $purchase))
            ->assertSessionHas('success');
        $this->actingAs($owner)
            ->delete(route('sales.swap-destroy', $swap))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('vehicle_purchases', ['id' => $purchase->id]);
        $this->assertDatabaseMissing('vehicle_swaps', ['id' => $swap->id]);
    }

    public function test_active_warranties_are_voided_instead_of_deleted(): void
    {
        $owner = User::factory()->create(['role' => 'owner']);
        $customer = $this->customer('Warranty Customer');
        $vehicle = $this->vehicle($customer);
        $job = $this->job($customer, $vehicle);
        $warranty = Warranty::create([
            'warranty_number' => 'DCC-WAR-TEST-000001',
            'customer_id' => $customer->id,
            'vehicle_id' => $vehicle->id,
            'job_card_id' => $job->id,
            'repair_description' => 'Test repair',
            'covered_component' => 'Engine',
            'start_date' => now()->toDateString(),
            'expiry_date' => now()->addYear()->toDateString(),
            'status' => 'Active',
        ]);

        $this->actingAs($owner)
            ->get(route('warranty.index'))
            ->assertOk()
            ->assertSee(route('warranty.void', $warranty), false)
            ->assertSee('Void');

        $this->actingAs($owner)
            ->post(route('warranty.void', $warranty), ['reason' => 'Customer requested cancellation'])
            ->assertSessionHas('success');

        $this->assertDatabaseHas('warranties', ['id' => $warranty->id, 'status' => 'Voided']);
    }

    private function customer(string $name): Customer
    {
        return Customer::create([
            'full_name' => $name,
            'phone' => '08012345678',
        ]);
    }

    private function vehicle(Customer $customer): Vehicle
    {
        return Vehicle::create([
            'customer_id' => $customer->id,
            'plate_number' => 'ABC-123',
            'make' => 'Toyota',
            'model' => 'Corolla',
            'year' => 2020,
        ]);
    }

    private function job(Customer $customer, Vehicle $vehicle, ?string $number = null): JobCard
    {
        return JobCard::create([
            'job_card_number' => $number ?? 'DCC-JC-TEST-000001',
            'customer_id' => $customer->id,
            'vehicle_id' => $vehicle->id,
            'plate_number' => $vehicle->plate_number,
            'date_in' => now()->toDateString(),
            'customer_complaint' => 'Test complaint',
            'status' => 'Received',
        ]);
    }

    private function part(string $name): Part
    {
        return Part::create([
            'name' => $name,
            'cost_price_kobo' => 100,
            'selling_price_kobo' => 200,
            'quantity' => 0,
            'reorder_level' => 1,
        ]);
    }
}
