
@extends('layouts.app')

@section('title', 'Contribute to Campaign')

@section('content')

<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>Contribute to Campaign</h2>
            <p class="text-muted mb-0">{{ $campaign->title }}</p>
        </div>

        <a href="{{ route('campaigns.show', $campaign->id) }}"
           class="btn btn-secondary">
            Back to Campaign
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h5>Campaign Information</h5>

            <p>{{ $campaign->description }}</p>

            <p>
                <strong>Disaster:</strong>
                {{ $campaign->disaster->name }}
            </p>

            <p>
                <strong>Location:</strong>
                {{ $campaign->zone->area_name }},
                {{ $campaign->zone->district }}
            </p>

            <p>
                <strong>Deadline:</strong>
                {{ $campaign->deadline->format('d M Y') }}
            </p>
        </div>
    </div>

    <h4 class="mb-3">Campaign Resources Needed</h4>

    @foreach ($campaign->items as $item)

        @php
            $collected = $item->collected_quantity;
            $remaining = $item->remaining_quantity;
        @endphp

        <div class="card shadow-sm mb-3">
            <div class="card-body">

                <h5>{{ $item->resource_name }}</h5>

                <p>
                    <strong>Target:</strong>
                    {{ number_format($item->target_quantity) }}
                    {{ $item->unit }}
                </p>

                <p>
                    <strong>Collected:</strong>
                    {{ number_format($collected) }}
                    {{ $item->unit }}
                </p>

                <p>
                    <strong>Remaining:</strong>
                    {{ number_format($remaining) }}
                    {{ $item->unit }}
                </p>

                @if ($remaining <= 0)

                    <span class="badge bg-success">
                        Target Fulfilled
                    </span>

                @else

                    @php
                        $matchingDonations = $donationItems->filter(
                            function ($donationItem) use ($item) {
                                return strcasecmp(
                                    trim($donationItem->item_name),
                                    trim($item->resource_name)
                                ) === 0
                                && strcasecmp(
                                    trim($donationItem->unit),
                                    trim($item->unit)
                                ) === 0
                                && $donationItem->available_quantity > 0;
                            }
                        );
                    @endphp

                    @if ($matchingDonations->isEmpty())

                        <div class="alert alert-info mb-0">
                            You don't have any available donated items
                            matching this resource.
                        </div>

                    @else

                        <h6 class="mt-3">Your Matching Donations</h6>

                        @foreach ($matchingDonations as $donationItem)

                            <form
                                action="{{ route('campaigns.contribute.store', $item->id) }}"
                                method="POST"
                                class="border rounded p-3 mb-3"
                            >
                                @csrf

                                <p>
                                    <strong>Donation Receipt:</strong>
                                    {{ $donationItem->donation->receipt_number ?? 'N/A' }}
                                </p>

                                <p>
                                    <strong>Available Quantity:</strong>
                                    {{ $donationItem->available_quantity }}
                                    {{ $donationItem->unit }}
                                </p>

                                <input
                                    type="hidden"
                                    name="donation_item_id"
                                    value="{{ $donationItem->id }}"
                                >

                                <div class="mb-3">
                                    <label class="form-label">
                                        Quantity to Contribute
                                    </label>

                                    <input
                                        type="number"
                                        name="quantity"
                                        class="form-control"
                                        min="1"
                                        max="{{ min(
                                            $donationItem->available_quantity,
                                            $remaining
                                        ) }}"
                                        required
                                    >
                                </div>

                                @error('quantity')
                                    <div class="text-danger mb-2">
                                        {{ $message }}
                                    </div>
                                @enderror

                                <button
                                    type="submit"
                                    class="btn btn-danger"
                                >
                                    Contribute to This Campaign
                                </button>

                            </form>

                        @endforeach

                    @endif

                @endif

            </div>
        </div>

    @endforeach

</div>

@endsection
