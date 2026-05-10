<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Report;
use Illuminate\Http\Request;

class AdminReportController extends Controller
{
    public function index(Request $request)
    {
        $reports = Report::with(['reporter', 'reportable'])
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->latest()->paginate(15);

        return view('admin.reports.index', compact('reports'));
    }

    public function show(Report $report)
    {
        $report->load('reporter', 'reportable');
        return view('admin.reports.show', compact('report'));
    }

    public function markReviewed(Report $report)
    {
        $report->update(['status' => 'reviewed']);
        return back()->with('success', 'Signalement marqué comme traité.');
    }

    public function dismiss(Report $report)
    {
        $report->update(['status' => 'dismissed']);
        return back()->with('success', 'Signalement rejeté.');
    }

    public function destroy(Report $report)
    {
        $report->delete();
        return back()->with('success', 'Signalement supprimé.');
    }
}