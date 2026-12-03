<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\DokumentasiHalaqah;
use App\Models\Jadwal;
use App\Models\PembagianRuangan;
use App\Models\Notulensi;
use App\Models\Pengumuman;
use App\Models\PesananMakan;
use App\Models\Pertanyaan;
use App\Models\Rombel;
use App\Models\Ustadz;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // Menampilkan halaman login
    public function index()
    {
        return view('login');
    }

    // Menampilkan halaman register
    public function register()
    {
        return view('register');
    }

    // Memproses form register siswa baru
    public function store(Request $request)
    {
        // Validasi input form register dengan pesan bahasa Indonesia
        $validatedData = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:255'],
            'jenis_kelamin' => ['required', 'in:Laki-laki,Perempuan'],
            'email' => ['required', 'email', 'ends_with:@smkwikrama.sch.id', 'unique:users,email'],
            'password' => ['required', 'min:8', 'confirmed'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'name.min' => 'Nama minimal 3 karakter.',
            'jenis_kelamin.required' => 'Pilih jenis kelamin.',
            'email.required' => 'Email sekolah wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.ends_with' => 'Pendaftaran wajib menggunakan akun email sekolah resmi (@smkwikrama.sch.id).',
            'email.unique' => 'Email ini sudah terdaftar dalam sistem.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        // Simpan data siswa baru dengan role default 'siswa'
        User::create([
            'name' => $validatedData['name'],
            'jenis_kelamin' => $validatedData['jenis_kelamin'],
            'email' => $validatedData['email'],
            'password' => Hash::make($validatedData['password']),
            'role' => 'siswa',
        ]);

        return redirect()->route('login')->with('success', 'Pendaftaran akun berhasil! Silakan masuk.');
    }

    // Memproses otentikasi login
    public function authentication(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required'],
            'password' => ['required'],
        ], [
            'email.required' => 'Email atau NIS wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        // Cek login via email atau via NIS
        $loginType = filter_var($credentials['email'], FILTER_VALIDATE_EMAIL) ? 'email' : 'nis';
        $authAttempt = [
            $loginType => $credentials['email'],
            'password' => $credentials['password'],
        ];

        if (Auth::attempt($authAttempt)) {
            $request->session()->regenerate();

            // Redirect berdasarkan peran (role), kembali ke halaman yang dituju jika ada
            if (Auth::user()->role === 'admin') {
                return redirect()->intended(route('admin.dashboard'))->with('success', 'Selamat datang kembali, Admin KURMA!');
            } else {
                return redirect()->intended(route('home'))->with('success', 'Selamat datang di KURMA, ' . Auth::user()->name . '!');
            }
        }

        return redirect()->route('login')->with('error', 'Email/NIS atau password salah. Silakan coba lagi.');
    }

    // Memproses logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah berhasil keluar.');
    }

    // Menampilkan halaman Beranda Siswa (Tahap 3 - Publik & Santri)
    public function home()
    {
        $user = Auth::user();

        // 1. Data 4 Kartu Statistik
        $totalAnggota = User::where('role', '!=', 'admin')->count();
        $kajianBulanIni = Jadwal::whereMonth('tanggal', date('m'))->whereYear('tanggal', date('Y'))->count();

        // Data kehadiran & pesanan makanan
        if ($user) {
            $totalAbsensiUser = Absensi::where('user_id', $user->id)->count();
            $totalHadirUser = Absensi::where('user_id', $user->id)->where('status', 'hadir')->count();
            $kehadiranPersen = $totalAbsensiUser > 0 ? round(($totalHadirUser / $totalAbsensiUser) * 100) : null;

            // Pesanan makanan untuk rombel santri
            $pesananTerakhir = PesananMakan::where('rombel_id', $user->rombel_id)->latest()->first();
            $pesananMakanan = $pesananTerakhir ? $pesananTerakhir->jumlah : 0;
        } else {
            // Nilai default untuk tamu / pengunjung umum yang belum login
            $kehadiranPersen = null;
            $pesananMakanan = PesananMakan::sum('jumlah');
        }

        // 2. Data Kajian Terdekat (akan datang)
        $kajianTerdekat = Jadwal::with('ustadz')
            ->where('status', 'akan_datang')
            ->where(function ($query) {
                $query->whereDate('tanggal', '>', now()->toDateString())
                    ->orWhere(function ($queryHariIni) {
                        $queryHariIni->whereDate('tanggal', now()->toDateString())
                            ->where('waktu_selesai', '>=', now()->format('H:i:s'));
                    });
            })
            ->orderBy('tanggal', 'asc')
            ->orderBy('waktu_mulai', 'asc')
            ->first();

        // 3. Tabel Jadwal Pengajian Terbaru (5 jadwal)
        $jadwals = Jadwal::with('ustadz')->orderBy('tanggal', 'desc')->limit(5)->get();

        // 4. Data Pengumuman Terbaru (3 pengumuman)
        $pengumumans = Pengumuman::orderBy('tanggal', 'desc')->limit(3)->get();

        // Dokumentasi terbaru yang dikelola admin untuk galeri Beranda
        $dokumentasiHalaqah = DokumentasiHalaqah::latest()->limit(6)->get();

        return view('home', compact(
            'user',
            'totalAnggota',
            'kajianBulanIni',
            'kehadiranPersen',
            'pesananMakanan',
            'kajianTerdekat',
            'jadwals',
            'pengumumans',
            'dokumentasiHalaqah'
        ));
    }

    public function pengumuman()
    {
        $pengumumans = Pengumuman::orderByDesc('tanggal')->orderByDesc('id')->paginate(10);

        return view('pengumuman.index', compact('pengumumans'));
    }

    // Menampilkan halaman Jadwal Pengajian untuk Santri (Tahap 4)
    public function jadwal(Request $request)
    {
        $search = $request->input('search');
        $status = $request->input('status');

        $query = Jadwal::with('ustadz');

        if ($search) {
            $ustadzIds = Ustadz::where('nama', 'LIKE', '%' . $search . '%')->pluck('id');

            $query->where(function ($q) use ($search, $ustadzIds) {
                $q->where('tema', 'LIKE', '%' . $search . '%')
                  ->orWhere('tempat', 'LIKE', '%' . $search . '%')
                  ->orWhereIn('ustadz_id', $ustadzIds);
            });
        }

        if ($status === 'selesai') {
            // Status selesai juga mencakup jadwal yang waktunya sudah lewat.
            $query->where(function ($q) {
                $q->where('status', 'selesai')
                    ->orWhereDate('tanggal', '<', now()->toDateString())
                    ->orWhere(function ($hariIni) {
                        $hariIni->whereDate('tanggal', now()->toDateString())
                            ->where('waktu_selesai', '<', now()->format('H:i:s'));
                    });
            });
        } elseif ($status === 'akan_datang') {
            // Jadwal yang masih berstatus akan datang harus belum melewati waktu selesai.
            $query->where('status', 'akan_datang')
                ->where(function ($q) {
                    $q->whereDate('tanggal', '>', now()->toDateString())
                        ->orWhere(function ($hariIni) {
                            $hariIni->whereDate('tanggal', now()->toDateString())
                                ->where('waktu_selesai', '>=', now()->format('H:i:s'));
                        });
                });
        }

        $jadwals = $query->orderBy('tanggal', 'desc')->paginate(8);

        // Kajian terdekat untuk banner atas
        $kajianTerdekat = Jadwal::with('ustadz')
            ->where('status', 'akan_datang')
            ->where(function ($q) {
                $q->whereDate('tanggal', '>', now()->toDateString())
                    ->orWhere(function ($hariIni) {
                        $hariIni->whereDate('tanggal', now()->toDateString())
                            ->where('waktu_selesai', '>=', now()->format('H:i:s'));
                    });
            })
            ->orderBy('tanggal', 'asc')
            ->orderBy('waktu_mulai', 'asc')
            ->first();

        // Tampilkan pembagian yang benar-benar disimpan admin, termasuk jadwal terkait.
        $pembagianRuangans = PembagianRuangan::with('jadwal')->orderBy('nama_ruang')->get();

        return view('jadwal.index', compact('jadwals', 'kajianTerdekat', 'pembagianRuangans', 'search', 'status'));
    }

    // Menampilkan halaman Profil Saya (Tahap 9 - Sesuai Figma MacBook Pro 16 - Profil Saya)
    public function profile()
    {
        $user = Auth::user();
        $jurusanRombel = Rombel::JURUSAN_OPTIONS;
        $selectedJurusan = old('jurusan');
        $selectedTingkat = old('tingkat');

        if ($user->rombel && preg_match('/^(.+?)\s+(X|XI|XII)-(\d+)$/', $user->rombel->nama, $match)) {
            $selectedJurusan ??= $match[1] . ' ' . $match[3];
            $selectedTingkat ??= $match[2];
        } elseif ($user->rombel && preg_match('/^(.+?)\s+(\d+)$/', $user->rombel->nama, $match)) {
            $selectedJurusan ??= $match[1] . ' ' . $match[2];
            $selectedTingkat ??= ['10' => 'X', '11' => 'XI', '12' => 'XII'][$user->kelas] ?? null;
        }

        return view('profile.index', compact('user', 'jurusanRombel', 'selectedJurusan', 'selectedTingkat'));
    }

    // Memperbarui foto profil secara instan via AJAX
    public function updatePhoto(Request $request)
    {
        $request->validate([
            'foto' => ['required', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:5120'],
        ], [
            'foto.required' => 'Pilih file foto terlebih dahulu.',
            'foto.image' => 'File harus berupa gambar (JPG, PNG, WEBP).',
            'foto.max' => 'Ukuran foto maksimal 5MB.',
        ]);

        $user = Auth::user();
        $destDir = public_path('uploads/photos');
        if (!file_exists($destDir)) {
            mkdir($destDir, 0777, true);
        }

        // Hapus foto lama jika tersimpan di uploads/photos
        if ($user->foto && str_starts_with($user->foto, 'uploads/photos/')) {
            $oldFile = public_path($user->foto);
            if (file_exists($oldFile)) {
                @unlink($oldFile);
            }
        }

        $file = $request->file('foto');
        $fileName = 'avatar_' . $user->id . '_' . time() . '.' . $file->getClientOriginalExtension();
        $file->move($destDir, $fileName);

        $user->foto = 'uploads/photos/' . $fileName;
        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'Foto profil berhasil diperbarui!',
            'foto' => asset($user->foto)
        ]);
    }

    // Memperbarui profil santri / admin (Tahap 9)
    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email,' . $user->id],
            'nis' => ['nullable', 'string', 'max:8', 'unique:users,nis,' . $user->id],
            'kelas' => ['nullable', 'string', 'max:50'],
            'jurusan' => [$user->role === 'admin' ? 'nullable' : 'required', 'in:' . implode(',', Rombel::JURUSAN_OPTIONS)],
            'tingkat' => [$user->role === 'admin' ? 'nullable' : 'required', 'in:X,XI,XII'],
            'password' => ['nullable', 'min:8', 'confirmed'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.unique' => 'Email sudah digunakan oleh akun lain.',
            'password.min' => 'Password baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
            'foto.image' => 'File foto profil harus berupa gambar.',
            'foto.max' => 'Ukuran foto maksimal 5MB.',
        ]);

        if ($request->hasFile('foto')) {
            $destDir = public_path('uploads/photos');
            if (!file_exists($destDir)) {
                mkdir($destDir, 0777, true);
            }
            if ($user->foto && str_starts_with($user->foto, 'uploads/photos/')) {
                $oldPath = public_path($user->foto);
                if (file_exists($oldPath)) {
                    @unlink($oldPath);
                }
            }
            $file = $request->file('foto');
            $fileName = 'avatar_' . $user->id . '_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move($destDir, $fileName);
            $user->foto = 'uploads/photos/' . $fileName;
        }

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->nis = filled($validated['nis'] ?? null) ? trim($validated['nis']) : null;
        if ($request->filled('kelas')) $user->kelas = $validated['kelas'];
        if ($user->role !== 'admin' && !empty($validated['jurusan'])) {
            preg_match('/^(.+?)\s+(\d+)$/', $validated['jurusan'], $jurusanMatch);
            $namaRombel = $jurusanMatch[1] . ' ' . $validated['tingkat'] . '-' . $jurusanMatch[2];
            $rombel = Rombel::firstOrCreate(['nama' => $namaRombel]);
            $user->rombel_id = $rombel->id;
            $user->kelas = ['X' => '10', 'XI' => '11', 'XII' => '12'][$validated['tingkat']];
        }

        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Profil dan informasi akun Anda berhasil diperbarui!',
                'foto' => asset($user->foto)
            ]);
        }

        return redirect()->back()->with('success', 'Profil dan informasi akun Anda berhasil diperbarui!');
    }

    // Menampilkan Dashboard Utama Administrator (Tahap 3 - Lengkap)
    public function adminDashboard()
    {
        $user = Auth::user();

        // 1. Statistik Ringkas Eksekutif
        $totalSantri = User::where('role', '!=', 'admin')->count();
        $kajianBulanIni = Jadwal::whereMonth('tanggal', date('m'))->whereYear('tanggal', date('Y'))->count();
        $totalPesananPorsi = PesananMakan::sum('jumlah');
        $pertanyaanBelumDijawab = Pertanyaan::whereDoesntHave('jawabans')->count();
        $totalNotulensi = Notulensi::count();

        // 2. Sesi Kajian Terdekat / Berlangsung
        $kajianAktif = Jadwal::with('ustadz')
            ->where('status', 'akan_datang')
            ->orderBy('tanggal', 'asc')
            ->first() ?? Jadwal::with('ustadz')->latest('tanggal')->first();

        // Statistik Presensi Sesi Tersebut
        $totalAbsenHadir = 0;
        $persenAbsen = 0;
        if ($kajianAktif) {
            $totalAbsenHadir = Absensi::where('jadwal_id', $kajianAktif->id)->where('status', 'hadir')->count();
            $persenAbsen = $totalSantri > 0 ? round(($totalAbsenHadir / $totalSantri) * 100) : 0;
        }

        // 3. 5 Jadwal Pengajian Terbaru
        $jadwals = Jadwal::with('ustadz')->orderBy('tanggal', 'desc')->limit(5)->get();

        // 4. Pertanyaan Santri Terbaru yang Menunggu Jawaban
        $pertanyaanTerbaru = Pertanyaan::with(['user.rombel'])
            ->whereDoesntHave('jawabans')
            ->latest()
            ->limit(4)
            ->get();

        return view('admin.dashboard', compact(
            'user',
            'totalSantri',
            'kajianBulanIni',
            'totalPesananPorsi',
            'pertanyaanBelumDijawab',
            'totalNotulensi',
            'kajianAktif',
            'totalAbsenHadir',
            'persenAbsen',
            'jadwals',
            'pertanyaanTerbaru'
        ));
    }
}

