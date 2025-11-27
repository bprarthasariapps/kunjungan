<?php

namespace App\Exports;

use App\Models\Permohonan;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class PermohonanExport implements FromCollection, WithHeadings, WithMapping
{
    public $eventId;

    public function __construct($eventId)
    {
        $this->eventId = $eventId;
    }

    public function collection()
    {
        return Permohonan::where('event_id', $this->eventId)
            ->select([
                'nama',
                'akun_sosmed',
                'nomor_hp',
                'alamat',
                'pekerjaan',
                'status',
                'created_at',
            ])
            ->get();
    }

    public function map($row): array
    {
        return [
            $row->nama,
            $row->akun_sosmed,
            "'".$row->nomor_hp,
            $row->alamat,
            $row->pekerjaan,
            $row->status,
            $row->created_at->format('Y-m-d H:i:s'),
        ];
    }

    public function headings(): array
    {
        return [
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
