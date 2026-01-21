<?php

namespace Database\Seeders;

use App\Models\Dosen;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // buat akun dummy (palsu) ke tabel users
        User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@tes.com',
            'password' => Hash::make('12345'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
