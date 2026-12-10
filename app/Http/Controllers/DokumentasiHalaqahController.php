<?php

namespace App\Http\Controllers;

use App\Models\DokumentasiHalaqah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;

class DokumentasiHalaqahController extends Controller
{
    // halaman daftar dokumentasi halaqah
    public function index(Request $request)
    {
        // kirim data tabel dokumentasi via AJAX (DataTables)
        if ($request->ajax()) {
            $dokumentasis = DokumentasiHalaqah::latest();

            return DataTables::of($dokumentasis)
                // nomor urut otomatis
                ->addIndexColumn()
                // kolom preview gambar
                ->addColumn('foto_tampil', function ($row) {
                    return '<img src="' . asset('storage/' . $row->foto_path) . '" alt="' . e($row->judul) . '" class="rounded-3 object-fit-cover" style="width:110px;height:70px;">';
                })
                // format tanggal upload
                ->editColumn('created_at', function ($row) {
                    return $row->created_at->translatedFormat('d M Y');
                })
                // kolom tombol edit & hapus
                ->addColumn('action', function ($row) {
                    $btnEdit = '<a href="' . route('admin.dokumentasi-halaqah.edit', $row->id) . '" class="btn btn-outline-secondary btn-sm">Edit</a>';
                    $btnDelete = '<form action="' . route('admin.dokumentasi-halaqah.destroy', $row->id) . '" method="POST" class="d-inline" onsubmit="return confirm(\'Hapus dokumentasi ini?\')">'
                        . csrf_field() . method_field('DELETE')
                        . '<button class="btn btn-outline-danger btn-sm">Hapus</button></form>';

                    return $btnEdit . ' ' . $btnDelete;
                })
                // render kolom HTML
                ->rawColumns(['foto_tampil', 'action'])
                ->make(true);
        }

        return view('admin.dokumentasi-halaqah.index');
    }

    // form tambah dokumentasi
    public function create()
    {
        return view('admin.dokumentasi-halaqah.create');
    }

    // simpan dokumentasi baru dan upload foto
    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:150'],
            'foto' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'judul.required' => 'Judul dokumentasi wajib diisi.',
            'foto.required' => 'Pilih foto dokumentasi terlebih dahulu.',
            'foto.image' => 'File harus berupa gambar.',
            'foto.mimes' => 'Foto harus berformat JPG, PNG, atau WEBP.',
            'foto.max' => 'Ukuran foto maksimal 5 MB.',
        ]);

        $validated['foto_path'] = $request->file('foto')->store('dokumentasi-halaqah', 'public');
        DokumentasiHalaqah::create($validated);

        return redirect()->route('admin.dokumentasi-halaqah.index')->with('success', 'Dokumentasi Halaqah berhasil ditambahkan.');
    }

    // form edit dokumentasi
    public function edit(DokumentasiHalaqah $dokumentasi_halaqah)
    {
        return view('admin.dokumentasi-halaqah.edit', ['dokumentasi' => $dokumentasi_halaqah]);
    }

    // simpan perubahan dokumentasi dan ganti foto jika ada
    public function update(Request $request, DokumentasiHalaqah $dokumentasi_halaqah)
    {
        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:150'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'judul.required' => 'Judul dokumentasi wajib diisi.',
            'foto.image' => 'File harus berupa gambar.',
            'foto.mimes' => 'Foto harus berformat JPG, PNG, atau WEBP.',
            'foto.max' => 'Ukuran foto maksimal 5 MB.',
        ]);

        if ($request->hasFile('foto')) {
            Storage::disk('public')->delete($dokumentasi_halaqah->foto_path);
            $validated['foto_path'] = $request->file('foto')->store('dokumentasi-halaqah', 'public');
        }

        $dokumentasi_halaqah->update($validated);

        return redirect()->route('admin.dokumentasi-halaqah.index')->with('success', 'Dokumentasi Halaqah berhasil diperbarui.');
    }

    // hapus dokumentasi beserta file fotonya
    public function destroy(DokumentasiHalaqah $dokumentasi_halaqah)
    {
        Storage::disk('public')->delete($dokumentasi_halaqah->foto_path);
        $dokumentasi_halaqah->delete();

        return redirect()->route('admin.dokumentasi-halaqah.index')->with('success', 'Dokumentasi Halaqah berhasil dihapus.');
    }
}
