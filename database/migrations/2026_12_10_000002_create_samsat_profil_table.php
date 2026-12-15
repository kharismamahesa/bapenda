<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('samsat_profil', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('kantor_id')->unique();
            $table->string('nama_pimpinan')->nullable();
            $table->string('jabatan_pimpinan')->nullable();
            $table->string('foto_pimpinan')->nullable();
            $table->string('hero_website')->nullable();
            $table->text('sambutan')->nullable();
            $table->string('telepon', 50)->nullable();
            $table->string('whatsapp', 50)->nullable();
            $table->string('email', 100)->nullable();
            $table->text('alamat')->nullable();
            $table->text('jam_layanan')->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->string('facebook_url')->nullable();
            $table->string('instagram_url')->nullable();
            $table->string('tiktok_url')->nullable();
            $table->string('youtube_url')->nullable();
            $table->string('maps_url')->nullable();
            $table->timestamps();

            $table->index('kantor_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('samsat_profil');
    }
};
