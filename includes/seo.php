<?php

if (realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === __FILE__) {
    http_response_code(404);
    exit;
}

require_once __DIR__ . '/site-data.php';

const VIP_SEO_ROUTES = [
    'index.php' => ['Homepage', 'Global Digital Marketing, Creative & Technology Agency', 'Digital marketing, branding, and web and app development for businesses in India and around the world.', ''],
    'about.php' => ['About Us', 'About Us', 'Meet the digital marketing, creative and technology team serving businesses in India and internationally.', 'static-about'],
    'our-story.php' => ['Our Story', 'Our Story', 'Learn more about VIP Digital Hub.', 'static-our-story'],
    'contact.php' => ['Contact Us', 'Contact Us', 'Contact our team about digital marketing, design or development by phone, email, WhatsApp or enquiry form.', 'static-contact'],
    'consultation.php' => ['Free Consultation', 'Free Consultation', 'Request a free digital growth consultation to discuss your goals, target audience and website.', 'static-consultation'],
    'start-project.php' => ['Start a Project', 'Start a Project', 'Share your brief for digital marketing, website, e-commerce or mobile app development.', 'static-start-project'],
    'services/index.php' => ['Services', 'Services', 'Explore digital marketing, creative design, web development, e-commerce and Android app services.', ''],
    'industries/index.php' => ['Industries', 'Industries We Serve', 'Explore marketing and web solutions for real estate, healthcare, retail, education, hospitality and startups.', ''],
    'portfolio/index.php' => ['Portfolio', 'Portfolio', 'Explore selected design, web, e-commerce and creative concept showcases.', ''],
    'case-studies/index.php' => ['Case Studies', 'Case Studies', 'Explore illustrative strategy frameworks and campaign blueprints for D2C and B2B growth.', ''],
    'blog/index.php' => ['Blog', 'Insights & Blog', 'Read digital marketing, SEO, advertising and web development guides.', ''],
    'privacy-policy.php' => ['Privacy Policy', 'Privacy Policy', 'Learn how the website handles enquiries, essential cookies and optional tracking.', 'static-privacy-policy'],
    'terms-and-conditions.php' => ['Terms & Conditions', 'Terms & Conditions', 'Read the terms and conditions for using this website and making enquiries.', 'static-terms-and-conditions'],
];

const VIP_SEO_CATALOG = [
    'service' => ['Services', 'services/index.php'], 'industry' => ['Industries', 'industries/index.php'],
    'project' => ['Portfolio', 'portfolio/index.php'], 'study' => ['Case Studies', 'case-studies/index.php'],
    'post' => ['Blog', 'blog/index.php'],
];

function vipSeoSettings(): array
{
    return (json_decode(siteSetting('seo_global'), true) ?: []) + [
        'base_url' => '', 'default_title' => '', 'default_description' => '', 'default_image' => '', 'indexing' => false,
    ];
}

function vipSeoAbsolute(string $url): bool
{
    return preg_match('~^https?://~i', $url) === 1 && siteValidUrl($url)
        && parse_url($url, PHP_URL_PASS) === null && strpos($url, '#') === false;
}

function vipSeoProductionUrl(string $url): bool
{
    if (!vipSeoAbsolute($url) || !preg_match('~^https://~i', $url) || strpos($url, '?') !== false) {
        return false;
    }
    $host = strtolower((string) parse_url($url, PHP_URL_HOST));
    $path = (string) parse_url($url, PHP_URL_PATH);
    if (!preg_match('/^(?:[a-z0-9-]+\.)+[a-z][a-z0-9-]*$/D', $host)
        || preg_match('/(?:^|[.-])(localhost|local|internal|staging|stage|preview|dev|test|invalid|example)(?:[.-]|$)/', $host)
        || (parse_url($url, PHP_URL_PORT) !== null && parse_url($url, PHP_URL_PORT) !== 443)) {
        return false;
    }
    return preg_match('~^(/[a-zA-Z0-9_-]+)*/?$~D', $path) === 1
        && !preg_match('~(?:^|/)(staging|stage|preview|dev|test)(?:/|$)~i', $path);
}

function vipSeoRequest(): array
{
    $script = str_replace('\\', '/', realpath($_SERVER['SCRIPT_FILENAME'] ?? '') ?: '');
    $prefix = str_replace('\\', '/', dirname(__DIR__)) . '/';
    $relative = strpos($script, $prefix) === 0 ? substr($script, strlen($prefix)) : '';
    $scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
    $path = $relative !== '' && substr($scriptName, -strlen($relative)) === $relative
        ? substr($scriptName, 0, -strlen($relative)) : '/';
    if (!preg_match('~^/(?:[a-zA-Z0-9_-]+/)*$~D', $path)) {
        $path = '/';
    }
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (int) ($_SERVER['SERVER_PORT'] ?? 0) === 443;
    $host = strtolower($_SERVER['HTTP_HOST'] ?? '');
    $origin = ($https ? 'https://' : 'http://') . $host;
    return ['path' => $path, 'route' => $relative, 'base' => vipSeoAbsolute($origin) ? $origin . $path : $path];
}

