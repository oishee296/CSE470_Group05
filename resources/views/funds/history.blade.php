
@extends('layouts.app')

@section('content')
<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fw-bold">My Funding History</h1>
            <p class="text-muted mb-0">
                View all your financial pledges and payment records.
            </p>
        </div>

        <a href="{{ route('funds.index') }}" class="btn btn-primary">
            Make a New Pledge
        </a>
    </div>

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

    <div class="card shadow-sm">
        <div class="card-body">

            @if($pledges->isEmpty())

                <div class="text-center py-5">
                    <h5>No Funding History Yet</h5>
                    <p class="text-muted">
                        You haven't made any financial pledges yet.
                    </p>

                    <a href="{{ route('funds.index') }}"
                       class="btn btn-primary">
                        Explore Funding Opportunities
                    </a>
                </div>

            @else

                <div class="table-responsive">
                    <table class="table table-hover align-middle">

                        <thead class="table-light">
                            <tr>
                                <th>Transaction ID</th>
                                <th>Funding Destination</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Payment Date</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($pledges as $pledge)
                                <tr>

                                    <td>
                                        <small>
                                            {{ $pledge->transaction_id }}
                                        </small>
                                    </td>

                                    <td>
                                        @if($pledge->disaster)
                                            <strong>Disaster</strong><br>
                                            {{ $pledge->disaster->name }}
                                        @elseif($pledge->shelter)
                                            <strong>Shelter</strong><br>
                                            {{ $pledge->shelter->name }}
                                        @else
                                            <span class="text-muted">
                                                Destination unavailable
                                            </span>
                                        @endif
                                    </td>

                                    <td>
                                        ৳{{ number_format((float) $pledge->amount, 2) }}
                                    </td>

                                    <td>
                                        @if($pledge->status === 'paid')
                                            <span class="badge bg-success">
                                                Paid
                                            </span>
                                        @elseif($pledge->status === 'pending')
                                            <span class="badge bg-warning text-dark">
                                                Pending
                                            </span>
                                        @elseif($pledge->status === 'failed')
                                            <span class="badge bg-danger">
                                                Failed
                                            </span>
                                        @elseif($pledge->status === 'cancelled')
                                            <span class="badge bg-secondary">
                                                Cancelled
                                            </span>
                                        @else
                                            <span class="badge bg-secondary">
                                                {{ ucfirst($pledge->status) }}
                                            </span>
                                        @endif
                                    </td>

                                    <td>
                                        {{ $pledge->paid_at
                                            ? $pledge->paid_at->format('d M Y, h:i A')
                                            : '—'
                                        }}
                                    </td>

                                </tr>
                            @endforeach
                        </tbody>

                    </table>
                </div>

            @endif

        </div>
    </div>

</div>
@endsection
