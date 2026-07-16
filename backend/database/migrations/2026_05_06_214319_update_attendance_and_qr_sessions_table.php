<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Update attendance_scans
        Schema::table('attendance_scans', function (Blueprint $table) {
            // Kita gunakan string saja untuk status agar lebih fleksibel dibanding enum jika ada perubahan kedepan
            // Namun karena sudah ada enum, kita update enumnya atau ganti ke string
            $table->string('status')->default('Hadir')->change(); 
        });

        if (!Schema::hasColumn('attendance_scans', 'keterangan')) {
            Schema::table('attendance_scans', function (Blueprint $table) {
                $table->text('keterangan')->nullable()->after('status');
            });
        }

        // Update qr_sessions
        Schema::table('qr_sessions', function (Blueprint $table) {
            if (!Schema::hasColumn('qr_sessions', 'status_session')) {
                $table->string('status_session')->default('Normal')->after('is_active'); // Normal atau Telat
            }
            if (!Schema::hasColumn('qr_sessions', 'keterangan')) {
                $table->text('keterangan')->nullable()->after('status_session');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('attendance_scans', function (Blueprint $table) {
            $table->dropColumn('keterangan');
        });

        Schema::table('qr_sessions', function (Blueprint $table) {
            $table->dropColumn(['status_session', 'keterangan']);
        });
    }
};
