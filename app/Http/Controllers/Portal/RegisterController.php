<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Investor;
use App\Models\User;
use App\Models\Venture;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class RegisterController extends Controller
{
    public function choose()
    {
        return view('portal.auth.choose-role');
    }

    public function showVentureForm()
    {
        return view('portal.auth.register-venture', [
            'sectors' => Venture::sectors(),
            'stages' => Venture::stages(),
        ]);
    }

    public function registerVenture(Request $request)
    {
        $data = $request->validate([
            'venture_name' => ['required', 'string', 'max:255'],
            'founder_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:50'],
            'sector' => ['nullable', 'string', 'max:100'],
            'stage' => ['nullable', 'string', 'max:50'],
            'website' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['founder_name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'role' => 'venture',
                'is_admin' => false,
            ]);

            Venture::create([
                'user_id' => $user->id,
                'name' => $data['venture_name'],
                'founder_name' => $data['founder_name'],
                'email' => $data['email'],
                'phone' => $data['phone'] ?? null,
                'sector' => $data['sector'] ?? null,
                'stage' => $data['stage'] ?? null,
                'website' => $data['website'] ?? null,
                'description' => $data['description'] ?? null,
                'status' => 'pending',
            ]);

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('portal.dashboard')->with('status', 'Welcome! Your venture profile has been submitted and is pending review by our team.');
    }

    public function showInvestorForm()
    {
        return view('portal.auth.register-investor', [
            'types' => Investor::types(),
        ]);
    }

    public function registerInvestor(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'organization' => ['nullable', 'string', 'max:255'],
            'investor_type' => ['required', Rule::in(array_keys(Investor::types()))],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:50'],
            'website' => ['nullable', 'string', 'max:255'],
            'focus_areas' => ['nullable', 'string'],
            'bio' => ['nullable', 'string'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'role' => 'investor',
                'is_admin' => false,
            ]);

            Investor::create([
                'user_id' => $user->id,
                'name' => $data['name'],
                'organization' => $data['organization'] ?? null,
                'investor_type' => $data['investor_type'],
                'email' => $data['email'],
                'phone' => $data['phone'] ?? null,
                'website' => $data['website'] ?? null,
                'focus_areas' => $data['focus_areas'] ?? null,
                'bio' => $data['bio'] ?? null,
                'status' => 'pending',
            ]);

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('portal.dashboard')->with('status', 'Welcome! Your profile has been submitted and is pending review by our team.');
    }
}
