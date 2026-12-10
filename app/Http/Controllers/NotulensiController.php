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
    // halaman notulensi buat siswa
    public function index(Request $request)
    {
        $kategoriList = ['Semua', 'Tafsir', 'Fiqih', 'Akhlak & Adab', 'Akidah', 'Muamalah', 'Sirah Nabawiyah'];
        $selectedKategori = $request->query('kategori', 'Semua');
        $search = $request->query('search');

        // query notulensi
        $query = Notulensi::with('ustadz')->latest('tanggal');

        if ($selectedKategori && $selectedKategori != 'Semua') {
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

        // notulensi yang lagi dibuka
        $selectedId = $request->query('detail');
        if ($selectedId) {
            $activeNotulensi = Notulensi::with('ustadz')->find($selectedId);
        } else {
            $activeNotulensi = $notulensis->first();
        }

        return view('notulensi.index', compact('notulensis', 'activeNotulensi', 'kategoriList', 'selectedKategori', 'search'));
    }

    // kelola notulensi (admin)
    public function adminIndex(Request $request)
    {
        // kirim data tabel notulensi via AJAX (DataTables)
        if ($request->ajax()) {
            $notulensis = Notulensi::with('ustadz')->select('notulensis.*');

            return DataTables::of($notulensis)
                // nomor urut otomatis
                ->addIndexColumn()
                // kolom nama ustadz pemateri
                ->addColumn('ustadz_nama', function ($row) {
                    if ($row->ustadz) {
                        return $row->ustadz->nama;
                    }

                    return '-';
                })
                // format tanggal kajian
                ->editColumn('tanggal', function ($row) {
                    return \Carbon\Carbon::parse($row->tanggal)->translatedFormat('d M Y');
                })
                // kolom badge kategori materi
                ->addColumn('kategori_badge', function ($row) {
                    return '<span class="kurma-badge kurma-badge-success">' . e($row->kategori) . '</span>';
                })
                // kolom link file PDF jika ada
                ->addColumn('file_badge', function ($row) {
                    if ($row->file_path) {
                        return '<a href="' . asset($row->file_path) . '" target="_blank" class="kurma-badge kurma-badge-danger text-decoration-none">PDF</a>';
                    }
                    return '<span class="kurma-badge">Tidak Ada</span>';
                })
                // kolom tombol lihat, edit & hapus
                ->addColumn('action', function ($row) {
                    $btnDetail = '<a href="' . route('notulensi.index', ['detail' => $row->id]) . '" target="_blank" class="btn btn-inst-outline btn-sm me-1" title="Lihat Tampilan Santri" aria-label="Lihat Tampilan Santri">
                        <i data-lucide="eye"></i>
                    </a>';

                    $btnEdit = '<a href="' . route('admin.notulensis.edit', $row->id) . '" class="btn btn-inst-outline btn-sm me-1" title="Edit" aria-label="Edit">
                        <i data-lucide="pencil"></i>
                    </a>';

                    $btnDelete = '<form action="' . route('admin.notulensis.destroy', $row->id) . '" method="POST" style="display:inline-block">
                        ' . csrf_field() . '
                        ' . method_field('DELETE') . '
                        <button type="submit" class="btn btn-outline-danger btn-sm" onclick="return confirm(\'Apakah Anda yakin ingin menghapus notulensi ini?\')" title="Hapus" aria-label="Hapus">
                            <i data-lucide="trash-2"></i>
                        </button>
                    </form>';

                    return $btnDetail . $btnEdit . $btnDelete;
                })
                // render kolom HTML
                ->rawColumns(['kategori_badge', 'file_badge', 'action'])
                ->make(true);
        }

        $totalNotulensi = Notulensi::count();
        $totalUstadz = Ustadz::count();
        $totalPdf = Notulensi::whereNotNull('file_path')->count();

        return view('admin.notulensis.index', compact('totalNotulensi', 'totalUstadz', 'totalPdf'));
    }

    // form tambah notulensi
    public function create()
    {
        $ustadzs = Ustadz::orderBy('nama')->get();
        $jadwals = Jadwal::orderByDesc('tanggal')->get(['id', 'tanggal', 'tema']);
        $kategoriList = ['Tafsir', 'Fiqih', 'Akhlak & Adab', 'Akidah', 'Muamalah', 'Sirah Nabawiyah'];

        return view('admin.notulensis.create', compact('ustadzs', 'jadwals', 'kategoriList'));
    }

    // simpan notulensi baru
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
            'file_pdf' => ['nullable', 'file', 'mimes:pdf', 'max:10240'], // maks 10MB
        ], [
            'judul.required' => 'Judul kajian wajib diisi.',
            'ustadz_id.required' => 'Pilih ustadz pemateri.',
            'kategori.required' => 'Kategori kajian wajib dipilih.',
            'tanggal.required' => 'Tanggal kajian wajib diisi.',
            'ringkasan.required' => 'Ringkasan materi kajian wajib diisi.',
            'file_pdf.mimes' => 'File lampiran harus berformat PDF.',
            'file_pdf.max' => 'Ukuran file PDF maksimal 10MB.',
        ]);

        // upload pdf kalau ada
        if ($request->hasFile('file_pdf')) {
            $path = $request->file('file_pdf')->store('notulensi', 'public');
            $validated['file_path'] = 'storage/' . $path;
        }

        Notulensi::create($validated);

        return redirect()->route('admin.notulensis.index')->with('success', 'Notulensi materi kajian berhasil diterbitkan!');
    }

    // form edit notulensi
    public function edit($id)
    {
        $notulensi = Notulensi::findOrFail($id);
        $ustadzs = Ustadz::orderBy('nama', 'asc')->get();
        $jadwals = Jadwal::orderByDesc('tanggal')->get(['id', 'tanggal', 'tema']);
        $kategoriList = ['Tafsir', 'Fiqih', 'Akhlak & Adab', 'Akidah', 'Muamalah', 'Sirah Nabawiyah'];

        return view('admin.notulensis.edit', compact('notulensi', 'ustadzs', 'jadwals', 'kategoriList'));
    }

    // simpan perubahan notulensi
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

        // kalau ganti pdf, hapus file lama
        if ($request->hasFile('file_pdf')) {
            if ($notulensi->file_path) {
                $oldPath = str_replace('storage/', '', $notulensi->file_path);
                Storage::disk('public')->delete($oldPath);
            }

            $path = $request->file('file_pdf')->store('notulensi', 'public');
            $validated['file_path'] = 'storage/' . $path;
        }

        $notulensi->update($validated);

        return redirect()->route('admin.notulensis.index')->with('success', 'Data notulensi kajian berhasil diperbarui!');
    }

    // hapus notulensi
    public function destroy($id)
    {
        $notulensi = Notulensi::findOrFail($id);

        if ($notulensi->file_path) {
            $oldPath = str_replace('storage/', '', $notulensi->file_path);
            Storage::disk('public')->delete($oldPath);
        }

        $notulensi->delete();

        return redirect()->route('admin.notulensis.index')->with('success', 'Notulensi materi kajian berhasil dihapus.');
    }
}

