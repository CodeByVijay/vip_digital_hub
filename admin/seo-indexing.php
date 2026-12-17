<?php

require __DIR__ . '/private/seo-editor.php';
$db = adminDb();
$activePage = 'seo-indexing.php';
$pageTitle = 'Sitemap & Indexing';
$global = vipSeoSettings();
$websiteName = siteSetting('company_name');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        siteEditorCsrf();
        $websiteName = vipSeoAdminText('company_name', 'Website name', 120);
        $global = [
            'base_url' => vipSeoAdminText('base_url', 'Production website URL', 350),
            'default_title' => vipSeoAdminText('default_title', 'Default SEO title', 180),
            'default_description' => vipSeoAdminText('default_description', 'Default meta description', 500),
            'default_image' => siteEditorInput('default_image'),
            'indexing' => ($_POST['indexing'] ?? '') === '1',
        ];
        if ($websiteName === '') {
            throw new InvalidArgumentException('Enter a website name.');
        }
        if (($global['base_url'] !== '' || $global['indexing']) && !vipSeoProductionUrl($global['base_url'])) {
            throw new InvalidArgumentException('Enter a public HTTPS production URL with an optional site subdirectory.');
        }
        if ($global['base_url'] !== '') {
            $global['base_url'] = rtrim($global['base_url'], '/') . '/';
        }
        $db->beginTransaction();
        siteEditorImage($db, $global['default_image']);
        vipSeoAdminSetting($db, 'company_name', $websiteName);
        vipSeoAdminSetting($db, 'seo_global', json_encode($global, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
        $db->commit();
        siteEditorSave($activePage);
    } catch (InvalidArgumentException $error) {
        if ($db->inTransaction()) { $db->rollBack(); }
        $siteEditorError = $error->getMessage();
    } catch (Throwable $error) {
        if ($db->inTransaction()) { $db->rollBack(); }
        $siteEditorError = 'Could not save the SEO settings.';
    }
}

$storedGlobal = vipSeoSettings();
$productionCount = count(vipSeoSitemap($storedGlobal));
$isProduction = vipSeoIsProduction($storedGlobal, vipSeoRequest());
$live = $isProduction && $storedGlobal['indexing'];
require __DIR__ . '/private/layout-header.php';
?>
<div class="cms-page-header">
    <div class="cms-page-header-copy"><h1>Sitemap &amp; Indexing</h1><p>Set global SEO defaults and control production crawler access.</p></div>
    <div class="cms-page-header-actions"><a href="seo-pages.php" class="button button-sm">Page-wise SEO</a></div>
</div>
<?php siteEditorMessages($siteEditorError, $siteEditorNotice); ?>
<section class="kpi-grid-auto" aria-label="Indexing summary">
    <div class="kpi-card"><div><div class="kpi-label">Sitemap URLs on this host</div><div class="kpi-value"><?= $live ? $productionCount : 0 ?></div></div></div>
    <div class="kpi-card"><div><div class="kpi-label">Configured production sitemap URLs</div><div class="kpi-value"><?= $productionCount ?></div></div></div>
    <div class="kpi-card"><div><div class="kpi-label">Indexing on this host</div><div class="kpi-value"><?= $live ? 'Allowed' : 'Disabled' ?></div></div></div>
</section>
<section class="panel">
    <div class="panel-heading">
        <h2>Global SEO Settings</h2>
        <div class="cms-page-header-actions">
            <a class="button button-sm" href="../seo-feed.php?format=sitemap" target="_blank" rel="noopener">View Sitemap</a>
            <a class="button button-sm" href="../seo-feed.php?format=robots" target="_blank" rel="noopener">View Robots Policy</a>
        </div>
    </div>
    <form method="post" class="admin-form" data-track-dirty>
        <?php siteEditorToken(); ?>
        <div class="form-grid-2">
            <?php
            siteEditorField('company_name', 'Website name', $websiteName, 'text', true, 'Uses the same name as General Settings.');
            siteEditorField('base_url', 'Production website URL', $global['base_url'], 'url', false, 'Enter the exact public HTTPS URL and site path, if installed in a subdirectory.');
            siteEditorField('default_title', 'Default SEO title', $global['default_title'], 'text', false, 'Used for the homepage until its own SEO title is set. Other pages use their own titles.');
            siteEditorField('default_description', 'Default meta description', $global['default_description'], 'textarea', false, 'Used for the homepage and pages without a description.');
            siteEditorField('default_image', 'Default social sharing image', $global['default_image'], 'image', false, 'Used when a page has no sharing image or content image. The brand logo is the final default.');
            ?>
            <div class="form-field form-field-full">
                <label class="checkbox-field"><input type="checkbox" name="indexing" value="1"<?= $global['indexing'] ? ' checked' : '' ?>><span>Allow search engine indexing on the production website</span></label>
                <p class="form-hint">Local and staging hosts stay noindex. The sitemap includes public, indexable pages that use their normal production URL.</p>
            </div>
        </div>
        <div class="form-actions form-actions-sticky">
            <button class="button button-primary" type="submit">Save SEO Settings</button>
            <a class="button" href="<?= $activePage ?>">Cancel</a>
        </div>
    </form>
</section>
<?php require __DIR__ . '/private/layout-footer.php'; ?>
