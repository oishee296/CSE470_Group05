<?php

namespace App\Http\Controllers;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class CorporateController extends Controller
{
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

    public function dashboard()
    {
        $user = auth()->user();

        $profile = $user->corporateProfile;

        if (!$profile || $profile->status !== 'approved') {
            return redirect()->route('corporate.pending');
        }

        $donations = $user->donations()
            ->with('items')
            ->orderByDesc('donation_date')
            ->orderByDesc('created_at')
            ->get();

        // Total number of donations
        $totalDonations = $donations->count();

        // Total quantity of all donated items
        $totalQuantity = $donations->sum(function ($donation) {
            return $donation->items->sum('quantity');
        });

        // Total number of individual item entries
        $totalItemEntries = $donations->sum(function ($donation) {
            return $donation->items->count();
        });

        // Total monetary value of all donations
        $totalContributionValue = $donations->sum(function ($donation) {
            return $donation->items->sum('total_price');
        });

        return view('corporate.dashboard', compact(
            'profile',
            'donations',
            'totalDonations',
            'totalQuantity',
            'totalItemEntries',
            'totalContributionValue'
        ));
    }
    public function annualStatement(Request $request)
    {
        $user = auth()->user();

        $profile = $user->corporateProfile;

        if (!$profile || $profile->status !== 'approved') {
            return redirect()->route('corporate.pending');
        }

        // Validate selected year
        $validated = $request->validate([
            'year' => 'required|integer|min:2000|max:' . now()->year,
        ]);

        $year = (int) $validated['year'];

        // Get donations from the selected year
        $donations = $user->donations()
            ->with('items')
            ->whereYear('donation_date', $year)
            ->orderBy('donation_date')
            ->get();

        // Calculate yearly contribution value
        $totalContributionValue = $donations->sum(function ($donation) {
            return $donation->items->sum('total_price');
        });

        // Calculate total quantity
        $totalQuantity = $donations->sum(function ($donation) {
            return $donation->items->sum('quantity');
        });

        // Generate PDF
        $pdf = Pdf::loadView(
            'corporate.annual-statement-pdf',
            compact(
                'profile',
                'donations',
                'year',
                'totalContributionValue',
                'totalQuantity'
            )
        );

        return $pdf->setPaper('a4', 'landscape')
            ->download('SHARE-Annual-Statement-' . $year . '.pdf');
    }
}
