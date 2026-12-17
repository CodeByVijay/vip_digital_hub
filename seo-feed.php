<?php

require __DIR__ . '/includes/seo.php';

$format = $_GET['format'] ?? '';
$global = vipSeoSettings();
$request = vipSeoRequest();
$live = $global['indexing'] && vipSeoIsProduction($global, $request);
header('Cache-Control: no-store');

if ($format === 'robots') {
    header('Content-Type: text/plain; charset=UTF-8');
    echo "User-agent: *\n";
    if (!$live) {
        echo "Disallow: /\n";
        exit;
    }
    foreach (['admin/', 'config/', 'includes/', '.git/'] as $directory) {
        echo 'Disallow: ' . $request['path'] . $directory . "\n";
    }
    $alias = basename((string) parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH)) === 'robots.txt';
    echo 'Sitemap: ' . vipSeoJoin($global['base_url'], $alias ? 'sitemap.xml' : 'seo-feed.php?format=sitemap') . "\n";
    exit;
}

if ($format !== 'sitemap') {
    http_response_code(404);
    header('X-Robots-Tag: noindex, nofollow');
    exit;
}
header('Content-Type: application/xml; charset=UTF-8');
if (!$live) {
    header('X-Robots-Tag: noindex, nofollow');
}
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
foreach ($live ? vipSeoSitemap($global) : [] as $url) {
    echo '  <url><loc>' . htmlspecialchars($url, ENT_QUOTES | ENT_XML1, 'UTF-8') . "</loc></url>\n";
}
echo "</urlset>\n";
