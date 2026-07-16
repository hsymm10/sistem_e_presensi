<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Student;
use App\Models\AttendanceSession;
use App\Models\AttendanceScan;
use Carbon\Carbon;

class AttendanceFlowTest extends TestCase
{
    use RefreshDatabase;

    private $operator;
    private $student;

    protected function setUp(): void
    {
        parent::setUp();

        // Create an operator user
        $this->operator = User::create([
            'name' => 'Operator Test',
            'email' => 'operator@test.com',
            'password' => bcrypt('password'),
            'roles' => ['operator'],
        ]);

        // Create a student
        $this->student = Student::create([
            'nis' => '12345',
            'nama' => 'Student Test',
            'kelas' => 'XII RPL 1',
            'jurusan' => 'RPL',
        ]);
    }

    public function test_generate_session_with_tipe_sesi()
    {
        // 1. Generate session for 'Masuk'
        $responseMasuk = $this->postJson('/api/generate-session', [
            'code' => 'ABS-MASUK-TEST',
            'url' => 'https://localhost:3000/siswa?code=ABS-MASUK-TEST',
            'start_time' => now()->format('Y-m-d H:i:s'),
            'end_time' => now()->addMinutes(30)->format('Y-m-d H:i:s'),
            'created_by' => $this->operator->id,
            'tipe_sesi' => 'Masuk',
        ]);

        $responseMasuk->assertStatus(201);
        $this->assertDatabaseHas('attendance_sessions', [
            'code' => 'ABS-MASUK-TEST',
            'tipe_sesi' => 'Masuk',
        ]);

        // 2. Generate session for 'Keluar'
        $responseKeluar = $this->postJson('/api/generate-session', [
            'code' => 'ABS-KELUAR-TEST',
            'url' => 'https://localhost:3000/siswa?code=ABS-KELUAR-TEST',
            'start_time' => now()->format('Y-m-d H:i:s'),
            'end_time' => now()->addMinutes(30)->format('Y-m-d H:i:s'),
            'created_by' => $this->operator->id,
            'tipe_sesi' => 'Keluar',
        ]);

        $responseKeluar->assertStatus(201);
        $this->assertDatabaseHas('attendance_sessions', [
            'code' => 'ABS-KELUAR-TEST',
            'tipe_sesi' => 'Keluar',
        ]);
    }

    public function test_student_masuk_and_double_masuk()
    {
        // 1. Create a session for 'Masuk'
        $session = AttendanceSession::create([
            'code' => 'ABS-MASUK-TEST',
            'url' => 'https://localhost:3000/siswa?code=ABS-MASUK-TEST',
            'start_time' => now()->subMinutes(5)->format('Y-m-d H:i:s'),
            'end_time' => now()->addMinutes(30)->format('Y-m-d H:i:s'),
            'created_by' => $this->operator->id,
            'tipe_sesi' => 'Masuk',
        ]);

        // 2. Scan Masuk
        $response = $this->postJson('/api/siswa/presensi', [
            'session_id' => 'ABS-MASUK-TEST',
            'nis' => $this->student->nis,
            'nama' => $this->student->nama,
            'kelas' => $this->student->kelas,
            'jurusan' => $this->student->jurusan,
            'status' => 'hadir',
            'waktu_absen' => now()->format('Y-m-d H:i:s'),
            'latitude' => -6.18,
            'longitude' => 106.94,
            'distance' => 10,
        ]);

        $response->assertStatus(200);
        $this->assertDatabaseHas('attendance_scans', [
            'nis' => $this->student->nis,
            'status' => 'Hadir',
            'jam_keluar' => null,
        ]);

        // 3. Scan Masuk again (should fail with 409)
        $responseDouble = $this->postJson('/api/siswa/presensi', [
            'session_id' => 'ABS-MASUK-TEST',
            'nis' => $this->student->nis,
            'nama' => $this->student->nama,
            'kelas' => $this->student->kelas,
            'jurusan' => $this->student->jurusan,
            'status' => 'hadir',
            'waktu_absen' => now()->format('Y-m-d H:i:s'),
            'latitude' => -6.18,
            'longitude' => 106.94,
            'distance' => 10,
        ]);

        $responseDouble->assertStatus(409);
        $responseDouble->assertJsonFragment([
            'error_code' => 'DOUBLE_PRESENSI_HARIAN',
        ]);
    }

