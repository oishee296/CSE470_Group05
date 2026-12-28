
@extends('layouts.app')

@section('content')

<div class="container">

    <h2>{{ $wishlist->title }}</h2>

    <p>
        <strong>Warehouse:</strong>
        {{ $wishlist->warehouse->name }}
    </p>

    <p>{{ $wishlist->description }}</p>

    <p>
        <strong>Status:</strong>
        {{ ucfirst($wishlist->status) }}
    </p>

    {{-- Logistics Manager: Add Requested Item --}}
    @if(auth()->user()->role === 'logistics_manager' && $wishlist->status === 'active')
        <a href="{{ route('wishlists.items.create', $wishlist->id) }}"
           class="btn btn-primary mb-3">
            + Add Requested Item
        </a>
    @endif

    <hr>

    <h4>Requested Items</h4>

    @forelse($wishlist->items as $item)

        <div class="card mb-3 p-3">

            <h5>{{ $item->item_name }}</h5>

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

            {{-- Fulfillment Progress --}}
            @php
                $progress = $item->requested_quantity > 0
                    ? min(100, ($item->fulfilled_quantity / $item->requested_quantity) * 100)
                    : 0;
            @endphp

            <div class="progress mb-3" style="height: 20px;">
                <div class="progress-bar bg-success"
                     role="progressbar"
                     style="width: {{ $progress }}%;"
                     aria-valuenow="{{ $progress }}"
                     aria-valuemin="0"
                     aria-valuemax="100">
                    {{ round($progress) }}%
                </div>
            </div>

            {{-- Individual and Corporate Donors: Match Donation --}}
            @if(in_array(auth()->user()->role, ['donor', 'corporate_donor'])
                && $wishlist->status === 'active'
                && $item->remaining_quantity > 0)

                <a href="{{ route('wishlists.items.match', $item->id) }}"
                   class="btn btn-success">
                    Match My Donation
                </a>

            @elseif($item->remaining_quantity <= 0)

                <p class="text-success">
                    This item has been fully fulfilled!
                </p>

            @endif

        </div>

    @empty

        <p>No items have been added to this wishlist yet.</p>

    @endforelse

    <hr>

    {{-- Donation Matching History --}}
    <h4>Donation Matching History</h4>

    @if(auth()->user()->role === 'logistics_manager')
        <p class="text-muted">
            View all individual and corporate contributions made to this wishlist.
        </p>
    @else
        <p class="text-muted">
            View your contributions to this warehouse wishlist.
        </p>
    @endif

    @if($matchingHistory->count() > 0)

        <div class="table-responsive">

            <table class="table table-bordered table-striped">

                <thead class="table-light">
                    <tr>
                        <th>Donor</th>
                        <th>Requested Item</th>
                        <th>Donation Receipt</th>
                        <th>Quantity Matched</th>
                        <th>Matching Date</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach($matchingHistory as $match)

                        <tr>

                            <td>
                                {{ $match->donationItem->donation->donor_name }}
                            </td>

                            <td>
                                {{ $match->wishlistItem->item_name }}
                            </td>

                            <td>
                                {{ $match->donationItem->donation->receipt_number }}
                            </td>

                            <td>
                                {{ $match->quantity }}
                                {{ $match->wishlistItem->unit }}
                            </td>

                            <td>
                                {{ $match->created_at->format('d M Y, h:i A') }}
                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

    @else

        <div class="alert alert-info">
            No donation matches have been recorded for this wishlist yet.
        </div>

    @endif

    {{-- Navigation --}}
    @if(auth()->user()->role === 'logistics_manager')

        <a href="{{ route('warehouse.index') }}" class="btn btn-secondary">
            Back to Warehouse
        </a>

    @else

        <a href="{{ route('wishlists.index') }}" class="btn btn-secondary">
            Back to Wishlists
        </a>

    @endif

</div>

@endsection
