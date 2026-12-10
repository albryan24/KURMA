@php
    $ketentuan = [
        'Luruskan niat karena beribadah kepada Alloh SWT dan ikuti kegiatan pengajian malam dengan baik dan tertib.',
        'Peserta didik tidak diizinkan pulang setelah kegiatan belajar di jam terakhir (pukul 16.00 WIB). Perbekalan dapat dipersiapkan dari awal atau diantar oleh orang tua ke sekolah.',
        'Peserta didik wajib membeli makan di sekolah dengan harga Rp 12.000,- (Ayam Goreng Wikrama).',
        'Peserta didik wajib menjaga kebersihan dan kerapihan pribadi serta lingkungan, terutama ruangan tidur, dari awal sampai akhir sesuai kelompok yang telah ditentukan.',
        'Peserta didik wajib mengikuti rangkaian kegiatan pengajian dari awal sampai akhir (kepulangan) dengan tertib.',
        'Peserta didik tidak diperkenankan membawa handphone, tablet, earphone, laptop, dan barang lain yang dilarang pihak sekolah. Laptop dititipkan kepada Guru Pendamping pada pukul 17.00 setelah diberi label pemilik, lalu diambil kembali saat kepulangan.',
        'Peserta didik wajib membawa perlengkapan ibadah dan alat mandi masing-masing. Putra: baju koko/gamis/baju muslim (bukan seragam sekolah), sarung, dan sandal. Putri: mukena, baju gamis/muslimah (bukan seragam sekolah), dan sandal.',
        'Peserta didik yang belum memiliki SIM tidak diizinkan membawa kendaraan bermotor.',
    ];

    $acara = [
        ['17.00–17.30', 'Pendataan dan persiapan', 'Ruang tidur, masjid/balaikrida', 'Guru Pendamping dan Tim KURMA', 'Guru Pendamping dan Tim KURMA berjaga di ruang tidur serta pintu gerbang untuk memastikan siswa tidak pulang dan tidak membawa makanan atau benda yang dilarang sekolah.'],
        ['17.30–18.15', 'Persiapan dan pelaksanaan salat Magrib berjamaah', 'Masjid/balaikrida', 'Pemateri, Pendamping, Tim KURMA, dan peserta', 'Pastikan peserta memakai alas kaki dan pakaian muslim (bukan seragam sekolah). Tim KURMA dan peserta mempersiapkan konsumsi makan malam.'],
        ['18.15–19.00', 'Istirahat dan makan malam', 'Koridor sekolah dan kantin', 'Peserta', 'Guru Pendamping dan Tim KURMA memantau agar kegiatan makan tertib, bersih, rapi, dan tepat waktu.'],
        ['19.00–21.30', 'Salat Isya berjamaah, tausiah, dan doa bersama', 'Masjid/balaikrida', 'Pemateri, Pendamping, Tim KURMA, dan peserta', 'Peserta didik diperkenankan membawa tumbler berisi air mineral selama doa bersama dan tausiah.'],
        ['21.30–22.00', 'Istirahat dan persiapan tidur', 'Ruang tidur sesuai jadwal', 'Peserta', 'Setiap ruang memiliki penanggung jawab dari Guru Pendamping dan Tim KURMA untuk memudahkan pendataan kehadiran dan menjaga kebersihan.'],
        ['22.00–03.00', 'Tidur', 'Ruang tidur sesuai jadwal', 'Peserta', 'Pastikan tidak ada kegiatan pada pukul 23.00.'],
        ['03.00–05.30', 'Salat Tahajud berjamaah, salat Subuh, dan tausiah pagi', 'Masjid/balaikrida', 'Pemateri, Pendamping, Tim KURMA, dan peserta', 'Guru Pendamping dan Tim KURMA memastikan siswa hadir di tempat kegiatan. Peserta tidak diizinkan berada di luar masjid/balaikrida selama kegiatan berlangsung.'],
        ['05.30–06.00', 'Piket kebersihan dan kepulangan', 'Ruang tidur, masjid/balaikrida', 'Pemateri, Pendamping, Tim KURMA, dan peserta', 'Tidak pulang sebelum semua ruangan dan lingkungan bersih dan rapi. Guru Pendamping menandatangani BKP dan menginput kehadiran ke tautan yang disiapkan kesiswaan.'],
    ];
@endphp

<style>
    .aturan-card { border: 1px solid #e1e7e3; border-radius: 12px; background: #fff; }
    .aturan-number { width: 28px; height: 28px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; flex: 0 0 28px; color: #174a35; background: #edf2ee; font-weight: 700; font-size: .82rem; }
    .acara-table th { white-space: nowrap; color: #53635a; background: #f4f6f4; font-size: .76rem; font-weight: 700; text-transform: uppercase; letter-spacing: .02em; }
    .acara-table td { min-width: 115px; vertical-align: top; line-height: 1.5; }
    .acara-table td:last-child { min-width: 260px; }
    @media (max-width: 767.98px) { .acara-table td:last-child { min-width: 230px; } }
</style>

<section class="card border-0 shadow-sm mb-4" style="border-radius:14px;">
    <div class="card-body p-3 p-md-4">
        <h2 class="h5 fw-bold mb-3"><i class="fa-solid fa-list-check me-2" style="color:#286044;"></i>A. Ketentuan Umum</h2>
        <ol class="list-unstyled d-grid gap-3 mb-0">
            @foreach($ketentuan as $aturan)
                <li class="d-flex gap-3 align-items-start">
                    <span class="aturan-number">{{ $loop->iteration }}</span>
                    <span class="text-secondary" style="line-height:1.6;">{{ $aturan }}</span>
                </li>
            @endforeach
        </ol>
    </div>
</section>

<section class="card border-0 shadow-sm" style="border-radius:14px;">
    <div class="card-body p-3 p-md-4">
        <h2 class="h5 fw-bold mb-1"><i class="fa-regular fa-clock me-2" style="color:#286044;"></i>B. Susunan Acara Kegiatan Pengajian Malam</h2>
        <p class="text-muted small mb-3">Waktu dan petunjuk pelaksanaan kegiatan.</p>
        <div class="table-responsive">
            <table class="table table-bordered acara-table mb-0" id="table-tata-tertib-acara">
                <thead>
                    <tr><th>No.</th><th>Waktu</th><th>Kegiatan</th><th>Tempat</th><th>Pelaksana</th><th>Keterangan</th></tr>
                </thead>
                <tbody>
                    @foreach($acara as $baris)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            @foreach($baris as $isi)
                                <td>{{ $isi }}</td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</section>

@push('scripts')
<script>
    $(document).ready(function() {
        if ($.fn.DataTable) {
            $('#table-tata-tertib-acara').DataTable({
                paging: false,
                info: false,
                searching: false,
                language: {
                    emptyTable: 'Belum ada susunan acara.'
                }
            });
        }
    });
</script>
@endpush