    public function test_student_keluar_updates_record()
    {
        // 1. Create a session for 'Masuk' and a scan record for Masuk
        $sessionMasuk = AttendanceSession::create([
            'code' => 'ABS-MASUK-TEST',
            'url' => 'https://localhost:3000/siswa?code=ABS-MASUK-TEST',
            'start_time' => now()->subHours(2)->format('Y-m-d H:i:s'),
            'end_time' => now()->subHours(1)->format('Y-m-d H:i:s'),
            'created_by' => $this->operator->id,
            'tipe_sesi' => 'Masuk',
        ]);

        $scan = AttendanceScan::create([
            'session_id' => 'ABS-MASUK-TEST',
            'nis' => $this->student->nis,
            'nama' => $this->student->nama,
            'kelas' => $this->student->kelas,
            'jurusan' => $this->student->jurusan,
            'status' => 'Hadir',
            'waktu_absen' => now(),
            'latitude' => -6.18,
            'longitude' => 106.94,
            'distance' => 10,
        ]);

        // 2. Create a session for 'Keluar'
        $sessionKeluar = AttendanceSession::create([
            'code' => 'ABS-KELUAR-TEST',
            'url' => 'https://localhost:3000/siswa?code=ABS-KELUAR-TEST',
            'start_time' => now()->subMinutes(5)->format('Y-m-d H:i:s'),
            'end_time' => now()->addMinutes(30)->format('Y-m-d H:i:s'),
            'created_by' => $this->operator->id,
            'tipe_sesi' => 'Keluar',
        ]);

        // 3. Scan Keluar
        $response = $this->postJson('/api/siswa/presensi', [
            'session_id' => 'ABS-KELUAR-TEST',
            'nis' => $this->student->nis,
            'nama' => $this->student->nama,
            'kelas' => $this->student->kelas,
            'jurusan' => $this->student->jurusan,
            'status' => 'hadir',
            'waktu_absen' => now()->format('Y-m-d H:i:s'),
            'latitude' => -6.18,
            'longitude' => 106.94,
            'distance' => 10,
        ]);

        $response->assertStatus(200);
        $this->assertDatabaseHas('attendance_scans', [
            'nis' => $this->student->nis,
            'status' => 'Hadir',
        ]);

        // Assert jam_keluar is filled
        $updatedScan = AttendanceScan::find($scan->id);
        $this->assertNotNull($updatedScan->jam_keluar);

        // 4. Double scan Keluar (should fail with 409)
        $responseDouble = $this->postJson('/api/siswa/presensi', [
            'session_id' => 'ABS-KELUAR-TEST',
            'nis' => $this->student->nis,
            'nama' => $this->student->nama,
            'kelas' => $this->student->kelas,
            'jurusan' => $this->student->jurusan,
            'status' => 'hadir',
            'waktu_absen' => now()->format('Y-m-d H:i:s'),
            'latitude' => -6.18,
            'longitude' => 106.94,
            'distance' => 10,
        ]);

        $responseDouble->assertStatus(409);
        $responseDouble->assertJsonFragment([
            'error_code' => 'DOUBLE_PRESENSI_PULANG',
        ]);
    }

    public function test_student_keluar_without_masuk_creates_record()
    {
        // 1. Create a session for 'Keluar' (but student didn't scan Masuk today)
        $sessionKeluar = AttendanceSession::create([
            'code' => 'ABS-KELUAR-TEST',
            'url' => 'https://localhost:3000/siswa?code=ABS-KELUAR-TEST',
            'start_time' => now()->subMinutes(5)->format('Y-m-d H:i:s'),
            'end_time' => now()->addMinutes(30)->format('Y-m-d H:i:s'),
            'created_by' => $this->operator->id,
            'tipe_sesi' => 'Keluar',
        ]);

        // 2. Scan Keluar
        $response = $this->postJson('/api/siswa/presensi', [
            'session_id' => 'ABS-KELUAR-TEST',
            'nis' => $this->student->nis,
            'nama' => $this->student->nama,
            'kelas' => $this->student->kelas,
            'jurusan' => $this->student->jurusan,
            'status' => 'hadir',
            'waktu_absen' => now()->format('Y-m-d H:i:s'),
            'latitude' => -6.18,
            'longitude' => 106.94,
            'distance' => 10,
        ]);

        $response->assertStatus(200);
        
        $newScan = AttendanceScan::where('nis', $this->student->nis)->first();
        $this->assertNotNull($newScan);
        $this->assertNotNull($newScan->waktu_absen);
        $this->assertNotNull($newScan->jam_keluar);
    }
}
