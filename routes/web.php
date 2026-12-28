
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
use App\Http\Controllers\CampaignContributionController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\DonatedItemController;
use App\Http\Controllers\FundController;
use App\Http\Controllers\ExpirationController;
use App\Http\Controllers\ProcurementController;
use Illuminate\Support\Facades\Route;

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

// ---------- R2: Family Vulnerability Tracking ----------
Route::middleware(['auth', 'role:citizen'])
    ->prefix('profile/family')
    ->name('family.')
    ->group(function () {
        Route::get('/', [FamilyProfileController::class, 'show'])->name('show');
        Route::post('/', [FamilyProfileController::class, 'save'])->name('save');
        Route::delete('/', [FamilyProfileController::class, 'destroy'])->name('destroy');
    });

// ---------- R3: Shelter Booking ----------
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

// ---------- R5: Victim Feedback ----------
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

    Route::get('/warehouse', [WarehouseController::class, 'index'])->name('warehouse.index');
    Route::get('/warehouse/create', [WarehouseController::class, 'create'])->name('warehouse.create');
    Route::post('/warehouse', [WarehouseController::class, 'store'])->name('warehouse.store');

    Route::get('/inventory/create', [WarehouseController::class, 'createInventory'])->name('inventory.create');
    Route::post('/inventory', [WarehouseController::class, 'storeInventory'])->name('inventory.store');

    Route::get('/incoming-assets/create', [WarehouseController::class, 'createIncomingAsset'])->name('incoming-asset.create');
    Route::post('/incoming-assets', [WarehouseController::class, 'storeIncomingAsset'])->name('incoming-asset.store');

    Route::get('/lockers/create', [WarehouseController::class, 'createLocker'])->name('locker.create');
    Route::post('/lockers', [WarehouseController::class, 'storeLocker'])->name('locker.store');

    Route::get('/locker-assignments/create', [WarehouseController::class, 'createLockerAssignment'])->name('locker-assignment.create');
    Route::post('/locker-assignments', [WarehouseController::class, 'storeLockerAssignment'])->name('locker-assignment.store');

    // ---------- R14: Perishables & Medicine Expiration Alerts ----------
    Route::get('/expiration-alerts', [ExpirationController::class, 'index'])
        ->name('expiration.index');

    Route::get('/expiration-alerts/create', [ExpirationController::class, 'create'])
        ->name('expiration.create');

    Route::post('/expiration-alerts', [ExpirationController::class, 'store'])
        ->name('expiration.store');

    // ---------- R9: Logistics Managers Create and Manage Wishlists ----------
    Route::get('/wishlists/create', [WishlistController::class, 'create'])
        ->name('wishlists.create');

    Route::post('/wishlists', [WishlistController::class, 'store'])
        ->name('wishlists.store');

    Route::get('/wishlists/{wishlist}/items/create', [WishlistController::class, 'createItem'])
        ->name('wishlists.items.create');

    Route::post('/wishlists/{wishlist}/items', [WishlistController::class, 'storeItem'])
        ->name('wishlists.items.store');

    // ---------- R15: Supplier Procurement Engine ----------
    Route::prefix('procurement')
        ->name('procurement.')
        ->group(function () {

            Route::get('/', [ProcurementController::class, 'index'])
                ->name('index');

            Route::get('/vendors', [ProcurementController::class, 'vendors'])
                ->name('vendors');

            Route::get('/vendors/create', [ProcurementController::class, 'createVendor'])
                ->name('vendors.create');

            Route::post('/vendors', [ProcurementController::class, 'storeVendor'])
                ->name('vendors.store');

            Route::post('/vendors/{id}/toggle', [ProcurementController::class, 'toggleVendor'])
                ->name('vendors.toggle');

            Route::get('/rules/create', [ProcurementController::class, 'createRule'])
                ->name('rules.create');

            Route::post('/rules', [ProcurementController::class, 'storeRule'])
                ->name('rules.store');

            Route::get('/orders/create', [ProcurementController::class, 'createOrder'])
                ->name('orders.create');

            Route::post('/orders', [ProcurementController::class, 'storeOrder'])
                ->name('orders.store');

            Route::post('/auto-reorder', [ProcurementController::class, 'autoReorder'])
                ->name('auto-reorder');

            Route::get('/orders', [ProcurementController::class, 'orders'])
                ->name('orders');

            Route::post('/orders/{id}/status', [ProcurementController::class, 'updateOrderStatus'])
                ->name('orders.status');
        });
});

