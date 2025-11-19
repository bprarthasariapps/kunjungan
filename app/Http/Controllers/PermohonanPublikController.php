<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Permohonan;

class PermohonanPublikController extends Controller
{
    public function create()
    {
        return view('kunjungan-form');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'akun_sosmed' => 'required|string|max:50',
            'nomor_hp' => ['required', 'regex:/^[0-9]+$/', 'max:15'],
            'alamat' => 'required|string',
            'pekerjaan' => 'required|string|max:50',
        ]);

        Permohonan::create($validated); // status default = 'belum diverifikasi'

        return redirect('/')->with('success', 'Data kunjungan berhasil dikirim!');
    }
}

