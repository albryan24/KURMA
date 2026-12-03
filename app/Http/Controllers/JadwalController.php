<?php

namespace App\Http\Controllers;

use App\Models\Jadwal;
use App\Models\Guru;
use App\Models\PembagianRuangan;
use App\Models\Ustadz;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class JadwalController extends Controller
{
    /**
     * Menampilkan daftar jadwal pengajian untuk admin.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $jadwals = Jadwal::with('ustadz')->select('jadwals.*');

            return DataTables::of($jadwals)
                ->addIndexColumn()
                ->editColumn('tanggal', function ($row) {
                    return \Carbon\Carbon::parse($row->tanggal)->translatedFormat('d M Y');
                })
                ->addColumn('waktu', function ($row) {
                    return date('H:i', strtotime($row->waktu_mulai)) . ' - ' . date('H:i', strtotime($row->waktu_selesai)) . ' WIB';
                })
                ->addColumn('ustadz_nama', function ($row) {
                    return $row->ustadz ? $row->ustadz->nama : '-';
                })
                ->editColumn('status', function ($row) {
                    if ($row->status === 'akan_datang') {
                        return '<span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-1 rounded-pill">Akan Datang</span>';
                    }
                    return '<span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle px-3 py-1 rounded-pill">Selesai</span>';
                })
                ->addColumn('action', function ($row) {
                    $btnEdit = '<a href="' . route('admin.jadwals.edit', $row->id) . '" class="btn btn-inst-outline btn-sm me-1">
                        <i class="fa-solid fa-pen-to-square"></i> Edit
                    </a>';

                    $btnDelete = '<form action="' . route('admin.jadwals.destroy', $row->id) . '" method="POST" style="display:inline-block">
                        ' . csrf_field() . '
                        ' . method_field('DELETE') . '
                        <button type="submit" class="btn btn-outline-danger btn-sm" style="border-radius: 6px;" onclick="return confirm(\'Apakah Anda yakin ingin menghapus jadwal ini?\')">
                            <i class="fa-solid fa-trash"></i> Hapus
                        </button>
                    </form>';

                    $btnDetail = '<button type="button" class="btn btn-inst-outline btn-sm btn-detail me-1"
                        data-tema="' . e($row->tema) . '"
                        data-ustadz="' . e($row->ustadz ? $row->ustadz->nama : '-') . '"
                        data-tanggal="' . \Carbon\Carbon::parse($row->tanggal)->translatedFormat('l, d F Y') . '"
                        data-waktu="' . date('H:i', strtotime($row->waktu_mulai)) . ' - ' . date('H:i', strtotime($row->waktu_selesai)) . ' WIB"
                        data-tempat="' . e($row->tempat) . '"
                        data-status="' . ($row->status === 'akan_datang' ? 'Akan Datang' : 'Selesai') . '">
                        <i class="fa-solid fa-eye"></i> Detail
                    </button>';

                    return $btnDetail . $btnEdit . $btnDelete;
                })
                ->rawColumns(['status', 'action'])
                ->make(true);
        }

        $jadwalAktif = Jadwal::with('ustadz')->where('tanggal', '>=', now()->toDateString())->orderBy('tanggal')->first()
            ?? Jadwal::with('ustadz')->latest('tanggal')->first();
        $jadwals = Jadwal::orderBy('tanggal', 'desc')->get();
        $gurus = Guru::orderBy('nama')->get();
        $ustadzs = Ustadz::orderBy('nama')->get();
        $pembagianRuangans = PembagianRuangan::with('jadwal')->orderBy('nama_ruang')->get();

        return view('admin.jadwals.index', compact('jadwalAktif', 'jadwals', 'gurus', 'ustadzs', 'pembagianRuangans'));
    }

    public function updatePengaturan(Request $request)
    {
        $validated = $request->validate([
            'jadwal_id' => ['required', 'exists:jadwals,id'],
            'peserta' => ['required', 'string', 'max:255'],
            'ustadz_id' => ['required', 'exists:ustadzs,id'],
            'penanggung_jawab' => ['required', 'string', 'max:255'],
            'pendamping' => ['nullable', 'array'],
            'pendamping.*' => ['string', 'max:255'],
        ]);

        $jadwal = Jadwal::findOrFail($validated['jadwal_id']);
        $jadwal->peserta = $validated['peserta'];
        $jadwal->ustadz_id = $validated['ustadz_id'];
        $jadwal->penanggung_jawab = $validated['penanggung_jawab'];
        $jadwal->save();

        $this->syncPendamping($jadwal, $validated['pendamping'] ?? []);

        return back()->with('success', 'Pengaturan peserta dan pendamping berhasil disimpan.');
    }

    private function syncPendamping(Jadwal $jadwal, array $names): void
    {
        $guruIds = collect($names)
            ->map(fn ($nama) => trim($nama))
            ->filter()
            ->unique()
            ->map(fn ($nama) => Guru::firstOrCreate(['nama' => $nama])->id)
            ->all();

        $jadwal->pendampingGurus()->sync($guruIds);
    }

    public function storePembagianRuangan(Request $request)
    {
        $validated = $request->validate([
            'nama_ruang' => ['required', 'string', 'max:255'],
            'jadwal_id' => ['nullable', 'exists:jadwals,id'],
            'rombel_1' => ['nullable', 'string', 'max:255'],
            'rombel_2' => ['nullable', 'string', 'max:255'],
        ]);

        PembagianRuangan::create([
            'jadwal_id' => $validated['jadwal_id'] ?? null,
            'nama_ruang' => $validated['nama_ruang'],
            'rombel_1' => $validated['rombel_1'] ?? null,
            'rombel_2' => $validated['rombel_2'] ?? null,
        ]);

        return back()->with('success', 'Pembagian ruangan berhasil ditambahkan.');
    }

    public function updatePembagianRuangan(Request $request, $id)
    {
        $validated = $request->validate([
            'nama_ruang' => ['required', 'string', 'max:255'],
            'jadwal_id' => ['nullable', 'exists:jadwals,id'],
            'rombel_1' => ['nullable', 'string', 'max:255'],
            'rombel_2' => ['nullable', 'string', 'max:255'],
        ]);

        PembagianRuangan::findOrFail($id)->update([
            'jadwal_id' => $validated['jadwal_id'] ?? null,
            'nama_ruang' => $validated['nama_ruang'],
            'rombel_1' => $validated['rombel_1'] ?? null,
            'rombel_2' => $validated['rombel_2'] ?? null,
        ]);

        return back()->with('success', 'Pembagian ruangan berhasil diperbarui.');
    }

    public function destroyPembagianRuangan($id)
    {
        PembagianRuangan::findOrFail($id)->delete();

        return back()->with('success', 'Pembagian ruangan berhasil dihapus.');
    }

    /**
     * Menampilkan form tambah jadwal baru
     */
    public function create()
    {
        $ustadzs = Ustadz::orderBy('nama', 'asc')->get();
        $gurus = Guru::orderBy('nama')->get();
        return view('admin.jadwals.create', compact('ustadzs', 'gurus'));
    }

    /** Menambahkan guru pendamping langsung dari dropdown jadwal. */
    public function storeGuru(Request $request)
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
        ], ['nama.required' => 'Nama guru wajib diisi.']);

        $guru = Guru::firstOrCreate(['nama' => trim($validated['nama'])]);

        return response()->json(['id' => $guru->id, 'nama' => $guru->nama], $guru->wasRecentlyCreated ? 201 : 200);
    }

    /**
     * Menyimpan jadwal baru ke database
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'tema' => ['required', 'string', 'max:255'],
            'ustadz_id' => ['required', 'exists:ustadzs,id'],
            'tanggal' => ['required', 'date'],
            'waktu_mulai' => ['required'],
            'waktu_selesai' => ['required'],
            'tempat' => ['required', 'string', 'max:255'],
            'status' => ['required', 'in:akan_datang,selesai'],
            'pendamping' => ['nullable', 'array'],
            'pendamping.*' => ['string', 'max:255'],
        ], [
            'tema.required' => 'Tema kajian wajib diisi.',
            'ustadz_id.required' => 'Ustadz pemateri wajib dipilih.',
            'ustadz_id.exists' => 'Ustadz yang dipilih tidak valid.',
            'tanggal.required' => 'Tanggal pengajian wajib diisi.',
            'waktu_mulai.required' => 'Waktu mulai wajib diisi.',
            'waktu_selesai.required' => 'Waktu selesai wajib diisi.',
            'tempat.required' => 'Tempat pengajian wajib diisi.',
            'status.required' => 'Status pengajian wajib dipilih.',
        ]);

        $pendamping = $validated['pendamping'] ?? [];
        unset($validated['pendamping']);

        $jadwal = Jadwal::create($validated);
        $this->syncPendamping($jadwal, $pendamping);

        return redirect()->route('admin.jadwals.index')->with('success', 'Jadwal pengajian berhasil ditambahkan!');
    }

    /**
     * Menampilkan form edit jadwal
     */
    public function edit($id)
    {
        $jadwal = Jadwal::findOrFail($id);
        $ustadzs = Ustadz::orderBy('nama', 'asc')->get();
        $gurus = Guru::orderBy('nama')->get();

        return view('admin.jadwals.edit', compact('jadwal', 'ustadzs', 'gurus'));
    }

    /**
     * Memperbarui jadwal di database
     */
    public function update(Request $request, $id)
    {
        $jadwal = Jadwal::findOrFail($id);

        $validated = $request->validate([
            'tema' => ['required', 'string', 'max:255'],
            'ustadz_id' => ['required', 'exists:ustadzs,id'],
            'tanggal' => ['required', 'date'],
            'waktu_mulai' => ['required'],
            'waktu_selesai' => ['required'],
            'tempat' => ['required', 'string', 'max:255'],
            'status' => ['required', 'in:akan_datang,selesai'],
            'pendamping' => ['nullable', 'array'],
            'pendamping.*' => ['string', 'max:255'],
        ], [
            'tema.required' => 'Tema kajian wajib diisi.',
            'ustadz_id.required' => 'Ustadz pemateri wajib dipilih.',
            'ustadz_id.exists' => 'Ustadz yang dipilih tidak valid.',
            'tanggal.required' => 'Tanggal pengajian wajib diisi.',
            'waktu_mulai.required' => 'Waktu mulai wajib diisi.',
            'waktu_selesai.required' => 'Waktu selesai wajib diisi.',
            'tempat.required' => 'Tempat pengajian wajib diisi.',
            'status.required' => 'Status pengajian wajib dipilih.',
        ]);

        $pendamping = $validated['pendamping'] ?? [];
        unset($validated['pendamping']);

        $jadwal->update($validated);
        $this->syncPendamping($jadwal, $pendamping);

        return redirect()->route('admin.jadwals.index')->with('success', 'Jadwal pengajian berhasil diperbarui!');
    }

    /**
     * Menghapus jadwal dari database
     */
    public function destroy($id)
    {
        $jadwal = Jadwal::findOrFail($id);
        $jadwal->delete();

        return redirect()->route('admin.jadwals.index')->with('success', 'Jadwal pengajian berhasil dihapus!');
    }
}

