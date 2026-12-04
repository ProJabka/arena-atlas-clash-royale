<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() !== 'sqlite') {
            return;
        }

        DB::statement('
            CREATE TABLE players_new (
                id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
                login TEXT NOT NULL UNIQUE,
                password VARCHAR(255) NOT NULL,
                best_score INTEGER NOT NULL DEFAULT 0,
                created_at DATETIME NULL,
                updated_at DATETIME NULL
            )
        ');
        DB::statement('
            INSERT INTO players_new
                (id, login, password, best_score, created_at, updated_at)
            SELECT id, login, password, best_score, created_at, updated_at
            FROM players
        ');
        DB::statement('DROP TABLE players');
        DB::statement('ALTER TABLE players_new RENAME TO players');
    }

    public function down(): void
    {
        // Ограничение длины логина намеренно не возвращается.
    }
};
