<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DisputeController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\FinancingController;
use App\Http\Controllers\InspectionLetterController;
use App\Http\Controllers\InspectionReportController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\JobCardController;
use App\Http\Controllers\KycVerificationController;
use App\Http\Controllers\LoanApplicationController;
use App\Http\Controllers\LoanCarController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ReturnJobController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\TechnicianController;
use App\Http\Controllers\ToolController;
use App\Http\Controllers\VehicleController;
use App\Http\Controllers\WarrantyController;
use Illuminate\Support\Facades\Route;

// ---------- Public website ----------
Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/about', [PublicController::class, 'about'])->name('public.about');
Route::get('/cars', [PublicController::class, 'cars'])->name('public.cars');
Route::get('/cars/{car}/photos/{index}/{v?}', [PublicController::class, 'carPhoto'])->whereNumber('index')->where('v', '[A-Za-z0-9]+')->name('public.car-photo');
Route::get('/cars/{car}', [PublicController::class, 'carShow'])->name('public.car-show');
Route::get('/services', [PublicController::class, 'services'])->name('public.services');
Route::get('/services/{slug}', [PublicController::class, 'serviceDetail'])->name('public.service');
Route::get('/service-pay-later', [PublicController::class, 'payLater'])->name('public.pay-later');
Route::get('/car-loan', [PublicController::class, 'carLoan'])->name('public.car-loan');
Route::post('/car-loan/apply', [PublicController::class, 'carLoanApply'])->name('public.car-loan-apply')->middleware('throttle:5,1');
Route::get('/car-purchase', [PublicController::class, 'carPurchase'])->name('public.car-purchase');
Route::get('/car-swap', [PublicController::class, 'carSwap'])->name('public.car-swap');
Route::get('/auto-repairs', [PublicController::class, 'autoRepairs'])->name('public.auto-repairs');
Route::get('/contact', [PublicController::class, 'contact'])->name('public.contact');
Route::post('/contact', [PublicController::class, 'contactStore'])->name('public.contact-store');
Route::get('/inspection', [PublicController::class, 'inspection'])->name('public.inspection');
Route::post('/inspection', [PublicController::class, 'inspectionStore'])->name('public.inspection-store');
Route::get('/warranty/verify/{number}', [WarrantyController::class, 'verify'])->name('warranty.verify');
Route::get('/shared/inspection-reports/{inspectionReport}/pdf', [InspectionReportController::class, 'sharedPdf'])
    ->middleware(['signed', 'throttle:30,1'])
    ->name('shared.inspection-reports.pdf');
Route::get('/shared/inspection-letters/{inspectionLetter}/pdf', [InspectionLetterController::class, 'sharedPdf'])
    ->middleware(['signed', 'throttle:30,1'])
    ->name('shared.inspection-letters.pdf');
Route::get('/shared/loan-applications/{loanApplication}/pdf', [LoanApplicationController::class, 'sharedPdf'])
    ->middleware(['signed', 'throttle:30,1'])
    ->name('shared.loan-applications.pdf');

