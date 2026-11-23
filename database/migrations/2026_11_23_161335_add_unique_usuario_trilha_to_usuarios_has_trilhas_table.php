<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('usuarios_has_trilhas', function (Blueprint $table) {
            $table->unique(['usuarios_id', 'trilhas_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('usuarios_has_trilhas', function (Blueprint $table) {
            $table->dropUnique(['usuarios_id', 'trilhas_id']);
        });
    }
};
