<?php

return [
    'user' => [
        'model' => App\Models\User::class,
        'foreign_key' => 'id_user',
        'columns' => [
            'name' => 'nama',
            'avatar' => 'profile_photo_path',
            'designation' => 'designation',
            'bio' => 'bio',
        ],
    ],
    'tables' => [
        'prefix' => 'fblog_',
    ],
];