// ---------- Auth ----------
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post')->middleware('throttle:10,1');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ---------- Admin auth ----------
Route::get('/admin', [AuthController::class, 'showAdminLogin'])->name('admin.login');
Route::get('/admin/login', [AuthController::class, 'showAdminLogin'])->name('admin.login.form');
Route::post('/admin/login', [AuthController::class, 'adminLogin'])->name('admin.login.post')->middleware('throttle:10,1');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/search', [SearchController::class, 'index'])->name('search');

    // Customers & vehicles
    Route::resource('customers', CustomerController::class);
    Route::get('/customers/{customer}/document/{field}', [CustomerController::class, 'document'])->name('customers.document');
    Route::resource('vehicles', VehicleController::class);
    Route::get('/vehicles/{vehicle}/intake', [VehicleController::class, 'intakeCreate'])->name('vehicles.intake');
    Route::post('/vehicles/{vehicle}/intake', [VehicleController::class, 'intakeStore'])->name('vehicles.intake-store');
    Route::get('/photos/{photo}', [VehicleController::class, 'photo'])->name('photos.show');

    // Workshop
    Route::get('/workshop', [JobCardController::class, 'inWorkshop'])->name('workshop.index');
    Route::resource('jobs', JobCardController::class);
    Route::post('/jobs/{job}/status', [JobCardController::class, 'updateStatus'])->name('jobs.status');
    Route::post('/jobs/{job}/items', [JobCardController::class, 'addItem'])->name('jobs.items');
    Route::post('/jobs/{job}/qc', [JobCardController::class, 'qualityCheck'])->name('jobs.qc');
    Route::post('/jobs/{job}/deliver', [JobCardController::class, 'deliver'])->name('jobs.deliver');
    Route::resource('technicians', TechnicianController::class);

    // Finance (accountant + owner)
    Route::middleware('role:owner,accountant,workshop_manager,service_adviser')->group(function () {
        Route::resource('financing', FinancingController::class)->only(['index', 'create', 'store', 'show']);
        Route::post('/financing/{financing}/approve', [FinancingController::class, 'approve'])->name('financing.approve')->middleware('role:owner,accountant');
        Route::get('/outstanding', [FinancingController::class, 'outstanding'])->name('financing.outstanding');
        Route::resource('payments', PaymentController::class);
        Route::get('/payments/{payment}/receipt', [PaymentController::class, 'receipt'])->name('payments.receipt');
        Route::resource('expenses', ExpenseController::class)->only(['index', 'store']);
    });

    // Warranty / returns / disputes
    Route::resource('warranty', WarrantyController::class)->only(['index', 'create', 'store', 'show']);
    Route::get('/warranty/{warranty}/card', [WarrantyController::class, 'card'])->name('warranty.card');
    Route::post('/warranty/{warranty}/void', [WarrantyController::class, 'void'])->name('warranty.void')->middleware('role:owner');
    Route::get('/warranty-claims', [WarrantyController::class, 'claims'])->name('warranty.claims');
    Route::post('/warranty-claims', [WarrantyController::class, 'claimStore'])->name('warranty.claim-store');
    Route::resource('returns', ReturnJobController::class)->only(['index', 'create', 'store', 'show']);
    Route::post('/returns/{return}/classify', [ReturnJobController::class, 'classify'])->name('returns.classify');
    Route::post('/returns/{return}/resolve', [ReturnJobController::class, 'resolve'])->name('returns.resolve')->middleware('role:owner,workshop_manager');
    Route::resource('disputes', DisputeController::class)->only(['index', 'create', 'store', 'show']);
    Route::post('/disputes/{dispute}/evidence', [DisputeController::class, 'evidence'])->name('disputes.evidence');
    Route::post('/disputes/{dispute}/resolve', [DisputeController::class, 'resolve'])->name('disputes.resolve')->middleware('role:owner');

    // Inventory
    Route::middleware('role:owner,inventory_officer,workshop_manager,accountant')->group(function () {
        Route::get('/inventory/parts', [InventoryController::class, 'parts'])->name('inventory.parts');
        Route::get('/inventory/parts/create', [InventoryController::class, 'partCreate'])->name('inventory.part-create');
        Route::post('/inventory/parts', [InventoryController::class, 'partStore'])->name('inventory.part-store');
        Route::get('/inventory/parts/{part}/edit', [InventoryController::class, 'partEdit'])->name('inventory.part-edit');
        Route::put('/inventory/parts/{part}', [InventoryController::class, 'partUpdate'])->name('inventory.part-update');
        Route::delete('/inventory/parts/{part}', [InventoryController::class, 'partDestroy'])->name('inventory.part-destroy');
        Route::post('/inventory/parts/{part}/move', [InventoryController::class, 'move'])->name('inventory.move');
        Route::get('/inventory/movements', [InventoryController::class, 'movements'])->name('inventory.movements');
        Route::get('/inventory/daily', [InventoryController::class, 'dailyReport'])->name('inventory.daily');
        Route::get('/inventory/suppliers', [InventoryController::class, 'suppliers'])->name('inventory.suppliers');
        Route::post('/inventory/suppliers', [InventoryController::class, 'supplierStore'])->name('inventory.supplier-store');
        Route::put('/inventory/suppliers/{supplier}', [InventoryController::class, 'supplierUpdate'])->name('inventory.supplier-update');
        Route::delete('/inventory/suppliers/{supplier}', [InventoryController::class, 'supplierDestroy'])->name('inventory.supplier-destroy');
        Route::post('/inventory/categories', [InventoryController::class, 'categoryStore'])->name('inventory.category-store');
        Route::put('/inventory/categories/{category}', [InventoryController::class, 'categoryUpdate'])->name('inventory.category-update');
        Route::delete('/inventory/categories/{category}', [InventoryController::class, 'categoryDestroy'])->name('inventory.category-destroy');
        Route::get('/inventory/counts', [InventoryController::class, 'counts'])->name('inventory.counts');
        Route::get('/inventory/counts/create', [InventoryController::class, 'countCreate'])->name('inventory.count-create');
        Route::post('/inventory/counts', [InventoryController::class, 'countStore'])->name('inventory.count-store');
        Route::get('/inventory/counts/{count}', [InventoryController::class, 'countShow'])->name('inventory.count-show');
        Route::post('/inventory/counts/{count}/verify', [InventoryController::class, 'countVerify'])->name('inventory.count-verify');
        Route::get('/tools', [ToolController::class, 'index'])->name('tools.index');
        Route::post('/tools', [ToolController::class, 'store'])->name('tools.store');
        Route::get('/tools/{tool}/edit', [ToolController::class, 'edit'])->name('tools.edit');
        Route::put('/tools/{tool}', [ToolController::class, 'update'])->name('tools.update');
        Route::delete('/tools/{tool}', [ToolController::class, 'destroy'])->name('tools.destroy');
        Route::post('/tools/{tool}/check', [ToolController::class, 'check'])->name('tools.check');
    });

    // Car loan applications (website)
    Route::middleware('role:owner,accountant,sales_officer')->group(function () {
        Route::get('/loan-applications', [LoanApplicationController::class, 'index'])->name('loan-applications.index');
        Route::get('/loan-applications/{loanApplication}', [LoanApplicationController::class, 'show'])->name('loan-applications.show');
        Route::get('/loan-applications/{loanApplication}/document/{field}', [LoanApplicationController::class, 'document'])->name('loan-applications.document');
        Route::post('/loan-applications/{loanApplication}/status', [LoanApplicationController::class, 'updateStatus'])->name('loan-applications.status')->middleware('role:owner,accountant');
    });

    // Sales
    Route::middleware('role:owner,sales_officer,accountant')->group(function () {
        Route::get('/sales/vehicles', [SaleController::class, 'vehicles'])->name('sales.vehicles');
        Route::get('/sales/vehicles/create', [SaleController::class, 'vehicleCreate'])->name('sales.vehicle-create');
        Route::post('/sales/vehicles', [SaleController::class, 'vehicleStore'])->name('sales.vehicle-store');
        Route::get('/sales/vehicles/{vehicle}/edit', [SaleController::class, 'vehicleEdit'])->name('sales.vehicle-edit');
        Route::put('/sales/vehicles/{vehicle}', [SaleController::class, 'vehicleUpdate'])->name('sales.vehicle-update');
        Route::delete('/sales/vehicles/{vehicle}', [SaleController::class, 'vehicleDestroy'])->name('sales.vehicle-destroy');
        Route::get('/sales/vehicles/{vehicle}', [SaleController::class, 'vehicleShow'])->name('sales.vehicle-show');
        Route::post('/sales/vehicles/{vehicle}/sell', [SaleController::class, 'sell'])->name('sales.sell');
        Route::get('/sales/purchases', [SaleController::class, 'purchases'])->name('sales.purchases');
        Route::post('/sales/purchases', [SaleController::class, 'purchaseStore'])->name('sales.purchase-store');
        Route::get('/sales/purchases/{purchase}/edit', [SaleController::class, 'purchaseEdit'])->name('sales.purchase-edit');
        Route::put('/sales/purchases/{purchase}', [SaleController::class, 'purchaseUpdate'])->name('sales.purchase-update');
        Route::delete('/sales/purchases/{purchase}', [SaleController::class, 'purchaseDestroy'])->name('sales.purchase-destroy');
        Route::get('/sales/swaps', [SaleController::class, 'swaps'])->name('sales.swaps');
        Route::post('/sales/swaps', [SaleController::class, 'swapStore'])->name('sales.swap-store');
        Route::get('/sales/swaps/{swap}/edit', [SaleController::class, 'swapEdit'])->name('sales.swap-edit');
        Route::put('/sales/swaps/{swap}', [SaleController::class, 'swapUpdate'])->name('sales.swap-update');
        Route::delete('/sales/swaps/{swap}', [SaleController::class, 'swapDestroy'])->name('sales.swap-destroy');
    });

    // Reports
    Route::get('/reports/financial', [ReportController::class, 'financial'])->name('reports.financial');
    Route::get('/reports/workshop', [ReportController::class, 'workshop'])->name('reports.workshop');
    Route::get('/reports/inventory', [ReportController::class, 'inventory'])->name('reports.inventory');
    Route::get('/reports/sales', [ReportController::class, 'sales'])->name('reports.sales');
    Route::get('/reports/daily', [ReportController::class, 'daily'])->name('reports.daily');
    Route::get('/reports/workshop-daily', [ReportController::class, 'workshopDaily'])->name('reports.workshop-daily');

    // Admin / owner
    Route::middleware('role:owner')->group(function () {
        Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
        Route::get('/admin/kyc', [KycVerificationController::class, 'index'])->name('admin.kyc.index');
        Route::get('/admin/kyc/from-loan-application/{loanApplication}', [KycVerificationController::class, 'fromLoanApplication'])->name('admin.kyc.from-loan-application');
        Route::post('/admin/kyc', [KycVerificationController::class, 'verify'])->name('admin.kyc.verify');
        Route::get('/admin/kyc/{kycVerification}', [KycVerificationController::class, 'show'])->name('admin.kyc.show');
        Route::get('/admin/kyc/{kycVerification}/credit-score', [KycVerificationController::class, 'creditScore'])->name('admin.kyc.credit-score');
        Route::get('/admin/kyc/{kycVerification}/photo/{type}', [KycVerificationController::class, 'photo'])->where('type', 'bvn|nin')->name('admin.kyc.photo');
        Route::get('/admin/car-loans', [LoanCarController::class, 'index'])->name('admin.car-loans.index');
        Route::get('/admin/car-loans/create', [LoanCarController::class, 'create'])->name('admin.car-loans.create');
        Route::post('/admin/car-loans', [LoanCarController::class, 'store'])->name('admin.car-loans.store');
        Route::delete('/admin/car-loans', [LoanCarController::class, 'destroyAll'])->name('admin.car-loans.destroy-all');
        Route::get('/admin/car-loans/{loanCar}/edit', [LoanCarController::class, 'edit'])->name('admin.car-loans.edit');
        Route::put('/admin/car-loans/{loanCar}', [LoanCarController::class, 'update'])->name('admin.car-loans.update');
        Route::delete('/admin/car-loans/{loanCar}', [LoanCarController::class, 'destroy'])->name('admin.car-loans.destroy');
        Route::get('/admin/car-loans/{loanCar}/additional-payments', [LoanCarController::class, 'additionalPayments'])->name('admin.car-loans.additional-payments');
        Route::put('/admin/car-loans/{loanCar}/additional-payments', [LoanCarController::class, 'updateAdditionalPayments'])->name('admin.car-loans.additional-payments.update');
        Route::get('/admin/inspection-letters', [InspectionLetterController::class, 'index'])->name('admin.inspection-letters.index');
        Route::get('/admin/inspection-letters/create', [InspectionLetterController::class, 'create'])->name('admin.inspection-letters.create');
        Route::post('/admin/inspection-letters', [InspectionLetterController::class, 'store'])->name('admin.inspection-letters.store');
        Route::get('/admin/inspection-letters/{inspectionLetter}/edit', [InspectionLetterController::class, 'edit'])->name('admin.inspection-letters.edit');
        Route::put('/admin/inspection-letters/{inspectionLetter}', [InspectionLetterController::class, 'update'])->name('admin.inspection-letters.update');
        Route::delete('/admin/inspection-letters/{inspectionLetter}', [InspectionLetterController::class, 'destroy'])->name('admin.inspection-letters.destroy');
        Route::get('/admin/inspection-letters/{inspectionLetter}/send', [InspectionLetterController::class, 'sendForm'])->name('admin.inspection-letters.send-form');
        Route::post('/admin/inspection-letters/{inspectionLetter}/send', [InspectionLetterController::class, 'send'])->name('admin.inspection-letters.send');
        Route::get('/admin/inspection-letters/{inspectionLetter}', [InspectionLetterController::class, 'show'])->name('admin.inspection-letters.show');
        Route::get('/admin/inspection-letters/{inspectionLetter}/photo', [InspectionLetterController::class, 'photo'])->name('admin.inspection-letters.photo');
        Route::get('/admin/inspection-reports', [InspectionReportController::class, 'index'])->name('admin.inspection-reports.index');
        Route::get('/admin/inspection-reports/create', [InspectionReportController::class, 'create'])->name('admin.inspection-reports.create');
        Route::post('/admin/inspection-reports', [InspectionReportController::class, 'store'])->name('admin.inspection-reports.store');
        Route::get('/admin/inspection-reports/{inspectionReport}/edit', [InspectionReportController::class, 'edit'])->name('admin.inspection-reports.edit');
        Route::put('/admin/inspection-reports/{inspectionReport}', [InspectionReportController::class, 'update'])->name('admin.inspection-reports.update');
        Route::delete('/admin/inspection-reports/{inspectionReport}', [InspectionReportController::class, 'destroy'])->name('admin.inspection-reports.destroy');
        Route::get('/admin/inspection-reports/{inspectionReport}/send', [InspectionReportController::class, 'sendForm'])->name('admin.inspection-reports.send-form');
        Route::post('/admin/inspection-reports/{inspectionReport}/send', [InspectionReportController::class, 'send'])->name('admin.inspection-reports.send');
        Route::get('/admin/inspection-reports/{inspectionReport}', [InspectionReportController::class, 'show'])->name('admin.inspection-reports.show');
        Route::get('/admin/inspection-reports/{inspectionReport}/cover-photo', [InspectionReportController::class, 'coverPhoto'])->name('admin.inspection-reports.cover-photo');
        Route::get('/admin/inspection-reports/{inspectionReport}/key-issue-photos/{index}', [InspectionReportController::class, 'keyIssuePhoto'])->whereNumber('index')->name('admin.inspection-reports.key-issue-photo');
        Route::get('/admin/inspection-reports/{inspectionReport}/photos/{index}', [InspectionReportController::class, 'photo'])->whereNumber('index')->name('admin.inspection-reports.photo');
        Route::post('/admin/credentials', [AdminController::class, 'updateCredentials'])->name('admin.credentials');
        Route::get('/admin/users', [AdminController::class, 'users'])->name('admin.users');
        Route::get('/admin/users/create', [AdminController::class, 'userCreate'])->name('admin.user-create');
        Route::post('/admin/users', [AdminController::class, 'userStore'])->name('admin.user-store');
        Route::get('/admin/users/{user}/edit', [AdminController::class, 'userEdit'])->name('admin.user-edit');
        Route::put('/admin/users/{user}', [AdminController::class, 'userUpdate'])->name('admin.user-update');
        Route::delete('/admin/users/{user}', [AdminController::class, 'userDestroy'])->name('admin.user-destroy');
        Route::get('/admin/audit', [AdminController::class, 'audit'])->name('admin.audit');
        Route::get('/admin/settings', [AdminController::class, 'settings'])->name('admin.settings');
        Route::post('/admin/settings', [AdminController::class, 'settingsSave'])->name('admin.settings-save');
    });
    Route::get('/notifications', [AdminController::class, 'notifications'])->name('notifications');
    Route::post('/notifications/read', [AdminController::class, 'notificationsRead'])->name('notifications.read');
});
