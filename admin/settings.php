<?php

require __DIR__ . '/private/site-editor.php';
$groups = [
    'general' => ['General Settings', [
        'company_name'=>['Company name','text'], 'company_description'=>['Company description','textarea'],
        'location'=>['City and region','text'], 'portfolio_limit'=>['Homepage portfolio limit','number'],
    ]],
    'branding' => ['Brand & Logo', [
        'logo'=>['Logo','image'], 'favicon'=>['Favicon','image'], 'brand_wordmark'=>['Wordmark','text'], 'brand_suffix'=>['Wordmark accent text','text'],
    ]],
    'contact' => ['Contact & Social Links', [
        'phone'=>['Phone number','text'], 'email'=>['Email','email'], 'address'=>['Address','textarea'],
        'whatsapp'=>['WhatsApp URL','url'], 'facebook'=>['Facebook URL','url'], 'instagram'=>['Instagram URL','url'],
        'linkedin'=>['LinkedIn URL','url'], 'youtube'=>['YouTube URL','url'],
    ]],
    'header-footer' => ['Header & Footer', [
        'header_button'=>['Header button label','text'], 'header_button_url'=>['Header button link','text'],
        'footer_services'=>['Footer services heading','text'], 'footer_explore'=>['Footer explore heading','text'],
        'footer_contact'=>['Footer contact heading','text'], 'footer_copyright'=>['Copyright text','text'],
    ]],
];
$group = $_GET['group'] ?? 'general';
if (!is_string($group) || !array_key_exists($group, $groups)) { http_response_code(404); exit; }
[$pageTitle,$fields] = $groups[$group];
$activePage = 'settings.php?group=' . $group;
$db = siteDb();
$values = [];
foreach ($fields as $name => $definition) { $values[$name] = siteSetting($name); }

if (!$db) {
    http_response_code(503);
    $siteEditorError = 'Import config/database.sql to enable website management.';
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        siteEditorCsrf();
        $db->beginTransaction();
        $write = $db->prepare('INSERT INTO site_settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = ?');
        foreach ($fields as $name => [$label,$type]) {
            $value = siteEditorInput($name);
            $values[$name] = $value;
            if (mb_strlen($value, 'UTF-8') > 4000 || (($type === 'url' || $name === 'header_button_url') && $value !== '' && !siteValidUrl($value))
                || ($type === 'email' && !filter_var($value, FILTER_VALIDATE_EMAIL))
                || ($name === 'phone' && !preg_match('/^\+?[\d .()\-]{7,30}$/D', $value))
                || ($name === 'portfolio_limit' && !in_array(filter_var($value, FILTER_VALIDATE_INT), range(1, 50), true))
                || (in_array($name, ['company_name','logo','favicon'], true) && $value === '')) {
                throw new InvalidArgumentException('Check the value for ' . $label . '.');
            }
            if ($type === 'image') { siteEditorImage($db, $value); }
            if ($name === 'phone_options' && $value !== '') {
                foreach (preg_split('/\R/u', $value) as $line) {
                    if (trim($line) !== '' && !preg_match('/^\+[0-9]{1,8}(?:-[A-Z]{2})?\s*\|\s*[^|]+(?:\|\s*[a-z]{2})?\s*$/Du',trim($line))) {
                        throw new InvalidArgumentException('Enter each country code as code | label | flag code.');
                    }
                }
            }
            $write->execute([$name,$value,$value]);
        }
        $db->commit();
        siteEditorSave($activePage);
    } catch (Throwable $error) {
        if ($db->inTransaction()) { $db->rollBack(); }
        $siteEditorError = $error instanceof PDOException ? siteEditorDatabaseError($error) : $error->getMessage();
    }
}
require __DIR__ . '/private/layout-header.php';
$groupMeta = [
    'general' => ['Core business details used across page headers, footers, and search metadata.', [
        'company_name' => 'Displayed in browser titles, footer copyright, and structured data.',
        'company_description' => 'Default agency summary shown in footer and meta descriptions.',
        'location' => 'Displayed in About, Contact, and Global Reach sections.',
        'portfolio_limit' => 'Maximum number of portfolio items displayed on the homepage (1–50).',
    ]],
    'branding' => ['Upload or select your company logo, browser favicon, and header wordmark.', [
        'logo' => 'Main logo shown in the website header and footer.',
        'favicon' => 'Small icon shown in browser tabs and bookmarks.',
        'brand_wordmark' => 'Primary brand name text next to the logo.',
        'brand_suffix' => 'Highlighted accent text right after the wordmark.',
    ]],
    'contact' => ['Phone, email, office address, and social media URLs shown across the website.', [
        'phone' => 'Primary phone/WhatsApp number displayed in header, footer, and Contact page.',
        'email' => 'Public business email address for client enquiries.',
        'address' => 'Office street/city address shown in the footer and Contact page.',
    ]],
    'header-footer' => ['Customize the top navigation CTA button and footer column headings.', [
        'header_button' => 'Text on the main orange button in the top navigation bar.',
        'header_button_url' => 'Page opened when clicking the top navigation button.',
        'footer_copyright' => 'Copyright line at the bottom of every public page.',
    ]],
];
[$groupDescription, $fieldHints] = $groupMeta[$group];
?>
<div class="cms-page-header">
    <div class="cms-page-header-copy">
        <h1><?= adminEscape($pageTitle) ?></h1>
        <p><?= adminEscape($groupDescription) ?></p>
    </div>
    <div class="cms-page-header-actions">
        <span class="badge badge-warning unsaved-pill" data-unsaved-badge hidden>Unsaved changes</span>
        <a class="button button-sm" href="../index.php" target="_blank" rel="noopener">
            <i data-lucide="external-link" aria-hidden="true"></i>
            <span>View Website</span>
        </a>
    </div>
