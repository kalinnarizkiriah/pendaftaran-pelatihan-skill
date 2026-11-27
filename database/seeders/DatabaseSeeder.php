<?php

namespace Database\Seeders;

use App\Models\Instruktur;
use App\Models\Kategori;
use App\Models\Pelatihan;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Akun Admin
        User::firstOrCreate(
            ['email' => 'admin@pelatihan.test'],
            [
                'name' => 'Admin Lembaga',
                'password' => 'kalincantikbangetheheheaamiin',
                'role' => 'Admin',
                'status' => 'Aktif',
            ]
        );

        // 2. Akun & Profil Instruktur 1
        $userInstruktur1 = User::firstOrCreate(
            ['email' => 'instruktur1@pelatihan.test'],
            [
                'name' => 'Budi Santoso',
                'password' => 'instrukturkalinna01',
                'role' => 'Instruktur',
                'status' => 'Aktif',
            ]
        );

        $instruktur1 = Instruktur::firstOrCreate(
            ['user_id' => $userInstruktur1->id],
            [
                'bio' => 'Praktisi pengembangan aplikasi web dan database.',
                'keahlian' => 'Fullstack Web Development',
                'no_telepon' => '081234567890',
            ]
        );

        // 3. Akun & Profil Instruktur 2 (untuk pelatihan berikutnya)
        $userInstruktur2 = User::firstOrCreate(
            ['email' => 'instruktur2@pelatihan.test'],
            [
                'name' => 'Rina Kusuma',
                'password' => 'instrukturkalinna02',
                'role' => 'Instruktur',
                'status' => 'Aktif',
            ]
        );

        $instruktur2 = Instruktur::firstOrCreate(
            ['user_id' => $userInstruktur2->id],
            [
                'bio' => 'Spesialis antarmuka pengguna, riset UX, dan desain sistem.',
                'keahlian' => 'UI/UX Design & Visual Branding',
                'no_telepon' => '081298765432',
            ]
        );

        // 3b. Akun & Profil Instruktur 3 (pelatihan Digital Marketing)
        $userInstruktur3 = User::firstOrCreate(
            ['email' => 'instruktur3@pelatihan.test'],
            [
                'name' => 'Lina Herliani',
                'password' => 'instrukturkalinna03',
                'role' => 'Instruktur',
                'status' => 'Aktif',
            ]
        );

        $instruktur3 = Instruktur::firstOrCreate(
            ['user_id' => $userInstruktur3->id],
            [
                'bio' => 'Praktisi pemasaran digital yang berfokus pada strategi konten, iklan berbayar, dan analisis performa kampanye.',
                'keahlian' => 'Digital Marketing & Social Media',
                'no_telepon' => '081200000000',
            ]
        );

        // 4. Kategori Pelatihan
        $kategoriWeb = Kategori::updateOrCreate(
            ['nama' => 'Pemrograman Web'],
            [
                'slug' => 'pemrograman-web',
                'deskripsi' => 'Pelatihan pengembangan aplikasi web, dari dasar hingga framework modern.',
            ]
        );

        $kategoriDesain = Kategori::updateOrCreate(
            ['nama' => 'Desain Grafis'],
            [
                'slug' => 'desain-grafis',
                'deskripsi' => 'Pelatihan desain visual, UI/UX, dan branding.',
            ]
        );

        $kategoriMarketing = Kategori::updateOrCreate(
            ['nama' => 'Pemasaran Digital'],
            [
                'slug' => 'pemasaran-digital',
                'deskripsi' => 'Pelatihan strategi pemasaran online, konten, dan iklan digital.',
            ]
        );

        // 5. Program Pelatihan (masing-masing 1 instruktur berbeda)
        Pelatihan::firstOrCreate(
            ['judul' => 'Bootcamp Laravel Fundamental'],
            [
                'kategori_id' => $kategoriWeb->id,
                'instruktur_id' => $instruktur1->id,
                'harga' => 500000.00,
                'kuota' => 25,
                'tanggal_mulai' => '2026-12-01',
                'tanggal_selesai' => '2026-12-15',
                'jam_mulai' => '09:00:00',
                'jam_selesai' => '12:00:00',
                'status' => 'Dibuka',
            ]
        );

        Pelatihan::firstOrCreate(
            ['judul' => 'UI/UX Design Essentials'],
            [
                'kategori_id' => $kategoriDesain->id,
                'instruktur_id' => $instruktur2->id,
                'harga' => 350000.00,
                'kuota' => 20,
                'tanggal_mulai' => '2026-12-05',
                'tanggal_selesai' => '2026-12-18',
                'jam_mulai' => '13:00:00',
                'jam_selesai' => '15:30:00',
                'status' => 'Dibuka',
            ]
        );

        Pelatihan::firstOrCreate(
            ['judul' => 'Digital Marketing & Social Media'],
            [
                'kategori_id' => $kategoriMarketing->id,
                'instruktur_id' => $instruktur3->id,
                'harga' => 400000.00,
                'kuota' => 20,
                'tanggal_mulai' => '2026-12-10',
                'tanggal_selesai' => '2026-12-24',
                'jam_mulai' => '09:00:00',
                'jam_selesai' => '11:30:00',
                'status' => 'Dibuka',
            ]
        );
    }
}