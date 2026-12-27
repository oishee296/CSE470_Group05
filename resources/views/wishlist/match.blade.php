
@extends('layouts.app')

@section('content')
<div class="container">

    <h2>Match Your Donation</h2>

    <div class="card mb-4 p-3">
        <h4>Warehouse Request: {{ $item->item_name }}</h4>

        <p>
            <strong>Requested:</strong>
            {{ $item->requested_quantity }} {{ $item->unit }}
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

    <h4>Your Available Donations</h4>

    @forelse($donationItems as $donationItem)

        <div class="card mb-3 p-3">

            <h5>{{ $donationItem->item_name }}</h5>

            <p>
                <strong>Available quantity:</strong>
                {{ $donationItem->available_quantity }}
                {{ $donationItem->unit }}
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
                    required
                >

                <button type="submit" class="btn btn-success">
                    Confirm Donation Match
                </button>

            </form>

        </div>

    @empty

        <div class="alert alert-warning">
            You don't have any available donations matching this
            warehouse request yet.

            <p class="mb-0 mt-2">
                Make sure you have donated
                <strong>{{ $item->item_name }}</strong>
                with the unit
                <strong>{{ $item->unit }}</strong>.
            </p>
        </div>

    @endforelse

    <a href="{{ route('wishlists.show', $item->wishlist_id) }}"
       class="btn btn-secondary">
        Back to Wishlist
    </a>

</div>
@endsection
