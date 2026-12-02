<?php

declare(strict_types=1);

if (!defined('DOKU_INC')) {
    die();
}

require_once __DIR__ . '/../../conf/config_keys.php';

$lang = [
    CONFIG_LOCATION => 'Utiliser des fichiers hébergés localement ou à distance ?',
    CONFIG_LOCATION . '_o_local' => 'hébergés localement',
    CONFIG_LOCATION . '_o_latest' => 'hébergés à distance',
];
