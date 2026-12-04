<?php

use App\Models\Player;
use Illuminate\Support\Facades\Artisan;

Artisan::command('site:make-admin {login}', function (string $login) {
    $player = Player::where('login', $login)->firstOrFail();
    $player->is_admin = true;
    $player->save();
    $this->info("Администратор: {$login}");
})->purpose('Назначить администратором существующего пользователя');
