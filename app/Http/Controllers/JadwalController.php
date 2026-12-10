<?php

namespace App\Http\Controllers;

use App\Exports\JadwalExport;
use App\Models\Guru;
use App\Models\Jadwal;
use App\Models\PembagianRuangan;
use App\Models\Ustadz;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Yajra\DataTables\Facades\DataTables;

class JadwalController extends Controller
{
    // halaman daftar jadwal & pembagian ruangan untuk admin
    public function index(Request $request)
    {
        // kirim data tabel jadwal via AJAX (DataTables)
        if ($request->ajax()) {
            return DataTables::of(Jadwal::with('ustadz')->select('jadwals.*'))
                // nomor urut otomatis
                ->addIndexColumn()
                // tanggal jadwal
                ->editColumn('tanggal', function ($row) {
                    return Carbon::parse($row->tanggal)->translatedFormat('d M Y');
                })
                // jam mulai
                ->addColumn('waktu', function ($row) {
                    return date('H:i', strtotime($row->waktu_mulai)) . ' - ' . date('H:i', strtotime($row->waktu_selesai)) . ' WIB';
                })
                
                ->addColumn('ustadz_nama', function ($row) {
                    if ($row->ustadz) {
                        return $row->ustadz->nama;
                    }

                    return '-';
                })
                // kolom badge status jadwal
                ->editColumn('status', function ($row) {
                    if ($row->status == 'akan_datang') {
                        return '<span class="kurma-badge kurma-badge-success">Akan Datang</span>';
                    }

                    return '<span class="kurma-badge">Selesai</span>';
                })
                // kolom tombol detail, edit & hapus
                ->addColumn('action', function ($row) {
                    $ustadz = '-';
                    if ($row->ustadz) {
                        $ustadz = $row->ustadz->nama;
                    }
                    $tanggal = Carbon::parse($row->tanggal)->translatedFormat('l, d F Y');
                    $waktu = date('H:i', strtotime($row->waktu_mulai)) . ' - ' . date('H:i', strtotime($row->waktu_selesai)) . ' WIB';
                    $status = 'Selesai';
                    if ($row->status == 'akan_datang') {
                        $status = 'Akan Datang';
                    }

                    $detail = '<button type="button" class="btn btn-inst-outline btn-sm btn-detail me-1"
                        data-tema="' . e($row->tema) . '"
                        data-ustadz="' . e($ustadz) . '"
                        data-tanggal="' . $tanggal . '"
                        data-waktu="' . $waktu . '"
                        data-tempat="' . e($row->tempat) . '"
                        data-status="' . $status . '">
                        <i data-lucide="eye"></i> Detail
                    </button>';

                    $edit = '<a href="' . route('admin.jadwals.edit', $row->id) . '" class="btn btn-inst-outline btn-sm me-1">
                        <i data-lucide="pencil"></i> Edit
                    </a>';

                    $hapus = '<form action="' . route('admin.jadwals.destroy', $row->id) . '" method="POST" style="display:inline-block">
                        ' . csrf_field() . '
                        ' . method_field('DELETE') . '
                        <button type="submit" class="btn btn-outline-danger btn-sm" onclick="return confirm(\'Apakah Anda yakin ingin menghapus jadwal ini?\')">
                            <i data-lucide="trash-2"></i> Hapus
                        </button>
                    </form>';

                    return $detail . $edit . $hapus;
                })
                // render kolom HTML agar badge dan tombol tidak tampil sebagai teks biasa
                ->rawColumns(['status', 'action'])
                // kirim data DataTables dalam format JSON
                ->make(true);
        }

        // ambil jadwal terdekat untuk form pengaturan (kalau tidak ada, ambil jadwal terakhir)
        $jadwalAktif = Jadwal::with('ustadz')->where('tanggal', '>=', now()->toDateString())->orderBy('tanggal')->first();
        if (! $jadwalAktif) {
            $jadwalAktif = Jadwal::with('ustadz')->latest('tanggal')->first();
        }
        // ambil semua daftar jadwal, guru, ustadz, dan pembagian ruangan
        $jadwals = Jadwal::orderBy('tanggal', 'desc')->get();
        $gurus = Guru::orderBy('nama')->get();
        $ustadzs = Ustadz::orderBy('nama')->get();
        $pembagianRuangans = PembagianRuangan::with('jadwal')->orderBy('nama_ruang')->get();

        // tampilkan halaman kelola jadwal & pembagian ruangan
        return view('admin.jadwals.index', compact('jadwalAktif', 'jadwals', 'gurus', 'ustadzs', 'pembagianRuangans'));
    }

