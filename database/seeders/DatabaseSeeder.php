<?php

namespace Database\Seeders;

use App\Models\Kategori;
use App\Models\PeternakProfile;
use App\Models\Produk;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('password'); // semua akun contoh memakai password: password

        // --- Admin
        User::create([
            'name' => 'Admin Utama', 'email' => 'admin@panenikan.test', 'password' => $password,
            'role' => 'admin',
        ]);

        // --- Peternak + profil kolam
        $peternak = [];
        foreach ([
            ['Pak Budi', 'budi@panenikan.test', '0813 5555 0101', 'Kolam Tamalanrea', 'Tamalanrea, Makassar', 'Lele, Gurame'],
            ['Bu Sari',  'sari@panenikan.test', '0812 7777 0202', 'Kolam Biringkanaya', 'Biringkanaya, Makassar', 'Nila'],
            ['Pak Andi', 'andi@panenikan.test', '0852 1111 0303', 'Kolam Maros', 'Maros', 'Mas'],
        ] as [$nama, $email, $hp, $kolam, $lokasi, $komoditas]) {
            $u = User::create([
                'name' => $nama, 'email' => $email, 'password' => $password,
                'role' => 'peternak', 'no_hp' => $hp, 'alamat' => $lokasi,
            ]);
            PeternakProfile::create([
                'user_id' => $u->id, 'nama_kolam' => $kolam, 'lokasi' => $lokasi, 'komoditas' => $komoditas,
            ]);
            $peternak[$nama] = $u;
        }

        // --- Pembeli
        foreach ([
            ['Rina Hartati', 'rina@panenikan.test', '0812 3456 7890', 'Jl. Perintis Kemerdekaan No. 12, Makassar'],
            ['Dewi Lestari', 'dewi@panenikan.test', '0812 9999 0404', 'Jl. Pettarani No. 5, Makassar'],
        ] as [$nama, $email, $hp, $alamat]) {
            User::create([
                'name' => $nama, 'email' => $email, 'password' => $password,
                'role' => 'pembeli', 'no_hp' => $hp, 'alamat' => $alamat,
            ]);
        }

        // --- Kategori
        $kat = [];
        foreach (['Lele', 'Nila', 'Mas', 'Gurame'] as $nama) {
            $kat[$nama] = Kategori::create(['nama' => $nama]);
        }

        // --- Produk contoh [peternak, kategori, nama, harga, stok, tanggal panen]
        $produk = [
            ['Pak Budi', 'Lele',   'Ikan lele segar', 25000, 40, '2026-12-10'],
            ['Pak Budi', 'Lele',   'Lele jumbo',      27000, 25, '2026-12-12'],
            ['Pak Budi', 'Gurame', 'Ikan gurame',     35000, 20, '2026-12-22'],
            ['Bu Sari',  'Nila',   'Nila merah',      30000, 55, '2026-12-14'],
            ['Bu Sari',  'Nila',   'Nila hitam',      29000, 35, '2026-12-16'],
            ['Pak Andi', 'Mas',    'Ikan mas',        28000, 30, '2026-12-18'],
            ['Pak Andi', 'Mas',    'Mas jumbo',       32000, 18, '2026-12-20'],
        ];
        foreach ($produk as [$pt, $k, $nama, $harga, $stok, $panen]) {
            Produk::create([
                'peternak_id' => $peternak[$pt]->id,
                'kategori_id' => $kat[$k]->id,
                'nama' => $nama,
                'harga_per_kg' => $harga,
                'stok_kg' => $stok,
                'deskripsi' => $nama.' hasil budidaya lokal, dipanen langsung dari kolam.',
                'tanggal_panen' => $panen,
                'status' => 'aktif',
            ]);
        }
    }
}
