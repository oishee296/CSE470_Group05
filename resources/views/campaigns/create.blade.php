
@extends('layouts.app')

@section('title', 'Create Campaign')

@section('content')
<div class="container mt-4">

    <h2 class="mb-4">Create Community Resource Campaign</h2>

    <div class="card shadow-sm">
        <div class="card-body p-4">

            <form action="{{ route('campaigns.store') }}" method="POST">
                @csrf

                {{-- Campaign Information --}}
                <h5 class="mb-3">Campaign Information</h5>

                <div class="mb-3">
                    <label class="form-label">Campaign Title</label>
                    <input
                        type="text"
                        name="title"
                        class="form-control"
                        value="{{ old('title') }}"
                        placeholder="e.g. Emergency Flood Relief"
                        required
                    >
                    @error('title')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Campaign Description</label>
                    <textarea
                        name="description"
                        class="form-control"
                        rows="4"
                        required
                    >{{ old('description') }}</textarea>
                    @error('description')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Disaster</label>

                        <select
                            name="disaster_id"
                            id="disaster_id"
                            class="form-select"
                            required
                        >
                            <option value="">Select a disaster</option>

                            @foreach ($disasters as $disaster)
                                <option
                                    value="{{ $disaster->id }}"
                                    {{ old('disaster_id') == $disaster->id ? 'selected' : '' }}
                                >
                                    {{ $disaster->name }}
                                </option>
                            @endforeach
                        </select>

                        @error('disaster_id')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Affected Zone</label>

                        <select
                            name="zone_id"
                            id="zone_id"
                            class="form-select"
                            required
                        >
                            <option value="">Select a zone</option>
                        </select>

                        @error('zone_id')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label">Collection Deadline</label>
                    <input
                        type="date"
                        name="deadline"
                        class="form-control"
                        min="{{ date('Y-m-d') }}"
                        value="{{ old('deadline') }}"
                        required
                    >
                    @error('deadline')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <hr>

                {{-- Resource Items --}}
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="mb-0">Resource Items and Targets</h5>

                    <button
                        type="button"
                        class="btn btn-outline-primary btn-sm"
                        id="addItem"
                    >
                        + Add Another Item
                    </button>
                </div>

                <p class="text-muted">
                    Add each required resource separately with its own target quantity.
                </p>

                <div id="itemsContainer">

                    @php
                        $oldItems = old('items', [
                            [
                                'resource_name' => '',
                                'target_quantity' => '',
                                'unit' => ''
                            ]
                        ]);
                    @endphp

                    @foreach ($oldItems as $index => $item)
                        <div class="resource-item border rounded p-3 mb-3">

                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <strong>Resource Item</strong>

                                <button
                                    type="button"
                                    class="btn btn-outline-danger btn-sm removeItem"
                                >
                                    Remove
                                </button>
                            </div>

                            <div class="row">

                                <div class="col-md-4 mb-2">
                                    <label class="form-label">Resource Name</label>
                                    <input
                                        type="text"
                                        name="items[{{ $index }}][resource_name]"
                                        class="form-control"
                                        value="{{ $item['resource_name'] ?? '' }}"
                                        placeholder="e.g. Drinking Water"
                                        required
                                    >
                                    @error("items.$index.resource_name")
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-4 mb-2">
                                    <label class="form-label">Target Quantity</label>
                                    <input
                                        type="number"
                                        name="items[{{ $index }}][target_quantity]"
                                        class="form-control"
                                        min="1"
                                        value="{{ $item['target_quantity'] ?? '' }}"
                                        placeholder="e.g. 500"
                                        required
                                    >
                                    @error("items.$index.target_quantity")
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-4 mb-2">
                                    <label class="form-label">Unit</label>
                                    <input
                                        type="text"
                                        name="items[{{ $index }}][unit]"
                                        class="form-control"
                                        value="{{ $item['unit'] ?? '' }}"
                                        placeholder="e.g. Bottles"
                                        required
                                    >
                                    @error("items.$index.unit")
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                            </div>
                        </div>
                    @endforeach

                </div>

                @error('items')
                    <div class="text-danger mb-3">{{ $message }}</div>
                @enderror

                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-danger">
                        Create Campaign
                    </button>

                    <a href="{{ route('campaigns.index') }}" class="btn btn-secondary">
                        Cancel
                    </a>
                </div>

            </form>

        </div>
    </div>
</div>

{{-- JavaScript --}}
<script>
    // Disaster and zone data from Laravel
    const disasters = @json($disasters);

    const disasterSelect = document.getElementById('disaster_id');
    const zoneSelect = document.getElementById('zone_id');

    const oldZoneId = @json(old('zone_id'));

    // Update zone dropdown based on selected disaster
    function updateZones(selectedZone = '') {

        zoneSelect.innerHTML = '<option value="">Select a zone</option>';

        const selectedDisaster = disasters.find(
            disaster => disaster.id == disasterSelect.value
        );

        if (selectedDisaster && selectedDisaster.zones) {

            selectedDisaster.zones.forEach(zone => {

                const option = document.createElement('option');

                option.value = zone.id;
                option.textContent =
                    zone.area_name + ', ' +
                    zone.sub_district + ', ' +
                    zone.district;

                if (zone.id == selectedZone) {
                    option.selected = true;
                }

                zoneSelect.appendChild(option);
            });
        }
    }

    disasterSelect.addEventListener('change', function () {
        updateZones();
    });

    // Restore previously selected zone after validation errors
    updateZones(oldZoneId);

    // Add and remove resource item rows
    const itemsContainer = document.getElementById('itemsContainer');
    const addItemButton = document.getElementById('addItem');

    let itemIndex = {{ count($oldItems) }};

    addItemButton.addEventListener('click', function () {

        const newItem = document.createElement('div');

        newItem.className = 'resource-item border rounded p-3 mb-3';

        newItem.innerHTML = `
            <div class="d-flex justify-content-between align-items-center mb-3">
                <strong>Resource Item</strong>

                <button
                    type="button"
                    class="btn btn-outline-danger btn-sm removeItem"
                >
                    Remove
                </button>
            </div>

            <div class="row">

                <div class="col-md-4 mb-2">
                    <label class="form-label">Resource Name</label>

                    <input
                        type="text"
                        name="items[${itemIndex}][resource_name]"
                        class="form-control"
                        placeholder="e.g. Drinking Water"
                        required
                    >
                </div>

                <div class="col-md-4 mb-2">
                    <label class="form-label">Target Quantity</label>

                    <input
                        type="number"
                        name="items[${itemIndex}][target_quantity]"
                        class="form-control"
                        min="1"
                        placeholder="e.g. 500"
                        required
                    >
                </div>

                <div class="col-md-4 mb-2">
                    <label class="form-label">Unit</label>

                    <input
                        type="text"
                        name="items[${itemIndex}][unit]"
                        class="form-control"
                        placeholder="e.g. Bottles"
                        required
                    >
                </div>

            </div>
        `;

        itemsContainer.appendChild(newItem);

        itemIndex++;
    });

    // Remove resource item
    itemsContainer.addEventListener('click', function (event) {

        if (event.target.classList.contains('removeItem')) {

            const allItems = document.querySelectorAll('.resource-item');

            if (allItems.length > 1) {
                event.target.closest('.resource-item').remove();
            } else {
                alert('A campaign must have at least one resource item.');
            }
        }
    });
</script>

@endsection
