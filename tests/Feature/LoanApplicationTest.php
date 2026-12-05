<?php

namespace Tests\Feature;

use App\Models\LoanApplication;
use App\Models\LoanCar;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class LoanApplicationTest extends TestCase
{
    use RefreshDatabase;

    private function payload(): array
    {
        return [
            'applicant_type' => 'Salary Earner',
            'full_name' => 'Jane Doe',
            'phone' => '08012345678',
            'email' => 'jane@example.com',
            'dob' => '1990-01-01',
            'marital_status' => 'Single',
            'nin' => '12345678901',
            'bvn' => '09876543210',
            'home_address' => '12 Apo Resettlement, Abuja',
            'office_address' => 'Plot 5 Central Business District, Abuja',
            'employer_name' => 'Acme Ltd',
            'job_title' => 'Accountant',
            'net_monthly_income' => '450000',
            'next_of_kin_name' => 'John Doe',
            'next_of_kin_phone' => '08098765432',
            'next_of_kin_email' => 'john@example.com',
            'next_of_kin_relationship' => 'Brother',
            'next_of_kin_address' => 'Lagos',
            'consent' => '1',
        ];
    }

    private function loanCar(array $attributes = []): LoanCar
    {
        return LoanCar::create(array_merge([
            'make' => 'Toyota',
            'model' => 'Camry',
            'year' => 2018,
            'price_kobo' => 1200000000,
            'image_path' => 'loan-cars/camry.jpg',
            'is_active' => true,
        ], $attributes));
    }

    public function test_public_car_loan_page_loads(): void
    {
        $this->get('/car-loan')
            ->assertOk()
            ->assertSee('PAY 40% AND DRIVE YOUR CAR NOW')
            ->assertSee('Cars available for financing')
            ->assertDontSee('OFFICIAL MASTER LIST OF CARS WE SELL')
            ->assertDontSee('Start your financing profile.');
    }

    public function test_demo_car_loan_listings_use_bundled_photos(): void
    {
        $this->loanCar(['make' => 'BMW', 'model' => 'M5', 'image_path' => 'loan-cars/demo-bmw-m5.jpg']);
        $this->loanCar(['make' => 'BMW', 'model' => '4 Series Coupe', 'image_path' => 'loan-cars/demo-bmw-4-series.jpg']);
        $this->loanCar(['make' => 'Ford', 'model' => 'Mustang GT', 'image_path' => 'loan-cars/demo-ford-mustang.jpg']);
        $this->loanCar(['make' => 'Porsche', 'model' => 'Panamera', 'image_path' => 'loan-cars/demo-porsche-panamera.jpg']);

        $response = $this->get('/car-loan')->assertOk();

        foreach (['images/car-bmw.jpg', 'images/car-mustang.jpg', 'images/car-porsche.jpg'] as $image) {
            $response->assertSee(asset($image), false);
        }
    }

    public function test_customer_can_submit_loan_application(): void
    {
        Storage::fake('private');
        $car = $this->loanCar();

        $response = $this->post('/car-loan/apply', array_merge($this->payload(), [
            'loan_car_id' => $car->id,
            'passport_photo' => UploadedFile::fake()->image('photo.jpg'),
            'id_document' => UploadedFile::fake()->image('nin.jpg'),
            'utility_bill' => UploadedFile::fake()->create('bill.pdf', 100, 'application/pdf'),
            'bank_statement' => UploadedFile::fake()->create('statement.pdf', 100, 'application/pdf'),
            'pay_slip' => UploadedFile::fake()->create('payslip.pdf', 100, 'application/pdf'),
        ]));

        $response->assertRedirect(route('public.car-loan', ['car' => $car->id]) . '#apply');
        $response->assertSessionHas('success');

        $application = LoanApplication::firstOrFail();
        $this->assertSame('Jane Doe', $application->full_name);
        $this->assertSame($car->id, $application->loan_car_id);
        $this->assertSame($car->price_kobo, $application->loan_car_price_kobo);
        $this->assertSame('Toyota Camry 2018', $application->car_interest);
        $this->assertSame('New', $application->status);
        $this->assertNotNull($application->reference);
        $this->assertNotNull($application->passport_photo_path);
        $this->assertNotNull($application->bank_statement_path);
        $this->assertNull($application->cac_documents_path);
        Storage::disk('private')->assertExists($application->passport_photo_path);
        Storage::disk('private')->assertExists($application->bank_statement_path);
    }

    public function test_application_requires_mandatory_documents(): void
    {
        $car = $this->loanCar();
        $this->post('/car-loan/apply', array_merge($this->payload(), ['loan_car_id' => $car->id]))
            ->assertSessionHasErrors(['passport_photo', 'id_document', 'utility_bill', 'bank_statement', 'pay_slip']);

        $this->assertDatabaseCount('loan_applications', 0);
    }

    public function test_business_owner_must_provide_cac_documents(): void
    {
        Storage::fake('private');
        $car = $this->loanCar();
        $payload = array_merge($this->payload(), [
            'loan_car_id' => $car->id,
            'applicant_type' => 'Business Owner',
            'passport_photo' => UploadedFile::fake()->image('photo.jpg'),
            'id_document' => UploadedFile::fake()->image('nin.jpg'),
            'utility_bill' => UploadedFile::fake()->create('bill.pdf', 100, 'application/pdf'),
            'bank_statement' => UploadedFile::fake()->create('statement.pdf', 100, 'application/pdf'),
        ]);

        $this->post('/car-loan/apply', $payload)
            ->assertSessionHasErrors('cac_documents');
        $this->assertDatabaseCount('loan_applications', 0);
    }

    public function test_customer_cannot_apply_for_a_hidden_loan_car(): void
    {
        $car = $this->loanCar(['is_active' => false]);

        $this->post('/car-loan/apply', array_merge($this->payload(), [
            'loan_car_id' => $car->id,
        ]))->assertSessionHasErrors('loan_car_id');

        $this->assertDatabaseCount('loan_applications', 0);
    }

    public function test_car_loan_page_lists_active_cars_before_profile_selection(): void
    {
        $car = $this->loanCar();
        $this->loanCar(['make' => 'Honda', 'model' => 'Accord', 'is_active' => false]);

        $this->get('/car-loan')
            ->assertOk()
            ->assertSee('Toyota Camry 2018')
            ->assertDontSee('Honda Accord');

        $this->get('/car-loan?car=' . $car->id)
            ->assertOk()
            ->assertSee('Start your financing profile.')
            ->assertSee('Toyota Camry 2018');
    }

    public function test_owner_can_manage_car_loan_listings_and_users_cannot(): void
    {
        Storage::fake('public');
        $owner = User::factory()->create(['role' => 'owner']);
        $salesOfficer = User::factory()->create(['role' => 'sales_officer']);

        $this->actingAs($owner)->get('/admin/car-loans')->assertOk();
        $this->actingAs($owner)->get('/admin/car-loans/create')->assertOk();
        $this->actingAs($salesOfficer)->get('/admin/car-loans')->assertForbidden();

        $this->actingAs($owner)->post('/admin/car-loans', [
            'make' => 'Lexus',
            'model' => 'RX 350',
            'year' => 2020,
            'price' => '25000000',
            'is_active' => '1',
            'photo' => UploadedFile::fake()->image('rx.jpg'),
        ])->assertRedirect('/admin/car-loans');

        $car = LoanCar::firstOrFail();
        $this->assertSame(2500000000, $car->price_kobo);
        Storage::disk('public')->assertExists($car->image_path);
        $this->actingAs($owner)->get('/admin/car-loans')->assertSee('Additional Payment');
        $this->actingAs($owner)->get('/admin/car-loans/' . $car->id . '/edit')->assertOk();

        $this->actingAs($owner)->get('/admin/car-loans/' . $car->id . '/additional-payments')
            ->assertOk()
            ->assertSee('Annual maintenance cost')
            ->assertSee('Credit life insurance')
            ->assertSee('Total additional payments');
        $payments = [
            'annual_maintenance_cost' => '344424',
            'vehicle_registration' => '152500',
            'insurance_fees' => '302500',
            'service_charge' => '228250',
            'spare_key' => '0',
            'tracker' => '230000',
            'credit_life_insurance' => '54708',
            'logbook_transfer' => '0',
            'warranty' => '0',
        ];
        $this->actingAs($owner)->put('/admin/car-loans/' . $car->id . '/additional-payments', [
            'categories' => $payments,
            'custom_payments' => [
                ['name' => 'Delivery fee', 'amount' => '50000'],
            ],
        ])->assertRedirect('/admin/car-loans/' . $car->id . '/additional-payments');
        $savedPayments = $car->fresh()->additional_payments;
        $this->assertCount(10, $savedPayments);
        $this->assertSame('Delivery fee', $savedPayments[9]['name']);
        $this->assertSame(5000000, $savedPayments[9]['amount_kobo']);
        $this->actingAs($owner)->get('/car-loan?car=' . $car->id)
            ->assertOk()
            ->assertDontSee('Annual maintenance cost')
            ->assertDontSee('Delivery fee');

        $this->actingAs($owner)->put('/admin/car-loans/' . $car->id, [
            'make' => 'Lexus',
            'model' => 'RX 350',
            'year' => 2021,
            'price' => '26000000',
            'is_active' => '0',
        ])->assertRedirect('/admin/car-loans');
        $this->assertFalse($car->fresh()->is_active);

        $this->actingAs($owner)->delete('/admin/car-loans/' . $car->id)->assertRedirect('/admin/car-loans');
        $this->assertDatabaseMissing('loan_cars', ['id' => $car->id]);
    }

    public function test_owner_can_clear_all_loan_cars_while_preserving_applications(): void
    {
        Storage::fake('public');
        $owner = User::factory()->create(['role' => 'owner']);
        $salesOfficer = User::factory()->create(['role' => 'sales_officer']);
        $car = $this->loanCar(['image_path' => 'loan-cars/camry.jpg']);
        Storage::disk('public')->put($car->image_path, 'photo');
        $application = LoanApplication::create(array_merge($this->payload(), [
            'reference' => 'DCC-LN-CLEAR-0001',
            'car_interest' => 'Toyota Camry 2018',
            'loan_car_id' => $car->id,
            'loan_car_price_kobo' => $car->price_kobo,
        ]));

        $this->actingAs($salesOfficer)->delete('/admin/car-loans')->assertForbidden();

        $this->actingAs($owner)->delete('/admin/car-loans')
            ->assertRedirect('/admin/car-loans')
            ->assertSessionHas('success', '1 loan car listing(s) deleted. Existing applications were preserved.');

        $this->assertDatabaseCount('loan_cars', 0);
        $this->assertSame('Toyota Camry 2018', $application->fresh()->car_interest);
        $this->assertNull($application->fresh()->loan_car_id);
        $this->assertSame($car->price_kobo, $application->fresh()->loan_car_price_kobo);
        Storage::disk('public')->assertMissing('loan-cars/camry.jpg');
    }

    public function test_owner_can_view_loan_applications(): void
    {
        $owner = User::factory()->create(['role' => 'owner']);
        $application = LoanApplication::create(array_merge($this->payload(), [
            'reference' => 'DCC-LN-TEST-0001',
            'car_interest' => 'Toyota Camry 2018',
        ]));

        $this->actingAs($owner)->get('/loan-applications')
            ->assertOk()
            ->assertSee('Jane Doe');

        $this->actingAs($owner)->get('/loan-applications/' . $application->id)
            ->assertOk()
            ->assertSee($application->reference)
            ->assertSee('Continue with KYC')
            ->assertSee(route('admin.kyc.from-loan-application', $application));

        config([
            'services.lumiid.app_id' => 'test-app-id',
            'services.lumiid.secret_key' => 'test-secret-key',
        ]);
        Http::fake();
        $this->actingAs($owner)
            ->get(route('admin.kyc.from-loan-application', $application))
            ->assertOk()
            ->assertSee('value="09876543210"', false)
            ->assertSee('value="12345678901"', false)
            ->assertSee('general consent does not replace the applicant’s authorization');
        Http::assertNothingSent();

        $this->actingAs($owner)->post('/loan-applications/' . $application->id . '/status', [
            'status' => 'KYC In Progress',
            'admin_notes' => 'Documents received.',
        ])->assertRedirect();

        $this->assertSame('KYC In Progress', $application->fresh()->status);
    }

    public function test_only_owner_can_load_loan_application_identifiers_into_kyc(): void
    {
        $accountant = User::factory()->create(['role' => 'accountant']);
        $application = LoanApplication::create(array_merge($this->payload(), [
            'reference' => 'DCC-LN-KYC-0001',
            'car_interest' => 'Toyota Camry 2018',
        ]));

        $this->actingAs($accountant)
            ->get(route('admin.kyc.from-loan-application', $application))
            ->assertForbidden();

        $this->actingAs($accountant)
            ->get(route('loan-applications.show', $application))
            ->assertOk()
            ->assertDontSee('Continue with KYC');
    }

    public function test_technician_cannot_view_loan_applications(): void
    {
        $tech = User::factory()->create(['role' => 'technician']);

        $this->actingAs($tech)->get('/loan-applications')->assertForbidden();
    }
}
