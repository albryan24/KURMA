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
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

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
            'password' => ['required', 'min:8', 'max:12', 'confirmed'],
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
            'password.max' => 'Password maksimal 12 karakter.',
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
        if (filter_var($credentials['email'], FILTER_VALIDATE_EMAIL)) {
            $loginType = 'email';
        } else {
            $loginType = 'nis';
        }   
        $authAttempt = [
            $loginType => $credentials['email'],
            'password' => $credentials['password'],
        ];

        if (Auth::attempt($authAttempt)) {
            $request->session()->regenerate();

            // Redirect berdasarkan peran (role), kembali ke halaman yang dituju jika ada
            if (Auth::user()->role == 'admin') {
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

    // Menampilkan beranda untuk pengguna.
    public function home()
    {
        $user = Auth::user();

        // Mengambil data untuk ringkasan beranda.
        $totalAnggota = User::where('role', '!=', 'admin')->count();
        $kajianBulanIni = Jadwal::whereMonth('tanggal', date('m'))->whereYear('tanggal', date('Y'))->count();

        // Data kehadiran & pesanan makanan
        if ($user) {
            $totalAbsensiUser = Absensi::where('user_id', $user->id)->count();
            $totalHadirUser = Absensi::where('user_id', $user->id)->where('status', 'hadir')->count();
            if ($totalAbsensiUser > 0) {
                $kehadiranPersen = round(($totalHadirUser / $totalAbsensiUser) * 100);
            } else {
                $kehadiranPersen = null;
            }

            // Pesanan makanan untuk rombel santri
            $pesananTerakhir = PesananMakan::where('rombel_id', $user->rombel_id)->latest()->first();
            if ($pesananTerakhir) {
                $pesananMakanan = $pesananTerakhir->jumlah;
            } else {
                $pesananMakanan = 0;
            }
        } else {
            // Nilai default untuk tamu / pengunjung umum yang belum login
            $kehadiranPersen = null;
            $pesananMakanan = 0;
            foreach (PesananMakan::all() as $pesananItem) {
                $pesananMakanan += $pesananItem->jumlah;
            }
        }

        // Mengambil jadwal yang akan datang.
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

        // Mengambil lima jadwal terbaru.
        $jadwals = Jadwal::with('ustadz')->orderBy('tanggal', 'desc')->limit(5)->get();

        // Mengambil pengumuman terbaru.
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

    // Menampilkan daftar jadwal pengajian.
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

        if ($status == 'selesai') {
            // Status selesai juga mencakup jadwal yang waktunya sudah lewat.
            $query->where(function ($q) {
                $q->where('status', 'selesai')
                    ->orWhereDate('tanggal', '<', now()->toDateString())
                    ->orWhere(function ($hariIni) {
                        $hariIni->whereDate('tanggal', now()->toDateString())
                            ->where('waktu_selesai', '<', now()->format('H:i:s'));
                    });
            });
        } elseif ($status == 'akan_datang') {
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

    // Menampilkan profil pengguna yang sedang login.
    public function profile()
    {
        $user = Auth::user();
        $jurusanRombel = Rombel::JURUSAN_OPTIONS;
        $selectedJurusan = old('jurusan');
        $selectedTingkat = old('tingkat');

        if ($user->rombel && preg_match('/^(.+?)\s+(X|XI|XII)-(\d+)$/', $user->rombel->nama, $match)) {
            if (! $selectedJurusan) {
                $selectedJurusan = $match[1] . ' ' . $match[3];
            }
            if (! $selectedTingkat) {
                $selectedTingkat = $match[2];
            }
        } elseif ($user->rombel && preg_match('/^(.+?)\s+(\d+)$/', $user->rombel->nama, $match)) {
            if (! $selectedJurusan) {
                $selectedJurusan = $match[1] . ' ' . $match[2];
            }
            if (! $selectedTingkat) {
                $mapTingkat = ['10' => 'X', '11' => 'XI', '12' => 'XII'];
                if (isset($mapTingkat[$user->kelas])) {
                    $selectedTingkat = $mapTingkat[$user->kelas];
                }
            }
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
        $fotoLama = $user->foto;
        $user->foto = $this->simpanFotoProfil($user, $request->file('foto'));
        $user->save();
        $this->hapusFotoProfilLama($fotoLama);

        return response()->json([
            'success' => true,
            'message' => 'Foto profil berhasil diperbarui!',
            'foto' => asset($user->foto)
        ]);
    }

    // Memperbarui profil pengguna.
    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $aturanWajib = 'required';
        if ($user->role == 'admin') {
            $aturanWajib = 'nullable';
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email,' . $user->id],
            'nis' => ['nullable', 'string', 'max:8', 'unique:users,nis,' . $user->id],
            'kelas' => ['nullable', 'string', 'max:50'],
            'jurusan' => [$aturanWajib, 'in:' . implode(',', Rombel::JURUSAN_OPTIONS)],
            'tingkat' => [$aturanWajib, 'in:X,XI,XII'],
            'password' => ['nullable', 'min:8', 'max:12', 'confirmed'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.unique' => 'Email sudah digunakan oleh akun lain.',
            'password.min' => 'Password baru minimal 8 karakter.',
            'password.max' => 'Password baru maksimal 12 karakter.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
            'foto.image' => 'File foto profil harus berupa gambar.',
            'foto.max' => 'Ukuran foto maksimal 5MB.',
        ]);

        $fotoLama = null;
        if ($request->hasFile('foto')) {
            $fotoLama = $user->foto;
            $user->foto = $this->simpanFotoProfil($user, $request->file('foto'));
        }

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        if (isset($validated['nis']) && trim($validated['nis']) != '') {
            $user->nis = trim($validated['nis']);
        } else {
            $user->nis = null;
        }
        if ($request->filled('kelas')) $user->kelas = $validated['kelas'];
        if ($user->role != 'admin' && !empty($validated['jurusan'])) {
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
        $this->hapusFotoProfilLama($fotoLama);

        // kirim respons JSON kalau update profil dipanggil via AJAX
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Profil dan informasi akun Anda berhasil diperbarui!',
                'foto' => asset($user->foto)
            ]);
        }

        return redirect()->back()->with('success', 'Profil dan informasi akun Anda berhasil diperbarui!');
    }

    // Simpan foto di storage public agar mengikuti pola upload Laravel.
    private function simpanFotoProfil(User $user, UploadedFile $foto): string
    {
        $namaFoto = 'avatar_' . $user->id . '_' . time() . '.' . $foto->getClientOriginalExtension();
        Storage::disk('public')->putFileAs('uploads/photos', $foto, $namaFoto);

        return 'storage/uploads/photos/' . $namaFoto;
    }

    // Hapus foto lama dari lokasi lama maupun storage public.
    private function hapusFotoProfilLama(?string $foto): void
    {
        if (!$foto) {
            return;
        }

        if (str_starts_with($foto, 'storage/')) {
            Storage::disk('public')->delete(substr($foto, 8));
        } elseif (str_starts_with($foto, 'uploads/photos/')) {
            File::delete(public_path($foto));
        }
    }

    // Menampilkan dashboard admin.
    public function adminDashboard()
    {
        $user = Auth::user();

        // Mengambil jumlah data untuk ringkasan dashboard.
        $totalSantri = User::where('role', '!=', 'admin')->count();
        $kajianBulanIni = Jadwal::whereMonth('tanggal', date('m'))->whereYear('tanggal', date('Y'))->count();
        $totalPesananPorsi = 0;
        foreach (PesananMakan::all() as $pesananItem) {
            $totalPesananPorsi += $pesananItem->jumlah;
        }
        $pertanyaanBelumDijawab = Pertanyaan::whereDoesntHave('jawabans')->count();
        $totalNotulensi = Notulensi::count();

        // Mengambil jadwal terdekat.
        $kajianAktif = Jadwal::with('ustadz')
            ->where('status', 'akan_datang')
            ->orderBy('tanggal', 'asc')
            ->first();
        if (! $kajianAktif) {
            $kajianAktif = Jadwal::with('ustadz')->latest('tanggal')->first();
        }

        // Statistik Presensi Sesi Tersebut
        $totalAbsenHadir = 0;
        $persenAbsen = 0;
        if ($kajianAktif) {
            $totalAbsenHadir = Absensi::where('jadwal_id', $kajianAktif->id)->where('status', 'hadir')->count();
            if ($totalSantri > 0) {
                $persenAbsen = round(($totalAbsenHadir / $totalSantri) * 100);
            }
        }

        // Mengambil lima jadwal terbaru.
        $jadwals = Jadwal::with('ustadz')->orderBy('tanggal', 'desc')->limit(5)->get();

        // Mengambil pertanyaan yang belum dijawab.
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

