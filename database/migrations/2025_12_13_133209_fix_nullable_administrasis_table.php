<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('administrasis', function (Blueprint $table) {
            $table->string('nama')->nullable()->change();
            $table->unsignedBigInteger('pasien_id')->nullable()->change();
            $table->unsignedBigInteger('dokter_id')->nullable()->change();
            $table->string('poli')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('administrasis', function (Blueprint $table) {
            $table->string('nama')->nullable(false)->change();
            $table->unsignedBigInteger('pasien_id')->nullable(false)->change();
            $table->unsignedBigInteger('dokter_id')->nullable(false)->change();
            $table->string('poli')->nullable(false)->change();
        });
    }
};
