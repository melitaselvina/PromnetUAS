<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
{
    Schema::create('administrasis', function (Blueprint $table) {
        $table->id(); // otomatis big integer unsigned primary key

        $table->string('kode_administrasi');
        $table->date('tanggal');

        // foreign key
        $table->unsignedBigInteger('pasien_id');
        $table->unsignedBigInteger('dokter_id');

        $table->string('poli');
        $table->integer('biaya');
        $table->text('keluhan')->nullable();
        $table->text('diagnosis')->nullable();
        $table->string('status', 10)->default('baru');

        $table->timestamps();
    });
}

};
