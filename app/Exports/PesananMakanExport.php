<?php

namespace App\Exports;

use App\Models\PesananMakan;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;

class PesananMakanExport implements FromQuery, ShouldAutoSize, WithHeadings, WithMapping, WithTitle
{
    private int $no = 0;

    public function __construct(private int $periodeMakanId)
    {
    }

    // Query diproses per bagian oleh Excel agar rekap besar tidak dimuat sekaligus.
    public function query(): Builder
    {
        return PesananMakan::query()
            ->with(['user', 'rombel', 'periodeMakan'])
            ->where('periode_makan_id', $this->periodeMakanId)
            ->orderBy('id');
    }

    public function headings(): array
    {
        return ['No', 'Perwakilan', 'Rombel', 'Nama Makanan', 'Jumlah Porsi', 'Catatan', 'Tanggal Pesan'];
    }

    public function map(mixed $pesanan): array
    {
        $this->no++;

        return [
            $this->no,
            $pesanan->nama_perwakilan ?: ($pesanan->user?->name ?? '-'),
            $pesanan->rombel?->nama ?? '-',
            $pesanan->nama_makanan ?: ($pesanan->periodeMakan?->menu_makanan ?? '-'),
            $pesanan->jumlah,
            $pesanan->catatan ?? '-',
            $pesanan->created_at?->format('d-m-Y H:i'),
        ];
    }

    public function title(): string
    {
        return 'Rekap Pesanan Makan';
    }
}
