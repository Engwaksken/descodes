<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EmailSetting;
use App\Services\MailerService;
use Illuminate\Http\Request;

class EmailSettingController extends Controller
{
    public function edit()
    {
        $setting = EmailSetting::latest()->first() ?? new EmailSetting;

        return view('admin.email-settings.edit', compact('setting'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'smtp_host' => ['required', 'string', 'max:255'],
            'smtp_port' => ['required', 'integer', 'min:1', 'max:65535'],
            'smtp_user' => ['nullable', 'string', 'max:255'],
            'smtp_password' => ['nullable', 'string', 'max:255'],
            'smtp_secure' => ['required', 'in:tls,ssl,none'],
            'from_email' => ['required', 'email', 'max:255'],
            'from_name' => ['nullable', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $data['smtp_secure'] = $data['smtp_secure'] === 'none' ? '' : $data['smtp_secure'];
        $data['is_active'] = $request->boolean('is_active');

        $setting = EmailSetting::latest()->first() ?? new EmailSetting;

        // Keep the existing password if the field was left blank (avoids
        // accidentally wiping stored credentials when just updating other fields).
        if (empty($data['smtp_password'])) {
            unset($data['smtp_password']);
        }

        $setting->fill($data);
        $setting->save();

        return redirect()->route('admin.email-settings.edit')->with('status', 'Email settings saved.');
    }

    public function sendTest(Request $request, MailerService $mailer)
    {
        $request->validate(['test_email' => ['required', 'email']]);

        $result = $mailer->sendTestEmail($request->test_email);

        return back()->with($result['success'] ? 'status' : 'test_error', $result['message']);
    }
}
