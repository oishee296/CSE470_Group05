
@extends('layouts.app')

@section('title', 'Sign up')

@section('content')

<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card shadow-sm">
            <div class="card-body p-4">

                <h4 class="mb-3">Create your SHARE account</h4>

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Full name</label>
                        <input type="text" name="name"
                            value="{{ old('name') }}"
                            class="form-control @error('name') is-invalid @enderror"
                            required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email"
                            value="{{ old('email') }}"
                            class="form-control @error('email') is-invalid @enderror"
                            required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">I am a...</label>
                        <select name="role" id="role" class="form-select" required>
                            <option value="citizen" @selected(old('role') === 'citizen')>
                                Affected Citizen
                            </option>
                            <option value="donor" @selected(old('role') === 'donor')>
                                Humanitarian Donor
                            </option>
                            <option value="corporate_donor" @selected(old('role') === 'corporate_donor')>
                                Corporate Donor / Organization
                            </option>
                        </select>
                    </div>

                    <div id="corporateFields"
                         style="{{ old('role') === 'corporate_donor' ? '' : 'display:none;' }}">

                        <hr>
                        <h5 class="mb-3">Company Information</h5>

                        <div class="mb-3">
                            <label class="form-label">Company name</label>
                            <input type="text" name="company_name"
                                value="{{ old('company_name') }}"
                                class="form-control">
                            @error('company_name')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Company address</label>
                            <textarea name="company_address"
                                class="form-control"
                                rows="2">{{ old('company_address') }}</textarea>
                            @error('company_address')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Tax Identification Number (TIN)</label>
                            <input type="text" name="tax_identification_number"
                                value="{{ old('tax_identification_number') }}"
                                class="form-control">
                            @error('tax_identification_number')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Contact person</label>
                            <input type="text" name="contact_person"
                                value="{{ old('contact_person') }}"
                                class="form-control">
                            @error('contact_person')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Contact phone</label>
                            <input type="text" name="contact_phone"
                                value="{{ old('contact_phone') }}"
                                class="form-control">
                            @error('contact_phone')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="alert alert-info">
                            Your corporate account requires administrator approval.
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password (min 8 characters)</label>
                        <input type="password" name="password"
                            class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Confirm password</label>
                        <input type="password"
                            name="password_confirmation"
                            class="form-control" required>
                    </div>

                    <button class="btn btn-danger w-100">Sign up</button>
                </form>

                <p class="mt-3 mb-0 text-center">
                    Already registered?
                    <a href="{{ route('login') }}">Login</a>
                </p>

            </div>
        </div>
    </div>
</div>

<script>
    const roleSelect = document.getElementById('role');
    const corporateFields = document.getElementById('corporateFields');

    function toggleCorporateFields() {
        const isCorporate = roleSelect.value === 'corporate_donor';

        corporateFields.style.display = isCorporate ? 'block' : 'none';

        corporateFields.querySelectorAll('input, textarea').forEach(field => {
            field.required = isCorporate;
        });
    }

    roleSelect.addEventListener('change', toggleCorporateFields);
    toggleCorporateFields();
</script>

@endsection
