
@extends('layouts.app')

@section('title', 'Perishables & Medicine Expiry Alerts')

@section('content')
<div class="container py-4">

    {{-- Dashboard Header --}}
    <div class="card border-0 shadow-sm mb-4"
         style="background: linear-gradient(120deg, #17365d, #285b87); color: white;">
        <div class="card-body p-4">
            <div class="d-flex flex-column flex-md-row
                        justify-content-between align-items-md-center gap-3">

                <div>
                    <span class="badge bg-light text-primary mb-2">
                        INVENTORY MONITORING
                    </span>

                    <h2 class="fw-bold mb-2">
                        Expiry Alert Dashboard
                    </h2>

                    <p class="mb-0 opacity-75">
                        Monitor perishable goods and medicine batches
                        to prevent expired stock from going unnoticed.
                    </p>
                </div>

                <a href="{{ route('expiration.create') }}"
                   class="btn btn-light fw-semibold px-4 py-2">
                    + Register Expiry Details
                </a>

            </div>
        </div>
    </div>

    {{-- Summary Cards --}}
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between
                                align-items-center">
                        <div>
                            <p class="text-muted mb-2">
                                Total Registered Batches
                            </p>
                            <h2 class="fw-bold mb-0">
                                {{ $batches->count() }}
                            </h2>
                        </div>

                        <div class="rounded-circle p-3 bg-primary bg-opacity-10
                                    text-primary">
                            <i class="bi bi-box-seam fs-3"></i>
                        </div>
                    </div>

                    <div class="progress mt-3" style="height: 5px;">
                        <div class="progress-bar bg-primary"
                             style="width: 100%"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between
                                align-items-center">
                        <div>
                            <p class="text-muted mb-2">
                                Expired Batches
                            </p>
                            <h2 class="fw-bold text-danger mb-0">
                                {{ $expiredBatches->count() }}
                            </h2>
                        </div>

                        <div class="rounded-circle p-3 bg-danger bg-opacity-10
                                    text-danger">
                            <i class="bi bi-exclamation-octagon fs-3"></i>
                        </div>
                    </div>

                    <small class="text-muted d-block mt-3">
                        Requires immediate attention
                    </small>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between
                                align-items-center">
                        <div>
                            <p class="text-muted mb-2">
                                Expiring Within 30 Days
                            </p>
                            <h2 class="fw-bold text-warning mb-0">
                                {{ $expiringBatches->count() }}
                            </h2>
                        </div>

                        <div class="rounded-circle p-3 bg-warning bg-opacity-10
                                    text-warning">
                            <i class="bi bi-clock-history fs-3"></i>
                        </div>
                    </div>

                    <small class="text-muted d-block mt-3">
                        Requires timely monitoring
                    </small>
                </div>
            </div>
        </div>

    </div>

    {{-- Batch Table --}}
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white border-0 p-4">
            <div class="d-flex flex-column flex-md-row
                        justify-content-between align-items-md-center gap-2">

                <div>
                    <h5 class="fw-bold mb-1">
                        Registered Inventory Batches
                    </h5>

                    <p class="text-muted small mb-0">
                        Expiry dates and current stock status
                    </p>
                </div>

                <span class="badge bg-light text-dark border px-3 py-2">
                    {{ $batches->count() }} Batches
                </span>

            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success mx-4 mb-3">
                <i class="bi bi-check-circle me-1"></i>
                {{ session('success') }}
            </div>
        @endif

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">

                <thead class="table-light">
                    <tr>
                        <th class="ps-4 py-3">Batch Number</th>
                        <th>Inventory Item</th>
                        <th>Warehouse</th>
                        <th>Quantity</th>
                        <th>Expiry Date</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($batches as $batch)

                        @php
                            $today = now()->startOfDay();
                            $alertDate = now()->addDays(30)->endOfDay();

                            if ($batch->expiry_date->lt($today)) {
                                $status = 'Expired';
                                $badge = 'bg-danger-subtle text-danger';
                                $icon = 'bi-x-circle';
                            } elseif ($batch->expiry_date->lte($alertDate)) {
                                $status = 'Expiring Soon';
                                $badge = 'bg-warning-subtle text-dark';
                                $icon = 'bi-clock-history';
                            } else {
                                $status = 'Safe';
                                $badge = 'bg-success-subtle text-success';
                                $icon = 'bi-check-circle';
                            }
                        @endphp

                        <tr>
                            <td class="ps-4 fw-semibold">
                                {{ $batch->batch_number }}
                            </td>

                            <td>
                                {{ $batch->incomingAssetLog->inventory->item_name }}
                            </td>

                            <td>
                                {{ $batch->incomingAssetLog->inventory->warehouse->name }}
                            </td>

                            <td>
                                {{ $batch->quantity }}
                            </td>

                            <td>
                                {{ $batch->expiry_date->format('d M Y') }}
                            </td>

                            <td>
                                <span class="badge {{ $badge }} px-3 py-2">
                                    <i class="bi {{ $icon }} me-1"></i>
                                    {{ $status }}
                                </span>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <i class="bi bi-inbox fs-1 text-muted"></i>

                                <h6 class="mt-3 fw-semibold">
                                    No expiry records yet
                                </h6>

                                <p class="text-muted small mb-3">
                                    Register expiry details for an existing
                                    incoming delivery to start monitoring.
                                </p>

                                <a href="{{ route('expiration.create') }}"
                                   class="btn btn-primary btn-sm">
                                    Register First Batch
                                </a>
                            </td>
                        </tr>

                    @endforelse
                </tbody>

            </table>
        </div>
    </div>

    {{-- Navigation --}}
    <div class="mt-4">
        <a href="{{ route('warehouse.index') }}"
           class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>
            Back to Warehouse Hub
        </a>
    </div>

</div>
@endsection
