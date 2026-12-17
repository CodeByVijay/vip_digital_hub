<?php

require __DIR__ . '/private/site-editor.php';
require_once __DIR__ . '/private/pagination.php';
$activePage = 'links.php';
$pageTitle = 'Navigation & Custom Links';
$placements = ['header' => 'Header Only', 'footer' => 'Footer Only',
    'both' => 'Header & Footer Both', 'home' => 'Homepage Only'];
$placementLabels = ['header' => 'Header', 'footer' => 'Footer', 'both' => 'Header & Footer', 'home' => 'Homepage'];
$footerSections = [
    'footer-services' => siteSetting('footer_services') ?: 'Core Services',
    'footer-explore' => siteSetting('footer_explore') ?: 'Explore',
    'footer-legal' => 'Legal links',
];
$homeSections = array_filter(require __DIR__ . '/private/page-fields.php', function ($key) {
    return strpos($key, 'home-') === 0;
}, ARRAY_FILTER_USE_KEY);
$groups = ['' => 'Default (Growth & Ads)', 'growth' => 'Growth & Ads', 'creative' => 'Social & Creative', 'web' => 'Web & App'];

function linkPlacement(array $row): string
{
    if ($row['placement'] === 'header') {
        return empty($row['extra_footer']) ? 'header' : 'both';
    }
    return strpos($row['placement'], 'footer-') === 0 ? 'footer' : 'home';
}

function linkDestinationKey(string $url): string
{
    if (!preg_match('~^https?://~i', $url)) {
        return ltrim($url, '/');
    }
    $parts = parse_url($url);
    if (!isset($parts['host'])) {
        return $url;
    }
    $scheme = strtolower($parts['scheme']);
    $port = $parts['port'] ?? ($scheme === 'https' ? 443 : 80);
    return $scheme . '://' . strtolower($parts['host']) . ':' . $port . ($parts['path'] ?? '/')
        . (isset($parts['query']) ? '?' . $parts['query'] : '')
        . (isset($parts['fragment']) ? '#' . $parts['fragment'] : '');
}

