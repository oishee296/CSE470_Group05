<?php

namespace App\Http\Controllers;

use App\Models\DonationItem;

class DonatedItemController extends Controller
{
    // Display the logged-in donor's donated items and allocation history.
    public function index()
    {
        $donationItems = DonationItem::whereHas(
            'donation',
            function ($query) {
                $query->where('user_id', auth()->id());
            }
        )
            ->with('donation')
            ->latest()
            ->get();

        // Calculate allocation details for each donated item.
        foreach ($donationItems as $item) {

            // Quantity matched with warehouse wishlists.
            $item->wishlist_allocated = $item->matches()->sum('quantity');

            // Quantity contributed to campaigns.
            $item->campaign_allocated = $item->campaignContributions()->sum('quantity');

            // Total quantity allocated.
            $item->total_allocated =
                $item->wishlist_allocated + $item->campaign_allocated;

            // Quantity still available for allocation.
            $item->remaining_quantity = max(
                0,
                $item->quantity - $item->total_allocated
            );
        }

        return view('donated-items.index', compact('donationItems'));
    }
}
