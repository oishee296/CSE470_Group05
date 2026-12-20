
@extends('layouts.app')

@section('title', 'Supplier Procurement Engine')

@section('content')

<style>
    .procurement-header {
        background: linear-gradient(135deg, #142d4e, #245b82);
        color: white;
        border-radius: 14px;
        padding: 28px;
        margin-bottom: 25px;
    }

    .procurement-header p {
        color: #d5e3ef;
        margin-bottom: 0;
    }

    .procurement-stat {
        border: none;
        border-radius: 12px;
        height: 100%;
        transition: transform 0.2s;
    }

    .procurement-stat:hover {
        transform: translateY(-3px);
    }

    .stat-number {
        font-size: 30px;
        font-weight: 700;
        color: #173b5e;
    }

    .stat-label {
        color: #68788a;
        font-size: 14px;
    }

    .procurement-section {
        border: none;
        border-radius: 12px;
        margin-bottom: 22px;
    }

    .procurement-section .card-header {
        background: white;
        border-bottom: 1px solid #edf0f4;
        font-weight: 700;
        color: #173b5e;
        padding: 17px 20px;
    }

    .procurement-section .card-body {
        padding: 20px;
    }

    .procurement-table th {
        background: #f3f6fa;
        color: #526579;
        font-size: 13px;
        white-space: nowrap;
    }

    .procurement-table td {
        vertical-align: middle;
        font-size: 14px;
    }

    .procurement-btn {
        border-radius: 8px;
        padding: 9px 15px;
        font-weight: 600;
    }

    .low-stock-row {
        background: #fffaf0;
    }

    .empty-message {
        color: #8492a3;
        text-align: center;
        padding: 25px;
    }
</style>

<div class="container-fluid">

    {{-- Header --}}
    <div class="procurement-header">
        <h2 class="fw-bold mb-2">
            Supplier Procurement Engine
        </h2>

        <p>
            Manage suppliers, monitor stock levels and coordinate
            automatic procurement for essential relief materials.
        </p>
    </div>

    {{-- Quick Actions --}}
    <div class="d-flex flex-wrap gap-2 mb-4">

        <a href="{{ route('procurement.vendors.create') }}"
           class="btn btn-primary procurement-btn">
            + Add Vendor
        </a>

        <a href="{{ route('procurement.rules.create') }}"
           class="btn btn-outline-primary procurement-btn">
            + Configure Reorder Rule
        </a>

        <a href="{{ route('procurement.orders.create') }}"
           class="btn btn-outline-primary procurement-btn">
            + Create Purchase Order
        </a>

        <form action="{{ route('procurement.auto-reorder') }}"
              method="POST">
            @csrf
            <button type="submit"
                    class="btn btn-success procurement-btn">
                Check Low Stock & Generate Orders
            </button>
        </form>

    </div>

    {{-- Summary Cards --}}
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="card procurement-stat shadow-sm">
                <div class="card-body">
                    <div class="stat-label">Active Vendors</div>
                    <div class="stat-number">
                        {{ $totalVendors }}
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card procurement-stat shadow-sm">
                <div class="card-body">
                    <div class="stat-label">Total Purchase Orders</div>
                    <div class="stat-number">
                        {{ $totalOrders }}
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card procurement-stat shadow-sm">
                <div class="card-body">
                    <div class="stat-label">Items Requiring Reorder</div>
                    <div class="stat-number text-danger">
                        {{ $lowStockRules->count() }}
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- Low Stock Alerts --}}
    <div class="card procurement-section shadow-sm">

        <div class="card-header">
            <i class="bi bi-exclamation-triangle text-warning"></i>
            Low Stock & Reorder Alerts
        </div>

        <div class="card-body">

            @if($lowStockRules->isEmpty())

                <div class="empty-message">
                    <h5>No Low Stock Alerts</h5>
                    <p class="mb-0">
                        All configured inventory items are currently
                        above their minimum stock levels.
                    </p>
                </div>

            @else

                <div class="table-responsive">
                    <table class="table procurement-table table-hover">
                        <thead>
                            <tr>
                                <th>Item</th>
                                <th>Warehouse</th>
                                <th>Current Stock</th>
                                <th>Minimum Level</th>
                                <th>Reorder Quantity</th>
                                <th>Preferred Vendor</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($lowStockRules as $rule)
                                <tr class="low-stock-row">
                                    <td class="fw-semibold">
                                        {{ $rule->inventory->item_name }}
                                    </td>

                                    <td>
                                        {{ $rule->inventory->warehouse->name ?? 'N/A' }}
                                    </td>

                                    <td class="text-danger fw-bold">
                                        {{ $rule->inventory->quantity }}
                                        {{ $rule->inventory->unit }}
                                    </td>

                                    <td>
                                        {{ $rule->minimum_stock_level }}
                                    </td>

                                    <td>
                                        {{ $rule->reorder_quantity }}
                                    </td>

                                    <td>
                                        {{ $rule->vendor->vendor_name }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

            @endif

        </div>
    </div>

    {{-- Recent Purchase Orders --}}
    <div class="card procurement-section shadow-sm">

        <div class="card-header">
            Recent Purchase Orders
        </div>

        <div class="card-body">

            @if($recentOrders->isEmpty())

                <div class="empty-message">
                    <h5>No Purchase Orders Yet</h5>
                    <p class="mb-0">
                        Purchase orders will appear here once created.
                    </p>
                </div>

            @else

                <div class="table-responsive">
                    <table class="table procurement-table table-hover">
                        <thead>
                            <tr>
                                <th>Order Number</th>
                                <th>Vendor</th>
                                <th>Inventory Item</th>
                                <th>Quantity</th>
                                <th>Total Cost</th>
                                <th>Status</th>
                                <th>Expected Delivery</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($recentOrders as $order)
                                <tr>
                                    <td class="fw-semibold">
                                        {{ $order->order_number }}
                                    </td>

                                    <td>
                                        {{ $order->vendor->vendor_name }}
                                    </td>

                                    <td>
                                        {{ $order->inventory->item_name }}
                                    </td>

                                    <td>
                                        {{ $order->quantity }}
                                        {{ $order->inventory->unit }}
                                    </td>

                                    <td>
                                        ৳{{ number_format($order->total_cost, 2) }}
                                    </td>

                                    <td>
                                        @php
                                            $statusColors = [
                                                'pending' => 'warning',
                                                'ordered' => 'primary',
                                                'received' => 'success',
                                                'cancelled' => 'secondary',
                                            ];
                                        @endphp

                                        <span class="badge bg-{{ $statusColors[$order->status] ?? 'secondary' }}">
                                            {{ ucfirst($order->status) }}
                                        </span>
                                    </td>

                                    <td>
                                        {{ $order->expected_delivery_at
                                            ? $order->expected_delivery_at->format('d M Y')
                                            : 'Not specified' }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

            @endif

        </div>
    </div>

</div>

@endsection
