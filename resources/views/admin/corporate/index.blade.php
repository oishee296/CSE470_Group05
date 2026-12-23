
@extends('layouts.app')

@section('title', 'Corporate Applications')

@section('content')

<div class="container mt-4">

    <h3 class="mb-4">Corporate Donor Applications</h3>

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

            @if($applications->isEmpty())

                <p class="text-center text-muted">
                    No corporate applications found.
                </p>

            @else

                <div class="table-responsive">
                    <table class="table table-bordered table-striped">

                        <thead>
                            <tr>
                                <th>Company</th>
                                <th>Applicant</th>
                                <th>TIN</th>
                                <th>Phone</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($applications as $application)

                                <tr>
                                    <td>{{ $application->company_name }}</td>

                                    <td>
                                        {{ $application->user->name }}
                                        <br>
                                        <small>{{ $application->user->email }}</small>
                                    </td>

                                    <td>{{ $application->tax_identification_number }}</td>

                                    <td>{{ $application->contact_phone }}</td>

                                    <td>
                                        @if($application->status === 'pending')
                                            <span class="badge bg-warning text-dark">Pending</span>
                                        @elseif($application->status === 'approved')
                                            <span class="badge bg-success">Approved</span>
                                        @else
                                            <span class="badge bg-danger">Rejected</span>
                                        @endif
                                    </td>

                                    <td>
                                        @if($application->status === 'pending')

                                            <form method="POST"
                                                action="{{ route('admin.corporate.approve', $application->id) }}"
                                                class="mb-2">

                                                @csrf

                                                <button class="btn btn-success btn-sm w-100">
                                                    Approve
                                                </button>
                                            </form>

                                            <form method="POST"
                                                action="{{ route('admin.corporate.reject', $application->id) }}">

                                                @csrf

                                                <input
                                                    type="text"
                                                    name="rejection_reason"
                                                    class="form-control form-control-sm mb-2"
                                                    placeholder="Reason for rejection"
                                                    required
                                                >

                                                <button class="btn btn-danger btn-sm w-100">
                                                    Reject
                                                </button>
                                            </form>

                                        @else

                                            <small>
                                                Reviewed:
                                                {{ $application->reviewed_at?->format('d M Y') ?? 'N/A' }}
                                            </small>

                                        @endif
                                    </td>
                                </tr>

                            @endforeach
                        </tbody>

                    </table>
                </div>

                {{ $applications->links() }}

            @endif

        </div>
    </div>

</div>

@endsection
