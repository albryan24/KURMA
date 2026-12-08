<?php

namespace App\Http\Controllers;

use App\Models\PeriodeMakan;
use App\Models\PesananMakan;
use App\Models\Rombel;
use App\Exports\PesananMakanExport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon;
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
        $periodeTerbuka = $this->periodeMasihTerbuka($periode);

        $rombelAkun = null;
        if ($user->rombel) {
            $rombelAkun = $this->normalizeRombelOption($user->rombel->nama);
        }
        $rombelOptions = Rombel::JURUSAN_OPTIONS;
        $selectedRombelNama = $this->normalizeRombelOption($request->query('rombel_nama'));
        if (! $selectedRombelNama) {
            $selectedRombelNama = $rombelAkun;
        }

        $rombelTerpilih = null;
        if ($selectedRombelNama && $rombelAkun === $selectedRombelNama) {
            $rombelTerpilih = $user->rombel;
        } elseif ($selectedRombelNama) {
            $rombelTerpilih = Rombel::where('nama', $selectedRombelNama)->first();
        }

        $selectedRombelDisplay = $selectedRombelNama;
        if ($rombelTerpilih) {
            $selectedRombelDisplay = $rombelTerpilih->nama;
        }

        // 2. Ambil pesanan rombel yang dipilih untuk periode aktif.
        $pesananUser = null;
        if ($periode && $rombelTerpilih) {
            $pesananUser = PesananMakan::with('rombel')->where('rombel_id', $rombelTerpilih->id)
                ->where('periode_makan_id', $periode->id)
                ->latest()
                ->first();
        }
        $adaPemesanLain = false;
        if ($periode && $rombelTerpilih) {
            $adaPemesanLain = PesananMakan::where('rombel_id', $rombelTerpilih->id)
                ->where('periode_makan_id', $periode->id)
                ->where('user_id', '!=', $user->id)
                ->exists();
        }
        $bisaEditPesanan = ! $adaPemesanLain || $user->role === 'admin';

        // 3. Generate Live QR Code menggunakan package simple-qrcode
        if ($pesananUser) {
            $qrContent = "KURMA-KONSUMSI|ID:{$pesananUser->id}|ROMBEL:{$pesananUser->rombel->nama}|PORSI:{$pesananUser->jumlah}|VERIFIKASI-DKM";
        } else {
            $rombelLabel = 'UMUM';
            if ($selectedRombelDisplay) {
                $rombelLabel = $selectedRombelDisplay;
            }
            $qrContent = "KURMA-KONSUMSI|USER:{$user->name}|ROMBEL:" . $rombelLabel;
        }

        $qrCode = QrCode::size(135)
            ->color(13, 56, 36)
            ->generate($qrContent);

        // 4. Daftar Seluruh Pesanan Rombel (Tabel Bawah)
        $pesananQuery = PesananMakan::with(['user', 'rombel', 'periodeMakan']);
        if ($periode) {
            $pesananQuery->where('periode_makan_id', $periode->id);
        }
        $pesananList = $pesananQuery->latest()->paginate(8);

        // 5. Total Porsi Keseluruhan
        $totalQuery = PesananMakan::query();
        if ($periode) {
            $totalQuery->where('periode_makan_id', $periode->id);
        }
        $totalPorsiSemua = 0;
        foreach ($totalQuery->get() as $pesananItem) {
            $totalPorsiSemua += $pesananItem->jumlah;
        }
        $bisaMemesan = $periodeTerbuka && ($user->role === 'admin' || count($rombelOptions) > 0);

        return view('pesanan-makan.index', compact(
            'user',
            'periode',
            'periodeTerbuka',
            'bisaMemesan',
            'bisaEditPesanan',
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
            'nama_makanan' => ['required', 'string', 'max:255'],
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

        if (! $this->periodeMasihTerbuka($periode)) {
            return redirect()->back()->with('error', 'Periode pemesanan sudah ditutup atau belum dibuka.');
        }

        preg_match('/^(.+?)\s+(\d+)$/', $validated['rombel_nama'], $jurusanMatch);
        $mapTingkat = ['10' => 'X', '11' => 'XI', '12' => 'XII'];
        $tingkat = 'X';
        if (isset($mapTingkat[$user->kelas])) {
            $tingkat = $mapTingkat[$user->kelas];
        }
        $namaRombelLengkap = $jurusanMatch[1] . ' ' . $tingkat . '-' . $jurusanMatch[2];
        $rombel = Rombel::where('nama', $validated['rombel_nama'])->first();
        if (! $rombel && $user->rombel && $this->normalizeRombelOption($user->rombel->nama) === $validated['rombel_nama']) {
            $rombel = $user->rombel;
        }
        if (! $rombel) {
            $rombel = Rombel::firstOrCreate(['nama' => $namaRombelLengkap]);
        }

        $pesananSebelumnya = PesananMakan::where('rombel_id', $rombel->id)
            ->where('periode_makan_id', $periode->id)
            ->where('user_id', '!=', $user->id)
            ->exists();
        if ($user->role !== 'admin' && $pesananSebelumnya) {
            return redirect()->back()->with('error', 'Pesanan rombel ini sudah dikirim oleh perwakilan lain. Hubungi admin untuk perubahan.');
        }

        $catatan = null;
        if (isset($validated['catatan'])) {
            $catatan = $validated['catatan'];
        }

        // Setiap makanan disimpan sebagai baris pesanan tersendiri.
        PesananMakan::create([
            'user_id' => $user->id,
            'rombel_id' => $rombel->id,
            'periode_makan_id' => $periode->id,
            'nama_makanan' => $validated['nama_makanan'],
            'nama_perwakilan' => $validated['nama_perwakilan'],
            'jumlah' => $validated['jumlah'],
            'catatan' => $catatan,
        ]);

        return redirect()->route('pesanan-makan.index', ['rombel_nama' => $validated['rombel_nama']])->with('success', 'Pesanan makan berhasil disimpan!');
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

        if (Auth::user()->role !== 'admin' && ! $this->periodeMasihTerbuka($pesanan->periodeMakan)) {
            return redirect()->back()->with('error', 'Periode pemesanan sudah ditutup. Hubungi admin untuk koreksi.');
        }

        $validated = $request->validate([
            'nama_makanan' => ['required', 'string', 'max:255'],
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

        if (Auth::user()->role !== 'admin' && ! $this->periodeMasihTerbuka($pesanan->periodeMakan)) {
            return redirect()->back()->with('error', 'Periode pemesanan sudah ditutup. Hubungi admin untuk koreksi.');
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
            if (in_array($namaPilihan, Rombel::JURUSAN_OPTIONS, true)) {
                return $namaPilihan;
            }

            return null;
        }

        return null;
    }

    // Periode dapat dipesan hanya pada rentang tanggal dan sebelum batas jam WIB.
    private function periodeMasihTerbuka(?PeriodeMakan $periode): bool
    {
        if (! $periode) {
            return false;
        }

        $sekarang = Carbon::now('Asia/Jakarta');
        $tanggal = $sekarang->toDateString();

        return $tanggal >= $periode->tanggal_buka
            && $tanggal <= $periode->tanggal_tutup
            && $sekarang->format('H:i:s') <= $periode->batas_input;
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
                ->addColumn('nama_makanan', function ($row) {
                    if ($row->nama_makanan) {
                        return e($row->nama_makanan);
                    }
                    if ($row->periodeMakan) {
                        return e($row->periodeMakan->menu_makanan);
                    }

                    return '-';
                })
                ->addColumn('pemesan', function ($row) {
                    if ($row->nama_perwakilan) {
                        return $row->nama_perwakilan;
                    }
                    if ($row->user) {
                        return $row->user->name;
                    }

                    return '-';
                })
                ->addColumn('rombel_nama', function ($row) {
                    if ($row->rombel) {
                        return $row->rombel->nama;
                    }

                    return '-';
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
                        <button type="submit" class="btn btn-outline-danger btn-sm" onclick="return confirm(\'Apakah Anda yakin ingin menghapus data pesanan ini?\')">
                            <i data-lucide="trash-2"></i> Hapus
                        </button>
                    </form>';
                })
                ->rawColumns(['jumlah', 'action'])
                ->make(true);
        }

        $periode = PeriodeMakan::latest()->first();
        $periodes = PeriodeMakan::orderByDesc('tanggal_buka')->get();
        $totalPorsi = 0;
        foreach (PesananMakan::all() as $pesananItem) {
            $totalPorsi += $pesananItem->jumlah;
        }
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
            'batas_input' => ['required', 'date_format:H:i'],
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

