
@extends('layouts.app')

@section('title', 'Create Campaign')

@section('content')

<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Create a Resource Collection Campaign</h2>
        <a href="{{ route('campaigns.index') }}" class="btn btn-secondary">
            Back to Campaigns
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">

            <p class="text-muted">
                Organize a community-led resource collection initiative
                for an affected disaster zone.
            </p>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <strong>Please fix the following errors:</strong>
                    <ul class="mb-0 mt-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('campaigns.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Campaign Title</label>
                    <input
                        type="text"
                        name="title"
                        class="form-control"
                        value="{{ old('title') }}"
                        placeholder="e.g. Emergency Flood Relief Campaign"
                        required
                    >
                </div>

                <div class="mb-3">
                    <label class="form-label">Campaign Description</label>
                    <textarea
                        name="description"
                        class="form-control"
                        rows="4"
                        placeholder="Describe the purpose of this campaign..."
                        required
                    >{{ old('description') }}</textarea>
                </div>

                <hr>

                <h5 class="mb-3">Disaster Location</h5>

                <div class="mb-3">
                    <label class="form-label">Select Disaster</label>
                    <select
                        name="disaster_id"
                        id="disaster_id"
                        class="form-select"
                        required
                    >
                        <option value="">Choose a disaster</option>

                        @foreach ($disasters as $disaster)
                            <option
                                value="{{ $disaster->id }}"
                                {{ old('disaster_id') == $disaster->id ? 'selected' : '' }}
                            >
                                {{ $disaster->name }} ({{ $disaster->type }})
                            </option>
                        @endforeach
                    </select>

                    @if ($disasters->isEmpty())
                        <small class="text-danger">
                            No active disasters are currently available.
                        </small>
                    @endif
                </div>

                <div class="mb-3">
                    <label class="form-label">Select Affected Zone</label>
                    <select
                        name="zone_id"
                        id="zone_id"
                        class="form-select"
                        required
                    >
                        <option value="">Choose a zone</option>
                    </select>
                </div>

                <hr>

                <h5 class="mb-3">Resource Collection Target</h5>

                <div class="mb-3">
                    <label class="form-label">Resource Name</label>
                    <input
                        type="text"
                        name="resource_name"
                        class="form-control"
                        value="{{ old('resource_name') }}"
                        placeholder="e.g. Rice, Blankets, Drinking Water"
                        required
                    >
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Target Quantity</label>
                        <input
                            type="number"
                            name="target_quantity"
                            class="form-control"
                            min="1"
                            value="{{ old('target_quantity') }}"
                            required
                        >
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Unit</label>
                        <input
                            type="text"
                            name="unit"
                            class="form-control"
                            value="{{ old('unit') }}"
                            placeholder="e.g. bags, pieces, litres"
                            required
                        >
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label">Collection Deadline</label>
                    <input
                        type="date"
                        name="deadline"
                        class="form-control"
                        min="{{ now()->format('Y-m-d') }}"
                        value="{{ old('deadline') }}"
                        required
                    >
                </div>

                <button
                    type="submit"
                    class="btn btn-danger"
                    @disabled($disasters->isEmpty())
                >
                    Create Campaign
                </button>

            </form>
        </div>
    </div>
</div>

<script>
    const disasters = @json($disasters);
    const disasterSelect = document.getElementById('disaster_id');
    const zoneSelect = document.getElementById('zone_id');

    const oldZoneId = "{{ old('zone_id') }}";

    function updateZones() {
        const selectedDisasterId = disasterSelect.value;

        zoneSelect.innerHTML = '<option value="">Choose a zone</option>';

        const selectedDisaster = disasters.find(
            disaster => disaster.id == selectedDisasterId
        );

        if (selectedDisaster && selectedDisaster.zones) {
            selectedDisaster.zones.forEach(zone => {
                const option = document.createElement('option');

                option.value = zone.id;
                option.textContent =
                    zone.area_name + ' - ' +
                    zone.sub_district + ', ' +
                    zone.district;

                if (zone.id == oldZoneId) {
                    option.selected = true;
                }

                zoneSelect.appendChild(option);
            });
        }
    }

    disasterSelect.addEventListener('change', updateZones);

    if (disasterSelect.value) {
        updateZones();
    }
</script>

@endsection
