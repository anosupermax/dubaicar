<?php

namespace Tests\Feature;

use App\Mail\InspectionReportMail;
use App\Models\InspectionReport;
use App\Models\User;
use App\Services\InspectionReportPdf;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class InspectionReportTest extends TestCase
{
    use RefreshDatabase;

    private function payload(): array
    {
        $checklist = [];
        foreach (InspectionReport::CHECKLIST_SECTIONS as $section => $definition) {
            foreach ($definition['items'] as $key => $label) {
                $checklist[$section][$key] = ['status' => 'pass', 'notes' => ''];
            }
        }

        return [
            'inspection_date' => '2026-11-30T12:23',
            'customer_name' => 'Jane Doe',
            'customer_phone' => '08012345678',
            'vehicle_make' => 'Toyota',
            'vehicle_model' => 'Corolla',
            'vehicle_trim' => 'Base 4dr Sedan',
            'vehicle_year' => '2010',
            'vin' => 'JTDBU4EE9AC434135',
            'plate_number' => 'ABC-123',
            'mileage' => '288614 KM',
            'transmission' => 'Automatic',
            'vehicle_condition' => 'Foreign',
            'powertrain' => 'Petrol',
            'quality_rating' => '4',
            'quality_label' => 'Conditional',
            'recommendation' => 'Pass - Repairs Recommended',
            'cover_photo' => UploadedFile::fake()->image('cover.jpg'),
            'vehicle_history' => array_fill_keys(array_keys(InspectionReport::HISTORY_ITEMS), 'no'),
            'checklist' => $checklist,
            'obd_report_url' => 'https://example.com/scan-report',
            'key_issues' => 'Rust on left frame. Suspension requires follow-up.',
            'key_issue_photos' => [UploadedFile::fake()->image('rust.jpg')],
            'key_issue_photo_captions' => ['Rust corrosion on the left frame.'],
            'accessories' => array_fill_keys(array_keys(InspectionReport::ACCESSORY_ITEMS), 'present'),
            'fluid_levels' => array_fill_keys(array_keys(InspectionReport::FLUID_ITEMS), 'okay'),
            'photos' => [UploadedFile::fake()->image('vehicle.jpg')],
            'photo_captions' => ['Front view and rust on left frame.'],
            'inspector_name' => 'Alex Inspector',
            'inspector_signature' => 'Alex Inspector',
            'customer_acceptance_name' => 'Jane Doe',
            'customer_signature' => 'Jane Doe',
            'customer_accepted' => '1',
            'inspector_declaration' => '1',
            'independence_confirmed' => '1',
            'accuracy_confirmed' => '1',
        ];
    }

    public function test_owner_can_file_and_view_an_inspection_report(): void
    {
        Storage::fake('private');
        $owner = User::factory()->create(['role' => 'owner']);

        $this->actingAs($owner)
            ->get(route('admin.inspection-reports.create'))
            ->assertOk()
            ->assertSee('New Pre-Purchase Inspection Report')
            ->assertSee('Inspection Report')
            ->assertSee('Main vehicle photo')
            ->assertSee('Key issue photos')
            ->assertSee('Drag and drop photos here')
            ->assertSee('inspection-photo-previews')
            ->assertSee('role="radiogroup"', false)
            ->assertSee('5 out of 5 stars', false);

        $this->actingAs($owner)
            ->post(route('admin.inspection-reports.store'), $this->payload())
            ->assertRedirect();

        $report = InspectionReport::firstOrFail();
        $this->assertSame('Jane Doe', $report->customer_name);
        $this->assertSame('Jane Doe', $report->customer_signature);
        $this->assertSame('Conditional', $report->quality_label);
        $this->assertSame('Front view and rust on left frame.', $report->photos[0]['caption']);
        $this->assertSame('Rust corrosion on the left frame.', $report->key_issue_photos[0]['caption']);
        $this->assertNotEmpty($report->cover_photo_path);
        Storage::disk('private')->assertExists($report->cover_photo_path);
        Storage::disk('private')->assertExists($report->photos[0]['path']);
        Storage::disk('private')->assertExists($report->key_issue_photos[0]['path']);

        $this->actingAs($owner)
            ->get(route('admin.inspection-reports.show', $report))
            ->assertOk()
            ->assertSee($report->reference)
            ->assertSee(route('admin.inspection-reports.edit', $report))
            ->assertSee('Share on WhatsApp')
            ->assertSee(route('admin.inspection-reports.destroy', $report))
            ->assertSee('Inspection Summary')
            ->assertSee(route('admin.inspection-reports.cover-photo', $report))
            ->assertSee('Issue photos and matching write-ups')
            ->assertSee('Rust corrosion on the left frame.')
            ->assertSee('Independence declaration')
            ->assertSee('Rust on left frame.')
            ->assertSee('Front view and rust on left frame.')
            ->assertSee('Page 5 of 7')
            ->assertSee('VEHICLE ACCEPTANCE DECLARATION')
            ->assertSee('PART A: VEHICLE ACCEPTANCE DECLARATION')
            ->assertSee('PART B: OFFICIAL DISCLAIMER')
            ->assertSee('Official Document for')
            ->assertSee('Page 6 of 7')
            ->assertSee('PART C: MANDATORY OFFICIAL POLICIES')
            ->assertSee('PART D: CUSTOMER ACCEPTANCE')
            ->assertSee('Customer Signature / Thumbprint:')
            ->assertSee('For: DUBAI CAR CLINIC LIMITED -')
            ->assertSee('http://www.dubaicarclinic.com')
            ->assertDontSee('Interactive report')
            ->assertSee('09028002258')
            ->assertSee('Page 7 of 7');

        $this->actingAs($owner)
            ->get(route('admin.inspection-reports.photo', [$report, 0]))
            ->assertOk();

        $this->actingAs($owner)
            ->get(route('admin.inspection-reports.cover-photo', $report))
            ->assertOk();

        $this->actingAs($owner)
            ->get(route('admin.inspection-reports.key-issue-photo', [$report, 0]))
            ->assertOk();

        $shareUrl = URL::temporarySignedRoute(
            'shared.inspection-reports.pdf',
            now()->addDays(7),
            ['inspectionReport' => $report->id],
        );
        $this->get($shareUrl)
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');

        $expiredShareUrl = URL::temporarySignedRoute(
            'shared.inspection-reports.pdf',
            now()->subMinute(),
            ['inspectionReport' => $report->id],
        );
        $this->get($expiredShareUrl)->assertForbidden();
    }

    public function test_owner_can_send_a_pdf_copy_to_multiple_addresses(): void
    {
        Storage::fake('private');
        Mail::fake();
        config([
            'mail.default' => 'smtp',
            'mail.from.address' => 'reports@dubaicarclinic.com',
        ]);
        $owner = User::factory()->create(['role' => 'owner']);

        $this->actingAs($owner)->post(route('admin.inspection-reports.store'), $this->payload())->assertRedirect();
        $report = InspectionReport::firstOrFail();

        $this->actingAs($owner)
            ->get(route('admin.inspection-reports.index'))
            ->assertOk()
            ->assertSee(route('admin.inspection-reports.send-form', $report));

        $this->actingAs($owner)
            ->get(route('admin.inspection-reports.send-form', $report))
            ->assertOk()
            ->assertSee('Recipient email addresses')
            ->assertSee('Add email')
            ->assertSee('Send PDF report');

        $this->actingAs($owner)
            ->post(route('admin.inspection-reports.send', $report), [
                'emails' => ['buyer@example.com', 'bank@example.com'],
            ])
            ->assertRedirect(route('admin.inspection-reports.show', $report))
            ->assertSessionHas('success');

        Mail::assertSentCount(1);
        $mail = Mail::sent(InspectionReportMail::class)->first();
        $this->assertNotNull($mail);
        $this->assertTrue($mail->inspectionReport->is($report));
        $this->assertTrue($mail->hasTo($owner->email));
        $this->assertTrue($mail->hasBcc('buyer@example.com'));
        $this->assertTrue($mail->hasBcc('bank@example.com'));
        $attachments = $mail->attachments();
        $this->assertCount(1, $attachments);
        $this->assertSame($report->reference.'.pdf', $attachments[0]->as);
        $this->assertSame('application/pdf', $attachments[0]->mime);

        $pdfBytes = app(InspectionReportPdf::class)->render($report);
        $this->assertStringStartsWith('%PDF-', $pdfBytes);
        $this->assertStringContainsString('/Subtype /Image', $pdfBytes);
        preg_match('/\/Type\s*\/Pages\b.*?\/Count\s+(\d+)/s', $pdfBytes, $pageCount);
        $this->assertSame('7', $pageCount[1] ?? null);
    }

    public function test_pdf_send_refuses_to_report_success_when_mail_is_only_logged(): void
    {
        Storage::fake('private');
        Mail::fake();
        config(['mail.default' => 'log']);
        $owner = User::factory()->create(['role' => 'owner']);

        $this->actingAs($owner)->post(route('admin.inspection-reports.store'), $this->payload())->assertRedirect();
        $report = InspectionReport::firstOrFail();

        $this->actingAs($owner)
            ->post(route('admin.inspection-reports.send', $report), [
                'emails' => ['buyer@example.com'],
            ])
            ->assertSessionHasErrors('emails');

        Mail::assertNothingSent();
    }

    public function test_non_owner_cannot_open_inspection_reports(): void
    {
        $technician = User::factory()->create(['role' => 'technician']);

        $this->actingAs($technician)
            ->get(route('admin.inspection-reports.index'))
            ->assertForbidden();
    }

    public function test_owner_can_edit_a_report_and_remove_selected_photos(): void
    {
        Storage::fake('private');
        $owner = User::factory()->create(['role' => 'owner']);
        $this->actingAs($owner)->post(route('admin.inspection-reports.store'), $this->payload())->assertRedirect();
        $report = InspectionReport::firstOrFail();
        $coverPath = $report->cover_photo_path;
        $generalPhotoPath = $report->photos[0]['path'];
        $issuePhotoPath = $report->key_issue_photos[0]['path'];

        $this->actingAs($owner)
            ->get(route('admin.inspection-reports.edit', $report))
            ->assertOk()
            ->assertSee('Edit Pre-Purchase Inspection Report')
            ->assertSee('Jane Doe');

        $payload = $this->payload();
        unset($payload['cover_photo'], $payload['photos'], $payload['photo_captions'], $payload['key_issue_photos'], $payload['key_issue_photo_captions']);
        $payload['customer_name'] = 'Jane Updated';
        $payload['remove_photos'] = [0];
        $payload['existing_key_issue_photo_captions'] = [0 => 'Updated issue caption'];

        $this->actingAs($owner)
            ->put(route('admin.inspection-reports.update', $report), $payload)
            ->assertRedirect(route('admin.inspection-reports.show', $report));

        $report->refresh();
        $this->assertSame('Jane Updated', $report->customer_name);
        $this->assertSame($coverPath, $report->cover_photo_path);
        $this->assertSame([], $report->photos);
        $this->assertSame($issuePhotoPath, $report->key_issue_photos[0]['path']);
        $this->assertSame('Updated issue caption', $report->key_issue_photos[0]['caption']);
        Storage::disk('private')->assertExists($coverPath);
        Storage::disk('private')->assertExists($issuePhotoPath);
        Storage::disk('private')->assertMissing($generalPhotoPath);
    }

    public function test_owner_can_delete_a_report_and_its_private_photos(): void
    {
        Storage::fake('private');
        $owner = User::factory()->create(['role' => 'owner']);
        $this->actingAs($owner)->post(route('admin.inspection-reports.store'), $this->payload())->assertRedirect();
        $report = InspectionReport::firstOrFail();
        $paths = [
            $report->cover_photo_path,
            $report->photos[0]['path'],
            $report->key_issue_photos[0]['path'],
        ];

        $this->actingAs($owner)
            ->delete(route('admin.inspection-reports.destroy', $report))
            ->assertRedirect(route('admin.inspection-reports.index'));

        $this->assertDatabaseMissing('inspection_reports', ['id' => $report->id]);
        foreach ($paths as $path) {
            Storage::disk('private')->assertMissing($path);
        }
    }

    public function test_inspection_report_requires_all_check_results_and_declarations(): void
    {
        $owner = User::factory()->create(['role' => 'owner']);
        $payload = $this->payload();
        unset($payload['checklist']['exterior']['body_dents']['status'], $payload['independence_confirmed'], $payload['cover_photo']);

        $this->actingAs($owner)
            ->post(route('admin.inspection-reports.store'), $payload)
            ->assertSessionHasErrors([
                'checklist.exterior.body_dents.status',
                'independence_confirmed',
                'cover_photo',
            ]);

        $this->assertDatabaseCount('inspection_reports', 0);
    }

    public function test_inspection_report_rating_must_be_between_one_and_five_stars(): void
    {
        Storage::fake('private');
        $owner = User::factory()->create(['role' => 'owner']);
        $payload = $this->payload();
        $payload['quality_rating'] = '0';

        $this->actingAs($owner)
            ->post(route('admin.inspection-reports.store'), $payload)
            ->assertSessionHasErrors('quality_rating');

        $this->assertDatabaseCount('inspection_reports', 0);
    }
}
