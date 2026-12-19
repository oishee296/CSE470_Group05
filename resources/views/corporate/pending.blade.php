
@extends('layouts.app')

@section('title', 'Corporate Application Pending')

@section('content')

<div class="container mt-5">
    <div class="card shadow-sm mx-auto" style="max-width: 650px;">
        <div class="card-body p-5 text-center">

            @if($profile->status === 'pending')

                <h3 class="text-warning mb-3">
                    Application Pending
                </h3>

                <p class="lead">
                    Thank you for registering as a corporate donor.
                </p>

                <p>
                    Your company application has been submitted successfully.
                    An administrator will review your information before
                    granting access to the corporate dashboard.
                </p>

                <div class="alert alert-info">
                    Your application is currently:
                    <strong>Pending Approval</strong>
                </div>

            @elseif($profile->status === 'rejected')

                <h3 class="text-danger mb-3">
                    Application Rejected
                </h3>

                <p>
                    Unfortunately, your corporate application was not approved.
                </p>

                <div class="alert alert-danger">
                    <strong>Reason:</strong>
                    {{ $profile->rejection_reason ?? 'No reason provided.' }}
                </div>

            @endif

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn btn-secondary mt-3">
                    Logout
                </button>
            </form>

        </div>
    </div>
</div>

@endsection

