<?php

namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;

class SiswaExport implements FromCollection, ShouldAutoSize, WithHeadings, WithMapping, WithTitle
{
    private int $no = 0;

    private array $filters;

    public function __construct(array $filters = [])
    {
        $this->filters = $filters;
    }

    // ambil data siswa sesuai filter
    public function collection()
    {
        $query = User::where('role', '!=', 'admin')
            ->with('rombel')
            ->orderBy('nis', 'asc');

        if (! empty($this->filters['search_query'])) {
            $search = $this->filters['search_query'];
            $query->where(function ($q) use ($search) {
                $q->where('nis', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%");
            });
        }

        if (! empty($this->filters['filter_kelas'])) {
            $query->where('kelas', $this->filters['filter_kelas']);
        }

        if (! empty($this->filters['filter_rombel'])) {
            $query->where('rombel_id', $this->filters['filter_rombel']);
        }

        if (! empty($this->filters['filter_jk'])) {
            $query->where('jenis_kelamin', $this->filters['filter_jk']);
        }

        return $query->get();
    }

    // judul kolom Excel
    public function headings(): array
    {
        return ['No', 'NIS', 'Nama Lengkap', 'Email', 'Kelas', 'Rombel', 'Jenis Kelamin'];
    }

    // susun tiap baris data siswa
    public function map($row): array
    {
        $this->no++;

        $nis = '-';
        if ($row->nis) {
            $nis = $row->nis;
        }

        $kelas = '-';
        if ($row->kelas) {
            $kelas = $row->kelas;
        }

        $rombel = '-';
        if ($row->rombel) {
            $rombel = $row->rombel->nama;
        }

        $jk = '-';
        if ($row->jenis_kelamin) {
            $jk = $row->jenis_kelamin;
        }

        return [
            $this->no,
            $nis,
            $row->name,
            $row->email,
            $kelas,
            $rombel,
            $jk,
        ];
    }

    public function title(): string
    {
        return 'Data Siswa';
    }
}
