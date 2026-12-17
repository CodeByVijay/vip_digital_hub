<?php

require __DIR__ . '/private/site-editor.php';
require_once __DIR__ . '/private/pagination.php';
$catalog = require __DIR__ . '/private/country-list.php';

$pageTitle = 'Country Dial Codes';
$activePage = 'country-codes.php';
$db = siteDb();

function vipLoadCountryEntries(array $catalog, ?array $settings = null): array
{
    $rawJson = $settings === null ? siteSetting('phone_options_data') : ($settings['phone_options_data'] ?? '');
    if ($rawJson !== '') {
        $decoded = json_decode($rawJson, true);
        if (is_array($decoded)) {
            return $decoded;
        }
    }
    $legacy = ($settings === null ? siteSetting('phone_options') : ($settings['phone_options'] ?? '')) ?: "+91 | India | in\n+1 | USA | us\n+44 | UK | gb\n+971 | UAE | ae\n+1-CA | Canada | ca\n+61 | Australia | au\n+65 | Singapore | sg\n+49 | Germany | de";
    $entries = [];
    $order = 10;
    $first = true;
    foreach (preg_split('/\R/u', $legacy) as $line) {
        $parts = array_map('trim', explode('|', $line, 3));
        if (count($parts) < 2 || $parts[0] === '') { continue; }
        $iso = strtolower($parts[2] ?? '');
        if ($iso === '' || !preg_match('/^[a-z]{2}$/D', $iso)) {
            foreach ($catalog as $cIso => [$cName, $cDial]) {
                if (strtolower($cName) === strtolower($parts[1]) || $cDial === $parts[0]) {
                    $iso = $cIso;
                    break;
                }
            }
        }
        if ($iso === '') { continue; }
        $entries[] = [
            'iso' => $iso,
            'name' => $parts[1],
            'dial' => $parts[0],
            'order' => $order,
            'active' => 1,
            'default' => $first ? 1 : 0,
        ];
        $first = false;
        $order += 10;
    }
    return $entries;
}

function vipSaveCountryEntries(PDO $db, array $entries): void
{
    usort($entries, function ($a, $b) {
        if ($a['order'] !== $b['order']) {
            return $a['order'] <=> $b['order'];
        }
        return strcmp($a['name'], $b['name']);
    });
    $firstActive = null;
    $defaultDial = '';
    foreach ($entries as $index => &$entry) {
        if (!empty($entry['active']) && $firstActive === null) {
            $firstActive = $index;
        }
        if (!empty($entry['active']) && !empty($entry['default']) && $defaultDial === '') {
            $defaultDial = $entry['dial'];
        } else {
            $entry['default'] = 0;
        }
    }
    unset($entry);
    if ($firstActive === null) {
        throw new InvalidArgumentException('Keep at least one country active for public enquiry forms.');
    }
    if ($defaultDial === '') {
        $entries[$firstActive]['default'] = 1;
        $defaultDial = $entries[$firstActive]['dial'];
    }
    $lines = [];
    foreach ($entries as $entry) {
        if (!empty($entry['active'])) {
            $lines[] = $entry['dial'] . ' | ' . $entry['name'] . ' | ' . $entry['iso'];
        }
    }
    $write = $db->prepare('INSERT INTO site_settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = ?');
    $json = json_encode(array_values($entries), JSON_UNESCAPED_UNICODE);
    $write->execute(['phone_options_data', $json, $json]);
    $pipe = implode("\n", $lines);
    $write->execute(['phone_options', $pipe, $pipe]);
    $write->execute(['phone_options_default', $defaultDial, $defaultDial]);
}

$entries = $db ? vipLoadCountryEntries($catalog) : [];
$editIso = is_string($_GET['edit'] ?? null) ? strtolower(trim($_GET['edit'])) : '';
$isNew = isset($_GET['new']);
$formEntry = ['iso' => '', 'name' => '', 'dial' => '', 'order' => (count($entries) + 1) * 10, 'active' => 1, 'default' => 0];

