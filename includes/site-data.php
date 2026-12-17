<?php

if (realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === __FILE__) {
    http_response_code(404);
    exit;
}

ini_set('display_errors', '0');

require_once __DIR__ . '/../admin/private/database.php';

function siteDb(): ?PDO
{
    static $checked = false;
    static $db;
    if (!$checked) {
        $checked = true;
        try {
            $connection = adminDb();
            if ($connection->query("SELECT 1 FROM site_content_imports WHERE import_name = 'website_management_v1'")->fetchColumn()) {
                $db = $connection;
            }
        } catch (Throwable $error) {
            error_log('VIP website database unavailable: ' . $error->getCode());
        }
    }
    return $db;
}

function siteEscape(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function siteValidUrl(string $url): bool
{
    if ($url === '' || preg_match('/[\x00-\x20\x7f\\\\]/', $url)) {
        return false;
    }
    if (preg_match('~^https?://~i', $url)) {
        return filter_var($url, FILTER_VALIDATE_URL) !== false && parse_url($url, PHP_URL_USER) === null;
    }
    return strpos($url, '//') !== 0 && !preg_match('~(^|/|%2f)\.{2}(?:/|$)~i', $url)
        && preg_match('~^(?:\#|/?[a-z0-9])[-a-z0-9_./%?&=+#,;\x7e]*$~iD', $url) === 1;
}

function siteCleanPath(string $url): string
{
    $url = ltrim($url, '/');
    if ($url === '' || preg_match('~^(?:admin(?:/|$)|assets/|config/|includes/|image\.php|video\.php|seo-feed\.php|404\.php)~i', $url)) {
        return $url;
    }
    $fragment = '';
    $hashPos = strpos($url, '#');
    if ($hashPos !== false) {
        $fragment = substr($url, $hashPos);
        $url = substr($url, 0, $hashPos);
    }
    $query = '';
    $qPos = strpos($url, '?');
    if ($qPos !== false) {
        $query = substr($url, $qPos + 1);
        $url = substr($url, 0, $qPos);
    }
    $clean = $url;
    if ($url === 'index.php') {
        $clean = '';
    } elseif (preg_match('~^(services|industries|portfolio|case-studies|blog)/index\.php$~', $url, $m)) {
        $clean = $m[1];
    } elseif (preg_match('~^(services|industries)/detail\.php$~', $url, $m)
        || preg_match('~^(portfolio)/project-details\.php$~', $url, $m)
        || preg_match('~^(case-studies)/case-study-details\.php$~', $url, $m)
        || preg_match('~^(blog)/blog-details\.php$~', $url, $m)) {
        parse_str($query, $params);
        if (isset($params['slug']) && is_string($params['slug']) && preg_match('/^[a-z0-9-]+$/D', $params['slug'])) {
            $clean = $m[1] . '/' . rawurlencode($params['slug']);
            unset($params['slug']);
            $query = http_build_query($params);
        }
    } elseif (preg_match('~^(services|industries)/([a-z0-9-]+)\.php$~', $url, $m)) {
        $clean = $m[1] . '/' . $m[2];
    } elseif (preg_match('~^(about|our-story|contact|consultation|start-project|privacy-policy|terms-and-conditions)\.php$~', $url, $m)) {
        $clean = $m[1];
    }
    return $clean . ($query !== '' ? '?' . $query : '') . $fragment;
}

function siteUrl(string $url, string $basePath = ''): string
{
    if (preg_match('~^(?:https?://|#|mailto:|tel:)~i', $url)) {
        return $url;
    }
    $clean = siteCleanPath($url);
    if ($clean === '' || $clean[0] === '#' || $clean[0] === '?') {
        return ($basePath !== '' ? $basePath : './') . $clean;
    }
    return $basePath . $clean;
}

function siteImage(string $image, string $basePath = ''): string
{
    if (preg_match('/^media:(\d+)$/D', $image, $match)) {
        $id = (int) $match[1];
        $media = siteMedia()[$id] ?? null;
        if ($media) {
            return $basePath . 'image.php?id=' . $id . '&v=' . rawurlencode($media['filename']);
        }
        return '';
    }
    if ($image === '') {
        return '';
    }
    $file = dirname(__DIR__) . '/' . $image;
    return $basePath . $image . '?v=' . (is_file($file) ? filemtime($file) : '1');
}

function siteMedia(): array
{
    static $media;
    if ($media === null) {
        $media = siteDb() ? siteDb()->query('SELECT * FROM site_media ORDER BY name, id')->fetchAll(PDO::FETCH_UNIQUE | PDO::FETCH_ASSOC) : [];
    }
    return $media;
}

function siteSetting(string $key, string $default = ''): string
{
    static $settings;
    if ($settings === null) {
        $settings = siteDb() ? siteDb()->query('SELECT setting_key, setting_value FROM site_settings')->fetchAll(PDO::FETCH_KEY_PAIR) : [];
    }
    return $settings[$key] ?? $default;
}

function sitePage(string $key): array
{
    static $pages = [];
    if (!isset($pages[$key])) {
        $pages[$key] = ['fields' => [], 'is_active' => 1, 'sort_order' => 0];
        if ($db = siteDb()) {
            $query = $db->prepare('SELECT * FROM site_pages WHERE page_key = ?');
            $query->execute([$key]);
            if ($row = $query->fetch()) {
                $row['fields'] = json_decode($row['fields'], true) ?: [];
                $pages[$key] = $row;
            }
        }
    }
    return $pages[$key];
}

function siteCopy(array $fields, string $key, string $default): string
{
    return siteEscape($fields[$key] ?? $default);
}

function siteRecords(string $kind, string $placement = ''): array
{
    static $recordLists = [];
    $cacheKey = $kind . ':' . $placement;
    if (isset($recordLists[$cacheKey])) {
        return $recordLists[$cacheKey];
    }
    if (!$db = siteDb()) {
        return [];
    }
    $filter = $placement === 'home' ? ' AND entry.show_home = 1' : ($placement === 'listing' ? ' AND entry.show_listing = 1' : '');
    $query = $db->prepare("SELECT entry.*, category.title AS category_title FROM site_catalog AS entry
        LEFT JOIN site_catalog AS category ON category.id = entry.related_id AND category.kind = 'category' AND category.is_active = 1
        WHERE entry.kind = ? AND entry.is_active = 1
        AND (entry.kind <> 'post' OR entry.published_on <= CURRENT_DATE)$filter ORDER BY entry.sort_order, entry.id");
    $query->execute([$kind]);
    $recordLists[$cacheKey] = $query->fetchAll();
    return $recordLists[$cacheKey];
}

function siteRecordUrl(array $record, string $basePath = ''): string
{
    $dirs = [
        'service' => 'services',
        'industry' => 'industries',
        'project' => 'portfolio',
        'study' => 'case-studies',
        'post' => 'blog',
    ];
    $dir = $dirs[$record['kind']] ?? $record['kind'];
    return $basePath . $dir . '/' . rawurlencode($record['slug']);
}

function siteLinks(string $placement): array
{
    static $placements = [];
    if (!isset($placements[$placement])) {
        $placements[$placement] = [];
        if ($db = siteDb()) {
            $single = 'SELECT * FROM site_links WHERE placement = ? AND is_active = 1 ORDER BY sort_order, id';
            if (strpos($placement, 'footer-') === 0) {
                try {
                    $query = $db->prepare("SELECT link.* FROM site_links AS link
                        LEFT JOIN site_link_footers AS footer ON footer.link_id = link.id
                            AND link.placement = 'header' AND footer.footer_section = ?
                        WHERE link.is_active = 1 AND (link.placement = ? OR footer.link_id IS NOT NULL)
                        ORDER BY COALESCE(footer.sort_order, link.sort_order), link.id");
                    $query->execute([$placement, $placement]);
                } catch (PDOException $error) {
                    if ($error->getCode() !== '42S02') {
                        throw $error;
                    }
                    // Existing footer links also work before the optional table is imported.
                    $query = $db->prepare($single);
                    $query->execute([$placement]);
                }
            } else {
                $query = $db->prepare($single);
                $query->execute([$placement]);
            }
            $placements[$placement] = $query->fetchAll();
        }
    }
    return $placements[$placement];
}

function siteLinkUsesMegaMenu(array $link): bool
{
    return in_array(ltrim($link['url'], '/'), ['services/index.php', 'services'], true);
}

function siteLinkAttributes(array $link, string $basePath): string
{
    return 'href="' . siteEscape(siteUrl($link['url'], $basePath)) . '"'
        . ($link['new_tab'] ? ' target="_blank" rel="noopener noreferrer"' : '');
}

function siteFormOptions(string $options, ?string $selected = null): string
{
    $markup = '';
    foreach (preg_split('/\R/u', $options) as $option) {
        $parts = explode('|', $option, 2);
        if (count($parts) !== 2 || trim($parts[1]) === '') { continue; }
        $markup .= '<option value="' . siteEscape(trim($parts[0])) . '"' . ($selected === trim($parts[0]) ? ' selected' : '') . '>' . siteEscape(trim($parts[1])) . '</option>';
    }
    return $markup;
}

function siteSocialIcon(string $network, string $class = 'w-4 h-4', bool $branded = false): string
{
    static $igCounter = 0;
    if (!preg_match('/^[a-z]+$/D', $network)) {
        return '';
    }
    $path = dirname(__DIR__) . '/assets/images/social/' . $network . '.svg';
    if (!is_file($path)) {
        return '';
    }
    $svg = trim((string)file_get_contents($path));
    $attrs = 'class="' . siteEscape($class) . '" aria-hidden="true"';
    if ($branded) {
        $brandColors = [
            'facebook' => '#1877F2',
            'whatsapp' => '#25D366',
            'linkedin' => '#0A66C2',
            'youtube' => '#FF0000',
        ];
        if (isset($brandColors[$network])) {
            $attrs .= ' style="color:' . $brandColors[$network] . '"';
        } elseif ($network === 'instagram') {
            $igCounter++;
            $gradId = 'vip-ig-grad-' . $igCounter;
            $defs = '<defs><radialGradient id="' . $gradId . '" cx="30%" cy="107%" r="150%">'
                . '<stop offset="0%" stop-color="#FDF497"/>'
                . '<stop offset="5%" stop-color="#FDF497"/>'
                . '<stop offset="45%" stop-color="#FD5949"/>'
                . '<stop offset="60%" stop-color="#D6249F"/>'
                . '<stop offset="90%" stop-color="#285AEB"/>'
                . '</radialGradient></defs>';
            $svg = str_replace('fill="currentColor"', 'fill="url(#' . $gradId . ')"', $svg);
            $svg = preg_replace('/(<svg\b[^>]*>)/', '$1' . $defs, $svg, 1) ?: $svg;
        }
    }
    return preg_replace('/^<svg\b/', '<svg ' . $attrs, $svg, 1) ?: '';
}

function sitePhoneOptions(string $options, string $basePath, ?string $selected = null): string
{
    if ($selected === null || $selected === '') {
        $defaultDial = siteSetting('phone_options_default');
        if ($defaultDial !== '') {
            $selected = $defaultDial;
        }
    }
    $markup = '';
    foreach (preg_split('/\R/u', $options) as $line) {
        $parts = array_map('trim', explode('|', $line, 3));
        if (count($parts) < 2 || !preg_match('/^\+[0-9]{1,8}(?:-[A-Z]{2})?$/D', $parts[0])) { continue; }
        $dial = preg_replace('/-[A-Z]{2}$/', '', $parts[0]);
        $iso = strtolower($parts[2] ?? '');
        $flagPath = 'assets/images/flags/' . $iso . '.svg';
        $flag = $iso !== '' && preg_match('/^[a-z]{2}$/D', $iso) && is_file(dirname(__DIR__) . '/' . $flagPath)
            ? ' data-flag="' . siteEscape(siteImage($flagPath, $basePath)) . '"' : '';
        $search = trim($dial . ' ' . $parts[1] . ' ' . $iso);
        $markup .= '<option value="' . siteEscape($parts[0]) . '"' . $flag
            . ' data-dial="' . siteEscape($dial) . '"'
            . ($iso !== '' ? ' data-iso="' . siteEscape(strtoupper($iso)) . '"' : '')
            . ' data-search="' . siteEscape($search) . '"'
            . ($selected === $parts[0] ? ' selected' : '') . '>'
            . siteEscape($parts[1] . ' (' . $dial . ')') . '</option>';
    }
    return $markup;
}
