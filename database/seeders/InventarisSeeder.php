<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class InventarisSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('inventaris')->updateOrInsert(['nama_barang' => 'Meja belajar'],
            ['jumlah' => 2, 'kondisi' => 'Baik', 'keterangan' => 'Kamar lantai 2', 'created_at' => now(), 'updated_at' => now()]);
        DB::table('inventaris')->updateOrInsert(['nama_barang' => 'Kasur'],
            ['jumlah' => 3, 'kondisi' => 'Rusak Ringan', 'keterangan' => 'Kamar lantai 1', 'created_at' => now(), 'updated_at' => now()]);
        DB::table('inventaris')->updateOrInsert(['nama_barang' => 'Lemari'],
            ['jumlah' => 1, 'kondisi' => 'Baik', 'keterangan' => 'Kamar pojok', 'created_at' => now(), 'updated_at' => now()]);
        DB::table('inventaris')->updateOrInsert(['nama_barang' => 'Kipas angin'],
            ['jumlah' => 2, 'kondisi' => 'Baik', 'keterangan' => 'Kamar lantai 2', 'created_at' => now(), 'updated_at' => now()]);
    }
}
