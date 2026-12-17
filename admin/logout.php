<?php

require __DIR__ . '/private/bootstrap.php';
if (empty($_SESSION['admin_id'])) {
    adminRedirect('login.php');
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    http_response_code(405);
    exit('Use the Logout button in the admin panel.');
}

if (!adminCsrfValid()) {
    http_response_code(403);
    exit('Your form expired. Return to the admin panel and try again.');
}

$_SESSION = [];
setcookie(session_name(), '', time() - 3600, $adminCookiePath, '', $adminCookieSecure, true);
session_destroy();
adminRedirect('login.php');
