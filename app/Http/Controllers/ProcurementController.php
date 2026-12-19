<?php

namespace App\Http\Controllers;

use App\Models\ProcurementVendor;
use App\Models\ProcurementPurchaseOrder;
use App\Models\ProcurementReorderRule;
use App\Models\Inventory;
use Illuminate\Http\Request;
use App\Models\IncomingAssetLog;
use Illuminate\Support\Facades\DB;

class ProcurementController extends Controller
{
    // Procurement dashboard
    public function index()
    {
        $totalVendors = ProcurementVendor::where('is_active', true)->count();

        $totalOrders = ProcurementPurchaseOrder::count();

        $lowStockRules = ProcurementReorderRule::with([
            'inventory.warehouse',
            'vendor'
        ])
        ->where('is_active', true)
        ->whereHas('inventory', function ($query) {
            $query->whereColumn(
                'inventories.quantity',
                '<=',
                'procurement_reorder_rules.minimum_stock_level'
            );
        })
        ->get();

        $recentOrders = ProcurementPurchaseOrder::with([
            'vendor',
            'inventory.warehouse'
        ])
        ->latest()
        ->take(8)
        ->get();

        return view('procurement.orders', compact(
            'totalVendors',
            'totalOrders',
            'lowStockRules',
            'recentOrders'
        ));
    }

    // Display all suppliers
    public function vendors()
    {
        $vendors = ProcurementVendor::latest()->get();

        return view('procurement.vendors', compact('vendors'));
    }

    // Display supplier registration form
    public function createVendor()
    {
        return view('procurement.vendor-create');
    }

    // Save a new supplier
    public function storeVendor(Request $request)
    {
        $validated = $request->validate([
            'vendor_name' => 'required|string|max:255',
            'contact_person' => 'required|string|max:255',
            'phone' => 'required|string|max:30',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string',
        ]);

        ProcurementVendor::create($validated);

        return redirect()
            ->route('procurement.vendors')
            ->with('success', 'Supplier registered successfully!');
    }

