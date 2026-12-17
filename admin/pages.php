<?php

require __DIR__ . '/private/site-editor.php';
$keys = require __DIR__ . '/private/page-fields.php';
$metadata = require __DIR__ . '/private/page-metadata.php';
$group = ($_GET['group'] ?? '') === 'static' ? 'static' : 'home';
$keys = array_filter($keys, function ($key) use ($group) { return strpos($key, $group . '-') === 0; }, ARRAY_FILTER_USE_KEY);
$pageTitle = $group === 'home' ? 'Homepage Sections' : 'Static Pages';
$activePage = 'pages.php?group=' . $group;
$db = siteDb();
$sectionStates = [];
if ($db) {
    $stmt = $db->prepare('SELECT page_key, is_active, sort_order, fields FROM site_pages WHERE page_key LIKE ?');
    $stmt->execute([$group . '-%']);
    foreach ($stmt->fetchAll() as $row) {
        $sectionStates[$row['page_key']] = [
            'is_active' => (int)$row['is_active'],
            'sort_order' => (int)$row['sort_order'],
            'fields' => json_decode($row['fields'] ?? '', true) ?: [],
        ];
    }
    if ($group === 'home') {
        uksort($keys, function ($a, $b) use ($sectionStates) {
            $oa = $sectionStates[$a]['sort_order'] ?? 9999;
            $ob = $sectionStates[$b]['sort_order'] ?? 9999;
            return $oa <=> $ob;
        });
    }
}

$requestedKey = $_GET['page'] ?? '';
$isEditing = is_string($requestedKey) && $requestedKey !== '';
if ($isEditing && !isset($keys[$requestedKey])) { http_response_code(404); exit; }

if ($isEditing) {
    $key = $requestedKey;
    $values = sitePage($key);
    $saveUrl = $activePage . '&page=' . rawurlencode($key);
    $meta = $metadata[$key] ?? ['title' => $keys[$key], 'description' => 'Edit the text, links, and images shown in this section.', 'url' => '../', 'fields' => []];
}

if (!$db) {
    http_response_code(503);
    $siteEditorError = 'Website management is currently unavailable.';
} elseif ($isEditing && $_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        siteEditorCsrf();
        $db->beginTransaction();
        foreach ($values['fields'] as $field => $old) {
            $value = siteEditorInput($field);
            if (mb_strlen($value, 'UTF-8') > 8000 || (strpos($field,'link_') === 0 && !siteValidUrl($value))) {
                throw new InvalidArgumentException('Check the value for ' . ($meta['fields'][$field][0] ?? siteEditorHumanLabel($field)) . '.');
            }
            if (strpos($field,'image_') === 0) {
                if ($value === '') { throw new InvalidArgumentException('Select an image for each image field.'); }
                siteEditorImage($db, $value);
            }
            $values['fields'][$field] = $value;
        }
        if ($group === 'home' || $key === 'static-our-story') {
            if ($group === 'home') {
                $values['sort_order'] = siteEditorOrder(siteEditorInput('sort_order'));
            }
            $values['is_active'] = (int)(siteEditorInput('is_active') === '1');
        }
        $write = $db->prepare('UPDATE site_pages SET fields = ?, is_active = ?, sort_order = ? WHERE page_key = ?');
        $write->execute([json_encode((object)$values['fields'], JSON_UNESCAPED_UNICODE),$values['is_active'],$values['sort_order'],$key]);
        $db->commit();
        siteEditorSave($saveUrl);
    } catch (Throwable $error) {
        if ($db->inTransaction()) { $db->rollBack(); }
        $siteEditorError = $error instanceof PDOException ? siteEditorDatabaseError($error) : $error->getMessage();
    }
}

$darkSections = ['home-section-02', 'home-section-03', 'home-section-06', 'home-section-10', 'home-section-14', 'home-section-21'];
$collapsibleGroups = [
    'Marquee Loop Items', 'Hero Stage Cards', 'Tab 1: Funnel Preview', 'Tab 2: SEO & Organic',
    'Tab 3: Web & App', 'Tab 4: Creative & Branding', 'Media Allocation Preview',
    'More Industry Cards', 'Fallback Card Copy', 'Card Links', 'Journey Steps', 'Secondary Articles',
    'Wizard Dropdowns', 'Step 2: Industry & Market', 'Step 3: Currency & Budget', 'Step 4: Contact Details',
];

require __DIR__ . '/private/layout-header.php';
?>

