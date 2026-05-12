<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Seeder Users
        DB::table('users')->insert([
            [
                'name'       => 'Admin Toko',
                'email'      => 'admin@luxepos.com',
                'password'   => Hash::make('password'),
                'role'       => 'admin',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name'       => 'Budi Santoso',
                'email'      => 'kasir@luxepos.com',
                'password'   => Hash::make('password'),
                'role'       => 'kasir',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ]);

        // Seeder Kategori
        DB::table('kategori')->insert([
            ['nama' => 'Pakaian Luar', 'deskripsi' => 'Jaket, jas, dan pakaian luar lainnya', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['nama' => 'Rajutan', 'deskripsi' => 'Produk berbahan rajutan seperti sweater dan turtleneck', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['nama' => 'Aksesori', 'deskripsi' => 'Tas, ikat pinggang, syal, dan aksesori lainnya', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['nama' => 'Alas Kaki', 'deskripsi' => 'Sepatu, sandal, dan alas kaki lainnya', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['nama' => 'Dasar', 'deskripsi' => 'Kaos, kemeja, dan pakaian dasar', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
        ]);

        // Seeder Produk
        DB::table('produk')->insert([
            [
                'kategori_id'   => 1,
                'nama'          => 'Jas Wol Merino',
                'sku'           => 'MW-OC-NVY-042',
                'deskripsi'     => 'Jas wol merino premium untuk pria, koleksi musim dingin',
                'harga'         => 2990000,
                'stok'          => 84,
                'stok_minimum'  => 10,
                'status'        => 'aktif',
                'created_at'    => Carbon::now(),
                'updated_at'    => Carbon::now(),
            ],
            [
                'kategori_id'   => 4,
                'nama'          => 'Sepatu Sneakers Aero-Core',
                'sku'           => 'FT-SN-RED-112',
                'deskripsi'     => 'Sepatu sneakers atletis dengan teknologi Aero-Core',
                'harga'         => 1450000,
                'stok'          => 8,
                'stok_minimum'  => 10,
                'status'        => 'aktif',
                'created_at'    => Carbon::now(),
                'updated_at'    => Carbon::now(),
            ],
            [
                'kategori_id'   => 1,
                'nama'          => 'Jaket Biker Klasik',
                'sku'           => 'WW-LJ-BLK-882',
                'deskripsi'     => 'Jaket biker kulit untuk wanita, gaya klasik',
                'harga'         => 3500000,
                'stok'          => 0,
                'stok_minimum'  => 5,
                'status'        => 'aktif',
                'created_at'    => Carbon::now(),
                'updated_at'    => Carbon::now(),
            ],
            [
                'kategori_id'   => 2,
                'nama'          => 'Turtleneck Kasmir',
                'sku'           => 'UN-CS-CAM-540',
                'deskripsi'     => 'Turtleneck berbahan kasmir premium, koleksi esensial',
                'harga'         => 1800000,
                'stok'          => 152,
                'stok_minimum'  => 10,
                'status'        => 'aktif',
                'created_at'    => Carbon::now(),
                'updated_at'    => Carbon::now(),
            ],
            [
                'kategori_id'   => 3,
                'nama'          => 'Tas Weekender Kulit',
                'sku'           => 'AC-WK-BRN-015',
                'deskripsi'     => 'Tas weekender berbahan kulit premium untuk perjalanan',
                'harga'         => 6620000,
                'stok'          => 15,
                'stok_minimum'  => 5,
                'status'        => 'aktif',
                'created_at'    => Carbon::now(),
                'updated_at'    => Carbon::now(),
            ],
            [
                'kategori_id'   => 3,
                'nama'          => 'Syal Sutra Abstrak',
                'sku'           => 'AC-SF-MLT-033',
                'deskripsi'     => 'Syal sutra dengan motif abstrak eksklusif',
                'harga'         => 1345000,
                'stok'          => 6,
                'stok_minimum'  => 5,
                'status'        => 'aktif',
                'created_at'    => Carbon::now(),
                'updated_at'    => Carbon::now(),
            ],
            [
                'kategori_id'   => 5,
                'nama'          => 'Kaos Katun Organik',
                'sku'           => 'BS-CT-WHT-001',
                'deskripsi'     => 'Kaos berbahan katun organik yang nyaman dan ramah lingkungan',
                'harga'         => 695000,
                'stok'          => 200,
                'stok_minimum'  => 20,
                'status'        => 'aktif',
                'created_at'    => Carbon::now(),
                'updated_at'    => Carbon::now(),
            ],
            [
                'kategori_id'   => 2,
                'nama'          => 'Sweater Rollneck Kasmir',
                'sku'           => 'KN-SR-CAM-077',
                'deskripsi'     => 'Sweater rollneck berbahan kasmir hangat dan elegan',
                'harga'         => 3295000,
                'stok'          => 45,
                'stok_minimum'  => 10,
                'status'        => 'aktif',
                'created_at'    => Carbon::now(),
                'updated_at'    => Carbon::now(),
            ],
        ]);
    }
}
