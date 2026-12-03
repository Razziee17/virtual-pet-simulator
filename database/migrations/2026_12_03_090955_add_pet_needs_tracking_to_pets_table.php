<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pets', function (Blueprint $table) {
            $table->unsignedTinyInteger('hunger')->default(0)->change();
            $table->timestamp('last_needs_updated_at')->nullable();
        });

        DB::table('pets')->update([
            'hunger' => 0,
            'last_needs_updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        Schema::table('pets', function (Blueprint $table) {
            $table->dropColumn('last_needs_updated_at');
            $table->unsignedTinyInteger('hunger')->default(100)->change();
        });
    }
};
