<?php

namespace App\Http\Controllers;

use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function index(): View
    {
        return view('public.contact');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'subject' => [
                'required',
                'string',
                'max:100',
                'in:Informasi Umum,Bantuan Akun,Pendaftaran Petani,Saran dan Masukan,Laporan,Lainnya',
            ],
            'message' => ['required', 'string', 'max:3000'],
        ]);

        Report::create([
            'reporter_id' => $request->user()->id,
            'order_id' => null,
            'target_type' => null,
            'target_id' => null,
            'reason' => $validated['subject'],
            'description' => $validated['message'],
            'status' => 'pending',
        ]);

        return back()->with(
            'success',
            'Laporan berhasil dikirim. Tim PanenHub akan meninjau laporan Anda.'
        );
    }
}
