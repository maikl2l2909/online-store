<?php

function is_retail() {
    $serverName = $_SERVER['SERVER_NAME'] ?? '';
    $subDomain = explode('.', $serverName)[0];
    return 'opt' !== $subDomain;
}

function is_wholesale() {
    return !is_retail();
}

function isRetail() {
    return is_retail();
}

function isWholesale() {
    return is_wholesale();
}

defined('APP_IS_RETAIL') or define('APP_IS_RETAIL', is_retail());

defined('APP_IS_WHOLESALE') or define('APP_IS_WHOLESALE', is_wholesale());
