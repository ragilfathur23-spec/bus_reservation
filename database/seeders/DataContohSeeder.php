<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Bus;
use App\Models\Tipe;
use App\Models\Jadwal;
use App\Models\Pengguna;
use App\Models\Kursi;

class DataContohSeeder extends Seeder
{

    public function run(): void
    {
        $ekonomi = Tipe::create(['nama_tipe' => 'Ekonomi', 'kapasitas' => 40]);

        $bus1 = Bus::create([
            'jurusan' => 'Jakarta - Bali',
            'nomor_bus' => 'A001',
            'tipe_id' => $ekonomi->id,
        ]);

        $bus2 = Bus::create([
            'jurusan' => 'Bali - Jakarta',
            'nomor_bus' => 'A002',
            'tipe_id' => $ekonomi->id,
        ]);

        Jadwal::create([
            'bus_id' => $bus1->id,
            'waktu_keberangkatan' => '2026-12-20 08:00:00'
        ]);

        Jadwal::create([
            'bus_id' => $bus2->id,
            'waktu_keberangkatan' => '2026-12-20 08:00:00'
        ]);

        for ($i = 1; $i <= 40; $i++) {
            Kursi::create([
                'nomor_kursi' => 'A' . str_pad($i, 2, '0', STR_PAD_LEFT),
            ]);
        }

        Pengguna::create([
            'nama_pengguna' => 'John',
            'email' => 'john@example.com',
            'password' => Hash::make('john123')
        ]);
    }
}
