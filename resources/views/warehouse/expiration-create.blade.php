
@extends('layouts.app')

@section('title', 'Register Expiry Details')

@section('content')
<div class="container py-4">

    {{-- Page Header --}}
    <div class="card border-0 shadow-sm mb-4"
         style="background: linear-gradient(120deg, #17365d, #285b87); color: white;">
        <div class="card-body p-4">
            <span class="badge bg-light text-primary mb-2">
                INVENTORY MONITORING
            </span>

            <h2 class="fw-bold mb-2">Register Expiry Details</h2>

            <p class="mb-0 opacity-75">
                Record batch numbers, quantities and expiry dates
                for incoming inventory deliveries.
            </p>
        </div>
    </div>

    <div class="row g-4">

        {{-- Registration Form --}}
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm h-100">

                <div class="card-header bg-white border-0 p-4">
                    <h5 class="fw-bold mb-1">Batch Information</h5>
                    <p class="text-muted small mb-0">
                        Complete the details below to register an inventory batch.
                    </p>
                </div>

                <div class="card-body px-4 pb-4">

                    <form action="{{ route('expiration.store') }}"
                          method="POST">
                        @csrf

                        {{-- Incoming Delivery --}}
                        <div class="mb-4">
                            <label class="form-label fw-semibold">
                                Select Incoming Delivery
                            </label>

                            <select name="incoming_asset_log_id"
                                    class="form-select @error('incoming_asset_log_id') is-invalid @enderror"
                                    required>
                                <option value="">
                                    Choose an incoming delivery
                                </option>

                                @foreach($incomingAssets as $asset)
                                    @php
                                        $registered = $asset->inventoryBatches->sum('quantity');
                                        $remaining = $asset->quantity_received - $registered;
                                    @endphp

                                    @if($remaining > 0)
                                        <option value="{{ $asset->id }}"
                                            {{ old('incoming_asset_log_id') == $asset->id ? 'selected' : '' }}>
                                            {{ $asset->inventory->item_name }}
                                            ({{ $asset->inventory->warehouse->name }})
                                            - Received: {{ $asset->quantity_received }}
                                            - Remaining: {{ $remaining }}
                                            - {{ $asset->received_at->format('d M Y') }}
                                        </option>
                                    @endif
                                @endforeach
                            </select>

                            @error('incoming_asset_log_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                            <div class="form-text">
                                Select an existing delivery with unregistered quantity.
                            </div>
                        </div>

                        {{-- Batch Number --}}
                        <div class="mb-4">
                            <label class="form-label fw-semibold">
                                Batch Number
                            </label>

                            <input type="text"
                                   name="batch_number"
                                   class="form-control @error('batch_number') is-invalid @enderror"
                                   value="{{ old('batch_number') }}"
                                   placeholder="e.g. NAPA-2026-003"
                                   required>

                            @error('batch_number')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Batch Quantity --}}
                        <div class="mb-4">
                            <label class="form-label fw-semibold">
                                Batch Quantity
                            </label>

                            <input type="number"
                                   name="quantity"
                                   class="form-control @error('quantity') is-invalid @enderror"
                                   min="1"
                                   value="{{ old('quantity') }}"
                                   placeholder="Enter batch quantity"
                                   required>

                            @error('quantity')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                            <div class="form-text">
                                The quantity cannot exceed the remaining quantity
                                of the selected incoming delivery.
                            </div>
                        </div>

                        {{-- Expiry Date --}}
                        <div class="mb-4">
                            <label class="form-label fw-semibold">
                                Expiry Date
                            </label>

                            <input type="date"
                                   name="expiry_date"
                                   class="form-control @error('expiry_date') is-invalid @enderror"
                                   value="{{ old('expiry_date') }}"
                                   required>

                            @error('expiry_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <hr class="my-4">

                        <div class="d-flex flex-wrap gap-2">
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="bi bi-check-circle me-1"></i>
                                Register Batch
                            </button>

                            <a href="{{ route('expiration.index') }}"
                               class="btn btn-outline-secondary px-4">
                                Cancel
                            </a>
                        </div>

                    </form>
                </div>
            </div>
        </div>

        {{-- Information Panel --}}
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-body p-4">
                    <div class="rounded-circle bg-primary bg-opacity-10
                                text-primary d-inline-flex p-3 mb-3">
                        <i class="bi bi-info-circle fs-4"></i>
                    </div>

                    <h5 class="fw-bold">About Batch Registration</h5>

                    <p class="text-muted small">
                        An incoming delivery can contain multiple batches.
                        Each batch can have its own expiry date and quantity.
                    </p>

                    <hr>

                    <h6 class="fw-semibold">Example</h6>

                    <p class="small text-muted mb-2">
                        An incoming delivery contains 18 medicine packets:
                    </p>

                    <div class="d-flex justify-content-between small mb-2">
                        <span>Batch 1</span>
                        <strong>6 packets</strong>
                    </div>

                    <div class="d-flex justify-content-between small mb-2">
                        <span>Batch 2</span>
                        <strong>12 packets</strong>
                    </div>

                    <div class="d-flex justify-content-between border-top pt-2 mt-2">
                        <span class="fw-semibold">Total Registered</span>
                        <strong class="text-success">18 packets</strong>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3">
                        <i class="bi bi-bell text-warning me-2"></i>
                        Expiry Monitoring
                    </h6>

                    <p class="small text-muted mb-2">
                        <span class="badge bg-danger">Expired</span>
                        Past the expiry date.
                    </p>

                    <p class="small text-muted mb-2">
                        <span class="badge bg-warning text-dark">Expiring Soon</span>
                        Expires within 30 days.
                    </p>

                    <p class="small text-muted mb-0">
                        <span class="badge bg-success">Safe</span>
                        Expires after 30 days.
                    </p>
                </div>
            </div>
        </div>

    </div>

    {{-- Navigation --}}
    <div class="mt-4">
        <a href="{{ route('expiration.index') }}"
           class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>
            Back to Expiry Dashboard
        </a>
    </div>

</div>
@endsection
