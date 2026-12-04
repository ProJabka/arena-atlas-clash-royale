<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('players', fn (Blueprint $table) => $table->boolean('is_admin')->default(false));
        Schema::create('articles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('player_id')->constrained('players')->cascadeOnDelete();
            $table->string('title', 180);
            $table->string('category', 30);
            $table->text('body');
            $table->string('source_url')->nullable();
            $table->timestamps();
        });
        Schema::create('decks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('player_id')->constrained('players')->cascadeOnDelete();
            $table->string('name', 80);
            $table->json('cards');
            $table->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('decks');
        Schema::dropIfExists('articles');
        Schema::table('players', fn (Blueprint $table) => $table->dropColumn('is_admin'));
    }
};
