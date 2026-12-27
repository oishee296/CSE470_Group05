
@extends('layouts.app')

@section('content')
<div class="container py-5">

    {{-- Page Header --}}
    <div class="text-center mb-5">
        <h1 class="fw-bold">Disaster Relief Funding</h1>
        <p class="text-muted">
            Support disaster-affected communities by funding specific disasters or shelters.
        </p>
    </div>

    {{-- Success and Error Messages --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    {{-- Disaster Funding Section --}}
    <h2 class="mb-4">Fund a Disaster</h2>

    <div class="row">

        @forelse($disasters as $disaster)

            <div class="col-md-6 col-lg-4 mb-4">

                <div class="card h-100 shadow-sm">

                    <div class="card-body">

                        <h5 class="card-title">
                            {{ $disaster->name }}
                        </h5>

                        <p class="text-muted">
                            {{ $disaster->type ?? 'Disaster Relief' }}
                        </p>

                        <p>
                            {{ $disaster->description ?? 'Support communities affected by this disaster.' }}
                        </p>

                        {{-- Amount Raised --}}
                        <p class="mb-1">
                            <strong>Amount Raised:</strong>
                            ৳{{ number_format($disaster->amount_raised, 2) }}
                        </p>

                        {{-- Funding Progress Bar --}}
                        <div class="progress mb-2" style="height: 14px;">

                            <div
                                class="progress-bar bg-success"
                                role="progressbar"
                                style="width: {{ $disaster->progress }}%"
                                aria-valuenow="{{ $disaster->progress }}"
                                aria-valuemin="0"
                                aria-valuemax="100"
                            ></div>

                        </div>

                        {{-- Funding Goal --}}
                        <p class="small mb-1">
                            <strong>
                                ৳{{ number_format($disaster->amount_raised, 2) }}
                            </strong>
                            raised of
                            <strong>
                                ৳{{ number_format($disaster->funding_goal, 2) }}
                            </strong>
                        </p>

                        <p class="text-muted small">
                            {{ number_format($disaster->progress, 1) }}% funded
                        </p>

                        {{-- Fund Button --}}
                        <a
                            href="{{ route('funds.create', ['disaster_id' => $disaster->id]) }}"
                            class="btn btn-primary w-100"
                        >
                            Fund This Disaster
                        </a>

                    </div>

                </div>

            </div>

        @empty

            <div class="col-12">
                <p class="text-muted">
                    No active disasters available for funding.
                </p>
            </div>

        @endforelse

    </div>

    <hr class="my-5">

    {{-- Shelter Funding Section --}}
    <h2 class="mb-4">Fund a Shelter / Camp</h2>

    <div class="row">

        @forelse($shelters as $shelter)

            <div class="col-md-6 col-lg-4 mb-4">

                <div class="card h-100 shadow-sm">

                    <div class="card-body">

                        <h5 class="card-title">
                            {{ $shelter->name }}
                        </h5>

                        <p class="text-muted">
                            {{ $shelter->ward_zone ?? 'Relief Shelter' }}
                        </p>

                        <p>
                            {{ $shelter->address ?? 'Support people staying at this shelter.' }}
                        </p>

                        {{-- Amount Raised --}}
                        <p class="mb-1">
                            <strong>Amount Raised:</strong>
                            ৳{{ number_format($shelter->amount_raised, 2) }}
                        </p>

                        {{-- Funding Progress Bar --}}
                        <div class="progress mb-2" style="height: 14px;">

                            <div
                                class="progress-bar bg-info"
                                role="progressbar"
                                style="width: {{ $shelter->progress }}%"
                                aria-valuenow="{{ $shelter->progress }}"
                                aria-valuemin="0"
                                aria-valuemax="100"
                            ></div>

                        </div>

                        {{-- Funding Goal --}}
                        <p class="small mb-1">
                            <strong>
                                ৳{{ number_format($shelter->amount_raised, 2) }}
                            </strong>
                            raised of
                            <strong>
                                ৳{{ number_format($shelter->funding_goal, 2) }}
                            </strong>
                        </p>

                        <p class="text-muted small">
                            {{ number_format($shelter->progress, 1) }}% funded
                        </p>

                        {{-- Fund Button --}}
                        <a
                            href="{{ route('funds.create', ['shelter_id' => $shelter->id]) }}"
                            class="btn btn-primary w-100"
                        >
                            Fund This Shelter
                        </a>

                    </div>

                </div>

            </div>

        @empty

            <div class="col-12">
                <p class="text-muted">
                    No active shelters available for funding.
                </p>
            </div>

        @endforelse

    </div>

    {{-- Funding History --}}
    <div class="text-center mt-4">

        <a
            href="{{ route('funds.history') }}"
            class="btn btn-outline-secondary"
        >
            View My Funding History
        </a>

    </div>

</div>
@endsection
