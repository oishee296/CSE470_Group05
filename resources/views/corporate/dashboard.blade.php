
@extends('layouts.app')

@section('title', 'Corporate Dashboard')

@section('content')

<div class="container mt-4">

    <h2>Corporate Donor Dashboard</h2>

    <div class="card shadow-sm mt-4">
        <div class="card-body">

            <h4>{{ $profile->company_name }}</h4>

            <p>
                Welcome to your SHARE corporate donor dashboard.
            </p>

            <p>
                <strong>Application status:</strong>
                <span class="badge bg-success">Approved</span>
            </p>

            <p>
                <strong>Contact person:</strong>
                {{ $profile->contact_person }}
            </p>

            <p>
                <strong>Company email:</strong>
                {{ auth()->user()->email }}
            </p>

        </div>
    </div>

</div>

@endsection
