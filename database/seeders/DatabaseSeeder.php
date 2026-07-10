<?php

namespace Database\Seeders;

use App\Models\Room;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        User::factory()->create([
            'name' => 'Admin Ruangin',
            'email' => 'admin@ruangin.com',
            'password' => Hash::make('password'),
            'nomor_identitas' => 'ADM-0001',
            'role' => 'admin',
        ]);

        User::factory()->create([
            'name' => 'Mahasiswa Test',
            'email' => 'mahasiswa@ruangin.com',
            'password' => Hash::make('password'),
            'nomor_identitas' => '1234567890',
            'role' => 'student',
        ]);

        Room::insert([
            [
                'nama_ruangan' => 'Ruang Rapat A',
                'gedung' => 'Gedung E',
                'kapasitas' => 30,
                'fasilitas' => 'AC, Proyektor, Wi-Fi, Whiteboard',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_ruangan' => 'Lab Komputer 1',
                'gedung' => 'Gedung D',
                'kapasitas' => 40,
                'fasilitas' => 'AC, 40 PC, Wi-Fi, Proyektor',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_ruangan' => 'Aula Utama',
                'gedung' => 'Gedung Teknik',
                'kapasitas' => 200,
                'fasilitas' => 'AC, Sound System, Panggung, Wi-Fi',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
