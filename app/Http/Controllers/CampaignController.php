<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\CampaignItem;
use App\Models\Disaster;
use App\Models\Zone;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CampaignController extends Controller
{
    // Only donors can manage campaigns
    private function ensureDonor()
    {
        abort_unless(
            auth()->user()?->role === 'donor',
            403,
            'Only donors can manage campaigns.'
        );
    }

    // Display all active campaigns
    public function index()
    {
        $campaigns = Campaign::with(['user', 'disaster', 'zone', 'items'])
            ->where('status', 'active')
            ->latest()
            ->get();

        return view('campaigns.index', compact('campaigns'));
    }

    // Show campaign creation form
    public function create()
    {
        $this->ensureDonor();

        $disasters = Disaster::where('status', 'Active')
            ->with('zones')
            ->get();

        return view('campaigns.create', compact('disasters'));
    }

    // Store a new campaign with multiple resource items
    public function store(Request $request)
    {
        $this->ensureDonor();

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string|max:3000',
            'disaster_id' => 'required|exists:disasters,id',
            'zone_id' => 'required|exists:zones,id',
            'deadline' => 'required|date|after_or_equal:today',

            'items' => 'required|array|min:1',
            'items.*.resource_name' => 'required|string|max:255',
            'items.*.target_quantity' => 'required|integer|min:1',
            'items.*.unit' => 'required|string|max:50',
        ]);

        // Check that the zone belongs to the selected disaster
        $zone = Zone::where('id', $validated['zone_id'])
            ->where('disaster_id', $validated['disaster_id'])
            ->first();

        if (!$zone) {
            return back()
                ->withErrors([
                    'zone_id' => 'The selected zone does not belong to this disaster.'
                ])
                ->withInput();
        }

        // Save campaign and its items together
        DB::transaction(function () use ($validated) {

            $campaign = Campaign::create([
                'user_id' => auth()->id(),
                'disaster_id' => $validated['disaster_id'],
                'zone_id' => $validated['zone_id'],
                'title' => $validated['title'],
                'description' => $validated['description'],
                'deadline' => $validated['deadline'],
                'status' => 'active',
            ]);

            foreach ($validated['items'] as $item) {
                $campaign->items()->create([
                    'resource_name' => $item['resource_name'],
                    'target_quantity' => $item['target_quantity'],
                    'unit' => $item['unit'],
                ]);
            }
        });

        return redirect()
            ->route('campaigns.index')
            ->with('success', 'Campaign created successfully!');
    }

    // Show one campaign
    public function show(Campaign $campaign)
    {
        $campaign->load([
            'user',
            'disaster',
            'zone',
            'items.contributions.donationItem.donation.user',
        ]);

        return view('campaigns.show', compact('campaign'));
    }

    // Show edit form
    public function edit(Campaign $campaign)
    {
        $this->ensureDonor();

        abort_unless(
            (int) $campaign->user_id === (int) auth()->id(),
            403
        );

        $disasters = Disaster::where('status', 'Active')
            ->with('zones')
            ->get();

        $campaign->load('items');

        return view('campaigns.edit', compact('campaign', 'disasters'));
    }

    // Update campaign and its resource items
    public function update(Request $request, Campaign $campaign)
    {
        $this->ensureDonor();

        abort_unless(
            (int) $campaign->user_id === (int) auth()->id(),
            403
        );

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string|max:3000',
            'disaster_id' => 'required|exists:disasters,id',
            'zone_id' => 'required|exists:zones,id',
            'deadline' => 'required|date|after_or_equal:today',

            'items' => 'required|array|min:1',
            'items.*.resource_name' => 'required|string|max:255',
            'items.*.target_quantity' => 'required|integer|min:1',
            'items.*.unit' => 'required|string|max:50',
        ]);

        $zone = Zone::where('id', $validated['zone_id'])
            ->where('disaster_id', $validated['disaster_id'])
            ->first();

        if (!$zone) {
            return back()
                ->withErrors([
                    'zone_id' => 'The selected zone does not belong to this disaster.'
                ])
                ->withInput();
        }

        DB::transaction(function () use ($validated, $campaign) {

            $campaign->update([
                'disaster_id' => $validated['disaster_id'],
                'zone_id' => $validated['zone_id'],
                'title' => $validated['title'],
                'description' => $validated['description'],
                'deadline' => $validated['deadline'],
            ]);

            $existingItems = $campaign->items()
                ->with('contributions')
                ->get();

            // Do not delete campaign items that already have contributions.
            foreach ($existingItems as $existingItem) {

                if ($existingItem->contributions->isNotEmpty()) {
                    $stillExists = collect($validated['items'])->contains(
                        function ($newItem) use ($existingItem) {
                            return strcasecmp(
                                trim($newItem['resource_name']),
                                trim($existingItem->resource_name)
                            ) === 0
                            && strcasecmp(
                                trim($newItem['unit']),
                                trim($existingItem->unit)
                            ) === 0;
                        }
                    );

                    if (!$stillExists) {
                        throw ValidationException::withMessages([
                            'items' => 'You cannot remove a resource item that already has contributions.',
                        ]);
                    }
                }
            }

            foreach ($validated['items'] as $newItem) {

                $existingItem = $existingItems->first(
                    function ($oldItem) use ($newItem) {
                        return strcasecmp(
                            trim($oldItem->resource_name),
                            trim($newItem['resource_name'])
                        ) === 0
                        && strcasecmp(
                            trim($oldItem->unit),
                            trim($newItem['unit'])
                        ) === 0;
                    }
                );

                if ($existingItem) {

                    if (
                        $existingItem->contributions->sum('quantity')
                        > $newItem['target_quantity']
                    ) {
                        throw ValidationException::withMessages([
                            'items' => 'The target quantity cannot be lower than the quantity already contributed.',
                        ]);
                    }

                    $existingItem->update([
                        'target_quantity' => $newItem['target_quantity'],
                    ]);

                } else {

                    $campaign->items()->create([
                        'resource_name' => $newItem['resource_name'],
                        'target_quantity' => $newItem['target_quantity'],
                        'unit' => $newItem['unit'],
                    ]);
                }
            }

            // Delete only old items without contributions.
            foreach ($existingItems as $existingItem) {
                if (
                    $existingItem->contributions->isEmpty() &&
                    !collect($validated['items'])->contains(
                        function ($newItem) use ($existingItem) {
                            return strcasecmp(
                                trim($newItem['resource_name']),
                                trim($existingItem->resource_name)
                            ) === 0
                            && strcasecmp(
                                trim($newItem['unit']),
                                trim($existingItem->unit)
                            ) === 0;
                        }
                    )
                ) {
                    $existingItem->delete();
                }
            }
        });

        return redirect()
            ->route('campaigns.show', $campaign->id)
            ->with('success', 'Campaign updated successfully!');
    }



    // Cancel campaign
    public function destroy(Campaign $campaign)
    {
        $this->ensureDonor();

        abort_unless(
            (int) $campaign->user_id === (int) auth()->id(),
            403
        );

        $campaign->update([
            'status' => 'cancelled',
        ]);

        return redirect()
            ->route('campaigns.index')
            ->with('success', 'Campaign cancelled successfully!');
    }
}
