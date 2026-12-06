<?php

namespace Tests\Unit;

use App\Exports\RekapPresensiExport;
use PHPUnit\Framework\TestCase;

class RekapPresensiExportTest extends TestCase
{
    public function test_export_has_teacher_attendance_columns_and_values(): void
    {
        $export = new RekapPresensiExport([
            [
                'jenis' => 'Guru Pendamping',
                'nama' => 'Dede Al-Ikram',
                'nis' => '-',
                'rombel' => '-',
                'kelas' => '-',
                'status' => 'Izin',
                'waktu' => '-',
            ],
        ]);

        $this->assertSame(['No', 'Jenis', 'Nama', 'NIS', 'Rombel', 'Kelas', 'Status Kehadiran', 'Waktu'], $export->headings());
        $this->assertSame([1, 'Guru Pendamping', 'Dede Al-Ikram', '-', '-', '-', 'Izin', '-'], $export->map($export->collection()->first()));
    }
}
