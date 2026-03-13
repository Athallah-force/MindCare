<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\UserReport;
use Illuminate\Http\Request;

class UserReportController extends Controller
{
    public function index()
    {
        $reports = UserReport::with(['reporter', 'reportedUser', 'appointment'])
            ->latest()
            ->paginate(10);

        return view('admin.reports.index', compact('reports'));
    }

    public function update(Request $request, UserReport $report)
    {
        $request->validate([
            'status' => 'required|in:pending,investigating,resolved,dismissed',
            'admin_notes' => 'nullable|string',
        ]);

        $report->update($request->only('status', 'admin_notes'));

        return back()->with('success', 'Status laporan berhasil diperbarui.');
    }
}