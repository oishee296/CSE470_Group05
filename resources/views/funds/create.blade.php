
@extends('layouts.app')

@section('content')
<div class="container py-5">

    <div class="row justify-content-center">
        <div class="col-lg-8">

            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Make a Financial Pledge</h4>
                </div>

                <div class="card-body">

                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- Selected Funding Destination --}}
                    <div class="alert alert-info">
                        <strong>Funding Destination:</strong>

                        @if($disaster)
                            <p class="mb-0">
                                Disaster: {{ $disaster->name }}
                            </p>
                            <input
                                type="hidden"
                                name="disaster_id"
                                value="{{ $disaster->id }}"
                                form="pledgeForm"
                            >
                        @elseif($shelter)
                            <p class="mb-0">
                                Shelter: {{ $shelter->name }}
                            </p>
                            <input
                                type="hidden"
                                name="shelter_id"
                                value="{{ $shelter->id }}"
                                form="pledgeForm"
                            >
                        @endif
                    </div>

                    <form
                        id="pledgeForm"
                        action="{{ route('funds.store') }}"
                        method="POST"
                    >
                        @csrf

                        <h5 class="mb-3">Pledge Amount</h5>

                        <div class="mb-3">
                            <label for="amount" class="form-label">
                                Amount (BDT)
                            </label>

                            <input
                                type="number"
                                name="amount"
                                id="amount"
                                class="form-control"
                                min="10"
                                max="10000000"
                                step="0.01"
                                value="{{ old('amount') }}"
                                placeholder="Enter amount in BDT"
                                required
                            >

                            <small class="text-muted">
                                Minimum pledge: ৳10
                            </small>
                        </div>

                        <hr>

                        <h5 class="mb-3">Your Information</h5>

                        <div class="mb-3">
                            <label for="customer_name" class="form-label">
                                Full Name
                            </label>

                            <input
                                type="text"
                                name="customer_name"
                                id="customer_name"
                                class="form-control"
                                value="{{ old('customer_name', auth()->user()->name) }}"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label for="customer_email" class="form-label">
                                Email Address
                            </label>

                            <input
                                type="email"
                                name="customer_email"
                                id="customer_email"
                                class="form-control"
                                value="{{ old('customer_email', auth()->user()->email) }}"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label for="customer_phone" class="form-label">
                                Phone Number
                            </label>

                            <input
                                type="text"
                                name="customer_phone"
                                id="customer_phone"
                                class="form-control"
                                value="{{ old('customer_phone') }}"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label for="customer_address" class="form-label">
                                Address
                            </label>

                            <input
                                type="text"
                                name="customer_address"
                                id="customer_address"
                                class="form-control"
                                value="{{ old('customer_address') }}"
                                required
                            >
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="customer_city" class="form-label">
                                    City
                                </label>

                                <input
                                    type="text"
                                    name="customer_city"
                                    id="customer_city"
                                    class="form-control"
                                    value="{{ old('customer_city', 'Dhaka') }}"
                                    required
                                >
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="customer_postcode" class="form-label">
                                    Postcode
                                </label>

                                <input
                                    type="text"
                                    name="customer_postcode"
                                    id="customer_postcode"
                                    class="form-control"
                                    value="{{ old('customer_postcode', '1000') }}"
                                    required
                                >
                            </div>
                        </div>

                        <div class="alert alert-warning">
                            You will be redirected to SSLCOMMERZ to complete
                            your payment securely.
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            Proceed to Payment
                        </button>

                        <a
                            href="{{ route('funds.index') }}"
                            class="btn btn-outline-secondary w-100 mt-2"
                        >
                            Go Back
                        </a>

                    </form>

                </div>
            </div>

        </div>
    </div>

</div>
@endsection
