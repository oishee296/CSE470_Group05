<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DonationController;
use App\Http\Controllers\FamilyProfileController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\ShelterController;
use App\Http\Controllers\WarehouseController;
use App\Http\Controllers\CorporateController;
use App\Http\Controllers\CorporateApprovalController;
use App\Http\Controllers\CampaignController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ExpirationController;
use App\Http\Controllers\ProcurementController;

Route::redirect('/', '/login');

// ---------- Auth ----------
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});

// ---------- R2: Family Vulnerability Tracking (Affected Citizen) ----------
Route::middleware(['auth', 'role:citizen'])
    ->prefix('profile/family')
    ->name('family.')
    ->group(function () {
        Route::get('/', [FamilyProfileController::class, 'show'])->name('show');
        Route::post('/', [FamilyProfileController::class, 'save'])->name('save');
        Route::delete('/', [FamilyProfileController::class, 'destroy'])->name('destroy');
    });

// ---------- R3: Shelter Booking & Check-in (Affected Citizen) ----------
Route::middleware(['auth', 'role:citizen'])
    ->prefix('shelters')
    ->name('shelters.')
    ->group(function () {
        Route::get('/browse', [ShelterController::class, 'browse'])->name('browse');
        Route::post('/{shelter}/book', [ShelterController::class, 'book'])->name('book');
        Route::get('/status', [ShelterController::class, 'status'])->name('status');
        Route::post('/bookings/{booking}/checkin', [ShelterController::class, 'checkIn'])->name('checkin');
        Route::delete('/bookings/{booking}', [ShelterController::class, 'cancel'])->name('cancel');
    });

// ---------- R5: Victim Feedback & Delivery Confirmation (Affected Citizen) ----------
Route::middleware(['auth', 'role:citizen'])
    ->prefix('feedback')
    ->name('feedback.')
    ->group(function () {
        Route::get('/', [FeedbackController::class, 'index'])->name('index');
        Route::post('/', [FeedbackController::class, 'store'])->name('store');
        Route::delete('/{feedback}', [FeedbackController::class, 'destroy'])->name('destroy');
    });

// ---------- F11: Warehouse Hub Management ----------
Route::middleware(['auth', 'role:logistics_manager'])->group(function () {
    // Warehouse
    Route::get('/warehouse', [WarehouseController::class, 'index'])->name('warehouse.index');
    Route::get('/warehouse/create', [WarehouseController::class, 'create'])->name('warehouse.create');
    Route::post('/warehouse', [WarehouseController::class, 'store'])->name('warehouse.store');

    // Inventory
    Route::get('/inventory/create', [WarehouseController::class, 'createInventory'])->name('inventory.create');
    Route::post('/inventory', [WarehouseController::class, 'storeInventory'])->name('inventory.store');

    // Incoming Assets
    Route::get('/incoming-assets/create', [WarehouseController::class, 'createIncomingAsset'])->name('incoming-asset.create');
    Route::post('/incoming-assets', [WarehouseController::class, 'storeIncomingAsset'])->name('incoming-asset.store');

    // Storage Lockers
    Route::get('/lockers/create', [WarehouseController::class, 'createLocker'])->name('locker.create');
    Route::post('/lockers', [WarehouseController::class, 'storeLocker'])->name('locker.store');

    // Locker Assignments
    Route::get('/locker-assignments/create', [WarehouseController::class, 'createLockerAssignment'])->name('locker-assignment.create');
    Route::post('/locker-assignments', [WarehouseController::class, 'storeLockerAssignment'])->name('locker-assignment.store');

        // R14: Perishables & Medicine Expiration Alerts
    Route::get('/expiration-alerts', [ExpirationController::class, 'index'])
        ->name('expiration.index');

    Route::get('/expiration-alerts/create', [ExpirationController::class, 'create'])
        ->name('expiration.create');

    Route::post('/expiration-alerts', [ExpirationController::class, 'store'])
        ->name('expiration.store');

});

