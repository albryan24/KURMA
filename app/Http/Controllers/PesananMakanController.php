<?php

namespace App\Http\Controllers;

use App\Models\PeriodeMakan;
use App\Models\PesananMakan;
use App\Models\Rombel;
use App\Exports\PesananMakanExport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Yajra\DataTables\Facades\DataTables;

class PesananMakanController extends Controller
{
    /**
     * Menampilkan halaman Pemesanan Makan untuk Siswa & Perwakilan Rombel (Sesuai Figma)
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        // 1. Ambil Periode Makan Aktif Terakhir
        $periode = PeriodeMakan::latest()->first();

        $rombelOptions = Rombel::JURUSAN_OPTIONS;
        $selectedRombelNama = $this->normalizeRombelOption($request->query('rombel_nama'))
            ?? $this->normalizeRombelOption($user->rombel?->nama);

        if (!$selectedRombelNama && $periode) {
            $orderTerakhir = PesananMakan::with('rombel')
                ->where('user_id', $user->id)
                ->where('periode_makan_id', $periode->id)
                ->latest()
                ->first();
            $selectedRombelNama = $this->normalizeRombelOption($orderTerakhir?->rombel?->nama);
        }

        $rombelTerpilih = $selectedRombelNama && $this->normalizeRombelOption($user->rombel?->nama) === $selectedRombelNama
            ? $user->rombel
            : ($selectedRombelNama ? Rombel::where('nama', $selectedRombelNama)->first() : null);
        $selectedRombelDisplay = $rombelTerpilih?->nama ?? $selectedRombelNama;

        // 2. Ambil pesanan rombel yang dipilih untuk periode aktif.
        $pesananUser = null;
        if ($periode && $rombelTerpilih) {
            $pesananUser = PesananMakan::with('rombel')->where('rombel_id', $rombelTerpilih->id)
                ->where('periode_makan_id', $periode->id)
                ->latest()
                ->first();
        }

        // 3. Generate Live QR Code menggunakan package simple-qrcode
        $qrContent = $pesananUser
            ? "KURMA-KONSUMSI|ID:{$pesananUser->id}|ROMBEL:{$pesananUser->rombel->nama}|PORSI:{$pesananUser->jumlah}|VERIFIKASI-DKM"
            : "KURMA-KONSUMSI|USER:{$user->name}|ROMBEL:" . ($selectedRombelDisplay ?? 'UMUM');

        $qrCode = QrCode::size(135)
            ->color(13, 56, 36)
            ->generate($qrContent);

        // 4. Daftar Seluruh Pesanan Rombel (Tabel Bawah)
        $pesananList = PesananMakan::with(['user', 'rombel', 'periodeMakan'])
            ->latest()
            ->paginate(8);

        // 5. Total Porsi Keseluruhan
        $totalPorsiSemua = PesananMakan::sum('jumlah');

        return view('pesanan-makan.index', compact(
            'user',
            'periode',
            'rombelOptions',
            'selectedRombelNama',
            'selectedRombelDisplay',
            'pesananUser',
            'qrCode',
            'pesananList',
            'totalPorsiSemua'
        ));
    }

    /**
     * Menyimpan Pesanan Makan Baru dari Siswa / Perwakilan Rombel
     */
    public function store(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'nama_perwakilan' => ['required', 'string', 'max:255'],
            'rombel_nama' => ['required', 'string', 'in:' . implode(',', Rombel::JURUSAN_OPTIONS)],
            'jumlah' => ['required', 'integer', 'min:1'],
            'catatan' => ['nullable', 'string', 'max:500'],
        ], [
            'jumlah.required' => 'Jumlah porsi pesanan wajib diisi.',
            'jumlah.integer' => 'Jumlah porsi harus berupa angka bulat.',
            'jumlah.min' => 'Jumlah porsi minimal 1.',
        ]);

        $periode = PeriodeMakan::latest()->first();
        if (!$periode) {
            return redirect()->back()->with('error', 'Belum ada periode pemesanan makan yang dibuka panitia.');
        }

        preg_match('/^(.+?)\s+(\d+)$/', $validated['rombel_nama'], $jurusanMatch);
        $tingkat = ['10' => 'X', '11' => 'XI', '12' => 'XII'][$user->kelas] ?? 'X';
        $namaRombelLengkap = $jurusanMatch[1] . ' ' . $tingkat . '-' . $jurusanMatch[2];
        $rombel = Rombel::firstOrCreate(['nama' => $namaRombelLengkap]);
        $user->rombel_id = $rombel->id;
        $user->kelas = ['X' => '10', 'XI' => '11', 'XII' => '12'][$tingkat];
        $user->save();

        // Simpan atau perbarui pesanan untuk rombel ini di periode aktif
        PesananMakan::updateOrCreate(
            [
                'rombel_id' => $rombel->id,
                'periode_makan_id' => $periode->id,
            ],
            [
                'user_id' => $user->id,
                'nama_perwakilan' => $validated['nama_perwakilan'],
                'jumlah' => $validated['jumlah'],
                'catatan' => $validated['catatan'] ?? null,
            ]
        );

        return redirect()->route('pesanan-makan.index', ['rombel_nama' => $rombel->nama])->with('success', 'Pesanan makan rombel berhasil disimpan!');
    }

    /**
     * Memperbarui Pesanan Makan
     */
    public function update(Request $request, $id)
    {
        $pesanan = PesananMakan::findOrFail($id);

        // Hanya pembuat pesanan atau admin yang dapat mengubahnya.
        if (Auth::user()->role !== 'admin' && $pesanan->user_id !== Auth::id()) {
            return redirect()->back()->with('error', 'Anda tidak memiliki hak untuk mengubah pesanan ini.');
        }

        $validated = $request->validate([
            'jumlah' => ['required', 'integer', 'min:1'],
            'catatan' => ['nullable', 'string', 'max:500'],
        ], [
            'jumlah.required' => 'Jumlah porsi pesanan wajib diisi.',
            'jumlah.min' => 'Jumlah porsi minimal 1.',
        ]);

        $pesanan->update($validated);

        return redirect()->back()->with('success', 'Data pesanan makan berhasil diperbarui!');
    }

    /**
     * Menghapus Pesanan Makan
     */
    public function destroy($id)
    {
        $pesanan = PesananMakan::findOrFail($id);

        if (Auth::user()->role !== 'admin' && $pesanan->user_id !== Auth::id()) {
            return redirect()->back()->with('error', 'Anda tidak berhak menghapus pesanan ini.');
        }

        $pesanan->delete();

        return redirect()->back()->with('success', 'Pesanan makan berhasil dibatalkan/dihapus.');
    }

    private function normalizeRombelOption(?string $nama): ?string
    {
        if (!$nama) {
            return null;
        }

        if (in_array($nama, Rombel::JURUSAN_OPTIONS, true)) {
            return $nama;
        }

        if (preg_match('/^(.+?)\s+(?:X|XI|XII)-(\d+)$/', $nama, $match)) {
            $namaPilihan = $match[1] . ' ' . $match[2];
            return in_array($namaPilihan, Rombel::JURUSAN_OPTIONS, true) ? $namaPilihan : null;
        }

        return null;
    }

    /**
     * ================= KELOLA PEMESANAN MAKAN UNTUK ADMIN =================
     */
    public function adminIndex(Request $request)
    {
        if ($request->ajax()) {
            $pesanans = PesananMakan::with(['user', 'rombel', 'periodeMakan'])->select('pesanan_makans.*');

            return DataTables::of($pesanans)
                ->addIndexColumn()
                ->addColumn('pemesan', function ($row) {
                    return $row->nama_perwakilan ?: ($row->user ? $row->user->name : '-');
                })
                ->addColumn('rombel_nama', function ($row) {
                    return $row->rombel ? $row->rombel->nama : '-';
                })
                ->editColumn('jumlah', function ($row) {
                    return '<strong>' . $row->jumlah . '</strong> Porsi';
                })
                ->editColumn('created_at', function ($row) {
                    return \Carbon\Carbon::parse($row->created_at)->translatedFormat('d M Y H:i') . ' WIB';
                })
                ->addColumn('action', function ($row) {
                    return '<form action="' . route('pesanan-makan.destroy', $row->id) . '" method="POST" style="display:inline-block">
                        ' . csrf_field() . '
                        ' . method_field('DELETE') . '
                        <button type="submit" class="btn btn-outline-danger btn-sm" style="border-radius: 6px;" onclick="return confirm(\'Apakah Anda yakin ingin menghapus data pesanan ini?\')">
                            <i class="fa-solid fa-trash"></i> Hapus
                        </button>
                    </form>';
                })
                ->rawColumns(['jumlah', 'action'])
                ->make(true);
        }

        $periode = PeriodeMakan::latest()->first();
        $periodes = PeriodeMakan::orderByDesc('tanggal_buka')->get();
        $totalPorsi = PesananMakan::sum('jumlah');
        $totalRombelMemesan = PesananMakan::distinct('rombel_id')->count('rombel_id');

        return view('admin.pesanan-makans.index', compact('periode', 'periodes', 'totalPorsi', 'totalRombelMemesan'));
    }

    /** Mengunduh rekap pesanan untuk satu periode yang dipilih admin. */
    public function exportExcel(Request $request)
    {
        $validated = $request->validate([
            'periode_makan_id' => ['required', 'integer', 'exists:periode_makans,id'],
        ], [
            'periode_makan_id.required' => 'Pilih periode pesanan yang ingin diunduh.',
            'periode_makan_id.exists' => 'Periode pesanan tidak ditemukan.',
        ]);

        $periode = PeriodeMakan::findOrFail($validated['periode_makan_id']);
        $namaFile = 'rekap-pesanan-makan-' . $periode->tanggal_buka . '.xlsx';

        return Excel::download(new PesananMakanExport($periode->id), $namaFile);
    }

    /**
     * Admin memperbarui / membuka periode makan baru
     */
    public function updatePeriode(Request $request)
    {
        $validated = $request->validate([
            'tanggal_buka' => ['required', 'date'],
            'tanggal_tutup' => ['required', 'date', 'after_or_equal:tanggal_buka'],
            'batas_input' => ['required'],
            'menu_makanan' => ['required', 'string', 'max:255'],
        ], [
            'tanggal_buka.required' => 'Tanggal buka periode wajib diisi.',
            'tanggal_tutup.required' => 'Tanggal tutup periode wajib diisi.',
            'tanggal_tutup.after_or_equal' => 'Tanggal tutup harus sama atau setelah tanggal buka.',
            'batas_input.required' => 'Batas jam input wajib diisi.',
            'menu_makanan.required' => 'Menu makanan pengajian wajib ditentukan oleh admin.',
        ]);

        PeriodeMakan::create($validated);

        return redirect()->back()->with('success', 'Periode pemesanan makan baru berhasil diaktifkan!');
    }
}

