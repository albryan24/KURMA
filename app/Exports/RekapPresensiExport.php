<?php

namespace App\Exports;

use Illuminate\Support\Enumerable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;

class RekapPresensiExport implements FromCollection, ShouldAutoSize, WithHeadings, WithMapping, WithTitle
{
    private int $no = 0;

    public function __construct(private array $rows)
    {
    }

    public function collection(): Enumerable
    {
        return collect($this->rows);
    }

    public function headings(): array
    {
        return ['No', 'Jenis', 'Nama', 'NIS', 'Rombel', 'Kelas', 'Status Kehadiran', 'Waktu'];
    }

    public function map(mixed $row): array
    {
        $this->no++;

        return [
            $this->no,
            $row['jenis'],
            $row['nama'],
            $row['nis'],
            $row['rombel'],
            $row['kelas'],
            $row['status'],
            $row['waktu'],
        ];
    }

    public function title(): string
    {
        return 'Rekap Presensi';
    }
}
