
@extends('layouts.app')

@section('title', 'Register Supplier')

@section('content')

<div class="container py-4">

    <div class="card shadow-sm border-0" style="border-radius:14px;">

        <div class="card-header text-white p-4"
             style="background:linear-gradient(135deg,#142d4e,#245b82); border-radius:14px 14px 0 0;">
            <h3 class="mb-1 fw-bold">Register New Supplier</h3>
            <p class="mb-0" style="color:#d5e3ef;">
                Add an external vendor to the SHARE procurement system.
            </p>
        </div>

        <div class="card-body p-4">

            @if($errors->any())
                <div class="alert alert-danger">
                    <strong>Please correct the following:</strong>
                    <ul class="mb-0 mt-2">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('procurement.vendors.store') }}"
                  method="POST">
                @csrf

                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            Supplier / Business Name *
                        </label>
                        <input type="text"
                               name="vendor_name"
                               class="form-control"
                               value="{{ old('vendor_name') }}"
                               placeholder="e.g. Dhaka Food Suppliers"
                               required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            Contact Person *
                        </label>
                        <input type="text"
                               name="contact_person"
                               class="form-control"
                               value="{{ old('contact_person') }}"
                               placeholder="Enter contact person's name"
                               required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            Phone Number *
                        </label>
                        <input type="text"
                               name="phone"
                               class="form-control"
                               value="{{ old('phone') }}"
                               placeholder="Enter phone number"
                               required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            Email Address
                        </label>
                        <input type="email"
                               name="email"
                               class="form-control"
                               value="{{ old('email') }}"
                               placeholder="supplier@example.com">
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold">
                            Business Address
                        </label>
                        <textarea name="address"
                                  class="form-control"
                                  rows="3"
                                  placeholder="Enter supplier's business address">{{ old('address') }}</textarea>
                    </div>

                </div>

                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-primary px-4">
                        Register Supplier
                    </button>

                    <a href="{{ route('procurement.index') }}"
                       class="btn btn-outline-secondary px-4">
                        Cancel
                    </a>
                </div>

            </form>

        </div>
    </div>

</div>

@endsection
