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
        Schema::table('pets', function (Blueprint $table) {
            $table->string('illness')->nullable();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->unsignedSmallInteger('medicine_count')->default(2);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('medicine_count');
        });

        Schema::table('pets', function (Blueprint $table) {
            $table->dropColumn('illness');
        });
    }
};
