<?php

namespace App\Http\Controllers;

use App\Models\Seminar;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SeminarController extends Controller
{
    public function index(Request $request): View
    {
        $year = $request->integer('year') ?: null;

        $query = Seminar::published();

        if ($year) {
            $query->whereYear('event_date', $year);
        }

        return view('public.seminars.index', [
            'seminars' => $query->orderByDesc('event_date')->paginate(12)->withQueryString(),
            'upcoming' => Seminar::upcoming()->limit(2)->get(),
            'years'    => Seminar::published()
                ->selectRaw('YEAR(event_date) as y')
                ->distinct()
                ->orderByDesc('y')
                ->pluck('y'),
            'year'     => $year,
            'totals'   => [
                'count'     => Seminar::published()->count(),
                'attendees' => (int) Seminar::published()->sum('attendees'),
            ],
        ]);
    }

    public function show(Seminar $seminar): View
    {
        abort_unless($seminar->is_published, 404);

        return view('public.seminars.show', [
            'seminar' => $seminar,
            'related' => Seminar::published()
                ->whereKeyNot($seminar->id)
                ->orderByDesc('event_date')
                ->limit(3)
                ->get(),
        ]);
    }
}
