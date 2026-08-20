<?php

namespace Database\Seeders;

use App\Models\Anggota;
use App\Models\Berita;
use App\Models\Buku;
use App\Models\Informasi;
use App\Models\Kategori;
use App\Models\Layanan;
use App\Models\ProfilPerpustakaan;
use App\Models\Pustakawan;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@perpustakaan.sch.id'],
            ['name' => 'Admin Perpustakaan', 'password' => 'password', 'role' => 'admin']
        );

        ProfilPerpustakaan::query()->updateOrCreate([], [
            'nama_perpustakaan' => 'Perpustakaan SMP Negeri 8 Kendari',
            'nama_sekolah' => 'SMP Negeri 8 Kendari',
            'sambutan' => 'Selamat datang di Perpustakaan Digital SMP Negeri 8 Kendari. Membaca adalah jendela dunia — temukan koleksi buku terbaik kami dan kembangkan wawasanmu.',
            'alamat' => 'Jl. Sultan Hasanuddin, Kendari, Sulawesi Tenggara',
            'telepon' => '(0401) 3123456',
            'email' => 'perpustakaan@smpn8kendari.sch.id',
            'jam_operasional' => 'Senin - Jumat, 07.00 - 15.00 WITA',
            'lama_pinjam_hari' => 7,
            'denda_per_hari' => 500,
        ]);

        $kategoriList = [
            'Fisika', 'Matematika', 'Biologi', 'Kimia', 'Bahasa Indonesia',
            'Bahasa Inggris', 'IPS', 'Sejarah', 'Pendidikan Agama',
            'Informatika', 'Seni', 'Olahraga', 'Novel', 'Referensi', 'Lainnya',
        ];
        $kategoris = collect($kategoriList)->mapWithKeys(function ($nama) {
            $kategori = Kategori::query()->updateOrCreate(
                ['slug' => Str::slug($nama)],
                ['nama_kategori' => $nama]
            );

            return [$nama => $kategori];
        });

        Pustakawan::query()->updateOrCreate(
            ['nama' => 'Admin Perpustakaan'],
            ['user_id' => $admin->id, 'jabatan' => 'Kepala Perpustakaan', 'no_hp' => '081234567890']
        );

        $bukuSeed = [
            ['Fisika SMP Kelas VIII', 'Fisika', 'Drs. Budi Santoso', 'Erlangga', 2021, 'A1', 5],
            ['Matematika Dasar', 'Matematika', 'Dr. Siti Aminah', 'Grafindo', 2022, 'A2', 6],
            ['Biologi Umum', 'Biologi', 'Prof. Hendra Wijaya', 'Yudhistira', 2020, 'A3', 4],
            ['Kimia Terapan', 'Kimia', 'Dr. Rina Marlina', 'Erlangga', 2021, 'A3', 3],
            ['Tata Bahasa Indonesia', 'Bahasa Indonesia', 'Sutrisno, S.Pd', 'Balai Pustaka', 2019, 'B1', 8],
            ['English Grammar in Use', 'Bahasa Inggris', 'Raymond Murphy', 'Cambridge', 2020, 'B2', 5],
            ['Sejarah Nusantara', 'Sejarah', 'Prof. Ahmad Yani', 'Gramedia', 2018, 'C1', 4],
            ['Algoritma & Pemrograman', 'Informatika', 'Ir. Denny Kurnia', 'Informatika Press', 2023, 'D1', 6],
            ['Laskar Pelangi', 'Novel', 'Andrea Hirata', 'Bentang Pustaka', 2005, 'E1', 10],
            ['Kamus Besar Bahasa Indonesia', 'Referensi', 'Tim Penyusun', 'Balai Pustaka', 2016, 'F1', 2],
        ];

        foreach ($bukuSeed as $i => [$judul, $kategoriNama, $penulis, $penerbit, $tahun, $rak, $stok]) {
            Buku::query()->updateOrCreate(
                ['kode_buku' => 'BK'.str_pad((string) ($i + 1), 4, '0', STR_PAD_LEFT)],
                [
                    'kategori_id' => $kategoris[$kategoriNama]->id,
                    'judul' => $judul,
                    'penulis' => $penulis,
                    'penerbit' => $penerbit,
                    'tahun_terbit' => $tahun,
                    'rak' => $rak,
                    'stok' => $stok,
                    'status' => 'tersedia',
                ]
            );
        }

        $anggotaSeed = [
            ['AGT001', '2024001', 'Andi Pratama', 'VIII A', 'L'],
            ['AGT002', '2024002', 'Siti Nurhaliza', 'VIII B', 'P'],
            ['AGT003', '2024003', 'Budi Setiawan', 'IX A', 'L'],
        ];
        foreach ($anggotaSeed as [$idAnggota, $nis, $nama, $kelas, $jk]) {
            Anggota::query()->updateOrCreate(
                ['id_anggota' => $idAnggota],
                ['nis' => $nis, 'nama' => $nama, 'kelas' => $kelas, 'jenis_kelamin' => $jk]
            );
        }

        $layananSeed = [
            ['Peminjaman Buku', 'bi-journal-bookmark', 'Pinjam koleksi buku dengan mudah dan cepat.'],
            ['Baca di Tempat', 'bi-book', 'Ruang baca nyaman untuk siswa dan guru.'],
            ['Ruang Diskusi', 'bi-people', 'Fasilitas ruang diskusi kelompok belajar.'],
            ['Konsultasi Pustakawan', 'bi-chat-dots', 'Bantuan pencarian referensi oleh pustakawan.'],
        ];
        foreach ($layananSeed as [$nama, $icon, $deskripsi]) {
            Layanan::query()->updateOrCreate(['nama_layanan' => $nama], ['icon' => $icon, 'deskripsi' => $deskripsi]);
        }

        Informasi::query()->updateOrCreate(
            ['judul' => 'Jam Operasional & Tata Tertib'],
            ['konten' => 'Perpustakaan buka Senin-Jumat pukul 07.00-15.00 WIB. Batas peminjaman maksimal 7 hari. Jaga ketenangan dan kebersihan ruang baca.', 'status' => 'published']
        );

        Berita::query()->updateOrCreate(
            ['slug' => 'penambahan-koleksi-buku-baru'],
            [
                'judul' => 'Penambahan Koleksi Buku Baru',
                'ringkasan' => 'Perpustakaan menambah puluhan judul buku baru di berbagai kategori.',
                'konten' => 'Perpustakaan sekolah kembali menambah koleksi buku baru dari berbagai kategori untuk mendukung kegiatan belajar siswa. Silakan kunjungi katalog untuk melihat judul-judul terbaru.',
                'status' => 'published',
                'tanggal' => now(),
            ]
        );
    }
}
