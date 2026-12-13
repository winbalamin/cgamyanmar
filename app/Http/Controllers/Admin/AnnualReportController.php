<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AnnualReport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AnnualReportController extends Controller
{
    public function index(): View
    {
        return view('admin.reports.index', [
            'reports' => AnnualReport::orderByDesc('year')->paginate(20),
        ]);
    }

    public function create(): View
    {
        return view('admin.reports.form', [
            'report' => new AnnualReport(['is_published' => true, 'year' => now()->year]),
        ]);
    }

    public function store(Request $request)
    {
        $report = AnnualReport::create($this->validated($request));
        $this->storeUpload($request, $report);

        return redirect()->route('admin.reports.index')->with('status', 'Annual report created.');
    }

    public function edit(AnnualReport $report): View
    {
        return view('admin.reports.form', compact('report'));
    }

    public function update(Request $request, AnnualReport $report)
    {
        $report->update($this->validated($request, $report));
        $this->storeUpload($request, $report);

        return redirect()->route('admin.reports.index')->with('status', 'Annual report updated.');
    }

    public function destroy(AnnualReport $report)
    {
        if ($report->file_path) {
            Storage::disk('public')->delete($report->file_path);
        }

        $report->delete();

        return back()->with('status', 'Annual report deleted.');
    }

    private function validated(Request $request, ?AnnualReport $report = null): array
    {
        $data = $request->validate([
            'year'         => ['required', 'integer', 'min:1954', 'max:2100'],
            'title_my'     => ['required', 'string', 'max:255'],
            'title_en'     => ['nullable', 'string', 'max:255'],
            'summary_my'   => ['nullable', 'string', 'max:5000'],
            'summary_en'   => ['nullable', 'string', 'max:5000'],
            'is_published' => ['nullable', 'boolean'],
            'file'         => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:25600'],
        ], [], [
            'file' => 'document',
        ]);

        unset($data['file']);
        $data['is_published'] = $request->boolean('is_published');

        return $data;
    }

    private function storeUpload(Request $request, AnnualReport $report): void
    {
        if (! $request->hasFile('file')) {
            return;
        }

        $old = $report->file_path;
        $path = $request->file('file')->store('reports', 'public');

        $report->forceFill(['file_path' => $path])->save();

        if ($old && $old !== $path) {
            Storage::disk('public')->delete($old);
        }
    }
}
