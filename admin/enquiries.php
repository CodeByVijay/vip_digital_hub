<?php

require __DIR__ . '/private/site-editor.php';
require __DIR__ . '/private/enquiry-view.php';
require_once __DIR__ . '/private/pagination.php';
$db = adminDb();
$ready = vipEnquiryTablesAvailable($db);
$filters = [];
foreach (['q', 'type', 'status', 'from', 'to'] as $field) {
    $filters[$field] = is_string($_GET[$field] ?? null) ? trim($_GET[$field]) : '';
}
$filters['q'] = mb_substr($filters['q'], 0, 254, 'UTF-8');
$filters['type'] = isset(VIP_ENQUIRY_TYPES[$filters['type']]) ? $filters['type'] : '';
$filters['status'] = isset(VIP_ENQUIRY_STATUSES[$filters['status']]) ? $filters['status'] : '';

$where = [];
$params = [];
foreach (['type', 'status'] as $field) {
    if ($filters[$field] !== '') {
        $where[] = $field . ' = ?';
        $params[] = $filters[$field];
    }
}
$error = $ready ? '' : 'Import the Phase 2.3 database tables to enable enquiries.';
foreach (['from' => '>=', 'to' => '<='] as $field => $operator) {
    $date = $filters[$field];
    if ($date === '') {
        continue;
    }
    if (!preg_match('/^(\d{4})-(\d{2})-(\d{2})$/D', $date, $parts) || (int) $parts[1] < 1000
        || !checkdate((int) $parts[2], (int) $parts[3], (int) $parts[1])) {
        $error = 'Enter valid From and To dates.';
        continue;
    }
    $where[] = 'created_at ' . $operator . ' ?';
    $params[] = $date . ($field === 'from' ? ' 00:00:00' : ' 23:59:59');
}
if (!$error && $filters['from'] !== '' && $filters['to'] !== '' && $filters['from'] > $filters['to']) {
    $error = 'From Date must be on or before To Date.';
}

if ($filters['q'] !== '') {
    $text = '%' . strtr($filters['q'], ['!' => '!!', '%' => '!%', '_' => '!_']) . '%';
    $where[] = "(full_name LIKE ? ESCAPE '!' OR email LIKE ? ESCAPE '!' OR reference LIKE ? ESCAPE '!'
        OR phone LIKE ? ESCAPE '!' OR phone_digits LIKE ?)";
    $digits = preg_match('/^[+0-9 ().-]+$/D', $filters['q']) ? preg_replace('/\D/', '', $filters['q']) : '';
    $params = array_merge($params, [$text, $text, $text, $text, $digits === '' ? '' : '%' . $digits . '%']);
}

$clause = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$select = 'SELECT id, reference, type, status, full_name, email, phone, created_at, details FROM vip_enquiries' . $clause . ' ORDER BY created_at DESC, id DESC';
$export = ($_GET['export'] ?? '') === 'csv';
if ($export && $error !== '') {
    http_response_code($ready ? 422 : 503);
    exit($error);
}
if ($export) {
    $query = $db->prepare($select);
    // Stream all filtered rows without holding the complete result in PHP memory.
    $db->setAttribute(PDO::MYSQL_ATTR_USE_BUFFERED_QUERY, false);
    $query->execute($params);
    header('Content-Type: text/csv; charset=UTF-8');
    header('Content-Disposition: attachment; filename="vip-enquiries.csv"');
    $output = fopen('php://output', 'w');
    fwrite($output, "\xEF\xBB\xBF");
    $writeCsv = function (array $cells) use ($output): void {
        $quoted = array_map(function ($value) {
            return '"' . str_replace('"', '""', $value) . '"';
        }, $cells);
        fwrite($output, implode(',', $quoted) . "\r\n");
    };
    $writeCsv(array_merge(['Reference', 'Type', 'Status', 'Submitted', 'Customer name', 'Email', 'Phone'],
        array_values(VIP_ENQUIRY_FIELDS)));
    while ($row = $query->fetch()) {
        $cells = [$row['reference'], VIP_ENQUIRY_TYPES[$row['type']], VIP_ENQUIRY_STATUSES[$row['status']],
            $row['created_at'], $row['full_name'], $row['email'], $row['phone']];
        $details = vipEnquiryDetails($row);
        foreach (VIP_ENQUIRY_FIELDS as $label) {
            $cells[] = $details[$label] ?? '';
        }
        $cells = array_map(function ($value) {
            return preg_match('/^(?:[\t\r\n]|[\p{Z}\p{Cf}\s]*[=+\-@＝＋－＠])/u', $value) ? "'" . $value : $value;
        }, $cells);
        $writeCsv($cells);
    }
    fclose($output);
    exit;
}

$perPage = (int)($_GET['per_page'] ?? 10);
if (!in_array($perPage, [10, 25, 50, 100], true)) { $perPage = 10; }
$total = 0;
$rows = [];
if (!$error) {
    $count = $db->prepare('SELECT COUNT(*) FROM vip_enquiries' . $clause);
    $count->execute($params);
    $total = (int) $count->fetchColumn();
}
$pgMeta = adminPaginationCompute($total, filter_var($_GET['page'] ?? ($_GET['p'] ?? 1), FILTER_VALIDATE_INT) ?: 1, $perPage);
$pages = $pgMeta['total_pages'];
$page = $pgMeta['page'];
if ($total) {
    $offset = $pgMeta['offset'];
    $query = $db->prepare($select . " LIMIT $perPage OFFSET $offset");
    $query->execute($params);
    $rows = $query->fetchAll();
}
$listTitle = ['contact' => 'Contact Enquiries', 'consultation' => 'Free Consultations', 'project' => 'Project Requests'];
$pageTitle = $listTitle[$filters['type']] ?? 'All Enquiries';
$activePage = 'enquiries.php' . ($filters['type'] === '' ? '' : '?type=' . $filters['type']);
$linkFilters = array_filter($filters, function ($value) { return $value !== ''; });
if ($perPage !== 10) { $linkFilters['per_page'] = $perPage; }
require __DIR__ . '/private/layout-header.php';
?>
<div class="cms-page-header">
    <div class="cms-page-header-copy"><h1><?= adminEscape($pageTitle) ?></h1><p><?= $total ?> matching <?= $total === 1 ? 'enquiry' : 'enquiries' ?></p></div>
    <div class="cms-page-header-actions">
        <?php if (!$error): ?><a class="button button-sm" href="enquiries.php?<?= adminEscape(http_build_query($linkFilters + ['export' => 'csv'])) ?>">
            <i data-lucide="download" aria-hidden="true"></i> Export CSV
        </a><?php endif; ?>
    </div>