// ---------- R9: Shared Wishlist Pages ----------
Route::middleware([
    'auth',
    'role:logistics_manager,donor,corporate_donor'
])->group(function () {

    Route::get('/wishlists', [WishlistController::class, 'index'])
        ->name('wishlists.index');

    Route::get('/wishlists/{wishlist}', [WishlistController::class, 'show'])
        ->name('wishlists.show');
});

// ---------- R6: Supply Donation Logistics ----------
Route::middleware(['auth', 'role:donor,corporate_donor'])->group(function () {

    Route::get('/donations', [DonationController::class, 'index'])->name('donations.index');
    Route::get('/donations/create', [DonationController::class, 'create'])->name('donations.create');
    Route::post('/donations', [DonationController::class, 'store'])->name('donations.store');

    Route::get('/donations/{donation}/receipt', [DonationController::class, 'receipt'])
        ->name('donations.receipt');

    Route::get('/my-donated-items', [DonatedItemController::class, 'index'])
        ->name('donated-items.index');
});

// ---------- R8: Corporate Donor Dashboard ----------
Route::middleware(['auth', 'role:corporate_donor'])->group(function () {

    Route::get('/corporate/pending', [CorporateController::class, 'pending'])->name('corporate.pending');
    Route::get('/corporate/dashboard', [CorporateController::class, 'dashboard'])->name('corporate.dashboard');

    Route::get('/corporate/annual-statement', [CorporateController::class, 'annualStatement'])
        ->name('corporate.annual-statement');
});

// ---------- Admin Corporate Application Management ----------
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin/corporate')
    ->name('admin.corporate.')
    ->group(function () {

        Route::get('/applications', [CorporateApprovalController::class, 'index'])->name('index');
        Route::post('/{profile}/approve', [CorporateApprovalController::class, 'approve'])->name('approve');
        Route::post('/{profile}/reject', [CorporateApprovalController::class, 'reject'])->name('reject');
    });

// ---------- R9: Individual and Corporate Donor Wishlist Matching ----------
Route::middleware([
    'auth',
    'role:donor,corporate_donor'
])->group(function () {

    Route::get('/wishlists/items/{item}/match', [WishlistController::class, 'createMatch'])
        ->name('wishlists.items.match');

    Route::post('/wishlists/items/{item}/match', [WishlistController::class, 'storeMatch'])
        ->name('wishlists.items.match.store');
});

// ---------- R10: Campaign Creator ----------
Route::middleware(['auth', 'role:donor'])->group(function () {

    Route::get('/campaigns/create', [CampaignController::class, 'create'])->name('campaigns.create');
    Route::post('/campaigns', [CampaignController::class, 'store'])->name('campaigns.store');
    Route::get('/campaigns/{campaign}/edit', [CampaignController::class, 'edit'])->name('campaigns.edit');
    Route::put('/campaigns/{campaign}', [CampaignController::class, 'update'])->name('campaigns.update');
    Route::delete('/campaigns/{campaign}', [CampaignController::class, 'destroy'])->name('campaigns.destroy');
});

// ---------- R7: Financial Pledge & Micro-Funding ----------

// Public payment gateway callbacks
Route::post('/funds/success', [FundController::class, 'success'])
    ->name('funds.success');

Route::post('/funds/fail', [FundController::class, 'fail'])
    ->name('funds.fail');

Route::post('/funds/cancel', [FundController::class, 'cancel'])
    ->name('funds.cancel');

Route::post('/funds/ipn', [FundController::class, 'ipn'])
    ->name('funds.ipn');

// Donor funding pages
Route::middleware(['auth', 'role:donor,corporate_donor'])->group(function () {

    Route::get('/funds', [FundController::class, 'index'])
        ->name('funds.index');

    Route::get('/funds/create', [FundController::class, 'create'])
        ->name('funds.create');

    Route::post('/funds', [FundController::class, 'store'])
        ->name('funds.store');

    Route::get('/my-funds', [FundController::class, 'history'])
        ->name('funds.history');
});

// ---------- R10: Campaign Contributions ----------
Route::middleware(['auth', 'role:donor,corporate_donor'])->group(function () {

    Route::get('/campaigns/{campaign}/contribute', [
        CampaignContributionController::class,
        'create'
    ])->name('campaigns.contribute');

    Route::post('/campaign-items/{item}/contribute', [
        CampaignContributionController::class,
        'store'
    ])->name('campaigns.contribute.store');
});

// ---------- All Logged-in Users Can Browse Campaigns ----------
Route::middleware('auth')->group(function () {

    Route::get('/campaigns', [CampaignController::class, 'index'])->name('campaigns.index');
    Route::get('/campaigns/{campaign}', [CampaignController::class, 'show'])->name('campaigns.show');
});
