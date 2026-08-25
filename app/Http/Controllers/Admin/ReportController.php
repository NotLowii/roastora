<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->string('status')->toString();

        $reports = DB::table('reports')
            ->leftJoin('users', 'reports.reporter_id', '=', 'users.id')
            ->select(
                'reports.*',
                'users.name as reporter_name',
                'users.email as reporter_email'
            )
            ->when(
                $status,
                fn ($query) => $query->where('reports.status', $status)
            )
            ->latest('reports.created_at')
            ->paginate(15)
            ->withQueryString();

        return view('admin.reports.index', [
            'reports' => $reports,
            'status' => $status,
        ]);
    }

    public function updateStatus(
        Request $request,
        int $report
    ): RedirectResponse {
        $data = $request->validate([
            'status' => [
                'required',
                'in:pending,reviewing,resolved,dismissed',
            ],
        ]);

        DB::table('reports')
            ->where('id', $report)
            ->update([
                'status' => $data['status'],
                'updated_at' => now(),
            ]);

        return back()->with('success', 'Report status updated.');
    }

    public function destroy(int $report): RedirectResponse
    {
        DB::table('reports')
            ->where('id', $report)
            ->delete();

        return back()->with('success', 'Report removed.');
    }
}