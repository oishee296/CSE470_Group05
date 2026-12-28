
@extends('layouts.app')

@section('content')

<div class="container">

    <h2>Create Warehouse Wishlist</h2>

    <form action="{{ route('wishlists.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Warehouse</label>

            <select name="warehouse_id" class="form-control" required>
                <option value="">Select Warehouse</option>

                @foreach($warehouses as $warehouse)
                    <option value="{{ $warehouse->id }}">
                        {{ $warehouse->name }} - {{ $warehouse->location }}
                    </option>
                @endforeach
            </select>

            @error('warehouse_id')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label>Wishlist Title</label>
            <input type="text" name="title" class="form-control"
                   value="{{ old('title') }}" required>

            @error('title')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label>Description</label>
            <textarea name="description" class="form-control">{{ old('description') }}</textarea>

            @error('description')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">
            Create Wishlist
        </button>

        <a href="{{ route('warehouse.index') }}" class="btn btn-secondary">
            Cancel
        </a>

    </form>

</div>

@endsection
