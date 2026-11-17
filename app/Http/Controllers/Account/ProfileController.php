<?php

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function edit()
    {
        $user = auth()->user();

        $user->load('farmerProfile');

        return view('account.profile', compact('user'));
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'phone' => ['nullable', 'string', 'max:20'],
            'farm_name' => ['required_if:role,f armer', 'nullable', 'string', 'max:150'],
            'whatsapp_number' => ['nullable', 'string', 'max:20'],
            'description' => ['nullable', 'string', 'max:1000'],
            'province' => ['nullable', 'string', 'max:100'],
            'city' => ['nullable', 'string', 'max:100'],
            'address' => ['nullable', 'string', 'max:1000'],
        ]);

        $user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
        ]);

        if ($user->role === 'farmer') {
            $user->farmerProfile()->updateOrCreate(
                ['user_id' => $user->id],
                [
                    'farm_name' => $validated['farm_name'],
                    'whatsapp_number' => $validated['whatsapp_number'] ?? null,
                    'description' => $validated['description'] ?? null,
                    'province' => $validated['province'] ?? null,
                    'city' => $validated['city'] ?? null,
                    'address' => $validated['address'] ?? null,
                ]
            );
        }

        return back()->with('success', 'Profil berhasil diperbarui.');
    }
}
