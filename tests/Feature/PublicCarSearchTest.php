<?php

namespace Tests\Feature;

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
            ->assertSee(route('public.car-loan', ['car' => 1]).'#apply', false);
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
}
