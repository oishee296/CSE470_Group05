
@extends('layouts.app')

@section('title', 'Corporate Dashboard')

@section('content')

<div class="container mt-4">

    <h2>Corporate Donor Dashboard</h2>

    {{-- Dashboard Navigation --}}
    <div class="mt-3 mb-4">

        <a href="{{ route('donations.create') }}" class="btn btn-success">
            + Register a Donation
        </a>

        <a href="{{ route('donations.index') }}" class="btn btn-primary">
            View All Donations
        </a>

        <a href="{{ route('donated-items.index') }}" class="btn btn-info">
            View Donated Items
        </a>

        <a href="{{ route('wishlists.index') }}" class="btn btn-warning">
            Browse Warehouse Wishlists
        </a>

        <a href="{{ route('campaigns.index') }}" class="btn btn-danger">
            Browse Campaigns
        </a>

        {{-- R7 Financial Pledge & Micro-Funding --}}
        <a href="{{ route('funds.index') }}" class="btn btn-success">
            Financial Pledge & Micro-Funding
        </a>

        <a href="{{ route('funds.history') }}" class="btn btn-outline-success">
            My Funding History
        </a>

        {{-- Annual Statement PDF Export --}}
        <form
            action="{{ route('corporate.annual-statement') }}"
            method="GET"
            class="d-inline-flex align-items-center gap-2 mt-2"
        >

            <label for="year" class="fw-bold">
                Annual Statement:
            </label>

            <select name="year" id="year" class="form-select">

                @php
                    $availableYears = $donations
                        ->pluck('donation_date')
                        ->filter()
                        ->map(function ($date) {
                            return $date->format('Y');
                        })
                        ->unique()
                        ->sortDesc();
                @endphp

                @forelse ($availableYears as $year)

                    <option value="{{ $year }}">
                        {{ $year }}
                    </option>

                @empty

                    <option value="{{ now()->year }}">
                        {{ now()->year }}
                    </option>

                @endforelse

            </select>

            <button type="submit" class="btn btn-dark">
                Export PDF
            </button>

        </form>

    </div>

    {{-- Company Information --}}
    <div class="card shadow-sm mt-3">
        <div class="card-body">

            <h4>{{ $profile->company_name }}</h4>

            <p>
                Welcome to your SHARE corporate donor dashboard.
            </p>

            <p>
                <strong>Application status:</strong>
                <span class="badge bg-success">Approved</span>
            </p>

            <p>
                <strong>Contact person:</strong>
                {{ $profile->contact_person }}
            </p>

            <p>
                <strong>Company email:</strong>
                {{ auth()->user()->email }}
            </p>

        </div>
    </div>

    {{-- Aggregate Aid Summary --}}
    <h4 class="mt-4 mb-3">Aggregate Aid History</h4>

    <div class="row g-3">

        <div class="col-md-3">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h6 class="text-muted">Total Donations</h6>
                    <h2>{{ $totalDonations }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h6 class="text-muted">Total Item Entries</h6>
                    <h2>{{ $totalItemEntries }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h6 class="text-muted">Total Quantity Donated</h6>
                    <h2>{{ $totalQuantity }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h6 class="text-muted">Total Contribution Value</h6>
                    <h2>
                        ৳{{ number_format((float) $totalContributionValue, 2) }}
                    </h2>
                </div>
            </div>
        </div>

    </div>

    {{-- Donation History --}}
    <div class="card shadow-sm mt-4 mb-4">
        <div class="card-body">

            <h4 class="mb-3">Donation History</h4>

            @if ($donations->isEmpty())

                <div class="alert alert-info">
                    You have not made any donations yet.
                    Your donation history will appear here.
                </div>

            @else

                <div class="table-responsive">

                    <table class="table table-bordered table-striped">

                        <thead class="table-dark">
                            <tr>
                                <th>Receipt Number</th>
                                <th>Donation Date</th>
                                <th>Items Donated</th>
                                <th>Total Quantity</th>
                                <th>Donation Value (৳)</th>
                                <th>Receipt</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach ($donations as $donation)

                                <tr>

                                    <td>
                                        {{ $donation->receipt_number ?? 'N/A' }}
                                    </td>

                                    <td>
                                        {{ $donation->donation_date
                                            ? $donation->donation_date->format('d M Y')
                                            : 'N/A' }}
                                    </td>

                                    <td>
                                        @foreach ($donation->items as $item)
                                            <div>
                                                {{ $item->item_name }}
                                                ({{ $item->quantity }}
                                                {{ $item->unit ?? 'units' }})
                                            </div>
                                        @endforeach
                                    </td>

                                    <td>
                                        {{ $donation->items->sum('quantity') }}
                                    </td>

                                    <td>
                                        ৳{{ number_format(
                                            (float) $donation->items->sum('total_price'),
                                            2
                                        ) }}
                                    </td>

                                    <td>
                                        <a
                                            href="{{ route('donations.receipt', $donation->id) }}"
                                            class="btn btn-sm btn-success"
                                        >
                                            View Receipt
                                        </a>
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
