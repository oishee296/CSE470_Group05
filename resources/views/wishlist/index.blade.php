@extends('layouts.app')

@section('content')

<div class="container">

    <h2>Warehouse Supply Wishlists</h2>

    <p>Browse urgent supply shortages requested by warehouse hubs.</p>

    @forelse($wishlists as $wishlist)

        <div class="card mb-3 p-3">

            <h4>{{ $wishlist->title }}</h4>

            <p>
                <strong>Warehouse:</strong>
                {{ $wishlist->warehouse->name }}
            </p>

            <p>{{ $wishlist->description }}</p>

            <a href="{{ route('wishlists.show', $wishlist->id) }}"
               class="btn btn-primary">
                View Requested Items
            </a>

        </div>

    @empty

        <p>No active warehouse wishlists are available.</p>

    @endforelse

    {{ $wishlists->links() }}

</div>

@endsection