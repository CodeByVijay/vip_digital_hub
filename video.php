<?php

require __DIR__ . '/includes/site-data.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$db = siteDb();
if (!$id || !$db) {
    http_response_code(404);
    exit;
}

try {
    $stmt = $db->prepare("SELECT video_value, is_active FROM site_story_sections WHERE id = ? AND video_type = 'mp4'");
    $stmt->execute([$id]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
} catch (PDOException $error) {
    http_response_code(404);
    exit;
}

if (!$row || (int) $row['is_active'] !== 1 || !(sitePage('static-our-story')['is_active'] ?? 0)
    || !preg_match('/^[a-f0-9]{32}\.mp4$/D', (string) $row['video_value'])
    || !is_file($file = __DIR__ . '/config/media/' . $row['video_value'])) {
    http_response_code(404);
    exit;
}

$size = filesize($file);
if ($size === false) {
    http_response_code(404);
    exit;
}

$start = 0;
$end = $size - 1;
$status = 200;

if (isset($_SERVER['HTTP_RANGE']) && preg_match('/^bytes=(\d*)-(\d*)$/i', trim($_SERVER['HTTP_RANGE']), $range)) {
    $rStart = $range[1] !== '' ? (int) $range[1] : null;
    $rEnd = $range[2] !== '' ? (int) $range[2] : null;
    if ($rStart === null && $rEnd !== null && $rEnd > 0) {
        $start = max(0, $size - $rEnd);
        $end = $size - 1;
    } elseif ($rStart !== null) {
        $start = $rStart;
        $end = $rEnd !== null ? min($rEnd, $size - 1) : $size - 1;
    }
    if ($start > $end || $start >= $size) {
        header('HTTP/1.1 416 Range Not Satisfiable');
        header('Content-Range: bytes */' . $size);
        exit;
    }
    $status = 206;
}

if ($status === 206) {
    header('HTTP/1.1 206 Partial Content');
    header('Content-Range: bytes ' . $start . '-' . $end . '/' . $size);
}

$length = $end - $start + 1;
header('Content-Type: video/mp4');
header('Accept-Ranges: bytes');
header('Content-Length: ' . $length);
header('X-Content-Type-Options: nosniff');
header('Cache-Control: private, max-age=3600');

$handle = fopen($file, 'rb');
if ($handle === false) {
    http_response_code(500);
    exit;
}
if ($start > 0) {
    fseek($handle, $start);
}
$remaining = $length;
while ($remaining > 0 && !feof($handle)) {
    $chunk = fread($handle, min(8192, $remaining));
    if ($chunk === false) {
        break;
    }
    echo $chunk;
    $remaining -= strlen($chunk);
}
fclose($handle);
