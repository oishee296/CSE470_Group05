@extends('layouts.app')

@section('title', 'Warehouse Hub Management')

@section('content')

<style>
    .warehouse-header {
        background: linear-gradient(135deg, #142d4e, #245b82);
        color: white;
        border-radius: 14px;
        padding: 28px;
        margin-bottom: 25px;
    }

    .warehouse-header p {
        color: #d5e3ef;
        margin-bottom: 0;
    }

    .warehouse-stat {
        border: none;
        border-radius: 12px;
        height: 100%;
        transition: transform 0.2s;
    }

    .warehouse-stat:hover {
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

    .warehouse-section {
        border: none;
        border-radius: 12px;
        margin-bottom: 24px;
        overflow: hidden;
    }

    .warehouse-section .card-header {
        background: #f4f7fa;
        border-bottom: 1px solid #e4eaf0;
        padding: 16px 20px;
        font-weight: 600;
        color: #203c59;
    }

    .warehouse-section .card-body {
        padding: 20px;
    }

    .action-link {
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 75px;
        border-radius: 10px;
        padding: 14px;
        text-align: center;
        font-weight: 600;
        text-decoration: none;
        transition: transform 0.2s, opacity 0.2s;
    }

    .action-link:hover {
        transform: translateY(-3px);
        opacity: 0.9;
    }

    .action-blue { background: #e5efff; color: #2456a6; }
    .action-green { background: #e3f5eb; color: #247447; }
    .action-cyan { background: #e1f5f8; color: #187181; }
    .action-yellow { background: #fff3d6; color: #896414; }
    .action-gray { background: #edf0f3; color: #495563; }
    .action-red { background: #fde8e8; color: #b52c37; }

    .warehouse-section table {
        margin-bottom: 0;
        vertical-align: middle;
    }

    .warehouse-section thead th {
        background: #f5f7fa;
        color: #40546a;
        font-size: 13px;
        white-space: nowrap;
    }

    .warehouse-section tbody td {
        color: #394b5e;
        font-size: 14px;
    }

    .subsection-title {
        color: #254766;
        font-weight: 600;
        margin: 20px 0 12px;
    }

    .empty-message {
        background: #f7f9fb;
        color: #788695;
        border-radius: 8px;
        padding: 15px;
        margin-bottom: 0;
    }
</style>

<!-- Dashboard Header -->
<div class="warehouse-header">
    <h2 class="fw-bold mb-2">Warehouse Hub Management</h2>
    <p>SHARE - Disaster Relief Management System</p>
    <p class="mt-2 small">Manage warehouses, inventory, incoming assets and storage operations.</p>
</div>

<!-- Quick Actions -->
<div class="card warehouse-section shadow-sm">
    <div class="card-header">
        Quick Actions
    </div>

    <div class="card-body">
        <div class="row g-3">

            <div class="col-6 col-md-4 col-lg-2">
                <a href="{{ route('warehouse.create') }}" class="action-link action-blue">
                    + Add Warehouse
                </a>
            </div>

            <div class="col-6 col-md-4 col-lg-2">
                <a href="{{ route('inventory.create') }}" class="action-link action-green">
                    + Add Inventory
                </a>
            </div>

            <div class="col-6 col-md-4 col-lg-2">
                <a href="{{ route('incoming-asset.create') }}" class="action-link action-cyan">
                    Record Incoming Assets
                </a>
            </div>

            <div class="col-6 col-md-4 col-lg-2">
                <a href="{{ route('locker.create') }}" class="action-link action-yellow">
                    + Add Locker
                </a>
            </div>

            <div class="col-6 col-md-4 col-lg-2">
                <a href="{{ route('locker-assignment.create') }}" class="action-link action-gray">
                    Assign Inventory
                </a>
            </div>

            <div class="col-6 col-md-4 col-lg-2">
                <a href="{{ route('expiration.index') }}" class="action-link action-red">
                    Expiry Alerts
                </a>
            </div>

            <!-- R9: Wishlist Actions -->
            <div class="col-6 col-md-4 col-lg-2">
                <a href="{{ route('wishlists.create') }}" class="action-link action-blue">
                    + Create Wishlist
                </a>
            </div>

            <div class="col-6 col-md-4 col-lg-2">
                <a href="{{ route('wishlists.index') }}" class="action-link action-green">
                    Manage Wishlists
                </a>
            </div>

            <!-- R15 Procurement Actions -->
            <div class="col-6 col-md-4 col-lg-3">
                <a href="{{ route('procurement.vendors') }}" class="action-link action-blue">
                    Supplier Management
                </a>
            </div>

            <div class="col-6 col-md-4 col-lg-3">
                <a href="{{ route('procurement.rules.create') }}" class="action-link action-green">
                    Reorder Rules
                </a>
            </div>

            <div class="col-6 col-md-4 col-lg-3">
                <a href="{{ route('procurement.orders') }}" class="action-link action-cyan">
                    Purchase Orders
                </a>
            </div>

            <div class="col-6 col-md-4 col-lg-3">
                <a href="{{ route('procurement.index') }}" class="action-link action-yellow">
                    Procurement Dashboard
                </a>
            </div>

        </div>
    </div>
</div>

<!-- Summary Cards -->
<div class="row g-3 mb-4">

    <div class="col-6 col-lg-3">
        <div class="card warehouse-stat shadow-sm p-3">
            <div class="stat-label">Total Warehouses</div>
            <div class="stat-number">{{ $totalWarehouses }}</div>
        </div>
    </div>

    <div class="col-6 col-lg-3">
        <div class="card warehouse-stat shadow-sm p-3">
            <div class="stat-label">Inventory Items</div>
            <div class="stat-number">{{ $totalInventoryItems }}</div>
        </div>
    </div>

    <div class="col-6 col-lg-3">
        <div class="card warehouse-stat shadow-sm p-3">
            <div class="stat-label">Incoming Asset Records</div>
            <div class="stat-number">{{ $totalIncomingAssets }}</div>
        </div>
    </div>

    <div class="col-6 col-lg-3">
        <div class="card warehouse-stat shadow-sm p-3">
            <div class="stat-label">Storage Lockers</div>
            <div class="stat-number">{{ $totalLockers }}</div>
        </div>
    </div>

</div>

<!-- Warehouse List -->
<div class="card warehouse-section shadow-sm">
    <div class="card-header">Warehouse List</div>

    <div class="card-body">
        @if($warehouses->isEmpty())
            <p class="empty-message">No warehouses have been added yet.</p>
        @else
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Warehouse Name</th>
                            <th>Location</th>
                            <th>Total Capacity (m³)</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($warehouses as $warehouse)
                            <tr>
                                <td>{{ $warehouse->id }}</td>
                                <td class="fw-semibold">{{ $warehouse->name }}</td>
                                <td>{{ $warehouse->location }}</td>
                                <td>{{ number_format($warehouse->total_capacity, 3) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>

<!-- Warehouse Capacity Overview -->
<div class="card warehouse-section shadow-sm">
    <div class="card-header">Warehouse Capacity Overview</div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Warehouse</th>
                        <th>Total Capacity (m³)</th>
                        <th>Used Capacity (m³)</th>
                        <th>Remaining Capacity (m³)</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($warehouses as $warehouse)
                        @php
                            $usedCapacity = 0;

                            foreach($warehouse->inventories as $inventory) {
                                $usedCapacity +=
                                    $inventory->quantity * $inventory->volume_per_unit;
                            }

                            $remainingCapacity =
                                $warehouse->total_capacity - $usedCapacity;
                        @endphp

                        <tr>
                            <td class="fw-semibold">{{ $warehouse->name }}</td>
                            <td>{{ number_format($warehouse->total_capacity, 3) }}</td>
                            <td>{{ number_format($usedCapacity, 3) }}</td>
                            <td class="fw-semibold">{{ number_format($remainingCapacity, 3) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Inventory List -->
<div class="card warehouse-section shadow-sm">
    <div class="card-header">Inventory List</div>

    <div class="card-body">
        @php
            $hasInventory = false;
        @endphp

        @foreach($warehouses as $warehouse)

            @if($warehouse->inventories->isNotEmpty())

                @php
                    $hasInventory = true;
                @endphp

                <h6 class="subsection-title">{{ $warehouse->name }}</h6>

                <div class="table-responsive mb-3">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Item Name</th>
                                <th>Quantity</th>
                                <th>Unit</th>
                                <th>Volume Per Unit (m³)</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($warehouse->inventories as $item)
                                <tr>
                                    <td>{{ $item->id }}</td>
                                    <td class="fw-semibold">{{ $item->item_name }}</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td>{{ $item->unit }}</td>
                                    <td>{{ number_format($item->volume_per_unit, 3) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

            @endif

        @endforeach

        @if(!$hasInventory)
            <p class="empty-message">No inventory items have been added yet.</p>
        @endif
    </div>
</div>

<!-- Storage Locker List -->
<div class="card warehouse-section shadow-sm">
    <div class="card-header">Storage Locker List</div>

    <div class="card-body">
        @foreach($warehouses as $warehouse)

            <h6 class="subsection-title">{{ $warehouse->name }}</h6>

            @if($warehouse->lockers->count() > 0)

                <div class="table-responsive mb-3">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Locker ID</th>
                                <th>Locker Code</th>
                                <th>Total Capacity (m³)</th>
                                <th>Used Capacity (m³)</th>
                                <th>Remaining Capacity (m³)</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($warehouse->lockers as $locker)

                                @php
                                    $usedCapacity = $locker->assignments
                                        ->sum(function ($assignment) {
                                            return $assignment->quantity_assigned *
                                                $assignment->inventory->volume_per_unit;
                                        });

                                    $remainingCapacity = $locker->capacity - $usedCapacity;
                                @endphp

                                <tr>
                                    <td>{{ $locker->id }}</td>
                                    <td class="fw-semibold">{{ $locker->locker_code }}</td>
                                    <td>{{ number_format($locker->capacity, 3) }}</td>
                                    <td>{{ number_format($usedCapacity, 3) }}</td>
                                    <td>{{ number_format($remainingCapacity, 3) }}</td>
                                </tr>

                            @endforeach
                        </tbody>
                    </table>
                </div>

            @else
                <p class="empty-message">No storage lockers added yet.</p>
            @endif

        @endforeach
    </div>
</div>

<!-- Locker Assignment History -->
<div class="card warehouse-section shadow-sm">
    <div class="card-header">Locker Assignment History</div>

    <div class="card-body">
        @if($lockerAssignments->count() > 0)

            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Assignment ID</th>
                            <th>Warehouse</th>
                            <th>Locker Code</th>
                            <th>Inventory Item</th>
                            <th>Quantity Assigned</th>
                            <th>Occupied Volume (m³)</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($lockerAssignments as $assignment)
                            <tr>
                                <td>{{ $assignment->id }}</td>
                                <td>{{ $assignment->locker->warehouse->name }}</td>
                                <td>{{ $assignment->locker->locker_code }}</td>
                                <td>{{ $assignment->inventory->item_name }}</td>
                                <td>
                                    {{ $assignment->quantity_assigned }}
                                    {{ $assignment->inventory->unit }}
                                </td>
                                <td>
                                    {{ number_format(
                                        $assignment->quantity_assigned *
                                        $assignment->inventory->volume_per_unit,
                                        3
                                    ) }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        @else
            <p class="empty-message">No locker assignments recorded yet.</p>
        @endif
    </div>
</div>

<!-- Incoming Asset History -->
<div class="card warehouse-section shadow-sm">
    <div class="card-header">Incoming Asset History</div>

    <div class="card-body">
        @if($incomingAssets->isEmpty())

            <p class="empty-message">No incoming assets have been recorded yet.</p>

        @else

            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Warehouse</th>
                            <th>Item Name</th>
                            <th>Quantity Received</th>
                            <th>Source</th>
                            <th>Received Date</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($incomingAssets as $asset)
                            <tr>
                                <td>{{ $asset->id }}</td>
                                <td>{{ $asset->inventory->warehouse->name }}</td>
                                <td>{{ $asset->inventory->item_name }}</td>
                                <td>
                                    {{ $asset->quantity_received }}
                                    {{ $asset->inventory->unit }}
                                </td>
                                <td>{{ $asset->source }}</td>
                                <td>{{ $asset->received_at->format('d M Y, h:i A') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        @endif
    </div>
</div>

@endsection