<?php

namespace Tests\Feature;

use Carbon\Carbon;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class LapasApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_login_ceklogin_and_logout_flow(): void
    {
        // Login gagal
        $fail = $this->postJson('/api/login', [
            'email' => 'admin@laporsarpras.sch.id',
            'password' => 'wrong-password',
        ]);
        $fail->assertStatus(401)->assertJson([
            'status' => '00',
            'message' => 'Login Gagal, Username or Password Salah',
        ]);

        // Login berhasil
        $login = $this->postJson('/api/login', [
            'email' => 'admin@laporsarpras.sch.id',
            'password' => 'password123',
        ]);
        $login->assertStatus(200)->assertJson([
            'status' => '01',
            'message' => 'Login Berhasil',
            'email' => 'admin@laporsarpras.sch.id',
            'role' => 'ADMIN',
        ]);
        $token = $login->json('token');
        $this->assertNotEmpty($token);

        // Cek login valid
        $cek = $this->postJson('/api/ceklogin', ['token' => $token]);
        $cek->assertStatus(200)->assertJson([
            'status' => '01',
            'message' => 'Token Valid',
        ]);

        // Logout berhasil
        $logout = $this->postJson('/api/logout', ['token' => $token]);
        $logout->assertStatus(200)->assertJson([
            'status' => '01',
            'message' => 'Logout Berhasil',
        ]);

        // Cek login setelah logout -> 401
        $cekAfter = $this->postJson('/api/ceklogin', ['token' => $token]);
        $cekAfter->assertStatus(401)->assertJson([
            'status' => '00',
            'message' => 'Token Invalid atau Expired',
        ]);
    }

    public function test_expired_token_returns_401(): void
    {
        $login = $this->postJson('/api/login', [
            'email' => 'admin@laporsarpras.sch.id',
            'password' => 'password123',
        ]);
        $token = $login->json('token');

        DB::table('users')->where('id', 1)->update([
            'expired_time' => Carbon::now()->subMinute()->format('Y-m-d H:i:s'),
        ]);

        $res = $this->postJson('/api/ceklogin', ['token' => $token]);
        $res->assertStatus(401)->assertJson([
            'status' => '00',
            'message' => 'Token Invalid atau Expired',
        ]);
    }

    public function test_categories_reports_crud_and_charts(): void
    {
        $token = $this->postJson('/api/login', [
            'email' => 'admin@laporsarpras.sch.id',
            'password' => 'password123',
        ])->json('token');

        // Kategori
        $this->getJson('/api/getkategori')
            ->assertStatus(200)
            ->assertJson(['status' => '01', 'jumlah' => 5]);

        // Filter rentang tanggal
        $this->postJson('/api/getrepots', [
            'token' => $token,
            'start_date' => '2026-01-01',
            'end_date' => '2026-12-31',
        ])->assertStatus(200)->assertJson(['status' => '01', 'jumlah' => 4]);

        // Detail report
        $this->postJson('/api/getrepot', [
            'token' => $token,
            'id' => '1',
        ])->assertStatus(200)->assertJson(['status' => '01']);

        // Add report
        $this->postJson('/api/addreport', [
            'token' => $token,
            'category_id' => '1',
            'title' => 'AC Lab Bocor',
            'location' => 'Lab RPL',
            'reporter_name' => 'Rina',
            'description' => 'Air menetes dari unit indoor',
            'priority' => 'HIGH',
            'status' => 'MENUNGGU',
        ])->assertStatus(200)->assertJson([
            'status' => '01',
            'message' => 'Data Laporan Kerusakan Berhasil di Tambahkan',
        ]);

        $newId = (string) DB::table('reports')->where('title', 'AC Lab Bocor')->value('id');

        // Update report
        $this->putJson('/api/updatereport', [
            'token' => $token,
            'report_id' => $newId,
            'category_id' => '1',
            'title' => 'AC Lab Bocor (Ditangani)',
            'location' => 'Lab RPL',
            'reporter_name' => 'Rina',
            'description' => 'Air menetes dari unit indoor',
            'priority' => 'HIGH',
            'status' => 'SELESAI',
            'resolution_note' => 'Pipa pembuangan sudah dibersihkan',
        ])->assertStatus(200)->assertJson([
            'status' => '01',
            'message' => 'Data Laporan Kerusakan Berhasil di Update',
        ]);

        // Delete report
        $this->deleteJson('/api/deletereport', [
            'token' => $token,
            'report_id' => $newId,
        ])->assertStatus(200)->assertJson([
            'status' => '01',
            'message' => 'Data Laporan Kerusakan Berhasil di Hapus',
        ]);

        // Rekap per bulan & status
        $this->getJson('/api/getbymonth')->assertStatus(200)->assertJson(['status' => '01']);
        $this->getJson('/api/getbystatus')->assertStatus(200)->assertJson(['status' => '01']);
    }
}
