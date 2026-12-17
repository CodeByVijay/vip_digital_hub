<?php

require __DIR__ . '/private/seo-editor.php';
require dirname(__DIR__) . '/includes/tracking.php';

$db = adminDb();
$activePage = 'tracking.php';
$pageTitle = 'Analytics & Tracking';
$config = vipTrackingSettings();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        siteEditorCsrf();
        foreach (VIP_TRACKING_INTEGRATIONS as $key => [$name, $label, $pattern, $hint]) {
            $config['integrations'][$key] = ['id' => siteEditorInput($key . '_id'),
                'enabled' => ($_POST[$key . '_enabled'] ?? '') === '1'];
        }
        foreach (VIP_TRACKING_EVENTS as $key => $label) {
            $config['events'][$key] = ($_POST['event_' . $key] ?? '') === '1';
            $config['labels'][$key] = siteEditorInput('ads_label_' . $key);
        }
        $config['gtm_scope'] = siteEditorInput('gtm_scope');
        foreach (VIP_TRACKING_INTEGRATIONS as $key => [$name, $label, $pattern, $hint]) {
            $item = $config['integrations'][$key];
            if (($item['id'] !== '' || $item['enabled']) && !preg_match($pattern, $item['id'])) {
                throw new InvalidArgumentException('Enter a valid ' . $label . ' for ' . $name . '.');
            }
        }
        foreach ($config['labels'] as $key => $value) {
            if ($value !== '' && !preg_match('/^[A-Za-z0-9_-]{1,100}$/D', $value)) {
                throw new InvalidArgumentException('Enter a valid Google Ads conversion label for ' . VIP_TRACKING_EVENTS[$key] . '.');
            }
        }
        if (!in_array($config['gtm_scope'], ['analytics', 'marketing', 'both'], true)) {
            throw new InvalidArgumentException('Choose a valid consent requirement for Tag Manager.');
        }
        $usesGtm = $config['integrations']['gtm']['enabled'];
        if (!$usesGtm && $config['integrations']['ads']['enabled'] && !array_filter($config['labels'])) {
            throw new InvalidArgumentException('Add at least one conversion label when enabling direct Google Ads tracking.');
        }
        vipSeoAdminSetting($db, 'seo_tracking', json_encode($config));
        siteEditorSave($activePage);
    } catch (InvalidArgumentException $error) {
        $siteEditorError = $error->getMessage();
    } catch (Throwable $error) {
        $siteEditorError = 'Could not save tracking settings.';
    }
}

$usesGtm = !empty($config['integrations']['gtm']['enabled']);
require __DIR__ . '/private/layout-header.php';
?>
<div class="cms-page-header">
    <div class="cms-page-header-copy"><h1>Analytics &amp; Tracking</h1><p>Configure measurement and site verification for the production website.</p></div>
    <div class="cms-page-header-actions"><a class="button button-sm" href="seo-indexing.php">Production Website Settings</a></div>
</div>
<?php siteEditorMessages($siteEditorError, $siteEditorNotice); ?>
<section class="panel">
    <form class="admin-form" method="post" data-track-dirty>
        <?php siteEditorToken(); ?>
        <fieldset class="field-group">
            <legend>Tracking Ownership</legend>
            <p><?= $usesGtm ? 'Google Tag Manager owns tracking. Direct GA4, Google Ads, and Meta Pixel tags are paused.' : 'Direct integrations own tracking. Enable Tag Manager to hand over tracking to the container.' ?></p>
            <?php vipSeoAdminSelect('gtm_scope', 'Consent required for Tag Manager', [
                'analytics' => 'Analytics only', 'marketing' => 'Marketing only', 'both' => 'Analytics and marketing',
            ], $config['gtm_scope'], 'Choose the categories used by your container. Configure the same consent requirements on its tags.'); ?>
            <p class="form-hint">Use <code>vip_enquiry_submitted</code> with <code>form_source</code> and <code>vip_contact_click</code> with <code>contact_method</code> as custom-event triggers in Tag Manager.</p>
        </fieldset>
        <div class="form-grid-2">
            <?php foreach (VIP_TRACKING_INTEGRATIONS as $key => [$name, $label, $pattern, $hint]): ?>
                <?php $item = $config['integrations'][$key] ?? []; ?>
                <fieldset class="field-group">
                    <legend><?= adminEscape($name) ?></legend>
                    <label class="checkbox-field"><input type="checkbox" name="<?= $key ?>_enabled" value="1"<?= !empty($item['enabled']) ? ' checked' : '' ?>><span>Enable <?= adminEscape($name) ?></span></label>
                    <?php siteEditorField($key . '_id', $label, $item['id'] ?? '', 'text', false, $hint); ?>
                </fieldset>
            <?php endforeach; ?>
        </div>
        <fieldset class="field-group">
           <legend>Conversion Events</legend>
           <p class="form-hint">Enable the events you want to measure. For direct Google Ads tracking, enter the action’s conversion label. Leave it blank to skip Google Ads for that event.</p>
           <div class="form-grid-2">
               <?php foreach (VIP_TRACKING_EVENTS as $key => $label): ?>
                   <div>
                       <label class="checkbox-field"><input type="checkbox" name="event_<?= $key ?>" value="1"<?= !empty($config['events'][$key]) ? ' checked' : '' ?>><span><?= adminEscape($label) ?></span></label>
                       <?php siteEditorField('ads_label_' . $key, 'Google Ads label', $config['labels'][$key] ?? ''); ?>
                   </div>
               <?php endforeach; ?>
           </div>
        </fieldset>
        <div class="form-actions form-actions-sticky">
            <button class="button button-primary" type="submit">Save Tracking Settings</button>
            <a class="button" href="<?= $activePage ?>">Cancel</a>
        </div>
    </form>
</section>
<?php require __DIR__ . '/private/layout-footer.php'; ?>
