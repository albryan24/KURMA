<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;

class AbsensiExport implements FromCollection, ShouldAutoSize, WithHeadings, WithMapping, WithTitle
{
    private int $no = 0;

    private array $rows;

    public function __construct(array $rows)
    {
        $this->rows = $rows;
    }

    // ubah array baris menjadi collection
    public function collection()
    {
        return collect($this->rows);
    }

    // judul kolom Excel
    public function headings(): array
    {
        return ['No', 'NIS', 'Nama Santri', 'Kelas', 'Rombel', 'Jenis Kelamin', 'Status Kehadiran', 'Waktu Hadir'];
    }

    // susun tiap baris data absensi
    public function map($row): array
    {
        $this->no++;

        return [
            $this->no,
            $row['nis'],
            $row['nama'],
            $row['kelas'],
            $row['rombel'],
            $row['jenis_kelamin'],
            $row['status'],
            $row['waktu'],
        ];
    }

    public function title(): string
    {
        return 'Data Absensi';
    }
}
