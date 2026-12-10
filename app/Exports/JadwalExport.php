<?php

namespace App\Exports;

use App\Models\Jadwal;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;

class JadwalExport implements FromCollection, ShouldAutoSize, WithHeadings, WithMapping, WithTitle
{
    private int $no = 0;

    // ambil semua data jadwal beserta ustadz dan guru pendamping
    public function collection()
    {
        return Jadwal::with(['ustadz', 'pendampingGurus'])
            ->orderBy('tanggal', 'desc')
            ->get();
    }

    // judul kolom Excel
    public function headings(): array
    {
        return ['No', 'Tanggal', 'Waktu', 'Tema Kajian', 'Ustadz Pemateri', 'Tempat', 'Peserta', 'Penanggung Jawab', 'Guru Pendamping', 'Status'];
    }

    // susun tiap baris data jadwal
    public function map($row): array
    {
        $this->no++;

        $ustadzNama = '-';
        if ($row->ustadz) {
            $ustadzNama = $row->ustadz->nama;
        }

        $pendamping = '-';
        if ($row->pendampingGurus && $row->pendampingGurus->count() > 0) {
            $pendamping = $row->pendampingGurus->pluck('nama')->implode(', ');
        }

        $status = 'Selesai';
        if ($row->status == 'akan_datang') {
            $status = 'Akan Datang';
        }

        $peserta = '-';
        if ($row->peserta) {
            $peserta = $row->peserta;
        }

        $penanggungJawab = '-';
        if ($row->penanggung_jawab) {
            $penanggungJawab = $row->penanggung_jawab;
        }

        return [
            $this->no,
            Carbon::parse($row->tanggal)->translatedFormat('d M Y'),
            date('H:i', strtotime($row->waktu_mulai)) . ' - ' . date('H:i', strtotime($row->waktu_selesai)) . ' WIB',
            $row->tema,
            $ustadzNama,
            $row->tempat,
            $peserta,
            $penanggungJawab,
            $pendamping,
            $status,
        ];
    }

    public function title(): string
    {
        return 'Jadwal Pengajian';
    }
}
