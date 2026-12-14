<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Customer;
use App\Models\VehiclePurchase;
use App\Models\VehicleSale;
use App\Models\VehicleSwap;
use App\Services\Money;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class SaleController extends Controller
{
    public function vehicles(Request $request)
    {
        $q = VehicleSale::withCount('payments');
        if ($s = $request->get('search')) $q->where(fn ($w) => $w->where('make', 'like', "%{$s}%")->orWhere('model', 'like', "%{$s}%")->orWhere('stock_number', 'like', "%{$s}%"));
        if ($st = $request->get('status')) $q->where('sale_status', $st);
        $vehicles = $q->latest()->paginate(12)->withQueryString();
        return view('sales.vehicles', compact('vehicles'));
    }

    public function vehicleCreate() { return view('sales.vehicle-form', ['v' => new VehicleSale()]); }

    public function vehicleEdit(VehicleSale $vehicle)
    {
        if ($vehicle->sale_status !== 'Available' || $vehicle->payments()->exists()) {
            return redirect()->route('sales.vehicle-show', $vehicle)->withErrors(['vehicle' => 'Only available listings without payment history can be edited.']);
        }

        return view('sales.vehicle-form', ['v' => $vehicle]);
    }

    public function vehicleStore(Request $request)
    {
        $data = $request->validate([
            'make' => 'required|string|max:100', 'model' => 'required|string|max:100', 'year' => 'nullable|integer|min:1990|max:2027',
            'vin' => 'nullable|string|max:50', 'plate_number' => 'nullable|string|max:30', 'color' => 'nullable|string|max:50',
            'mileage' => 'nullable|string|max:50', 'description' => 'nullable|string', 'price' => 'required|numeric|min:0',
            'owner_full_name' => 'nullable|string|max:255', 'owner_phone' => 'nullable|string|max:30',
            'owner_address' => 'nullable|string|max:1000',
            'photos' => 'nullable|array|max:20',
            'photos.*' => 'image|mimes:jpg,jpeg,png,webp|max:5120',
            'cover_image' => 'nullable|string|max:2048',
        ]);
        $newImagePaths = $this->storeListingPhotos($data['photos'] ?? []);
        $coverPath = $this->resolveCoverImagePath($data['cover_image'] ?? null, [], $newImagePaths);
        $imagePaths = $coverPath ? $this->moveImageToFront($newImagePaths, $coverPath) : $newImagePaths;
        unset($data['photos'], $data['cover_image']);
        try {
            $sale = $this->createSaleWithUniqueStockNumber([
                ...collect($data)->except('price')->toArray(),
                'image_path' => $this->publicImagePath($imagePaths[0] ?? null),
                'image_paths' => $imagePaths,
                'price_kobo' => Money::toKobo($data['price']),
                'balance_kobo' => Money::toKobo($data['price']),
                'sale_status' => 'Available',
                'payment_status' => 'Unpaid',
            ]);
        } catch (QueryException $exception) {
            $this->deleteListingPhotos($imagePaths);
            throw $exception;
        }
        AuditLog::record(auth()->user(), 'Sale Vehicle Listed', 'VehicleSale', $sale->id, null, $sale->toArray());
        return redirect()->route('sales.vehicles')->with('success', 'Car listed for sale.');
    }

    private function createSaleWithUniqueStockNumber(array $attributes): VehicleSale
    {
        for ($attempt = 0; $attempt < 5; $attempt++) {
            try {
                return VehicleSale::create([
                    ...$attributes,
                    'stock_number' => $this->nextStockNumber(),
                ]);
            } catch (QueryException $exception) {
                $message = strtolower($exception->getMessage());
                $stockNumberCollision = str_contains($message, 'stock_number')
                    && (str_contains($message, 'unique') || str_contains($message, 'duplicate'));

                if (! $stockNumberCollision || $attempt === 4) {
                    throw $exception;
                }
            }
        }

        throw new \RuntimeException('Could not allocate a unique vehicle stock number.');
    }

    private function nextStockNumber(): string
    {
        $prefix = 'DCC-STK-'.now()->format('Y').'-';
        $lastSequence = VehicleSale::query()
            ->where('stock_number', 'like', $prefix.'%')
            ->pluck('stock_number')
            ->map(function (string $stockNumber) use ($prefix): int {
                $suffix = substr($stockNumber, strlen($prefix));

                return ctype_digit($suffix) ? (int) $suffix : 0;
            })
            ->max() ?? 0;

        return $prefix.str_pad((string) ($lastSequence + 1), 5, '0', STR_PAD_LEFT);
    }

    public function vehicleUpdate(Request $request, VehicleSale $vehicle)
    {
        if ($vehicle->sale_status !== 'Available' || $vehicle->payments()->exists()) {
            return back()->withErrors(['vehicle' => 'Only available listings without payment history can be edited.']);
        }

        $currentImagePaths = $vehicle->stored_image_paths;
        $data = $request->validate([
            'make' => 'required|string|max:100', 'model' => 'required|string|max:100', 'year' => 'nullable|integer|min:1990|max:2027',
            'vin' => 'nullable|string|max:50', 'plate_number' => 'nullable|string|max:30', 'color' => 'nullable|string|max:50',
            'mileage' => 'nullable|string|max:50', 'description' => 'nullable|string', 'price' => 'required|numeric|min:0',
            'owner_full_name' => 'nullable|string|max:255', 'owner_phone' => 'nullable|string|max:30',
            'owner_address' => 'nullable|string|max:1000',
            'existing_images' => 'nullable|array|max:20',
            'existing_images.*' => ['required', 'string', 'distinct', Rule::in($currentImagePaths)],
            'photos' => 'nullable|array|max:20',
            'photos.*' => 'image|mimes:jpg,jpeg,png,webp|max:5120',
            'cover_image' => 'nullable|string|max:2048',
            'auto_cover_update' => 'sometimes|boolean',
        ]);
        $existingImages = array_values($data['existing_images'] ?? []);
        $newPhotos = $data['photos'] ?? [];
        if (count($existingImages) + count($newPhotos) > 20) {
            throw ValidationException::withMessages([
                'photos' => 'A vehicle listing can contain no more than 20 images.',
            ]);
        }
        $old = $vehicle->toArray();
        $priceKobo = Money::toKobo($data['price']);
        if ($priceKobo < $vehicle->deposit_kobo) {
            return back()->withErrors(['price' => 'The listing price cannot be lower than the recorded deposit.'])->withInput();
        }
        $newImagePaths = $this->storeListingPhotos($newPhotos);
        $imagePaths = array_values(array_unique([...$existingImages, ...$newImagePaths]));
        $coverPath = $this->resolveCoverImagePath($data['cover_image'] ?? null, $existingImages, $newImagePaths);
        if ($coverPath) {
            $imagePaths = $this->moveImageToFront($imagePaths, $coverPath);
        }
        $updates = collect($data)->except(['price', 'photos', 'existing_images', 'cover_image', 'auto_cover_update'])->toArray();
        $updates['price_kobo'] = $priceKobo;
        $updates['balance_kobo'] = $updates['price_kobo'] - $vehicle->deposit_kobo;
        $updates['image_paths'] = $imagePaths;
        $updates['image_path'] = $this->publicImagePath($imagePaths[0] ?? null);
        $vehicle->update($updates);
        AuditLog::record(auth()->user(), 'Sale Vehicle Edited', 'VehicleSale', $vehicle->id, $old, $vehicle->fresh()->toArray());
        $this->deleteListingPhotos(array_diff($currentImagePaths, $imagePaths));

        if ($data['auto_cover_update'] ?? false) {
            return redirect()->route('sales.vehicle-edit', $vehicle)->with('cover_image_updated', true);
        }

        return redirect()->route('sales.vehicle-show', $vehicle)->with('success', 'Vehicle listing updated.');
    }

    public function vehicleDestroy(VehicleSale $vehicle)
    {
        if ($vehicle->sale_status !== 'Available' || $vehicle->payments()->exists()) {
            return back()->withErrors(['vehicle' => 'Only available listings without payment history can be deleted.']);
        }

        $old = $vehicle->toArray();
        $imagePaths = $vehicle->stored_image_paths;
        DB::transaction(function () use ($vehicle, $old): void {
            AuditLog::record(auth()->user(), 'Sale Vehicle Deleted', 'VehicleSale', $vehicle->id, $old, null);
            $vehicle->delete();
        });
        $this->deleteListingPhotos($imagePaths);

        return redirect()->route('sales.vehicles')->with('success', 'Car listing deleted.');
    }

    private function storeListingPhotos(array $photos): array
    {
        $paths = [];
        foreach ($photos as $photo) {
            $path = $photo->store('listings', 'public');
            if (! $path) {
                $this->deleteListingPhotos($paths);
                abort(500, 'One or more vehicle photos could not be saved.');
            }
            $paths[] = $path;
        }

        return $paths;
    }

    private function resolveCoverImagePath(?string $cover, array $existingImages, array $newImagePaths): ?string
    {
        if (! $cover) {
            return null;
        }

        if (str_starts_with($cover, 'new:')) {
            $index = filter_var(substr($cover, 4), FILTER_VALIDATE_INT);

            return $index !== false && isset($newImagePaths[$index]) ? $newImagePaths[$index] : null;
        }

        if (str_starts_with($cover, 'existing:')) {
            $path = substr($cover, 9);

            return in_array($path, $existingImages, true) ? $path : null;
        }

        return null;
    }

    private function moveImageToFront(array $paths, string $coverPath): array
    {
        return [$coverPath, ...array_values(array_diff($paths, [$coverPath]))];
    }

    private function publicImagePath(?string $path): ?string
    {
        if (! $path || str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, 'storage/')) {
            return $path;
        }

        return 'storage/'.$path;
    }

    private function deleteListingPhotos(array $paths): void
    {
        $paths = array_values(array_filter($paths, fn ($path) => is_string($path)
            && $path !== ''
            && ! str_starts_with($path, 'http://')
            && ! str_starts_with($path, 'https://')
            && Storage::disk('public')->exists(str_starts_with($path, 'storage/') ? substr($path, 8) : $path)));

        if ($paths !== [] && ! Storage::disk('public')->delete($paths)) {
            abort(500, 'One or more vehicle photos could not be deleted.');
        }
    }

    public function vehicleShow(VehicleSale $vehicle)
    {
        return view('sales.vehicle-show', compact('vehicle'));
    }

    public function sell(Request $request, VehicleSale $vehicle)
    {
        $data = $request->validate([
            'buyer_customer_id' => 'nullable|exists:customers,id', 'buyer_name' => 'required|string|max:255',
            'buyer_phone' => 'required|string|max:30', 'sale_price' => 'required|numeric|min:0',
        ]);
        $old = $vehicle->toArray();
        $vehicle->update([
            'buyer_customer_id' => $data['buyer_customer_id'] ?? null, 'buyer_name' => $data['buyer_name'],
            'buyer_phone' => $data['buyer_phone'], 'sale_price_kobo' => Money::toKobo($data['sale_price']),
            'balance_kobo' => Money::toKobo($data['sale_price']) - $vehicle->deposit_kobo,
            'sale_status' => 'Sold', 'sale_date' => now()->toDateString(), 'sales_officer_id' => auth()->id(),
        ]);
        AuditLog::record(auth()->user(), 'Vehicle Sold', 'VehicleSale', $vehicle->id, $old, $vehicle->fresh()->toArray());
        return back()->with('success', 'Sale recorded. Record payment under Payments → Car Sale to complete finances.');
    }

    public function purchases()
    {
        $purchases = VehiclePurchase::latest()->paginate(12);
        return view('sales.purchases', compact('purchases'));
    }

    public function purchaseEdit(VehiclePurchase $purchase)
    {
        if ($purchase->status !== 'Under Review' || $purchase->payment_status !== 'Pending') {
            return back()->withErrors(['purchase' => 'Only pending purchase offers can be edited.']);
        }

        return view('sales.purchase-form', compact('purchase'));
    }

    public function purchaseUpdate(Request $request, VehiclePurchase $purchase)
    {
        if ($purchase->status !== 'Under Review' || $purchase->payment_status !== 'Pending') {
            return back()->withErrors(['purchase' => 'Only pending purchase offers can be edited.']);
        }

        $data = $request->validate([
            'seller_name' => 'required|string|max:255', 'seller_phone' => 'nullable|string|max:30',
            'make' => 'required|string|max:255', 'model' => 'required|string|max:255', 'year' => 'nullable|integer',
            'vin' => 'nullable|string|max:255', 'plate_number' => 'nullable|string|max:255', 'mileage' => 'nullable|string|max:255',
            'inspection_notes' => 'nullable|string', 'offer_price' => 'required|numeric|min:0', 'agreed_price' => 'nullable|numeric|min:0',
        ]);
        $old = $purchase->toArray();
        $purchase->update([
            ...collect($data)->except(['offer_price', 'agreed_price'])->toArray(),
            'offer_price_kobo' => Money::toKobo($data['offer_price']),
            'agreed_price_kobo' => Money::toKobo($data['agreed_price'] ?? $data['offer_price']),
        ]);
        AuditLog::record(auth()->user(), 'Vehicle Purchase Offer Edited', 'VehiclePurchase', $purchase->id, $old, $purchase->fresh()->toArray());

        return redirect()->route('sales.purchases')->with('success', 'Purchase offer updated.');
    }

    public function purchaseDestroy(VehiclePurchase $purchase)
    {
        if ($purchase->status !== 'Under Review' || $purchase->payment_status !== 'Pending') {
            return back()->withErrors(['purchase' => 'Only pending purchase offers can be deleted.']);
        }

        $old = $purchase->toArray();
        AuditLog::record(auth()->user(), 'Vehicle Purchase Offer Deleted', 'VehiclePurchase', $purchase->id, $old, null);
        $purchase->delete();

        return redirect()->route('sales.purchases')->with('success', 'Purchase offer deleted.');
    }

    public function purchaseStore(Request $request)
    {
        $data = $request->validate([
            'seller_name' => 'required|string|max:255', 'seller_phone' => 'nullable|string|max:30',
            'make' => 'required|string', 'model' => 'required|string', 'year' => 'nullable|integer',
            'vin' => 'nullable|string', 'plate_number' => 'nullable|string', 'mileage' => 'nullable|string',
            'inspection_notes' => 'nullable|string', 'offer_price' => 'required|numeric|min:0', 'agreed_price' => 'nullable|numeric|min:0',
        ]);
        VehiclePurchase::create([
            ...collect($data)->except(['offer_price', 'agreed_price'])->toArray(),
            'offer_price_kobo' => Money::toKobo($data['offer_price']),
            'agreed_price_kobo' => Money::toKobo($data['agreed_price'] ?? $data['offer_price']),
            'status' => 'Under Review',
        ]);
        return back()->with('success', 'Purchase offer recorded.');
    }

    public function swaps()
    {
        $swaps = VehicleSwap::with('customer')->latest()->paginate(12);
        $customers = Customer::orderBy('full_name')->get();
        return view('sales.swaps', compact('swaps', 'customers'));
    }

    public function swapEdit(VehicleSwap $swap)
    {
        if ($swap->status !== 'Under Review' || $swap->payment_status !== 'Pending') {
            return back()->withErrors(['swap' => 'Only pending swap valuations can be edited.']);
        }

        return view('sales.swap-form', [
            'swap' => $swap,
            'customers' => Customer::orderBy('full_name')->get(),
        ]);
    }

    public function swapUpdate(Request $request, VehicleSwap $swap)
    {
        if ($swap->status !== 'Under Review' || $swap->payment_status !== 'Pending') {
            return back()->withErrors(['swap' => 'Only pending swap valuations can be edited.']);
        }

        $data = $request->validate([
            'customer_id' => 'required|exists:customers,id', 'customer_vehicle_desc' => 'required|string',
            'customer_vehicle_value' => 'required|numeric|min:0', 'dcc_vehicle_desc' => 'required|string',
            'dcc_vehicle_value' => 'required|numeric|min:0',
        ]);
        $diff = Money::toKobo($data['dcc_vehicle_value']) - Money::toKobo($data['customer_vehicle_value']);
        $old = $swap->toArray();
        $swap->update([
            'customer_id' => $data['customer_id'],
            'customer_vehicle_desc' => $data['customer_vehicle_desc'],
            'customer_vehicle_value_kobo' => Money::toKobo($data['customer_vehicle_value']),
            'dcc_vehicle_desc' => $data['dcc_vehicle_desc'],
            'dcc_vehicle_value_kobo' => Money::toKobo($data['dcc_vehicle_value']),
            'difference_kobo' => $diff,
            'difference_paid_by' => $diff > 0 ? 'Customer' : 'DCC',
        ]);
        AuditLog::record(auth()->user(), 'Vehicle Swap Valuation Edited', 'VehicleSwap', $swap->id, $old, $swap->fresh()->toArray());

        return redirect()->route('sales.swaps')->with('success', 'Swap valuation updated.');
    }

    public function swapDestroy(VehicleSwap $swap)
    {
        if ($swap->status !== 'Under Review' || $swap->payment_status !== 'Pending') {
            return back()->withErrors(['swap' => 'Only pending swap valuations can be deleted.']);
        }

        $old = $swap->toArray();
        AuditLog::record(auth()->user(), 'Vehicle Swap Valuation Deleted', 'VehicleSwap', $swap->id, $old, null);
        $swap->delete();

        return redirect()->route('sales.swaps')->with('success', 'Swap valuation deleted.');
    }

    public function swapStore(Request $request)
    {
        $data = $request->validate([
            'customer_id' => 'required|exists:customers,id', 'customer_vehicle_desc' => 'required|string',
            'customer_vehicle_value' => 'required|numeric|min:0', 'dcc_vehicle_desc' => 'required|string',
            'dcc_vehicle_value' => 'required|numeric|min:0',
        ]);
        $diff = Money::toKobo($data['dcc_vehicle_value']) - Money::toKobo($data['customer_vehicle_value']);
        VehicleSwap::create([
            'customer_id' => $data['customer_id'], 'customer_vehicle_desc' => $data['customer_vehicle_desc'],
            'customer_vehicle_value_kobo' => Money::toKobo($data['customer_vehicle_value']),
            'dcc_vehicle_desc' => $data['dcc_vehicle_desc'],
            'dcc_vehicle_value_kobo' => Money::toKobo($data['dcc_vehicle_value']),
            'difference_kobo' => $diff, 'difference_paid_by' => $diff > 0 ? 'Customer' : 'DCC',
            'status' => 'Under Review',
        ]);
        return back()->with('success', 'Swap valuation recorded. Difference: ' . Money::format(abs($diff)) . ' payable by ' . ($diff > 0 ? 'Customer' : 'DCC') . '.');
    }
}
