<?php

namespace App\Http\Controllers\Api;

use Carbon\Carbon;
use App\Models\QrSession;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\AttendanceScan;
use App\Models\AttendanceSession;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class QrSessionController extends Controller
{
    /**
     * Membuat sesi absensi baru berdasarkan payload dari frontend.
     * Endpoint: POST /api/generate-session atau /api/operator/sessions
     */
    public function store(Request $request)
    {
        // 1. Validasi Payload Frontend
        $request->validate([
            // code: uniqueCode (digenerate oleh FE dan dikirimkan)
            'code'       => 'required|string|unique:attendance_sessions,code', 
            'url'        => 'required|url|max:500', // qrText yang sudah lengkap dengan code
            'start_time' => 'required|date_format:Y-m-d H:i:s', // Format dari FE: YYYY-MM-DD HH:MM:SS
            'end_time'   => 'required|date_format:Y-m-d H:i:s|after:start_time',
            'created_by' => 'required|integer|exists:users,id', // ID operator
            'status_session' => 'nullable|string',
            'tipe_sesi' => 'nullable|string|in:Masuk,Keluar',
            'keterangan' => 'nullable|string',
            // Optional: Anda bisa tambahkan validasi untuk lokasi geofence sekolah di sini jika ada
        ]);
        
        // Catatan: Frontend Anda telah menghitung uniqueCode, start_time, dan end_time.
        // Kita langsung menggunakan nilai-nilai tersebut.

        try {
            // 2. Simpan Sesi Absensi
            $session = AttendanceSession::create([
                'code' => $request->code,
                'url' => $request->url,
                'start_time' => $request->start_time,
                'end_time' => $request->end_time,
                'status_session' => $request->status_session ?? 'Normal',
                'tipe_sesi' => $request->tipe_sesi ?? 'Masuk',
                'keterangan' => $request->keterangan,
                'created_by' => $request->created_by,
            ]);

            // 3. Generate QR URL untuk Respons
            // Kita menggunakan 'url' yang sudah lengkap dari frontend (qrText)
            $qrCodeUrl = "https://api.qrserver.com/v1/create-qr-code/?size={$request->size}x{$request->size}&data=" .
                urlencode($request->url);

            // 4. Format Waktu untuk Respons (Jika dibutuhkan FE untuk konfirmasi)
            $expiryTimeCarbon = Carbon::parse($session->end_time);

            return response()->json([
                'success' => true,
                'message' => 'Sesi QR Code berhasil dibuat dan diaktifkan.',
                'data' => [
                    'id' => $session->id,
                    'session_code' => $session->code, // Menggunakan session_code agar FE mudah menangkap
                    'qr_url' => $qrCodeUrl, // URL QR yang siap ditampilkan/diunduh
                    'qr_text' => $session->url,
                    'expiry_time' => $session->end_time,
                    // Format tampilan yang ramah pengguna
                    'expiry_formatted' => $expiryTimeCarbon->translatedFormat('l, d F Y \j a \p H:i'), 
                    'is_active' => $expiryTimeCarbon->isFuture()
                ]
            ], 201);

        } catch (\Exception $e) {
            Log::error('Error generating session: ' . $e->getMessage());
            return response()->json(['message' => 'Gagal menyimpan sesi absensi ke database.'], 500);
        }
    }

    /**
     * List semua QR sessions (TEST MODE)
     */
    public function index()
    {
        $sessions = QrSession::withCount(['attendances as attendance_count'])
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get()
            ->map(function ($session) {
                $isActive = $session->is_active && $session->expiry_time->isFuture();

                return [
                    'id' => $session->id,
                    'code' => $session->code,
                    'qr_text' => $session->qr_text,
                    'size' => $session->size,
                    'attendance_count' => $session->attendance_count,
                    'created_at' => $session->created_at->translatedFormat('d M Y H:i'),
                    'expires_at' => $session->expiry_time->translatedFormat('d M Y H:i'),
                    'is_active' => $isActive,
                    'is_expired' => $session->expiry_time->isPast(),
                ];
            });

        return response()->json([
            'success' => true,
            'data' => $sessions
        ]);
    }

    /**
     * TEST ENDPOINT - List QR untuk debug
     */
    public function test()
    {
        return response()->json([
            'success' => true,
            'message' => 'QrSessionController berjalan!',
            'qr_sessions_count' => QrSession::count(),
            'latest_qr' => QrSession::latest()->first()?->only(['code', 'qr_text', 'expiry_time'])
        ]);
    }
}
