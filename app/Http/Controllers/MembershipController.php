<?php

namespace App\Http\Controllers;

use App\Models\MembershipApplication;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MembershipController extends Controller
{
    public function index(): View
    {
        return view('public.membership.index');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'            => ['required', 'string', 'max:190'],
            'nrc'             => ['nullable', 'string', 'max:60'],
            'degree'          => ['nullable', 'string', 'max:60'],
            'graduation_year' => ['nullable', 'string', 'max:8'],
            'university'      => ['nullable', 'string', 'max:190'],
            'email'           => ['required', 'email', 'max:190'],
            'phone'           => ['required', 'string', 'max:40'],
            'occupation'      => ['nullable', 'string', 'max:190'],
            'organisation'    => ['nullable', 'string', 'max:190'],
            'address'         => ['nullable', 'string', 'max:500'],
            'message'         => ['nullable', 'string', 'max:2000'],
        ]);

        MembershipApplication::create($data);

        return back()->with('status', __('membership.received'));
    }
}
