<?php

namespace App\Http\Controllers;

use App\Models\Jadwal;
use App\Models\Notulensi;
use App\Models\Ustadz;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;

class NotulensiController extends Controller
{
    /**
     * Tampilan Notulensi Kajian untuk Siswa / Santri 
     */
    public function index(Request $request)
    {
        $kategoriList = ['Semua', 'Tafsir', 'Fiqih', 'Akhlak & Adab', 'Akidah', 'Muamalah', 'Sirah Nabawiyah'];
        $selectedKategori = $request->query('kategori', 'Semua');
        $search = $request->query('search');

        // Query notulensi
        $query = Notulensi::with('ustadz')->latest('tanggal');

        if ($selectedKategori && $selectedKategori !== 'Semua') {
            $query->where('kategori', $selectedKategori);
        }

        if ($search) {
            $ustadzIds = Ustadz::where('nama', 'like', '%' . $search . '%')->pluck('id');

            $query->where(function ($q) use ($search, $ustadzIds) {
                $q->where('judul', 'like', '%' . $search . '%')
                  ->orWhere('ringkasan', 'like', '%' . $search . '%')
                  ->orWhereIn('ustadz_id', $ustadzIds);
            });
        }

        $notulensis = $query->paginate(6)->withQueryString();

        // Notulensi yang sedang aktif dibuka di sisi kanan
        $selectedId = $request->query('detail');
        if ($selectedId) {
            $activeNotulensi = Notulensi::with('ustadz')->find($selectedId);
        } else {
            $activeNotulensi = $notulensis->first();
        }

        return view('notulensi.index', compact('notulensis', 'activeNotulensi', 'kategoriList', 'selectedKategori', 'search'));
    }

    /**
     * Tampilan Kelola Notulensi untuk Admin 
     */
    public function adminIndex(Request $request)
    {
        if ($request->ajax()) {
            $notulensis = Notulensi::with('ustadz')->select('notulensis.*');

            return DataTables::of($notulensis)
                ->addIndexColumn()
                ->addColumn('ustadz_nama', function ($row) {
                    return $row->ustadz ? $row->ustadz->nama : '-';
                })
                ->editColumn('tanggal', function ($row) {
                    return \Carbon\Carbon::parse($row->tanggal)->translatedFormat('d M Y');
                })
                ->addColumn('kategori_badge', function ($row) {
                    return '<span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 rounded-pill">' . e($row->kategori) . '</span>';
                })
                ->addColumn('file_badge', function ($row) {
                    if ($row->file_path) {
                        return '<a href="' . asset($row->file_path) . '" target="_blank" class="badge bg-danger text-white text-decoration-none px-2 py-1 rounded-pill">
                            <i class="fa-solid fa-file-pdf me-1"></i> PDF
                        </a>';
                    }
                    return '<span class="badge bg-secondary-subtle text-secondary px-2 py-1 rounded-pill">Tidak Ada</span>';
                })
                ->addColumn('action', function ($row) {
                    $btnDetail = '<a href="' . route('notulensi.index', ['detail' => $row->id]) . '" target="_blank" class="btn btn-inst-outline btn-sm me-1" title="Lihat Tampilan Santri" style="padding: 4px 8px;">
                        <i class="fa-solid fa-eye"></i>
                    </a>';

                    $btnEdit = '<a href="' . route('admin.notulensis.edit', $row->id) . '" class="btn btn-inst-outline btn-sm me-1" title="Edit" style="padding: 4px 8px;">
                        <i class="fa-solid fa-pencil"></i>
                    </a>';

                    $btnDelete = '<form action="' . route('admin.notulensis.destroy', $row->id) . '" method="POST" style="display:inline-block">
                        ' . csrf_field() . '
                        ' . method_field('DELETE') . '
                        <button type="submit" class="btn btn-outline-danger btn-sm" style="padding: 4px 8px; border-radius: 6px;" onclick="return confirm(\'Apakah Anda yakin ingin menghapus notulensi ini?\')" title="Hapus">
                            <i class="fa-solid fa-trash"></i>
                        </button>
                    </form>';

                    return $btnDetail . $btnEdit . $btnDelete;
                })
                ->rawColumns(['kategori_badge', 'file_badge', 'action'])
                ->make(true);
        }

        $totalNotulensi = Notulensi::count();
        $totalUstadz = Ustadz::count();
        $totalPdf = Notulensi::whereNotNull('file_path')->count();

        return view('admin.notulensis.index', compact('totalNotulensi', 'totalUstadz', 'totalPdf'));
    }

    /**
     * Form Tambah Notulensi Baru (Admin)
     */
    public function create()
    {
        $ustadzs = Ustadz::orderBy('nama')->get();
        $jadwals = Jadwal::orderByDesc('tanggal')->get(['id', 'tanggal', 'tema']);
        $kategoriList = ['Tafsir', 'Fiqih', 'Akhlak & Adab', 'Akidah', 'Muamalah', 'Sirah Nabawiyah'];

        return view('admin.notulensis.create', compact('ustadzs', 'jadwals', 'kategoriList'));
    }

