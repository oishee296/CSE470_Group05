@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">My Donated Items</h2>

    <p class="text-muted">
        View your donated items and see how much has been allocated
        to warehouse wishlists and community campaigns.
    </p>

    @if($donationItems->isEmpty())
        <div class="alert alert-info">
            You haven't donated any items yet.
        </div>
    @else
        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Item Name</th>
                        <th>Receipt Number</th>
                        <th>Total Donated</th>
                        <th>Wishlist Allocated</th>
                        <th>Campaign Allocated</th>
                        <th>Remaining</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($donationItems as $item)
                        <tr>
                            <td>{{ $item->item_name }}</td>

                            <td>
                                {{ $item->donation->receipt_number ?? 'N/A' }}
                            </td>

                            <td>
                                {{ $item->quantity }} {{ $item->unit }}
                            </td>

                            <td>
                                {{ $item->wishlist_allocated }} {{ $item->unit }}
                            </td>

                            <td>
                                {{ $item->campaign_allocated }} {{ $item->unit }}
                            </td>

                            <td>
                                <strong>
                                    {{ $item->remaining_quantity }} {{ $item->unit }}
                                </strong>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    <a href="{{ route('dashboard') }}" class="btn btn-secondary mt-3">
        Back to Dashboard
    </a>
</div>
@endsection