if (!$db) {
    http_response_code(503);
    $siteEditorError = 'Import config/database.sql to enable website management.';
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        siteEditorCsrf();
        $db->beginTransaction();
        $current = $db->query("SELECT setting_key, setting_value FROM site_settings
            WHERE setting_key IN ('phone_options', 'phone_options_data') FOR UPDATE")->fetchAll(PDO::FETCH_KEY_PAIR);
        $entries = vipLoadCountryEntries($catalog, $current);
        $action = siteEditorInput('action');
        $targetIso = strtolower(siteEditorInput('iso'));

        if (in_array($action, ['delete', 'default'], true) && !in_array($targetIso, array_column($entries, 'iso'), true)) {
            throw new InvalidArgumentException('The selected country is no longer configured.');
        }
        if ($action === 'delete') {
            $entries = array_values(array_filter($entries, function ($e) use ($targetIso) {
                return $e['iso'] !== $targetIso;
            }));
            vipSaveCountryEntries($db, $entries);
            $db->commit();
            siteEditorSave($activePage);
        } elseif ($action === 'default') {
            foreach ($entries as &$e) {
                $e['default'] = ($e['iso'] === $targetIso) ? 1 : 0;
                if ($e['iso'] === $targetIso) { $e['active'] = 1; }
            }
            unset($e);
            vipSaveCountryEntries($db, $entries);
            $db->commit();
            siteEditorSave($activePage);
        } else {
            $origIso = strtolower(siteEditorInput('orig_iso'));
            $iso = strtolower(siteEditorInput('iso'));
            $name = siteEditorInput('name');
            $dial = siteEditorInput('dial');
            $order = siteEditorOrder(siteEditorInput('order'));
            $active = siteEditorInput('is_active') === '1' ? 1 : 0;
            $isDefault = siteEditorInput('is_default') === '1' ? 1 : 0;

            if (!isset($catalog[$iso])) {
                throw new InvalidArgumentException('Select a valid country from the list.');
            }
            if ($name === '' || mb_strlen($name, 'UTF-8') > 80 || preg_match('/[|\x00-\x1F\x7F]/', $name)) {
                throw new InvalidArgumentException('Enter a country display name up to 80 characters.');
            }
            if (!preg_match('/^\+[0-9]{1,8}(?:-[A-Z]{2})?$/D', $dial)) {
                throw new InvalidArgumentException('Enter a valid international dial code starting with + (e.g. +91 or +1).');
            }
            foreach ($entries as $e) {
                if ($e['iso'] !== $origIso && ($e['iso'] === $iso || strcasecmp($e['dial'], $dial) === 0)) {
                    throw new InvalidArgumentException('This country or dial code is already configured. Use a country suffix for a shared dial code.');
                }
            }
            if ($isDefault) {
                $active = 1;
                foreach ($entries as &$e) { $e['default'] = 0; }
                unset($e);
            }
            $updated = false;
            foreach ($entries as &$e) {
                if ($origIso !== '' && $e['iso'] === $origIso) {
                    $e = ['iso' => $iso, 'name' => $name, 'dial' => $dial, 'order' => $order, 'active' => $active, 'default' => $isDefault];
                    $updated = true;
                    break;
                }
            }
            unset($e);
            if (!$updated) {
                $entries[] = ['iso' => $iso, 'name' => $name, 'dial' => $dial, 'order' => $order, 'active' => $active, 'default' => $isDefault];
            }
            vipSaveCountryEntries($db, $entries);
            $db->commit();
            siteEditorSave($activePage);
        }
    } catch (Throwable $error) {
        if ($db->inTransaction()) { $db->rollBack(); }
        $entries = vipLoadCountryEntries($catalog);
        $siteEditorError = $error instanceof PDOException ? siteEditorDatabaseError($error) : $error->getMessage();
    }
}

if ($editIso !== '') {
    foreach ($entries as $e) {
        if ($e['iso'] === $editIso) {
            $formEntry = $e;
            break;
        }
    }
}
$isFormMode = $isNew || $editIso !== '' || ($siteEditorError !== '' && $_SERVER['REQUEST_METHOD'] === 'POST');

