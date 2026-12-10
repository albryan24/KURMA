<?php

namespace App\Http\Controllers;

use App\Exports\AbsensiExport;
use App\Models\Absensi;
use App\Models\AbsensiPendamping;
use App\Models\Guru;
use App\Models\Jadwal;
use App\Models\Rombel;
use App\Models\User;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class AbsensiController extends Controller
{
    // halaman absensi per rombel
    public function index(Request $request)
    {
        // ambil jadwal terdekat (jadwal hari ini didahulukan)
        $jadwal = Jadwal::with(['ustadz', 'pendampingGurus'])
            ->where('tanggal', '>=', now()->toDateString())
            ->orderBy('tanggal')
            ->orderBy('waktu_mulai')
            ->first();
        if (! $jadwal) {
            $jadwal = Jadwal::with(['ustadz', 'pendampingGurus'])->latest('tanggal')->first();
        }

        // daftar santri (admin tidak ikut)
        $selectedRombelNama = $request->query('rombel');
        $studentsQuery = User::where('role', '!=', 'admin')
            ->select('id', 'name', 'nis', 'rombel_id', 'kelas', 'jenis_kelamin', 'foto')
            ->with('rombel:id,nama')
            ->orderBy('rombel_id')
            ->orderBy('name');

        // filter pencarian
        if ($request->filled('search')) {
            $search = $request->search;
            $studentsQuery->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('nis', 'like', "%{$search}%");
            });
        }

        // filter kelas
        if ($request->filled('kelas')) {
            $studentsQuery->where('kelas', $request->kelas);
        }

        // filter jenis kelamin
        if ($request->filled('jenis_kelamin')) {
            $studentsQuery->where('jenis_kelamin', $request->jenis_kelamin);
        }

        // filter rombel
        if ($request->filled('rombel_id')) {
            $studentsQuery->where('rombel_id', $request->rombel_id);
        } elseif ($request->filled('rombel')) {
            $rombelId = Rombel::where('nama', $selectedRombelNama)->value('id');
            if (! $rombelId) {
                $rombelId = 0;
            }
            $studentsQuery->where('rombel_id', $rombelId);
        }

        // ambil data siswa
        $allStudents = $studentsQuery->get();

        // rekap absensi jadwal ini
        $absensis = collect();
        if ($jadwal) {
            $absensis = Absensi::where('jadwal_id', $jadwal->id)
                ->select('id', 'jadwal_id', 'user_id', 'status', 'waktu')
                ->get();
        }

        // hitung statistik kehadiran
        $totalPeserta = $allStudents->count();
        $hadirCount = $absensis->where('status', 'hadir')->count();
        $izinCount = $absensis->where('status', 'izin')->count();
        $sakitCount = $absensis->where('status', 'sakit')->count();
        $alfaCount = $absensis->where('status', 'alfa')->count();
        $belumHadirCount = max(0, $totalPeserta - ($hadirCount + $izinCount + $sakitCount + $alfaCount));

        // rombel buat dropdown filter
        $rombels = Rombel::orderBy('nama')->get();

        // guru buat pilih pendamping
        $gurus = Guru::orderBy('nama')->get();
        if ($jadwal) {
            $absensiPendamping = AbsensiPendamping::where('jadwal_id', $jadwal->id)->get();
        } else {
            $absensiPendamping = collect();
        }

        // total santri + putra/putri buat pill filter
        $totalSantriAll = User::where('role', '!=', 'admin')->count();
        $totalPutra = User::where('role', '!=', 'admin')->where('jenis_kelamin', 'Laki-laki')->count();
        $totalPutri = User::where('role', '!=', 'admin')->where('jenis_kelamin', 'Perempuan')->count();

        $selectedKelas = $request->query('kelas', '');
        $selectedJK = $request->query('jenis_kelamin', '');
        $searchQuery = $request->query('search', '');

        return view('admin.absensis.index', compact(
            'jadwal',
            'allStudents',
            'absensis',
            'totalPeserta',
            'hadirCount',
            'izinCount',
            'sakitCount',
            'alfaCount',
            'belumHadirCount',
            'rombels',
            'selectedRombelNama',
            'selectedKelas',
            'selectedJK',
            'searchQuery',
            'totalSantriAll',
            'totalPutra',
            'totalPutri',
            'gurus',
            'absensiPendamping'
        ));
    }

    // ubah status absensi (hadir/izin/sakit/alfa)
    public function updateStatus(Request $request)
    {
        $validated = $request->validate([
            'jadwal_id' => ['required', 'exists:jadwals,id'],
            'user_id' => ['required', 'exists:users,id'],
            'status' => ['required', 'in:hadir,izin,sakit,alfa'],
        ]);

        $waktu = \Carbon\Carbon::now('Asia/Jakarta')->format('H:i:s');

        $absensi = Absensi::updateOrCreate(
            [
                'jadwal_id' => $validated['jadwal_id'],
                'user_id' => $validated['user_id'],
            ],
            [
                'waktu' => $waktu,
                'status' => $validated['status'],
            ]
        );

        // kirim respons JSON untuk update baris absensi & statistik tanpa reload
        if ($request->ajax()) {
            // hitung ulang statistik kehadiran jadwal ini
            $rekap = Absensi::where('jadwal_id', $validated['jadwal_id'])->get(['status']);
            $lainnya = $rekap->whereIn('status', ['izin', 'sakit', 'alfa'])->count();

            // format jam hadir
            $waktu = null;
            if ($absensi->waktu) {
                $waktu = date('H:i', strtotime($absensi->waktu));
            }

            // kirim data status terbaru & total statistik
            return response()->json([
                'success' => true,
                'status' => $absensi->status,
                'status_label' => ['hadir' => 'Hadir', 'izin' => 'Izin', 'sakit' => 'Sakit', 'alfa' => 'Alfa'][$absensi->status],
                'waktu' => $waktu,
                'absensi_id' => $absensi->id,
                'reset_url' => route('admin.absensis.destroy', $absensi),
                'hadir' => $rekap->where('status', 'hadir')->count(),
                'lainnya' => $lainnya,
                'belum' => max(0, User::where('role', '!=', 'admin')->count() - $rekap->count()),
            ]);
        }

        return redirect()->back()->with('success', 'Status absensi santri berhasil diperbarui!');
    }

    // simpan pendamping sesi
    public function updatePendamping(Request $request, $jadwalId)
    {
        $validated = $request->validate([
            'pendamping' => ['nullable', 'array'],
            'pendamping.*' => ['string', 'max:255'],
        ]);

        $jadwal = Jadwal::findOrFail($jadwalId);

        $daftarPendamping = [];
        if (isset($validated['pendamping'])) {
            $daftarPendamping = $validated['pendamping'];
        }
        $guruIds = [];
        foreach ($daftarPendamping as $nama) {
            $nama = trim($nama);
            if ($nama != '') {
                $guru = Guru::firstOrCreate(['nama' => $nama]);
                if (! in_array($guru->id, $guruIds, true)) {
                    $guruIds[] = $guru->id;
                }
            }
        }

        $jadwal->pendampingGurus()->sync($guruIds);

        return redirect()->back()->with('success', 'Guru pendamping sesi berhasil disimpan.');
    }

    // Catat status hadir atau berhalangan untuk guru pendamping yang ditugaskan.
    public function updateKehadiranPendamping(Request $request, $jadwalId)
    {
        $validated = $request->validate([
            'status' => ['required', 'array'],
            'status.*' => ['required', 'in:hadir,izin,sakit,alfa'],
        ]);

        $jadwal = Jadwal::with('pendampingGurus')->findOrFail($jadwalId);
        $guruIds = [];
        foreach ($jadwal->pendampingGurus as $guru) {
            $guruIds[] = (int) $guru->id;
        }

        foreach ($validated['status'] as $guruId => $status) {
            if (! in_array((int) $guruId, $guruIds, true)) {
                return redirect()->back()->with('error', 'Guru tersebut bukan pendamping pada sesi ini.');
            }

            $waktu = null;
            if ($status == 'hadir') {
                $waktu = now('Asia/Jakarta')->format('H:i:s');
            }

            AbsensiPendamping::updateOrCreate(
                ['jadwal_id' => $jadwal->id, 'guru_id' => (int) $guruId],
                [
                    'status' => $status,
                    'waktu' => $waktu,
                ]
            );
        }

        return redirect()->back()->with('success', 'Kehadiran guru pendamping berhasil disimpan.');
    }

    // reset absensi santri
    public function destroy(Request $request, $id)
    {
        $absensi = Absensi::findOrFail($id);
        $jadwalId = $absensi->jadwal_id;
        $absensi->delete();

        // kirim respons JSON untuk reset absensi & update statistik tanpa reload
        if ($request->ajax()) {
            // hitung ulang statistik kehadiran setelah direset
            $rekap = Absensi::where('jadwal_id', $jadwalId)->get(['status']);
            $lainnya = $rekap->whereIn('status', ['izin', 'sakit', 'alfa'])->count();

            // kirim hasil reset & total statistik terbaru
            return response()->json([
                'success' => true,
                'message' => 'Status kehadiran berhasil direset.',
                'hadir' => $rekap->where('status', 'hadir')->count(),
                'lainnya' => $lainnya,
                'belum' => max(0, User::where('role', '!=', 'admin')->count() - $rekap->count()),
            ]);
        }

        // kembali dengan pesan sukses jika bukan AJAX
        return redirect()->back()->with('success', 'Data absensi santri berhasil direset.');
    }

    // export data absensi santri ke Excel
    public function exportExcel(Request $request)
    {
        // ambil jadwal terdekat atau jadwal terakhir
        $jadwal = Jadwal::where('tanggal', '>=', now()->toDateString())
            ->orderBy('tanggal')
            ->orderBy('waktu_mulai')
            ->first();
        if (! $jadwal) {
            $jadwal = Jadwal::latest('tanggal')->first();
        }

        // query daftar santri sesuai filter
        $studentsQuery = User::where('role', '!=', 'admin')
            ->select('id', 'name', 'nis', 'rombel_id', 'kelas', 'jenis_kelamin')
            ->with('rombel:id,nama')
            ->orderBy('rombel_id')
            ->orderBy('name');

        if ($request->filled('search')) {
            $search = $request->search;
            $studentsQuery->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('nis', 'like', "%{$search}%");
            });
        }

        if ($request->filled('kelas')) {
            $studentsQuery->where('kelas', $request->kelas);
        }

        if ($request->filled('jenis_kelamin')) {
            $studentsQuery->where('jenis_kelamin', $request->jenis_kelamin);
        }

        if ($request->filled('rombel')) {
            $rombelId = Rombel::where('nama', $request->rombel)->value('id');
            if ($rombelId) {
                $studentsQuery->where('rombel_id', $rombelId);
            }
        }

        $students = $studentsQuery->get();

        // ambil data absensi jadwal aktif
        $absensis = collect();
        if ($jadwal) {
            $absensis = Absensi::where('jadwal_id', $jadwal->id)->get();
        }

        $labels = [
            'hadir' => 'Hadir',
            'izin' => 'Izin',
            'sakit' => 'Sakit',
            'alfa' => 'Alfa',
            'belum' => 'Belum Diabsen',
        ];

        $rows = [];
        foreach ($students as $student) {
            $absen = $absensis->firstWhere('user_id', $student->id);
            $status = 'belum';
            if ($absen && $absen->status) {
                $status = $absen->status;
            }

            $statusLabel = 'Belum Diabsen';
            if (isset($labels[$status])) {
                $statusLabel = $labels[$status];
            }

            $waktu = '-';
            if ($absen && $absen->waktu) {
                $waktu = date('H:i', strtotime($absen->waktu)) . ' WIB';
            }

            $nis = '-';
            if ($student->nis) {
                $nis = $student->nis;
            }

            $kelas = '-';
            if ($student->kelas) {
                $kelas = $student->kelas;
            }

            $rombelNama = '-';
            if ($student->rombel) {
                $rombelNama = $student->rombel->nama;
            }

            $jk = '-';
            if ($student->jenis_kelamin) {
                $jk = $student->jenis_kelamin;
            }

            $rows[] = [
                'nis' => $nis,
                'nama' => $student->name,
                'kelas' => $kelas,
                'rombel' => $rombelNama,
                'jenis_kelamin' => $jk,
                'status' => $statusLabel,
                'waktu' => $waktu,
            ];
        }

        $tanggalFile = date('Y-m-d');
        if ($jadwal) {
            $tanggalFile = $jadwal->tanggal;
        }

        return Excel::download(new AbsensiExport($rows), 'absensi-pengajian-' . $tanggalFile . '.xlsx');
    }
}
