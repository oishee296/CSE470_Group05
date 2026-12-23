<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DonationController extends Controller
{
    // Check whether a corporate donor has been approved.
    private function checkCorporateApproval(Request $request)
    {
        if ($request->user()->role === 'corporate_donor') {

            $profile = $request->user()->corporateProfile;

            if (!$profile || $profile->status !== 'approved') {
                abort(403, 'Your corporate account must be approved before making donations.');
            }
        }
    }

    // Show all registered donations.
    public function index(Request $request)
    {
        $this->checkCorporateApproval($request);

        $donations = $request->user()
            ->donations()
            ->with('items')
            ->latest()
            ->paginate(10);

        return view('donations.index', compact('donations'));
    }

    // Show the donation form.
    public function create(Request $request)
    {
        $this->checkCorporateApproval($request);

        return view('donations.form');
    }

    // Validate and save a donation with its item rows.
    public function store(Request $request)
    {
        $this->checkCorporateApproval($request);

        $validated = $request->validate([

            'donor_name' => 'required|string|max:255',
            'donor_email' => 'nullable|email|max:255',
            'donor_phone' => 'nullable|string|max:30',
            'drop_off_location' => 'required|string|max:255',
            'donation_date' => 'required|date',
            'notes' => 'nullable|string|max:2000',

            'items' => 'required|array|min:1',

            'items.*.item_name' => 'required|string|max:255',

            'items.*.quantity' => 'required|integer|min:1',

            'items.*.unit' => 'required|string|max:50',

            'items.*.unit_price' => 'required|numeric|gt:0|max:9999999999.99',
        ]);

        $userId = $request->user()->id;

        $donation = DB::transaction(function () use ($validated, $userId) {

            // Create the main donation record.
            $donation = Donation::create([
                'user_id' => $userId,
                'donor_name' => $validated['donor_name'],
                'donor_email' => $validated['donor_email'] ?? null,
                'donor_phone' => $validated['donor_phone'] ?? null,
                'drop_off_location' => $validated['drop_off_location'],
                'donation_date' => $validated['donation_date'],
                'notes' => $validated['notes'] ?? null,
            ]);

            // Generate the receipt number.
            $receiptNumber = 'SHARE-R6-' . now()->format('Ymd') . '-' . str_pad(
                (string) $donation->id,
                6,
                '0',
                STR_PAD_LEFT
            );

            $donation->update([
                'receipt_number' => $receiptNumber
            ]);

            // Save each donated item with its calculated price.
            foreach ($validated['items'] as $item) {

                $quantity = (int) $item['quantity'];

                $unitPrice = round((float) $item['unit_price'], 2);

                // Calculate total on the server.
                $totalPrice = round($quantity * $unitPrice, 2);

                $donation->items()->create([
                    'item_name' => $item['item_name'],
                    'quantity' => $quantity,
                    'unit' => $item['unit'],
                    'unit_price' => $unitPrice,
                    'total_price' => $totalPrice,
                ]);
            }

            return $donation;
        });

        return redirect()
            ->route('donations.receipt', $donation->id)
            ->with('success', 'Donation registered successfully.');
    }

    // Show the receipt for one donation.
    public function receipt(Request $request, Donation $donation)
    {
        $this->checkCorporateApproval($request);

        // Users can only view their own receipts.
        abort_unless(
            (int) $donation->user_id === (int) $request->user()->id,
            403
        );

        $donation->load('items');

        return view('donations.receipt', compact('donation'));
    }
}
