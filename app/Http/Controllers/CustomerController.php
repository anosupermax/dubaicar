<?php

namespace App\Http\Controllers;

use App\Http\Requests\CustomerRequest;
use App\Models\AuditLog;
use App\Models\Customer;
use App\Models\Dispute;
use App\Models\VehicleSwap;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $q = Customer::query();
        if ($s = $request->get('search')) {
            $q->where(fn ($w) => $w->where('full_name', 'like', "%{$s}%")->orWhere('phone', 'like', "%{$s}%")->orWhere('email', 'like', "%{$s}%"));
        }
        $customers = $q->withCount(['vehicles', 'jobCards'])->latest()->paginate(15)->withQueryString();
        return view('customers.index', compact('customers'));
    }

    public function create() { return view('customers.form', ['customer' => new Customer()]); }

    public function store(CustomerRequest $request)
    {
        $data = $request->validated();
        $data['id_document_path'] = $request->file('id_document')?->store('customer-docs', 'private');
        $data['proof_of_address_path'] = $request->file('proof_of_address')?->store('customer-docs', 'private');
        $data['guarantor_id_path'] = $request->file('guarantor_id')?->store('customer-docs', 'private');
        $data['created_by'] = auth()->id();
        $customer = Customer::create($data);
        AuditLog::record(auth()->user(), 'Customer Created', 'Customer', $customer->id, null, $customer->toArray());
        return redirect()->route('customers.show', $customer)->with('success', 'Customer added successfully.');
    }

    public function show(Customer $customer)
    {
        $customer->load(['vehicles', 'jobCards.vehicle', 'payments', 'financingAgreements', 'warranties']);
        $totalPaid = (int) $customer->payments()->where('status', 'Confirmed')->sum('amount_kobo');
        $outstanding = (int) $customer->financingAgreements()->with('schedules')->get()
            ->flatMap->schedules->filter(fn ($s) => ! in_array($s->status, ['Paid', 'Waived', 'Cancelled']))
            ->sum(fn ($s) => $s->amount_kobo - $s->amount_paid_kobo);
        return view('customers.show', compact('customer', 'totalPaid', 'outstanding'));
    }

    public function edit(Customer $customer) { return view('customers.form', compact('customer')); }

    public function update(CustomerRequest $request, Customer $customer)
    {
        $old = $customer->toArray();
        $data = $request->validated();
        foreach (['id_document' => 'id_document_path', 'proof_of_address' => 'proof_of_address_path', 'guarantor_id' => 'guarantor_id_path'] as $input => $col) {
            if ($request->hasFile($input)) $data[$col] = $request->file($input)->store('customer-docs', 'private');
            unset($data[$input]);
        }
        $customer->update($data);
        AuditLog::record(auth()->user(), 'Customer Edited', 'Customer', $customer->id, $old, $customer->fresh()->toArray());
        return redirect()->route('customers.show', $customer)->with('success', 'Customer updated successfully.');
    }

    public function destroy(Request $request, Customer $customer)
    {
        $request->validate(['reason' => 'required|string|min:5']);
        $hasLinkedRecords = $customer->vehicles()->exists()
            || $customer->jobCards()->exists()
            || $customer->payments()->exists()
            || $customer->financingAgreements()->exists()
            || $customer->warranties()->exists()
            || $customer->returnJobs()->exists()
            || $customer->documents()->exists()
            || $customer->vehicleSales()->exists()
            || Dispute::where('customer_id', $customer->id)->exists()
            || VehicleSwap::where('customer_id', $customer->id)->exists();

        if ($hasLinkedRecords) {
            return back()->withErrors(['customer' => 'This customer has linked vehicle, service, finance, or case history and cannot be deleted.']);
        }

        $old = $customer->toArray();
        $customer->delete();
        AuditLog::record(auth()->user(), 'Customer Deleted', 'Customer', $old['id'], $old, null, $request->reason);
        return redirect()->route('customers.index')->with('success', 'Customer deleted. Action logged.');
    }

    public function document(Customer $customer, string $field)
    {
        $allowed = ['id_document_path', 'proof_of_address_path', 'guarantor_id_path'];
        abort_unless(in_array($field, $allowed), 404);
        $path = $customer->{$field};
        abort_unless($path && \Storage::disk('private')->exists($path), 404, 'Document not found.');
        return \Storage::disk('private')->download($path);
    }
}
