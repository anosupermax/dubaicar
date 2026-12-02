<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\InventoryCount;
use App\Models\InventoryCountItem;
use App\Models\InventoryMovement;
use App\Models\JobCardItem;
use App\Models\Part;
use App\Models\PartCategory;
use App\Models\Supplier;
use App\Services\InventoryService;
use App\Services\Money;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InventoryController extends Controller
{
    public function parts(Request $request)
    {
        $q = Part::with(['category', 'supplier']);
        if ($s = $request->get('search')) $q->where(fn ($w) => $w->where('name', 'like', "%{$s}%")->orWhere('part_number', 'like', "%{$s}%"));
        if ($request->get('low')) $q->whereColumn('quantity', '<=', 'reorder_level');
        $parts = $q->latest()->paginate(15)->withQueryString();
        return view('inventory.parts', compact('parts'));
    }

    public function partCreate()
    {
        return view('inventory.part-form', [
            'part' => new Part(), 'categories' => PartCategory::all(), 'suppliers' => Supplier::all(),
        ]);
    }

    public function partStore(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255', 'part_number' => 'nullable|string|max:100',
            'category_id' => 'nullable|exists:part_categories,id', 'vehicle_make' => 'nullable|string|max:100',
            'vehicle_model' => 'nullable|string|max:100', 'supplier_id' => 'nullable|exists:suppliers,id',
            'cost_price' => 'required|numeric|min:0', 'selling_price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:0', 'reorder_level' => 'required|integer|min:0',
            'location' => 'nullable|string|max:100', 'is_high_risk' => 'nullable|boolean',
        ]);
        $part = Part::create([
            ...collect($data)->except(['cost_price', 'selling_price', 'is_high_risk'])->toArray(),
            'cost_price_kobo' => Money::toKobo($data['cost_price']),
            'selling_price_kobo' => Money::toKobo($data['selling_price']),
            'is_high_risk' => (bool) ($data['is_high_risk'] ?? false),
        ]);
        AuditLog::record(auth()->user(), 'Part Created', 'Part', $part->id, null, $part->toArray());
        return redirect()->route('inventory.parts')->with('success', 'Part added to inventory.');
    }

    public function partEdit(Part $part)
    {
        return view('inventory.part-form', ['part' => $part, 'categories' => PartCategory::all(), 'suppliers' => Supplier::all()]);
    }

    public function partUpdate(Request $request, Part $part)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255', 'part_number' => 'nullable|string|max:100',
            'category_id' => 'nullable|exists:part_categories,id', 'vehicle_make' => 'nullable|string|max:100',
            'vehicle_model' => 'nullable|string|max:100', 'supplier_id' => 'nullable|exists:suppliers,id',
            'cost_price' => 'required|numeric|min:0', 'selling_price' => 'required|numeric|min:0',
            'reorder_level' => 'required|integer|min:0',
            'location' => 'nullable|string|max:100', 'is_high_risk' => 'nullable|boolean',
        ]);
        $old = $part->toArray();
        $part->update([
            ...collect($data)->except(['cost_price', 'selling_price', 'is_high_risk'])->toArray(),
            'cost_price_kobo' => Money::toKobo($data['cost_price']),
            'selling_price_kobo' => Money::toKobo($data['selling_price']),
            'is_high_risk' => (bool) ($data['is_high_risk'] ?? false),
        ]);
        AuditLog::record(auth()->user(), 'Part Edited', 'Part', $part->id, $old, $part->fresh()->toArray());
        return redirect()->route('inventory.parts')->with('success', 'Part updated.');
    }

    public function partDestroy(Part $part)
    {
        $hasHistory = $part->quantity !== 0
            || $part->movements()->exists()
            || JobCardItem::where('part_id', $part->id)->exists()
            || InventoryCountItem::where('part_id', $part->id)->exists();

        if ($hasHistory) {
            return back()->withErrors(['part' => 'This part has stock, movement, job, or count history and cannot be deleted.']);
        }

        $old = $part->toArray();
        DB::transaction(function () use ($part, $old): void {
            AuditLog::record(auth()->user(), 'Part Deleted', 'Part', $part->id, $old, null);
            $part->delete();
        });

        return redirect()->route('inventory.parts')->with('success', 'Part deleted.');
    }

    public function move(Request $request, Part $part, InventoryService $service)
    {
        $data = $request->validate([
            'type' => 'required|in:Purchase,Usage,Return,Adjustment-In,Adjustment-Out,Damage,Transfer-In,Transfer-Out',
            'quantity' => 'required|integer|min:1', 'reference' => 'nullable|string|max:255', 'notes' => 'nullable|string',
            'reason' => 'required_if:type,Adjustment-In,Adjustment-Out|string|nullable',
        ]);
        try {
            $service->move($part, $data['type'], (int) $data['quantity'], ['reference' => $data['reference'] ?? null, 'notes' => ($data['notes'] ?? '') . ' Reason: ' . ($data['reason'] ?? '-')], auth()->user());
        } catch (\DomainException $e) {
            return back()->withErrors(['quantity' => $e->getMessage()]);
        }
        AuditLog::record(auth()->user(), 'Stock ' . $data['type'], 'Part', $part->id, null, $part->fresh()->toArray(), $data['reason'] ?? null);
        return back()->with('success', 'Stock movement recorded. Closing stock: ' . $part->fresh()->quantity . '.');
    }

    public function movements(Request $request)
    {
        $movements = InventoryMovement::with('part')->latest()->paginate(20);
        return view('inventory.movements', compact('movements'));
    }

    public function dailyReport(Request $request)
    {
        $date = $request->get('date', now()->toDateString());
        $parts = Part::with(['movements' => fn ($q) => $q->whereDate('created_at', $date)])->get();
        $rows = $parts->map(function ($p) use ($date) {
            $bought = (int) $p->movements->where('type', 'Purchase')->sum('quantity_change');
            $used = abs((int) $p->movements->where('type', 'Usage')->sum('quantity_change'));
            $closing = $p->quantity;
            $opening = $closing - $bought + $used;
            $jobNos = $p->movements->where('type', 'Usage')->pluck('job_card_id')->filter()->implode(', ');
            return ['name' => $p->name, 'opening' => $opening, 'bought' => $bought, 'used' => $used, 'jobs' => $jobNos, 'closing' => $closing, 'reorder' => $p->quantity <= $p->reorder_level ? 'YES — Order' : '—'];
        });
        return view('inventory.daily', compact('rows', 'date'));
    }

    public function suppliers()
    {
        return view('inventory.suppliers', [
            'suppliers' => Supplier::withCount('parts')->latest()->paginate(15),
            'categories' => PartCategory::withCount('parts')->get(),
        ]);
    }

    public function supplierStore(Request $request)
    {
        $data = $request->validate(['name' => 'required|string|max:255', 'phone' => 'nullable|string', 'email' => 'nullable|email', 'address' => 'nullable|string', 'contact_person' => 'nullable|string']);
        Supplier::create($data);
        return back()->with('success', 'Supplier added.');
    }

    public function supplierUpdate(Request $request, Supplier $supplier)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255', 'phone' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255', 'address' => 'nullable|string',
            'contact_person' => 'nullable|string|max:255',
        ]);
        $old = $supplier->toArray();
        $supplier->update($data);
        AuditLog::record(auth()->user(), 'Supplier Edited', 'Supplier', $supplier->id, $old, $supplier->fresh()->toArray());

        return back()->with('success', 'Supplier updated.');
    }

    public function supplierDestroy(Supplier $supplier)
    {
        if ($supplier->parts()->exists()) {
            return back()->withErrors(['supplier' => 'This supplier is linked to inventory parts and cannot be deleted.']);
        }

        $old = $supplier->toArray();
        AuditLog::record(auth()->user(), 'Supplier Deleted', 'Supplier', $supplier->id, $old, null);
        $supplier->delete();

        return back()->with('success', 'Supplier deleted.');
    }

    public function categoryStore(Request $request)
    {
        $data = $request->validate(['name' => 'required|string|max:255|unique:part_categories,name', 'description' => 'nullable|string']);
        PartCategory::create($data);
        return back()->with('success', 'Category added.');
    }

    public function categoryUpdate(Request $request, PartCategory $category)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255|unique:part_categories,name,' . $category->id,
            'description' => 'nullable|string',
        ]);
        $old = $category->toArray();
        $category->update($data);
        AuditLog::record(auth()->user(), 'Part Category Edited', 'PartCategory', $category->id, $old, $category->fresh()->toArray());

        return back()->with('success', 'Category updated.');
    }

    public function categoryDestroy(PartCategory $category)
    {
        if ($category->parts()->exists()) {
            return back()->withErrors(['category' => 'This category is linked to inventory parts and cannot be deleted.']);
        }

        $old = $category->toArray();
        AuditLog::record(auth()->user(), 'Part Category Deleted', 'PartCategory', $category->id, $old, null);
        $category->delete();

        return back()->with('success', 'Category deleted.');
    }

    public function counts()
    {
        $counts = InventoryCount::latest()->paginate(10);
        return view('inventory.counts', compact('counts'));
    }

    public function countCreate()
    {
        $parts = Part::orderBy('name')->get();
        return view('inventory.count-form', compact('parts'));
    }

    public function countStore(Request $request)
    {
        $data = $request->validate([
            'count_date' => 'required|date', 'manager_on_duty' => 'required|string|max:255',
            'items' => 'required|array', 'items.*.part_id' => 'required|exists:parts,id',
            'items.*.actual_quantity' => 'required|integer|min:0', 'items.*.reason' => 'nullable|string',
            'manager_notes' => 'nullable|string',
        ]);
        $count = InventoryCount::create([
            'count_date' => $data['count_date'], 'manager_on_duty' => $data['manager_on_duty'],
            'status' => 'Submitted', 'manager_notes' => $data['manager_notes'] ?? null, 'created_by' => auth()->id(),
        ]);
        foreach ($data['items'] as $item) {
            $part = Part::find($item['part_id']);
            InventoryCountItem::create([
                'inventory_count_id' => $count->id, 'part_id' => $part->id,
                'expected_quantity' => $part->quantity, 'actual_quantity' => $item['actual_quantity'],
                'difference' => $item['actual_quantity'] - $part->quantity, 'reason' => $item['reason'] ?? null,
            ]);
        }
        $shortages = $count->items()->where('difference', '<', 0)->count();
        if ($shortages > 0) {
            AuditLog::record(auth()->user(), 'Stock Shortage Alert', 'InventoryCount', $count->id, null, ['shortages' => $shortages]);
        }
        return redirect()->route('inventory.counts')->with('success', $shortages > 0 ? "Physical count saved. STOCK SHORTAGE ALERT: {$shortages} item(s) short." : 'Physical count saved. No shortages.');
    }

    public function countShow(InventoryCount $count)
    {
        $count->load('items.part');
        return view('inventory.count-show', compact('count'));
    }

    public function countVerify(Request $request, InventoryCount $count)
    {
        $data = $request->validate(['field' => 'required|in:accountant_verification,owner_review', 'text' => 'required|string']);
        $count->update([$data['field'] => $data['text'], 'status' => 'Reviewed']);
        AuditLog::record(auth()->user(), 'Inventory Count Verified', 'InventoryCount', $count->id, null, $count->fresh()->toArray());
        return back()->with('success', 'Verification recorded.');
    }
}
