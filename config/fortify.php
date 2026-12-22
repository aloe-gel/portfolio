<?php

return [
    'guard' => 'web',
    'middleware' => ['web'],
    'passwords' => 'users',
    'username' => 'email',
    'email' => 'email',
    'lowercase_usernames' => true,
    'home' => '/admin',
    'views' => true,
    'limiters' => ['login' => 'login'],
    'features' => [],
];
