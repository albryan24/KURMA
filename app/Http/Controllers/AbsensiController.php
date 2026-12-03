<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Guru;
use App\Models\Jadwal;
use App\Models\Rombel;
use App\Models\User;
use Illuminate\Http\Request;

class AbsensiController extends Controller
{
    /**
     * Halaman Absensi Pengajian (manual per rombel)
     */
    public function index(Request $request)
    {
        // 1. Sesi absensi otomatis mengikuti jadwal terdekat, tanpa pilihan manual.
        // Jika ada jadwal hari ini, jadwal tersebut akan terpilih lebih dulu.
        $jadwal = Jadwal::with('ustadz')
            ->where('tanggal', '>=', now()->toDateString())
            ->orderBy('tanggal')
            ->orderBy('waktu_mulai')
            ->first()
            ?? Jadwal::with('ustadz')->latest('tanggal')->first();

        // 3. Ambil Data Santri / Siswa (bukan admin) dengan query ringan & teroptimasi
        $selectedRombelNama = $request->query('rombel');
        $studentsQuery = User::where('role', '!=', 'admin')
            ->select('id', 'name', 'nis', 'rombel_id', 'kelas', 'jenis_kelamin', 'foto')
            ->with('rombel:id,nama')
            ->orderBy('rombel_id')
            ->orderBy('name');

        // Filter pencarian jika ada
        if ($request->filled('search')) {
            $search = $request->search;
            $studentsQuery->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('nis', 'like', "%{$search}%");
            });
        }

        // Filter kelas jika ada
        if ($request->filled('kelas')) {
            $studentsQuery->where('kelas', $request->kelas);
        }

        // Filter jenis kelamin jika ada
        if ($request->filled('jenis_kelamin')) {
            $studentsQuery->where('jenis_kelamin', $request->jenis_kelamin);
        }

        // Filter rombel jika dipilih
        if ($request->filled('rombel_id')) {
            $studentsQuery->where('rombel_id', $request->rombel_id);
        } elseif ($request->filled('rombel')) {
            $rombelId = Rombel::where('nama', $selectedRombelNama)->value('id');
            $studentsQuery->where('rombel_id', $rombelId ?? 0);
        }

        // Ambil data siswa dengan batasan aman agar tidak memakan memori berlebih
        $allStudents = $studentsQuery->get();

        // 4. Ambil Rekap Absensi untuk Jadwal Terpilih
        $absensis = collect();
        if ($jadwal) {
            $absensis = Absensi::where('jadwal_id', $jadwal->id)
                ->select('id', 'jadwal_id', 'user_id', 'status', 'waktu')
                ->get()
                ->keyBy('user_id');
        }

        // 5. Statistik Kehadiran Real-time
        $totalPeserta = $allStudents->count();
        $hadirCount = $absensis->where('status', 'hadir')->count();
        $izinCount = $absensis->where('status', 'izin')->count();
        $sakitCount = $absensis->where('status', 'sakit')->count();
        $alfaCount = $absensis->where('status', 'alfa')->count();
        $belumHadirCount = max(0, $totalPeserta - ($hadirCount + $izinCount + $sakitCount + $alfaCount));

        // 6. Data Rombel untuk dropdown filter
        $rombels = Rombel::orderBy('nama')->get();

        // 7. Daftar guru untuk pemilihan pendamping sesi
        $gurus = Guru::orderBy('nama')->get();

        // 7. Hitung total santri global & per gender untuk pill filter cepat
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
            'gurus'
        ));
    }

    /**
     * Ubah Status Absensi secara Manual (Hadir, Izin, Sakit, Alfa)
     */
    public function updateStatus(Request $request)
    {
        $validated = $request->validate([
            'jadwal_id' => ['required', 'exists:jadwals,id'],
            'user_id' => ['required', 'exists:users,id'],
            'status' => ['required', 'in:hadir,izin,sakit,alfa'],
        ]);

        // Pastikan yang diabsen adalah santri, bukan akun admin.
        if (! User::where('id', $validated['user_id'])->where('role', '!=', 'admin')->exists()) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => 'Data santri tidak ditemukan.'], 422);
            }

            return redirect()->back()->with('error', 'Data santri tidak ditemukan.');
        }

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

        if ($request->ajax()) {
            $rekap = Absensi::where('jadwal_id', $validated['jadwal_id'])->get(['status']);
            $lainnya = $rekap->whereIn('status', ['izin', 'sakit', 'alfa'])->count();

            return response()->json([
                'success' => true,
                'status' => $absensi->status,
                'status_label' => ['hadir' => 'Hadir', 'izin' => 'Izin', 'sakit' => 'Sakit', 'alfa' => 'Alfa'][$absensi->status],
                'waktu' => $absensi->waktu ? date('H:i', strtotime($absensi->waktu)) : null,
                'absensi_id' => $absensi->id,
                'reset_url' => route('admin.absensis.destroy', $absensi),
                'hadir' => $rekap->where('status', 'hadir')->count(),
                'lainnya' => $lainnya,
                'belum' => max(0, User::where('role', '!=', 'admin')->count() - $rekap->count()),
            ]);
        }

        return redirect()->back()->with('success', 'Status absensi santri berhasil diperbarui!');
    }

    /**
     * Simpan guru pendamping yang bertugas pada sesi terpilih.
     */
    public function updatePendamping(Request $request, $jadwalId)
    {
        $validated = $request->validate([
            'pendamping' => ['nullable', 'array'],
            'pendamping.*' => ['string', 'max:255'],
        ]);

        $jadwal = Jadwal::findOrFail($jadwalId);

        $guruIds = collect($validated['pendamping'] ?? [])
            ->map(fn ($nama) => trim($nama))
            ->filter()
            ->unique()
            ->map(fn ($nama) => Guru::firstOrCreate(['nama' => $nama])->id)
            ->all();

        $jadwal->pendampingGurus()->sync($guruIds);

        return redirect()->back()->with('success', 'Guru pendamping sesi berhasil disimpan.');
    }

    /**
     * Reset / Hapus Data Kehadiran Santri
     */
    public function destroy(Request $request, $id)
    {
        $absensi = Absensi::findOrFail($id);
        $jadwalId = $absensi->jadwal_id;
        $absensi->delete();

        if ($request->ajax()) {
            $rekap = Absensi::where('jadwal_id', $jadwalId)->get(['status']);
            $lainnya = $rekap->whereIn('status', ['izin', 'sakit', 'alfa'])->count();

            return response()->json([
                'success' => true,
                'message' => 'Status kehadiran berhasil direset.',
                'hadir' => $rekap->where('status', 'hadir')->count(),
                'lainnya' => $lainnya,
                'belum' => max(0, User::where('role', '!=', 'admin')->count() - $rekap->count()),
            ]);
        }

        return redirect()->back()->with('success', 'Data absensi santri berhasil direset.');
    }
}
