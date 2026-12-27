
@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

<h3>Welcome, {{ auth()->user()->name }}</h3>
<p class="text-muted">
    Role: {{ str_replace('_', ' ', auth()->user()->role) }}
</p>

<div class="row g-3">

    @if (auth()->user()->role === 'citizen')

        <div class="col-md-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <h5>Family Vulnerability Profile</h5>
                    <p>Tell us your household size and vulnerable members.</p>
                    <a href="{{ route('family.show') }}" class="btn btn-danger">Open</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <h5>Shelter Booking & Check-in</h5>
                    <p>View active rescue camps and reserve sleeping slots for your household.</p>
                    <a href="{{ route('shelters.browse') }}" class="btn btn-danger">Open</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <h5>Delivery Confirmation & Feedback</h5>
                    <p>Verify received aid packages or report missing supplies.</p>
                    <a href="{{ route('feedback.index') }}" class="btn btn-danger">Open</a>
                </div>
            </div>
        </div>

    @elseif (auth()->user()->role === 'logistics_manager')

        <div class="col-md-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <h5>Warehouse Hub Management</h5>
                    <p>Manage regional warehouses, inventory, and storage lockers.</p>
                    <a href="{{ route('warehouse.index') }}" class="btn btn-danger">Open</a>
                </div>
            </div>
        </div>

    @elseif (auth()->user()->role === 'donor')

        {{-- Supply Donations --}}
        <div class="col-md-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <h5>Supply Donation Logistics</h5>
                    <p>Log drop-off resource packages and view receipts.</p>
                    <a href="{{ route('donations.index') }}" class="btn btn-danger">Open</a>
                </div>
            </div>
        </div>

        {{-- Donated Items --}}
        <div class="col-md-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <h5>View Donated Items</h5>
                    <p>
                        View all the items you have donated, including quantities
                        allocated to campaigns and warehouse wishlists and the
                        quantities still available.
                    </p>
                    <a href="{{ route('donated-items.index') }}" class="btn btn-info">
                        View Donated Items
                    </a>
                </div>
            </div>
        </div>

        {{-- Campaigns --}}
        <div class="col-md-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <h5>Community Campaign Creator</h5>
                    <p>
                        Organize community-led resource collection campaigns
                        for disaster-affected areas.
                    </p>
                    <a href="{{ route('campaigns.index') }}" class="btn btn-danger">
                        View Campaigns
                    </a>
                </div>
            </div>
        </div>

        {{-- Warehouse Wishlists --}}
        <div class="col-md-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <h5>Warehouse Supply Wishlists</h5>
                    <p>
                        Browse urgent supply shortages requested by warehouse hubs
                        and match your donations directly to their needs.
                    </p>
                    <a href="{{ route('wishlists.index') }}" class="btn btn-primary">
                        Browse Warehouse Wishlists
                    </a>
                </div>
            </div>
        </div>

        {{-- R7 Financial Pledge and Micro-Funding --}}
        <div class="col-md-4">
            <div class="card h-100 shadow-sm border-success">
                <div class="card-body">
                    <h5>Financial Pledge & Micro-Funding</h5>
                    <p>
                        Contribute money directly to specific disaster areas
                        or relief shelters through secure online payments.
                        Track funding progress and your previous pledges.
                    </p>

                    <a href="{{ route('funds.index') }}" class="btn btn-success">
                        Explore Funding Campaigns
                    </a>

                    <a href="{{ route('funds.history') }}" class="btn btn-outline-success mt-2">
                        My Funding History
                    </a>
                </div>
            </div>
        </div>

    @elseif (auth()->user()->role === 'admin')

        <div class="col-md-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <h5>Corporate Donor Management</h5>
                    <p>
                        Review corporate donor registration applications
                        and approve or reject them.
                    </p>
                    <a href="{{ route('admin.corporate.index') }}" class="btn btn-danger">
                        Manage Corporate Applications
                    </a>
                </div>
            </div>
        </div>

    @else

        <div class="col-12">
            <div class="alert alert-info">
                Your role's features will appear here as they are built.
            </div>
        </div>

    @endif

</div>

@endsection
