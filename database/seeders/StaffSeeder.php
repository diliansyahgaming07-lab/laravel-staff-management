<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StaffSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['nip' => '001', 'name' => 'Ahmad Rofi', 'gender' => 'L', 'alamat' => 'Jl. Merdeka No 1', 'email' => 'ahmad@email.com'],
            ['nip' => '002', 'name' => 'Siti Aisyah', 'gender' => 'P', 'alamat' => 'Jl. Sudirman No 2', 'email' => 'siti@email.com'],
            ['nip' => '003', 'name' => 'Budi Santoso', 'gender' => 'L', 'alamat' => 'Jl. Thamrin No 3', 'email' => 'budi@email.com'],
            ['nip' => '004', 'name' => 'Dewi Kartika', 'gender' => 'P', 'alamat' => 'Jl. Kuningan No 4', 'email' => 'dewi@email.com'],
            ['nip' => '005', 'name' => 'Eko Prasetyo', 'gender' => 'L', 'alamat' => 'Jl. Gatot Subroto No 5', 'email' => 'eko@email.com'],
            ['nip' => '006', 'name' => 'Rina Melati', 'gender' => 'P', 'alamat' => 'Jl. Rasuna Said No 6', 'email' => 'rina@email.com'],
        ];

        foreach ($data as $item) {
            DB::table('staff')->insert([
                'nip' => $item['nip'],
                'name' => $item['name'],
                'gender' => $item['gender'],
                'alamat' => $item['alamat'],
                'email' => $item['email'],
                'foto' => '',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}