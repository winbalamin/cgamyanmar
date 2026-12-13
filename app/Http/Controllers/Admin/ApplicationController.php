<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MembershipApplication;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ApplicationController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status');

        return view('admin.applications.index', [
            'applications' => MembershipApplication::query()
                ->when($status, fn ($q) => $q->where('status', $status))
                ->latest()
                ->paginate(25)
                ->withQueryString(),
            'status'  => $status,
            'pending' => MembershipApplication::where('status', 'pending')->count(),
        ]);
    }

    public function update(Request $request, MembershipApplication $application)
    {
        $data = $request->validate([
            'status'     => ['required', 'in:pending,approved,rejected'],
            'admin_note' => ['nullable', 'string', 'max:2000'],
        ]);

        $application->update($data);

        return back()->with('status', 'Application updated.');
    }

    public function destroy(MembershipApplication $application)
    {
        $application->delete();

        return back()->with('status', 'Application deleted.');
    }
}
