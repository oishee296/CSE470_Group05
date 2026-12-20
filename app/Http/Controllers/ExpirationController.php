<?php

namespace App\Http\Controllers;

use App\Models\IncomingAssetLog;
use App\Models\InventoryBatch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ExpirationController extends Controller
{
    // Display expiry alerts and registered batches.
    public function index()
    {
        $batches = InventoryBatch::with(
            'incomingAssetLog.inventory.warehouse'
        )->orderBy('expiry_date')->get();

        $today = now()->startOfDay();
        $alertDate = now()->addDays(30)->endOfDay();

        $expiredBatches = $batches->filter(
            fn ($batch) => $batch->expiry_date->lt($today)
        );

        $expiringBatches = $batches->filter(
            fn ($batch) =>
                $batch->expiry_date->between($today, $alertDate)
        );

        return view('warehouse.expiration-alerts', compact(
            'batches',
            'expiredBatches',
            'expiringBatches'
        ));
    }

    // Show incoming deliveries for expiry registration.
    public function create()
    {
        $incomingAssets = IncomingAssetLog::with([
            'inventory.warehouse',
            'inventoryBatches'
        ])->latest('received_at')->get();

        return view('warehouse.expiration-create', compact(
            'incomingAssets'
        ));
    }

    // Save expiry details for an incoming delivery.
    public function store(Request $request)
    {
        $validated = $request->validate([
            'incoming_asset_log_id' => 'required|exists:incoming_asset_logs,id',
            'batch_number' => 'required|string|max:255|unique:inventory_batches,batch_number',
            'quantity' => 'required|integer|min:1',
            'expiry_date' => 'required|date',
        ]);

        DB::transaction(function () use ($validated) {
            $incomingAsset = IncomingAssetLog::whereKey(
                $validated['incoming_asset_log_id']
            )->lockForUpdate()->firstOrFail();

            $alreadyRegistered = InventoryBatch::where(
                'incoming_asset_log_id',
                $incomingAsset->id
            )->sum('quantity');

            $remainingQuantity =
                $incomingAsset->quantity_received - $alreadyRegistered;

            if ($validated['quantity'] > $remainingQuantity) {
                throw ValidationException::withMessages([
                    'quantity' =>
                        "Only {$remainingQuantity} units remain available for batch registration.",
                ]);
            }

            InventoryBatch::create($validated);
        });

        return redirect()->route('expiration.index')
            ->with('success', 'Expiry details registered successfully!');
    }
}