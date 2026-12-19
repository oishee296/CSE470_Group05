<?php

namespace App\Http\Controllers;

use App\Models\CorporateProfile;
use Illuminate\Http\Request;

class CorporateApprovalController extends Controller
{
    // Show all corporate applications.
    public function index()
    {
        $applications = CorporateProfile::with('user')
            ->latest()
            ->paginate(10);

        return view('admin.corporate.index', compact('applications'));
    }

    // Approve an application.
    public function approve(CorporateProfile $profile)
    {
        if ($profile->status !== 'pending') {
            return back()->with('error', 'This application has already been reviewed.');
        }

        $profile->update([
            'status' => 'approved',
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now(),
            'rejection_reason' => null,
        ]);

        return back()->with('success', 'Corporate application approved successfully.');
    }

    // Reject an application.
    public function reject(Request $request, CorporateProfile $profile)
    {
        if ($profile->status !== 'pending') {
            return back()->with('error', 'This application has already been reviewed.');
        }

        $data = $request->validate([
            'rejection_reason' => ['required', 'string', 'max:1000'],
        ]);

        $profile->update([
            'status' => 'rejected',
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now(),
            'rejection_reason' => $data['rejection_reason'],
        ]);

        return back()->with('success', 'Corporate application rejected.');
    }
}

