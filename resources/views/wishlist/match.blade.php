
@extends('layouts.app')

@section('content')

<div class="container">

    <h2>Match Your Donation</h2>

    {{-- Selected Warehouse Request --}}
    <div class="card mb-4 p-3">

        <h4>Warehouse Request: {{ $item->item_name }}</h4>

        <p>
            <strong>Requested:</strong>
            {{ $item->requested_quantity }} {{ $item->unit }}
        </p>

        <p>
            <strong>Already Fulfilled:</strong>
            {{ $item->fulfilled_quantity }} {{ $item->unit }}
        </p>

        <p>
            <strong>Remaining:</strong>
            {{ $item->remaining_quantity }} {{ $item->unit }}
        </p>

        <p>
            <strong>Urgency:</strong>
            {{ ucfirst($item->urgency) }}
        </p>

    </div>

    {{-- Matching Donations --}}
    <h4>Your Available Matching Donations</h4>

    @forelse($donationItems as $donationItem)

        <div class="card mb-3 p-3">

            <h5>{{ $donationItem->item_name }}</h5>

            <p>
                <strong>Available quantity:</strong>
                {{ $donationItem->available_quantity }}
                {{ $donationItem->unit }}
            </p>

            <p>
                <strong>Donation receipt:</strong>
                {{ $donationItem->donation->receipt_number }}
            </p>

            <form method="POST"
                  action="{{ route('wishlists.items.match.store', $item->id) }}">

                @csrf

                <input type="hidden"
                       name="donation_item_id"
                       value="{{ $donationItem->id }}">

                <label for="quantity-{{ $donationItem->id }}">
                    Quantity to allocate:
                </label>

                <input
                    type="number"
                    id="quantity-{{ $donationItem->id }}"
                    name="quantity"
                    class="form-control mb-3"
                    min="1"
                    max="{{ min($donationItem->available_quantity, $item->remaining_quantity) }}"
                    value="{{ min($donationItem->available_quantity, $item->remaining_quantity) }}"
                    required
                >

                <button type="submit" class="btn btn-success">
                    Confirm Donation Match
                </button>

            </form>

        </div>

    @empty

        <div class="alert alert-warning">
            <strong>No matching donations found.</strong>

            <p class="mb-0 mt-2">
                Your existing donations do not match this particular
                warehouse request. You can check the complete list
                of required items below.
            </p>
        </div>

    @endforelse

    <hr>

    {{-- Complete Items Required List --}}
    <h4>Items Required by This Warehouse</h4>

    <p class="text-muted">
        The following items are requested by this warehouse.
        You can use this list to decide what supplies to donate.
    </p>

    @forelse($requiredItems as $requiredItem)

        <div class="card mb-3 p-3">

            <div class="d-flex justify-content-between align-items-center flex-wrap">

                <h5>{{ $requiredItem->item_name }}</h5>

                @if($requiredItem->urgency === 'high')
                    <span class="badge bg-danger">High Urgency</span>
                @elseif($requiredItem->urgency === 'medium')
                    <span class="badge bg-warning text-dark">Medium Urgency</span>
                @else
                    <span class="badge bg-success">Low Urgency</span>
                @endif

            </div>

            <p class="mb-1">
                <strong>Requested:</strong>
                {{ $requiredItem->requested_quantity }}
                {{ $requiredItem->unit }}
            </p>

            <p class="mb-1">
                <strong>Fulfilled:</strong>
                {{ $requiredItem->fulfilled_quantity }}
                {{ $requiredItem->unit }}
            </p>

            <p class="mb-1">
                <strong>Still Required:</strong>
                {{ $requiredItem->remaining_quantity }}
                {{ $requiredItem->unit }}
            </p>

            @if($requiredItem->remaining_quantity <= 0)

                <span class="text-success fw-bold">
                    Fully Fulfilled
                </span>

            @else

                <span class="text-primary fw-bold">
                    Still Needed
                </span>

            @endif

        </div>

    @empty

        <div class="alert alert-info">
            No items have been requested by this warehouse yet.
        </div>

    @endforelse

    {{-- Register a New Donation --}}
    <a href="{{ route('donations.create') }}"
       class="btn btn-primary mb-3">
        + Register a New Donation
    </a>

    <br>

    <a href="{{ route('wishlists.show', $item->wishlist_id) }}"
       class="btn btn-secondary">
        Back to Wishlist
    </a>

</div>

@endsection
