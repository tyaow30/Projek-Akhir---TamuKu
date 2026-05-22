<?php

namespace App\Exports;

use App\Models\Tamu;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class TamuExport implements FromQuery, WithHeadings, WithMapping
{
    protected $eventId;

    // Menangkap ID acara dari Controller
    public function __construct($eventId)
    {
        $this->eventId = $eventId;
    }

    // Ambil data tamu berdasarkan event_id yang sedang aktif
    public function query()
    {
        return Tamu::query()->where('event_id', $this->eventId)
            ->select('nama', 'instansi', 'no_telp', 'jumlah_undangan', 'status', 'waktu_datang');
    }

    // Header tabel di Excel
    public function headings(): array
    {
        return [
            'Nama Tamu',
            'Instansi',
            'No. Telp',
            'Jumlah Undangan',
            'Status Kehadiran',
            'Waktu Datang',
        ];
    }

    // Memasukkan data ke kolom yang pas
    public function map($tamu): array
    {
        return [
            $tamu->nama,
            $tamu->instansi,
            $tamu->no_telp,
            $tamu->jumlah_undangan,
            $tamu->status,
            $tamu->waktu_datang ?? '-',
        ];
    }
}