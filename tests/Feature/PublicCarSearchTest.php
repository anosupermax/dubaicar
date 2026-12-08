<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Models\User;
use App\Models\VehicleSale;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicCarSearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_visitors_can_search_available_cars_by_make_or_model(): void
    {
        $camry = VehicleSale::create([
            'stock_number' => 'DCC-STK-CAMRY-01',
            'make' => 'Toyota',
            'model' => 'Camry',
            'year' => 2022,
            'price_kobo' => 25000000,
            'sale_status' => 'Available',
        ]);
        VehicleSale::create([
            'stock_number' => 'DCC-STK-ACCORD-01',
            'make' => 'Honda',
            'model' => 'Accord',
            'year' => 2021,
            'price_kobo' => 22000000,
            'sale_status' => 'Available',
        ]);
        VehicleSale::create([
            'stock_number' => 'DCC-STK-CAMRY-02',
            'make' => 'Toyota',
            'model' => 'Camry',
            'year' => 2020,
            'price_kobo' => 18000000,
            'sale_status' => 'Sold',
        ]);

        $this->get(route('public.cars', ['q' => 'camry']))
            ->assertOk()
            ->assertSee('<html lang="en" data-theme="light">', false)
            ->assertSee('id="theme-toggle"', false)
            ->assertSee('aria-label="Dark mode"', false)
            ->assertSee('<span id="theme-toggle-label">Dark mode</span>', false)
            ->assertSeeInOrder(['id="theme-toggle"', '<header class="sticky top-12'], false)
            ->assertSee('sticky top-0 z-50 bg-[#1E3A8A] text-white text-[12px] font-semibold tracking-wide', false)
            ->assertSee('Service Now, Pay Later — 60% today, 40% over 12 months')
            ->assertSee('bg-[#1E3A8A] text-white px-3 py-1 rounded-full', false)
            ->assertSee('Search available cars')
            ->assertSee('value="camry"', false)
            ->assertSee(route('public.car-show', $camry), false)
            ->assertDontSee($camry->stock_number)
            ->assertSee('Clear')
            ->assertDontSee('DCC-STK-ACCORD-01')
            ->assertDontSee('DCC-STK-CAMRY-02');
    }

    public function test_car_details_page_links_to_the_selected_financing_application(): void
    {
        $car = VehicleSale::create([
            'stock_number' => 'DCC-STK-DETAIL-01',
            'make' => 'Toyota',
            'model' => 'Camry',
            'year' => 2022,
            'price_kobo' => 25000000,
            'sale_status' => 'Available',
        ]);

        $this->get(route('public.car-show', $car))
            ->assertOk()
            ->assertSee('Car Financing')
            ->assertSee(route('public.car-loan', ['car' => 1]).'#apply', false)
            ->assertSeeInOrder([$car->display_images[0], 'Car Details', 'Description', '✓ Inspected', 'Enquire About This Car'], false)
            ->assertSee('class="block w-full h-auto object-contain" style="max-height: 75vh"', false)
            ->assertSee(route('public.contact', ['car' => $car->id]), false);
    }

    public function test_car_detail_uses_public_images_path_for_bundled_car_photos(): void
    {
        $car = VehicleSale::create([
            'stock_number' => 'DCC-STK-IMAGE-01',
            'make' => 'Toyota',
            'model' => 'Corolla',
            'year' => 2018,
            'price_kobo' => 850000000,
            'image_path' => 'images/car-red.jpg',
            'sale_status' => 'Available',
        ]);

        $this->get(route('public.car-show', $car))
            ->assertOk()
            ->assertSee(asset('images/car-red.jpg'), false)
            ->assertDontSee(asset('storage/images/car-red.jpg'), false);
    }

    public function test_public_car_details_do_not_show_internal_stock_number(): void
    {
        $car = VehicleSale::create([
            'stock_number' => 'DCC-STK-PRIVATE-01',
            'make' => 'Toyota',
            'model' => 'Corolla',
            'year' => 2018,
            'price_kobo' => 850000000,
            'sale_status' => 'Available',
        ]);

        $this->get(route('public.car-show', $car))
            ->assertOk()
            ->assertDontSee($car->stock_number)
            ->assertDontSee('Stock Number');
    }

    public function test_car_enquiry_shows_and_records_the_selected_vehicle(): void
    {
        $car = VehicleSale::create([
            'stock_number' => 'DCC-STK-CONTACT-01',
            'make' => 'Toyota',
            'model' => 'Corolla',
            'year' => 2018,
            'price_kobo' => 850000000,
            'image_path' => 'images/car-red.jpg',
            'sale_status' => 'Available',
        ]);
        $contactUrl = route('public.contact', ['car' => $car->id]);

        $this->get($contactUrl)
            ->assertOk()
            ->assertSee('Enquiring about Toyota Corolla 2018')
            ->assertSee(asset('images/car-red.jpg'), false)
            ->assertSee('name="vehicle_sale_id" value="'.$car->id.'"', false);

        $this->from($contactUrl)
            ->post(route('public.contact-store'), [
                'name' => 'Alex Customer',
                'phone' => '08012345678',
                'message' => 'I want to know more about this car.',
                'vehicle_sale_id' => $car->id,
            ])
            ->assertRedirect($contactUrl)
            ->assertSessionHas('success');

        $enquiry = Setting::where('label', 'Website enquiry')->latest('id')->firstOrFail();
        $enquiryData = json_decode($enquiry->value, true);
        $this->assertSame($car->id, $enquiryData['vehicle']['id']);
        $this->assertSame('Toyota Corolla 2018', $enquiryData['vehicle']['name']);
        $this->assertSame(asset('images/car-red.jpg'), $enquiryData['vehicle']['image']);
        $this->assertSame(route('public.car-show', $car), $enquiryData['vehicle']['url']);

        $owner = User::factory()->create(['role' => 'owner']);
        $this->actingAs($owner)
            ->get(route('admin.settings'))
            ->assertOk()
            ->assertSee('Website enquiries')
            ->assertSee('Alex Customer')
            ->assertSee('Enquiring about Toyota Corolla 2018')
            ->assertSee(asset('images/car-red.jpg'), false);
    }
}
