<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\View\View;

class CommitteeController extends Controller
{
    public function __invoke(): View
    {
        return view('public.committee', [
            'patrons'    => Member::active()->category('patron')->ordered()->get(),
            'executives' => Member::active()->category('executive')->ordered()->get(),
            'members'    => Member::active()->category('committee')->ordered()->get(),
        ]);
    }
}
