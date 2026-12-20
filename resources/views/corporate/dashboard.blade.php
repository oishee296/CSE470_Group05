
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

        <div class="col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h6 class="text-muted">Total Donations</h6>
                    <h2>{{ $totalDonations }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h6 class="text-muted">Total Item Entries</h6>
                    <h2>{{ $totalItemEntries }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h6 class="text-muted">Total Quantity Donated</h6>
                    <h2>{{ $totalQuantity }}</h2>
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
