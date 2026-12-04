<?php

return [
    // Argon2id не имеет ограничения bcrypt в 72 байта.
    'driver' => 'argon2id',

    'argon' => [
        'memory' => 65536,
        'threads' => 1,
        'time' => 4,
        // Разрешаем вход существующим игрокам с прежним bcrypt-хешем.
        'verify' => false,
    ],

    'rehash_on_login' => true,
];
