<?php

namespace App\Http\Controllers;

use App\Models\Jawaban;
use App\Models\Pertanyaan;
use App\Models\Ustadz;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;

class PertanyaanController extends Controller
{
    /**
     * Halaman Tanya Ustadz untuk Santri (Sesuai Figma 2 Kolom)
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        $kategoriList = ['Semua', 'Ibadah', 'Akhlak', 'Fiqih', 'Akidah', 'Muamalah', 'Lainnya'];
        $selectedKategori = $request->query('kategori', 'Semua');
        $tab = $request->query('tab', 'saya'); // 'saya' atau 'dijawab'

        // Pertanyaan milik user sendiri
        $queryPertanyaanSaya = Pertanyaan::with(['jawabans.ustadz'])
        //mengambil pertanyaan milik user yang sedang login
            ->where('user_id', $user->id)
            ->latest();

        //Kalau user memilih filter kategori selain 'Semua', query-nya ditambah syarat
        if ($selectedKategori && $selectedKategori != 'Semua') {
            $queryPertanyaanSaya->where('kategori', $selectedKategori);
        }

        $pertanyaanSaya = $queryPertanyaanSaya->get();

        // mengambiil semua  pertanyaan yang statusnya udh di jawab
        $queryDijawab = Pertanyaan::with(['user', 'jawabans.ustadz'])
            ->where('status', 'dijawab')
            ->latest();

        if ($selectedKategori && $selectedKategori != 'Semua') {
            //saring pertanyaan supaya yang tampil hanya kategori yang dipilih saja.
            $queryDijawab->where('kategori', $selectedKategori);
        }
        //pembagian 5 data /perhalaman , mempertahankan filter tab & kategori di URL saat pindah halaman
        $pertanyaanDijawab = $queryDijawab->paginate(5)->withQueryString();

        return view('tanya-ustadz.index', compact(
            'pertanyaanSaya',
            'pertanyaanDijawab',
            'kategoriList',
            'selectedKategori',
            'tab'
        ));
    }

    /**
     * Santri kirim pertanyaan baru
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kategori' => ['required', 'string', 'max:100'],
            'isi'      => ['required', 'string', 'min:10', 'max:1000'],
            'is_anonim' => ['nullable', 'boolean'],
        ], [
            'kategori.required' => 'Kategori pertanyaan wajib dipilih.',
            'isi.required'      => 'Isi pertanyaan wajib diisi.',
            'isi.min'           => 'Pertanyaan terlalu singkat, minimal 10 karakter.',
            'isi.max'           => 'Pertanyaan terlalu panjang, maksimal 1000 karakter.',
        ]);

        Pertanyaan::create([
            'user_id'   => Auth::id(),
            //input yang sudah lolos validasi.
            'kategori'  => $validated['kategori'],
            'isi'       => $validated['isi'],
            'is_anonim' => $request->boolean('is_anonim'),
            'status'    => 'menunggu',
        ]);

        return redirect()->route('tanya-ustadz.index', ['tab' => 'saya'])
            ->with('success', 'Pertanyaan Anda berhasil dikirim! Ustadz akan segera menjawab.');
    }

    /**
     * Santri mengedit pertanyaannya sendiri (hanya yang belum dijawab)
     */
    public function update(Request $request, $id)
    {
        $pertanyaan = Pertanyaan::findOrFail($id);
        //nge chek yang ngedit adlah pembuatnya sendiri
        if ($pertanyaan->user_id != Auth::id()) {
            return redirect()->back()->with('error', 'Anda tidak berhak mengedit pertanyaan ini.');
        }
        //nge chek pertanyaan udah di jawab apa belum
        if ($pertanyaan->status == 'dijawab') {
            return redirect()->back()->with('error', 'Pertanyaan yang sudah dijawab oleh ustadz tidak dapat diubah lagi.');
        }

        $validated = $request->validate([
            'kategori'  => ['required', 'string', 'max:100'],
            'isi'       => ['required', 'string', 'min:10', 'max:1000'],
            'is_anonim' => ['nullable', 'boolean'],
        ], [
            'kategori.required' => 'Kategori pertanyaan wajib dipilih.',
            'isi.required'      => 'Isi pertanyaan wajib diisi.',
            'isi.min'           => 'Pertanyaan terlalu singkat, minimal 10 karakter.',
            'isi.max'           => 'Pertanyaan terlalu panjang, maksimal 1000 karakter.',
        ]);

        $pertanyaan->update([
            'kategori'  => $validated['kategori'],
            'isi'       => $validated['isi'],
            'is_anonim' => $request->boolean('is_anonim'),
        ]);

        return redirect()->route('tanya-ustadz.index', ['tab' => 'saya'])
            ->with('success', 'Pertanyaan Anda berhasil diperbarui!');
    }

    /**
     * Santri hapus pertanyaannya sendiri (hanya yang belum dijawab)
     */
    public function destroy($id)
    {
        $pertanyaan = Pertanyaan::findOrFail($id);

        if ($pertanyaan->user_id != Auth::id()) {
            return redirect()->back()->with('error', 'Anda tidak berhak menghapus pertanyaan ini.');
        }
        
        if ($pertanyaan->status == 'dijawab') {
            return redirect()->back()->with('error', 'Pertanyaan yang sudah dijawab tidak dapat dihapus.');
        }
        //kalau yanga atas berhasil
        //hapus ke database
        $pertanyaan->delete();

        return redirect()->route('tanya-ustadz.index', ['tab' => 'saya'])
            ->with('success', 'Pertanyaan berhasil dihapus.');
    }

    // ADMIN 