</div>
<nav class="cms-tabs" aria-label="Settings sections">
    <?php foreach ($groups as $gKey => [$gTitle]): ?>
        <a class="cms-tab" href="settings.php?group=<?= adminEscape($gKey) ?>"<?= $group === $gKey ? ' aria-current="page"' : '' ?>><?= adminEscape($gTitle) ?></a>
    <?php endforeach; ?>
</nav>
<?php siteEditorMessages($siteEditorError, $siteEditorNotice); ?>
<?php if ($db): ?>
<section class="panel">
    <form method="post" class="admin-form" data-track-dirty>
        <?php siteEditorToken(); ?>
        <?php if ($group === 'branding'):
            $imgOptions = siteEditorImageOptions();
            $imgMap = siteEditorImageUrlMap();
            $logoUrl = $values['logo'] !== '' ? siteImage($values['logo'], '../') : '';
            $favUrl = $values['favicon'] !== '' ? siteImage($values['favicon'], '../') : '';
        ?>
            <div class="branding-cards-grid">
                <div class="brand-asset-card">
                    <div class="brand-asset-header">
                        <h2>Brand Logo</h2>
                        <span class="badge badge-muted">Header &amp; Footer</span>
                    </div>
                    <div class="brand-logo-stage">
                        <img class="logo-live-preview" src="<?= adminEscape($logoUrl) ?>" alt="Brand logo preview"<?= $logoUrl === '' ? ' hidden' : '' ?>>
                    </div>
                    <div class="form-field">
                        <label for="site-field-logo">Select Logo Image<span class="required-mark" aria-hidden="true">*</span></label>
                        <select id="site-field-logo" name="logo" data-image-select data-sync-preview=".logo-live-preview">
                            <?php foreach ($imgOptions as $option => $description): ?>
                                <option value="<?= adminEscape((string)$option) ?>" data-preview="<?= adminEscape($imgMap[(string)$option] ?? '') ?>"<?= $values['logo'] === (string)$option ? ' selected' : '' ?>><?= adminEscape((string)$description) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <p class="form-hint"><?= adminEscape($fieldHints['logo']) ?></p>
                    </div>
                    <div class="image-picker-actions">
                        <a class="button button-sm" href="media.php" target="_blank" rel="noopener">Upload in Media Library</a>
                    </div>
                </div>

                <div class="brand-asset-card">
                    <div class="brand-asset-header">
                        <h2>Browser Favicon</h2>
                        <span class="badge badge-muted">Tab Icon</span>
                    </div>
                    <div class="favicon-stages">
                        <div class="favicon-tab-mock" aria-label="Browser tab size preview (16x16)">
                            <img class="favicon-live-preview" src="<?= adminEscape($favUrl) ?>" alt=""<?= $favUrl === '' ? ' hidden' : '' ?>>
                            <span>VIP Digital Hub</span>
                        </div>
                        <div class="favicon-large-box" aria-label="Large favicon preview">
                            <img class="favicon-live-preview" src="<?= adminEscape($favUrl) ?>" alt="Favicon preview"<?= $favUrl === '' ? ' hidden' : '' ?>>
                        </div>
                    </div>
                    <div class="form-field">
                        <label for="site-field-favicon">Select Favicon Image<span class="required-mark" aria-hidden="true">*</span></label>
                        <select id="site-field-favicon" name="favicon" data-image-select data-sync-preview=".favicon-live-preview">
                            <?php foreach ($imgOptions as $option => $description): ?>
                                <option value="<?= adminEscape((string)$option) ?>" data-preview="<?= adminEscape($imgMap[(string)$option] ?? '') ?>"<?= $values['favicon'] === (string)$option ? ' selected' : '' ?>><?= adminEscape((string)$description) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <p class="form-hint"><?= adminEscape($fieldHints['favicon']) ?></p>
                    </div>
                    <div class="image-picker-actions">
                        <a class="button button-sm" href="media.php" target="_blank" rel="noopener">Upload in Media Library</a>
                    </div>
                </div>
            </div>
            <fieldset class="field-group">
                <legend>Header Wordmark</legend>
                <div class="form-grid-2">
                    <?php
                    siteEditorField('brand_wordmark', 'Wordmark', $values['brand_wordmark'], 'text', false, $fieldHints['brand_wordmark'] ?? '');
                    siteEditorField('brand_suffix', 'Wordmark Accent Text', $values['brand_suffix'], 'text', false, $fieldHints['brand_suffix'] ?? '');
                    ?>
                </div>
            </fieldset>
        <?php else: ?>
            <div class="form-grid-2">
                <?php foreach ($fields as $name => [$label,$type]) {
                    siteEditorField($name, $label, $values[$name], $type, false, $fieldHints[$name] ?? '');
                } ?>
            </div>
            <?php if ($group === 'contact'): ?>
                <div class="password-requirements" style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:0.75rem;">
                    <div>
                        <strong>Country Dial Codes for Enquiry Forms</strong>
                        <span>Manage active countries, flags, dial codes, display order, and default country.</span>
                    </div>
                    <a class="button button-sm" href="country-codes.php"><i data-lucide="globe" aria-hidden="true"></i><span>Manage Dial Codes</span></a>
                </div>
            <?php endif; ?>
        <?php endif; ?>
        <div class="form-actions form-actions-sticky">
            <button class="button button-primary" type="submit">Save Changes</button>
            <a class="button" href="<?= adminEscape($activePage) ?>">Cancel</a>
            <a class="button" href="../index.php" target="_blank" rel="noopener">View on Website</a>
        </div>
    </form>
</section>
<?php endif; ?>
<?php require __DIR__ . '/private/layout-footer.php'; ?>
