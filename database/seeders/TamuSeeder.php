<?php

namespace Database\Seeders;

use Illuminate\Support\Str;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TamuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $names = ['Joshua Hong', 'Nibras Putri', 'Dzakiyyah Hanifa', 'Danielle Priscilla', 'John Wick'];

        foreach ($names as $name) {
            \App\Models\Tamu::create([
                'nama' => $name,
                'no_telp' => null,
                'jumlah_undangan' => 1,
                'status' => 'Belum Hadir',
                'waktu_datang' => null,
                'foto' => null,
                'token' => Str::random(10),
            ]);
        }
    }
}
