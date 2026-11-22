<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('pengaduan')) {
            return;
        }

        Schema::create('pengaduan', function (Blueprint $table) {
            $table->integer('id', true, false);
            $table->string('kode', 20)->nullable();
            $table->integer('id_balas')->nullable();
            $table->string('nama', 256);
            $table->string('email', 256);
            $table->string('no_hp', 15)->nullable();
            $table->text('aduan');
            $table->integer('flag_tujuan')->nullable()->comment('1=Pengawas/Admin 2=UPT/UP 3=Polisi 4=JR');
            $table->integer('id_uptup')->nullable();
            $table->dateTime('created_datetime')->nullable();
            $table->dateTime('updated_datetime');
            $table->integer('updated_by')->nullable();
            $table->integer('status')->comment('0=menunggu 1=aktif 2=publish 3=ditangguhkan 4=publis');
            $table->integer('jenis')->nullable();
        });
    }

    public function down(): void
    {
        // Table may already contain manually maintained pengaduan data.
    }
};