<?php if (!$isEditing): ?>
    <div class="cms-page-header">
        <div class="cms-page-header-copy">
            <h1><?= adminEscape($pageTitle) ?></h1>
            <p><?= $group === 'home' ? 'Sections are arranged in their actual website order. Select any section to update its copy, images, visibility, or position.' : 'Select any standalone website page to update its headings, copy, and form labels.' ?></p>
        </div>
        <div class="cms-page-header-actions">
            <a class="button button-sm" href="<?= $group === 'home' ? '../' : '../about' ?>" target="_blank" rel="noopener">
                <i data-lucide="external-link" aria-hidden="true"></i>
                <span>View Website</span>
            </a>
        </div>
    </div>
    <?php siteEditorMessages($siteEditorError, $siteEditorNotice); ?>
    <?php if ($db): ?>
    <div class="section-cards-grid">
        <?php $position = 1; foreach ($keys as $item => $label):
            $state = $sectionStates[$item] ?? ['is_active' => 1, 'sort_order' => $position * 10, 'fields' => []];
            $itemMeta = $metadata[$item] ?? ['title' => $label, 'description' => '', 'url' => '../'];
            $f = $state['fields'];
            $isDark = in_array($item, $darkSections, true);
            $kicker = $f['kicker_1'] ?? $f['text_1'] ?? $f['copy_1'] ?? '';
            $headline = $f['heading_1'] ?? trim(($f['text_2'] ?? '') . ' ' . ($f['text_3'] ?? '')) ?: $label;
            $sub = $f['copy_2'] ?? $f['copy_1'] ?? $itemMeta['description'];
            $thumb = $f['image_1'] ?? '';
        ?>
        <article class="section-card">
            <div class="section-card-preview<?= $isDark ? ' preview-dark' : '' ?>">
                <?php if ($kicker !== ''): ?><span class="preview-kicker"><?= adminEscape(mb_substr($kicker, 0, 36)) ?></span><?php endif; ?>
                <div class="preview-title"><?= adminEscape($headline) ?></div>
                <?php if ($sub !== ''): ?><div class="preview-sub"><?= adminEscape($sub) ?></div><?php endif; ?>
                <?php if ($thumb !== ''): ?><img class="preview-thumb" src="<?= adminEscape(siteImage($thumb, '../')) ?>" alt=""><?php endif; ?>
            </div>
            <div class="section-card-body">
                <div class="section-card-meta">
                    <span class="order-pill"><?= $group === 'home' ? '#' . $position . ' · Order ' . (int)$state['sort_order'] : 'Static Page' ?></span>
                    <?php if ($group === 'home' || $item === 'static-our-story'): ?>
                        <span class="badge <?= $state['is_active'] ? 'badge-success' : 'badge-muted' ?>"><?= $state['is_active'] ? 'Visible' : 'Hidden' ?></span>
                    <?php else: ?>
                        <span class="badge badge-success">Published</span>
                    <?php endif; ?>
                </div>
                <h2 class="section-card-title"><?= adminEscape($itemMeta['title']) ?></h2>
                <p class="section-card-desc"><?= adminEscape($itemMeta['description']) ?></p>
                <div class="section-card-actions">
                    <a class="button button-sm button-primary" href="<?= adminEscape($activePage . '&page=' . rawurlencode($item)) ?>">Edit Section</a>
                    <a class="button button-sm" href="<?= adminEscape($itemMeta['url']) ?>" target="_blank" rel="noopener" aria-label="View <?= adminEscape($itemMeta['title']) ?> on website">View Live</a>
                </div>
            </div>
        </article>
        <?php $position++; endforeach; ?>
    </div>
    <?php endif; ?>

