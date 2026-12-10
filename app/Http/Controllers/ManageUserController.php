<?php

namespace App\Http\Controllers;

use App\Exports\SiswaExport;
use App\Models\Rombel;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Facades\Excel;
use Yajra\DataTables\Facades\DataTables;

class ManageUserController extends Controller
{
    
    //Tampilan Manajemen Data Siswa (Modern Institutional Dashboard)
     
    public function index(Request $request)
    {
        // kirim data tabel siswa via AJAX (DataTables)
        if ($request->ajax()) {
            $query = User::where('role', '!=', 'admin')->with('rombel')->select('users.*')->orderBy('nis', 'asc');

            // 1. Filter Pencarian NIS atau Nama Lengkap
            if ($request->filled('search_query')) {
                $search = $request->search_query;
                $query->where(function ($q) use ($search) {
                    $q->where('nis', 'like', "%{$search}%")
                        ->orWhere('name', 'like', "%{$search}%");
                });
            }

            // 2. Filter Kelas
            if ($request->filled('filter_kelas')) {
                $query->where('kelas', $request->filter_kelas);
            }

            // 3. Filter Rombel
            if ($request->filled('filter_rombel')) {
                $query->where('rombel_id', $request->filter_rombel);
            }

            // 4. Filter Jenis Kelamin
            if ($request->filled('filter_jk')) {
                $query->where('jenis_kelamin', $request->filter_jk);
            }

            return DataTables::of($query)
                // nomor urut otomatis
                ->addIndexColumn()
                // kolom NIS siswa
                ->editColumn('nis', function ($row) {
                    $nis = '-';
                    if ($row->nis) {
                        $nis = $row->nis;
                    }

                    return '<span class="fw-semibold text-dark" style="font-size: 0.86rem;">'.e($nis).'</span>';
                })
                // kolom foto/inisial, nama & email siswa
                ->addColumn('nama_lengkap', function ($row) {
                    $avatarUrl = $row->avatar_url;
                    if ($avatarUrl) {
                        $avatarMarkup = '<img src="'.$avatarUrl.'" class="rounded-circle object-fit-cover border" style="width: 34px; height: 34px; flex-shrink: 0;">';
                    } else {
                        $avatarMarkup = '<div class="rounded-circle text-white d-flex align-items-center justify-content-center fw-bold shadow-sm" style="width: 34px; height: 34px; font-size: 0.76rem; background-color: '.$row->avatar_color.'; flex-shrink: 0;">'.$row->initials.'</div>';
                    }

                    return '<div class="d-flex align-items-center gap-2">
                        '.$avatarMarkup.'
                        <div>
                            <span class="fw-semibold text-dark d-block" style="font-size: 0.88rem; line-height: 1.2;">'.e($row->name).'</span>
                            <small class="text-muted" style="font-size: 0.72rem;">'.e($row->email).'</small>
                        </div>
                    </div>';
                })
                // kolom badge kelas
                ->addColumn('kelas', function ($row) {
                    if ($row->kelas) {
                        return '<span class="badge bg-light text-dark border px-2 py-1 fw-medium">Kelas '.e($row->kelas).'</span>';
                    }

                    return '<span class="text-muted">-</span>';
                })
                // kolom badge rombel
                ->addColumn('rombel', function ($row) {
                    if ($row->rombel) {
                        return '<span class="badge bg-light text-dark border px-2 py-1 fw-medium">'.e($row->rombel->nama).'</span>';
                    }

                    return '<span class="text-muted">-</span>';
                })
                // kolom badge jenis kelamin
                ->addColumn('jenis_kelamin', function ($row) {
                    if ($row->jenis_kelamin == 'Laki-laki' || $row->jenis_kelamin == 'L') {
                        return '<span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1" style="font-size: 0.72rem; font-weight: 500;">Laki-laki</span>';
                    } elseif ($row->jenis_kelamin == 'Perempuan' || $row->jenis_kelamin == 'P') {
                        return '<span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1" style="font-size: 0.72rem; font-weight: 500;">Perempuan</span>';
                    }

                    return '<span class="text-muted">-</span>';
                })
                // kolom tombol edit & hapus siswa
                ->addColumn('action', function ($row) {
                    return '<div class="d-flex align-items-center justify-content-center gap-1">
                        <button type="button" class="btn btn-light btn-sm border p-1 rounded-2 btn-edit-student"
                            data-id="'.$row->id.'"
                            data-nis="'.e($row->nis).'"
                            data-name="'.e($row->name).'"
                            data-email="'.e($row->email).'"
                            data-kelas="'.e($row->kelas).'"
                            data-rombel="'.e($row->rombel_id).'"
                            data-jk="'.e($row->jenis_kelamin).'"
                            title="Edit Data Siswa">
                            <i data-lucide="pencil" style="width: 15px; height: 15px;" class="text-secondary"></i>
                        </button>
                        <button type="button" class="btn btn-light btn-sm border p-1 rounded-2 btn-delete-student text-danger"
                            data-id="'.$row->id.'"
                            data-name="'.e($row->name).'"
                            title="Hapus Data Siswa">
                            <i data-lucide="trash-2" style="width: 15px; height: 15px;" class="text-danger"></i>
                        </button>
                    </div>';
                })
                // render kolom HTML
                ->rawColumns(['nis', 'nama_lengkap', 'kelas', 'rombel', 'jenis_kelamin', 'action'])
                ->make(true);
        }

        // A. Statistik Ringkas Siswa (Total Siswa, Laki-laki, Perempuan, Rombel)
        $totalSiswa = User::where('role', '!=', 'admin')->count();
        $totalLaki = User::where('role', '!=', 'admin')->where('jenis_kelamin', 'Laki-laki')->count();
        $totalPerempuan = User::where('role', '!=', 'admin')->where('jenis_kelamin', 'Perempuan')->count();
        $totalRombel = Rombel::count();

        // Data Rombel untuk Filter Toolbar
        $rombels = Rombel::orderBy('nama')->get();

        return view('admin.users.index', compact(
            'totalSiswa',
            'totalLaki',
            'totalPerempuan',
            'totalRombel',
            'rombels'
        ));
    }

