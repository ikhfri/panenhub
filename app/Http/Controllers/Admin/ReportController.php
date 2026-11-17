<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Report;
use App\Services\AuditLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $query = Report::with([
            'reporter',
            'handler',
            'order',
            'target',
        ]);

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('reason', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhereHas('reporter', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('target_type')) {
            $query->where('target_type', $request->target_type);
        }

        $reports = $query->latest()
            ->paginate(15)
            ->withQueryString();

        $stats = [
            'total' => Report::count(),
            'pending' => Report::where('status', 'pending')->count(),
            'reviewing' => Report::where('status', 'reviewing')->count(),
            'resolved' => Report::where('status', 'resolved')->count(),
            'rejected' => Report::where('status', 'rejected')->count(),
        ];

        return view('admin.reports.index', compact(
            'reports',
            'stats'
        ));
    }

    public function show(Report $report)
    {
        $report->load([
            'reporter',
            'handler',
            'order',
            'target',
        ]);

        return view('admin.reports.show', compact('report'));
    }

    public function updateStatus(Request $request, Report $report)
    {
        $validated = $request->validate([
            'status' => [
                'required',
                Rule::in(['reviewing', 'resolved', 'rejected']),
            ],
            'resolution_note' => [
                'required',
                'string',
                'max:2000',
            ],
        ]);

        if (in_array($report->status, ['resolved', 'rejected'])) {
            return back()->with(
                'error',
                'Laporan ini sudah selesai ditangani.'
            );
        }

        DB::transaction(function () use ($report, $validated) {
            $report = Report::whereKey($report->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (in_array($report->status, ['resolved', 'rejected'])) {
                throw new \RuntimeException(
                    'Laporan ini sudah selesai ditangani.'
                );
            }

            $oldValues = [
                'status' => $report->status,
                'handled_by' => $report->handled_by,
                'resolution_note' => $report->resolution_note,
                'resolved_at' => $report->resolved_at?->toDateTimeString(),
            ];

            $report->update([
                'status' => $validated['status'],
                'handled_by' => auth()->id(),
                'resolution_note' => $validated['resolution_note'],
                'resolved_at' => in_array(
                    $validated['status'],
                    ['resolved', 'rejected']
                ) ? now() : null,
            ]);

            AuditLogService::record(
                'report.status_updated',
                $report,
                $oldValues,
                [
                    'status' => $report->status,
                    'handled_by' => $report->handled_by,
                    'resolution_note' => $report->resolution_note,
                    'resolved_at' => $report->resolved_at?->toDateTimeString(),
                ]
            );
        });

        return redirect()
            ->route('admin.reports.show', $report)
            ->with('success', 'Status laporan berhasil diperbarui.');
    }
}
