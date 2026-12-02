<?php

namespace App\Http\Controllers;

use App\Http\Requests\VehicleRequest;
use App\Models\AuditLog;
use App\Models\Customer;
use App\Models\Dispute;
use App\Models\FinancingAgreement;
use App\Models\InspectionReport;
use App\Models\ReturnJob;
use App\Models\Vehicle;
use App\Models\VehicleInspection;
use App\Models\VehiclePhoto;
use App\Models\Warranty;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VehicleController extends Controller
{
    public function index(Request $request)
    {
        $q = Vehicle::with('customer');
        if ($s = $request->get('search')) {
            $q->where(fn ($w) => $w->where('plate_number', 'like', "%{$s}%")->orWhere('vin', 'like', "%{$s}%")->orWhere('make', 'like', "%{$s}%")->orWhere('model', 'like', "%{$s}%"));
        }
        $vehicles = $q->latest()->paginate(15)->withQueryString();
        return view('vehicles.index', compact('vehicles'));
    }

    public function create(Request $request)
    {
        $customers = Customer::orderBy('full_name')->get();
        return view('vehicles.form', ['vehicle' => new Vehicle(), 'customers' => $customers, 'preselected' => $request->get('customer_id')]);
    }

    public function store(VehicleRequest $request)
    {
        $vehicle = Vehicle::create($request->validated());
        AuditLog::record(auth()->user(), 'Vehicle Created', 'Vehicle', $vehicle->id, null, $vehicle->toArray());
        return redirect()->route('vehicles.show', $vehicle)->with('success', 'Vehicle saved successfully.');
    }

    public function show(Vehicle $vehicle)
    {
        $vehicle->load(['customer', 'inspections', 'jobCards.payments', 'photos']);
        return view('vehicles.show', compact('vehicle'));
    }

    public function edit(Vehicle $vehicle)
    {
        $customers = Customer::orderBy('full_name')->get();
        return view('vehicles.form', compact('vehicle', 'customers'));
    }

    public function update(VehicleRequest $request, Vehicle $vehicle)
    {
        $old = $vehicle->toArray();
        $vehicle->update($request->validated());
        AuditLog::record(auth()->user(), 'Vehicle Edited', 'Vehicle', $vehicle->id, $old, $vehicle->fresh()->toArray());
        return redirect()->route('vehicles.show', $vehicle)->with('success', 'Vehicle updated. History preserved — previous services remain linked below.');
    }

    public function destroy(Vehicle $vehicle)
    {
        $hasHistory = $vehicle->inspections()->exists()
            || $vehicle->jobCards()->exists()
            || $vehicle->photos()->exists()
            || InspectionReport::where('vehicle_id', $vehicle->id)->exists()
            || FinancingAgreement::where('vehicle_id', $vehicle->id)->exists()
            || Warranty::where('vehicle_id', $vehicle->id)->exists()
            || ReturnJob::where('vehicle_id', $vehicle->id)->exists()
            || Dispute::where('vehicle_id', $vehicle->id)->exists();

        if ($hasHistory) {
            return back()->withErrors(['vehicle' => 'This vehicle has linked inspection, service, finance, or case history and cannot be deleted.']);
        }

        $old = $vehicle->toArray();
        DB::transaction(function () use ($vehicle, $old): void {
            AuditLog::record(auth()->user(), 'Vehicle Deleted', 'Vehicle', $vehicle->id, $old, null);
            $vehicle->delete();
        });

        return redirect()->route('vehicles.index')->with('success', 'Vehicle deleted.');
    }

    public function intakeCreate(Vehicle $vehicle)
    {
        return view('vehicles.intake', compact('vehicle'));
    }

    public function intakeStore(Request $request, Vehicle $vehicle)
    {
        $data = $request->validate([
            'plate_number' => 'required|string|max:30',
            'chassis_number' => 'nullable|string|max:50',
            'mileage' => 'nullable|string|max:50',
            'fuel_level' => 'nullable|string|max:50',
            'car_make' => 'required|string|max:100',
            'car_model' => 'required|string|max:100',
            'car_year' => 'nullable|integer|min:1990|max:2027',
            'car_color' => 'nullable|string|max:50',
            'accident_history' => 'nullable|string',
            'spare_tyre' => 'nullable|string',
            'jack' => 'nullable|string',
            'wheel_spanner' => 'nullable|string',
            'body_condition' => 'nullable|string',
            'dents' => 'nullable|string',
            'scratches' => 'nullable|string',
            'existing_damage' => 'nullable|string',
            'customer_complaint' => 'required|string',
            'photos.*' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'photo_types.*' => 'nullable|string',
        ]);
        $inspection = VehicleInspection::create(array_merge(
            collect($data)->except(['photos', 'photo_types'])->toArray(),
            ['vehicle_id' => $vehicle->id, 'customer_id' => $vehicle->customer_id, 'inspected_by' => auth()->id()]
        ));
        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $i => $photo) {
                $path = $photo->store('inspections', 'private');
                VehiclePhoto::create([
                    'vehicle_id' => $vehicle->id, 'inspection_id' => $inspection->id,
                    'type' => $request->input("photo_types.{$i}", 'general'), 'file_path' => $path,
                ]);
            }
        }
        AuditLog::record(auth()->user(), 'Vehicle Inspection Created', 'VehicleInspection', $inspection->id, null, $inspection->toArray());
        return redirect()->route('vehicles.show', $vehicle)->with('success', 'Vehicle intake inspection saved with photos.');
    }

    public function photo(VehiclePhoto $photo)
    {
        abort_unless(\Storage::disk('private')->exists($photo->file_path), 404);
        return \Storage::disk('private')->download($photo->file_path);
    }
}
