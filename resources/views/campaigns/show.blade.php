
@extends('layouts.app')

@section('title', 'Campaign Details')

@section('content')
<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Campaign Details</h2>

        <a href="{{ route('campaigns.index') }}" class="btn btn-secondary">
            Back to Campaigns
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body p-4">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h3>{{ $campaign->title }}</h3>

                @if ($campaign->status === 'active')
                    <span class="badge bg-success">Active</span>
                @elseif ($campaign->status === 'completed')
                    <span class="badge bg-primary">Completed</span>
                @else
                    <span class="badge bg-secondary">Cancelled</span>
                @endif
            </div>

            <h5 class="mt-4">Campaign Description</h5>
            <p>{{ $campaign->description }}</p>

            <hr>

            <h5>Disaster Information</h5>

            <p>
                <strong>Disaster:</strong>
                {{ $campaign->disaster->name }}
            </p>

            <p>
                <strong>Disaster Type:</strong>
                {{ $campaign->disaster->type }}
            </p>

            <p>
                <strong>Location:</strong>
                {{ $campaign->zone->area_name }},
                {{ $campaign->zone->sub_district }},
                {{ $campaign->zone->district }}
            </p>

            <p>
                <strong>Severity:</strong>
                {{ $campaign->zone->severity_level }}
            </p>

            <hr>

            <h5>Resource Collection Progress</h5>

            @foreach ($campaign->items as $item)

                @php
                    $collected = $item->collected_quantity;
                    $remaining = $item->remaining_quantity;

                    $percentage = $item->target_quantity > 0
                        ? min(100, ($collected / $item->target_quantity) * 100)
                        : 0;
                @endphp

                <div class="border rounded p-3 mb-3">

                    <h6>{{ $item->resource_name }}</h6>

                    <p class="mb-1">
                        <strong>Target:</strong>
                        {{ number_format($item->target_quantity) }}
                        {{ $item->unit }}
                    </p>

                    <p class="mb-1">
                        <strong>Collected:</strong>
                        {{ number_format($collected) }}
                        {{ $item->unit }}
                    </p>

                    <p class="mb-2">
                        <strong>Remaining:</strong>
                        {{ number_format($remaining) }}
                        {{ $item->unit }}
                    </p>

                    <div class="progress mb-2" style="height: 12px;">
                        <div
                            class="progress-bar bg-success"
                            role="progressbar"
                            style="width: {{ $percentage }}%;"
                        ></div>
                    </div>

                    <small class="text-muted">
                        {{ number_format($percentage, 1) }}% completed
                    </small>

                    @if ($remaining <= 0)
                        <div class="mt-2">
                            <span class="badge bg-success">
                                Target Fulfilled
                            </span>
                        </div>
                    @endif

                    @if ($item->contributions->isNotEmpty())
                        <hr>

                        <strong>Contributions:</strong>

                        <ul class="mt-2 mb-0">
                            @foreach ($item->contributions as $contribution)
                                <li>
                                    {{ $contribution->donationItem->donation->user->name }}
                                    contributed
                                    {{ $contribution->quantity }}
                                    {{ $item->unit }}
                                </li>
                            @endforeach
                        </ul>
                    @endif

                </div>

            @endforeach

            @if (
                in_array(auth()->user()->role, ['donor', 'corporate_donor']) &&
                $campaign->status === 'active' &&
                $campaign->deadline->gte(today()) &&
                $campaign->items->contains(function ($item) {
                    return $item->remaining_quantity > 0;
                })
            )
                <a
                    href="{{ route('campaigns.contribute', $campaign->id) }}"
                    class="btn btn-danger mt-2"
                >
                    Contribute to Campaign
                </a>
            @endif

            <p class="mt-3">
                <strong>Collection Deadline:</strong>
                {{ $campaign->deadline->format('d M Y') }}
            </p>

            <hr>

            <h5>Campaign Organizer</h5>

            <p>
                <strong>Created By:</strong>
                {{ $campaign->user->name }}
            </p>

            <p>
                <strong>Created On:</strong>
                {{ $campaign->created_at->format('d M Y') }}
            </p>

            @if (
                in_array(auth()->user()->role, ['donor', 'corporate_donor']) &&
                (int) $campaign->user_id === (int) auth()->id()
            )
                <hr>

                <div class="d-flex gap-2">

                    <a
                        href="{{ route('campaigns.edit', $campaign->id) }}"
                        class="btn btn-warning"
                    >
                        Edit Campaign
                    </a>

                    @if ($campaign->status === 'active')
                        <form
                            action="{{ route('campaigns.destroy', $campaign->id) }}"
                            method="POST"
                            onsubmit="return confirm('Are you sure you want to cancel this campaign?');"
                        >
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn btn-danger">
                                Cancel Campaign
                            </button>
                        </form>
                    @endif

                </div>
            @endif

        </div>
    </div>
</div>
@endsection
