<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Equipment;
use App\Models\Booking;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Tambah Data Pengguna
        $admin = User::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            ['name' => 'Budi Santoso (Super Admin)', 'password' => Hash::make('password'), 'role' => 'superadmin', 'division' => 'Direksi']
        );
        $admin2 = User::updateOrCreate(
            ['email' => 'ketua@gmail.com'],
            ['name' => 'Bapak Ketua (Admin Persetujuan)', 'password' => Hash::make('password'), 'role' => 'admin', 'division' => 'Manajemen']
        );
        $member1 = User::updateOrCreate(
            ['email' => 'member@gmail.com'],
            ['name' => 'Andi Wijaya (Fotografer)', 'password' => Hash::make('password'), 'role' => 'member', 'division' => 'Tim Produksi']
        );
        $member2 = User::updateOrCreate(
            ['email' => 'siti.nurhaliza@gmail.com'],
            ['name' => 'Siti Nurhaliza (Videografer)', 'password' => Hash::make('password'), 'role' => 'member', 'division' => 'Tim Kreatif']
        );
        $member3 = User::updateOrCreate(
            ['email' => 'hendra.kusuma@gmail.com'],
            ['name' => 'Hendra Kusuma (Podcaster)', 'password' => Hash::make('password'), 'role' => 'member', 'division' => 'Tim Audio']
        );
        $member4 = User::updateOrCreate(
            ['email' => 'ayu.lestari@gmail.com'],
            ['name' => 'Ayu Lestari (Content Creator)', 'password' => Hash::make('password'), 'role' => 'member', 'division' => 'Social Media']
        );

        // 2. Tambah Data Peralatan & Ruangan
        $equipments = [
            // Kamera & Lensa
            ['name' => 'Kamera Sony A7III', 'description' => 'Kamera mirrorless full-frame 24.2 MP, bisa merekam 4K', 'status' => 'available'],
            ['name' => 'Kamera Canon EOS R5', 'description' => 'Kamera mirrorless flagship 45 MP dengan 8K video', 'status' => 'available'],
            ['name' => 'Lensa Sony FE 24-70mm f/2.8 GM', 'description' => 'Lensa zoom standar G Master untuk mounting E', 'status' => 'available'],
            ['name' => 'Lensa Canon RF 50mm f/1.2L USM', 'description' => 'Lensa prime ultra-cepat untuk sistem EOS R', 'status' => 'available'],
            
            // Audio & Podcast
            ['name' => 'Mic Shure SM7B', 'description' => 'Mikrofon dinamis vokal ikonik untuk podcast & broadcast', 'status' => 'available'],
            ['name' => 'Rodecaster Pro II', 'description' => 'Konsol produksi audio terintegrasi untuk podcasting', 'status' => 'available'],
            ['name' => 'Zoom H6 Handy Recorder', 'description' => 'Perekam audio portabel 6-track dengan kapsul mic yang bisa diganti', 'status' => 'available'],
            
            // Lighting & Aksesoris
            ['name' => 'Godox SL60W LED Video Light', 'description' => 'Lampu LED daylight-balanced 60W untuk studio', 'status' => 'available'],
            ['name' => 'DJI RS 3 Pro Gimbal', 'description' => 'Stabilizer kamera profesional dengan kapasitas beban 4.5kg', 'status' => 'available'],
            ['name' => 'Tripod Manfrotto 055', 'description' => 'Tripod aluminium profesional dengan kepala ball head', 'status' => 'available'],
            
            // Ruangan & Studio
            ['name' => 'Ruang Podcast A', 'description' => 'Ruangan kedap suara maksimal 4 orang, AC, Meja bundar', 'status' => 'available'],
            ['name' => 'Studio Foto Utama', 'description' => 'Studio 6x8m dengan background gulung (Putih, Hitam, Hijau)', 'status' => 'available'],
            ['name' => 'Ruang Editing (Mac Studio)', 'description' => 'Ruang edit dengan Apple Mac Studio M2 Max & Monitor Dell Ultrasharp', 'status' => 'available'],
        ];

        $equipModels = [];
        foreach ($equipments as $eq) {
            $equipModels[] = Equipment::updateOrCreate(['name' => $eq['name']], $eq);
        }

        // 3. Tambah Data Jadwal Peminjaman (Riwayat & Aktif)
        $now = Carbon::now();

        // Riwayat: Sudah Selesai (Approve & Checked Out)
        Booking::create([
            'user_id' => $member1->id,
            'equipment_id' => $equipModels[0]->id, // Sony A7III
            'start_time' => $now->copy()->subDays(2)->setTime(9, 0),
            'end_time' => $now->copy()->subDays(2)->setTime(15, 0),
            'status' => 'approved',
            'checked_in_at' => $now->copy()->subDays(2)->setTime(9, 5),
            'checked_out_at' => $now->copy()->subDays(2)->setTime(14, 50),
        ]);

        Booking::create([
            'user_id' => $member2->id,
            'equipment_id' => $equipModels[11]->id, // Studio Foto Utama
            'start_time' => $now->copy()->subDays(1)->setTime(10, 0),
            'end_time' => $now->copy()->subDays(1)->setTime(16, 0),
            'status' => 'approved',
            'checked_in_at' => $now->copy()->subDays(1)->setTime(9, 55),
            'checked_out_at' => $now->copy()->subDays(1)->setTime(16, 10),
        ]);

        // Aktif: Sedang Berjalan (Approve & Checked In, Belum Checked Out)
        $equipModels[10]->update(['status' => 'borrowed']); // Ruang Podcast A
        Booking::create([
            'user_id' => $member3->id,
            'equipment_id' => $equipModels[10]->id, // Ruang Podcast A
            'start_time' => $now->copy()->setTime(8, 0),
            'end_time' => $now->copy()->setTime(20, 0),
            'status' => 'approved',
            'checked_in_at' => $now->copy()->setTime(8, 15),
            'checked_out_at' => null,
        ]);

        $equipModels[5]->update(['status' => 'borrowed']); // Rodecaster Pro II
        Booking::create([
            'user_id' => $member3->id,
            'equipment_id' => $equipModels[5]->id, // Rodecaster Pro II
            'start_time' => $now->copy()->setTime(8, 0),
            'end_time' => $now->copy()->setTime(20, 0),
            'status' => 'approved',
            'checked_in_at' => $now->copy()->setTime(8, 15),
            'checked_out_at' => null,
        ]);

        // Mendatang: Disetujui tapi belum jalan
        Booking::create([
            'user_id' => $member4->id,
            'equipment_id' => $equipModels[8]->id, // DJI RS 3 Pro Gimbal
            'start_time' => $now->copy()->addDays(1)->setTime(13, 0),
            'end_time' => $now->copy()->addDays(1)->setTime(18, 0),
            'status' => 'approved',
            'checked_in_at' => null,
            'checked_out_at' => null,
        ]);

        Booking::create([
            'user_id' => $member4->id,
            'equipment_id' => $equipModels[1]->id, // Canon EOS R5
            'start_time' => $now->copy()->addDays(1)->setTime(13, 0),
            'end_time' => $now->copy()->addDays(1)->setTime(18, 0),
            'status' => 'approved',
            'checked_in_at' => null,
            'checked_out_at' => null,
        ]);

        // Menunggu Persetujuan (Pending)
        Booking::create([
            'user_id' => $member1->id,
            'equipment_id' => $equipModels[12]->id, // Ruang Editing
            'start_time' => $now->copy()->addDays(2)->setTime(9, 0),
            'end_time' => $now->copy()->addDays(2)->setTime(17, 0),
            'status' => 'pending',
            'checked_in_at' => null,
            'checked_out_at' => null,
        ]);

        // Ditolak (Rejected)
        Booking::create([
            'user_id' => $member2->id,
            'equipment_id' => $equipModels[3]->id, // Lensa Canon RF 50mm
            'start_time' => $now->copy()->addDays(3)->setTime(10, 0),
            'end_time' => $now->copy()->addDays(3)->setTime(12, 0),
            'status' => 'rejected',
            'checked_in_at' => null,
            'checked_out_at' => null,
        ]);
    }
}
