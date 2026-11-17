<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FarmerProfile;
use App\Services\AuditLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FarmerController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status', 'pending');

        $allowedStatuses = ['pending', 'verified', 'rejected'];

        if (! in_array($status, $allowedStatuses, true)) {
            $status = 'pending';
        }

        $farmers = FarmerProfile::with('user')
            ->where('verification_status', $status)
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.farmers.index', compact(
            'farmers',
            'status'
        ));
    }

    public function show(string $id)
    {
        $farmer = FarmerProfile::with('user')
            ->findOrFail($id);

        return view('admin.farmers.show', compact('farmer'));
    }

    public function approve(string $id)
    {
        $farmer = DB::transaction(function () use ($id) {
            $farmer = FarmerProfile::whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($farmer->verification_status !== 'pending') {
                return null;
            }

            $oldValues = [
                'verification_status' => $farmer->verification_status,
                'rejection_reason' => $farmer->rejection_reason,
            ];

            $farmer->update([
                'verification_status' => 'verified',
                'rejection_reason' => null,
            ]);

            AuditLogService::record(
                'farmer.verified',
                $farmer,
                $oldValues,
                [
                    'verification_status' => $farmer->verification_status,
                    'rejection_reason' => $farmer->rejection_reason,
                ]
            );

            return $farmer;
        });

        if (! $farmer) {
            return back()->with(
                'error',
                'Pengajuan ini sudah diproses.'
            );
        }

        return redirect()
            ->route('admin.farmers.show', $farmer->id)
            ->with('success', 'Petani berhasil diverifikasi.');
    }

    public function reject(Request $request, string $id)
    {
        $validated = $request->validate([
            'rejection_reason' => [
                'required',
                'string',
                'max:1000',
            ],
        ]);

        $farmer = DB::transaction(function () use ($id, $validated) {
            $farmer = FarmerProfile::whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($farmer->verification_status !== 'pending') {
                return null;
            }

            $oldValues = [
                'verification_status' => $farmer->verification_status,
                'rejection_reason' => $farmer->rejection_reason,
            ];

            $farmer->update([
                'verification_status' => 'rejected',
                'rejection_reason' => $validated['rejection_reason'],
            ]);

            AuditLogService::record(
                'farmer.rejected',
                $farmer,
                $oldValues,
                [
                    'verification_status' => $farmer->verification_status,
                    'rejection_reason' => $farmer->rejection_reason,
                ]
            );

            return $farmer;
        });

        if (! $farmer) {
            return back()->with(
                'error',
                'Pengajuan ini sudah diproses.'
            );
        }

        return redirect()
            ->route('admin.farmers.show', $farmer->id)
            ->with('success', 'Pengajuan petani berhasil ditolak.');
    }
}