    // Activate or deactivate a supplier
public function toggleVendor($id)
{
    $vendor = ProcurementVendor::findOrFail($id);

    $vendor->is_active = !$vendor->is_active;
    $vendor->save();

    $message = $vendor->is_active
        ? 'Supplier activated successfully!'
        : 'Supplier deactivated successfully!';

    return redirect()
        ->route('procurement.vendors')
        ->with('success', $message);
}

// Display reorder rule form
public function createRule()
{
    $inventories = Inventory::with('warehouse')->orderBy('item_name')->get();

    $vendors = ProcurementVendor::where('is_active', true)
        ->orderBy('vendor_name')
        ->get();

    return view('procurement.rule-create', compact(
        'inventories',
        'vendors'
    ));
}

// Save reorder rule
public function storeRule(Request $request)
{
    $validated = $request->validate([
        'inventory_id' => 'required|exists:inventories,id|unique:procurement_reorder_rules,inventory_id',
        'procurement_vendor_id' => [
            'required',
            'exists:procurement_vendors,id',
            function ($attribute, $value, $fail) {
                $vendor = ProcurementVendor::find($value);

                if (!$vendor || !$vendor->is_active) {
                    $fail('Please select an active supplier.');
                }
            },
        ],
        'minimum_stock_level' => 'required|integer|min:0',
        'reorder_quantity' => 'required|integer|min:1',
    ]);

    ProcurementReorderRule::create($validated);

    return redirect()
        ->route('procurement.index')
        ->with('success', 'Reorder rule created successfully!');
}

// Display purchase order form
public function createOrder()
{
    $inventories = Inventory::with('warehouse')
        ->orderBy('item_name')
        ->get();

    $vendors = ProcurementVendor::where('is_active', true)
        ->orderBy('vendor_name')
        ->get();

    return view('procurement.order-create', compact(
        'inventories',
        'vendors'
    ));
}

// Save a new purchase order
public function storeOrder(Request $request)
{
    $validated = $request->validate([
        'inventory_id' => 'required|exists:inventories,id',
        'procurement_vendor_id' => 'required|exists:procurement_vendors,id',
        'quantity' => 'required|integer|min:1',
        'unit_cost' => 'required|numeric|min:0',
        'expected_delivery_at' => 'nullable|date|after_or_equal:today',
    ]);

    $vendor = ProcurementVendor::findOrFail(
        $validated['procurement_vendor_id']
    );

    if (!$vendor->is_active) {
        return back()
            ->withInput()
            ->withErrors(['procurement_vendor_id' => 'Please select an active supplier.']);
    }

    $validated['order_number'] = 'PO-' . now()->format('YmdHis') . '-' . random_int(100, 999);
    $validated['total_cost'] = $validated['quantity'] * $validated['unit_cost'];
    $validated['status'] = 'pending';

    ProcurementPurchaseOrder::create($validated);

    return redirect()
        ->route('procurement.index')
        ->with('success', 'Purchase order created successfully!');
}

// Automatically generate purchase orders for low-stock items
public function autoReorder()
{
    $rules = ProcurementReorderRule::with(['inventory', 'vendor'])
        ->where('is_active', true)
        ->whereHas('inventory', function ($query) {
            $query->whereColumn(
                'inventories.quantity',
                '<=',
                'procurement_reorder_rules.minimum_stock_level'
            );
        })
        ->get();

    $created = 0;

    foreach ($rules as $rule) {

        // Skip if an active order already exists for this inventory
        $existingOrder = ProcurementPurchaseOrder::where(
            'inventory_id',
            $rule->inventory_id
        )
        ->whereIn('status', ['pending', 'ordered'])
        ->exists();

        if ($existingOrder || !$rule->vendor || !$rule->vendor->is_active) {
            continue;
        }

        ProcurementPurchaseOrder::create([
            'order_number' => 'PO-' . now()->format('YmdHis') . '-' . random_int(100, 999),
            'procurement_vendor_id' => $rule->procurement_vendor_id,
            'inventory_id' => $rule->inventory_id,
            'quantity' => $rule->reorder_quantity,
            'unit_cost' => 0,
            'total_cost' => 0,
            'status' => 'pending',
        ]);

        $created++;
    }

    return redirect()
        ->route('procurement.index')
        ->with('success', $created . ' automatic purchase order(s) generated.');
}

// Display all purchase orders
public function orders()
{
    $orders = ProcurementPurchaseOrder::with([
        'vendor',
        'inventory'
    ])
    ->latest()
    ->get();

    return view('procurement.order-list', compact('orders'));
}


// Update purchase order status and receive inventory
public function updateOrderStatus(Request $request, $id)
{
    $validated = $request->validate([
        'status' => 'required|in:ordered,received,cancelled',
    ]);

    DB::transaction(function () use ($id, $validated) {

        $order = ProcurementPurchaseOrder::lockForUpdate()
            ->findOrFail($id);

        $newStatus = $validated['status'];

        // Only pending orders can be ordered or cancelled
        if ($order->status === 'pending') {
            if (!in_array($newStatus, ['ordered', 'cancelled'])) {
                abort(422, 'Invalid order status transition.');
            }
        }

        // Only ordered orders can be received or cancelled
        elseif ($order->status === 'ordered') {
            if (!in_array($newStatus, ['received', 'cancelled'])) {
                abort(422, 'Invalid order status transition.');
            }
        } else {
            abort(422, 'This purchase order has already been completed or cancelled.');
        }

        if ($newStatus === 'ordered') {
            $order->status = 'ordered';
            $order->ordered_at = now();
        }

        elseif ($newStatus === 'received') {

            $inventory = Inventory::lockForUpdate()
                ->findOrFail($order->inventory_id);

            // Increase warehouse stock
            $inventory->quantity += $order->quantity;
            $inventory->save();

            // Record incoming supplies
            IncomingAssetLog::create([
                'inventory_id' => $inventory->id,
                'quantity_received' => $order->quantity,
                'source' => 'Purchase Order ' . $order->order_number,
                'received_at' => now(),
            ]);

            $order->status = 'received';
            $order->received_at = now();
        }

        else {
            $order->status = 'cancelled';
        }

        $order->save();
    });

    return redirect()
        ->route('procurement.orders')
        ->with('success', 'Purchase order status updated successfully!');
}

}
