<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CorporateController extends Controller
{
    // Show the pending approval page.
    public function pending()
    {
        $profile = auth()->user()->corporateProfile;

        if (!$profile) {
            abort(404);
        }

        // If already approved, send the user to the dashboard.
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

        if (!$profile || $profile->status !== 'approved') {
            return redirect()->route('corporate.pending');
        }

        return view('corporate.dashboard', compact('profile'));
    }
}
