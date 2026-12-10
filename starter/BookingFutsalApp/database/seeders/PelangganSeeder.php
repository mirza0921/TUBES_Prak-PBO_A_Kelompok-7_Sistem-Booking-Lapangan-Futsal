<?php

namespace Database\Seeders;

use App\Models\Pelanggan;
use Illuminate\Database\Seeder;

class PelangganSeeder extends Seeder
{
    public function run(): void
    {
        $daftar = [
            ['nama' => 'Rizky Pratama', 'no_hp' => '081200000001'],
            ['nama' => 'Dimas Saputra', 'no_hp' => '081200000002'],
            ['nama' => 'Salsabila Putri', 'no_hp' => '081200000003'],
            ['nama' => 'Fajar Nugroho', 'no_hp' => '081200000004'],
            ['nama' => 'Nadia Firdaus', 'no_hp' => '081200000005'],
        ];

        foreach ($daftar as $pelanggan) {
            Pelanggan::firstOrCreate(['no_hp' => $pelanggan['no_hp']], $pelanggan);
        }
    }
}