<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Expense;
use App\Models\JobCard;
use App\Models\Part;
use App\Models\Payment;
use App\Models\PaymentSchedule;
use App\Models\VehicleSale;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    protected function range(Request $request): array
    {
        $preset = $request->get('preset', 'today');
        $now = now();
        return match ($preset) {
            'yesterday' => [$now->copy()->subDay()->toDateString(), $now->copy()->subDay()->toDateString()],
            'this_week' => [$now->copy()->startOfWeek()->toDateString(), $now->copy()->endOfWeek()->toDateString()],
            'this_month' => [$now->copy()->startOfMonth()->toDateString(), $now->copy()->endOfMonth()->toDateString()],
            'last_month' => [$now->copy()->subMonth()->startOfMonth()->toDateString(), $now->copy()->subMonth()->endOfMonth()->toDateString()],
            'custom' => [$request->get('from', $now->toDateString()), $request->get('to', $now->toDateString())],
            default => [$now->toDateString(), $now->toDateString()],
        };
    }

    public function financial(Request $request)
    {
        [$from, $to] = $this->range($request);
        $payments = Payment::whereBetween('payment_date', [$from, $to])->where('status', 'Confirmed')->get();
        $by = fn ($k, $v) => (int) $payments->where($k, $v)->sum('amount_kobo');
        $data = [
            'from' => $from, 'to' => $to,
            'total' => (int) $payments->sum('amount_kobo'),
            'cash' => $by('payment_method', 'Cash'), 'transfer' => $by('payment_method', 'Transfer'),
            'pos' => $by('payment_method', 'POS'), 'online' => $by('payment_method', 'Online'),
            'deposit60' => $by('payment_type', '60% Deposit'), 'balance40' => $by('payment_type', '40% Balance'),
            'full' => $by('payment_type', 'Full Service Payment'), 'carSales' => $by('payment_type', 'Car Sale'),
            'expenses' => (int) Expense::whereBetween('expense_date', [$from, $to])->sum('amount_kobo'),
            'count' => $payments->count(),
        ];
        $data['profit'] = $data['total'] - $data['expenses'];
        $data['outstanding'] = (int) PaymentSchedule::whereNotIn('status', ['Paid', 'Waived', 'Cancelled'])->get()->sum(fn ($s) => $s->amount_kobo - $s->amount_paid_kobo);
        if ($request->get('export') === 'csv') {
            $csv = "Reference,Receipt,Type,Method,Amount(NGN),Date\n";
            foreach ($payments as $p) $csv .= "{$p->payment_reference},{$p->receipt_number},{$p->payment_type},{$p->payment_method}," . ($p->amount_kobo / 100) . ",{$p->payment_date}\n";
            return response($csv, 200, ['Content-Type' => 'text/csv', 'Content-Disposition' => "attachment; filename=dcc-financial-{$from}-{$to}.csv"]);
        }
        return view('reports.financial', compact('data'));
    }

    public function workshop(Request $request)
    {
        [$from, $to] = $this->range($request);
        $jobs = JobCard::whereBetween('date_in', [$from, $to])->get();
        $data = [
            'from' => $from, 'to' => $to,
            'received' => $jobs->count(),
            'completed' => JobCard::whereBetween('actual_delivery', [$from, $to])->count(),
            'pending' => JobCard::whereIn('status', ['Received', 'Diagnosis', 'Awaiting Customer Approval', 'Awaiting Parts'])->count(),
            'returns' => \App\Models\ReturnJob::whereBetween('return_date', [$from, $to])->count(),
            'warranty' => \App\Models\WarrantyClaim::whereBetween('created_at', [$from . ' 00:00', $to . ' 23:59'])->count(),
            'byTech' => JobCard::selectRaw('technician_id, COUNT(*) as c')->whereBetween('date_in', [$from, $to])->groupBy('technician_id')->with('technician')->get(),
            'byStatus' => $jobs->groupBy('status')->map->count(),
        ];
        return view('reports.workshop', compact('data'));
    }

    public function inventory(Request $request)
    {
        $parts = Part::with('category')->get();
        $data = [
            'valuation' => (int) $parts->sum(fn ($p) => $p->quantity * $p->cost_price_kobo),
            'low' => $parts->filter(fn ($p) => $p->quantity > 0 && $p->quantity <= $p->reorder_level),
            'out' => $parts->filter(fn ($p) => $p->quantity <= 0),
            'movements' => \App\Models\InventoryMovement::with('part')->latest()->limit(50)->get(),
        ];
        if ($request->get('export') === 'csv') {
            $csv = "Part,Part No,Qty,Reorder,Cost(NGN),Value(NGN)\n";
            foreach ($parts as $p) $csv .= "\"{$p->name}\",{$p->part_number},{$p->quantity},{$p->reorder_level}," . ($p->cost_price_kobo / 100) . ',' . (($p->quantity * $p->cost_price_kobo) / 100) . "\n";
            return response($csv, 200, ['Content-Type' => 'text/csv', 'Content-Disposition' => 'attachment; filename=dcc-stock.csv']);
        }
        return view('reports.inventory', compact('data'));
    }

    public function sales(Request $request)
    {
        [$from, $to] = $this->range($request);
        $sales = VehicleSale::whereBetween('created_at', [$from . ' 00:00', $to . ' 23:59'])->get();
        $data = ['from' => $from, 'to' => $to, 'sold' => $sales->where('sale_status', 'Sold'), 'revenue' => (int) $sales->where('sale_status', 'Sold')->sum('sale_price_kobo')];
        return view('reports.sales', compact('data'));
    }

    public function daily(Request $request)
    {
        $date = $request->get('date', now()->toDateString());
        $payments = Payment::whereDate('payment_date', $date)->where('status', 'Confirmed')->get();
        $by = fn ($k, $v) => (int) $payments->where($k, $v)->sum('amount_kobo');
        $data = [
            'date' => $date, 'jobs' => JobCard::whereDate('date_in', $date)->count(),
            'total' => (int) $payments->sum('amount_kobo'),
            'deposit60' => $by('payment_type', '60% Deposit'), 'balance40' => $by('payment_type', '40% Balance'),
            'full' => $by('payment_type', 'Full Service Payment'), 'carSales' => $by('payment_type', 'Car Sale'),
            'cash' => $by('payment_method', 'Cash'), 'transfer' => $by('payment_method', 'Transfer'), 'pos' => $by('payment_method', 'POS'),
            'expenses' => (int) Expense::whereDate('expense_date', $date)->sum('amount_kobo'),
            'outstanding' => (int) PaymentSchedule::whereNotIn('status', ['Paid', 'Waived', 'Cancelled'])->get()->sum(fn ($s) => $s->amount_kobo - $s->amount_paid_kobo),
        ];
        return view('reports.daily', compact('data'));
    }

    public function workshopDaily(Request $request)
    {
        $date = $request->get('date', now()->toDateString());
        $data = [
            'date' => $date, 'manager' => $request->get('manager', ''),
            'received' => JobCard::whereDate('date_in', $date)->count(),
            'inWorkshop' => JobCard::whereNotIn('status', ['Delivered', 'Cancelled'])->count(),
            'completed' => JobCard::whereDate('actual_delivery', $date)->count(),
            'delivered' => JobCard::whereDate('delivered_at', $date)->count(),
            'awaitingParts' => JobCard::where('status', 'Awaiting Parts')->count(),
            'returns' => \App\Models\ReturnJob::whereDate('return_date', $date)->count(),
            'warranty' => \App\Models\Warranty::whereDate('created_at', $date)->count(),
            'partsUsed' => \App\Models\InventoryMovement::whereDate('created_at', $date)->where('type', 'Usage')->sum('quantity_change'),
            'dep60' => (int) Payment::whereDate('payment_date', $date)->where('payment_type', '60% Deposit')->sum('amount_kobo'),
            'bal40' => (int) Payment::whereDate('payment_date', $date)->where('payment_type', '40% Balance')->sum('amount_kobo'),
        ];
        return view('reports.workshop-daily', compact('data'));
    }
}