$pgState = adminPaginationRead(true);
$filtered = [];
foreach ($entries as $e) {
    if ($pgState['status'] !== 'all' && (int)$e['active'] !== (int)$pgState['status']) { continue; }
    if ($pgState['q'] !== '') {
        $hay = strtolower($e['name'] . ' ' . $e['dial'] . ' ' . $e['iso']);
        if (strpos($hay, strtolower($pgState['q'])) === false) { continue; }
    }
    $filtered[] = $e;
}
$pgMeta = adminPaginationCompute(count($filtered), $pgState['page'], $pgState['per_page']);
$pagedEntries = array_slice($filtered, $pgMeta['offset'], $pgMeta['per_page']);

require __DIR__ . '/private/layout-header.php';
?>

<?php if (!$isFormMode): ?>
<div class="cms-page-header">
    <div class="cms-page-header-copy">
        <h1>Country Dial Codes</h1>
        <p>Manage international countries, flags, dial codes, and default selection for all public enquiry forms.</p>
    </div>
    <div class="cms-page-header-actions">
        <a class="button button-sm" href="settings.php?group=contact">Contact &amp; Social Links</a>
        <?php if ($db): ?>
        <a class="button button-sm button-primary" href="country-codes.php?new=1">
            <i data-lucide="plus" aria-hidden="true"></i>
            <span>Add Country</span>
        </a>
        <?php endif; ?>
    </div>
</div>
<?php siteEditorMessages($siteEditorError, $siteEditorNotice); if ($db): ?>
<section class="panel panel-tight">
    <div class="panel-header-bar">
        <h2>Configured Countries (<?= (int)$pgMeta['total'] ?>)</h2>
    </div>
    <?php adminPaginationToolbar('country-codes.php', [], $pgState, 'Search country name, ISO or dial code...'); ?>
    <?php if ($pagedEntries): ?>
    <div class="table-scroll">
        <table class="admin-table">
            <thead>
                <tr>
                    <th scope="col">Order</th>
                    <th scope="col">Country</th>
                    <th scope="col">Dial Code</th>
                    <th scope="col">Default</th>
                    <th scope="col">Status</th>
                    <th scope="col">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($pagedEntries as $entry):
                    $flagFile = dirname(__DIR__) . '/assets/images/flags/' . $entry['iso'] . '.svg';
                ?>
                <tr>
                    <td><?= (int)$entry['order'] ?></td>
                    <td>
                        <div class="flag-cell">
                            <?php if (is_file($flagFile)): ?>
                                <img class="flag-thumb" src="../assets/images/flags/<?= adminEscape($entry['iso']) ?>.svg" alt="">
                            <?php else: ?>
                                <span class="flag-iso-pill"><?= adminEscape(strtoupper($entry['iso'])) ?></span>
                            <?php endif; ?>
                            <strong><?= adminEscape($entry['name']) ?></strong>
                        </div>
                    </td>
                    <td><?= adminEscape($entry['dial']) ?></td>
                    <td>
                        <?php if (!empty($entry['default'])): ?>
                            <span class="badge badge-info">Default</span>
                        <?php else: ?>
                            <form method="post" action="country-codes.php" style="display:inline">
                                <?php siteEditorToken(); ?>
                                <input type="hidden" name="iso" value="<?= adminEscape($entry['iso']) ?>">
                                <button class="button button-sm" name="action" value="default">Set Default</button>
                            </form>
                        <?php endif; ?>
                    </td>
                    <td><span class="badge <?= !empty($entry['active']) ? 'badge-success' : 'badge-muted' ?>"><?= !empty($entry['active']) ? 'Active' : 'Inactive' ?></span></td>
                    <td>
                        <div class="table-actions">
                            <a class="button button-sm" href="country-codes.php?edit=<?= adminEscape($entry['iso']) ?>"><i data-lucide="pencil" aria-hidden="true"></i><span>Edit</span></a>
                            <form method="post" action="country-codes.php" onsubmit="return confirm('Remove this country from the dial-code options?');">
                                <?php siteEditorToken(); ?>
                                <input type="hidden" name="iso" value="<?= adminEscape($entry['iso']) ?>">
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
        <h3>No matching countries found</h3>
        <p>Add a country or adjust your search filter.</p>
    </div>
    <?php endif; ?>
    <?php adminPaginationFooter('country-codes.php', $pgState, $pgMeta, 'countries'); ?>
