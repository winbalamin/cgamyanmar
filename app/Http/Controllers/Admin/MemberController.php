<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MemberController extends Controller
{
    public function index(Request $request): View
    {
        $category = $request->query('category');

        return view('admin.members.index', [
            'members'  => Member::query()
                ->when($category, fn ($q) => $q->where('category', $category))
                ->ordered()
                ->paginate(30)
                ->withQueryString(),
            'category' => $category,
        ]);
    }

    public function create(): View
    {
        return view('admin.members.form', [
            'member' => new Member(['category' => 'committee', 'is_active' => true]),
        ]);
    }

    public function store(Request $request)
    {
        Member::create($this->validated($request));

        return redirect()->route('admin.members.index')->with('status', 'Member added.');
    }

    public function edit(Member $member): View
    {
        return view('admin.members.form', compact('member'));
    }

    public function update(Request $request, Member $member)
    {
        $member->update($this->validated($request));

        return redirect()->route('admin.members.index')->with('status', 'Member updated.');
    }

    public function destroy(Member $member)
    {
        $member->delete();

        return back()->with('status', 'Member removed.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'name_my'     => ['required', 'string', 'max:190'],
            'name_en'     => ['nullable', 'string', 'max:190'],
            'position_my' => ['nullable', 'string', 'max:190'],
            'position_en' => ['nullable', 'string', 'max:190'],
            'category'    => ['required', 'in:patron,executive,committee'],
            'email'       => ['nullable', 'email', 'max:190'],
            'phone'       => ['nullable', 'string', 'max:40'],
            'bio_my'      => ['nullable', 'string', 'max:2000'],
            'bio_en'      => ['nullable', 'string', 'max:2000'],
            'sort_order'  => ['nullable', 'integer', 'min:0', 'max:999'],
            'is_active'   => ['nullable', 'boolean'],
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);

        return $data;
    }
}