    /**
     * Halaman Kelola Tanya Ustadz & Aspirasi untuk Admin (DataTables)
     */
    public function adminIndex(Request $request)
    {
        // kirim data tabel pertanyaan santri via AJAX (DataTables)
        if ($request->ajax()) {
            $pertanyaans = Pertanyaan::with(['user', 'jawabans.ustadz'])->select('pertanyaans.*');

            return DataTables::of($pertanyaans)
                // nomor urut otomatis
                ->addIndexColumn()
                // kolom nama penanya (atau Anonim)
                ->addColumn('penanya', function ($row) {
                    if ($row->is_anonim) {
                        return '<span class="text-muted fst-italic"><i class="fa-solid fa-user-secret me-1"></i>Anonim</span>';
                    }
                    //mengamankannya pakai e() supaya simbol html tidak dieksekusi (anti XSS)
                    if ($row->user) {
                        return e($row->user->name);
                    }

                    return '-';
                })
                // kolom isi pertanyaan singkat
                ->editColumn('isi', function ($row) {
                    return '<span title="' . e($row->isi) . '">' . e(\Str::limit($row->isi, 70)) . '</span>';
                })
                // kolom badge kategori pertanyaan
                //e() mengamankan teks agar simbol HTML tidak dieksekusi (anti XSS).
                ->addColumn('kategori_badge', function ($row) {
                    return '<span class="kurma-badge">' . e($row->kategori) . '</span>';
                })
                // kolom badge status (Dijawab / Menunggu)
                ->addColumn('status_badge', function ($row) {
                    if ($row->status == 'dijawab') {
                        return '<span class="kurma-badge kurma-badge-success">Dijawab</span>';
                    }
                    return '<span class="kurma-badge kurma-badge-warning">Menunggu</span>';
                })
                // format tanggal & jam kirim
                //Membaca tanggal & jam dari kolom created_at di database menggunakan Carbon
                ->editColumn('created_at', function ($row) {
                    return \Carbon\Carbon::parse($row->created_at)->timezone('Asia/Jakarta')->translatedFormat('d M Y, H:i') . ' WIB';
                })
                // Cek apakah pertanyaan ini sudah punya jawaban di tabel jawabans. Kalau ada, ambil isi jawabannya untuk disimpan ke $jawabanTeks.
                ->addColumn('action', function ($row) {
                    $jawabanTeks = '';
                    if ($row->jawabans->first()) {
                        $jawabanTeks = $row->jawabans->first()->isi;
                    }
                    //kalau tombol nya jawab berarti statusnya menunggu
                    $labelTombol = 'Jawab';
                    if ($row->status == 'dijawab') {
                        $labelTombol = 'Lihat';
                    }
                    //saat admin klik tombol ini, JavaScript tinggal membaca data tersebut 
                    // dan menampilkannya di modal pop-up tanpa perlu request ke server lagi.
                    $btnJawab = '<button type="button" class="btn btn-kurma-primary btn-sm me-1 btn-jawab"
                        data-id="' . $row->id . '"
                        data-isi="' . e($row->isi) . '"
                        data-kategori="' . e($row->kategori) . '"
                        data-status="' . $row->status . '"
                        data-jawaban="' . e($jawabanTeks) . '"
                        title="Jawab / Lihat Jawaban">
                        ' . $labelTombol . '
                    </button>';

                    $btnDelete = '<form action="' . route('admin.pertanyaans.destroy', $row->id) . '" method="POST" style="display:inline-block">
                        ' . csrf_field() . '
                        ' . method_field('DELETE') . '
                        <button type="submit" class="btn btn-outline-danger btn-sm" onclick="return confirm(\'Hapus pertanyaan ini?\')" aria-label="Hapus pertanyaan">
                            <i data-lucide="trash-2"></i>
                        </button>
                    </form>';

                    return $btnJawab . $btnDelete;
                })
                // render kolom HTML
                ->rawColumns(['penanya', 'isi', 'kategori_badge', 'status_badge', 'action'])
                //mengirim semua data tabel sebagai respons JSON ke browser.
                ->make(true);
        }

        $totalPertanyaan = Pertanyaan::count();
        $totalMenunggu   = Pertanyaan::where('status', 'menunggu')->count();
        $totalDijawab    = Pertanyaan::where('status', 'dijawab')->count();
        $ustadzs         = Ustadz::orderBy('nama')->get();

        return view('admin.pertanyaans.index', compact(
            'totalPertanyaan', 'totalMenunggu', 'totalDijawab', 'ustadzs'
        ));
    }

    /**
     * Admin simpan jawaban atas pertanyaan santri
     */
    public function jawab(Request $request, $id)
    {
        $pertanyaan = Pertanyaan::findOrFail($id);

        $validated = $request->validate([
            'ustadz_id' => ['required', 'exists:ustadzs,id'],
            'isi'       => ['required', 'string', 'min:5'],
        ], [
            'ustadz_id.required' => 'Pilih ustadz yang menjawab.',
            'isi.required'       => 'Isi jawaban wajib diisi.',
            'isi.min'            => 'Jawaban terlalu singkat.',
        ]);

        // Hapus jawaban lama jika ada, lalu simpan jawaban baru
        $pertanyaan->jawabans()->delete();

        Jawaban::create([

            'pertanyaan_id' => $pertanyaan->id,
            'ustadz_id'     => $validated['ustadz_id'],
            'isi'           => $validated['isi'],
        ]);

        return redirect()->route('admin.pertanyaans.index')
            ->with('success', 'Jawaban berhasil disimpan dan pertanyaan telah ditandai "Dijawab".');
    }

    /**
     * Admin hapus pertanyaan
     */
    public function adminDestroy($id)
    {
        Pertanyaan::findOrFail($id)->delete();

        return redirect()->route('admin.pertanyaans.index')
            ->with('success', 'Pertanyaan berhasil dihapus.');
    }
}

