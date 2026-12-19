<?php

namespace App\Http\Controllers;

use App\Models\WarehouseHub;
use App\Models\Inventory;
use App\Models\IncomingAssetLog;
use App\Models\StorageLocker;
use App\Models\LockerAssignment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WarehouseController extends Controller
{
    public function index()
    {
        $warehouses = WarehouseHub::with([
        'inventories',
        'lockers.assignments.inventory'
        ])->get();

        $incomingAssets = IncomingAssetLog::with('inventory.warehouse')
          ->orderBy('received_at', 'desc')
          ->get();
        $totalWarehouses = WarehouseHub::count();
        $totalInventoryItems = Inventory::count();
        $totalIncomingAssets = IncomingAssetLog::count();
        $totalLockers = StorageLocker::count();
        $lockerAssignments = LockerAssignment::with([
          'locker.warehouse',
         'inventory'
          ])->get();

        return view('warehouse.inventory', compact(
            'warehouses',
            'incomingAssets',
            'totalWarehouses',
            'totalInventoryItems',
            'totalIncomingAssets',
            'totalLockers',
            'lockerAssignments'
        ));
    }
    public function create()
{
    return view('warehouse.create');
}

public function store(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'location' => 'required|string|max:255',
        'total_capacity' => 'required|numeric|min:0.01'
    ]);

    WarehouseHub::create([
        'name' => $request->name,
        'location' => $request->location,
        'total_capacity' => $request->total_capacity
    ]);

    return redirect()->route('warehouse.index')
        ->with('success', 'Warehouse added successfully!');
}

public function createInventory()
{
    $warehouses = WarehouseHub::all();

    return view('warehouse.inventory-create', compact('warehouses'));
}


public function storeInventory(Request $request)
{
    $request->validate([
        'warehouse_id' => 'required|exists:warehouse_hubs,id',
        'item_name' => 'required|string|max:255',
        'quantity' => 'required|integer|min:0',
        'unit' => 'required|string|max:255',
        'volume_per_unit' => 'required|numeric|min:0.001'
    ]);

    $success = DB::transaction(function () use ($request) {

        // Lock the warehouse before checking its capacity.
        $warehouse = WarehouseHub::whereKey($request->warehouse_id)
            ->lockForUpdate()
            ->firstOrFail();

        // Calculate the warehouse's currently occupied volume.
        $usedCapacity = $warehouse->inventories()
            ->get()
            ->sum(function ($item) {
                return $item->quantity * $item->volume_per_unit;
            });

        $newItemVolume =
            $request->quantity * $request->volume_per_unit;

        if (($usedCapacity + $newItemVolume) > $warehouse->total_capacity) {
            return false;
        }

        Inventory::create([
            'warehouse_id' => $warehouse->id,
            'item_name' => $request->item_name,
            'quantity' => $request->quantity,
            'unit' => $request->unit,
            'volume_per_unit' => $request->volume_per_unit
        ]);

        return true;
    });

    if (!$success) {
        return back()->withErrors([
            'quantity' =>
                'This warehouse does not have enough remaining capacity.'
        ])->withInput();
    }

    return redirect()->route('warehouse.index')
        ->with('success', 'Inventory item added successfully!');
}


public function createIncomingAsset()
{
    $inventories = Inventory::with('warehouse')->get();

    return view('warehouse.incoming-asset-create', compact('inventories'));
}


public function storeIncomingAsset(Request $request)
{
    $request->validate([
        'inventory_id' => 'required|exists:inventories,id',
        'quantity_received' => 'required|integer|min:1',
        'source' => 'required|string|max:255',
        'received_at' => 'required|date|after_or_equal:now'
    ]);
    $selectedInventory = Inventory::findOrFail($request->inventory_id);

    $success = DB::transaction(function () use ($request, $selectedInventory) {

        //Find the inventory to identify its warehouse.

        // Lock the warehouse so simultaneous stock updates
        // cannot use the same outdated capacity calculation.
        $warehouse = WarehouseHub::whereKey($selectedInventory->warehouse_id)
            ->lockForUpdate()
            ->firstOrFail();

        // Lock the inventory record before updating its quantity.
        $inventory = Inventory::whereKey($request->inventory_id)
            ->lockForUpdate()
            ->firstOrFail();

        // Calculate the warehouse's currently occupied volume.
        $usedCapacity = $warehouse->inventories()
            ->get()
            ->sum(function ($item) {
                return $item->quantity * $item->volume_per_unit;
            });

        $newStockVolume =
            $request->quantity_received * $inventory->volume_per_unit;

        if (($usedCapacity + $newStockVolume) > $warehouse->total_capacity) {
            return false;
        }

        // Record the incoming asset.
        IncomingAssetLog::create([
            'inventory_id' => $inventory->id,
            'quantity_received' => $request->quantity_received,
            'source' => $request->source,
            'received_at' => $request->received_at
        ]);

        // Update the inventory quantity.
        $inventory->increment('quantity', $request->quantity_received);

        return true;
    });

    if (!$success) {
        return back()->withErrors([
            'quantity_received' =>
                'This warehouse does not have enough remaining capacity.'
        ])->withInput();
    }

    return redirect()->route('warehouse.index')
        ->with('success',
            'Incoming assets recorded and inventory updated successfully!');
}


