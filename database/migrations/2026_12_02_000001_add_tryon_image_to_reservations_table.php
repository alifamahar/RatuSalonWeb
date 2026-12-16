<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reservations', function (Blueprint $table) {
            // Nama file foto "sesudah" virtual try-on (storage/app/private/reservasi-tryon), untuk stylist.
            $table->string('tryon_image')->nullable()->after('hairstyle_id');
        });
    }

    public function down(): void
    {
        Schema::table('reservations', function (Blueprint $table) {
            $table->dropColumn('tryon_image');
        });
    }
};
