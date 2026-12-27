<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\CampaignItem;
use App\Models\DonationItem;
use App\Models\CampaignItemContribution;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CampaignContributionController extends Controller
{
    // Show the campaign items and the donor's matching donated items.
    public function create(Request $request, Campaign $campaign)
    {
        abort_unless($campaign->status === 'active', 404);

        $campaign->load('items');

        $donationItems = DonationItem::whereHas(
            'donation',
            function ($query) use ($request) {
                $query->where('user_id', $request->user()->id);
            }
        )
            ->with('donation')
            ->get()
            ->filter(function ($donationItem) use ($campaign) {
                return $donationItem->available_quantity > 0
                    && $campaign->items->contains(function ($item) use ($donationItem) {
                        return strcasecmp(
                            trim($item->resource_name),
                            trim($donationItem->item_name)
                        ) === 0
                        && strcasecmp(
                            trim($item->unit),
                            trim($donationItem->unit)
                        ) === 0;
                    });
            });

        return view('campaigns.contribute', compact(
            'campaign',
            'donationItems'
        ));
    }

    // Save a contribution to a campaign item.
    public function store(Request $request, CampaignItem $item)
    {
        $validated = $request->validate([
            'donation_item_id' => 'required|integer|exists:donation_items,id',
            'quantity' => 'required|integer|min:1',
        ]);

        DB::transaction(function () use ($request, $item, $validated) {

            $campaignItem = CampaignItem::whereKey($item->id)
                ->lockForUpdate()
                ->firstOrFail();

            $campaign = $campaignItem->campaign;

            if (
                $campaign->status !== 'active' ||
                $campaign->deadline->lt(today())
            ) {
                throw ValidationException::withMessages([
                    'quantity' => 'This campaign is no longer accepting contributions.',
                ]);
            }

            $donationItem = DonationItem::whereHas(
                'donation',
                function ($query) use ($request) {
                    $query->where('user_id', $request->user()->id);
                }
            )
                ->whereKey($validated['donation_item_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if (
                strcasecmp(
                    trim($donationItem->item_name),
                    trim($campaignItem->resource_name)
                ) !== 0 ||
                strcasecmp(
                    trim($donationItem->unit),
                    trim($campaignItem->unit)
                ) !== 0
            ) {
                throw ValidationException::withMessages([
                    'quantity' => 'Your donated item does not match this campaign resource.',
                ]);
            }

            $wishlistMatched = $donationItem->matches()->sum('quantity');

            $campaignContributed = $donationItem->campaignContributions()->sum('quantity');

            $availableQuantity = $donationItem->quantity
                - $wishlistMatched
                - $campaignContributed;

            $alreadyCollected = CampaignItemContribution::where(
                'campaign_item_id',
                $campaignItem->id
            )->sum('quantity');

            $remainingQuantity = $campaignItem->target_quantity - $alreadyCollected;

            if ($validated['quantity'] > $availableQuantity) {
                throw ValidationException::withMessages([
                    'quantity' => 'You do not have enough unmatched donated quantity.',
                ]);
            }

            if ($validated['quantity'] > $remainingQuantity) {
                throw ValidationException::withMessages([
                    'quantity' => 'The contribution exceeds the campaign target remaining.',
                ]);
            }

            CampaignItemContribution::create([
                'campaign_item_id' => $campaignItem->id,
                'donation_item_id' => $donationItem->id,
                'quantity' => $validated['quantity'],
            ]);
        });

        return redirect()
            ->route('campaigns.show', $item->campaign_id)
            ->with('success', 'Your donation has been contributed to the campaign successfully!');
    }
}