public function createLocker()
{
    $warehouses = WarehouseHub::all();

    return view('warehouse.locker-create', compact('warehouses'));
}

public function storeLocker(Request $request)
{
    $request->validate([
        'warehouse_id' => 'required|exists:warehouse_hubs,id',
        'locker_code' => 'required|string|max:255|unique:storage_lockers,locker_code',
        'capacity' => 'required|numeric|min:0.001'
    ]);

    StorageLocker::create([
        'warehouse_id' => $request->warehouse_id,
        'locker_code' => $request->locker_code,
        'capacity' => $request->capacity
    ]);

    return redirect()->route('warehouse.index')
        ->with('success', 'Storage locker added successfully!');
}

public function createLockerAssignment()
{
    $lockers = StorageLocker::with('warehouse')->get();

    $inventories = Inventory::with('warehouse')->get();

    return view('warehouse.locker-assignment-create', compact(
        'lockers',
        'inventories'
    ));
}


public function storeLockerAssignment(Request $request)
{
    $request->validate([
        'locker_id' => 'required|exists:storage_lockers,id',
        'inventory_id' => 'required|exists:inventories,id',
        'quantity_assigned' => 'required|integer|min:1'
    ]);

    // Find the locker to identify its warehouse.
    $selectedLocker = StorageLocker::findOrFail($request->locker_id);

    $result = DB::transaction(function () use ($request, $selectedLocker) {

        // Lock the warehouse first to coordinate assignment operations.
        $warehouse = WarehouseHub::whereKey($selectedLocker->warehouse_id)
            ->lockForUpdate()
            ->firstOrFail();

        // Lock the locker and inventory records.
        $locker = StorageLocker::whereKey($request->locker_id)
            ->lockForUpdate()
            ->firstOrFail();

        $inventory = Inventory::whereKey($request->inventory_id)
            ->lockForUpdate()
            ->firstOrFail();

        // Ensure both records belong to the same warehouse.
        if ($locker->warehouse_id != $inventory->warehouse_id) {
            return 'warehouse_mismatch';
        }

        // Calculate the inventory quantity already assigned.
        $alreadyAssigned = LockerAssignment::where(
            'inventory_id',
            $inventory->id
        )->sum('quantity_assigned');

        $availableQuantity = $inventory->quantity - $alreadyAssigned;

        if ($request->quantity_assigned > $availableQuantity) {
            return 'insufficient_stock';
        }

        // Calculate the locker's currently occupied volume.
        $usedCapacity = $locker->assignments()
            ->with('inventory')
            ->get()
            ->sum(function ($assignment) {
                return $assignment->quantity_assigned
                    * $assignment->inventory->volume_per_unit;
            });

        // Calculate the volume required for this assignment.
        $requiredCapacity =
            $request->quantity_assigned * $inventory->volume_per_unit;

        if (($usedCapacity + $requiredCapacity) > $locker->capacity) {
            return 'insufficient_capacity';
        }

        LockerAssignment::create([
            'locker_id' => $locker->id,
            'inventory_id' => $inventory->id,
            'quantity_assigned' => $request->quantity_assigned
        ]);

        return 'success';
    });

    if ($result !== 'success') {
        $messages = [
            'warehouse_mismatch' =>
                'The selected inventory must belong to the same warehouse as the locker.',
            'insufficient_stock' =>
                'Not enough unassigned inventory available.',
            'insufficient_capacity' =>
                'This locker does not have enough remaining capacity.'
        ];

        return back()->withErrors([
            'quantity_assigned' => $messages[$result]
        ])->withInput();
    }

    return redirect()->route('warehouse.index')
        ->with('success',
            'Inventory assigned to storage locker successfully!');
}


}
