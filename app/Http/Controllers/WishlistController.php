<?php

namespace App\Http\Controllers;

use App\Models\Wishlist;
use App\Models\WishlistItem;
use App\Models\WarehouseHub;
use App\Models\DonationItem;
use App\Models\DonationItemMatch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class WishlistController extends Controller
{
    // Show wishlists to logistics managers and donors.
    public function index()
    {
        $query = Wishlist::with(['warehouse', 'items'])->latest();

        // Donors can only see active wishlists.
        if (auth()->user()->role !== 'logistics_manager') {
            $query->where('status', 'active');
        }

        $wishlists = $query->paginate(10);

        return view('wishlist.index', compact('wishlists'));
    }

    // Show one wishlist and its requested items and matching history.
    public function show(Wishlist $wishlist)
    {
        $wishlist->load(['warehouse', 'items']);

        $matchingHistoryQuery = DonationItemMatch::whereHas(
            'wishlistItem',
            function ($query) use ($wishlist) {
                $query->where('wishlist_id', $wishlist->id);
            }
        )->with([
            'donationItem.donation.user',
            'wishlistItem'
        ]);

        // Managers see all contributions.
        // Donors see only their own contributions.
        if (auth()->user()->role !== 'logistics_manager') {
            $matchingHistoryQuery->whereHas(
                'donationItem.donation',
                function ($query) {
                    $query->where('user_id', auth()->id());
                }
            );
        }

        $matchingHistory = $matchingHistoryQuery->latest()->get();

        return view('wishlist.show', compact(
            'wishlist',
            'matchingHistory'
        ));
    }

    // Show the form for creating a wishlist.
    public function create()
    {
        $warehouses = WarehouseHub::all();

        return view('wishlist.create', compact('warehouses'));
    }

    // Save a new wishlist.
    public function store(Request $request)
    {
        $validated = $request->validate([
            'warehouse_id' => 'required|exists:warehouse_hubs,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:2000',
        ]);

        $wishlist = Wishlist::create([
            'warehouse_id' => $validated['warehouse_id'],
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'status' => 'active',
        ]);

        return redirect()
            ->route('wishlists.show', $wishlist->id)
            ->with('success', 'Warehouse wishlist created successfully!');
    }

    // Show the form for adding an item.
    public function createItem(Wishlist $wishlist)
    {
        return view('wishlist.create-item', compact('wishlist'));
    }

    // Save a requested item.
    public function storeItem(Request $request, Wishlist $wishlist)
    {
        $validated = $request->validate([
            'item_name' => 'required|string|max:255',
            'requested_quantity' => 'required|integer|min:1',
            'unit' => 'required|string|max:50',
            'urgency' => 'required|in:low,medium,high',
        ]);

        $wishlist->items()->create([
            'item_name' => $validated['item_name'],
            'requested_quantity' => $validated['requested_quantity'],
            'fulfilled_quantity' => 0,
            'unit' => $validated['unit'],
            'urgency' => $validated['urgency'],
        ]);

        return redirect()
            ->route('wishlists.show', $wishlist->id)
            ->with('success', 'Wishlist item added successfully!');
    }

    // Show matching donations and all items required by the warehouse.
    public function createMatch(Request $request, WishlistItem $item)
    {
        abort_unless($item->wishlist->status === 'active', 404);

        // Get the logged-in donor's own matching donations.
        // Works for individual and corporate donors.
        $donationItems = DonationItem::whereHas(
            'donation',
            function ($query) use ($request) {
                $query->where('user_id', $request->user()->id);
            }
        )
            ->where('item_name', $item->item_name)
            ->where('unit', $item->unit)
            ->with('donation')
            ->get()
            ->filter(function ($donationItem) {
                return $donationItem->available_quantity > 0;
            });

        // Get every item requested in this warehouse wishlist.
        $requiredItems = $item->wishlist->items()->get();

        return view('wishlist.match', compact(
            'item',
            'donationItems',
            'requiredItems'
        ));
    }

    // Save a donation-to-wishlist match.
    public function storeMatch(Request $request, WishlistItem $item)
    {
        $validated = $request->validate([
            'donation_item_id' => 'required|integer|exists:donation_items,id',
            'quantity' => 'required|integer|min:1',
        ]);

        DB::transaction(function () use ($request, $item, $validated) {

            // Lock wishlist item to prevent simultaneous over-fulfillment.
            $wishlistItem = WishlistItem::whereKey($item->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($wishlistItem->wishlist->status !== 'active') {
                throw ValidationException::withMessages([
                    'quantity' => 'This wishlist is no longer active.',
                ]);
            }

            // Verify that the donation belongs to the logged-in user.
            $donationItem = DonationItem::whereHas(
                'donation',
                function ($query) use ($request) {
                    $query->where('user_id', $request->user()->id);
                }
            )
                ->whereKey($validated['donation_item_id'])
                ->lockForUpdate()
                ->firstOrFail();

            // Check item name and unit.
            if (
                strcasecmp(trim($donationItem->item_name), trim($wishlistItem->item_name)) !== 0 ||
                strcasecmp(trim($donationItem->unit), trim($wishlistItem->unit)) !== 0
            ) {
                throw ValidationException::withMessages([
                    'quantity' => 'The donated item does not match this warehouse request.',
                ]);
            }

            // Calculate quantity already matched to warehouse wishlists.
            $alreadyMatched = DonationItemMatch::where(
                'donation_item_id',
                $donationItem->id
            )->sum('quantity');

            // Calculate quantity already contributed to campaigns.
            $alreadyContributedToCampaigns = $donationItem
                ->campaignContributions()
                ->sum('quantity');

            // Calculate total remaining donation quantity.
            $availableQuantity = $donationItem->quantity
                - $alreadyMatched
                - $alreadyContributedToCampaigns;

            // Calculate remaining warehouse requirement.
            $fulfilledQuantity = DonationItemMatch::where(
                'wishlist_item_id',
                $wishlistItem->id
            )->sum('quantity');

            $remainingQuantity = $wishlistItem->requested_quantity
                - $fulfilledQuantity;

            // Prevent allocation beyond available donation quantity.
            if ($validated['quantity'] > $availableQuantity) {
                throw ValidationException::withMessages([
                    'quantity' => 'You do not have enough unmatched donated quantity.',
                ]);
            }

            // Prevent over-fulfillment of warehouse requests.
            if ($validated['quantity'] > $remainingQuantity) {
                throw ValidationException::withMessages([
                    'quantity' => 'The requested quantity exceeds the warehouse shortage.',
                ]);
            }

            // Save the match.
            DonationItemMatch::create([
                'donation_item_id' => $donationItem->id,
                'wishlist_item_id' => $wishlistItem->id,
                'quantity' => $validated['quantity'],
            ]);
        });

        return redirect()
            ->route('wishlists.show', $item->wishlist_id)
            ->with('success', 'Donation successfully matched to the warehouse request!');
    }
}
