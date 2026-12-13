<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\Gallery;
use App\Models\Member;
use App\Models\MembershipApplication;
use App\Models\Post;
use App\Models\Seminar;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'counts' => [
                'seminars'    => Seminar::count(),
                'posts'       => Post::count(),
                'members'     => Member::count(),
                'galleries'   => Gallery::count(),
                'applications' => MembershipApplication::where('status', 'pending')->count(),
                'messages'    => ContactMessage::unread()->count(),
            ],
            'recentSeminars'     => Seminar::orderByDesc('event_date')->limit(5)->get(),
            'recentApplications' => MembershipApplication::latest()->limit(5)->get(),
            'recentMessages'     => ContactMessage::latest()->limit(5)->get(),
        ]);
    }
}
