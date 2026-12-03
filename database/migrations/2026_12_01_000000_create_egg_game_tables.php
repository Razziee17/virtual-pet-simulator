<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('egg_types', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('slug')->unique();
            $table->text('description');
            $table->string('emoji', 10);
            $table->string('shell_color', 7);
            $table->string('accent_color', 7);
            $table->json('possible_pets');
            $table->unsignedSmallInteger('hatch_actions_required')->default(5);
            $table->timestamps();
        });

        Schema::create('eggs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('egg_type_id')->constrained()->restrictOnDelete();
            $table->string('status')->default('incubating');
            $table->unsignedTinyInteger('warmth')->default(50);
            $table->unsignedTinyInteger('cleanliness')->default(50);
            $table->unsignedTinyInteger('affection')->default(50);
            $table->unsignedTinyInteger('hatch_progress')->default(0);
            $table->timestamp('adopted_at');
            $table->timestamp('hatched_at')->nullable();
            $table->timestamps();
            $table->index(['user_id', 'status']);
        });

        Schema::create('pets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('egg_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('species');
            $table->unsignedTinyInteger('health')->default(100);
            $table->unsignedTinyInteger('hunger')->default(100);
            $table->unsignedTinyInteger('happiness')->default(100);
            $table->unsignedTinyInteger('cleanliness')->default(100);
            $table->unsignedTinyInteger('energy')->default(100);
            $table->timestamps();
        });

        Schema::create('egg_care_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('egg_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('action', 20);
            $table->timestamp('created_at')->useCurrent();
            $table->index(['egg_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('egg_care_logs');
        Schema::dropIfExists('pets');
        Schema::dropIfExists('eggs');
        Schema::dropIfExists('egg_types');
    }
};
