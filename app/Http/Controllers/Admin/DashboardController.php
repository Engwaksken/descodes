<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\Media;
use App\Models\Page;
use App\Models\Section;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'pageCount' => Page::count(),
            'sectionCount' => Section::count(),
            'mediaCount' => Media::count(),
            'messageCount' => ContactMessage::count(),
            'unreadCount' => ContactMessage::where('is_read', false)->count(),
            'recentMessages' => ContactMessage::latest()->take(5)->get(),
        ]);
    }
}
