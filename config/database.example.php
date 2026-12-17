<?php

if (!defined('VIP_ADMIN_DB_BOOTSTRAP')) {
    http_response_code(404);
    exit;
}

return [
    'host' => 'localhost',
    'port' => 3306,
    'database' => 'vip_digital_hub',
    'username' => '',
    'password' => '',
    'charset' => 'utf8mb4',
];
