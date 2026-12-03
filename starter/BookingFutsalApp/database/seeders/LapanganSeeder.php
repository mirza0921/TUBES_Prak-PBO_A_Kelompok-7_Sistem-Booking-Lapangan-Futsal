<?php

namespace Database\Seeders;

use App\Models\Lapangan;
use Illuminate\Database\Seeder;

class LapanganSeeder extends Seeder
{
    public function run(): void
    {
        $daftar = [
            ['nama' => 'Lapangan A', 'jenis' => 'Vinyl Indoor', 'harga_per_jam' => 150000],
            ['nama' => 'Lapangan B', 'jenis' => 'Rumput Sintetis', 'harga_per_jam' => 120000],
            ['nama' => 'Lapangan C', 'jenis' => 'Vinyl Outdoor', 'harga_per_jam' => 100000],
        ];

        foreach ($daftar as $lapangan) {
            Lapangan::firstOrCreate(['nama' => $lapangan['nama']], $lapangan);
        }
    }
}