    // simpan pengaturan peserta dan guru pendamping sesi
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
        $jadwal->update([
            'peserta' => $validated['peserta'],
            'ustadz_id' => $validated['ustadz_id'],
            'penanggung_jawab' => $validated['penanggung_jawab'],
        ]);

        //ngecek ada guru pendamping apa engga
        $pendamping = [];
        if (isset($validated['pendamping'])) {
            $pendamping = $validated['pendamping'];
        }
        $this->syncPendamping($jadwal, $pendamping);

        return back()->with('success', 'Pengaturan peserta dan pendamping berhasil disimpan.');
    }

    // tambah pembagian ruangan baru
    public function storePembagianRuangan(Request $request)
    {
        PembagianRuangan::create($this->validateRuangan($request));

        return back()->with('success', 'Pembagian ruangan berhasil ditambahkan.');
    }

    // perbarui data pembagian ruangan
    public function updatePembagianRuangan(Request $request, $id)
    {
        PembagianRuangan::findOrFail($id)->update($this->validateRuangan($request));

        return back()->with('success', 'Pembagian ruangan berhasil diperbarui.');
    }

    // hapus data pembagian ruangan
    public function destroyPembagianRuangan($id)
    {
        PembagianRuangan::findOrFail($id)->delete();

        return back()->with('success', 'Pembagian ruangan berhasil dihapus.');
    }

    // form tambah jadwal pengajian
    public function create()
    {
        $ustadzs = Ustadz::orderBy('nama')->get();
        $gurus = Guru::orderBy('nama')->get();

        return view('admin.jadwals.create', compact('ustadzs', 'gurus'));
    }

    // tambah guru pendamping baru via AJAX
    public function storeGuru(Request $request)
    {
        $validated = $request->validate(
            ['nama' => ['required', 'string', 'max:255']],
            ['nama.required' => 'Nama guru wajib diisi.']
        );

        $guru = Guru::firstOrCreate(['nama' => trim($validated['nama'])]);

        $statusCode = 200;
        if ($guru->wasRecentlyCreated) {
            $statusCode = 201;
        }

        return response()->json(['id' => $guru->id, 'nama' => $guru->nama], $statusCode);
    }

    // simpan jadwal pengajian baru
    public function store(Request $request)
    {
        $validated = $this->validateJadwal($request);
        $pendamping = [];
        if (isset($validated['pendamping'])) {
            $pendamping = $validated['pendamping'];
        }
        unset($validated['pendamping']);

        $jadwal = Jadwal::create($validated);
        $this->syncPendamping($jadwal, $pendamping);

        return redirect()->route('admin.jadwals.index')->with('success', 'Jadwal pengajian berhasil ditambahkan!');
    }

    // form edit jadwal pengajian
    public function edit($id)
    {
        $jadwal = Jadwal::findOrFail($id);
        $ustadzs = Ustadz::orderBy('nama')->get();
        $gurus = Guru::orderBy('nama')->get();

        return view('admin.jadwals.edit', compact('jadwal', 'ustadzs', 'gurus'));
    }

    // simpan perubahan jadwal pengajian
    public function update(Request $request, $id)
    {
        $jadwal = Jadwal::findOrFail($id);
        $validated = $this->validateJadwal($request);
        $pendamping = [];
        if (isset($validated['pendamping'])) {
            $pendamping = $validated['pendamping'];
        }
        unset($validated['pendamping']);

        $jadwal->update($validated);
        $this->syncPendamping($jadwal, $pendamping);

        return redirect()->route('admin.jadwals.index')->with('success', 'Jadwal pengajian berhasil diperbarui!');
    }

    // hapus jadwal pengajian
    public function destroy($id)
    {
        Jadwal::findOrFail($id)->delete();

        return redirect()->route('admin.jadwals.index')->with('success', 'Jadwal pengajian berhasil dihapus!');
    }

    private function validateJadwal(Request $request)
    {
        return $request->validate([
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
    }

    private function validateRuangan(Request $request)
    {
        return $request->validate([
            'nama_ruang' => ['required', 'string', 'max:255'],
            'jadwal_id' => ['nullable', 'exists:jadwals,id'],
            'rombel_1' => ['nullable', 'string', 'max:255'],
            'rombel_2' => ['nullable', 'string', 'max:255'],
        ]);
    }

    private function syncPendamping(Jadwal $jadwal, array $names)
    {
        $guruIds = [];
        foreach ($names as $nama) {
            if ($nama) {
                $guru = Guru::firstOrCreate(['nama' => $nama]);
                $guruIds[] = $guru->id;
            }
        }

        $jadwal->pendampingGurus()->sync($guruIds);
    }

    // export semua jadwal pengajian ke Excel
    public function exportExcel()
    {
        return Excel::download(new JadwalExport(), 'jadwal-pengajian-kurma.xlsx');
    }
}
