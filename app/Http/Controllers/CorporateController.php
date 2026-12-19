<?php

namespace App\Http\Controllers;

class CorporateController extends Controller
{
    // Show the pending approval page.
    public function pending()
    {
        $profile = auth()->user()->corporateProfile;

        if (!$profile) {
            abort(404);
        }

        if ($profile->status === 'approved') {
            return redirect()->route('corporate.dashboard');
        }

        return view('corporate.pending', compact('profile'));
    }

    // Show the corporate dashboard.
    public function dashboard()
    {
        $user = auth()->user();
        $profile = $user->corporateProfile;

        // Only approved corporate donors can access this dashboard.
        if (!$profile || $profile->status !== 'approved') {
            return redirect()->route('corporate.pending');
        }

        // Retrieve this corporate donor's donations and their items.
        $donations = $user->donations()
            ->with('items')
            ->orderByDesc('donation_date')
            ->orderByDesc('created_at')
            ->get();

        // Calculate total number of donations.
        $totalDonations = $donations->count();

        // Calculate total quantity of all donated items.
        $totalQuantity = $donations->sum(function ($donation) {
            return $donation->items->sum('quantity');
        });

        // Count the total number of item entries.
        $totalItemEntries = $donations->sum(function ($donation) {
            return $donation->items->count();
        });

        return view('corporate.dashboard', compact(
            'profile',
            'donations',
            'totalDonations',
            'totalQuantity',
            'totalItemEntries'
        ));
    }
}