<?php else: ?>
    <nav class="cms-breadcrumb" aria-label="Breadcrumb">
        <a href="<?= adminEscape($activePage) ?>"><?= adminEscape($pageTitle) ?></a>
        <span aria-hidden="true">/</span>
        <span><?= adminEscape($meta['title']) ?></span>
    </nav>
    <div class="cms-page-header">
        <div class="cms-page-header-copy">
            <h1><?= adminEscape($meta['title']) ?></h1>
            <p><?= adminEscape($meta['description']) ?></p>
        </div>
        <div class="cms-page-header-actions">
            <?php if ($group === 'home' || $key === 'static-our-story'): ?>
                <span class="badge <?= $values['is_active'] ? 'badge-success' : 'badge-muted' ?>"><?= $values['is_active'] ? 'Visible on website' : 'Hidden from website' ?></span>
            <?php endif; ?>
            <?php if ($key === 'static-our-story'): ?>
                <a class="button button-sm button-primary" href="our-story.php">Manage Story Sections</a>
            <?php endif; ?>
            <span class="badge badge-warning unsaved-pill" data-unsaved-badge hidden>Unsaved changes</span>
            <a class="button button-sm" href="<?= adminEscape($meta['url']) ?>" target="_blank" rel="noopener">
                <i data-lucide="external-link" aria-hidden="true"></i>
                <span>View on Website</span>
            </a>
            <a class="button button-sm" href="<?= adminEscape($activePage) ?>">All Sections</a>
        </div>
    </div>

    <?php siteEditorMessages($siteEditorError, $siteEditorNotice); ?>
    <?php if ($db): ?>
    <?php
    $groupedFields = [];
    foreach ($values['fields'] as $field => $value) {
        $fMeta = $meta['fields'][$field] ?? null;
        $label = $fMeta[0] ?? siteEditorHumanLabel($field);
        $hint = $fMeta[1] ?? '';
        $groupName = $fMeta[2] ?? (strpos($field, 'image_') === 0 ? 'Images & Visuals' : (strpos($field, 'link_') === 0 || strpos($field, 'button_') === 0 ? 'Buttons & Links' : 'Content & Copy'));
        $type = strpos($field,'image_') === 0 ? 'image' : (strpos($field,'copy_') === 0 || strpos($field,'options_') === 0 ? 'textarea' : 'text');
        $groupedFields[$groupName][] = [$field, $label, (string)$value, $type, $hint];
    }
    $f = $values['fields'];
    $previewKicker = $f['kicker_1'] ?? $f['text_1'] ?? $f['copy_1'] ?? '';
    $previewHeading = $f['heading_1'] ?? trim(($f['text_2'] ?? '') . ' ' . ($f['text_3'] ?? '')) ?: $meta['title'];
    $previewDesc = $f['copy_2'] ?? $f['copy_1'] ?? $meta['description'];
    $previewBtn = $f['text_5'] ?? $f['text_2'] ?? $f['button_2'] ?? '';
    $previewImg = $f['image_1'] ?? '';
    $isDark = in_array($key, $darkSections, true);
    ?>
    <div class="cms-workspace has-preview">
        <section class="panel">
            <form method="post" class="admin-form" data-track-dirty id="page-editor-form">
                <?php siteEditorToken(); ?>
                <?php if ($group === 'home' || $key === 'static-our-story'): ?>
                <fieldset class="field-group">
                    <legend><?= $group === 'home' ? 'Visibility &amp; Website Order' : 'Page Visibility &amp; Sections' ?></legend>
                    <div class="form-grid-2">
                        <?php
                        siteEditorField('is_active', $group === 'home' ? 'Section Visibility' : 'Page Visibility', (string)$values['is_active'], ['1'=>'Visible on website','0'=>'Hidden from website'], false, $group === 'home' ? 'Hide a section without deleting its content.' : 'Hide this page from visitors and sitemap without deleting its content.');
                        if ($group === 'home') {
                            siteEditorField('sort_order','Display Order',(string)$values['sort_order'],'number',true, 'Lower numbers appear higher on the homepage.');
                        }
                        ?>
                    </div>
                    <?php if ($key === 'static-our-story'): ?>
                    <p class="form-hint" style="margin-top: 0.75rem;">Add, reorder, edit, or hide text, image, and video blocks in <a href="our-story.php">Manage Story Sections</a>.</p>
                    <?php endif; ?>
                </fieldset>
                <?php endif; ?>

                <?php foreach ($groupedFields as $groupTitle => $items):
                    $isCollapsible = in_array($groupTitle, $collapsibleGroups, true);
                ?>
                    <?php if ($isCollapsible): ?>
                    <details class="cms-accordion">
                        <summary><?= adminEscape($groupTitle) ?> <span class="badge badge-muted"><?= count($items) ?> fields</span></summary>
                        <div class="form-grid-2">
                            <?php foreach ($items as [$field, $label, $value, $type, $hint]):
                                siteEditorField($field, $label, $value, $type, false, $hint);
                            endforeach; ?>
                        </div>
                    </details>
                    <?php else: ?>
                    <fieldset class="field-group">
                        <legend><?= adminEscape($groupTitle) ?></legend>
                        <div class="form-grid-2">
                            <?php foreach ($items as [$field, $label, $value, $type, $hint]):
                                siteEditorField($field, $label, $value, $type, false, $hint);
                            endforeach; ?>
                        </div>
                    </fieldset>
                    <?php endif; ?>
                <?php endforeach; ?>

                <div class="form-actions form-actions-sticky">
                    <button class="button button-primary" type="submit">Save Changes</button>
                    <a class="button" href="<?= adminEscape($activePage) ?>">Cancel</a>
                    <a class="button" href="<?= adminEscape($meta['url']) ?>" target="_blank" rel="noopener">Preview on Website</a>
                </div>
            </form>
        </section>

        <aside class="panel cms-preview-pane" aria-label="Live website preview">
            <div class="panel-heading">
                <h2>Live Preview</h2>
                <span class="badge badge-muted" data-preview-status>Published</span>
            </div>
            <p class="form-hint" style="margin-bottom: 0.75rem;">Updates immediately as you edit. Unsaved changes are private to you until you click Save Changes.</p>
            <div class="published-frame-wrap">
                <iframe class="published-frame" id="page-preview-frame" src="<?= adminEscape($meta['url']) ?>" title="Live preview of <?= adminEscape($meta['title']) ?>"></iframe>
            </div>
            <div class="form-actions" style="margin-top: 0.75rem;">
                <a class="button button-sm" href="<?= adminEscape($meta['url']) ?>" target="_blank" rel="noopener">
                    <i data-lucide="external-link" aria-hidden="true"></i>
                    <span>Open Full Page</span>
                </a>
            </div>
        </aside>
    </div>
    <?php endif; ?>
<?php endif; ?>
<?php require __DIR__ . '/private/layout-footer.php'; ?>
