<?php

foreach ([
    '/tmp/storage/framework/views',
    '/tmp/storage/framework/cache/data',
    '/tmp/storage/framework/sessions',
    '/tmp/storage/logs',
    '/tmp/views',
] as $dir) {
    if (! is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
}

$sqlitePath = '/tmp/database.sqlite';
if (! file_exists($sqlitePath)) {
    touch($sqlitePath);
}

require __DIR__.'/../public/index.php';
