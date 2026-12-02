<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\FinancingAgreement;
use App\Models\JobCard;
use App\Models\Part;
use App\Models\Payment;
use App\Models\PaymentSchedule;
use App\Models\VehicleSale;
use App\Models\Warranty;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $today = now()->toDateString();
        $monthStart = now()->startOfMonth()->toDateString();

        $todayRevenue = (int) Payment::whereDate('payment_date', $today)->where('status', 'Confirmed')->sum('amount_kobo');
        $todayCash = (int) Payment::whereDate('payment_date', $today)->where('payment_method', 'Cash')->where('status', 'Confirmed')->sum('amount_kobo');
        $todayTransfer = (int) Payment::whereDate('payment_date', $today)->where('payment_method', 'Transfer')->where('status', 'Confirmed')->sum('amount_kobo');
        $todayPos = (int) Payment::whereDate('payment_date', $today)->where('payment_method', 'POS')->where('status', 'Confirmed')->sum('amount_kobo');
        $monthRevenue = (int) Payment::whereDate('payment_date', '>=', $monthStart)->where('status', 'Confirmed')->sum('amount_kobo');
        $monthExpenses = (int) Expense::whereDate('expense_date', '>=', $monthStart)->sum('amount_kobo');

        $outstanding40 = (int) PaymentSchedule::whereNotIn('status', ['Paid', 'Waived', 'Cancelled'])->sum('amount_kobo')
            - (int) PaymentSchedule::whereNotIn('status', ['Paid', 'Waived', 'Cancelled'])->sum('amount_paid_kobo');
        $overdueCount = PaymentSchedule::where('status', 'Overdue')->count();
        $overdueKobo = (int) PaymentSchedule::where('status', 'Overdue')->get()->sum(fn ($s) => $s->amount_kobo - $s->amount_paid_kobo);
        $dueThisWeek = PaymentSchedule::whereBetween('due_date', [now()->toDateString(), now()->addDays(7)->toDateString()])
            ->whereNotIn('status', ['Paid', 'Waived', 'Cancelled'])->count();

        $carsInWorkshop = JobCard::whereNotIn('status', ['Delivered', 'Cancelled'])->count();
        $jobsToday = JobCard::whereDate('date_in', $today)->count();
        $jobsCompleted = JobCard::whereDate('actual_delivery', $today)->count();
        $pendingJobs = JobCard::whereIn('status', ['Received', 'Diagnosis', 'Awaiting Customer Approval', 'Awaiting Parts'])->count();
        $returnJobs = \App\Models\ReturnJob::where('status', 'Open')->count();
        $warrantyJobs = Warranty::where('status', 'Active')->count();
        $awaitingParts = JobCard::where('status', 'Awaiting Parts')->count();

        $totalParts = Part::count();
        $lowStock = Part::whereColumn('quantity', '<=', 'reorder_level')->where('quantity', '>', 0)->count();
        $outOfStock = Part::where('quantity', '<=', 0)->count();
        $inventoryValue = (int) Part::get()->sum(fn ($p) => $p->quantity * $p->cost_price_kobo);

        $carsAvailable = VehicleSale::where('sale_status', 'Available')->count();
        $carsSold = VehicleSale::where('sale_status', 'Sold')->count();
        $pendingSales = VehicleSale::where('sale_status', 'Reserved')->count();
        $salesRevenue = (int) Payment::where('payment_type', 'Car Sale')->where('status', 'Confirmed')->sum('amount_kobo');

        $active6040 = FinancingAgreement::whereIn('status', ['Approved', 'Active', 'Deposit Paid'])->count();
        $collected60 = (int) Payment::where('payment_type', '60% Deposit')->where('status', 'Confirmed')->sum('amount_kobo');

        $revenueByDay = Payment::selectRaw('DATE(payment_date) as d, SUM(amount_kobo) as total')
            ->whereDate('payment_date', '>=', now()->subDays(13)->toDateString())
            ->where('status', 'Confirmed')->groupBy('d')->orderBy('d')->pluck('total', 'd');
        $jobsByStatus = JobCard::selectRaw('status, COUNT(*) as c')->groupBy('status')->pluck('c', 'status');

        return view('dashboard', compact(
            'todayRevenue', 'todayCash', 'todayTransfer', 'todayPos', 'monthRevenue', 'monthExpenses',
            'outstanding40', 'overdueCount', 'overdueKobo', 'dueThisWeek',
            'carsInWorkshop', 'jobsToday', 'jobsCompleted', 'pendingJobs', 'returnJobs', 'warrantyJobs', 'awaitingParts',
            'totalParts', 'lowStock', 'outOfStock', 'inventoryValue',
            'carsAvailable', 'carsSold', 'pendingSales', 'salesRevenue',
            'active6040', 'collected60', 'revenueByDay', 'jobsByStatus'
        ));
    }
}
