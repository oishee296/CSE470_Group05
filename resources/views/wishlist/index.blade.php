
@extends('layouts.app')

@section('content')

<div class="container">

    <h2>
        @if(auth()->user()->role === 'logistics_manager')
            Manage Warehouse Wishlists
        @else
            Warehouse Supply Wishlists
        @endif
    </h2>

    @if(auth()->user()->role === 'logistics_manager')

        <p>
            View and manage supply requests created for your warehouse hubs.
        </p>

        <a href="{{ route('wishlists.create') }}" class="btn btn-dark mb-3">
            + Create New Wishlist
        </a>

    @else

        <p>
            Browse urgent supply shortages requested by warehouse hubs
            and match your individual or corporate donations directly
            to their needs.
        </p>

    @endif

    @forelse($wishlists as $wishlist)

        <div class="card mb-3 p-3">

            <div class="d-flex justify-content-between align-items-center flex-wrap">

                <h4>{{ $wishlist->title }}</h4>

                <span class="badge {{ $wishlist->status === 'active' ? 'bg-success' : 'bg-secondary' }}">
                    {{ ucfirst($wishlist->status) }}
                </span>

            </div>

            <p>
                <strong>Warehouse:</strong>
                {{ $wishlist->warehouse->name }}
            </p>

            <p>{{ $wishlist->description }}</p>

            <p>
                <strong>Requested items:</strong>
                {{ $wishlist->items->count() }}
            </p>

            <a href="{{ route('wishlists.show', $wishlist->id) }}"
               class="btn btn-primary">

                @if(auth()->user()->role === 'logistics_manager')
                    Manage Wishlist
                @else
                    View Requested Items
                @endif

            </a>

        </div>

    @empty

        <p>No wishlists are currently available.</p>

    @endforelse

    {{ $wishlists->links() }}

    @if(auth()->user()->role === 'logistics_manager')

        <a href="{{ route('warehouse.index') }}" class="btn btn-secondary mt-3">
            Back to Warehouse
        </a>

    @endif

</div>

@endsection
