<?php

namespace Database\Seeders;

use App\Models\Dosen;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DosenSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Dosen::insert([
            'nama' => 'Mustazzihim',
            'nidn' => '123123d',
            'alamat' => 'Rumah',
            'hp' => '08123456789',
            'email' => 'mus@tes.com',
            'password' => Hash::make('12345'),
        ]);
    }
}
