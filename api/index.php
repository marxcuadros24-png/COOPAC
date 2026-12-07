<?php

$viewCachePath = '/tmp/views';
if (! is_dir($viewCachePath)) {
    mkdir($viewCachePath, 0755, true);
}

$sqlitePath = '/tmp/database.sqlite';
if (! file_exists($sqlitePath)) {
    touch($sqlitePath);
}

require __DIR__.'/../public/index.php';
