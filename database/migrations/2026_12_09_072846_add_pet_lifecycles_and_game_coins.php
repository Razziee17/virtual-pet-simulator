<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->unsignedInteger('coins')->default(100);
        });

        Schema::table('egg_types', function (Blueprint $table) {
            $table->unsignedInteger('price')->default(500);
        });

        Schema::table('eggs', function (Blueprint $table) {
            $table->timestamp('last_cared_at')->nullable()->index();
            $table->timestamp('rotten_at')->nullable();
        });

        Schema::table('pets', function (Blueprint $table) {
            $table->timestamp('last_cared_at')->nullable()->index();
            $table->timestamp('died_at')->nullable();
        });

        DB::table('eggs')->whereNull('last_cared_at')->update(['last_cared_at' => now()]);
        DB::table('pets')->whereNull('last_cared_at')->update(['last_cared_at' => now()]);

        Schema::create('mini_game_rounds', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('game', 40);
            $table->text('prompt');
            $table->json('choices');
            $table->string('correct_answer');
            $table->unsignedSmallInteger('reward_coins');
            $table->timestamp('expires_at');
            $table->timestamp('completed_at')->nullable();
            $table->boolean('won')->default(false);
            $table->timestamps();
            $table->index(['user_id', 'completed_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mini_game_rounds');

        Schema::table('pets', function (Blueprint $table) {
            $table->dropIndex(['last_cared_at']);
            $table->dropColumn(['last_cared_at', 'died_at']);
        });

        Schema::table('eggs', function (Blueprint $table) {
            $table->dropIndex(['last_cared_at']);
            $table->dropColumn(['last_cared_at', 'rotten_at']);
        });

        Schema::table('egg_types', function (Blueprint $table) {
            $table->dropColumn('price');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('coins');
        });
    }
};
