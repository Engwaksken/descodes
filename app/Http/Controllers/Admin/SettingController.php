<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class SettingController extends Controller
{
    protected array $textFields = [
        'site_name', 'tagline', 'sub_tagline', 'org_status', 'address', 'email',
        'website', 'phone', 'facebook_url', 'twitter_url', 'linkedin_url',
        'instagram_url', 'color_primary', 'color_secondary', 'color_accent', 'footer_text',
    ];

    public function edit()
    {
        $settings = SiteSetting::allCached();

        return view('admin.settings.edit', compact('settings'));
    }

    public function update(Request $request)
    {
        foreach ($this->textFields as $field) {
            SiteSetting::set($field, trim((string) $request->input($field)));
        }

        if ($request->hasFile('logo')) {
            $request->validate(['logo' => ['image', 'mimes:jpg,jpeg,png,svg,webp', 'max:4096']]);
            $path = $request->file('logo')->storeAs('uploads', 'logo-'.time().'.'.$request->file('logo')->getClientOriginalExtension(), 'public');
            SiteSetting::set('logo_path', 'storage/'.$path);
        }

        return redirect()->route('admin.settings.edit')->with('status', 'Settings saved successfully.');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required'],
            'new_password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = Auth::user();

        if (! Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect.']);
        }

        $user->update(['password' => Hash::make($request->new_password)]);

        return redirect()->route('admin.settings.edit')->with('status', 'Password changed successfully.');
    }
}
