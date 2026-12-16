<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('category');       // hair, nail, eyelash, eyebrow, spa, facial
            $table->string('subcategory');    // Hair Cut, Hair Coloring, dll
            $table->string('name');
            $table->string('description')->nullable();
            $table->string('price');          // disimpan sebagai teks (ada rentang harga)
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
