<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\InspectionReport;
use App\Models\Vehicle;
use App\Mail\InspectionReportMail;
use App\Services\InspectionReportPdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

class InspectionReportController extends Controller
{
    public function index()
    {
        $reports = InspectionReport::with('vehicle')->latest()->paginate(15);

        return view('inspection-reports.index', compact('reports'));
    }

    public function create()
    {
        $vehicles = Vehicle::with('customer')->orderBy('plate_number')->limit(200)->get();

        return view('inspection-reports.form', ['inspectionReport' => null, 'vehicles' => $vehicles]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());
        $photoUploads = $data['photos'] ?? [];
        $photoCaptions = $data['photo_captions'] ?? [];
        $keyIssuePhotoUploads = $data['key_issue_photos'] ?? [];
        $keyIssuePhotoCaptions = $data['key_issue_photo_captions'] ?? [];
        $coverPhotoUpload = $data['cover_photo'];
        unset(
            $data['photos'],
            $data['photo_captions'],
            $data['key_issue_photos'],
            $data['key_issue_photo_captions'],
            $data['cover_photo'],
            $data['existing_photo_captions'],
            $data['existing_key_issue_photo_captions'],
            $data['remove_photos'],
            $data['remove_key_issue_photos'],
        );

        $vehicle = ! empty($data['vehicle_id']) ? Vehicle::findOrFail($data['vehicle_id']) : null;
        $coverPhotoPath = $this->storePhoto($coverPhotoUpload, 'inspection-reports');
        $photos = $this->storePhotos($photoUploads, $photoCaptions, 'inspection-reports');
        $keyIssuePhotos = $this->storePhotos($keyIssuePhotoUploads, $keyIssuePhotoCaptions, 'inspection-reports/key-issues');

        do {
            $reference = 'DCC-PPI-'.now()->format('Ymd').'-'.Str::upper(Str::random(6));
        } while (InspectionReport::where('reference', $reference)->exists());

        $report = InspectionReport::create([
            ...$data,
            'reference' => $reference,
            'customer_id' => $vehicle?->customer_id,
            'cover_photo_path' => $coverPhotoPath,
            'photos' => $photos,
            'key_issue_photos' => $keyIssuePhotos,
            'inspected_by' => $request->user()->id,
            'created_by' => $request->user()->id,
        ]);

        AuditLog::record($request->user(), 'Inspection Report Created', 'InspectionReport', $report->id, null, $report->toArray());

        return redirect()->route('admin.inspection-reports.show', $report)
            ->with('success', 'Inspection report '.$report->reference.' saved.');
    }

    public function edit(InspectionReport $inspectionReport)
    {
        $vehicles = Vehicle::with('customer')->orderBy('plate_number')->limit(200)->get();

        return view('inspection-reports.form', compact('inspectionReport', 'vehicles'));
    }

