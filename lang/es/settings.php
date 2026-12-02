<?php

declare(strict_types=1);

if (!defined('DOKU_INC')) {
    die();
}

require_once __DIR__ . '/../../conf/config_keys.php';

$lang = [
    CONFIG_LOCATION => '¿Usar archivos alojados localmente o de forma remota?',
    CONFIG_LOCATION . '_o_local' => 'alojados localmente',
    CONFIG_LOCATION . '_o_latest' => 'alojados de forma remota',
];
