
@extends('layouts.app')

@section('title', 'Purchase Order Management')

@section('content')
<div class="container py-4">

    <div class="card shadow-sm border-0 mb-4" style="border-radius:14px;">
        <div class="card-body text-white p-4"
             style="background:linear-gradient(135deg,#142d4e,#245b82); border-radius:14px;">
            <h3 class="fw-bold mb-1">Purchase Order Management</h3>
            <p class="mb-0">Track supplier orders and manage incoming relief supplies.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold mb-0">All Purchase Orders</h5>

        <a href="{{ route('procurement.orders.create') }}"
           class="btn btn-primary">
            + Create Purchase Order
        </a>
    </div>

    <div class="card shadow-sm border-0" style="border-radius:14px;">
        <div class="card-body table-responsive">

            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Order Number</th>
                        <th>Supplier</th>
                        <th>Inventory Item</th>
                        <th>Quantity</th>
                        <th>Total Cost</th>
                        <th>Expected Delivery</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($orders as $order)
                        <tr>
                            <td class="fw-semibold">{{ $order->order_number }}</td>
                            <td>{{ $order->vendor->vendor_name ?? 'Unknown' }}</td>
                            <td>{{ $order->inventory->item_name ?? 'Unknown' }}</td>
                            <td>
                                {{ $order->quantity }}
                                {{ $order->inventory->unit ?? '' }}
                            </td>
                            <td>৳{{ number_format($order->total_cost, 2) }}</td>
                            <td>
                                {{ $order->expected_delivery_at
                                    ? $order->expected_delivery_at->format('d M Y')
                                    : 'Not specified' }}
                            </td>
                            <td>
                                @php
                                    $statusColors = [
                                        'pending' => 'warning',
                                        'ordered' => 'primary',
                                        'received' => 'success',
                                        'cancelled' => 'danger',
                                    ];
                                @endphp

                                <span class="badge bg-{{ $statusColors[$order->status] ?? 'secondary' }}">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </td>
                            <td>
                                @if($order->status === 'pending')
                                    <form action="{{ route('procurement.orders.status', $order->id) }}"
                                          method="POST" class="d-inline">
                                        @csrf
                                        <input type="hidden" name="status" value="ordered">
                                        <button class="btn btn-sm btn-primary mb-1">
                                            Mark Ordered
                                        </button>
                                    </form>

                                    <form action="{{ route('procurement.orders.status', $order->id) }}"
                                          method="POST" class="d-inline">
                                        @csrf
                                        <input type="hidden" name="status" value="cancelled">
                                        <button class="btn btn-sm btn-outline-danger mb-1">
                                            Cancel
                                        </button>
                                    </form>

                                @elseif($order->status === 'ordered')
                                    <form action="{{ route('procurement.orders.status', $order->id) }}"
                                          method="POST" class="d-inline">
                                        @csrf
                                        <input type="hidden" name="status" value="received">
                                        <button class="btn btn-sm btn-success mb-1">
                                            Mark Received
                                        </button>
                                    </form>

                                    <form action="{{ route('procurement.orders.status', $order->id) }}"
                                          method="POST" class="d-inline">
                                        @csrf
                                        <input type="hidden" name="status" value="cancelled">
                                        <button class="btn btn-sm btn-outline-danger mb-1">
                                            Cancel
                                        </button>
                                    </form>

                                @else
                                    <span class="text-muted">No action available</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                No purchase orders found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </div>
    </div>

    <a href="{{ route('procurement.index') }}"
       class="btn btn-outline-secondary mt-3">
        Back to Procurement Dashboard
    </a>

</div>
@endsection
