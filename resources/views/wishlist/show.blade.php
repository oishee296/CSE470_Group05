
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
    @if(auth()->user()->role === \App\Models\User::ROLE_LOGISTICS && $wishlist->status === 'active')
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

            {{-- Donor: Match Donation --}}
            @if(auth()->user()->role === \App\Models\User::ROLE_DONOR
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

    {{-- Navigation --}}
    @if(auth()->user()->role === \App\Models\User::ROLE_LOGISTICS)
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
