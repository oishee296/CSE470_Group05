<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AuthController extends Controller
{
    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],

            'role' => [
                'required',
                Rule::in([
                    User::ROLE_CITIZEN,
                    User::ROLE_DONOR,
                    User::ROLE_CORPORATE_DONOR,
                ]),
            ],

            'company_name' => ['required_if:role,corporate_donor', 'nullable', 'string', 'max:255'],
            'company_address' => ['required_if:role,corporate_donor', 'nullable', 'string'],
            'tax_identification_number' => [
                'required_if:role,corporate_donor',
                'nullable',
                'string',
                'max:100',
                'unique:corporate_profiles,tax_identification_number',
            ],
            'contact_person' => ['required_if:role,corporate_donor', 'nullable', 'string', 'max:255'],
            'contact_phone' => ['required_if:role,corporate_donor', 'nullable', 'string', 'max:30'],
        ]);

        $user = DB::transaction(function () use ($data) {

            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $data['password'],
                'role' => $data['role'],
            ]);

            if ($data['role'] === User::ROLE_CORPORATE_DONOR) {
                $user->corporateProfile()->create([
                    'company_name' => $data['company_name'],
                    'company_address' => $data['company_address'],
                    'tax_identification_number' => $data['tax_identification_number'],
                    'contact_person' => $data['contact_person'],
                    'contact_phone' => $data['contact_phone'],
                    'status' => 'pending',
                ]);
            }

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();

        if ($user->role === User::ROLE_CORPORATE_DONOR) {
            return redirect()->route('corporate.pending');
        }

        return redirect()->route('dashboard');
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {

            $request->session()->regenerate();

            $user = Auth::user();

            // Corporate donor redirection
            if ($user->role === User::ROLE_CORPORATE_DONOR) {

                $profile = $user->corporateProfile;

                if (!$profile) {
                    Auth::logout();

                    return redirect()->route('login')
                        ->withErrors([
                            'email' => 'Corporate profile not found.',
                        ]);
                }

                if ($profile->status === 'approved') {
                    return redirect()->route('corporate.dashboard');
                }

                // Pending and rejected applicants
                return redirect()->route('corporate.pending');
            }

            // All other users go to the general dashboard.
            return redirect()->intended(route('dashboard'));
        }

        return back()
            ->withErrors([
                'email' => 'Invalid email or password.',
            ])
            ->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}