// ---------- R15: Supplier Procurement Engine ----------
Route::middleware(['auth', 'role:logistics_manager'])
    ->prefix('procurement')
    ->name('procurement.')
    ->group(function () {

        // Procurement Dashboard
        Route::get('/', [ProcurementController::class, 'index'])
            ->name('index');

        // Supplier Management
        Route::get('/vendors', [ProcurementController::class, 'vendors'])
            ->name('vendors');

        Route::get('/vendors/create', [ProcurementController::class, 'createVendor'])
            ->name('vendors.create');

        Route::post('/vendors', [ProcurementController::class, 'storeVendor'])
            ->name('vendors.store');

        Route::post('/vendors/{id}/toggle', [ProcurementController::class, 'toggleVendor'])
        ->name('vendors.toggle');
        // Reorder Rules
        Route::get('/rules/create', [ProcurementController::class, 'createRule'])
            ->name('rules.create');

        Route::post('/rules', [ProcurementController::class, 'storeRule'])
        ->name('rules.store');

          // Purchase Orders
        Route::get('/orders/create', [ProcurementController::class, 'createOrder'])
            ->name('orders.create');

        Route::post('/orders', [ProcurementController::class, 'storeOrder'])
            ->name('orders.store');

        Route::post('/auto-reorder', [ProcurementController::class, 'autoReorder'])
            ->name('auto-reorder');

        // Purchase Order Management
        Route::get('/orders', [ProcurementController::class, 'orders'])
             ->name('orders');

          // Update Purchase Order Status
        Route::post('/orders/{id}/status', [ProcurementController::class, 'updateOrderStatus'])
            ->name('orders.status');
    });

// ---------- R6: Supply Donation Logistics ----------
Route::middleware(['auth', 'role:donor,corporate_donor'])->group(function () {

    Route::get('/donations', [DonationController::class, 'index'])
        ->name('donations.index');

    Route::get('/donations/create', [DonationController::class, 'create'])
        ->name('donations.create');

    Route::post('/donations', [DonationController::class, 'store'])
        ->name('donations.store');

    Route::get('/donations/{donation}/receipt', [DonationController::class, 'receipt'])
        ->name('donations.receipt');
});
// ---------- R8: Corporate Donor Dashboard ----------

// R8 Corporate applicant pages.
Route::middleware(['auth', 'role:corporate_donor'])->group(function () {

    Route::get('/corporate/pending', [CorporateController::class, 'pending'])
        ->name('corporate.pending');

    Route::get('/corporate/dashboard', [CorporateController::class, 'dashboard'])
        ->name('corporate.dashboard');
    Route::get('/corporate/annual-statement', [CorporateController::class, 'annualStatement'])
    ->name('corporate.annual-statement');

});

// Admin corporate application management.
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin/corporate')
    ->name('admin.corporate.')
    ->group(function () {

        Route::get('/applications', [CorporateApprovalController::class, 'index'])
            ->name('index');

        Route::post('/{profile}/approve', [CorporateApprovalController::class, 'approve'])
            ->name('approve');

        Route::post('/{profile}/reject', [CorporateApprovalController::class, 'reject'])
            ->name('reject');
    });


// ---------- R10: Campaign Creator ----------

// Only donors can create and manage campaigns
Route::middleware(['auth', 'role:donor'])->group(function () {
    Route::get('/campaigns/create', [CampaignController::class, 'create'])
        ->name('campaigns.create');

    Route::post('/campaigns', [CampaignController::class, 'store'])
        ->name('campaigns.store');

    Route::get('/campaigns/{campaign}/edit', [CampaignController::class, 'edit'])
        ->name('campaigns.edit');

    Route::put('/campaigns/{campaign}', [CampaignController::class, 'update'])
        ->name('campaigns.update');

    Route::delete('/campaigns/{campaign}', [CampaignController::class, 'destroy'])
        ->name('campaigns.destroy');
});

// All logged-in users can browse campaigns
Route::middleware('auth')->group(function () {
    Route::get('/campaigns', [CampaignController::class, 'index'])
        ->name('campaigns.index');

    Route::get('/campaigns/{campaign}', [CampaignController::class, 'show'])
        ->name('campaigns.show');
});
