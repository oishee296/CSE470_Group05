
@extends('layouts.app')

@section('title', 'Create Purchase Order')

@section('content')
<div class="container py-4">

    <div class="card shadow-sm border-0" style="border-radius:14px;">
        <div class="card-header text-white p-4"
             style="background:linear-gradient(135deg,#142d4e,#245b82);">
            <h3 class="mb-1 fw-bold">Create Purchase Order</h3>
            <p class="mb-0">Order supplies from an approved vendor.</p>
        </div>

        <div class="card-body p-4">

            @if($errors->any())
                <div class="alert alert-danger">
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('procurement.orders.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label fw-semibold">Inventory Item *</label>
                    <select name="inventory_id" class="form-select" required>
                        <option value="">Select inventory item</option>
                        @foreach($inventories as $inventory)
                            <option value="{{ $inventory->id }}"
                                {{ old('inventory_id') == $inventory->id ? 'selected' : '' }}>
                                {{ $inventory->item_name }}
                                — {{ $inventory->warehouse->name ?? 'Unknown warehouse' }}
                                ({{ $inventory->quantity }} {{ $inventory->unit }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Supplier *</label>
                    <select name="procurement_vendor_id" class="form-select" required>
                        <option value="">Select active supplier</option>
                        @foreach($vendors as $vendor)
                            <option value="{{ $vendor->id }}"
                                {{ old('procurement_vendor_id') == $vendor->id ? 'selected' : '' }}>
                                {{ $vendor->vendor_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-semibold">Quantity *</label>
                        <input type="number" name="quantity" min="1"
                               class="form-control" value="{{ old('quantity') }}" required>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-semibold">Unit Cost (৳) *</label>
                        <input type="number" name="unit_cost" min="0"
                               step="0.01" class="form-control"
                               value="{{ old('unit_cost', 0) }}" required>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-semibold">Expected Delivery</label>
                        <input type="date" name="expected_delivery_at"
                               min="{{ date('Y-m-d') }}"
                               class="form-control"
                               value="{{ old('expected_delivery_at') }}">
                    </div>
                </div>

                <div class="d-flex gap-2 mt-3">
                    <button type="submit" class="btn btn-primary px-4">
                        Create Purchase Order
                    </button>

                    <a href="{{ route('procurement.index') }}"
                       class="btn btn-outline-secondary px-4">Cancel</a>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection
