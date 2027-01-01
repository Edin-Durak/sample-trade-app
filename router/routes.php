<?php

$user_id = false;

return [
    '/' => 'controllers/index.php',
    '/profiles' => 'controllers/profile/index.php',
    '/profile' => 'controllers/profile/edit.php',
    '/profile/create' => 'controllers/profile/create.php',
    '/login' => 'controllers/login/index.php',
    '/logout' => 'controllers/logout/index.php',
    '/parameters' => 'controllers/parameters/index.php',
    '/parameters/create' => 'controllers/parameters/create.php',
    '/parameters/edit' => 'controllers/parameters/edit.php',
    '/sample-types' => 'controllers/sample-types/index.php',
    '/sample-types/create' => 'controllers/sample-types/create.php',
    '/sample-types/edit' => 'controllers/sample-types/edit.php',
    '/sample-types/config' => 'controllers/sample-types/config.php',
    '/measurements' => 'controllers/measurements/index.php',
    '/measurements/create' => 'controllers/measurements/create.php',
    '/measurements/edit' => 'controllers/measurements/edit.php',
];
