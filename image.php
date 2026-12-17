<?php

require __DIR__ . '/includes/site-data.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$image = $id ? (siteMedia()[$id] ?? null) : null;
$types = ['jpg' => 'image/jpeg', 'png' => 'image/png', 'webp' => 'image/webp', 'gif' => 'image/gif'];
if (!$image || !preg_match('/^[a-f0-9]{32}\.(jpg|png|webp|gif)$/D', $image['filename'], $match)
    || !is_file($file = __DIR__ . '/config/media/' . $image['filename'])) {
    http_response_code(404);
    exit;
}
header('Content-Type: ' . $types[$match[1]]);
header('X-Content-Type-Options: nosniff');
header('Cache-Control: no-cache');
header('Content-Length: ' . filesize($file));
readfile($file);
