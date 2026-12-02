<?php

namespace App\Http\Controllers;

use App\Models\LoanApplication;
use Illuminate\Http\Request;

class LoanApplicationController extends Controller
{
    public function index(Request $request)
    {
        $q = LoanApplication::query();
        if ($s = $request->get('search')) {
            $q->where(fn ($w) => $w->where('reference', 'like', "%{$s}%")
                ->orWhere('full_name', 'like', "%{$s}%")
                ->orWhere('phone', 'like', "%{$s}%")
                ->orWhere('email', 'like', "%{$s}%"));
        }
        if ($st = $request->get('status')) {
            $q->where('status', $st);
        }
        $applications = $q->latest()->paginate(15)->withQueryString();
        $statuses = LoanApplication::query()->distinct()->orderBy('status')->pluck('status');

        return view('loan-applications.index', compact('applications', 'statuses'));
    }

    public function show(LoanApplication $loanApplication)
    {
        return view('loan-applications.show', ['application' => $loanApplication]);
    }

    public function document(LoanApplication $loanApplication, string $field)
    {
        $columns = LoanApplication::documentFields();
        abort_unless(isset($columns[$field]), 404);
        $path = $loanApplication->{$columns[$field]};
        abort_unless($path && \Storage::disk('private')->exists($path), 404, 'Document not found.');

        return \Storage::disk('private')->download($path);
    }

    public function updateStatus(Request $request, LoanApplication $loanApplication)
    {
        $data = $request->validate([
            'status' => 'required|in:New,Contacted,KYC In Progress,Approved,Declined',
            'admin_notes' => 'nullable|string|max:2000',
        ]);
        $loanApplication->update($data);

        return back()->with('success', 'Application ' . $loanApplication->reference . ' updated.');
    }
}
