<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Milestone;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MilestoneController extends Controller
{
    public function index(): View
    {
        return view('admin.milestones.index', [
            'milestones' => Milestone::ordered()->paginate(30),
        ]);
    }

    public function create(): View
    {
        return view('admin.milestones.form', [
            'milestone' => new Milestone(['sort_order' => 0]),
        ]);
    }

    public function store(Request $request)
    {
        Milestone::create($this->validated($request));

        return redirect()->route('admin.milestones.index')->with('status', 'Milestone created.');
    }

    public function edit(Milestone $milestone): View
    {
        return view('admin.milestones.form', compact('milestone'));
    }

    public function update(Request $request, Milestone $milestone)
    {
        $milestone->update($this->validated($request));

        return redirect()->route('admin.milestones.index')->with('status', 'Milestone updated.');
    }

    public function destroy(Milestone $milestone)
    {
        $milestone->delete();

        return back()->with('status', 'Milestone deleted.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'year'           => ['required', 'string', 'max:12'],
            'title_my'       => ['required', 'string', 'max:255'],
            'title_en'       => ['nullable', 'string', 'max:255'],
            'description_my' => ['nullable', 'string', 'max:2000'],
            'description_en' => ['nullable', 'string', 'max:2000'],
            'sort_order'     => ['nullable', 'integer', 'min:0', 'max:999'],
        ]);

        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);

        return $data;
    }
}
