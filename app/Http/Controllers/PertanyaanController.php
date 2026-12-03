<?php

namespace App\Http\Controllers;

use App\Models\Jawaban;
use App\Models\Pertanyaan;
use App\Models\Ustadz;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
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
            ->where('user_id', $user->id)
            ->latest();

        if ($selectedKategori && $selectedKategori !== 'Semua') {
            $queryPertanyaanSaya->where('kategori', $selectedKategori);
        }

        $pertanyaanSaya = $queryPertanyaanSaya->get();

        // Semua pertanyaan yang sudah dijawab (publik)
        $queryDijawab = Pertanyaan::with(['user', 'jawabans.ustadz'])
            ->where('status', 'dijawab')
            ->latest();

        if ($selectedKategori && $selectedKategori !== 'Semua') {
            $queryDijawab->where('kategori', $selectedKategori);
        }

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

        if ($pertanyaan->user_id !== Auth::id()) {
            return redirect()->back()->with('error', 'Anda tidak berhak mengedit pertanyaan ini.');
        }

        if ($pertanyaan->status === 'dijawab') {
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

        if ($pertanyaan->user_id !== Auth::id()) {
            return redirect()->back()->with('error', 'Anda tidak berhak menghapus pertanyaan ini.');
        }

        if ($pertanyaan->status === 'dijawab') {
            return redirect()->back()->with('error', 'Pertanyaan yang sudah dijawab tidak dapat dihapus.');
        }

        $pertanyaan->delete();

        return redirect()->route('tanya-ustadz.index', ['tab' => 'saya'])
            ->with('success', 'Pertanyaan berhasil dihapus.');
    }

    // =================== ADMIN ===================

    /**
     * Halaman Kelola Tanya Ustadz & Aspirasi untuk Admin (DataTables)
     */
    public function adminIndex(Request $request)
    {
        if ($request->ajax()) {
            $pertanyaans = Pertanyaan::with(['user', 'jawabans.ustadz'])->select('pertanyaans.*');

            return DataTables::of($pertanyaans)
                ->addIndexColumn()
                ->addColumn('penanya', function ($row) {
                    if ($row->is_anonim) {
                        return '<span class="text-muted fst-italic"><i class="fa-solid fa-user-secret me-1"></i>Anonim</span>';
                    }
                    return e($row->user ? $row->user->name : '-');
                })
                ->editColumn('isi', function ($row) {
                    return '<span title="' . e($row->isi) . '">' . e(\Str::limit($row->isi, 70)) . '</span>';
                })
                ->addColumn('kategori_badge', function ($row) {
                    return '<span class="badge" style="background:#f1f5f9;color:#475569;border:1px solid #e2e8f0;font-weight:500;font-size:0.75rem;">' . e($row->kategori) . '</span>';
                })
                ->addColumn('status_badge', function ($row) {
                    if ($row->status === 'dijawab') {
                        return '<span class="badge rounded-pill" style="background:#f0fdf4;color:#166534;border:1px solid #bbf7d0;font-weight:600;font-size:0.72rem;"><i class="fa-solid fa-check me-1"></i>Dijawab</span>';
                    }
                    return '<span class="badge rounded-pill" style="background:#fffbeb;color:#92400e;border:1px solid #fde68a;font-weight:600;font-size:0.72rem;"><i class="fa-solid fa-clock me-1"></i>Menunggu</span>';
                })
                ->editColumn('created_at', function ($row) {
                    return \Carbon\Carbon::parse($row->created_at)->timezone('Asia/Jakarta')->translatedFormat('d M Y, H:i') . ' WIB';
                })
                ->addColumn('action', function ($row) {
                    $btnJawab = '<button type="button" class="btn btn-kurma btn-sm me-1 rounded-2 btn-jawab"
                        data-id="' . $row->id . '"
                        data-isi="' . e($row->isi) . '"
                        data-kategori="' . e($row->kategori) . '"
                        data-status="' . $row->status . '"
                        data-jawaban="' . e($row->jawabans->first()?->isi ?? '') . '"
                        title="Jawab / Lihat Jawaban">
                        <i class="fa-solid fa-' . ($row->status === 'dijawab' ? 'eye' : 'pen-to-square') . '"></i>
                        ' . ($row->status === 'dijawab' ? 'Lihat' : 'Jawab') . '
                    </button>';

                    $btnDelete = '<form action="' . route('admin.pertanyaans.destroy', $row->id) . '" method="POST" style="display:inline-block">
                        ' . csrf_field() . '
                        ' . method_field('DELETE') . '
                        <button type="submit" class="btn btn-outline-danger btn-sm" style="border-radius: 6px;" onclick="return confirm(\'Hapus pertanyaan ini?\')">
                            <i class="fa-solid fa-trash"></i>
                        </button>
                    </form>';

                    return $btnJawab . $btnDelete;
                })
                ->rawColumns(['penanya', 'isi', 'kategori_badge', 'status_badge', 'action'])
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

        // Simpan jawaban dan perubahan status pertanyaan dalam satu transaksi.
        DB::beginTransaction();
        try {
            $pertanyaan->jawabans()->delete();

            Jawaban::create([
                'pertanyaan_id' => $pertanyaan->id,
                'ustadz_id'     => $validated['ustadz_id'],
                'isi'           => $validated['isi'],
            ]);

            DB::commit();
        } catch (\Throwable $error) {
            DB::rollBack();

            return redirect()->back()->with('error', 'Jawaban gagal disimpan. Silakan coba lagi.');
        }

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

