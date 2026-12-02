<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\LoanCar;
use App\Services\Money;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class LoanCarController extends Controller
{
    public function index()
    {
        $cars = LoanCar::withCount('applications')->latest()->paginate(12);

        return view('admin.car-loans.index', compact('cars'));
    }

    public function create()
    {
        return view('admin.car-loans.form', ['car' => new LoanCar()]);
    }

    public function store(Request $request)
    {
        $data = $this->validatedData($request, true);
        $imagePath = $request->file('photo')->store('loan-cars', 'public');
        $car = LoanCar::create([
            ...collect($data)->except(['price', 'photo'])->toArray(),
            'price_kobo' => Money::toKobo($data['price']),
            'image_path' => $imagePath,
        ]);

        AuditLog::record($request->user(), 'Loan Car Listed', 'LoanCar', $car->id, null, $car->toArray());

        return redirect()->route('admin.car-loans.index')->with('success', 'Car added to the loan listings.');
    }

    public function edit(LoanCar $loanCar)
    {
        return view('admin.car-loans.form', ['car' => $loanCar]);
    }

    public function additionalPayments(LoanCar $loanCar)
    {
        $payments = collect($loanCar->additional_payments ?? []);
        $paymentsByCategory = $payments->filter(fn (array $payment) => empty($payment['custom']))->keyBy('key');
        $standardPaymentAmounts = [];
        foreach (LoanCar::ADDITIONAL_PAYMENT_CATEGORIES as $key => $label) {
            $standardPaymentAmounts[$key] = isset($paymentsByCategory[$key])
                ? number_format($paymentsByCategory[$key]['amount_kobo'] / 100, 2, '.', '')
                : '0.00';
        }
        $customPayments = $payments
            ->filter(fn (array $payment) => ! empty($payment['custom']))
            ->map(fn (array $payment) => [
                'name' => $payment['name'],
                'amount' => number_format($payment['amount_kobo'] / 100, 2, '.', ''),
            ])
            ->values()
            ->all();
        $feesTotalKobo = $payments->sum('amount_kobo');

        return view('admin.car-loans.additional-payments', [
            'car' => $loanCar,
            'categories' => LoanCar::ADDITIONAL_PAYMENT_CATEGORIES,
            'standardPaymentAmounts' => $standardPaymentAmounts,
            'customPayments' => $customPayments,
            'feesTotalKobo' => $feesTotalKobo,
        ]);
    }

    public function updateAdditionalPayments(Request $request, LoanCar $loanCar)
    {
        $rules = [
            'categories' => 'required|array',
            'custom_payments' => 'nullable|array|max:20',
            'custom_payments.*.name' => 'required|string|max:100',
            'custom_payments.*.amount' => 'required|numeric|min:0',
        ];
        foreach (LoanCar::ADDITIONAL_PAYMENT_CATEGORIES as $key => $label) {
            $rules['categories.' . $key] = 'required|numeric|min:0';
        }

        $data = $request->validate($rules);
        $payments = [];
        foreach (LoanCar::ADDITIONAL_PAYMENT_CATEGORIES as $key => $label) {
            $payments[] = [
                'key' => $key,
                'name' => $label,
                'amount_kobo' => Money::toKobo($data['categories'][$key]),
                'custom' => false,
            ];
        }
        foreach ($data['custom_payments'] ?? [] as $payment) {
            $payments[] = [
                'key' => null,
                'name' => trim($payment['name']),
                'amount_kobo' => Money::toKobo($payment['amount']),
                'custom' => true,
            ];
        }

        $old = $loanCar->additional_payments ?? [];
        $loanCar->update(['additional_payments' => $payments]);
        AuditLog::record(
            $request->user(),
            'Loan Car Additional Payments Updated',
            'LoanCar',
            $loanCar->id,
            ['additional_payments' => $old],
            ['additional_payments' => $payments],
        );

        return redirect()->route('admin.car-loans.additional-payments', $loanCar)
            ->with('success', 'Additional payments saved for this car.');
    }

    public function update(Request $request, LoanCar $loanCar)
    {
        $data = $this->validatedData($request, false);
        $old = $loanCar->toArray();
        $imagePath = null;
        if ($request->hasFile('photo')) {
            $imagePath = $request->file('photo')->store('loan-cars', 'public');
        }

        $updates = collect($data)->except(['price', 'photo'])->toArray();
        $updates['price_kobo'] = Money::toKobo($data['price']);
        if ($imagePath) {
            $updates['image_path'] = $imagePath;
        }
        $loanCar->update($updates);
        AuditLog::record($request->user(), 'Loan Car Edited', 'LoanCar', $loanCar->id, $old, $loanCar->fresh()->toArray());

        if ($imagePath && $old['image_path'] !== $imagePath) {
            Storage::disk('public')->delete($old['image_path']);
        }

        return redirect()->route('admin.car-loans.index')->with('success', 'Loan car listing updated.');
    }

    public function destroy(Request $request, LoanCar $loanCar)
    {
        if ($loanCar->applications()->exists()) {
            return back()->withErrors(['car' => 'This listing has applications and cannot be deleted. Deactivate it instead.']);
        }

        $old = $loanCar->toArray();
        DB::transaction(function () use ($request, $loanCar, $old): void {
            AuditLog::record($request->user(), 'Loan Car Deleted', 'LoanCar', $loanCar->id, $old, null);
            $loanCar->delete();
        });
        Storage::disk('public')->delete($old['image_path']);

        return redirect()->route('admin.car-loans.index')->with('success', 'Loan car listing deleted.');
    }

    public function destroyAll(Request $request)
    {
        $deleted = DB::transaction(function () use ($request): array {
            $cars = LoanCar::query()->lockForUpdate()->get();

            foreach ($cars as $car) {
                AuditLog::record($request->user(), 'Loan Car Deleted', 'LoanCar', $car->id, $car->toArray(), null);
                $car->delete();
            }

            return [
                'count' => $cars->count(),
                'image_paths' => $cars->pluck('image_path')->filter()->unique()->values()->all(),
            ];
        });

        if ($deleted['image_paths'] !== []) {
            Storage::disk('public')->delete($deleted['image_paths']);
        }

        return redirect()->route('admin.car-loans.index')
            ->with('success', $deleted['count'] . ' loan car listing(s) deleted. Existing applications were preserved.');
    }

    private function validatedData(Request $request, bool $isCreate): array
    {
        $data = $request->validate([
            'make' => 'required|string|max:100',
            'model' => 'required|string|max:100',
            'year' => 'nullable|integer|min:1950|max:' . (now()->year + 1),
            'color' => 'nullable|string|max:50',
            'mileage' => 'nullable|string|max:50',
            'description' => 'nullable|string|max:4000',
            'price' => 'required|numeric|min:1',
            'photo' => [$isCreate ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'is_active' => 'required|boolean',
        ]);

        return $data;
    }
}
