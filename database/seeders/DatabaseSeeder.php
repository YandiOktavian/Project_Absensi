<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Participant;
use App\Models\Attendance; // TAMBAHKAN INI
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Buat Akun Admin
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // 2. Buat Akun Peserta
        $userPeserta = User::create([
            'name' => 'Siswa PKL 1',
            'email' => 'peserta@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'peserta',
        ]);

        // 3. Buat Detail Peserta
        Participant::create([
            'user_id' => $userPeserta->id,
            'sekolah' => 'SMK Negeri 1 Bandung',
            'phone'    => '08123456789',
        ]);

        // 4. Buat Riwayat Absen Palsu (DUMMY DATA)
        Attendance::create([
            'user_id' => $userPeserta->id,
            'tanggal' => '2026-04-23',
            'jam_masuk' => '07:30:00',
            'status' => 'Hadir',
        ]);

        Attendance::create([
            'user_id' => $userPeserta->id,
            'tanggal' => '2026-04-24',
            'jam_masuk' => '08:15:00',
            'status' => 'Terlambat',
        ]);

        Attendance::create([
            'user_id' => $userPeserta->id,
            'tanggal' => date('Y-m-d'), // Tanggal hari ini
            'jam_masuk' => date('H:i:s'),
            'status' => 'Hadir',
        ]);
    }
}