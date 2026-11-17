<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AuditLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('role') && in_array(
            $request->role,
            ['buyer', 'farmer', 'admin'],
            true
        )) {
            $query->where('role', $request->role);
        }

        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->where('is_active', true);
            } elseif ($request->status === 'inactive') {
                $query->where('is_active', false);
            }
        }

        $users = $query
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function toggleStatus(string $id)
    {
        $currentAdminId = auth()->id();

        if ((string) $id === (string) $currentAdminId) {
            return back()->with(
                'error',
                'Kamu tidak dapat menonaktifkan akun sendiri.'
            );
        }

        $result = DB::transaction(function () use ($id) {
            $user = User::whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            if (! $user->is_active) {
                $user->update(['is_active' => true]);

                AuditLogService::record(
                    'user.activated',
                    $user,
                    ['is_active' => false],
                    ['is_active' => true]
                );

                return 'activated';
            }

            if ($user->role === 'admin') {
                return 'protected_admin';
            }

            $oldValues = [
                'is_active' => (bool) $user->is_active,
            ];

            $user->update([
                'is_active' => false,
            ]);

            AuditLogService::record(
                'user.deactivated',
                $user,
                $oldValues,
                ['is_active' => false]
            );

            return 'deactivated';
        });

        if ($result === 'protected_admin') {
            return back()->with(
                'error',
                'Akun admin tidak dapat dinonaktifkan melalui fitur ini.'
            );
        }

        $message = $result === 'activated'
            ? 'Akun berhasil diaktifkan.'
            : 'Akun berhasil dinonaktifkan.';

        return back()->with('success', $message);
    }
}
