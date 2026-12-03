<?php

namespace Database\Seeders;

use App\Models\Absensi;
use App\Models\Jadwal;
use App\Models\Jawaban;
use App\Models\Notulensi;
use App\Models\Pengumuman;
use App\Models\PeriodeMakan;
use App\Models\PesananMakan;
use App\Models\Pertanyaan;
use App\Models\Rombel;
use App\Models\Ustadz;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DummyDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Data Rombel Lengkap SMK Wikrama (Sesuai Jurusan)
        $daftarRombel = [
            'PPLG 1', 'PPLG 2', 'PPLG 3', 'PPLG 4', 'PPLG 5',
            'TJKT 1', 'TJKT 2', 'TJKT 3', 'TJKT 4',
            'DKV 1', 'DKV 2', 'DKV 3', 'DKV 4',
            'MPLB 1', 'MPLB 2',
            'Pemasaran 1', 'Pemasaran 2',
            'Kuliner 1', 'Kuliner 2',
            'Perhotelan 1', 'Perhotelan 2',
        ];

        $rombelModels = [];
        foreach ($daftarRombel as $namaRombel) {
            $rombelModels[$namaRombel] = Rombel::firstOrCreate(['nama' => $namaRombel]);
        }

        $rombel1 = $rombelModels['PPLG 1'];
        $rombel2 = $rombelModels['PPLG 2'];

        // 2. Data Siswa (Termasuk Data Sesuai Figma)
        $perwakilan1 = User::updateOrCreate(
            ['email' => 'ahmad@smkwikrama.sch.id'],
            [
                'name' => 'Ahmad Fadhil',
                'nis' => '12309801',
                'kelas' => '10',
                'role' => 'siswa',
                'rombel_id' => $rombel1->id,
                'jenis_kelamin' => 'Laki-laki',
                'foto' => 'students/santri_contoh.jpg',
                'password' => Hash::make('siswa123'),
            ]
        );

        // Siswa Sesuai Desain Figma (MacBook Pro 16 - Absensi Pengajian)
        $albryen = User::updateOrCreate(
            ['email' => 'albryen@smkwikrama.sch.id'],
            [
                'name' => 'Muhammad Albryen Putra Darmawan',
                'nis' => '12301',
                'kelas' => '10',
                'role' => 'siswa',
                'rombel_id' => $rombelModels['PPLG 1']->id,
                'jenis_kelamin' => 'Laki-laki',
                'foto' => 'students/santri_contoh.jpg',
                'password' => Hash::make('siswa123'),
            ]
        );

        $raflisya = User::updateOrCreate(
            ['email' => 'raflisya@smkwikrama.sch.id'],
            [
                'name' => 'Raflisya Jeromiah F',
                'nis' => '12302',
                'kelas' => '10',
                'role' => 'siswa',
                'rombel_id' => $rombelModels['PPLG 1']->id,
                'jenis_kelamin' => 'Laki-laki',
                'password' => Hash::make('siswa123'),
            ]
        );

        $reval = User::updateOrCreate(
            ['email' => 'reval@smkwikrama.sch.id'],
            [
                'name' => 'Reval Satyavanie D.L.',
                'nis' => '12303',
                'kelas' => '11',
                'role' => 'siswa',
                'rombel_id' => $rombelModels['TJKT 2']->id,
                'jenis_kelamin' => 'Laki-laki',
                'password' => Hash::make('siswa123'),
            ]
        );

        $jessie = User::updateOrCreate(
            ['email' => 'jessie@smkwikrama.sch.id'],
            [
                'name' => 'Jessie Aulia Widjantoko',
                'nis' => '12304',
                'kelas' => '10',
                'role' => 'siswa',
                'rombel_id' => $rombelModels['PPLG 1']->id,
                'jenis_kelamin' => 'Perempuan',
                'password' => Hash::make('siswa123'),
            ]
        );

        $shafie = User::updateOrCreate(
            ['email' => 'shafie@smkwikrama.sch.id'],
            [
                'name' => 'Shafie Nabila Mahyudi',
                'nis' => '12305',
                'kelas' => '11',
                'role' => 'siswa',
                'rombel_id' => $rombelModels['DKV 1']->id,
                'jenis_kelamin' => 'Perempuan',
                'password' => Hash::make('siswa123'),
            ]
        );

        $aldo = User::updateOrCreate(
            ['email' => 'aldo@smkwikrama.sch.id'],
            [
                'name' => 'Aldo Pratama',
                'nis' => '12306',
                'kelas' => '11',
                'role' => 'siswa',
                'rombel_id' => $rombelModels['Pemasaran 2']->id,
                'jenis_kelamin' => 'Laki-laki',
                'password' => Hash::make('siswa123'),
            ]
        );

        $nabila = User::updateOrCreate(
            ['email' => 'nabila@smkwikrama.sch.id'],
            [
                'name' => 'Nabila Rahma',
                'nis' => '12307',
                'kelas' => '12',
                'role' => 'siswa',
                'rombel_id' => $rombelModels['MPLB 1']->id,
                'jenis_kelamin' => 'Perempuan',
                'password' => Hash::make('siswa123'),
            ]
        );

        $fajar = User::updateOrCreate(
            ['email' => 'fajar@smkwikrama.sch.id'],
            [
                'name' => 'Fajar Setiawan',
                'nis' => '12308',
                'kelas' => '10',
                'role' => 'siswa',
                'rombel_id' => $rombelModels['Kuliner 1']->id,
                'jenis_kelamin' => 'Laki-laki',
                'password' => Hash::make('siswa123'),
            ]
        );

        $aisyah = User::updateOrCreate(
            ['email' => 'aisyah@smkwikrama.sch.id'],
            [
                'name' => 'Siti Aisyah',
                'nis' => '12309',
                'kelas' => '12',
                'role' => 'siswa',
                'rombel_id' => $rombelModels['Perhotelan 2']->id,
                'jenis_kelamin' => 'Perempuan',
                'password' => Hash::make('siswa123'),
            ]
        );

        $dimas = User::updateOrCreate(
            ['email' => 'dimas@smkwikrama.sch.id'],
            [
                'name' => 'Dimas Prasetya',
                'nis' => '12310',
                'kelas' => '10',
                'role' => 'siswa',
                'rombel_id' => $rombelModels['PPLG 1']->id,
                'jenis_kelamin' => 'Laki-laki',
                'password' => Hash::make('siswa123'),
            ]
        );

        $siswa1 = User::updateOrCreate(
            ['email' => 'budi@smkwikrama.sch.id'],
            [
                'name' => 'Budi Santoso',
                'nis' => '12309802',
                'kelas' => '10',
                'role' => 'siswa',
                'rombel_id' => $rombel1->id,
                'jenis_kelamin' => 'Laki-laki',
                'password' => Hash::make('siswa123'),
            ]
        );

        $siswa2 = User::updateOrCreate(
            ['email' => 'siti@smkwikrama.sch.id'],
            [
                'name' => 'Siti Nurhaliza',
                'nis' => '12309803',
                'kelas' => '11',
                'role' => 'siswa',
                'rombel_id' => $rombel2->id,
                'jenis_kelamin' => 'Perempuan',
                'password' => Hash::make('siswa123'),
            ]
        );

        // 3. Data Ustadz
        $ustadz1 = Ustadz::firstOrCreate(
            ['nama' => 'Ustadz Hilman Fauzi, M.Pd'],
            [
                'bio' => 'Dai Muda Nasional, Pendiri Sahabat Hijrah & Pengisi Kajian Remaja Islami.',
                'foto' => null,
            ]
        );

        $ustadz2 = Ustadz::firstOrCreate(
            ['nama' => 'Ustadz Adi Hidayat, Lc., M.A.'],
            [
                'bio' => 'Ulama dan Dai Ahli Hadits dan Fiqih Islam.',
                'foto' => null,
            ]
        );

        // 4. Data Jadwal Pengajian
        $jadwal1 = Jadwal::firstOrCreate(
            ['tema' => 'Menjadi Remaja Qurani di Era Digital'],
            [
                'tanggal' => date('Y-m-d'),
                'waktu_mulai' => '18:20:00',
                'waktu_selesai' => '21:00:00',
                'ustadz_id' => $ustadz1->id,
                'tempat' => 'Masjid Al-Ikram SMK Wikrama',
                'status' => 'akan_datang',
            ]
        );

        $jadwal2 = Jadwal::firstOrCreate(
            ['tema' => 'Adab Menuntut Ilmu dan Berbakti pada Orang Tua'],
            [
                'tanggal' => date('Y-m-d', strtotime('-7 days')),
                'waktu_mulai' => '19:30:00',
                'waktu_selesai' => '21:00:00',
                'ustadz_id' => $ustadz2->id,
                'tempat' => 'Masjid Al-Ikram SMK Wikrama',
                'status' => 'selesai',
            ]
        );

        // 5. Data Pengumuman
        Pengumuman::firstOrCreate(
            ['judul' => 'Tata Tertib Pengajian Malam Wikrama'],
            [
                'isi' => 'Seluruh santri dan siswa wajib mengenakan baju koko putih/gamis sopan, membawa Al-Quran, dan hadir 15 menit sebelum adzan Isya berkumandang.',
                'tanggal' => date('Y-m-d'),
            ]
        );

        Pengumuman::firstOrCreate(
            ['judul' => 'Batas Pengumpulan Dana & Pesanan Makan Malam'],
            [
                'isi' => 'Perwakilan rombel dimohon menginput rekap pemesanan makan malam pengajian paling lambat hari Kamis pukul 15.00 WIB.',
                'tanggal' => date('Y-m-d'),
            ]
        );

        // 6. Periode Makan & Pesanan Makan
        $periode = PeriodeMakan::firstOrCreate(
            ['tanggal_buka' => date('Y-m-d', strtotime('-2 days'))],
            [
                'tanggal_tutup' => date('Y-m-d', strtotime('+2 days')),
                'batas_input' => '15:00:00',
                'menu_makanan' => 'Nasi Ayam Bakar Madu + Tahu Tempe & Sambal Lalapan',
            ]
        );

        PesananMakan::firstOrCreate(
            [
                'user_id' => $perwakilan1->id,
                'rombel_id' => $rombel1->id,
                'periode_makan_id' => $periode->id,
            ],
            [
                'jumlah' => 32,
                'catatan' => 'Menu ayam bakar, 2 porsi tidak pedas.',
            ]
        );

        // 7. Data Notulensi Kajian (beberapa data dummy)
        Notulensi::firstOrCreate(
            ['judul' => 'Pentingnya Adab Sebelum Ilmu'],
            [
                'ustadz_id' => $ustadz2->id,
                'kategori' => 'Akhlak & Adab',
                'tanggal' => date('Y-m-d', strtotime('-7 days')),
                'ringkasan' => 'Ilmu tanpa adab ibarat api tanpa kayu bakar. Ulama terdahulu mempelajari adab selama puluhan tahun sebelum memperdalam hadits dan fiqih. Imam Malik berkata: "Pelajarilah adab sebelum kalian mempelajari ilmu." Ini bukan sekadar kata-kata, melainkan minhaj (manhaj) yang telah terbukti melahirkan generasi ulama besar.',
                'poin_penting' => "1. Menghormati guru dan orang tua adalah kunci keberkahan ilmu.\n2. Menjaga lisan dan pergaulan di era media sosial.\n3. Niat menuntut ilmu semata-mata mencari ridho Allah SWT.\n4. Ilmu yang bermanfaat adalah ilmu yang diamalkan dan diajarkan kepada orang lain.",
                'file_path' => null,
            ]
        );

        Notulensi::firstOrCreate(
            ['judul' => 'Tafsir Surat Al-Kahfi (Bagian 1): Pelajaran dari Pemuda Ashabul Kahfi'],
            [
                'ustadz_id' => $ustadz1->id,
                'kategori' => 'Tafsir',
                'tanggal' => date('Y-m-d', strtotime('-14 days')),
                'ringkasan' => 'Surat Al-Kahfi adalah surat yang sangat dianjurkan untuk dibaca setiap Jumat. Kisah Ashabul Kahfi mengajarkan kita tentang keteguhan iman di tengah tekanan penguasa yang zalim. Pemuda-pemuda yang bersembunyi di gua tersebut adalah teladan bagi generasi muda Muslim yang hidup di era modern penuh godaan dan fitnah.',
                'poin_penting' => "1. Membaca Surat Al-Kahfi setiap Jumat melindungi diri dari fitnah Dajjal.\n2. Pemuda yang istiqomah dalam iman lebih berharga dari seluruh isi dunia.\n3. Berteman dengan orang-orang sholeh adalah bentuk perlindungan iman.\n4. Doa adalah senjata utama seorang mukmin dalam menghadapi kesulitan.",
                'file_path' => null,
            ]
        );

        Notulensi::firstOrCreate(
            ['judul' => 'Fiqih Sholat: Hal-Hal yang Membatalkan dan Makruh dalam Sholat'],
            [
                'ustadz_id' => $ustadz2->id,
                'kategori' => 'Fiqih',
                'tanggal' => date('Y-m-d', strtotime('-21 days')),
                'ringkasan' => 'Sholat adalah tiang agama. Memahami hal-hal yang membatalkan sholat dan perkara yang makruh di dalamnya sangat penting agar ibadah sholat kita sah dan sempurna di hadapan Allah SWT. Kajian ini membahas secara rinci berdasarkan kitab Fiqih Imam Syafi\'i yang banyak dianut masyarakat Indonesia.',
                'poin_penting' => "1. Sholat batal jika: berbicara dengan sengaja, berhadas, aurat terbuka, dan bergerak banyak tanpa uzur.\n2. Makruh dalam sholat: menoleh tanpa keperluan, menutup mulut dengan kain, dan sholat dalam keadaan sangat lapar atau ingin buang air.\n3. Imam wajib meluruskan shaf sebelum memulai takbiratul ihram.\n4. Makmum yang tertinggal ruku wajib mengikuti imam dan tidak menambah rakaat.",
                'file_path' => null,
            ]
        );

        Notulensi::firstOrCreate(
            ['judul' => 'Mengenal Sirah Nabi Muhammad SAW: Masa Kecil hingga Kenabian'],
            [
                'ustadz_id' => $ustadz1->id,
                'kategori' => 'Sirah Nabawiyah',
                'tanggal' => date('Y-m-d', strtotime('-28 days')),
                'ringkasan' => 'Sirah Nabi Muhammad SAW adalah sumber inspirasi terbaik bagi setiap Muslim. Beliau lahir pada tahun Gajah, 12 Rabiul Awwal, di kota Makkah. Masa kecil beliau penuh dengan ujian: ditinggal ayah sebelum lahir, ditinggal ibu di usia 6 tahun, lalu diasuh kakek Abdul Muthalib yang wafat 2 tahun kemudian. Namun semua itu justru membentuk karakter beliau menjadi pribadi yang sabar, jujur, dan amanah.',
                'poin_penting' => "1. Nabi Muhammad SAW mendapat gelar Al-Amin (yang terpercaya) sejak sebelum kenabian.\n2. Peristiwa pembelahan dada (syaqqus shadr) adalah persiapan Allah untuk misi kenabian.\n3. Khadijah RA adalah wanita pertama yang beriman kepada Nabi dan merupakan teladan istri sholehah.\n4. Generasi muda harus mempelajari sirah agar memiliki role model yang hakiki.",
                'file_path' => null,
            ]
        );

        // 8. Data Pertanyaan & Jawaban
        $pertanyaan1 = Pertanyaan::firstOrCreate(
            ['isi' => 'Bagaimana cara menjaga keistiqomahan sholat tahajud di tengah kesibukan tugas sekolah?'],
            [
                'user_id' => $siswa1->id,
                'kategori' => 'Ibadah',
                'is_anonim' => false,
                'status' => 'dijawab',
            ]
        );

        Jawaban::firstOrCreate(
            ['pertanyaan_id' => $pertanyaan1->id],
            [
                'ustadz_id' => $ustadz1->id,
                'isi' => 'Mulai dari yang ringan, misalnya 2 rakaat witir atau 2 rakaat tahajud secara rutin. Hindari begadang untuk hal yang sia-sia dan pasang niat tulus sebelum tidur.',
            ]
        );

        Pertanyaan::firstOrCreate(
            ['isi' => 'Ustadz, apakah sah wudhu jika kita ragu apakah sudah buang angin atau belum?'],
            [
                'user_id' => $siswa2->id,
                'kategori' => 'Fiqih',
                'is_anonim' => true,
                'status' => 'menunggu',
            ]
        );

        // 9. Data Riwayat Absensi Jadwal Sebelumnya ($jadwal2)
        // Catatan: Untuk jadwal aktif hari ini ($jadwal1), seluruh santri berstatus awal "Belum Hadir" sampai diabsen admin.
        $dataKehadiran = [
            ['user' => $albryen, 'waktu' => '18:42:00', 'status' => 'hadir'],
            ['user' => $raflisya, 'waktu' => '18:44:00', 'status' => 'hadir'],
            ['user' => $reval, 'waktu' => null, 'status' => 'izin'],
            ['user' => $jessie, 'waktu' => '18:50:00', 'status' => 'hadir'],
            ['user' => $shafie, 'waktu' => null, 'status' => 'sakit'],
            ['user' => $aldo, 'waktu' => '19:01:00', 'status' => 'hadir'],
            ['user' => $nabila, 'waktu' => null, 'status' => 'alfa'],
            ['user' => $fajar, 'waktu' => '19:10:00', 'status' => 'hadir'],
            ['user' => $aisyah, 'waktu' => '19:12:00', 'status' => 'hadir'],
            ['user' => $dimas, 'waktu' => '19:15:00', 'status' => 'hadir'],
        ];

        foreach ($dataKehadiran as $item) {
            Absensi::firstOrCreate(
                [
                    'user_id' => $item['user']->id,
                    'jadwal_id' => $jadwal2->id,
                ],
                [
                    'waktu' => $item['waktu'],
                    'status' => $item['status'],
                ]
            );
        }
    }
}

