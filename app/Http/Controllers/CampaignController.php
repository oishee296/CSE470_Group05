<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\Disaster;
use App\Models\Zone;
use Illuminate\Http\Request;

class CampaignController extends Controller
{
    // Ensure only donors can create or manage campaigns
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
        $campaigns = Campaign::with(['user', 'disaster', 'zone'])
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

    // Store a new campaign
    public function store(Request $request)
    {
        $this->ensureDonor();

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string|max:3000',
            'disaster_id' => 'required|exists:disasters,id',
            'zone_id' => 'required|exists:zones,id',
            'resource_name' => 'required|string|max:255',
            'target_quantity' => 'required|integer|min:1',
            'unit' => 'required|string|max:50',
            'deadline' => 'required|date|after_or_equal:today',
        ]);

        // Ensure the selected zone belongs to the selected disaster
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

        Campaign::create([
            'user_id' => auth()->id(),
            'disaster_id' => $validated['disaster_id'],
            'zone_id' => $validated['zone_id'],
            'title' => $validated['title'],
            'description' => $validated['description'],
            'resource_name' => $validated['resource_name'],
            'target_quantity' => $validated['target_quantity'],
            'unit' => $validated['unit'],
            'deadline' => $validated['deadline'],
            'status' => 'active',
        ]);

        return redirect()
            ->route('campaigns.index')
            ->with('success', 'Campaign created successfully!');
    }

    // Show one campaign
    public function show(Campaign $campaign)
    {
        $campaign->load(['user', 'disaster', 'zone']);

        return view('campaigns.show', compact('campaign'));
    }

    // Show edit form (only donor creator can edit)
    public function edit(Campaign $campaign)
    {
        $this->ensureDonor();

        abort_unless(
            (int) $campaign->user_id === (int) auth()->id(),
            403,
            'You can only edit your own campaigns.'
        );

        $disasters = Disaster::where('status', 'Active')
            ->with('zones')
            ->get();

        return view('campaigns.edit', compact('campaign', 'disasters'));
    }

    // Update campaign (only donor creator can update)
    public function update(Request $request, Campaign $campaign)
    {
        $this->ensureDonor();

        abort_unless(
            (int) $campaign->user_id === (int) auth()->id(),
            403,
            'You can only update your own campaigns.'
        );

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string|max:3000',
            'disaster_id' => 'required|exists:disasters,id',
            'zone_id' => 'required|exists:zones,id',
            'resource_name' => 'required|string|max:255',
            'target_quantity' => 'required|integer|min:1',
            'unit' => 'required|string|max:50',
            'deadline' => 'required|date|after_or_equal:today',
        ]);

        // Ensure the selected zone belongs to the selected disaster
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

        $campaign->update($validated);

        return redirect()
            ->route('campaigns.index')
            ->with('success', 'Campaign updated successfully!');
    }

    // Cancel campaign (only donor creator can cancel)
    public function destroy(Campaign $campaign)
    {
        $this->ensureDonor();

        abort_unless(
            (int) $campaign->user_id === (int) auth()->id(),
            403,
            'You can only cancel your own campaigns.'
        );

        $campaign->update([
            'status' => 'cancelled',
        ]);

        return redirect()
            ->route('campaigns.index')
            ->with('success', 'Campaign cancelled successfully!');
    }
}
