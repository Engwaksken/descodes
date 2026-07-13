<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\Page;
use App\Services\MailerService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PageController extends Controller
{
    public function __construct(protected MailerService $mailer)
    {
    }

    /** Show a public page by slug, defaulting to the homepage. */
    public function show(Request $request, string $slug = 'home')
    {
        $page = Page::published()->where('slug', $slug)->first()
            ?? Page::published()->where('slug', 'home')->firstOrFail();

        $page->load(['activeSections' => function ($q) {
            $q->with(['activeItems']);
        }]);

        $menuPages = Page::published()->inMenu()->get(['slug', 'title']);
        $settings = \App\Models\SiteSetting::allCached();

        return view('frontend.page', [
            'page' => $page,
            'sections' => $page->activeSections,
            'menuPages' => $menuPages,
            'settings' => $settings,
            'siteName' => $settings['site_name'] ?? 'Descodes Uganda Holdings',
            'tagline' => $settings['tagline'] ?? 'Decoding Ideas. Empowering Growth.',
        ]);
    }

    /** Handle the contact form submission on the Contact page. */
    public function storeContactMessage(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150'],
            'subject' => ['nullable', 'string', 'max:200'],
            'message' => ['required', 'string'],
        ]);

        if ($validator->fails()) {
            return redirect()->route('page.show', ['slug' => 'contact'])
                ->withErrors($validator)
                ->withInput()
                ->with('form_status', 'error');
        }

        ContactMessage::create($validator->validated());

        $data = $validator->validated();
        $this->mailer->sendContactNotification($data['name'], $data['email'], $data['subject'] ?? null, $data['message']);
        $this->mailer->sendContactAutoReply($data['name'], $data['email']);

        return redirect()->route('page.show', ['slug' => 'contact'])
            ->with('form_status', 'ok')
            ->with('form_message', 'Thank you! Your message has been sent — we will get back to you shortly.');
    }
}
