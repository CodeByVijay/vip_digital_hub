<?php

require __DIR__ . '/private/seo-editor.php';
require __DIR__ . '/private/pagination.php';
$db = adminDb();
$global = vipSeoSettings();
$pages = vipSeoInventory(true);
$activePage = 'seo-pages.php';
$pageTitle = 'Page-wise SEO';
$edit = is_string($_GET['edit'] ?? null) ? $_GET['edit'] : '';
$page = $pages[$edit] ?? null;
if ($edit !== '' && !$page) {
    http_response_code(404);
    $siteEditorError = 'The selected page is unavailable.';
}
$fields = [
    'title' => ['SEO title', 'text', 180, 'Leave blank to use the page title. Aim for about 50–60 characters.'],
    'description' => ['Meta description', 'textarea', 500, 'Use a concise page summary. Aim for about 150–160 characters.'],
    'canonical' => ['Canonical URL override', 'url', 600, 'Leave blank to use this page’s normal production URL. Enter a full HTTP or HTTPS URL.'],
    'og_title' => ['Open Graph title', 'text', 180, 'Leave blank to use the effective SEO title.'],
    'og_description' => ['Open Graph description', 'textarea', 500, 'Leave blank to use the effective meta description.'],
    'og_image' => ['Open Graph image', 'image', 255, 'Select an image from the Media Library or use the page or site default.'],
    'social_image' => ['Social sharing image', 'image', 255, 'Optional image for X and sites that read Twitter Card metadata.'],
];

