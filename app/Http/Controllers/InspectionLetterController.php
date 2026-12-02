<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\InspectionLetter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class InspectionLetterController extends Controller
{
    public function index()
    {
        $letters = InspectionLetter::latest()->paginate(15);

        return view('inspection-letters.index', compact('letters'));
    }

    public function create()
    {
        return view('inspection-letters.form', ['inspectionLetter' => null]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'car_name' => 'required|string|max:255',
            'vin' => 'nullable|string|max:100',
            'rating' => 'required|string|max:100',
            'car_price' => 'required|numeric|min:0|max:9999999999999.99',
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:30',
            'customer_email' => 'nullable|email|max:255',
            'car_photo' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $photoUpload = $data['car_photo'];
        unset($data['car_photo']);

        $photoPath = $photoUpload->store('inspection-letters', 'private');
        if (! $photoPath) {
            abort(500, 'The car photo could not be saved. Please try again.');
        }

        do {
            $reference = 'DCC-IL-'.now()->format('Ymd').'-'.Str::upper(Str::random(6));
        } while (InspectionLetter::where('reference', $reference)->exists());

        $letter = InspectionLetter::create([
            ...$data,
            'reference' => $reference,
            'car_photo_path' => $photoPath,
            'created_by' => $request->user()->id,
        ]);

        AuditLog::record($request->user(), 'Inspection Letter Created', 'InspectionLetter', $letter->id, null, $letter->toArray());

        return redirect()->route('admin.inspection-letters.show', $letter)
            ->with('success', 'Inspection letter '.$letter->reference.' saved.');
    }

    public function show(InspectionLetter $inspectionLetter)
    {
        $inspectionLetter->load('createdBy');

        return view('inspection-letters.show', compact('inspectionLetter'));
    }

    public function edit(InspectionLetter $inspectionLetter)
    {
        return view('inspection-letters.form', compact('inspectionLetter'));
    }

    public function update(Request $request, InspectionLetter $inspectionLetter)
    {
        $data = $request->validate([
            'car_name' => 'required|string|max:255',
            'vin' => 'nullable|string|max:100',
            'rating' => 'required|string|max:100',
            'car_price' => 'required|numeric|min:0|max:9999999999999.99',
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:30',
            'customer_email' => 'nullable|email|max:255',
            'car_photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $old = $inspectionLetter->toArray();
        $oldPhotoPath = null;
        if (isset($data['car_photo'])) {
            $photoPath = $data['car_photo']->store('inspection-letters', 'private');
            if (! $photoPath) {
                abort(500, 'The car photo could not be saved. Please try again.');
            }
            $oldPhotoPath = $inspectionLetter->car_photo_path;
            $data['car_photo_path'] = $photoPath;
            unset($data['car_photo']);
        }

        DB::transaction(function () use ($inspectionLetter, $request, $old, $data): void {
            $inspectionLetter->update($data);
            AuditLog::record($request->user(), 'Inspection Letter Updated', 'InspectionLetter', $inspectionLetter->id, $old, $inspectionLetter->fresh()->toArray());
        });

        if ($oldPhotoPath && Storage::disk('private')->exists($oldPhotoPath) && ! Storage::disk('private')->delete($oldPhotoPath)) {
            abort(500, 'The letter was updated, but its previous car photo could not be removed.');
        }

        return redirect()->route('admin.inspection-letters.show', $inspectionLetter)
            ->with('success', 'Inspection letter '.$inspectionLetter->reference.' updated.');
    }

    public function destroy(Request $request, InspectionLetter $inspectionLetter)
    {
        $old = $inspectionLetter->toArray();
        $photoPath = $inspectionLetter->car_photo_path;

        DB::transaction(function () use ($inspectionLetter, $request, $old): void {
            AuditLog::record($request->user(), 'Inspection Letter Deleted', 'InspectionLetter', $inspectionLetter->id, $old, null);
            $inspectionLetter->delete();
        });

        if ($photoPath && Storage::disk('private')->exists($photoPath) && ! Storage::disk('private')->delete($photoPath)) {
            abort(500, 'The letter was deleted, but its car photo could not be removed.');
        }

        return redirect()->route('admin.inspection-letters.index')
            ->with('success', 'Inspection letter '.$inspectionLetter->reference.' deleted.');
    }

    public function photo(InspectionLetter $inspectionLetter)
    {
        $path = $inspectionLetter->car_photo_path;
        abort_unless($path && Storage::disk('private')->exists($path), 404);

        return Storage::disk('private')->response($path);
    }
}