$db = siteDb();
$rows = [];
$footerReady = false;
$id = filter_input(INPUT_GET, 'edit', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: 0;
$values = [
    'placement' => 'header', 'parent_id' => '', 'label' => '', 'url' => '', 'new_tab' => '0', 'is_active' => '1',
    'header_order' => '0', 'footer_order' => '0', 'home_order' => '0', 'menu_group' => '',
    'footer_section' => 'footer-services', 'home_section' => 'home-section-02',
];
if (!$db) {
    http_response_code(503);
    $siteEditorError = 'Import config/database.sql to enable website management.';
} else {
    try {
        try {
            $db->query('SELECT link_id FROM site_link_footers LIMIT 0');
            $footerReady = true;
        } catch (PDOException $error) {
            if ($error->getCode() !== '42S02') {
                throw $error;
            }
        }
        $select = $footerReady
            ? 'SELECT link.*, footer.footer_section AS extra_footer, footer.sort_order AS extra_footer_order
                FROM site_links AS link LEFT JOIN site_link_footers AS footer ON footer.link_id = link.id'
            : 'SELECT link.* FROM site_links AS link';
        $select .= ' ORDER BY link.placement, link.sort_order, link.id';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            siteEditorCsrf();
            $submittedId = siteEditorInput('id');
            if ($submittedId !== '' && !ctype_digit($submittedId)) {
                throw new InvalidArgumentException('Select a valid link.');
            }
            $id = (int) $submittedId;
            $db->beginTransaction();
            $rows = $db->query($select . ' FOR UPDATE')->fetchAll(PDO::FETCH_UNIQUE | PDO::FETCH_ASSOC);
            $current = $rows[$id] ?? null;
            if ($id && !$current) {
                throw new InvalidArgumentException('This link no longer exists.');
            }
            $hasChildren = false;
            foreach ($rows as $row) {
                if ($id && (int) $row['parent_id'] === $id) {
                    $hasChildren = true;
                    break;
                }
            }
            if (siteEditorInput('action') === 'delete') {
                if (!$current || $hasChildren) {
                    throw new InvalidArgumentException($hasChildren ? 'Move or remove the child links before deleting their parent.' : 'Select a link to delete.');
                }
                $db->prepare('DELETE FROM site_links WHERE id = ?')->execute([$id]);
                $db->commit();
                siteEditorSave($activePage);
            }

            foreach ($values as $key => $value) {
                $values[$key] = siteEditorInput($key);
            }
            $mode = $values['placement'];
            if (!isset($placements[$mode]) || $values['label'] === '' || mb_strlen($values['label'], 'UTF-8') > 160
                || strlen($values['url']) > 600 || !siteValidUrl($values['url'])) {
                throw new InvalidArgumentException('Enter a label, valid internal or HTTP(S) link, and placement.');
            }
            if ($mode === 'both' && !$footerReady) {
                throw new InvalidArgumentException('Import the Navigation Links update in config/database.sql to use both locations.');
            }
            $hasHeader = $mode === 'header' || $mode === 'both';
            $hasFooter = $mode === 'footer' || $mode === 'both';
            if ($hasFooter && !isset($footerSections[$values['footer_section']])) {
                throw new InvalidArgumentException('Choose an available footer section.');
            }
            if ($mode === 'home' && !isset($homeSections[$values['home_section']])) {
                throw new InvalidArgumentException('Choose an available homepage section.');
            }

            $parentId = null;
            $menuGroup = '';
            if ($hasHeader && $values['parent_id'] !== '') {
                $parentId = filter_var($values['parent_id'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
                $parent = $rows[$parentId] ?? null;
                if (!$parent || $parentId === $id || $parent['parent_id'] || $parent['placement'] !== 'header') {
                    throw new InvalidArgumentException('Choose a top-level header link as the parent.');
                }
                if (siteLinkUsesMegaMenu($parent)) {
                    if (!isset($groups[$values['menu_group']])) {
                        throw new InvalidArgumentException('Choose an available mega-menu group.');
                    }
                    $menuGroup = $values['menu_group'];
                }
            } elseif ($hasHeader && ($current['menu_group'] ?? '') === 'mobile-only' && !$current['parent_id']) {
                $menuGroup = 'mobile-only';
            }
            if ($hasChildren && (!$hasHeader || $parentId !== null)) {
                throw new InvalidArgumentException('Move the child links before changing their parent’s header placement.');
            }

            $primary = $hasHeader ? 'header' : ($hasFooter ? $values['footer_section'] : $values['home_section']);
            $destination = linkDestinationKey($values['url']);
            foreach ($rows as $rowId => $row) {
                if ((int) $rowId === $id || linkDestinationKey($row['url']) !== $destination) {
                    continue;
                }
                $samePrimary = $row['placement'] === $primary && (int) $row['parent_id'] === (int) $parentId;
                $sameFooter = $hasFooter && ($row['placement'] === $values['footer_section']
                    || ($row['extra_footer'] ?? null) === $values['footer_section']);
                if ($samePrimary || $sameFooter) {
                    throw new InvalidArgumentException('This destination already has a link in the selected location. Edit ' . $row['label'] . ' instead.');
                }
            }

            $footerOrder = $hasFooter ? siteEditorOrder($values['footer_order']) : 0;
            $order = $hasHeader ? siteEditorOrder($values['header_order'])
                : ($hasFooter ? $footerOrder : siteEditorOrder($values['home_order']));
            $record = [$primary, $parentId, $values['label'], $values['url'], (int) ($values['new_tab'] === '1'),
                (int) ($values['is_active'] === '1'), $order, $menuGroup];
            if ($id) {
                $db->prepare('UPDATE site_links SET placement=?, parent_id=?, label=?, url=?, new_tab=?, is_active=?, sort_order=?, menu_group=? WHERE id=?')
                    ->execute(array_merge($record, [$id]));
            } else {
                $db->prepare('INSERT INTO site_links (placement,parent_id,label,url,new_tab,is_active,sort_order,menu_group) VALUES (?,?,?,?,?,?,?,?)')
                    ->execute($record);
                $id = (int) $db->lastInsertId();
            }
            if ($mode === 'both') {
                $db->prepare('INSERT INTO site_link_footers (link_id, footer_section, sort_order) VALUES (?, ?, ?)
                    ON DUPLICATE KEY UPDATE footer_section = ?, sort_order = ?')
                    ->execute([$id, $values['footer_section'], $footerOrder, $values['footer_section'], $footerOrder]);
            } elseif (!empty($current['extra_footer'])) {
                $db->prepare('DELETE FROM site_link_footers WHERE link_id = ?')->execute([$id]);
            }
            $db->commit();
            siteEditorSave($activePage);
        }

        $rows = $db->query($select)->fetchAll(PDO::FETCH_UNIQUE | PDO::FETCH_ASSOC);
        if ($id && isset($rows[$id])) {
            $row = $rows[$id];
            foreach (['parent_id', 'label', 'url', 'new_tab', 'is_active', 'menu_group'] as $key) {
                $values[$key] = (string) $row[$key];
            }
            $mode = $values['placement'] = linkPlacement($row);
            if ($mode === 'header' || $mode === 'both') {
                $values['header_order'] = (string) $row['sort_order'];
            }
            if ($mode === 'footer' || $mode === 'both') {
                $values['footer_section'] = $row['extra_footer'] ?? $row['placement'];
                $values['footer_order'] = (string) ($row['extra_footer_order'] ?? $row['sort_order']);
            }
            if ($mode === 'home') {
                $values['home_section'] = $row['placement'];
                $values['home_order'] = (string) $row['sort_order'];
            }
        } elseif ($id) {
            http_response_code(404);
            $siteEditorError = 'This link no longer exists.';
        }
    } catch (Throwable $error) {
        if ($db->inTransaction()) {
            $db->rollBack();
        }
        $siteEditorError = $error instanceof PDOException ? siteEditorDatabaseError($error) : $error->getMessage();
    }
}

$parents = ['' => 'None'];
$megaParents = [];
foreach ($rows as $rowId => $row) {
    if ((int) $rowId !== $id && !$row['parent_id'] && $row['placement'] === 'header') {
        $parents[$rowId] = $row['label'];
        if (siteLinkUsesMegaMenu($row)) {
            $megaParents[] = (string) $rowId;
        }
    }
}
$pgState = adminPaginationRead(true);
$placementFilter = is_string($_GET['placement'] ?? null) ? trim($_GET['placement']) : '';
if (!isset($placementLabels[$placementFilter]) && !isset($footerSections[$placementFilter]) && !isset($homeSections[$placementFilter])) {
    $placementFilter = '';
}
$filteredLinks = [];
foreach ($rows as $rowId => $row) {
    if ($pgState['status'] !== 'all' && (int) $row['is_active'] !== (int) $pgState['status']) {
        continue;
    }
    $mode = linkPlacement($row);
    if ($placementFilter !== '' && !in_array($placementFilter, [$mode, $row['placement'], $row['extra_footer'] ?? null], true)) {
        continue;
    }
    $description = $placementLabels[$mode] . ' ' . ($footerSections[$row['extra_footer'] ?? $row['placement']] ?? $homeSections[$row['placement']] ?? '');
    if ($pgState['q'] !== '' && mb_stripos($row['label'] . ' ' . $row['url'] . ' ' . $description, $pgState['q'], 0, 'UTF-8') === false) {
        continue;
    }
    $filteredLinks[$rowId] = $row;
}
$pgMeta = adminPaginationCompute(count($filteredLinks), $pgState['page'], $pgState['per_page']);
$pagedLinks = array_slice($filteredLinks, $pgMeta['offset'], $pgMeta['per_page'], true);
$listUrl = adminPaginationUrl($activePage, ['placement' => $placementFilter]);
$isFormMode = $id > 0 || isset($_GET['new']) || ($_SERVER['REQUEST_METHOD'] === 'POST' && siteEditorInput('action') !== 'delete');
require __DIR__ . '/private/layout-header.php';
?>
<?php if (!$isFormMode): ?>
<div class="cms-page-header">
    <div class="cms-page-header-copy">
        <h1><?= adminEscape($pageTitle) ?></h1>
        <p>Manage header navigation items, dropdown sub-links, footer links, and custom homepage links.</p>
    </div>
    <div class="cms-page-header-actions">
        <a class="button button-sm" href="../index.php" target="_blank" rel="noopener">
            <i data-lucide="external-link" aria-hidden="true"></i>
            <span>View Website</span>
        </a>
        <?php if ($db): ?>
        <a class="button button-sm button-primary" href="links.php?new=1">
            <i data-lucide="plus" aria-hidden="true"></i>
            <span>Add Link</span>
        </a>
        <?php endif; ?>
    </div>
</div>
<?php siteEditorMessages($siteEditorError,$siteEditorNotice); if ($db): ?>
<section class="panel panel-tight">
    <div class="panel-header-bar"><h2>All Navigation Links (<?= (int)$pgMeta['total'] ?>)</h2></div>
    <?php adminPaginationToolbar('links.php', $placementFilter !== '' ? ['placement' => $placementFilter] : [], $pgState, 'Filter links by label or URL...'); ?>
    <?php if ($pagedLinks): ?>
    <div class="table-scroll">
        <table class="admin-table">
            <thead>
                <tr>
                    <th scope="col">Order</th>
                    <th scope="col">Link Label</th>
                    <th scope="col">Placement</th>
                    <th scope="col">Status</th>
                    <th scope="col">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($pagedLinks as $rowId => $row):
                    $parentTitle = $rows[$row['parent_id']]['label'] ?? '';
                    $mode = linkPlacement($row);
                    $section = $footerSections[$row['extra_footer'] ?? $row['placement']] ?? $homeSections[$row['placement']] ?? '';
                ?>
                <tr>
                    <td>
                        <?php if ($mode === 'both'): ?>
                            Header <?= (int) $row['sort_order'] ?><span class="table-cell-sub">Footer <?= (int) $row['extra_footer_order'] ?></span>
                        <?php else: ?><?= (int) $row['sort_order'] ?><?php endif; ?>
                    </td>
                    <td class="<?= $parentTitle !== '' ? 'link-child-indent' : '' ?>">
                        <strong><?= $parentTitle !== '' ? '&#8627; ' : '' ?><?= adminEscape($row['label']) ?></strong>
                        <span class="table-cell-sub"><?= $parentTitle !== '' ? 'Child of ' . adminEscape($parentTitle) . ' &middot; ' : '' ?><?= adminEscape($row['url']) ?></span>
                    </td>
                    <td>
                        <?= adminEscape($placementLabels[$mode]) ?>
                        <?php if ($section !== ''): ?><span class="table-cell-sub"><?= adminEscape($section) ?></span><?php endif; ?>
                    </td>
                    <td><span class="badge <?= $row['is_active'] ? 'badge-success' : 'badge-muted' ?>"><?= $row['is_active'] ? 'Active' : 'Inactive' ?></span></td>
                    <td>
                        <div class="table-actions">
                            <a class="button button-sm" href="links.php?edit=<?= (int)$rowId ?>"><i data-lucide="pencil" aria-hidden="true"></i><span>Edit</span></a>
                            <form method="post" action="links.php" onsubmit="return confirm('Delete this link permanently?');">
                                <?php siteEditorToken(); ?><input type="hidden" name="id" value="<?= (int)$rowId ?>">
                                <button class="button button-sm button-danger" name="action" value="delete"><i data-lucide="trash-2" aria-hidden="true"></i><span>Delete</span></button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php else: ?>
    <div class="empty-state">
        <h3><?= $pgState['q'] !== '' || $pgState['status'] !== 'all' ? 'No matching links found' : 'No navigation links yet' ?></h3>
        <p><?= $pgState['q'] !== '' || $pgState['status'] !== 'all' ? 'Try adjusting your search or status filter.' : 'Add your first custom link for the header, footer, or homepage.' ?></p>
    </div>
    <?php endif; ?>
    <?php adminPaginationFooter($listUrl, $pgState, $pgMeta, 'links'); ?>
</section>
<?php endif; ?>

<?php else: ?>
<nav class="cms-breadcrumb" aria-label="Breadcrumb">
    <a href="links.php"><?= adminEscape($pageTitle) ?></a>
    <span aria-hidden="true">/</span>
    <span><?= $id ? 'Edit Link' : 'Add Link' ?></span>
</nav>
<div class="cms-page-header">
    <div class="cms-page-header-copy">
        <h1><?= $id ? 'Edit Link' : 'Add New Link' ?></h1>
        <p>Choose where this link appears on the website and its display order.</p>
    </div>
    <div class="cms-page-header-actions">
        <?php if ($id): ?>
            <span class="badge <?= $values['is_active'] ? 'badge-success' : 'badge-muted' ?>"><?= $values['is_active'] ? 'Active' : 'Inactive' ?></span>
        <?php endif; ?>
        <span class="badge badge-warning unsaved-pill" data-unsaved-badge hidden>Unsaved changes</span>
        <a class="button button-sm" href="links.php">All Links</a>
    </div>
</div>
<?php siteEditorMessages($siteEditorError,$siteEditorNotice); if ($db): ?>
<section class="panel">
    <form method="post" class="admin-form" data-track-dirty id="navigation-link-form"
        data-mega-parents="<?= adminEscape(json_encode($megaParents)) ?>">
      <?php siteEditorToken(); ?><input type="hidden" name="id" value="<?= $id ?>">
      <fieldset class="field-group">
          <legend>Link Details &amp; Placement</legend>
          <div class="form-grid-2">
              <?php
              siteEditorField('label','Link Label',$values['label'],'text',true, 'Text visitors see in the menu or footer.');
              siteEditorField('url','Destination URL',$values['url'],'text',true, 'Internal path (e.g. services/seo.php) or full https:// URL.');
              siteEditorField('placement','Website Placement',$values['placement'],$placements, false, 'Where on the website this link is displayed.');
              siteEditorField('new_tab','Open Behaviour',(string)$values['new_tab'],['0'=>'Open in same tab','1'=>'Open in new tab']);
              ?>
          </div>
      </fieldset>
      <?php $showHeader = in_array($values['placement'], ['header', 'both'], true); ?>
      <?php $showFooter = in_array($values['placement'], ['footer', 'both'], true); ?>
      <fieldset class="field-group" data-link-location="header"<?= $showHeader ? '' : ' hidden' ?>>
          <legend>Header Settings</legend>
          <div class="form-grid-2">
              <?php
              siteEditorField('parent_id', 'Parent Menu Item', $values['parent_id'], $parents, false, 'Choose None for a top-level header link.');
              siteEditorField('header_order', 'Header Display Order', $values['header_order'], 'number', false, 'Lower numbers appear first.');
              ?>
              <div class="form-field-full" data-link-mega<?= in_array($values['parent_id'], $megaParents, true) ? '' : ' hidden' ?>>
                  <?php siteEditorField('menu_group', 'Mega-Menu Group', $values['menu_group'], $groups, false, 'Choose the column in the Services menu.'); ?>
              </div>
          </div>
      </fieldset>
      <fieldset class="field-group" data-link-location="footer"<?= $showFooter ? '' : ' hidden' ?>>
          <legend>Footer Settings</legend>
          <div class="form-grid-2">
              <?php
              siteEditorField('footer_section', 'Footer Section', $values['footer_section'], $footerSections);
              siteEditorField('footer_order', 'Footer Display Order', $values['footer_order'], 'number', false, 'Lower numbers appear first.');
              ?>
          </div>
      </fieldset>
      <fieldset class="field-group" data-link-location="homepage"<?= $values['placement'] === 'home' ? '' : ' hidden' ?>>
          <legend>Homepage Settings</legend>
          <div class="form-grid-2">
              <?php
              siteEditorField('home_section', 'Homepage Section', $values['home_section'], $homeSections, false, 'The link appears below this section when it is visible.');
              siteEditorField('home_order', 'Homepage Display Order', $values['home_order'], 'number', false, 'Lower numbers appear first within the selected section.');
              ?>
          </div>
      </fieldset>
      <fieldset class="field-group">
          <legend>Visibility</legend>
          <?php siteEditorField('is_active', 'Visibility', $values['is_active'], ['1' => 'Active (visible)', '0' => 'Inactive (hidden)']); ?>
      </fieldset>
      <div class="form-actions form-actions-sticky">
        <button class="button button-primary" type="submit">Save Changes</button>
        <a href="links.php" class="button">Cancel</a>
      </div>
    </form>
</section>
<script defer src="<?= adminAssetUrl('assets/js/admin-links.js') ?>"></script>
<?php endif; ?>
<?php endif; require __DIR__ . '/private/layout-footer.php'; ?>
