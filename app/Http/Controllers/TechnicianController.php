<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Technician;
use App\Models\User;
use Illuminate\Http\Request;

class TechnicianController extends Controller
{
    public function index()
    {
        $techs = Technician::withCount('assignments')->latest()->paginate(15);
        return view('technicians.index', compact('techs'));
    }

    public function create()
    {
        $users = User::where('role', 'technician')->get();
        return view('technicians.form', ['tech' => new Technician(), 'users' => $users]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'user_id' => 'nullable|exists:users,id',
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:30',
            'specialization' => 'nullable|string|max:255',
            'employment_date' => 'nullable|date',
            'status' => 'nullable|string',
        ]);
        $tech = Technician::create($data);
        return redirect()->route('technicians.index')->with('success', 'Technician added.');
    }

    public function show(Technician $technician)
    {
        $technician->load(['assignments.customer', 'assignments.vehicle']);
        $completed = $technician->assignments()->where('status', 'Delivered')->count();
        $returns = \App\Models\ReturnJob::whereIn('original_job_card_id', $technician->assignments()->pluck('id'))->count();
        return view('technicians.show', compact('technician', 'completed', 'returns'));
    }

    public function edit(Technician $technician)
    {
        $users = User::where('role', 'technician')->get();
        return view('technicians.form', ['tech' => $technician, 'users' => $users]);
    }

    public function update(Request $request, Technician $technician)
    {
        $technician->update($request->validate([
            'user_id' => 'nullable|exists:users,id',
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:30',
            'specialization' => 'nullable|string|max:255',
            'employment_date' => 'nullable|date',
            'status' => 'nullable|string',
        ]));
        return redirect()->route('technicians.show', $technician)->with('success', 'Technician updated.');
    }

    public function destroy(Technician $technician)
    {
        if ($technician->assignments()->exists()) {
            return back()->withErrors(['technician' => 'This technician has job history and cannot be deleted.']);
        }

        $old = $technician->toArray();
        AuditLog::record(auth()->user(), 'Technician Deleted', 'Technician', $technician->id, $old, null);
        $technician->delete();

        return redirect()->route('technicians.index')->with('success', 'Technician deleted.');
    }
}