    /**
     * Simpan Notulensi Baru (Admin)
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'ustadz_id' => ['required', 'exists:ustadzs,id'],
            'jadwal_id' => ['nullable', 'exists:jadwals,id'],
            'kategori' => ['required', 'string', 'max:100'],
            'tanggal' => ['required', 'date'],
            'ringkasan' => ['required', 'string'],
            'poin_penting' => ['nullable', 'string'],
            'file_pdf' => ['nullable', 'file', 'mimes:pdf', 'max:10240'], // Max 10MB
        ], [
            'judul.required' => 'Judul kajian wajib diisi.',
            'ustadz_id.required' => 'Pilih ustadz pemateri.',
            'kategori.required' => 'Kategori kajian wajib dipilih.',
            'tanggal.required' => 'Tanggal kajian wajib diisi.',
            'ringkasan.required' => 'Ringkasan materi kajian wajib diisi.',
            'file_pdf.mimes' => 'File lampiran harus berformat PDF.',
            'file_pdf.max' => 'Ukuran file PDF maksimal 10MB.',
        ]);

        // Upload file PDF jika ada (mengikuti style BookController gramedia-mini)
        if ($request->hasFile('file_pdf')) {
            $file = $request->file('file_pdf');
            $fileName = time() . '_' . preg_replace('/[^A-Za-z0-9_\-\.]/', '_', $file->getClientOriginalName());
            Storage::disk('public')->putFileAs('notulensi', $file, $fileName);
            $validated['file_path'] = 'storage/notulensi/' . $fileName;
        }

        Notulensi::create($validated);

        return redirect()->route('admin.notulensis.index')->with('success', 'Notulensi materi kajian berhasil diterbitkan!');
    }

    /**
     * Form Edit Notulensi (Admin)
     */
    public function edit($id)
    {
        $notulensi = Notulensi::findOrFail($id);
        $ustadzs = Ustadz::orderBy('nama', 'asc')->get();
        $jadwals = Jadwal::orderByDesc('tanggal')->get(['id', 'tanggal', 'tema']);
        $kategoriList = ['Tafsir', 'Fiqih', 'Akhlak & Adab', 'Akidah', 'Muamalah', 'Sirah Nabawiyah'];

        return view('admin.notulensis.edit', compact('notulensi', 'ustadzs', 'jadwals', 'kategoriList'));
    }

    /**
     * Perbarui Notulensi (Admin)
     */
    public function update(Request $request, $id)
    {
        $notulensi = Notulensi::findOrFail($id);

        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'ustadz_id' => ['required', 'exists:ustadzs,id'],
            'jadwal_id' => ['nullable', 'exists:jadwals,id'],
            'kategori' => ['required', 'string', 'max:100'],
            'tanggal' => ['required', 'date'],
            'ringkasan' => ['required', 'string'],
            'poin_penting' => ['nullable', 'string'],
            'file_pdf' => ['nullable', 'file', 'mimes:pdf', 'max:10240'],
        ], [
            'judul.required' => 'Judul kajian wajib diisi.',
            'ustadz_id.required' => 'Pilih ustadz pemateri.',
            'kategori.required' => 'Kategori kajian wajib dipilih.',
            'tanggal.required' => 'Tanggal kajian wajib diisi.',
            'ringkasan.required' => 'Ringkasan materi kajian wajib diisi.',
            'file_pdf.mimes' => 'File lampiran harus berformat PDF.',
            'file_pdf.max' => 'Ukuran file PDF maksimal 10MB.',
        ]);

        // Jika upload PDF baru, hapus file lama (mengikuti BookController gramedia-mini)
        if ($request->hasFile('file_pdf')) {
            if ($notulensi->file_path) {
                $oldPath = preg_replace('#^(/)?storage/#', '', $notulensi->file_path);
                if (Storage::disk('public')->exists($oldPath)) {
                    Storage::disk('public')->delete($oldPath);
                }
            }

            $file = $request->file('file_pdf');
            $fileName = time() . '_' . preg_replace('/[^A-Za-z0-9_\-\.]/', '_', $file->getClientOriginalName());
            Storage::disk('public')->putFileAs('notulensi', $file, $fileName);
            $validated['file_path'] = 'storage/notulensi/' . $fileName;
        }

        $notulensi->update($validated);

        return redirect()->route('admin.notulensis.index')->with('success', 'Data notulensi kajian berhasil diperbarui!');
    }

    /**
     * Hapus Notulensi (Admin)
     */
    public function destroy($id)
    {
        $notulensi = Notulensi::findOrFail($id);

        if ($notulensi->file_path) {
            $oldPath = preg_replace('#^(/)?storage/#', '', $notulensi->file_path);
            if (Storage::disk('public')->exists($oldPath)) {
                Storage::disk('public')->delete($oldPath);
            }
        }

        $notulensi->delete();

        return redirect()->route('admin.notulensis.index')->with('success', 'Notulensi materi kajian berhasil dihapus.');
    }
}

