
@extends('layouts.app')

@section('title', 'Resource Campaigns')

@section('content')
<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>Community Resource Campaigns</h2>
            <p class="text-muted">
                Explore ongoing collection initiatives for disaster-affected communities.
            </p>
        </div>

        @if (auth()->user()->role === 'donor')
            <a href="{{ route('campaigns.create') }}" class="btn btn-danger">
                + Create Campaign
            </a>
        @endif
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if ($campaigns->isEmpty())
        <div class="card shadow-sm">
            <div class="card-body text-center py-5">
                <h5>No active campaigns yet.</h5>
                <p class="text-muted">Start a community resource collection campaign.</p>

                @if (auth()->user()->role === 'donor')
                    <a href="{{ route('campaigns.create') }}" class="btn btn-danger">
                        Create First Campaign
                    </a>
                @endif
            </div>
        </div>
    @else
        <div class="row g-4">

            @foreach ($campaigns as $campaign)
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body">

                            <span class="badge bg-success mb-2">Active</span>

                            <h5 class="card-title">{{ $campaign->title }}</h5>

                            <p class="text-muted">
                                {{ Str::limit($campaign->description, 120) }}
                            </p>

                            <hr>

                            <p>
                                <strong>Disaster:</strong>
                                {{ $campaign->disaster->name }}
                            </p>

                            <p>
                                <strong>Location:</strong>
                                {{ $campaign->zone->area_name }},
                                {{ $campaign->zone->district }}
                            </p>

                            <hr>

                            <strong>Resources Needed:</strong>

                            @if ($campaign->items->isNotEmpty())
                                <ul class="mt-2">
                                    @foreach ($campaign->items as $item)
                                        <li>
                                            {{ $item->resource_name }} —
                                            {{ number_format($item->target_quantity) }}
                                            {{ $item->unit }}
                                        </li>
                                    @endforeach
                                </ul>
                            @else
                                <p class="text-muted">No resource items added.</p>
                            @endif

                            <p>
                                <strong>Deadline:</strong>
                                {{ $campaign->deadline->format('d M Y') }}
                            </p>

                            <p class="text-muted small">
                                Created by: {{ $campaign->user->name }}
                            </p>

                            <a
                                href="{{ route('campaigns.show', $campaign->id) }}"
                                class="btn btn-outline-danger w-100"
                            >
                                View Details
                            </a>

                        </div>
                    </div>
                </div>
            @endforeach

        </div>
    @endif

</div>
@endsection