function vipSeoIsProduction(array $global, array $request): bool
{
    return vipSeoProductionUrl($global['base_url'])
        && strtolower(rtrim(preg_replace('~:443(?=/|$)~', '', $global['base_url']), '/')) ===
           strtolower(rtrim(preg_replace('~:443(?=/|$)~', '', $request['base']), '/'))
        && rtrim((string) parse_url($global['base_url'], PHP_URL_PATH), '/') === rtrim($request['path'], '/');
}

function vipSeoJoin(string $base, string $path): string
{
    return rtrim($base, '/') . '/' . ltrim($path, '/');
}

function vipSeoOverrides(?string $key = null): array
{
    if (!$db = siteDb()) {
        return [];
    }
    try {
        if ($key !== null) {
            $query = $db->prepare('SELECT settings FROM site_seo WHERE page_key = ?');
            $query->execute([$key]);
            return json_decode($query->fetchColumn() ?: '{}', true) ?: [];
        }
        $items = [];
        foreach ($db->query('SELECT page_key, settings FROM site_seo') as $row) {
            $items[$row['page_key']] = json_decode($row['settings'], true) ?: [];
        }
        return $items;
    } catch (PDOException $error) {
        if ($error->getCode() !== '42S02') {
            throw $error;
        }
        return [];
    }
}

function vipSeoPage(string $route, ?array $record = null, bool $active = true): ?array
{
    if ($record) {
        return ['key' => 'record:' . $record['id'], 'name' => $record['title'], 'title' => $record['title'],
            'description' => $record['excerpt'] ?: $record['body'], 'path' => siteRecordUrl($record),
            'kind' => $record['kind'], 'active' => $active, 'image' => $record['image'], 'record' => $record];
    }
    if (!isset(VIP_SEO_ROUTES[$route])) {
        return null;
    }
    [$name, $title, $description, $contentKey] = VIP_SEO_ROUTES[$route];
    $copy = $contentKey === '' ? [] : sitePage($contentKey);
    return ['key' => $route, 'name' => $name, 'title' => $title,
        'description' => $copy['fields']['copy_2'] ?? $description, 'path' => siteCleanPath($route),
        'kind' => 'page', 'active' => (bool) ($copy['is_active'] ?? true), 'image' => '', 'record' => null];
}

function vipSeoInventory(bool $includeUnpublished = false): array
{
    $pages = [];
    foreach (array_keys(VIP_SEO_ROUTES) as $route) {
        $pages[$route] = vipSeoPage($route);
    }
    if ($db = siteDb()) {
        $condition = $includeUnpublished ? '' : ' AND is_active = 1 AND (kind <> \'post\' OR published_on <= CURRENT_DATE)';
        $query = $db->query("SELECT id, kind, slug, legacy_slug, title, excerpt, LEFT(body, 300) AS body, image,
            is_active AND (kind <> 'post' OR COALESCE(published_on <= CURRENT_DATE, 0)) AS public_now
            FROM site_catalog WHERE kind IN ('service','industry','project','study','post')" . $condition
            . ' ORDER BY FIELD(kind, \'service\', \'industry\', \'project\', \'study\', \'post\'), sort_order, id');
        foreach ($query as $record) {
            $page = vipSeoPage('', $record, (bool) $record['public_now']);
            $pages[$page['key']] = $page;
        }
    }
    return $pages;
}

function vipSeoNormalizeCanonical(string $canonical, string $base): string
{
    $prefix = rtrim($base, '/') . '/';
    if (stripos($canonical, $prefix) === 0) {
        return vipSeoJoin($base, siteCleanPath(substr($canonical, strlen($prefix))));
    }
    return $canonical;
}

