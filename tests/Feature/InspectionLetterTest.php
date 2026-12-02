<?php

namespace Tests\Feature;

use App\Models\InspectionLetter;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class InspectionLetterTest extends TestCase
{
    use RefreshDatabase;

    private function payload(): array
    {
        return [
            'car_name' => 'Toyota Corolla',
            'vin' => 'JTDBU4EE9AC434135',
            'rating' => '4.5 / 5',
            'car_price' => '18500000',
            'customer_name' => 'Jane Doe',
            'customer_phone' => '08012345678',
            'customer_email' => 'jane@example.com',
            'car_photo' => UploadedFile::fake()->image('car.jpg'),
        ];
    }

    public function test_owner_can_create_and_print_an_inspection_letter(): void
    {
        Storage::fake('private');
        $owner = User::factory()->create(['role' => 'owner']);

        $this->actingAs($owner)
            ->get(route('admin.inspection-letters.create'))
            ->assertOk()
            ->assertSee('New Car Inspection Letter')
            ->assertSee('Picture of the car');

        $this->actingAs($owner)
            ->post(route('admin.inspection-letters.store'), $this->payload())
            ->assertRedirect();

        $letter = InspectionLetter::firstOrFail();
        $this->assertSame('Toyota Corolla', $letter->car_name);
        $this->assertSame('Jane Doe', $letter->customer_name);
        $this->assertSame('18500000.00', $letter->car_price);
        Storage::disk('private')->assertExists($letter->car_photo_path);

        $this->actingAs($owner)
            ->get(route('admin.inspection-letters.show', $letter))
            ->assertOk()
            ->assertSee($letter->reference)
            ->assertSee('MAX KYC VERIFICATION')
            ->assertSee('NO PAYMENT NOW')
            ->assertSee('MANDATORY PHYSICAL INSPECTION')
            ->assertSee('OFFICIAL ACCOUNT ONLY')
            ->assertSee('Jane Doe')
            ->assertSee(route('admin.inspection-letters.edit', $letter))
            ->assertSee(route('admin.inspection-letters.destroy', $letter))
            ->assertSee(route('admin.inspection-letters.photo', $letter));

        $this->actingAs($owner)
            ->get(route('admin.inspection-letters.photo', $letter))
            ->assertOk();
    }

    public function test_non_owner_cannot_open_inspection_letters(): void
    {
        $technician = User::factory()->create(['role' => 'technician']);

        $this->actingAs($technician)
            ->get(route('admin.inspection-letters.index'))
            ->assertForbidden();
    }

    public function test_owner_can_edit_a_letter_keeping_or_replacing_its_photo(): void
    {
        Storage::fake('private');
        $owner = User::factory()->create(['role' => 'owner']);
        $this->actingAs($owner)->post(route('admin.inspection-letters.store'), $this->payload())->assertRedirect();
        $letter = InspectionLetter::firstOrFail();
        $photoPath = $letter->car_photo_path;

        $this->actingAs($owner)
            ->get(route('admin.inspection-letters.edit', $letter))
            ->assertOk()
            ->assertSee('Edit Car Inspection Letter')
            ->assertSee('Toyota Corolla');

        $payload = $this->payload();
        unset($payload['car_photo']);
        $payload['customer_name'] = 'Jane Updated';

        $this->actingAs($owner)
            ->put(route('admin.inspection-letters.update', $letter), $payload)
            ->assertRedirect(route('admin.inspection-letters.show', $letter));

        $letter->refresh();
        $this->assertSame('Jane Updated', $letter->customer_name);
        $this->assertSame($photoPath, $letter->car_photo_path);
        Storage::disk('private')->assertExists($photoPath);

        $replacement = $this->payload();
        $replacement['car_photo'] = UploadedFile::fake()->image('replacement.jpg');
        $this->actingAs($owner)
            ->put(route('admin.inspection-letters.update', $letter), $replacement)
            ->assertRedirect(route('admin.inspection-letters.show', $letter));

        $letter->refresh();
        $this->assertNotSame($photoPath, $letter->car_photo_path);
        Storage::disk('private')->assertMissing($photoPath);
        Storage::disk('private')->assertExists($letter->car_photo_path);
    }

    public function test_owner_can_delete_a_letter_and_its_private_photo(): void
    {
        Storage::fake('private');
        $owner = User::factory()->create(['role' => 'owner']);
        $this->actingAs($owner)->post(route('admin.inspection-letters.store'), $this->payload())->assertRedirect();
        $letter = InspectionLetter::firstOrFail();
        $photoPath = $letter->car_photo_path;

        $this->actingAs($owner)
            ->delete(route('admin.inspection-letters.destroy', $letter))
            ->assertRedirect(route('admin.inspection-letters.index'));

        $this->assertDatabaseMissing('inspection_letters', ['id' => $letter->id]);
        Storage::disk('private')->assertMissing($photoPath);
    }

    public function test_inspection_letter_requires_details_and_a_car_photo(): void
    {
        $owner = User::factory()->create(['role' => 'owner']);
        $payload = $this->payload();
        unset($payload['car_name'], $payload['car_photo']);

        $this->actingAs($owner)
            ->post(route('admin.inspection-letters.store'), $payload)
            ->assertSessionHasErrors(['car_name', 'car_photo']);

        $this->assertDatabaseCount('inspection_letters', 0);
    }
}
