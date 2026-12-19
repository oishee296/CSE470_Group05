
@extends('layouts.app')

@section('title', 'Create Reorder Rule')

@section('content')
<div class="container py-4">

    <div class="card shadow-sm border-0" style="border-radius:14px;">
        <div class="card-header text-white p-4"
             style="background:linear-gradient(135deg,#142d4e,#245b82);">
            <h3 class="mb-1 fw-bold">Create Reorder Rule</h3>
            <p class="mb-0">Set automatic stock replenishment conditions.</p>
        </div>

        <div class="card-body p-4">

            @if($errors->any())
                <div class="alert alert-danger">
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('procurement.rules.store') }}" method="POST">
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
                                (Stock: {{ $inventory->quantity }} {{ $inventory->unit }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Preferred Supplier *</label>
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
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Minimum Stock Level *</label>
                        <input type="number" name="minimum_stock_level"
                               class="form-control" min="0"
                               value="{{ old('minimum_stock_level') }}" required>
                        <small class="text-muted">Trigger when stock reaches this level.</small>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Reorder Quantity *</label>
                        <input type="number" name="reorder_quantity"
                               class="form-control" min="1"
                               value="{{ old('reorder_quantity') }}" required>
                        <small class="text-muted">Quantity to purchase automatically.</small>
                    </div>
                </div>

                <div class="d-flex gap-2 mt-3">
                    <button type="submit" class="btn btn-primary px-4">
                        Save Reorder Rule
                    </button>
                    <a href="{{ route('procurement.index') }}"
                       class="btn btn-outline-secondary px-4">Cancel</a>
                </div>
            </form>

        </div>
    </div>
</div>
@endsection
