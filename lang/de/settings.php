<?php

declare(strict_types=1);

if (!defined('DOKU_INC')) {
    die();
}

require_once __DIR__ . '/../../conf/config_keys.php';

$lang = [
    CONFIG_LOCATION => 'Lokal oder extern gehostete Dateien verwenden?',
    CONFIG_LOCATION . '_o_local' => 'lokal bereitgestellt',
    CONFIG_LOCATION . '_o_latest' => 'extern bereitgestellt',
];
