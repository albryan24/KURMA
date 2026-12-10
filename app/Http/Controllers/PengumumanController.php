<?php

namespace App\Http\Controllers;

use App\Models\Pengumuman;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class PengumumanController extends Controller
{
    // Menampilkan daftar pengumuman untuk admin.
    public function index(Request $request)
    {
        // kirim data tabel pengumuman via AJAX (DataTables)
        if ($request->ajax()) {
            $pengumumans = Pengumuman::select('pengumumans.*')
                ->orderByDesc('tanggal')
                ->orderByDesc('id');

            return DataTables::of($pengumumans)
                // nomor urut otomatis
                ->addIndexColumn()
                // batasi panjang teks isi pengumuman
                ->editColumn('isi', function ($row) {
                    return e(\Illuminate\Support\Str::limit($row->isi, 100));
                })
                // format tanggal pengumuman
                ->editColumn('tanggal', function ($row) {
                    return \Carbon\Carbon::parse($row->tanggal)->translatedFormat('d M Y');
                })
                // kolom tombol edit & hapus
                ->addColumn('action', function ($row) {
                    $edit = '<a href="' . route('admin.pengumumans.edit', $row->id) . '" class="btn btn-outline-secondary btn-sm">Edit</a>';
                    $delete = '<form action="' . route('admin.pengumumans.destroy', $row->id) . '" method="POST" class="d-inline" onsubmit="return confirm(\'Hapus pengumuman ini?\')">'
                        . csrf_field() . method_field('DELETE')
                        . '<button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button></form>';

                    return $edit . ' ' . $delete;
                })
                // render kolom HTML
                ->rawColumns(['action'])
                ->make(true);
        }

        return view('admin.pengumumans.index');
    }

    // form tambah pengumuman
    public function create()
    {
        return view('admin.pengumumans.create');
    }

    // Menyimpan pengumuman baru setelah validasi.
    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'isi' => ['required', 'string'],
            'tanggal' => ['required', 'date'],
        ], [
            'judul.required' => 'Judul pengumuman wajib diisi.',
            'judul.max' => 'Judul pengumuman maksimal 255 karakter.',
            'isi.required' => 'Isi pengumuman wajib diisi.',
            'tanggal.required' => 'Tanggal pengumuman wajib diisi.',
            'tanggal.date' => 'Tanggal pengumuman tidak valid.',
        ]);

        Pengumuman::create($validated);

        return redirect()->route('admin.pengumumans.index')->with('success', 'Pengumuman berhasil ditambahkan.');
    }

    // form edit pengumuman
    public function edit(Pengumuman $pengumuman)
    {
        return view('admin.pengumumans.edit', compact('pengumuman'));
    }

    // simpan perubahan pengumuman
    public function update(Request $request, Pengumuman $pengumuman)
    {
        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'isi' => ['required', 'string'],
            'tanggal' => ['required', 'date'],
        ], [
            'judul.required' => 'Judul pengumuman wajib diisi.',
            'judul.max' => 'Judul pengumuman maksimal 255 karakter.',
            'isi.required' => 'Isi pengumuman wajib diisi.',
            'tanggal.required' => 'Tanggal pengumuman wajib diisi.',
            'tanggal.date' => 'Tanggal pengumuman tidak valid.',
        ]);

        $pengumuman->update($validated);

        return redirect()->route('admin.pengumumans.index')->with('success', 'Pengumuman berhasil diperbarui.');
    }

    // hapus pengumuman
    public function destroy(Pengumuman $pengumuman)
    {
        $pengumuman->delete();

        return redirect()->route('admin.pengumumans.index')->with('success', 'Pengumuman berhasil dihapus.');
    }
}
