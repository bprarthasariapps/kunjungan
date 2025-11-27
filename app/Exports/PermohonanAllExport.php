<?php

namespace App\Exports;

use App\Models\Permohonan;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class PermohonanAllExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Permohonan::with('event')
            ->get()
            ->map(function ($item) {
                return [
                    'nama_event'   => $item->event->nama_event ?? '-',
                    'nama'         => $item->nama,
                    'akun_sosmed'  => $item->akun_sosmed,
                    'nomor_hp'     => "'" . $item->nomor_hp,
                    'alamat'       => $item->alamat,
                    'pekerjaan'    => $item->pekerjaan,
                    'status'       => $item->status === 'belum diverifikasi'
                                        ? 'Belum Diverifikasi'
                                        : 'Sudah Diverifikasi',
                    'created_at'   => $item->created_at
                                        ? $item->created_at->format('d/m/Y H:i')
                                        : '',
                ];
            });
    }

    public function headings(): array
    {
        return [
            'Nama Event',
            'Nama',
            'Akun Sosmed',
            'Nomor HP',
            'Alamat',
            'Pekerjaan',
            'Status',
            'Dibuat Pada',
        ];
    }
}
