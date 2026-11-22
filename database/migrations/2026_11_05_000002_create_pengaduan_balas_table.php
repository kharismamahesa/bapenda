<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('pengaduan_balas')) {
            return;
        }

        Schema::create('pengaduan_balas', function (Blueprint $table) {
            $table->integer('id', true, false);
            $table->string('kode_aduan', 20)->nullable();
            $table->text('balasan');
            $table->dateTime('updated_datetime');
            $table->integer('updated_by')->nullable();
            $table->integer('status');
        });
    }

    public function down(): void
    {
        // Table may already contain manually maintained pengaduan balasan data.
    }
};