function vipSeoMetadata(array $page, array $global, array $saved, string $base): array
{
    $name = siteSetting('company_name');
    $title = $page['title'] . ($name !== '' ? ' — ' . $name : '');
    if ($page['key'] === 'index.php' && $global['default_title'] !== '') {
        $title = $global['default_title'];
    }
    $description = trim(preg_replace('/\s+/u', ' ', strip_tags($page['description'])));
    if ($page['key'] === 'index.php' && $global['default_description'] !== '') {
        $description = $global['default_description'];
    }
    $canonical = isset($saved['canonical']) && $saved['canonical'] !== ''
        ? vipSeoNormalizeCanonical($saved['canonical'], $base)
        : vipSeoJoin($base, $page['path']);
    $meta = [
        'title' => $saved['title'] ?? $title,
        'description' => $saved['description'] ?? ($page['key'] === 'index.php' && $global['default_description'] !== ''
            ? $description : mb_strimwidth($description ?: ($global['default_description'] ?: siteSetting('company_description')), 0, 175, '…', 'UTF-8')),
        'canonical' => $canonical,
        'index' => $saved['index'] ?? 'index', 'follow' => $saved['follow'] ?? 'follow',
        'og_image' => $saved['og_image'] ?? ($page['image'] ?: ($global['default_image'] ?: siteSetting('logo'))),
    ];
    $meta['og_title'] = $saved['og_title'] ?? $meta['title'];
    $meta['og_description'] = $saved['og_description'] ?? $meta['description'];
    $meta['social_image'] = $saved['social_image'] ?? $meta['og_image'];
    return $meta;
}

function vipSeoImageUrl(string $image, string $base): string
{
    $path = siteImage($image);
    return $path === '' ? '' : vipSeoJoin($base, $path);
}

function vipSeoSitemap(array $global): array
{
    if (!$global['indexing'] || !vipSeoProductionUrl($global['base_url'])) {
        return [];
    }
    $overrides = vipSeoOverrides();
    $urls = [];
    foreach (vipSeoInventory() as $page) {
        $saved = $overrides[$page['key']] ?? [];
        $default = vipSeoJoin($global['base_url'], $page['path']);
        $savedCanonical = isset($saved['canonical']) && $saved['canonical'] !== ''
            ? vipSeoNormalizeCanonical($saved['canonical'], $global['base_url'])
            : $default;
        if ($page['active'] && ($saved['index'] ?? 'index') === 'index' && $savedCanonical === $default) {
            $urls[] = $default;
        }
    }
    return $urls;
}

function vipSeoSchema(array $page, array $meta, string $base, array $faqs): array
{
    $home = vipSeoJoin($base, '');
    $name = siteSetting('company_name');
    $logo = vipSeoImageUrl(siteSetting('logo'), $base);
    $organization = ['@type' => 'Organization', '@id' => $home . '#organization', 'name' => $name, 'url' => $home];
    if ($logo !== '') {
        $organization['logo'] = $logo;
    }
    $contact = array_filter(['telephone' => siteSetting('phone'), 'email' => siteSetting('email')]);
    if ($contact) {
        $organization['contactPoint'] = ['@type' => 'ContactPoint', 'contactType' => 'customer service'] + $contact;
    }
    $sameAs = array_values(array_filter([siteSetting('facebook'), siteSetting('instagram'), siteSetting('linkedin'),
        siteSetting('youtube')], 'vipSeoAbsolute'));
    if ($sameAs) {
        $organization['sameAs'] = $sameAs;
    }

    $graph = [$organization, ['@type' => 'WebSite', '@id' => $home . '#website', 'url' => $home,
        'name' => $name, 'publisher' => ['@id' => $organization['@id']]]];
    if ($page['path'] !== '') {
        $crumbs = [['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $home]];
        if (isset(VIP_SEO_CATALOG[$page['kind']])) {
            [$label, $route] = VIP_SEO_CATALOG[$page['kind']];
            $crumbs[] = ['@type' => 'ListItem', 'position' => 2, 'name' => $label, 'item' => vipSeoJoin($base, $route)];
        }
        $crumbs[] = ['@type' => 'ListItem', 'position' => count($crumbs) + 1, 'name' => $page['name'], 'item' => $meta['canonical']];
        $graph[] = ['@type' => 'BreadcrumbList', 'itemListElement' => $crumbs];
    }
    if ($page['kind'] === 'service') {
        $graph[] = ['@type' => 'Service', 'name' => $page['name'], 'description' => $meta['description'],
            'url' => $meta['canonical'], 'provider' => ['@id' => $organization['@id']]];
    } elseif ($page['kind'] === 'post') {
        $article = ['@type' => 'BlogPosting', 'headline' => $page['name'], 'description' => $meta['description'],
            'mainEntityOfPage' => $meta['canonical'], 'datePublished' => $page['record']['published_on'],
            'publisher' => ['@id' => $organization['@id']]];
        $image = vipSeoImageUrl($page['record']['image'], $base);
        if ($image !== '') {
            $article['image'] = $image;
        }
        $graph[] = $article;
    }
    if ($faqs) {
        $graph[] = ['@type' => 'FAQPage', 'mainEntity' => array_map(function ($faq) {
            return ['@type' => 'Question', 'name' => $faq['question'],
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => $faq['answer']]];
        }, $faqs)];
    }
    return ['@context' => 'https://schema.org', '@graph' => $graph];
}
