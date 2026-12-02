<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Tool;
use App\Models\ToolCheck;
use Illuminate\Http\Request;

class ToolController extends Controller
{
    public function index()
    {
        $tools = Tool::withCount('checks')->latest()->paginate(15);
        $todayChecked = ToolCheck::whereDate('created_at', now()->toDateString())->count();
        return view('tools.index', compact('tools', 'todayChecked'));
    }

    public function edit(Tool $tool)
    {
        return view('tools.form', compact('tool'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'tool_id' => 'required|string|max:50|unique:tools,tool_id',
            'name' => 'required|string|max:255', 'condition' => 'nullable|string',
            'assigned_to' => 'nullable|string', 'location' => 'nullable|string', 'status' => 'nullable|string',
        ]);
        Tool::create($data);
        return back()->with('success', 'Tool registered.');
    }

    public function update(Request $request, Tool $tool)
    {
        $data = $request->validate([
            'tool_id' => 'required|string|max:50|unique:tools,tool_id,' . $tool->id,
            'name' => 'required|string|max:255', 'condition' => 'nullable|string',
            'assigned_to' => 'nullable|string', 'location' => 'nullable|string',
            'status' => 'required|in:Available,In Use,Damaged,Missing,Under Repair',
        ]);
        $old = $tool->toArray();
        $tool->update($data);
        AuditLog::record(auth()->user(), 'Tool Edited', 'Tool', $tool->id, $old, $tool->fresh()->toArray());

        return redirect()->route('tools.index')->with('success', 'Tool updated.');
    }

    public function destroy(Tool $tool)
    {
        if ($tool->checks()->exists()) {
            return back()->withErrors(['tool' => 'This tool has check history and cannot be deleted.']);
        }

        $old = $tool->toArray();
        AuditLog::record(auth()->user(), 'Tool Deleted', 'Tool', $tool->id, $old, null);
        $tool->delete();

        return redirect()->route('tools.index')->with('success', 'Tool deleted.');
    }

    public function check(Request $request, Tool $tool)
    {
        $data = $request->validate(['status' => 'required|string', 'condition' => 'nullable|string', 'notes' => 'nullable|string']);
        ToolCheck::create(['tool_id' => $tool->id, 'checked_by' => auth()->id(), 'status' => $data['status'], 'condition' => $data['condition'] ?? null, 'notes' => $data['notes'] ?? null]);
        $tool->update(['status' => $data['status'], 'condition' => $data['condition'] ?? $tool->condition, 'last_checked_at' => now()]);
        AuditLog::record(auth()->user(), 'Tool Checked: ' . $data['status'], 'Tool', $tool->id, null, $tool->fresh()->toArray());
        return back()->with('success', 'Daily tool check recorded for ' . $tool->name . '.');
    }
}
