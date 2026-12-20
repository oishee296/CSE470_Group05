<?php

namespace App\Http\Controllers;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Corporate donors go to their corporate dashboard.
        if ($user->role === 'corporate_donor') {

            $profile = $user->corporateProfile;

            if (!$profile) {
                abort(404, 'Corporate profile not found.');
            }

            if ($profile->status === 'approved') {
                return redirect()->route('corporate.dashboard');
            }

            return redirect()->route('corporate.pending');
        }

        // All other roles use the general dashboard.
        return view('dashboard');
    }
}
