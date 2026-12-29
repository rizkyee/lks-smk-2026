<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        DB::table('users')->insert([
            'id' => 1,
            'name' => 'Admin Sarpras',
            'email' => 'admin@laporsarpras.sch.id',
            'password' => Hash::make('password123'),
            'role' => 'ADMIN',
            'token' => null,
            'expired_time' => null,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        DB::table('categories')->insert([
            ['id' => 1, 'name' => 'Elektronik', 'description' => 'Proyektor, AC, kipas angin, audio', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 2, 'name' => 'Furnitur', 'description' => 'Meja, kursi, lemari, papan tulis', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 3, 'name' => 'Bangunan', 'description' => 'Pintu, jendela, atap, lantai, dinding', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 4, 'name' => 'Jaringan & IT', 'description' => 'Wi-Fi, kabel LAN, switch, komputer lab', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 5, 'name' => 'Kebersihan & Taman', 'description' => 'Tempat sampah, saluran air, taman', 'created_at' => $now, 'updated_at' => $now],
        ]);

        DB::table('reports')->insert([
            [
                'user_id' => 1,
                'category_id' => 1,
                'title' => 'Proyektor tidak menyala',
                'location' => 'Ruang Kelas X RPL 1',
                'reporter_name' => 'Siti Rahma',
                'description' => 'Lampu indikator merah berkedip saat tombol power ditekan',
                'priority' => 'HIGH',
                'status' => 'DIPROSES',
                'report_date' => '2026-01-12',
                'resolution_note' => 'Sedang dicek bagian kabel daya dan lampu proyektor',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'user_id' => 1,
                'category_id' => 2,
                'title' => 'Kursi siswa patah',
                'location' => 'Ruang Kelas XI TKJ 2',
                'reporter_name' => 'Budi Santoso',
                'description' => 'Sandaran kursi bagian belakang lepas dan baut hilang',
                'priority' => 'MEDIUM',
                'status' => 'SELESAI',
                'report_date' => '2026-01-20',
                'resolution_note' => 'Kursi sudah diganti dengan unit cadangan',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'user_id' => 1,
                'category_id' => 4,
                'title' => 'Jaringan lab putus',
                'location' => 'Lab Komputer 1',
                'reporter_name' => 'Ahmad Fauzi',
                'description' => 'Seluruh PC di baris A tidak mendapat koneksi internet',
                'priority' => 'HIGH',
                'status' => 'MENUNGGU',
                'report_date' => '2026-02-05',
                'resolution_note' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'user_id' => 1,
                'category_id' => 3,
                'title' => 'Kaca jendela retak',
                'location' => 'Ruang Guru',
                'reporter_name' => 'Dewi Lestari',
                'description' => 'Kaca jendela sisi barat retak memanjang',
                'priority' => 'LOW',
                'status' => 'MENUNGGU',
                'report_date' => '2026-03-10',
                'resolution_note' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }
}
