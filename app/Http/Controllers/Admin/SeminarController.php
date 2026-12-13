<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Seminar;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class SeminarController extends Controller
{
    public function index(Request $request): View
    {
        $q = Seminar::query()->orderByDesc('event_date');

        if ($search = trim((string) $request->query('q'))) {
            $q->where(function ($w) use ($search) {
                $w->where('title_en', 'like', "%{$search}%")
                    ->orWhere('title_my', 'like', "%{$search}%")
                    ->orWhere('speaker_en', 'like', "%{$search}%")
                    ->orWhere('speaker_my', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%");
            });
        }

        return view('admin.seminars.index', [
            'seminars' => $q->paginate(20)->withQueryString(),
            'search'   => $search,
        ]);
    }

    public function create(): View
    {
        return view('admin.seminars.form', ['seminar' => new Seminar(['format' => 'Zoom', 'is_published' => true])]);
    }

    public function store(Request $request)
    {
        $seminar = Seminar::create($this->validated($request));

        return redirect()->route('admin.seminars.index')->with('status', 'Seminar created.');
    }

    public function edit(Seminar $seminar): View
    {
        return view('admin.seminars.form', compact('seminar'));
    }

    public function update(Request $request, Seminar $seminar)
    {
        $seminar->update($this->validated($request));

        return redirect()->route('admin.seminars.index')->with('status', 'Seminar updated.');
    }

    public function destroy(Seminar $seminar)
    {
        $seminar->delete();

        return back()->with('status', 'Seminar deleted.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'code'         => ['nullable', 'string', 'max:20'],
            'event_date'   => ['required', 'date'],
            'title_my'     => ['nullable', 'string', 'max:255'],
            'title_en'     => ['nullable', 'string', 'max:255'],
            'speaker_my'   => ['nullable', 'string', 'max:255'],
            'speaker_en'   => ['nullable', 'string', 'max:255'],
            'format'       => ['required', 'string', 'max:40'],
            'cpd_hours'    => ['nullable', 'numeric', 'min:0', 'max:99'],
            'attendees'    => ['nullable', 'integer', 'min:0'],
            'summary_my'   => ['nullable', 'string', 'max:4000'],
            'summary_en'   => ['nullable', 'string', 'max:4000'],
            'registration_url' => ['nullable', 'url', 'max:255'],
            'is_published' => ['nullable', 'boolean'],
        ]);

        $data['is_published'] = $request->boolean('is_published');

        return $data;
    }
}