</section>
<?php endif; ?>

<?php else: ?>
<nav class="cms-breadcrumb" aria-label="Breadcrumb">
    <a href="country-codes.php">Country Dial Codes</a>
    <span aria-hidden="true">/</span>
    <span><?= $editIso !== '' ? 'Edit Country' : 'Add Country' ?></span>
</nav>
<div class="cms-page-header">
    <div class="cms-page-header-copy">
        <h1><?= $editIso !== '' ? 'Edit Country' : 'Add Country' ?></h1>
        <p>Select a country from the list to automatically fill its display name and international dial code.</p>
    </div>
</div>
<?php siteEditorMessages($siteEditorError, $siteEditorNotice); if ($db): ?>
<section class="panel security-card">
    <form method="post" action="country-codes.php" class="admin-form" data-track-dirty>
        <?php siteEditorToken(); ?>
        <input type="hidden" name="orig_iso" value="<?= adminEscape($formEntry['iso']) ?>">
        <div class="form-field">
            <label for="country-iso">Country<span class="required-mark" aria-hidden="true">*</span></label>
            <select id="country-iso" name="iso" required data-country-select>
                <option value="">Select a country...</option>
                <?php foreach ($catalog as $cIso => [$cName, $cDial]): ?>
                    <option value="<?= adminEscape($cIso) ?>" data-name="<?= adminEscape($cName) ?>" data-dial="<?= adminEscape($cDial) ?>"<?= $formEntry['iso'] === $cIso ? ' selected' : '' ?>><?= adminEscape($cName . ' (' . $cDial . ')') ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-grid-2">
            <div class="form-field">
                <label for="country-name">Display Name<span class="required-mark" aria-hidden="true">*</span></label>
                <input id="country-name" name="name" type="text" value="<?= adminEscape($formEntry['name']) ?>" required data-country-name>
            </div>
            <div class="form-field">
                <label for="country-dial">International Dial Code<span class="required-mark" aria-hidden="true">*</span></label>
                <input id="country-dial" name="dial" type="text" value="<?= adminEscape($formEntry['dial']) ?>" placeholder="+91" required data-country-dial>
            </div>
        </div>
        <div class="form-grid-3">
            <div class="form-field">
                <label for="country-order">Display Order<span class="required-mark" aria-hidden="true">*</span></label>
                <input id="country-order" name="order" type="number" value="<?= (int)$formEntry['order'] ?>" required>
            </div>
            <div class="form-field">
                <label for="country-active">Status</label>
                <select id="country-active" name="is_active">
                    <option value="1"<?= !empty($formEntry['active']) ? ' selected' : '' ?>>Active (shown in forms)</option>
                    <option value="0"<?= empty($formEntry['active']) ? ' selected' : '' ?>>Inactive (hidden)</option>
                </select>
            </div>
            <div class="form-field">
                <label for="country-default">Default Country</label>
                <select id="country-default" name="is_default">
                    <option value="0"<?= empty($formEntry['default']) ? ' selected' : '' ?>>No</option>
                    <option value="1"<?= !empty($formEntry['default']) ? ' selected' : '' ?>>Yes (pre-selected)</option>
                </select>
            </div>
        </div>
        <div class="form-actions">
            <button class="button button-primary" type="submit">Save Country</button>
            <a class="button" href="country-codes.php">Cancel</a>
        </div>
    </form>
</section>
<?php endif; ?>
<?php endif; require __DIR__ . '/private/layout-footer.php'; ?>
