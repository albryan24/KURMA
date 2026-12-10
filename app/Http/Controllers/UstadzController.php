<?php

namespace App\Http\Controllers;

use App\Models\Ustadz;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;

class UstadzController extends Controller
{
    // daftar ustadz untuk admin (DataTables)
    public function index(Request $request)
    {
        // kirim data tabel ustadz via AJAX (DataTables)
        if ($request->ajax()) {
            $ustadzs = Ustadz::withCount('jadwals')->select('ustadzs.*');

            return DataTables::of($ustadzs)
                // nomor urut otomatis
                ->addIndexColumn()
                // kolom foto atau inisial nama ustadz
                ->addColumn('foto_tampil', function ($row) {
                    if ($row->foto) {
                        return '<img src="' . asset($row->foto) . '" class="rounded-circle object-fit-cover" style="width: 42px; height: 42px;">';
                    }

                    return '<div class="rounded-circle bg-success-subtle text-success d-flex align-items-center justify-content-center fw-bold" style="width: 42px; height: 42px;">'
                        . strtoupper(substr($row->nama, 0, 1)) . '</div>';
                })
                // kolom bio singkat
                ->editColumn('bio', function ($row) {
                    if ($row->bio) {
                        return e(\Str::limit($row->bio, 80));
                    }

                    return '<span class="text-muted fst-italic">Belum ada bio</span>';
                })
                // kolom badge jumlah jadwal ustadz
                ->addColumn('jumlah_jadwal', function ($row) {
                    return '<span class="kurma-badge kurma-badge-success">' . $row->jadwals_count . ' jadwal</span>';
                })
                // kolom tombol edit & hapus
                ->addColumn('action', function ($row) {
                    $btnEdit = '<a href="' . route('admin.ustadzs.edit', $row->id) . '" class="btn btn-inst-outline btn-sm me-1">
                        <i data-lucide="pencil"></i> Edit
                    </a>';

                    $btnDelete = '<form action="' . route('admin.ustadzs.destroy', $row->id) . '" method="POST" style="display:inline-block">
                        ' . csrf_field() . '
                        ' . method_field('DELETE') . '
                        <button type="submit" class="btn btn-outline-danger btn-sm" onclick="return confirm(\'Hapus data ustadz ini?\')">
                            <i data-lucide="trash-2"></i> Hapus
                        </button>
                    </form>';

                    return $btnEdit . $btnDelete;
                })
                // render kolom HTML
                ->rawColumns(['foto_tampil', 'bio', 'jumlah_jadwal', 'action'])
                ->make(true);
        }

        $totalUstadz = Ustadz::count();

        return view('admin.ustadzs.index', compact('totalUstadz'));
    }

    // form tambah ustadz
    public function create()
    {
        return view('admin.ustadzs.create');
    }

    // simpan data ustadz baru
    public function store(Request $request)
    {
        $validated = $this->validateUstadz($request);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $this->simpanFoto($request);
        }

        Ustadz::create($validated);

        return redirect()->route('admin.ustadzs.index')->with('success', 'Data ustadz berhasil ditambahkan!');
    }

    // form edit ustadz
    public function edit($id)
    {
        $ustadz = Ustadz::findOrFail($id);

        return view('admin.ustadzs.edit', compact('ustadz'));
    }

    // simpan perubahan data ustadz
    public function update(Request $request, $id)
    {
        $ustadz = Ustadz::findOrFail($id);
        $validated = $this->validateUstadz($request);

        $fotoLama = $ustadz->foto;
        if ($request->hasFile('foto')) {
            $validated['foto'] = $this->simpanFoto($request);
        }

        $ustadz->update($validated);
        if ($request->hasFile('foto') && $fotoLama) {
            Storage::disk('public')->delete(str_replace('storage/', '', $fotoLama));
        }

        return redirect()->route('admin.ustadzs.index')->with('success', 'Data ustadz berhasil diperbarui!');
    }

    // hapus data ustadz jika tidak dipakai di tabel lain
    public function destroy($id)
    {
        $ustadz = Ustadz::findOrFail($id);

        $dipakai = $ustadz->jadwals()->exists()
            || $ustadz->notulensis()->exists()
            || $ustadz->jawabans()->exists();

        if ($dipakai) {
            return redirect()->back()->with('error', 'Ustadz ini masih dipakai pada jadwal, notulensi, atau jawaban. Hapus data terkait terlebih dahulu.');
        }

        $this->hapusFoto($ustadz);
        $ustadz->delete();

        return redirect()->route('admin.ustadzs.index')->with('success', 'Data ustadz berhasil dihapus.');
    }

    // validasi input data ustadz
    private function validateUstadz(Request $request)
    {
        return $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'bio' => ['nullable', 'string', 'max:1000'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'nama.required' => 'Nama ustadz wajib diisi.',
            'foto.image' => 'Foto harus berupa gambar.',
            'foto.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'foto.max' => 'Ukuran foto maksimal 2 MB.',
        ]);
    }

    // simpan file foto ustadz ke storage public
    private function simpanFoto(Request $request)
    {
        $path = $request->file('foto')->store('ustadz', 'public');

        return 'storage/' . $path;
    }

    // hapus file foto ustadz dari storage
    private function hapusFoto(Ustadz $ustadz)
    {
        if (! $ustadz->foto) {
            return;
        }

        $oldPath = str_replace('storage/', '', $ustadz->foto);
        Storage::disk('public')->delete($oldPath);
    }
}
