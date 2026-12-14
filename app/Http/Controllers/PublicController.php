<?php

namespace App\Http\Controllers;

use App\Models\JobCard;
use App\Models\LoanCar;
use App\Models\LoanApplication;
use App\Models\User;
use App\Notifications\LoanApplicationSubmitted;
use App\Models\VehicleSale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PublicController extends Controller
{
    public function home()
    {
        $cars = VehicleSale::where('sale_status', 'Available')->latest()->limit(9)->get();
        return view('public.home', compact('cars'));
    }

    public function about() { return view('public.about'); }
    public function services() { return view('public.services'); }
    public function serviceDetail(string $slug) { return view('public.service-detail', compact('slug')); }
    public function payLater() { return view('public.pay-later'); }
    public function carLoan(Request $request)
    {
        $loanCars = LoanCar::where('is_active', true)->latest()->paginate(9);
        $selectedCarId = old('loan_car_id', $request->query('car'));
        $selectedCar = is_scalar($selectedCarId)
            ? LoanCar::where('is_active', true)->find($selectedCarId)
            : null;

        return view('public.car-loan', compact('loanCars', 'selectedCar'));
    }

    public function carLoanApply(Request $request)
    {
        $request->merge([
            'net_monthly_income' => str_replace([',', ' '], '', (string) $request->input('net_monthly_income')),
            'nin' => preg_replace('/\D/', '', (string) $request->input('nin')),
            'bvn' => preg_replace('/\D/', '', (string) $request->input('bvn')),
        ]);

        $data = $request->validate([
            'loan_car_id' => ['required', 'integer', Rule::exists('loan_cars', 'id')->where('is_active', true)],
            'applicant_type' => 'required|in:Salary Earner,Business Owner',
            'full_name' => 'required|string|max:255',
            'phone' => 'required|string|max:30',
            'email' => 'required|email|max:255',
            'dob' => 'required|date|before:today',
            'marital_status' => 'required|in:Single,Married,Divorced,Widowed',
            'nin' => 'required|digits:11',
            'bvn' => 'required|digits:11',
            'home_address' => 'required|string|max:1000',
            'office_address' => 'required|string|max:1000',
            'employer_name' => 'required|string|max:255',
            'job_title' => 'nullable|string|max:255',
            'net_monthly_income' => 'required|numeric|min:0',
            'next_of_kin_name' => 'required|string|max:255',
            'next_of_kin_phone' => 'required|string|max:30',
            'next_of_kin_email' => 'required|email|max:255',
            'next_of_kin_relationship' => 'required|string|max:100',
            'next_of_kin_address' => 'required|string|max:1000',
            'passport_photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'id_document' => 'required|file|mimes:jpg,jpeg,png,webp,pdf|max:5120',
            'utility_bill' => 'required|file|mimes:jpg,jpeg,png,webp,pdf|max:5120',
            'bank_statement' => 'required|file|mimes:jpg,jpeg,png,webp,pdf|max:5120',
            'employment_letter' => 'required_if:applicant_type,Salary Earner|nullable|file|mimes:jpg,jpeg,png,webp,pdf|max:5120',
            'office_id_card' => 'required_if:applicant_type,Salary Earner|nullable|file|mimes:jpg,jpeg,png,webp,pdf|max:5120',
            'pay_slip' => 'required_if:applicant_type,Salary Earner|nullable|file|mimes:jpg,jpeg,png,webp,pdf|max:5120',
            'business_bank_statement' => 'required_if:applicant_type,Business Owner|nullable|file|mimes:jpg,jpeg,png,webp,pdf|max:5120',
            'cac_certificate' => 'required_if:applicant_type,Business Owner|nullable|file|mimes:jpg,jpeg,png,webp,pdf|max:5120',
            'cac_form2' => 'required_if:applicant_type,Business Owner|nullable|file|mimes:jpg,jpeg,png,webp,pdf|max:5120',
            'cac_form7' => 'required_if:applicant_type,Business Owner|nullable|file|mimes:jpg,jpeg,png,webp,pdf|max:5120',
            'consent' => 'accepted',
        ]);

        $car = LoanCar::whereKey($data['loan_car_id'])->where('is_active', true)->firstOrFail();
        $data['car_interest'] = trim($car->make . ' ' . $car->model . ($car->year ? ' ' . $car->year : ''));
        $data['loan_car_price_kobo'] = $car->price_kobo;

        do {
            $data['reference'] = 'DCC-LN-' . now()->format('ymd') . '-' . strtoupper(Str::random(4));
        } while (LoanApplication::where('reference', $data['reference'])->exists());
        foreach (LoanApplication::documentFields() as $input => $column) {
            $data[$column] = $request->file($input)?->store('loan-applications', 'private');
            unset($data[$input]);
        }
        unset($data['consent']);

        $application = LoanApplication::create($data);
        $staff = User::whereIn('role', ['owner', 'accountant', 'sales_officer'])
            ->where('is_active', true)
            ->get()
            ->filter(fn (User $user) => $user->shouldShowMenu('loan_applications'));
        Notification::send($staff, new LoanApplicationSubmitted($application));

        return redirect(route('public.car-loan', ['car' => $car->id]) . '#apply')
            ->with('success', 'Thank you, ' . $application->full_name . '. Your car loan application has been received. Our team will contact you within 1–2 weeks.')
            ->with('loan_reference', $application->reference);
    }
    public function carPurchase() { return view('public.car-purchase'); }
    public function carSwap() { return view('public.car-swap'); }
    public function autoRepairs() { return view('public.auto-repairs'); }
    public function contact(Request $request)
    {
        $selectedCar = null;
        if ($request->filled('car')) {
            $data = $request->validate(['car' => 'required|integer']);
            $selectedCar = VehicleSale::where('sale_status', 'Available')->findOrFail($data['car']);
        }

        return view('public.contact', compact('selectedCar'));
    }

    public function contactStore(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:30',
            'message' => 'required|string',
            'vehicle_sale_id' => ['nullable', 'integer', Rule::exists('vehicle_sales', 'id')->where('sale_status', 'Available')],
        ]);
        $selectedCar = isset($data['vehicle_sale_id'])
            ? VehicleSale::where('sale_status', 'Available')->findOrFail($data['vehicle_sale_id'])
            : null;
        $enquiry = collect($data)->except('vehicle_sale_id')->all();
        if ($selectedCar) {
            $enquiry['vehicle'] = [
                'id' => $selectedCar->id,
                'name' => trim($selectedCar->make.' '.$selectedCar->model.' '.$selectedCar->year),
                'stock_number' => $selectedCar->stock_number,
                'image' => $selectedCar->display_image,
                'url' => route('public.car-show', $selectedCar),
            ];
        }
        \App\Models\Setting::updateOrCreate(['key' => 'enquiry_' . time()], ['value' => json_encode($enquiry), 'label' => 'Website enquiry']);
        return back()->with('success', 'Thank you, ' . $data['name'] . '. Your message has been received. Our team will contact you shortly.');
    }

    public function cars(Request $request)
    {
        $data = $request->validate([
            'q' => 'nullable|string|max:100',
        ]);
        $search = trim($data['q'] ?? '');
        $cars = VehicleSale::where('sale_status', 'Available')
            ->when($search !== '', function ($query) use ($search) {
                $term = '%'.$search.'%';
                $query->where(function ($query) use ($term) {
                    $query->where('make', 'like', $term)
                        ->orWhere('model', 'like', $term)
                        ->orWhere('year', 'like', $term)
                        ->orWhere('color', 'like', $term)
                        ->orWhere('mileage', 'like', $term)
                        ->orWhere('stock_number', 'like', $term)
                        ->orWhere('plate_number', 'like', $term)
                        ->orWhere('description', 'like', $term);
                });
            })
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('public.cars', compact('cars', 'search'));
    }

    public function carShow(VehicleSale $car)
    {
        abort_unless($car->sale_status === 'Available', 404);
        return view('public.car-show', compact('car'));
    }

    public function carPhoto(VehicleSale $car, int $index, ?string $v = null)
    {
        $paths = $car->stored_image_paths;
        $path = null;
        if ($v !== null) {
            foreach ($paths as $candidate) {
                if (substr(md5($candidate), 0, 12) === $v) {
                    $path = $candidate;
                    break;
                }
            }
            abort_if($path === null, 404);
        } else {
            abort_unless(array_key_exists($index, $paths), 404);
            $path = $paths[$index];
        }

        abort_unless(
            str_starts_with($path, 'listings/')
                && ! str_contains($path, '..')
                && ! str_contains($path, '\\'),
            404
        );

        $disk = Storage::disk('public');
        abort_unless($disk->exists($path), 404);

        $mimeType = $disk->mimeType($path);
        abort_unless(in_array($mimeType, ['image/jpeg', 'image/png', 'image/webp'], true), 404);

        return $disk->response($path, basename($path), [
            'Content-Type' => $mimeType,
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }

    public function inspection() { return view('public.inspection'); }

    public function inspectionStore(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255', 'phone' => 'required|string|max:30',
            'car_make' => 'nullable|string', 'car_model' => 'nullable|string', 'car_year' => 'nullable|integer',
            'interest' => 'nullable|string|max:255', 'inspector' => 'nullable|string|max:50',
            'preferred_date' => 'nullable|date', 'preferred_time' => 'nullable|string|max:20', 'notes' => 'nullable|string',
        ]);
        \App\Models\Setting::updateOrCreate(['key' => 'inspection_' . time()], ['value' => json_encode($data), 'label' => 'Inspection booking']);
        return back()->with('success', 'Inspection booked successfully. We will call you to confirm your slot.');
    }
}
