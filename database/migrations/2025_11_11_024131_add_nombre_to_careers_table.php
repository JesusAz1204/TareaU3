<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('careers', function (Blueprint $table) {
            // agrega la columna solo si no existe
            if (!Schema::hasColumn('careers', 'nombre')) {
                $table->string('nombre')->unique()->after('id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('careers', function (Blueprint $table) {
            if (Schema::hasColumn('careers', 'nombre')) {
                $table->dropColumn('nombre');
            }
        });
    }
};
