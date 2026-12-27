<?php

namespace App\Http\Controllers;

use App\Models\Disaster;
use App\Models\FundPledge;
use App\Models\Shelter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class FundController extends Controller
{
    // Display available disasters and shelters for funding.

    public function index()
    {
        $disasters = Disaster::where('status', 'Active')->get();

        $shelters = Shelter::where('is_active', true)->get();

        foreach ($disasters as $disaster) {
            $disaster->amount_raised = FundPledge::where(
                'disaster_id',
                $disaster->id
            )->where('status', 'paid')->sum('amount');

            $disaster->progress = $disaster->funding_goal > 0
                ? min(100, ($disaster->amount_raised / $disaster->funding_goal) * 100)
                : 0;
        }

        foreach ($shelters as $shelter) {
            $shelter->amount_raised = FundPledge::where(
                'shelter_id',
                $shelter->id
            )->where('status', 'paid')->sum('amount');

            $shelter->progress = $shelter->funding_goal > 0
                ? min(100, ($shelter->amount_raised / $shelter->funding_goal) * 100)
                : 0;
        }

        return view('funds.index', compact('disasters', 'shelters'));
    }


    // Display the pledge form.
    public function create(Request $request)
    {
        $request->validate([
            'disaster_id' => 'nullable|exists:disasters,id|required_without:shelter_id',
            'shelter_id' => 'nullable|exists:shelters,id|required_without:disaster_id',
        ]);

        if ($request->filled('disaster_id') && $request->filled('shelter_id')) {
            return back()->withErrors([
                'destination' => 'Choose either a disaster or a shelter, not both.',
            ]);
        }

        $disaster = $request->disaster_id
            ? Disaster::findOrFail($request->disaster_id)
            : null;

        $shelter = $request->shelter_id
            ? Shelter::findOrFail($request->shelter_id)
            : null;

        return view('funds.create', compact('disaster', 'shelter'));
    }

    // Create a pending pledge and initiate SSLCOMMERZ payment.
    public function store(Request $request)
    {
        $validated = $request->validate([
            'disaster_id' => 'nullable|exists:disasters,id|required_without:shelter_id',
            'shelter_id' => 'nullable|exists:shelters,id|required_without:disaster_id',

            'amount' => 'required|numeric|min:10|max:10000000',

            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email|max:255',
            'customer_phone' => 'required|string|max:30',
            'customer_address' => 'required|string|max:255',
            'customer_city' => 'required|string|max:255',
            'customer_postcode' => 'required|string|max:20',
        ]);

        if (!empty($validated['disaster_id']) && !empty($validated['shelter_id'])) {
            return back()->withErrors([
                'destination' => 'Choose only one funding destination.',
            ])->withInput();
        }

        $transactionId = 'PLEDGE_' . strtoupper(Str::random(20));

        $pledge = FundPledge::create([
            'user_id' => auth()->id(),

            'disaster_id' => $validated['disaster_id'] ?? null,
            'shelter_id' => $validated['shelter_id'] ?? null,

            'amount' => $validated['amount'],

            'customer_name' => $validated['customer_name'],
            'customer_email' => $validated['customer_email'],
            'customer_phone' => $validated['customer_phone'],
            'customer_address' => $validated['customer_address'],
            'customer_city' => $validated['customer_city'],
            'customer_postcode' => $validated['customer_postcode'],
            'customer_country' => 'Bangladesh',

            'transaction_id' => $transactionId,
            'status' => 'pending',
        ]);

        $sandbox = config('services.sslcommerz.sandbox');

        $apiUrl = $sandbox
            ? 'https://sandbox.sslcommerz.com/gwprocess/v4/api.php'
            : 'https://securepay.sslcommerz.com/gwprocess/v4/api.php';

        $response = Http::asForm()->post($apiUrl, [
            'store_id' => config('services.sslcommerz.store_id'),
            'store_passwd' => config('services.sslcommerz.store_password'),

            'total_amount' => $pledge->amount,
            'currency' => 'BDT',
            'tran_id' => $pledge->transaction_id,

            'success_url' => route('funds.success'),
            'fail_url' => route('funds.fail'),
            'cancel_url' => route('funds.cancel'),
            'ipn_url' => route('funds.ipn'),

            'cus_name' => $pledge->customer_name,
            'cus_email' => $pledge->customer_email,
            'cus_add1' => $pledge->customer_address,
            'cus_city' => $pledge->customer_city,
            'cus_postcode' => $pledge->customer_postcode,
            'cus_country' => $pledge->customer_country,
            'cus_phone' => $pledge->customer_phone,

            'shipping_method' => 'NO',
            'product_name' => 'Disaster Relief Financial Pledge',
            'product_category' => 'Donation',
            'product_profile' => 'non-physical-goods',
        ]);

        if (!$response->successful()) {
            $pledge->update(['status' => 'failed']);

            return redirect()->route('funds.index')
                ->with('error', 'Unable to connect to the payment gateway.');
        }

        $result = $response->json();

        if (
            empty($result['GatewayPageURL']) ||
            ($result['status'] ?? '') !== 'SUCCESS'
        ) {
            $pledge->update(['status' => 'failed']);

            return redirect()->route('funds.index')
                ->with('error', 'Payment session could not be created.');
        }

        return redirect()->away($result['GatewayPageURL']);
    }

    // Handle successful browser callback.
    public function success(Request $request)
    {
        $transactionId = $request->input('tran_id');

        if (!$transactionId) {
            return redirect()->route('funds.index')
                ->with('error', 'Invalid payment response.');
        }

        $pledge = FundPledge::where(
            'transaction_id',
            $transactionId
        )->first();

        if (!$pledge) {
            return redirect()->route('funds.index')
                ->with('error', 'Pledge not found.');
        }

        $this->verifyAndUpdate($pledge, $request->all());

        return redirect()->route('funds.history')
            ->with('success', 'Payment response received. Check your pledge status.');
    }

    // Handle failed browser callback.
    public function fail(Request $request)
    {
        $pledge = FundPledge::where(
            'transaction_id',
            $request->input('tran_id')
        )->first();

        if ($pledge && $pledge->status === 'pending') {
            $pledge->update(['status' => 'failed']);
        }

        return redirect()->route('funds.history')
            ->with('error', 'Payment was unsuccessful.');
    }

    // Handle cancelled browser callback.
    public function cancel(Request $request)
    {
        $pledge = FundPledge::where(
            'transaction_id',
            $request->input('tran_id')
        )->first();

        if ($pledge && $pledge->status === 'pending') {
            $pledge->update(['status' => 'cancelled']);
        }

        return redirect()->route('funds.history')
            ->with('error', 'Payment was cancelled.');
    }

    // Receive SSLCOMMERZ IPN notification.
    public function ipn(Request $request)
    {
        $transactionId = $request->input('tran_id');

        if (!$transactionId) {
            return response('Invalid transaction', 400);
        }

        $pledge = FundPledge::where(
            'transaction_id',
            $transactionId
        )->first();

        if (!$pledge) {
            return response('Pledge not found', 404);
        }

        $this->verifyAndUpdate($pledge, $request->all());

        return response('IPN received', 200);
    }

    // Verify payment directly with SSLCOMMERZ.
    private function verifyAndUpdate(FundPledge $pledge, array $data): bool
    {
        if ($pledge->status === 'paid') {
            return true;
        }

        $validationId = $data['val_id'] ?? null;

        if (!$validationId) {
            return false;
        }

        $sandbox = config('services.sslcommerz.sandbox');

        $apiUrl = $sandbox
            ? 'https://sandbox.sslcommerz.com/validator/api/validationserverAPI.php'
            : 'https://securepay.sslcommerz.com/validator/api/validationserverAPI.php';

        $response = Http::get($apiUrl, [
            'val_id' => $validationId,
            'store_id' => config('services.sslcommerz.store_id'),
            'store_passwd' => config('services.sslcommerz.store_password'),
            'format' => 'json',
        ]);

        if (!$response->successful()) {
            return false;
        }

        $result = $response->json();

        $valid = ($result['status'] ?? '') === 'VALID'
            && ($result['tran_id'] ?? '') === $pledge->transaction_id
            && (float) ($result['amount'] ?? 0) === (float) $pledge->amount
            && ($result['currency'] ?? '') === 'BDT'
            && (int) ($result['risk_level'] ?? 0) === 0;

        if (!$valid) {
            return false;
        }

        return DB::transaction(function () use ($pledge, $validationId) {

            $lockedPledge = FundPledge::whereKey($pledge->id)
                ->lockForUpdate()
                ->first();

            if ($lockedPledge->status === 'paid') {
                return true;
            }

            $lockedPledge->update([
                'status' => 'paid',
                'validation_id' => $validationId,
                'paid_at' => now(),
            ]);

            return true;
        });
    }

    // Display the logged-in donor's pledge history.
    public function history()
    {
        $pledges = FundPledge::where('user_id', auth()->id())
            ->with(['disaster', 'shelter'])
            ->latest()
            ->get();

        return view('funds.history', compact('pledges'));
    }
}
