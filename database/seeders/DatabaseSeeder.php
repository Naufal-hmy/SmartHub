<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Tambah Data Pengguna (User/Peminjam)
        $user1 = User::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            ['name' => 'Administrator', 'password' => bcrypt('password'), 'role' => 'admin']
        );
        $user2 = User::updateOrCreate(
            ['email' => 'member@gmail.com'],
            ['name' => 'Anggota Kreatif', 'password' => bcrypt('password'), 'role' => 'member']
        );

        // 2. Tambah Data Peralatan dan Ruangan Studio
        $equip1 = \App\Models\Equipment::updateOrCreate(
            ['name' => 'Ruang Podcast A'],
            ['description' => 'Ruangan kedap suara lengkap dengan 2 mic condenser', 'status' => 'available']
        );
        $equip2 = \App\Models\Equipment::updateOrCreate(
            ['name' => 'Kamera Sony A7III'],
            ['description' => 'Kamera mirrorless full-frame', 'status' => 'available']
        );
        $equip3 = \App\Models\Equipment::updateOrCreate(
            ['name' => 'Studio Foto Utama'],
            ['description' => 'Studio luas dengan lighting set lengkap', 'status' => 'available']
        );

        // 3. Tambah Data Jadwal Peminjaman (Opsional, agar tidak kosong)
        \App\Models\Booking::updateOrCreate(
            ['user_id' => $user2->id, 'equipment_id' => $equip1->id],
            [
                'start_time' => now()->addDays(1)->setTime(10, 0),
                'end_time' => now()->addDays(1)->setTime(12, 0),
                'checked_in_at' => null
            ]
        );
    }
}