</div>
<?php siteEditorMessages($error, ''); ?>
<section class="panel panel-tight">
    <div class="panel-header-bar">
        <h2>Enquiry Records (<?= $total ?>)</h2>
    </div>
    <form method="get" class="enquiry-filter-bar" data-pagination-form>
        <div class="enquiry-filter-item">
            <label for="enq-q">Search</label>
            <input id="enq-q" type="search" name="q" value="<?= adminEscape($filters['q']) ?>" placeholder="Name, email, phone or ref">
        </div>
        <div class="enquiry-filter-item">
            <label for="enq-type">Type</label>
            <select id="enq-type" name="type" data-auto-submit>
                <option value="">All types</option>
                <?php foreach (VIP_ENQUIRY_TYPES as $tKey => $tLabel): ?>
                    <option value="<?= adminEscape($tKey) ?>"<?= $filters['type'] === $tKey ? ' selected' : '' ?>><?= adminEscape($tLabel) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="enquiry-filter-item">
            <label for="enq-status">Status</label>
            <select id="enq-status" name="status" data-auto-submit>
                <option value="">All statuses</option>
                <?php foreach (VIP_ENQUIRY_STATUSES as $sKey => $sLabel): ?>
                    <option value="<?= adminEscape($sKey) ?>"<?= $filters['status'] === $sKey ? ' selected' : '' ?>><?= adminEscape($sLabel) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="enquiry-filter-item">
            <label for="enq-from">From</label>
            <input id="enq-from" type="date" name="from" value="<?= adminEscape($filters['from']) ?>">
        </div>
        <div class="enquiry-filter-item">
            <label for="enq-to">To</label>
            <input id="enq-to" type="date" name="to" value="<?= adminEscape($filters['to']) ?>">
        </div>
        <div class="enquiry-filter-item" style="flex: 0 1 7.5rem;">
            <label for="enq-per-page">Rows</label>
            <select id="enq-per-page" name="per_page" data-auto-submit>
                <?php foreach ([10, 25, 50, 100] as $sz): ?>
                    <option value="<?= $sz ?>"<?= $perPage === $sz ? ' selected' : '' ?>><?= $sz ?> / page</option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="enquiry-filter-actions">
            <button class="button button-sm button-primary" type="submit">Apply</button>
            <a class="button button-sm" href="enquiries.php">Reset</a>
        </div>
    </form>
    <?php if ($rows): ?>
        <?php vipAdminEnquiryTable($rows); ?>
    <?php elseif (!$error): ?>
        <div class="empty-state">
            <span class="empty-state-icon"><i data-lucide="inbox" aria-hidden="true"></i></span>
            <h3>No matching enquiries found</h3>
            <p>Try adjusting your search query, status, or date range.</p>
        </div>
    <?php endif; ?>
    <div class="table-footer">
        <div class="table-summary">
            <?= $total === 0 ? 'Showing 0 enquiries' : 'Showing ' . (int)$pgMeta['from'] . '&ndash;' . (int)$pgMeta['to'] . ' of ' . (int)$total . ' enquiries' ?>
        </div>
        <?php if ($pages > 1): ?>
            <nav class="pagination" aria-label="Enquiry pages">
                <?php if ($page > 1): ?>
                    <a href="enquiries.php?<?= adminEscape(http_build_query($linkFilters + ['page' => 1])) ?>">&laquo; First</a>
                    <a href="enquiries.php?<?= adminEscape(http_build_query($linkFilters + ['page' => $page - 1])) ?>">Previous</a>
                <?php else: ?>
                    <span class="page-disabled" aria-disabled="true">&laquo; First</span>
                    <span class="page-disabled" aria-disabled="true">Previous</span>
                <?php endif; ?>
                <?php for ($i = max(1, $page - 2); $i <= min($pages, $page + 2); $i++): ?>
                    <a href="enquiries.php?<?= adminEscape(http_build_query($linkFilters + ['page' => $i])) ?>"<?= $i === $page ? ' aria-current="page"' : '' ?>><?= $i ?></a>
                <?php endfor; ?>
                <?php if ($page < $pages): ?>
                    <a href="enquiries.php?<?= adminEscape(http_build_query($linkFilters + ['page' => $page + 1])) ?>">Next</a>
                    <a href="enquiries.php?<?= adminEscape(http_build_query($linkFilters + ['page' => $pages])) ?>">Last &raquo;</a>
                <?php else: ?>
                    <span class="page-disabled" aria-disabled="true">Next</span>
                    <span class="page-disabled" aria-disabled="true">Last &raquo;</span>
                <?php endif; ?>
            </nav>
        <?php endif; ?>
    </div>
</section>
<?php require __DIR__ . '/private/layout-footer.php'; ?>