    public function update(Request $request, InspectionReport $inspectionReport)
    {
        $data = $request->validate($this->rules(true));
        $photoUploads = $data['photos'] ?? [];
        $photoCaptions = $data['photo_captions'] ?? [];
        $keyIssuePhotoUploads = $data['key_issue_photos'] ?? [];
        $keyIssuePhotoCaptions = $data['key_issue_photo_captions'] ?? [];
        $existingPhotoCaptions = $data['existing_photo_captions'] ?? [];
        $existingKeyIssueCaptions = $data['existing_key_issue_photo_captions'] ?? [];
        $photosToRemove = array_map('intval', $data['remove_photos'] ?? []);
        $keyIssuePhotosToRemove = array_map('intval', $data['remove_key_issue_photos'] ?? []);

        $this->ensurePhotoLimit($inspectionReport->photos ?? [], $photosToRemove, $photoUploads, 'photos');
        $this->ensurePhotoLimit($inspectionReport->key_issue_photos ?? [], $keyIssuePhotosToRemove, $keyIssuePhotoUploads, 'key_issue_photos');

        $old = $inspectionReport->toArray();
        $pathsToDelete = [];
        $coverPhotoPath = $inspectionReport->cover_photo_path;
        if (isset($data['cover_photo'])) {
            $newCoverPath = $this->storePhoto($data['cover_photo'], 'inspection-reports');
            if ($coverPhotoPath) {
                $pathsToDelete[] = $coverPhotoPath;
            }
            $coverPhotoPath = $newCoverPath;
        }

        $photos = $this->mergePhotos(
            $inspectionReport->photos ?? [],
            $photosToRemove,
            $existingPhotoCaptions,
            $photoUploads,
            $photoCaptions,
            'inspection-reports',
            $pathsToDelete,
        );
        $keyIssuePhotos = $this->mergePhotos(
            $inspectionReport->key_issue_photos ?? [],
            $keyIssuePhotosToRemove,
            $existingKeyIssueCaptions,
            $keyIssuePhotoUploads,
            $keyIssuePhotoCaptions,
            'inspection-reports/key-issues',
            $pathsToDelete,
        );
        $vehicle = ! empty($data['vehicle_id']) ? Vehicle::findOrFail($data['vehicle_id']) : null;
        unset(
            $data['photos'],
            $data['photo_captions'],
            $data['key_issue_photos'],
            $data['key_issue_photo_captions'],
            $data['cover_photo'],
            $data['existing_photo_captions'],
            $data['existing_key_issue_photo_captions'],
            $data['remove_photos'],
            $data['remove_key_issue_photos'],
        );

        DB::transaction(function () use ($inspectionReport, $request, $old, $data, $vehicle, $coverPhotoPath, $photos, $keyIssuePhotos): void {
            $inspectionReport->update([
                ...$data,
                'customer_id' => $vehicle?->customer_id,
                'cover_photo_path' => $coverPhotoPath,
                'photos' => $photos,
                'key_issue_photos' => $keyIssuePhotos,
                'customer_accepted' => $data['customer_accepted'] ?? false,
            ]);

            AuditLog::record($request->user(), 'Inspection Report Updated', 'InspectionReport', $inspectionReport->id, $old, $inspectionReport->fresh()->toArray());
        });

        $this->deleteStoredFiles($pathsToDelete, 'The report was updated, but some replaced or removed photos could not be deleted.');

        return redirect()->route('admin.inspection-reports.show', $inspectionReport)
            ->with('success', 'Inspection report '.$inspectionReport->reference.' updated.');
    }

    public function destroy(Request $request, InspectionReport $inspectionReport)
    {
        $old = $inspectionReport->toArray();
        $pathsToDelete = $this->storedPhotoPaths($inspectionReport);

        DB::transaction(function () use ($inspectionReport, $request, $old): void {
            AuditLog::record($request->user(), 'Inspection Report Deleted', 'InspectionReport', $inspectionReport->id, $old, null);
            $inspectionReport->delete();
        });

        $this->deleteStoredFiles($pathsToDelete, 'The report was deleted, but some attached photos could not be deleted.');

        return redirect()->route('admin.inspection-reports.index')
            ->with('success', 'Inspection report '.$inspectionReport->reference.' deleted.');
    }

    public function show(InspectionReport $inspectionReport)
    {
        $inspectionReport->load(['vehicle', 'customer', 'inspector']);
        $shareUrl = URL::temporarySignedRoute(
            'shared.inspection-reports.pdf',
            now()->addDays(7),
            ['inspectionReport' => $inspectionReport->id],
        );

        return view('inspection-reports.show', compact('inspectionReport', 'shareUrl'));
    }