if ($page) {
    $saved = vipSeoOverrides($edit);
    $editUrl = adminPaginationUrl($activePage, ['edit' => $edit]);
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        try {
            siteEditorCsrf();
            if (siteEditorInput('action') === 'reset') {
                $db->prepare('DELETE FROM site_seo WHERE page_key = ?')->execute([$edit]);
                $_SESSION['site_editor_notice'] = 'Default SEO metadata restored.';
                adminRedirect($editUrl);
            }
            if (siteEditorInput('action') !== 'save') {
                throw new InvalidArgumentException('Select an available SEO action.');
            }
            foreach ($fields as $key => [$label, $type, $limit, $hint]) {
                $saved[$key] = siteEditorInput($key);
            }
            foreach (['index', 'follow'] as $key) {
                $saved[$key] = siteEditorInput($key);
            }
            foreach ($fields as $key => [$label, $type, $limit, $hint]) {
                vipSeoAdminText($key, $label, $limit);
            }
            if ($saved['canonical'] !== '' && !vipSeoAbsolute($saved['canonical'])) {
                throw new InvalidArgumentException('Enter a full HTTP or HTTPS canonical URL without a fragment.');
            }
            if (!in_array($saved['index'], ['index', 'noindex'], true) || !in_array($saved['follow'], ['follow', 'nofollow'], true)) {
                throw new InvalidArgumentException('Choose valid indexing and follow options.');
            }
            $db->beginTransaction();
            foreach (['og_image', 'social_image'] as $field) {
                siteEditorImage($db, $saved[$field]);
            }
            $payload = json_encode(array_filter($saved, function ($value) { return $value !== ''; }), JSON_UNESCAPED_UNICODE);
            $db->prepare('INSERT INTO site_seo (page_key, settings) VALUES (?, ?)
                ON DUPLICATE KEY UPDATE settings = ?')->execute([$edit, $payload, $payload]);
            $db->commit();
            siteEditorSave($editUrl);
        } catch (InvalidArgumentException $error) {
            if ($db->inTransaction()) { $db->rollBack(); }
            $siteEditorError = $error->getMessage();
        } catch (Throwable $error) {
            if ($db->inTransaction()) { $db->rollBack(); }
            $siteEditorError = 'Could not save page SEO. Check that the Phase 2.4 SQL has been imported.';
        }
    }

    $base = $global['base_url'] ?: vipSeoRequest()['base'];
    $defaults = vipSeoMetadata($page, $global, [], $base);
    $pageTitle = 'SEO · ' . $page['name'];
    require __DIR__ . '/private/layout-header.php';
    ?>
    <nav class="cms-breadcrumb" aria-label="Breadcrumb">
        <a href="<?= $activePage ?>">Page-wise SEO</a>
        <span aria-hidden="true">/</span>
        <span><?= adminEscape($page['name']) ?></span>
    </nav>
    <div class="cms-page-header">
        <div class="cms-page-header-copy">
            <h1><?= adminEscape($pageTitle) ?></h1>
            <p><?= adminEscape($defaults['canonical']) ?></p>
        </div>
        <div class="cms-page-header-actions">
            <?php if (!$page['active']): ?><span class="badge badge-muted">Unpublished or inactive</span><?php endif; ?>
            <a class="button button-sm" href="../<?= adminEscape($page['path']) ?>" target="_blank" rel="noopener"><i data-lucide="external-link" aria-hidden="true"></i><span>View on Website</span></a>
            <a class="button button-sm" href="<?= $activePage ?>">All Pages</a>
        </div>
    </div>
    <?php siteEditorMessages($siteEditorError, $siteEditorNotice); ?>
    <div class="cms-workspace has-preview">
        <section class="panel">
            <form method="post" class="admin-form" data-track-dirty id="seo-editor">
                <?php siteEditorToken(); ?>
                <fieldset class="field-group">
                    <legend>Search Engine Metadata</legend>
                    <div class="form-grid-2">
                        <?php
                        siteEditorField('title', $fields['title'][0], $saved['title'] ?? '', $fields['title'][1], false, $fields['title'][3]);
                        siteEditorField('canonical', $fields['canonical'][0], $saved['canonical'] ?? '', $fields['canonical'][1], false, $fields['canonical'][3]);
                        siteEditorField('description', $fields['description'][0], $saved['description'] ?? '', $fields['description'][1], false, $fields['description'][3]);
                        ?>
                    </div>
                </fieldset>
                <fieldset class="field-group">
                    <legend>Social Sharing (Open Graph &amp; Card)</legend>
                    <div class="form-grid-2">
                        <?php
                        siteEditorField('og_title', $fields['og_title'][0], $saved['og_title'] ?? '', $fields['og_title'][1], false, $fields['og_title'][3], true);
                        siteEditorField('og_description', $fields['og_description'][0], $saved['og_description'] ?? '', $fields['og_description'][1], false, $fields['og_description'][3]);
                        siteEditorField('og_image', $fields['og_image'][0], $saved['og_image'] ?? '', $fields['og_image'][1], false, $fields['og_image'][3]);
                        siteEditorField('social_image', $fields['social_image'][0], $saved['social_image'] ?? '', $fields['social_image'][1], false, $fields['social_image'][3]);
                        ?>
                    </div>
                </fieldset>
                <fieldset class="field-group">
                    <legend>Crawler Directives</legend>
                    <div class="form-grid-2">
                        <?php vipSeoAdminSelect('index', 'Indexing', ['index' => 'Index', 'noindex' => 'Noindex'], $saved['index'] ?? 'index',
                            'Global indexing permission and production host checks take precedence.'); ?>
                        <?php vipSeoAdminSelect('follow', 'Links', ['follow' => 'Follow', 'nofollow' => 'Nofollow'], $saved['follow'] ?? 'follow',
                            'Choose whether search engines may follow links from this page.'); ?>
                    </div>
                </fieldset>
                <div class="form-actions form-actions-sticky">
                    <button class="button button-primary" name="action" value="save">Save SEO</button>
                    <button class="button" name="action" value="reset" formnovalidate>Reset to Default</button>
                    <a class="button" href="<?= $activePage ?>">Cancel</a>
                </div>
            </form>
        </section>
        <aside class="cms-preview-pane cms-preview-stack" aria-label="SEO previews">
            <section class="panel">
                <div class="panel-heading"><h2>Search Result Preview</h2></div>
                <div class="serp-preview-box">
                    <div class="serp-url" id="seo-preview-url"></div>
                    <div class="serp-title" id="seo-preview-title"></div>
                    <div class="serp-desc" id="seo-preview-description"></div>
                </div>
            </section>
            <section class="panel">
                <div class="panel-heading"><h2>Social Sharing Preview</h2></div>
                <div class="social-preview-card">
                    <div class="social-preview-media">
                        <img id="seo-preview-image" alt="" loading="lazy" hidden>
                    </div>
                    <div class="social-preview-body">
                        <div class="social-preview-title" id="seo-preview-social-title"></div>
                        <div class="social-preview-desc" id="seo-preview-social-description"></div>
                    </div>
                </div>
            </section>
        </aside>
    </div>
    <?php $defaults['image_preview'] = siteImage($defaults['og_image'], '../'); ?>
    <script type="application/json" id="seo-preview-defaults"><?= json_encode($defaults, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?></script>
    <script defer src="<?= adminAssetUrl('assets/js/admin-seo.js') ?>"></script>
    <?php
    require __DIR__ . '/private/layout-footer.php';
    return;
}

$state = adminPaginationRead(false);
$matches = array_filter($pages, function ($item) use ($state) {
    $text = $item['name'] . ' ' . $item['path'] . ' ' . (VIP_SEO_CATALOG[$item['kind']][0] ?? '');
    return $state['q'] === '' || mb_stripos($text, $state['q'], 0, 'UTF-8') !== false;
});
$pager = adminPaginationCompute(count($matches), $state['page'], $state['per_page']);
$rows = array_slice($matches, $pager['offset'], $pager['per_page']);
$overrides = vipSeoOverrides();
require __DIR__ . '/private/layout-header.php';
?>
<div class="cms-page-header">
    <div class="cms-page-header-copy"><h1>Page-wise SEO</h1><p>Manage search and sharing metadata for public pages and catalog content.</p></div>
    <div class="cms-page-header-actions"><a href="seo-indexing.php" class="button button-sm">Global SEO Settings</a></div>
</div>
<?php siteEditorMessages($siteEditorError, $siteEditorNotice); ?>
<section class="panel panel-tight">
    <div class="panel-header-bar"><h2>Public Pages (<?= (int)$pager['total'] ?>)</h2></div>
    <?php adminPaginationToolbar($activePage, [], $state, 'Search name, URL or section', false); ?>
    <div class="table-scroll">
        <table class="admin-table">
            <thead><tr><th>Page</th><th>Website URL</th><th>Visibility</th><th>Metadata</th><th>Actions</th></tr></thead>
            <tbody>
            <?php foreach ($rows as $item): ?>
                <tr>
                    <td><?= adminEscape($item['name']) ?></td>
                    <td><?= adminEscape('/' . $item['path']) ?></td>
                    <td><span class="badge <?= $item['active'] ? 'badge-success' : 'badge-muted' ?>"><?= $item['active'] ? 'Public' : 'Unpublished or inactive' ?></span></td>
                    <td><?= isset($overrides[$item['key']]) ? 'Customized' : 'Default' ?></td>
                    <td><div class="table-actions">
                        <a class="button button-sm" href="<?= adminEscape(adminPaginationUrl($activePage, ['edit' => $item['key']])) ?>">Edit SEO</a>
                        <?php if ($item['active']): ?><a class="button button-sm" href="../<?= adminEscape($item['path']) ?>" target="_blank" rel="noopener">View</a><?php endif; ?>
                    </div></td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$rows): ?><tr><td colspan="5">No pages match your search.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php adminPaginationFooter($activePage, $state, $pager, 'pages'); ?>
</section>
<?php require __DIR__ . '/private/layout-footer.php'; ?>
