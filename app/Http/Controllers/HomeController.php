<?php

namespace App\Http\Controllers;

use App\Models\AnnualReport;
use App\Models\Gallery;
use App\Models\Member;
use App\Models\Milestone;
use App\Models\Page;
use App\Models\Post;
use App\Models\Seminar;
use App\Models\Setting;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        return view('public.home', [
            'upcoming'  => Seminar::upcoming()->limit(3)->get(),
            'recent'    => Seminar::past()->limit(4)->get(),
            'posts'     => Post::published()->orderByDesc('published_at')->limit(3)->get(),
            'stats'     => [
                'members'   => Setting::get('member_count', '1530'),
                'seminars'  => Seminar::published()->count(),
                'since'     => Setting::get('founded_year', '1954'),
                'patrons'   => Member::active()->category('patron')->count(),
            ],
            'leadership' => Member::active()->category('executive')->ordered()->limit(4)->get(),
        ]);
    }
}
