<?php

if (realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === __FILE__) {
    http_response_code(404);
    exit;
}

function vipStoryVideoEmbed(string $url): string
{
    $url = trim($url);
    if ($url === '' || strlen($url) > 500 || preg_match('/[\x00-\x20\x7f\\\\]/', $url)) {
        return '';
    }
    if (!preg_match('~^https?://~i', $url) || !filter_var($url, FILTER_VALIDATE_URL)) {
        return '';
    }
    $parts = parse_url($url);
    $host = strtolower((string) ($parts['host'] ?? ''));
    $path = (string) ($parts['path'] ?? '');
    $query = (string) ($parts['query'] ?? '');

    if (in_array($host, ['youtube.com', 'www.youtube.com', 'm.youtube.com', 'www.youtube-nocookie.com', 'youtube-nocookie.com'], true)) {
        $id = '';
        if ($path === '/watch') {
            parse_str($query, $q);
            $id = is_string($q['v'] ?? null) ? $q['v'] : '';
        } elseif (preg_match('~^/(?:embed|shorts)/([A-Za-z0-9_-]{11})(?:/|$)~', $path, $m)) {
            $id = $m[1];
        }
        if (preg_match('/^[A-Za-z0-9_-]{11}$/D', $id)) {
            return 'https://www.youtube-nocookie.com/embed/' . $id . '?rel=0';
        }
    } elseif ($host === 'youtu.be') {
        if (preg_match('~^/([A-Za-z0-9_-]{11})(?:/|$)~', $path, $m)) {
            return 'https://www.youtube-nocookie.com/embed/' . $m[1] . '?rel=0';
        }
    } elseif ($host === 'vimeo.com' || $host === 'www.vimeo.com') {
        if (preg_match('~^/(\d{6,12})(?:/|$)~', $path, $m)) {
            return 'https://player.vimeo.com/video/' . $m[1];
        }
    } elseif ($host === 'player.vimeo.com') {
        if (preg_match('~^/video/(\d{6,12})(?:/|$)~', $path, $m)) {
            return 'https://player.vimeo.com/video/' . $m[1];
        }
    }

    return '';
}

function vipStorySections(bool $activeOnly = true): array
{
    $db = siteDb();
    if (!$db) {
        return [];
    }
    try {
        $sql = 'SELECT * FROM site_story_sections';
        if ($activeOnly) {
            $sql .= ' WHERE is_active = 1';
        }
        $sql .= ' ORDER BY sort_order ASC, id ASC';
        return $db->query($sql)->fetchAll(PDO::FETCH_ASSOC) ?: [];
    } catch (PDOException $error) {
        if ($error->getCode() === '42S02') {
            return [];
        }
        throw $error;
    }
}

function vipStoryParagraphs(string $body): array
{
    $normalized = trim(str_replace(["\r\n", "\r"], "\n", $body));
    if ($normalized === '') {
        return [];
    }
    $blocks = preg_split("/\n{2,}/", $normalized) ?: [];
    $out = [];
    foreach ($blocks as $block) {
        $trimmed = trim($block);
        if ($trimmed !== '') {
            $out[] = $trimmed;
        }
    }
    return $out;
}
