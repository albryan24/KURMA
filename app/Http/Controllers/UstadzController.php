<?php

namespace App\Http\Controllers;

use App\Models\Ustadz;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;

class UstadzController extends Controller
{
    /**
     * Daftar ustadz untuk admin (DataTables server-side).
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $ustadzs = Ustadz::withCount('jadwals')->select('ustadzs.*');

            return DataTables::of($ustadzs)
                ->addIndexColumn()
                ->addColumn('foto_tampil', function ($row) {
                    if ($row->foto) {
                        return '<img src="' . asset($row->foto) . '" class="rounded-circle object-fit-cover" style="width: 42px; height: 42px;">';
                    }

                    return '<div class="rounded-circle bg-success-subtle text-success d-flex align-items-center justify-content-center fw-bold" style="width: 42px; height: 42px;">'
                        . strtoupper(substr($row->nama, 0, 1)) . '</div>';
                })
                ->editColumn('bio', function ($row) {
                    return $row->bio ? e(\Str::limit($row->bio, 80)) : '<span class="text-muted fst-italic">Belum ada bio</span>';
                })
                ->addColumn('jumlah_jadwal', function ($row) {
                    return '<span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 rounded-pill">' . $row->jadwals_count . ' jadwal</span>';
                })
                ->addColumn('action', function ($row) {
                    $btnEdit = '<a href="' . route('admin.ustadzs.edit', $row->id) . '" class="btn btn-inst-outline btn-sm me-1">
                        <i class="fa-solid fa-pen-to-square"></i> Edit
                    </a>';

                    $btnDelete = '<form action="' . route('admin.ustadzs.destroy', $row->id) . '" method="POST" style="display:inline-block">
                        ' . csrf_field() . '
                        ' . method_field('DELETE') . '
                        <button type="submit" class="btn btn-outline-danger btn-sm" style="border-radius: 6px;" onclick="return confirm(\'Hapus data ustadz ini?\')">
                            <i class="fa-solid fa-trash"></i> Hapus
                        </button>
                    </form>';

                    return $btnEdit . $btnDelete;
                })
                ->rawColumns(['foto_tampil', 'bio', 'jumlah_jadwal', 'action'])
                ->make(true);
        }

        $totalUstadz = Ustadz::count();

        return view('admin.ustadzs.index', compact('totalUstadz'));
    }

    public function create()
    {
        return view('admin.ustadzs.create');
    }

    public function store(Request $request)
    {
        $validated = $this->validateUstadz($request);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $this->simpanFoto($request);
        }

        Ustadz::create($validated);

        return redirect()->route('admin.ustadzs.index')->with('success', 'Data ustadz berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $ustadz = Ustadz::findOrFail($id);

        return view('admin.ustadzs.edit', compact('ustadz'));
    }

    public function update(Request $request, $id)
    {
        $ustadz = Ustadz::findOrFail($id);
        $validated = $this->validateUstadz($request);

        if ($request->hasFile('foto')) {
            $this->hapusFoto($ustadz);
            $validated['foto'] = $this->simpanFoto($request);
        }

        $ustadz->update($validated);

        return redirect()->route('admin.ustadzs.index')->with('success', 'Data ustadz berhasil diperbarui!');
    }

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

    private function validateUstadz(Request $request): array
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

    private function simpanFoto(Request $request): string
    {
        $file = $request->file('foto');
        $fileName = time() . '_' . preg_replace('/[^A-Za-z0-9_\-\.]/', '_', $file->getClientOriginalName());
        Storage::disk('public')->putFileAs('ustadz', $file, $fileName);

        return 'storage/ustadz/' . $fileName;
    }

    private function hapusFoto(Ustadz $ustadz): void
    {
        if (! $ustadz->foto) {
            return;
        }

        $oldPath = preg_replace('#^(/)?storage/#', '', $ustadz->foto);
        if (Storage::disk('public')->exists($oldPath)) {
            Storage::disk('public')->delete($oldPath);
        }
    }
}
