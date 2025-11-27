<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Permohonan;
use Illuminate\Http\Request;

class FormController extends Controller
{
    public function create()
    {
        return redirect('/admin/login');
    }

    // public function createForEvent($slug)
    // {
    //     $event = Event::where('slug', $slug)->firstOrFail();

    //     return view('permohonan.form', compact('event'));
    // }
    public function createForEvent($slug)
    {
        $event = Event::where('slug', $slug)->firstOrFail();

        // Cek apakah event aktif?
        if (!$event->is_active) {
            return view('permohonan.closed', compact('event'));
        }

        return view('permohonan.form', compact('event'));
    }

    // public function storeForEvent(Request $request, $slug)
    // {
    //     $event = Event::where('slug', $slug)->firstOrFail();

    //     $validated = $request->validate([
    //         'nama' => 'required|string|max:255',
    //         'akun_sosmed' => 'nullable|string|max:255',
    //         'nomor_hp' => 'nullable|string|max:50',
    //         'alamat' => 'nullable|string',
    //         'pekerjaan' => 'nullable|string|max:255',
    //     ]);

    //     $validated['event_id'] = $event->id;
    //     $validated['status'] = 'belum diverifikasi';

    //     Permohonan::create($validated);

    //     return redirect()->back()->with('success', 'Terima kasih, data Anda berhasil dikirim!');
    // }
    public function storeForEvent(Request $request, $slug)
    {
        $event = Event::where('slug', $slug)->firstOrFail();

        if (!$event->is_active) {
            return back()->with('error', 'Maaf, event sudah ditutup.');
        }

        // VALIDASI & SIMPAN DATA
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'akun_sosmed' => 'nullable|string|max:255',
            'nomor_hp' => 'nullable|string|max:50',
            'alamat' => 'nullable|string',
            'pekerjaan' => 'nullable|string|max:255',
        ]);

        $validated['event_id'] = $event->id;
        $validated['status'] = 'belum diverifikasi';

        Permohonan::create($validated);

        return redirect()->back()->with('success', 'Terima kasih, data Anda berhasil dikirim!');
    }


    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'akun_sosmed' => 'nullable|string|max:255',
            'nomor_hp' => 'nullable|string|max:50',
            'alamat' => 'nullable|string',
            'pekerjaan' => 'nullable|string|max:255',
        ]);

        $defaultEvent = Event::first();
        if (! $defaultEvent) {
            return back()->with('error', 'Tidak ada event yang tersedia.');
        }

        $validated['event_id'] = $defaultEvent->id;
        $validated['status'] = 'belum diverifikasi';

        Permohonan::create($validated);

        return redirect()->back()->with('success', 'Terima kasih, data Anda berhasil dikirim!');
    }
}
