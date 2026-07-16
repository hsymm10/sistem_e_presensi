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
        Schema::table('attendance_sessions', function (Blueprint $table) {
            if (!Schema::hasColumn('attendance_sessions', 'status_session')) {
                $table->string('status_session')->default('Normal')->after('end_time'); // Normal atau Telat
            }
            if (!Schema::hasColumn('attendance_sessions', 'keterangan')) {
                $table->text('keterangan')->nullable()->after('status_session');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('attendance_sessions', function (Blueprint $table) {
            $table->dropColumn(['status_session', 'keterangan']);
        });
    }
};
