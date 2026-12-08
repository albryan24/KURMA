<?php

namespace App\Http\Controllers;

use App\Exports\RekapPresensiExport;
use App\Models\Absensi;
use App\Models\AbsensiPendamping;
use App\Models\Jadwal;
use App\Models\Rombel;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class LaporanController extends Controller
{
    
    //Rekap presensi santri per sesi pengajian dan per rombel.
    
    public function index(Request $request)
    {
        $data = $this->rekapData($request);

        return view('admin.laporan.index', $data);
    }

    
    //Export rekap presensi ke file Excel (.xlsx).
     
    public function exportExcel(Request $request)
    {
        $data = $this->rekapDataSql($request);
        $tanggal = '';
        if ($data['jadwal']) {
            $tanggal = $data['jadwal']->tanggal;
        }
        $fileName = 'rekap-presensi-' . $tanggal . '.xlsx';

        return Excel::download(new RekapPresensiExport($data['exportRows']), $fileName);
    }

    
    //Export rekap presensi ke file PDF.
     
    public function exportPdf(Request $request)
    {
        $data = $this->rekapDataSql($request);
        $tanggal = '';
        if ($data['jadwal']) {
            $tanggal = $data['jadwal']->tanggal;
        }
        $fileName = 'rekap-presensi-' . $tanggal . '.pdf';

        return Pdf::loadView('admin.laporan.pdf', $data)
            ->setPaper('a4', 'portrait')
            ->download($fileName);
    }

    private function pendampingList($jadwal): array
    {
        if (! $jadwal) {
            return [];
        }

        return $jadwal->pendampingGurus->pluck('nama')->all();
    }

    private function rekapData(Request $request): array
    {
        $jadwals = Jadwal::with('ustadz')->orderByDesc('tanggal')->get();
        $defaultJadwalId = null;
        if ($jadwals->first()) {
            $defaultJadwalId = $jadwals->first()->id;
        }
        $jadwalId = $request->query('jadwal_id', $defaultJadwalId);
        $jadwal = $jadwals->firstWhere('id', (int) $jadwalId);
        $pendampingList = $this->pendampingList($jadwal);
        $rombels = Rombel::orderBy('nama')->get();
        $rombelId = $request->query('rombel_id');

        $studentsQuery = User::where('role', '!=', 'admin')
            ->select('id', 'name', 'nis', 'rombel_id', 'kelas')
            ->with('rombel:id,nama')
            ->orderBy('rombel_id')
            ->orderBy('name');

        if ($rombelId) {
            $studentsQuery->where('rombel_id', $rombelId);
        }

        $students = $studentsQuery->get();

        $absensis = collect();
        if ($jadwal) {
            $absensis = Absensi::where('jadwal_id', $jadwal->id)
                ->select('user_id', 'status', 'waktu')
                ->get();
        }

        $statusPerUser = [];
        foreach ($students as $student) {
            $absen = $absensis->firstWhere('user_id', $student->id);
            if ($absen && $absen->status) {
                $statusPerUser[] = $absen->status;
            } else {
                $statusPerUser[] = 'belum';
            }
        }
        $counts = array_count_values($statusPerUser);

        $total = $students->count();
        $hadir = 0;
        if (isset($counts['hadir'])) {
            $hadir = $counts['hadir'];
        }
        $izin = 0;
        if (isset($counts['izin'])) {
            $izin = $counts['izin'];
        }
        $sakit = 0;
        if (isset($counts['sakit'])) {
            $sakit = $counts['sakit'];
        }
        $alfa = 0;
        if (isset($counts['alfa'])) {
            $alfa = $counts['alfa'];
        }
        $belum = 0;
        if (isset($counts['belum'])) {
            $belum = $counts['belum'];
        }
        $persentase = 0;
        if ($total > 0) {
            $persentase = round($hadir / $total * 100);
        }

        $labels = [
            'hadir' => 'Hadir',
            'izin' => 'Izin',
            'sakit' => 'Sakit',
            'alfa' => 'Alfa',
            'belum' => 'Belum Diabsen',
        ];

        $rows = $students->map(function ($student) use ($absensis, $labels) {
            $absen = $absensis->firstWhere('user_id', $student->id);
            $status = 'belum';
            if ($absen && $absen->status) {
                $status = $absen->status;
            }

            $rombelNama = '-';
            if ($student->rombel) {
                $rombelNama = $student->rombel->nama;
            }

            $statusLabel = ucfirst($status);
            if (isset($labels[$status])) {
                $statusLabel = $labels[$status];
            }

            $waktu = null;
            if ($absen) {
                $waktu = $absen->waktu;
            }

            return [
                'nama' => $student->name,
                'nis' => $student->nis,
                'rombel' => $rombelNama,
                'kelas' => $student->kelas,
                'status' => $statusLabel,
                'waktu' => $waktu,
            ];
        })->all();

        $pendampingAbsensis = collect();
        if ($jadwal) {
            $pendampingAbsensis = AbsensiPendamping::with('guru')->where('jadwal_id', $jadwal->id)->get();
        }
        $pendampingRows = $pendampingAbsensis->map(function ($absen) use ($labels) {
            $guruNama = '-';
            if ($absen->guru) {
                $guruNama = $absen->guru->nama;
            }

            $statusLabel = ucfirst($absen->status);
            if (isset($labels[$absen->status])) {
                $statusLabel = $labels[$absen->status];
            }

            $waktu = '-';
            if ($absen->waktu) {
                $waktu = substr($absen->waktu, 0, 5);
            }

            return [
                'nama' => $guruNama,
                'status' => $statusLabel,
                'waktu' => $waktu,
            ];
        })->all();
        $exportRows = $this->gabungkanBarisEkspor($rows, $absensis, $pendampingRows);

        return compact(
            'jadwals',
            'jadwal',
            'rombels',
            'students',
            'absensis',
            'total',
            'hadir',
            'izin',
            'sakit',
            'alfa',
            'belum',
            'persentase',
            'rows',
            'pendampingRows',
            'exportRows',
            'pendampingList'
        );
    }

    
    //Rekap export menggunakan SQL mentah sebagai contoh konversi dari ORM.
    //Semuanilai dinamis tetap memakai binding agar tidak menyisipkan input ke SQL.
     
    private function rekapDataSql(Request $request): array
    {
        // ORM asal: Jadwal::with('ustadz')->orderByDesc('tanggal')->get().
        $jadwals = collect(DB::select(
            'SELECT j.*, u.nama AS ustadz_nama
             FROM jadwals AS j
             LEFT JOIN ustadzs AS u ON u.id = j.ustadz_id
             ORDER BY j.tanggal DESC, j.id DESC'
        ))->map(function ($jadwal) {
            $jadwal->id = (int) $jadwal->id;
            $jadwal->ustadz_id = (int) $jadwal->ustadz_id;
            $jadwal->ustadz = (object) ['nama' => $jadwal->ustadz_nama];

            return $jadwal;
        });

        $defaultJadwalId = 0;
        if ($jadwals->first()) {
            $defaultJadwalId = $jadwals->first()->id;
        }
        $jadwalId = (int) $request->query('jadwal_id', $defaultJadwalId);
        $jadwal = $jadwals->firstWhere('id', $jadwalId);

        // ORM asal: $jadwal->pendampingGurus->pluck('nama').
        $pendampingList = [];
        if ($jadwal) {
            $pendampingList = collect(DB::select(
                'SELECT g.nama FROM jadwal_pendamping jp
                 INNER JOIN gurus g ON g.id = jp.guru_id
                 WHERE jp.jadwal_id = ?
                 ORDER BY g.nama ASC',
                [$jadwal->id]
            ))->pluck('nama')->all();
        }

        // ORM asal: Rombel::orderBy('nama')->get().
        $rombels = collect(DB::select('SELECT id, nama FROM rombels ORDER BY nama ASC'))
            ->map(function ($rombel) {
                $rombel->id = (int) $rombel->id;

                return $rombel;
            });
        $rombelId = $request->query('rombel_id');

        // ORM asal: User::where(role != admin)->with('rombel')->orderBy(rombel, name).
        $studentSql = 'SELECT users.id, users.name, users.nis, users.rombel_id, users.kelas,
                              rombels.nama AS rombel_nama
                       FROM users
                       LEFT JOIN rombels ON rombels.id = users.rombel_id
                       WHERE users.role <> ?';
        $studentBindings = ['admin'];

        if ($rombelId !== null && $rombelId !== '') {
            $studentSql .= ' AND users.rombel_id = ?';
            $studentBindings[] = (int) $rombelId;
        }

        $studentSql .= ' ORDER BY rombels.nama ASC, users.name ASC';

        $students = collect(DB::select($studentSql, $studentBindings))
            ->map(function ($student) {
                $student->id = (int) $student->id;
                if ($student->rombel_id === null) {
                    $student->rombel_id = null;
                } else {
                    $student->rombel_id = (int) $student->rombel_id;
                }
                $student->rombel = (object) ['nama' => $student->rombel_nama];

                return $student;
            });

        // ORM asal: Absensi::where('jadwal_id', $jadwal->id)->get().
        $absensis = collect();
        if ($jadwal) {
            $absensis = collect(DB::select(
                'SELECT user_id, status, waktu FROM absensis WHERE jadwal_id = ?',
                [$jadwal->id]
            ));
        }

        $statusPerUser = [];
        foreach ($students as $student) {
            $absen = $absensis->firstWhere('user_id', $student->id);
            if ($absen && $absen->status) {
                $statusPerUser[] = $absen->status;
            } else {
                $statusPerUser[] = 'belum';
            }
        }
        $counts = array_count_values($statusPerUser);

        $total = $students->count();
        $hadir = 0;
        if (isset($counts['hadir'])) {
            $hadir = $counts['hadir'];
        }
        $izin = 0;
        if (isset($counts['izin'])) {
            $izin = $counts['izin'];
        }
        $sakit = 0;
        if (isset($counts['sakit'])) {
            $sakit = $counts['sakit'];
        }
        $alfa = 0;
        if (isset($counts['alfa'])) {
            $alfa = $counts['alfa'];
        }
        $belum = 0;
        if (isset($counts['belum'])) {
            $belum = $counts['belum'];
        }
        $persentase = 0;
        if ($total > 0) {
            $persentase = round($hadir / $total * 100);
        }

        $labels = [
            'hadir' => 'Hadir',
            'izin' => 'Izin',
            'sakit' => 'Sakit',
            'alfa' => 'Alfa',
            'belum' => 'Belum Diabsen',
        ];

        $rows = $students->map(function ($student) use ($absensis, $labels) {
            $absen = $absensis->firstWhere('user_id', $student->id);
            $status = 'belum';
            if ($absen && $absen->status) {
                $status = $absen->status;
            }

            $rombelNama = '-';
            if ($student->rombel && $student->rombel->nama) {
                $rombelNama = $student->rombel->nama;
            }

            $statusLabel = ucfirst($status);
            if (isset($labels[$status])) {
                $statusLabel = $labels[$status];
            }

            $waktu = null;
            if ($absen) {
                $waktu = $absen->waktu;
            }

            return [
                'nama' => $student->name,
                'nis' => $student->nis,
                'rombel' => $rombelNama,
                'kelas' => $student->kelas,
                'status' => $statusLabel,
                'waktu' => $waktu,
            ];
        })->all();

        $pendampingRows = [];
        if ($jadwal) {
            $pendampingRows = DB::select(
                'SELECT g.nama, ap.status, ap.waktu
                 FROM jadwal_pendamping jp
                 INNER JOIN gurus g ON g.id = jp.guru_id
                 LEFT JOIN absensi_pendamping ap ON ap.jadwal_id = jp.jadwal_id AND ap.guru_id = jp.guru_id
                 WHERE jp.jadwal_id = ?
                 ORDER BY g.nama ASC',
                [$jadwal->id]
            );
        }
        $pendampingRows = collect($pendampingRows)->map(function ($absen) use ($labels) {
            $status = 'belum';
            if ($absen->status) {
                $status = $absen->status;
            }

            $statusLabel = ucfirst($status);
            if (isset($labels[$status])) {
                $statusLabel = $labels[$status];
            }

            $waktu = '-';
            if ($absen->waktu) {
                $waktu = substr($absen->waktu, 0, 5);
            }

            return [
                'nama' => $absen->nama,
                'status' => $statusLabel,
                'waktu' => $waktu,
            ];
        })->all();
        $exportRows = $this->gabungkanBarisEkspor($rows, $absensis, $pendampingRows);

        return compact(
            'jadwals',
            'jadwal',
            'rombels',
            'students',
            'absensis',
            'total',
            'hadir',
            'izin',
            'sakit',
            'alfa',
            'belum',
            'persentase',
            'rows',
            'pendampingRows',
            'exportRows',
            'pendampingList'
        );
    }

    // Satukan data murid dan pendamping agar satu file ekspor memuat keduanya.
    private function gabungkanBarisEkspor(array $rows, $absensis, array $pendampingRows): array
    {
        $muridRows = collect($rows)->map(function ($row) {
            $nis = '-';
            if ($row['nis']) {
                $nis = $row['nis'];
            }
            $kelas = '-';
            if ($row['kelas']) {
                $kelas = $row['kelas'];
            }
            $waktu = '-';
            if ($row['waktu']) {
                $waktu = substr($row['waktu'], 0, 5);
            }

            return [
                'jenis' => 'Murid',
                'nama' => $row['nama'],
                'nis' => $nis,
                'rombel' => $row['rombel'],
                'kelas' => $kelas,
                'status' => $row['status'],
                'waktu' => $waktu,
            ];
        });

        $guruRows = collect($pendampingRows)->map(function ($row) {
            return [
                'jenis' => 'Guru Pendamping',
                'nama' => $row['nama'],
                'nis' => '-',
                'rombel' => '-',
                'kelas' => '-',
                'status' => $row['status'],
                'waktu' => $row['waktu'],
            ];
        });

        return $muridRows->concat($guruRows)->all();
    }
}
