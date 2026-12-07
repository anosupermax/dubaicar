<?php

namespace Tests\Feature;

use App\Models\KycVerification;
use App\Models\LoanApplication;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class KycVerificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_owner_can_run_and_review_encrypted_bvn_and_nin_checks(): void
    {
        $photoPng = 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+jf5sAAAAASUVORK5CYII=';
        config([
            'services.lumiid.app_id' => 'test-app-id',
            'services.lumiid.secret_key' => 'test-secret-key',
        ]);
        Http::fake([
            'https://api.lumiid.com/v1/ng/bvn-basic/' => Http::response([
                'success' => true,
                'code' => 'BVN_VERIFIED',
                'message' => 'BVN verification successful',
                'summary' => ['verified' => true],
                'data' => [
                    'bvn' => '12345678901',
                    'firstname' => 'Ada',
                    'lastname' => 'Okafor',
                    'phone' => '08000000000',
                    'photo' => 'data:image/png;base64,'.$photoPng,
                ],
                'meta' => ['request_id' => 'req-bvn-test'],
            ]),
            'https://api.lumiid.com/v1/ng/nin-basic/' => Http::response([
                'success' => true,
                'code' => 'NIN_VERIFIED',
                'message' => 'NIN verification successful',
                'summary' => ['verified' => true],
                'data' => [
                    'nin' => '10987654321',
                    'firstname' => 'Ada',
                    'lastname' => 'Okafor',
                    'birthdate' => '01-01-1990',
                    'photo' => $photoPng,
                ],
                'meta' => ['request_id' => 'req-nin-test'],
            ]),
        ]);

        $owner = User::factory()->create(['role' => 'owner']);
        $this->actingAs($owner)
            ->get(route('admin.kyc.index'))
            ->assertOk()
            ->assertSee('KYC — BVN & NIN Verification')
            ->assertSee('Verify BVN and NIN')
            ->assertSee('KYC');

        $this->actingAs($owner)
            ->post(route('admin.kyc.verify'), [
                'bvn' => '12345678901',
                'nin' => '10987654321',
                'consent' => '1',
            ])
            ->assertRedirect(route('admin.kyc.show', 1));

        $verification = KycVerification::firstOrFail();
        $this->assertSame('12345678901', $verification->bvn);
        $this->assertSame('10987654321', $verification->nin);
        $this->assertTrue($verification->bvn_verified);
        $this->assertTrue($verification->nin_verified);
        $this->assertSame('data:image/png;base64,'.$photoPng, $verification->bvn_response['body']['data']['photo']);
        $this->assertNotNull($verification->consented_at);

        $stored = DB::table('kyc_verifications')->where('id', $verification->id)->first();
        $this->assertNotSame('12345678901', $stored->bvn);
        $this->assertNotSame('10987654321', $stored->nin);
        $this->assertStringNotContainsString($photoPng, $stored->bvn_response);

        Http::assertSent(fn ($request) => str_ends_with($request->url(), '/ng/bvn-basic/')
            && $request->data()['id_number'] === '12345678901'
            && $request->hasHeader('Authorization', 'Bearer test-secret-key')
            && $request->hasHeader('X-App-ID', 'test-app-id'));
        Http::assertSent(fn ($request) => str_ends_with($request->url(), '/ng/nin-basic/')
            && $request->data()['nin'] === '10987654321');
        Http::assertSentCount(2);

        $this->actingAs($owner)
            ->get(route('admin.kyc.show', $verification))
            ->assertOk()
            ->assertSee('BVN result')
            ->assertSee('NIN result')
            ->assertSee('Ada')
            ->assertSee('req-bvn-test')
            ->assertSee('*******8901')
            ->assertSee('*******4321')
            ->assertSee(route('admin.kyc.photo', [$verification, 'bvn']))
            ->assertSee(route('admin.kyc.photo', [$verification, 'nin']))
            ->assertDontSee('12345678901')
            ->assertDontSee('10987654321')
            ->assertDontSee($photoPng);

        $bvnPhotoResponse = $this->actingAs($owner)
            ->get(route('admin.kyc.photo', [$verification, 'bvn']));
        $bvnPhotoResponse->assertOk()
            ->assertHeader('Content-Type', 'image/png');
        $this->assertStringContainsString('private', $bvnPhotoResponse->headers->get('Cache-Control'));
        $this->assertStringContainsString('no-store', $bvnPhotoResponse->headers->get('Cache-Control'));
        $this->assertSame(base64_decode($photoPng, true), $bvnPhotoResponse->getContent());

        $ninPhotoResponse = $this->actingAs($owner)
            ->get(route('admin.kyc.photo', [$verification, 'nin']));
        $ninPhotoResponse->assertOk()
            ->assertHeader('Content-Type', 'image/png');
        $this->assertSame(base64_decode($photoPng, true), $ninPhotoResponse->getContent());

        $staff = User::factory()->create(['role' => 'technician']);
        $this->actingAs($staff)
            ->get(route('admin.kyc.photo', [$verification, 'bvn']))
            ->assertForbidden();
    }

    public function test_kyc_is_owner_only_and_requires_config_and_consent_without_flashing_identifiers(): void
    {
        $owner = User::factory()->create(['role' => 'owner']);
        $staff = User::factory()->create(['role' => 'technician']);

        config([
            'services.lumiid.app_id' => null,
            'services.lumiid.secret_key' => null,
        ]);
        $this->actingAs($owner)
            ->get(route('admin.kyc.index'))
            ->assertOk()
            ->assertSee('LumiID is not configured');

        $this->actingAs($staff)
            ->get(route('admin.kyc.index'))
            ->assertForbidden();

        $this->actingAs($owner)
            ->post(route('admin.kyc.verify'), [
                'bvn' => '12345678901',
                'nin' => '10987654321',
            ])
            ->assertSessionHasErrors('lumiid');
        $this->assertSame([], session('_old_input', []));
        Http::assertNothingSent();

        config([
            'services.lumiid.app_id' => 'test-app-id',
            'services.lumiid.secret_key' => 'test-secret-key',
        ]);
        $this->actingAs($owner)
            ->post(route('admin.kyc.verify'), [
                'bvn' => '12345678901',
                'nin' => '10987654321',
            ])
            ->assertSessionHasErrors('consent');
        $this->assertArrayNotHasKey('bvn', session('_old_input', []));
        $this->assertArrayNotHasKey('nin', session('_old_input', []));
        Http::assertNothingSent();
        $this->assertDatabaseCount('kyc_verifications', 0);
    }

    public function test_expired_kyc_records_are_pruned(): void
    {
        KycVerification::create([
            'bvn' => '12345678901',
            'nin' => '10987654321',
            'bvn_response' => ['body' => []],
            'nin_response' => ['body' => []],
            'bvn_verified' => false,
            'nin_verified' => false,
            'consented_at' => now()->subDays(366),
            'checked_at' => now()->subDays(366),
        ]);

        $this->artisan('model:prune', ['--model' => [KycVerification::class]])
            ->assertExitCode(0);

        $this->assertDatabaseCount('kyc_verifications', 0);
    }

    public function test_owner_can_review_a_preliminary_credit_assessment_for_a_matching_application(): void
    {
        $owner = User::factory()->create(['role' => 'owner']);
        $application = LoanApplication::create([
            'reference' => 'DCC-LN-SCORE-0001',
            'applicant_type' => 'Salary Earner',
            'full_name' => 'Jane Doe',
            'phone' => '08012345678',
            'email' => 'jane@example.com',
            'nin' => '10987654321',
            'bvn' => '12345678901',
            'net_monthly_income' => '450000.00',
            'car_interest' => 'Toyota Camry 2018',
            'loan_car_price_kobo' => 1200000000,
            'passport_photo_path' => 'loan-applications/passport.jpg',
            'id_document_path' => 'loan-applications/id.jpg',
            'utility_bill_path' => 'loan-applications/utility.pdf',
            'bank_statement_path' => 'loan-applications/statement.pdf',
            'employment_letter_path' => 'loan-applications/offer-letter.pdf',
            'office_id_card_path' => 'loan-applications/office-id.jpg',
            'pay_slip_path' => 'loan-applications/payslip.pdf',
        ]);
        $verification = KycVerification::create([
            'created_by' => $owner->id,
            'loan_application_id' => $application->id,
            'bvn' => '12345678901',
            'nin' => '10987654321',
            'bvn_response' => ['body' => []],
            'nin_response' => ['body' => []],
            'bvn_verified' => true,
            'nin_verified' => false,
            'consented_at' => now(),
            'checked_at' => now(),
        ]);

        $this->actingAs($owner)
            ->get(route('admin.kyc.index'))
            ->assertOk()
            ->assertSee(route('admin.kyc.credit-score', $verification));

        $this->actingAs($owner)
            ->get(route('admin.kyc.credit-score', $verification))
            ->assertOk()
            ->assertSee('Preliminary affordability score')
            ->assertSee('58')
            ->assertSee('42.1%')
            ->assertSee('Manual review required')
            ->assertSee('Verified')
            ->assertSee('Not verified')
            ->assertSee('6 / 6')
            ->assertDontSee('does not approve or decline the loan');

        $technician = User::factory()->create(['role' => 'technician']);
        $this->actingAs($technician)
            ->get(route('admin.kyc.credit-score', $verification))
            ->assertForbidden();
    }

    public function test_verification_from_loan_application_is_linked_and_identifiers_must_match(): void
    {
        config([
            'services.lumiid.app_id' => 'test-app-id',
            'services.lumiid.secret_key' => 'test-secret-key',
        ]);
        Http::fake([
            'https://api.lumiid.com/v1/ng/bvn-basic/' => Http::response([
                'success' => true,
                'summary' => ['verified' => true],
                'data' => [],
            ]),
            'https://api.lumiid.com/v1/ng/nin-basic/' => Http::response([
                'success' => true,
                'summary' => ['verified' => true],
                'data' => [],
            ]),
        ]);
        $owner = User::factory()->create(['role' => 'owner']);
        $application = LoanApplication::create([
            'reference' => 'DCC-LN-LINK-0001',
            'applicant_type' => 'Salary Earner',
            'full_name' => 'Jane Doe',
            'phone' => '08012345678',
            'email' => 'jane@example.com',
            'nin' => '10987654321',
            'bvn' => '12345678901',
            'net_monthly_income' => '450000.00',
            'car_interest' => 'Toyota Camry 2018',
            'loan_car_price_kobo' => 1200000000,
        ]);

        $this->actingAs($owner)
            ->post(route('admin.kyc.verify'), [
                'loan_application_id' => $application->id,
                'bvn' => '11111111111',
                'nin' => '10987654321',
                'consent' => '1',
            ])
            ->assertSessionHasErrors('loan_application_id');
        Http::assertNothingSent();
        $this->assertDatabaseCount('kyc_verifications', 0);

        $this->actingAs($owner)
            ->post(route('admin.kyc.verify'), [
                'loan_application_id' => $application->id,
                'bvn' => '12345678901',
                'nin' => '10987654321',
                'consent' => '1',
            ])
            ->assertRedirect(route('admin.kyc.show', 1));

        $verification = KycVerification::firstOrFail();
        $this->assertSame($application->id, $verification->loan_application_id);
        $this->assertSame($application->id, $verification->loanApplication->id);
        Http::assertSentCount(2);
    }

    public function test_legacy_kyc_check_matches_only_a_unique_application_with_both_identifiers(): void
    {
        $owner = User::factory()->create(['role' => 'owner']);
        $application = LoanApplication::create([
            'reference' => 'DCC-LN-LEGACY-0001',
            'applicant_type' => 'Business Owner',
            'full_name' => 'Sam Applicant',
            'phone' => '08012345678',
            'email' => 'sam@example.com',
            'nin' => '10987654321',
            'bvn' => '12345678901',
            'net_monthly_income' => '500000.00',
            'car_interest' => 'Lexus RX',
            'loan_car_price_kobo' => 1000000000,
        ]);
        $verification = KycVerification::create([
            'created_by' => $owner->id,
            'bvn' => '12345678901',
            'nin' => '10987654321',
            'bvn_response' => ['body' => []],
            'nin_response' => ['body' => []],
            'bvn_verified' => true,
            'nin_verified' => true,
            'consented_at' => now(),
            'checked_at' => now(),
        ]);

        $this->actingAs($owner)
            ->get(route('admin.kyc.index'))
            ->assertOk()
            ->assertSee(route('admin.kyc.credit-score', $verification));

        LoanApplication::create([
            'reference' => 'DCC-LN-LEGACY-0002',
            'applicant_type' => 'Business Owner',
            'full_name' => 'Duplicate Applicant',
            'phone' => '08000000000',
            'email' => 'duplicate@example.com',
            'nin' => $application->nin,
            'bvn' => $application->bvn,
            'net_monthly_income' => '500000.00',
            'car_interest' => 'Lexus RX',
            'loan_car_price_kobo' => 1000000000,
        ]);

        $this->actingAs($owner)
            ->get(route('admin.kyc.index'))
            ->assertOk()
            ->assertDontSee(route('admin.kyc.credit-score', $verification));
        $this->actingAs($owner)
            ->get(route('admin.kyc.credit-score', $verification))
            ->assertNotFound();
    }
}
