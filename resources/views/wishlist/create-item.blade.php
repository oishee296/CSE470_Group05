
@extends('layouts.app')

@section('content')

<div class="container">

    <h2>Add Requested Item</h2>

    <p>
        <strong>Wishlist:</strong> {{ $wishlist->title }}
    </p>

    <form action="{{ route('wishlists.items.store', $wishlist->id) }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Item Name</label>
            <input type="text" name="item_name" class="form-control"
                   value="{{ old('item_name') }}" required>
            @error('item_name')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label>Requested Quantity</label>
            <input type="number" name="requested_quantity" class="form-control"
                   min="1" value="{{ old('requested_quantity') }}" required>
            @error('requested_quantity')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label>Unit</label>
            <input type="text" name="unit" class="form-control"
                   placeholder="kg, packets, boxes..." value="{{ old('unit') }}" required>
            @error('unit')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label>Urgency</label>
            <select name="urgency" class="form-control" required>
                <option value="low">Low</option>
                <option value="medium" selected>Medium</option>
                <option value="high">High</option>
            </select>
            @error('urgency')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">
            Add Item
        </button>

        <a href="{{ route('warehouse.index') }}" class="btn btn-secondary">
            Cancel
        </a>

    </form>

</div>

@endsection