    /**
     * Simpan Siswa Baru
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nis' => ['required', 'string', 'max:20', 'unique:users,nis'],
            'name' => ['required', 'string', 'max:255'],
            'kelas' => ['nullable', 'string', 'max:10'],
            'rombel_id' => ['required', 'exists:rombels,id'],
            'jenis_kelamin' => ['required', 'in:Laki-laki,Perempuan'],
            'email' => ['nullable', 'email', 'ends_with:@smkwikrama.sch.id', 'unique:users,email'],
        ], [
            'nis.required' => 'NIS siswa wajib diisi.',
            'nis.unique' => 'NIS ini sudah terdaftar dalam sistem.',
            'name.required' => 'Nama lengkap wajib diisi.',
            'rombel_id.required' => 'Pilih rombel siswa.',
            'jenis_kelamin.required' => 'Pilih jenis kelamin.',
            'email.ends_with' => 'Email siswa harus menggunakan domain resmi @smkwikrama.sch.id.',
        ]);

        if (isset($validated['email']) && $validated['email'] != '') {
            $email = $validated['email'];
        } else {
            $email = strtolower(str_replace(' ', '', $validated['nis'])) . '@smkwikrama.sch.id';
        }

        // Deteksi tingkat kelas dari input atau rombel
        $rombel = Rombel::find($validated['rombel_id']);
        $rombelNama = null;
        if ($rombel) {
            $rombelNama = $rombel->nama;
        }
        if (isset($validated['kelas']) && $validated['kelas'] != '') {
            $kelas = $validated['kelas'];
        } else {
            $kelas = $this->resolveKelas($validated['rombel_id'], $rombelNama);
        }

        // Cek jika foto santri berdasarkan NIS sudah ada di folder public/students/
        $fotoPath = null;
        if (file_exists(public_path('students/'.$validated['nis'].'.jpg'))) {
            $fotoPath = 'students/'.$validated['nis'].'.jpg';
        } elseif (file_exists(public_path('students/'.$validated['nis'].'.png'))) {
            $fotoPath = 'students/'.$validated['nis'].'.png';
        }

        User::create([
            'name' => $validated['name'],
            'email' => $email,
            'nis' => $validated['nis'],
            'kelas' => $kelas,
            'rombel_id' => $validated['rombel_id'],
            'jenis_kelamin' => $validated['jenis_kelamin'],
            'role' => 'siswa',
            'password' => Hash::make('siswa123'),
            'foto' => $fotoPath,
        ]);

        // kirim respons JSON kalau request dari AJAX (simpan siswa baru)
        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Data siswa baru berhasil disimpan ke dalam sistem!',
            ]);
        }

        return redirect()->route('admin.users.index')->with('success', 'Data siswa berhasil ditambahkan!');
    }

    /**
     * Detail Siswa untuk Modal Edit
     */
    public function show($id)
    {
        $user = User::with('rombel')->findOrFail($id);

        return response()->json($user);
    }

