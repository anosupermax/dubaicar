<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Customer;
use App\Models\JobCard;
use App\Models\Part;
use App\Models\Payment;
use App\Models\Vehicle;
use App\Models\Warranty;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $s = trim($request->get('q', ''));
        $results = ['customers' => [], 'vehicles' => [], 'jobs' => [], 'payments' => [], 'warranties' => [], 'parts' => []];
        if (strlen($s) >= 2) {
            $results['customers'] = Customer::where('full_name', 'like', "%{$s}%")->orWhere('phone', 'like', "%{$s}%")->limit(10)->get();
            $results['vehicles'] = Vehicle::where('plate_number', 'like', "%{$s}%")->orWhere('vin', 'like', "%{$s}%")->limit(10)->get();
            $results['jobs'] = JobCard::where('job_card_number', 'like', "%{$s}%")->orWhere('plate_number', 'like', "%{$s}%")->limit(10)->get();
            $results['payments'] = Payment::where('payment_reference', 'like', "%{$s}%")->orWhere('receipt_number', 'like', "%{$s}%")->limit(10)->get();
            $results['warranties'] = Warranty::where('warranty_number', 'like', "%{$s}%")->limit(10)->get();
            $results['parts'] = Part::where('name', 'like', "%{$s}%")->orWhere('part_number', 'like', "%{$s}%")->limit(10)->get();
        }
        return view('search', compact('results', 's'));
    }
}
