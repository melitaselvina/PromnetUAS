<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::table('administrasis', function (Blueprint $table) {
        if (!Schema::hasColumn('administrasis', 'nama')) {
            $table->string('nama')->after('id');
        }
        if (!Schema::hasColumn('administrasis', 'biaya')) {
            $table->decimal('biaya', 10, 2)->after('nama');
        }
    });
}


    public function down(): void
    {
        Schema::table('administrasis', function (Blueprint $table) {
            $table->dropColumn(['nama', 'biaya']);
        });
    }
};