    public function sharedPdf(InspectionReport $inspectionReport, InspectionReportPdf $pdf)
    {
        return response($pdf->render($inspectionReport), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="'.$inspectionReport->reference.'.pdf"',
            'Cache-Control' => 'private, no-store, max-age=0',
            'X-Robots-Tag' => 'noindex, nofollow',
        ]);
    }

    public function sendForm(InspectionReport $inspectionReport)
    {
        return view('inspection-reports.send', compact('inspectionReport'));
    }

    public function send(Request $request, InspectionReport $inspectionReport, InspectionReportPdf $pdf)
    {
        $data = $request->validate([
            'emails' => 'required|array|min:1|max:100',
            'emails.*' => 'required|email:rfc|max:254|distinct:ignore_case',
        ]);

        if (! $this->mailDeliveryConfigured()) {
            return back()->withInput()->withErrors([
                'emails' => 'Email delivery is not configured. Set a real MAIL_MAILER and MAIL_FROM_ADDRESS in the application environment, then try again.',
            ]);
        }

        $inspectionReport->load(['vehicle', 'customer', 'inspector']);
        $pdfBytes = $pdf->render($inspectionReport);
        $emails = array_values(array_map('trim', $data['emails']));

        try {
            Mail::to($request->user()->email)
                ->bcc($emails)
                ->send(new InspectionReportMail($inspectionReport, $pdfBytes));
        } catch (TransportExceptionInterface $exception) {
            report($exception);

            return back()->withInput()->withErrors([
                'emails' => 'The email transport could not deliver the report. Check the mail settings and try again.',
            ]);
        }

        AuditLog::record($request->user(), 'Inspection Report Sent', 'InspectionReport', $inspectionReport->id, null, [
            'recipient_count' => count($emails),
            'reference' => $inspectionReport->reference,
        ]);

        return redirect()->route('admin.inspection-reports.show', $inspectionReport)
            ->with('success', 'PDF report sent to '.count($emails).' recipient(s). A copy was sent to your admin email.');
    }

    public function photo(InspectionReport $inspectionReport, int $index)
    {
        $photo = $inspectionReport->photos[$index] ?? null;
        $path = is_array($photo) ? ($photo['path'] ?? null) : $photo;
        abort_unless($path && Storage::disk('private')->exists($path), 404);

        return Storage::disk('private')->response($path);
    }

    public function coverPhoto(InspectionReport $inspectionReport)
    {
        $path = $inspectionReport->cover_photo_path;
        abort_unless($path && Storage::disk('private')->exists($path), 404);

        return Storage::disk('private')->response($path);
    }

    public function keyIssuePhoto(InspectionReport $inspectionReport, int $index)
    {
        $photo = $inspectionReport->key_issue_photos[$index] ?? null;
        $path = is_array($photo) ? ($photo['path'] ?? null) : $photo;
        abort_unless($path && Storage::disk('private')->exists($path), 404);

        return Storage::disk('private')->response($path);
    }

    private function rules(bool $updating = false): array
    {
        $rules = [
            'vehicle_id' => 'nullable|exists:vehicles,id',
            'inspection_date' => 'required|date',
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'nullable|string|max:30',
            'vehicle_make' => 'required|string|max:100',
            'vehicle_model' => 'required|string|max:100',
            'vehicle_trim' => 'nullable|string|max:100',
            'vehicle_year' => 'nullable|string|max:10',
            'vin' => 'nullable|string|max:100',
            'plate_number' => 'nullable|string|max:30',
            'mileage' => 'nullable|string|max:50',
            'transmission' => 'nullable|string|max:100',
            'vehicle_condition' => 'nullable|string|max:100',
            'powertrain' => 'nullable|string|max:100',
            'quality_rating' => 'required|integer|min:1|max:5',
            'quality_label' => 'required|in:Excellent,Good,Conditional,Poor',
            'recommendation' => 'required|in:Pass,Pass - Repairs Recommended,Do Not Purchase,Further Inspection Required',
            'cover_photo' => ($updating ? 'nullable' : 'required').'|image|mimes:jpg,jpeg,png,webp|max:5120',
            'key_issue_photos' => 'nullable|array|max:15',
            'key_issue_photos.*' => 'image|mimes:jpg,jpeg,png,webp|max:5120',
            'key_issue_photo_captions' => 'nullable|array|max:15',
            'key_issue_photo_captions.*' => 'nullable|string|max:500',
            'existing_key_issue_photo_captions' => 'nullable|array',
            'existing_key_issue_photo_captions.*' => 'nullable|string|max:500',
            'remove_key_issue_photos' => 'nullable|array|max:15',
            'remove_key_issue_photos.*' => 'integer|min:0',
            'vehicle_history' => 'required|array:'.implode(',', array_keys(InspectionReport::HISTORY_ITEMS)),
            'checklist' => 'required|array:'.implode(',', array_keys(InspectionReport::CHECKLIST_SECTIONS)),
            'obd_report_url' => 'nullable|url:http,https|max:2048',
            'key_issues' => 'nullable|string|max:10000',
            'accessories' => 'required|array:'.implode(',', array_keys(InspectionReport::ACCESSORY_ITEMS)),
            'fluid_levels' => 'required|array:'.implode(',', array_keys(InspectionReport::FLUID_ITEMS)),
            'photos' => 'nullable|array|max:15',
            'photos.*' => 'image|mimes:jpg,jpeg,png,webp|max:5120',
            'photo_captions' => 'nullable|array|max:15',
            'photo_captions.*' => 'nullable|string|max:500',
            'existing_photo_captions' => 'nullable|array',
            'existing_photo_captions.*' => 'nullable|string|max:500',
            'remove_photos' => 'nullable|array|max:15',
            'remove_photos.*' => 'integer|min:0',
            'inspector_name' => 'required|string|max:255',
            'inspector_signature' => 'nullable|string|max:255',
            'customer_acceptance_name' => 'nullable|string|max:255',
            'customer_signature' => 'nullable|string|max:255',
            'customer_accepted' => 'nullable|boolean',
            'inspector_declaration' => 'accepted',
            'independence_confirmed' => 'accepted',
            'accuracy_confirmed' => 'accepted',
        ];

        foreach (InspectionReport::HISTORY_ITEMS as $key => $label) {
            $rules["vehicle_history.{$key}"] = 'required|in:yes,no,unknown';
        }

        foreach (InspectionReport::CHECKLIST_SECTIONS as $section => $definition) {
            $rules["checklist.{$section}"] = 'required|array:'.implode(',', array_keys($definition['items']));
            foreach ($definition['items'] as $key => $label) {
                $rules["checklist.{$section}.{$key}"] = 'required|array:status,notes';
                $rules["checklist.{$section}.{$key}.status"] = 'required|in:'.implode(',', array_keys(InspectionReport::CHECKLIST_STATUSES));
                $rules["checklist.{$section}.{$key}.notes"] = 'nullable|string|max:500';
            }
        }

        foreach (InspectionReport::ACCESSORY_ITEMS as $key => $label) {
            $rules["accessories.{$key}"] = 'required|in:present,absent,damaged,not_checked';
        }

        foreach (InspectionReport::FLUID_ITEMS as $key => $label) {
            $rules["fluid_levels.{$key}"] = 'required|in:okay,low,pass,fail,unavailable,not_checked';
        }

        return $rules;
    }

    private function mailDeliveryConfigured(): bool
    {
        $mailer = config('mail.default');
        $mailerConfig = config("mail.mailers.{$mailer}", []);

        return ! in_array($mailer, ['log', 'array'], true)
            && config('mail.from.address') !== 'hello@example.com'
            && ! (
                ($mailerConfig['transport'] ?? null) === 'failover'
                && in_array('log', $mailerConfig['mailers'] ?? [], true)
            );
    }

    private function storePhoto($photo, string $directory): string
    {
        $path = $photo->store($directory, 'private');
        if (! $path) {
            abort(500, 'An inspection photo could not be saved. Please try again.');
        }

        return $path;
    }

    private function storePhotos(array $uploads, array $captions, string $directory): array
    {
        $photos = [];
        foreach ($uploads as $index => $photo) {
            $photos[] = [
                'path' => $this->storePhoto($photo, $directory),
                'caption' => filled($captions[$index] ?? null) ? trim($captions[$index]) : null,
            ];
        }

        return $photos;
    }

    private function ensurePhotoLimit(array $existing, array $removeIndices, array $uploads, string $field): void
    {
        $removed = array_fill_keys($removeIndices, true);
        $remainingCount = 0;
        foreach ($existing as $index => $photo) {
            if (! isset($removed[(int) $index])) {
                $remainingCount++;
            }
        }

        if ($remainingCount + count($uploads) > 15) {
            throw ValidationException::withMessages([
                $field => 'A maximum of 15 photos may be kept for this section.',
            ]);
        }
    }

    private function mergePhotos(array $existing, array $removeIndices, array $existingCaptions, array $uploads, array $newCaptions, string $directory, array &$pathsToDelete): array
    {
        $removed = array_fill_keys($removeIndices, true);
        $photos = [];
        foreach ($existing as $index => $photo) {
            $path = is_array($photo) ? ($photo['path'] ?? null) : $photo;
            $caption = is_array($photo) ? ($photo['caption'] ?? null) : null;

            if (isset($removed[(int) $index])) {
                if ($path) {
                    $pathsToDelete[] = $path;
                }

                continue;
            }
            if (! $path) {
                continue;
            }

            $photos[] = [
                'path' => $path,
                'caption' => array_key_exists($index, $existingCaptions)
                    ? (filled($existingCaptions[$index]) ? trim($existingCaptions[$index]) : null)
                    : $caption,
            ];
        }

        return array_merge($photos, $this->storePhotos($uploads, $newCaptions, $directory));
    }

    private function storedPhotoPaths(InspectionReport $report): array
    {
        $paths = array_filter([$report->cover_photo_path]);
        foreach ([$report->photos ?? [], $report->key_issue_photos ?? []] as $photoList) {
            foreach ($photoList as $photo) {
                $path = is_array($photo) ? ($photo['path'] ?? null) : $photo;
                if ($path) {
                    $paths[] = $path;
                }
            }
        }

        return array_values(array_unique($paths));
    }

    private function deleteStoredFiles(array $paths, string $failureMessage): void
    {
        $disk = Storage::disk('private');
        $paths = array_values(array_unique(array_filter($paths, fn ($path) => $path && $disk->exists($path))));
        if ($paths && ! $disk->delete($paths)) {
            abort(500, $failureMessage);
        }
    }
}
