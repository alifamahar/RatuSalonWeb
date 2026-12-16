<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reservations', function (Blueprint $table) {
            // Durasi layanan (disalin dari service saat reservasi dibuat), menentukan
            // berapa slot berurutan yang ditempati reservasi ini.
            $table->unsignedSmallInteger('duration_minutes')->default(30)->after('time');
            // Jam layanan benar-benar selesai bila admin menutup lebih awal (mis. "15:00").
            // Bila diisi, slot sisa setelah jam ini dibuka kembali.
            $table->string('actual_end_time')->nullable()->after('duration_minutes');
        });
    }

    public function down(): void
    {
        Schema::table('reservations', function (Blueprint $table) {
            $table->dropColumn(['duration_minutes', 'actual_end_time']);
        });
    }
};
