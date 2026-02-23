<?php
$file = __DIR__ . $_SERVER['REQUEST_URI'];
if (is_file($file)) {
    return false;
}
include_once __DIR__ . '/index.php';