    /**
     * Perbarui Data Siswa
     */
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'nis' => ['required', 'string', 'max:20', 'unique:users,nis,'.$user->id],
            'name' => ['required', 'string', 'max:255'],
            'kelas' => ['nullable', 'string', 'max:10'],
            'rombel_id' => ['required', 'exists:rombels,id'],
            'jenis_kelamin' => ['required', 'in:Laki-laki,Perempuan'],
            'email' => ['nullable', 'email', 'ends_with:@smkwikrama.sch.id', 'unique:users,email,'.$user->id],
        ], [
            'nis.required' => 'NIS siswa wajib diisi.',
            'nis.unique' => 'NIS ini sudah digunakan oleh siswa lain.',
            'name.required' => 'Nama lengkap wajib diisi.',
            'rombel_id.required' => 'Pilih rombel siswa.',
            'jenis_kelamin.required' => 'Pilih jenis kelamin.',
            'email.ends_with' => 'Email siswa harus menggunakan domain resmi @smkwikrama.sch.id.',
        ]);

        $user->nis = $validated['nis'];
        $user->name = $validated['name'];
        $user->rombel_id = $validated['rombel_id'];
        $user->jenis_kelamin = $validated['jenis_kelamin'];
        $rombel = Rombel::find($validated['rombel_id']);
        $rombelNama = null;
        if ($rombel) {
            $rombelNama = $rombel->nama;
        }
        if (isset($validated['kelas']) && $validated['kelas'] != '') {
            $user->kelas = $validated['kelas'];
        } else {
            $user->kelas = $this->resolveKelas($validated['rombel_id'], $rombelNama);
        }

        if (! empty($validated['email'])) {
            $user->email = $validated['email'];
        }

        $user->save();

        // kirim respons JSON kalau request dari AJAX (update data siswa)
        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Data siswa berhasil diperbarui!',
            ]);
        }

        return redirect()->route('admin.users.index')->with('success', 'Data siswa berhasil diperbarui!');
    }

    /**
     * Hapus Siswa
     */
    public function destroy($id)
    {
        $user = User::findOrFail($id);

        if ($user->id == Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak dapat menghapus akun yang sedang aktif digunakan.',
            ], 403);
        }

        $user->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data siswa berhasil dihapus dari sistem.',
        ]);
    }

    /**
     * Tentukan kelas siswa: dari prefix nama rombel, atau ikuti kelas siswa di rombel yang sama.
     */
    private function resolveKelas($rombelId, $rombelNama = null)
    {
        if ($rombelNama && preg_match('/^(10|11|12)\b/', $rombelNama, $matches)) {
            return $matches[1];
        }

        $kelas = User::where('rombel_id', $rombelId)->whereNotNull('kelas')->value('kelas');

        if ($kelas) {
            return $kelas;
        }

        return '10';
    }

    /**
     * Download Template CSV / Excel untuk Import Siswa
     */
    public function downloadTemplate()
    {
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="template_import_siswa_kurma.csv"',
        ];

        $columns = ['nis', 'nama_lengkap', 'rombel', 'jenis_kelamin'];
        $rows = [
            ['12320', 'Muhammad Rizky Ramadhan', 'PPLG 1', 'Laki-laki'],
            ['12321', 'Nurul Aisyah Rahmawati', 'DKV 1', 'Perempuan'],
            ['12322', 'Ahmad Dani Saputra', 'PPLG 2', 'Laki-laki'],
            ['12323', 'Zahra Amelia Putri', 'Kuliner 1', 'Perempuan'],
        ];

        $callback = function () use ($columns, $rows) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);
            foreach ($rows as $row) {
                fputcsv($file, $row);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Simpan Data Siswa Hasil Import (Batch JSON dari Preview)
     */
    public function import(Request $request)
    {
        $items = $request->input('data');

        if (! is_array($items) || count($items) == 0) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak ada data siswa yang valid untuk diimpor. Silakan periksa kembali file spreadsheet Anda.',
            ], 422);
        }

        $importedCount = 0;
        $rombels = Rombel::pluck('id', 'nama')->toArray();

        // Kata kunci baris rekapitulasi/total yang harus dilewati
        $ignoreKeywords = ['total', 'jumlah', 'keseluruhan', 'rekap', 'wilayah', 'rayon', 'semester', 'tahun', 'smk wikrama'];

        foreach ($items as $item) {
            $nis = '';
            if (isset($item['nis'])) {
                $nis = trim((string) $item['nis']);
            }
            $nama = '';
            if (isset($item['name'])) {
                $nama = trim((string) $item['name']);
            }
            $rombelNama = 'PPLG 1';
            if (isset($item['rombel'])) {
                $rombelNama = trim((string) $item['rombel']);
            }
            $jk = 'Laki-laki';
            if (isset($item['jenis_kelamin'])) {
                $jk = trim((string) $item['jenis_kelamin']);
            }

            // Lewati baris jika NIS atau Nama kosong
            if (empty($nis) || empty($nama)) {
                continue;
            }

            // Lewati baris jika berisi kata-kata summary/rekap
            $nisLower = strtolower($nis);
            $namaLower = strtolower($nama);
            $isIgnore = false;
            foreach ($ignoreKeywords as $kw) {
                if (str_contains($nisLower, $kw) || str_contains($namaLower, $kw)) {
                    $isIgnore = true;
                    break;
                }
            }
            if ($isIgnore) {
                continue;
            }

            // Normalisasi jenis kelamin
            if (in_array(strtolower($jk), ['l', 'laki-laki', 'pria', 'male', 'l/p'])) {
                $jkClean = 'Laki-laki';
            } elseif (in_array(strtolower($jk), ['p', 'perempuan', 'wanita', 'female'])) {
                $jkClean = 'Perempuan';
            } else {
                if (str_contains(strtolower($jk), 'perempuan')) {
                    $jkClean = 'Perempuan';
                } else {
                    $jkClean = 'Laki-laki';
                }
            }

            // Cari atau buat rombel otomatis jika belum ada
            if (empty($rombelNama)) {
                $rombelNama = 'PPLG 1';
            }
            $rombelId = null;
            if (isset($rombels[$rombelNama])) {
                $rombelId = $rombels[$rombelNama];
            }
            if (! $rombelId) {
                $newRombel = Rombel::firstOrCreate(['nama' => $rombelNama]);
                $rombelId = $newRombel->id;
                $rombels[$rombelNama] = $rombelId;
            }

            // Email resmi berbasis NIS
            $cleanNis = preg_replace('/[^a-zA-Z0-9]/', '', $nis);
            $email = strtolower($cleanNis).'@smkwikrama.sch.id';

            // Cek jika foto santri sudah ada di folder public/students/
            $fotoPath = null;
            if (file_exists(public_path('students/'.$nis.'.jpg'))) {
                $fotoPath = 'students/'.$nis.'.jpg';
            } elseif (file_exists(public_path('students/'.$nis.'.png'))) {
                $fotoPath = 'students/'.$nis.'.png';
            }

            // Pertahankan password & foto siswa lama saat re-import
            $user = User::firstOrNew(['nis' => $nis]);
            $user->name = $nama;
            $user->email = $email;
            $user->rombel_id = $rombelId;
            $user->jenis_kelamin = $jkClean;
            $user->role = 'siswa';
            $user->kelas = $this->resolveKelas($rombelId, $rombelNama);

            if (! $user->exists) {
                $user->password = Hash::make('siswa123');
            }

            if ($fotoPath) {
                $user->foto = $fotoPath;
            }

            $user->save();
            $importedCount++;
        }

        if ($importedCount == 0) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak ditemukan data siswa yang valid di file spreadsheet. Pastikan kolom NIS dan Nama Lengkap siswa terisi.',
            ], 422);
        }

        return response()->json([
            'success' => true,
            'count' => $importedCount,
            'message' => "Alhamdulillah! Berhasil mengimpor {$importedCount} data siswa ke dalam sistem KURMA.",
        ]);
    }

    // export data siswa ke Excel (mendukung filter aktif)
    public function exportExcel(Request $request)
    {
        $filters = [
            'search_query' => $request->query('search_query'),
            'filter_kelas' => $request->query('filter_kelas'),
            'filter_rombel' => $request->query('filter_rombel'),
            'filter_jk' => $request->query('filter_jk'),
        ];

        return Excel::download(new SiswaExport($filters), 'data-siswa-kurma.xlsx');
    }
}
