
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

            <h5>Resource Collection Details</h5>

            @if ($campaign->items->isNotEmpty())
                <div class="table-responsive">
                    <table class="table table-bordered mt-3">
                        <thead class="table-light">
                            <tr>
                                <th>Resource Item</th>
                                <th>Target Quantity</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($campaign->items as $item)
                                <tr>
                                    <td>{{ $item->resource_name }}</td>
                                    <td>
                                        {{ number_format($item->target_quantity) }}
                                        {{ $item->unit }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-muted">No resource items have been added.</p>
            @endif

            <p>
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
                auth()->user()->role === 'donor' &&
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
