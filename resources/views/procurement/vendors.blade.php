
@extends('layouts.app')

@section('title', 'Supplier Management')

@section('content')

<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <h2 class="fw-bold mb-1">Supplier Management</h2>
            <p class="text-muted mb-0">Manage external suppliers for relief procurement.</p>
        </div>

        <a href="{{ route('procurement.vendors.create') }}"
           class="btn btn-primary">
            + Register Supplier
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card border-0 shadow-sm" style="border-radius:14px;">
        <div class="card-header bg-white p-3">
            <h5 class="mb-0 fw-bold">Registered Suppliers</h5>
        </div>

        <div class="card-body p-0">
            @if($vendors->isEmpty())
                <div class="text-center py-5">
                    <h5 class="text-muted">No suppliers registered yet.</h5>
                    <p class="text-muted mb-3">Register a supplier to begin procurement.</p>
                    <a href="{{ route('procurement.vendors.create') }}"
                       class="btn btn-outline-primary">
                        Add First Supplier
                    </a>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="px-3">Supplier</th>
                                <th>Contact Person</th>
                                <th>Phone</th>
                                <th>Email</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($vendors as $vendor)
                                <tr>
                                    <td class="px-3 fw-semibold">
                                        {{ $vendor->vendor_name }}
                                    </td>
                                    <td>{{ $vendor->contact_person }}</td>
                                    <td>{{ $vendor->phone }}</td>
                                    <td>{{ $vendor->email ?? '—' }}</td>
                                    <td>
                                        @if($vendor->is_active)
                                            <span class="badge bg-success">Active</span>
                                        @else
                                            <span class="badge bg-secondary">Inactive</span>
                                        @endif
                                    </td>

                                    <td>
                                     <form action="{{ route('procurement.vendors.toggle', $vendor->id) }}"
                                              method="POST">
                                            @csrf

                                        <button type="submit"
                                                class="btn btn-sm {{ $vendor->is_active ? 'btn-warning' : 'btn-success' }}">
                                            {{ $vendor->is_active ? 'Deactivate' : 'Activate' }}
                                        </button>
                                     </form>
                                    </td>

                                </tr>
                            @endforeach
                        </tbody>

                    </table>
                </div>
            @endif
        </div>
    </div>

    <div class="mt-3">
        <a href="{{ route('procurement.index') }}"
           class="btn btn-outline-secondary">
            ← Back to Procurement Dashboard
        </a>
    </div>

</div>

@endsection
