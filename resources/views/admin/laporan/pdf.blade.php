<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekap Presensi Pengajian</title>
    <style>
        * { font-family: DejaVu Sans, sans-serif; }
        body { font-size: 11px; color: #1e293b; }
        .header { text-align: center; margin-bottom: 16px; border-bottom: 2px solid #0d3824; padding-bottom: 10px; }
        .header h1 { font-size: 16px; margin: 0 0 4px; color: #0d3824; }
        .header p { margin: 2px 0; font-size: 11px; color: #475569; }
        .meta { margin: 12px 0 14px; width: 100%; }
        .meta td { padding: 2px 0; font-size: 11px; }
        .meta .label { color: #64748b; width: 110px; }
        .summary { width: 100%; margin-bottom: 14px; border-collapse: collapse; }
        .summary td { border: 1px solid #e2e8f0; padding: 6px; text-align: center; width: 16.6%; }
        .summary .num { font-size: 15px; font-weight: bold; color: #0d3824; }
        .summary .cap { font-size: 9px; color: #64748b; }
        table.data { width: 100%; border-collapse: collapse; }
        table.data th { background: #0d3824; color: #ffffff; padding: 6px; font-size: 10px; text-align: left; }
        table.data td { border-bottom: 1px solid #e2e8f0; padding: 5px 6px; font-size: 10px; }
        table.data tr:nth-child(even) td { background: #f8fafc; }
        .center { text-align: center; }
        .footer { margin-top: 18px; font-size: 9px; color: #94a3b8; text-align: right; }
    </style>
</head>
<body>
    <!-- Header Kop Laporan PDF -->
    <div class="header">
        <h1>Rekap Presensi Pengajian Malam</h1>
        <p>SMK Wikrama Bogor — KURMA (Kajian Umat &amp; Kegiatan Pengajian Malam)</p>
    </div>

    <!-- Informasi Sesi Pengajian -->
    <table class="meta">
        <tr>
            <td class="label">Sesi Pengajian</td>
            <td>: {{ $jadwal ? \Carbon\Carbon::parse($jadwal->tanggal)->translatedFormat('d F Y') . ' — ' . $jadwal->tema : 'Belum ada sesi' }}</td>
        </tr>
        <tr>
            <td class="label">Ustadz</td>
            <td>: {{ $jadwal->ustadz->nama ?? '-' }}</td>
        </tr>
        <tr>
            <td class="label">Guru Pendamping</td>
            <td>: {{ count($pendampingList) ? implode(', ', $pendampingList) : '-' }}</td>
        </tr>
        <tr>
            <td class="label">Rombel</td>
            <td>: {{ request('rombel_id') ? ($rombels->firstWhere('id', (int) request('rombel_id'))->nama ?? '-') : 'Semua Rombel' }}</td>
        </tr>
    </table>

    <!-- Ringkasan Jumlah Kehadiran -->
    <table class="summary">
        <tr>
            <td><div class="num">{{ $total }}</div><div class="cap">Total Santri</div></td>
            <td><div class="num">{{ $hadir }}</div><div class="cap">Hadir</div></td>
            <td><div class="num">{{ $izin }}</div><div class="cap">Izin</div></td>
            <td><div class="num">{{ $sakit }}</div><div class="cap">Sakit</div></td>
            <td><div class="num">{{ $alfa }}</div><div class="cap">Alfa</div></td>
            <td><div class="num">{{ $persentase }}%</div><div class="cap">Kehadiran</div></td>
        </tr>
    </table>

    <table class="data">
        <thead>
            <tr>
                <th class="center" style="width: 30px;">No</th>
                <th>Nama Santri</th>
                <th style="width: 80px;">NIS</th>
                <th style="width: 100px;">Rombel</th>
                <th style="width: 100px;">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($rows as $index => $row)
                <tr>
                    <td class="center">{{ $index + 1 }}</td>
                    <td>{{ $row['nama'] }}</td>
                    <td>{{ $row['nis'] ?? '-' }}</td>
                    <td>{{ $row['rombel'] }}</td>
                    <td>{{ $row['status'] }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="center">Belum ada data santri.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <h3 style="font-size: 12px; color: #0d3824; margin: 16px 0 6px;">Kehadiran Guru Pendamping</h3>
    <table class="data">
        <thead>
            <tr>
                <th>Nama Guru</th>
                <th style="width: 110px;">Status</th>
                <th style="width: 80px;">Waktu</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pendampingRows as $pendamping)
                <tr>
                    <td>{{ $pendamping['nama'] }}</td>
                    <td>{{ $pendamping['status'] }}</td>
                    <td>{{ $pendamping['waktu'] }}</td>
                </tr>
            @empty
                <tr><td colspan="3" class="center">Belum ada data pendamping.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">Dicetak pada {{ now()->translatedFormat('d F Y H:i') }} WIB</div>
</body>
</html>
