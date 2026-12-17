<?php

if (!isset($contentModule)) {
    http_response_code(404);
    exit;
}

require __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/pagination.php';
$admin = adminRequireUser();

$icons = [
    'target' => 'Target', 'code' => 'Code', 'check-circle-2' => 'Check',
    'message-circle' => 'Conversation', 'activity' => 'Pulse', 'trending-up' => 'Growth',
];
$modules = [
    'faqs' => ['FAQs', 'FAQ', 'site_faqs', [
        'question' => ['Question', 'text', '', 255],
        'answer' => ['Answer', 'textarea', '', 4000],
    ]],
    'testimonials' => ['Testimonials', 'Testimonial', 'site_testimonials', [
        'client_name' => ['Client name', 'text', '', 120],
        'client_role' => ['Client role or company', 'text', '', 120],
        'quote' => ['Quote', 'textarea', '', 4000],
        'rating' => ['Rating', 'select', '5', array_combine(range(1, 5), range(1, 5))],
    ]],
    'why-choose-us' => ['Why Choose Us', 'Reason', 'site_why_choose_us', [
        'title' => ['Title', 'text', '', 150],
        'description' => ['Description', 'textarea', '', 4000],
        'icon_name' => ['Icon', 'select', 'target', $icons],
    ]],
    'working-process' => ['Working Process', 'Step', 'site_working_process', [
        'title' => ['Title', 'text', '', 150],
        'step_number' => ['Step label', 'text', '01', 16],
        'description' => ['Description', 'textarea', '', 4000],
    ]],
];

[$pageTitle, $recordLabel, $table, $fields] = $modules[$contentModule];
$activePage = $contentModule . '.php';
$isTestimonial = $contentModule === 'testimonials';
$values = array_column($fields, 2);
$values = array_combine(array_keys($fields), $values);
$values['sort_order'] = 0;
$values['is_active'] = $isTestimonial ? 0 : 1;
$editId = filter_var($_GET['edit'] ?? 0, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]) ?: 0;
$error = '';
$notice = $_SESSION['content_notice'][$contentModule] ?? '';
unset($_SESSION['content_notice'][$contentModule]);
$available = true;
$records = [];
$columns = array_merge(array_keys($fields), ['sort_order', 'is_active']);
$headingField = array_keys($fields)[0];

try {
    $db = adminDb();
    $imported = $db->query("SELECT 1 FROM site_content_imports WHERE import_name = 'homepage_content_v1'")->fetchColumn();
    if (!$imported) {
        throw new PDOException('Homepage content import is incomplete.');
    }
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (!adminCsrfValid()) {
            http_response_code(403);
            $error = 'Your form expired. Please try again.';
        } else {
            $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]);
            $action = $_POST['action'] ?? '';
            if ($id === false || !in_array($action, ['save', 'delete'], true) || ($action === 'delete' && $id === 0)) {
                http_response_code(400);
                $error = 'Invalid record or action.';
            } elseif ($action === 'delete') {
                $delete = $db->prepare("DELETE FROM $table WHERE id = ?");
                $delete->execute([$id]);
                $_SESSION['content_notice'][$contentModule] = $delete->rowCount() ? "$recordLabel deleted." : "$recordLabel no longer exists.";
                adminRedirect($activePage);
            } else {
                $editId = $id;
                foreach ($fields as $name => [$label, $type, $default, $limit]) {
                    $value = is_string($_POST[$name] ?? null) ? trim($_POST[$name]) : '';
                    $values[$name] = $value;
                    if ($type === 'select' && !array_key_exists($value, $limit)) {
                        $error = $error ?: "Choose a valid $label.";
                    } elseif ($type !== 'select' && (($name !== 'client_role' && $value === '') || mb_strlen($value, 'UTF-8') > $limit)) {
                        $error = $error ?: "Check $label. The limit is $limit characters.";
                    }
                }
                $order = filter_var($_POST['sort_order'] ?? null, FILTER_VALIDATE_INT, [
                    'options' => ['min_range' => -2147483648, 'max_range' => 2147483647],
                ]);
                $values['sort_order'] = $order === false ? 0 : $order;
                $values['is_active'] = ($_POST['is_active'] ?? null) === '1' ? 1 : 0;
                if ($order === false) {
                    $error = $error ?: 'Enter a valid whole number for display order.';
                }
                if ($error === '') {
                    if ($id > 0) {
                        $assignments = implode(' = ?, ', $columns) . ' = ?';
                        $statement = $db->prepare("UPDATE $table SET $assignments WHERE id = ?");
                        $statement->execute(array_merge(array_values($values), [$id]));
                    } else {
                        $names = implode(', ', $columns);
                        $placeholders = implode(', ', array_fill(0, count($columns), '?'));
                        $statement = $db->prepare("INSERT INTO $table ($names) VALUES ($placeholders)");
                        $statement->execute(array_values($values));
                    }
                    $_SESSION['content_notice'][$contentModule] = "$recordLabel saved.";
                    adminRedirect($activePage);
                }
            }
        }
    } elseif ($editId > 0) {
        $find = $db->prepare("SELECT * FROM $table WHERE id = ?");
        $find->execute([$editId]);
        $record = $find->fetch();
        if ($record) {
            $values = $record;
        } else {
            http_response_code(404);
            $error = "$recordLabel no longer exists.";
            $editId = 0;
        }
    }

    $pgState = adminPaginationRead(true);
    $where = [];
    $bind = [];
    if ($pgState['q'] !== '') {
        $where[] = "$headingField LIKE ?";
        $bind[] = '%' . $pgState['q'] . '%';
    }
    if ($pgState['status'] !== 'all') {
        $where[] = 'is_active = ?';
        $bind[] = (int)$pgState['status'];
    }
    $whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';
    $countStmt = $db->prepare("SELECT COUNT(*) FROM $table $whereSql");
    $countStmt->execute($bind);
    $pgMeta = adminPaginationCompute((int)$countStmt->fetchColumn(), $pgState['page'], $pgState['per_page']);
    $listStmt = $db->prepare("SELECT * FROM $table $whereSql ORDER BY sort_order, id LIMIT " . (int)$pgMeta['per_page'] . ' OFFSET ' . (int)$pgMeta['offset']);
    $listStmt->execute($bind);
    $records = $listStmt->fetchAll();
} catch (PDOException $exception) {
    error_log('VIP website content database error: ' . $exception->getCode());
    http_response_code(503);
    $available = false;
    $error = 'Content is unavailable. Check that config/database.sql has been imported.';
}

$moduleDescriptions = [
    'faqs' => ['Manage questions and answers displayed in the homepage FAQ accordion.', '../index.php#faq'],
    'testimonials' => ['Manage client reviews. Only approved active testimonials appear on the homepage.', '../index.php#testimonials'],
    'why-choose-us' => ['Manage the key reasons clients choose VIP Digital Hub.', '../index.php#why-choose-section'],
    'working-process' => ['Manage the numbered steps of your agency working process.', '../index.php'],
];
[$moduleDesc, $moduleUrl] = $moduleDescriptions[$contentModule] ?? ['Manage section items.', '../index.php'];

$isFormMode = $editId > 0 || isset($_GET['new']) || ($error !== '' && $_SERVER['REQUEST_METHOD'] === 'POST');
require __DIR__ . '/layout-header.php';
?>
<?php if (!$isFormMode): ?>
<div class="cms-page-header">
    <div class="cms-page-header-copy">
        <h1><?= adminEscape($pageTitle) ?></h1>
        <p><?= adminEscape($moduleDesc) ?></p>
    </div>
    <div class="cms-page-header-actions">
        <a class="button button-sm" href="<?= adminEscape($moduleUrl) ?>" target="_blank" rel="noopener">
            <i data-lucide="external-link" aria-hidden="true"></i>
            <span>View on Website</span>
        </a>
        <?php if ($available): ?>
        <a class="button button-sm button-primary" href="<?= $activePage ?>?new=1">
            <i data-lucide="plus" aria-hidden="true"></i>
            <span>Add <?= adminEscape($recordLabel) ?></span>
        </a>
        <?php endif; ?>
    </div>
</div>

<?php if ($error !== ''): ?>
    <p class="alert alert-error" role="alert"><?= adminEscape($error) ?></p>
<?php elseif ($notice !== ''): ?>
    <p class="alert alert-success" role="status"><?= adminEscape($notice) ?></p>
<?php endif; ?>

<?php if ($available): ?>
    <section class="panel panel-tight" aria-labelledby="content-list-heading">
        <div class="panel-header-bar"><h2 id="content-list-heading">All <?= adminEscape($pageTitle) ?> (<?= (int)$pgMeta['total'] ?>)</h2></div>
        <?php adminPaginationToolbar($activePage, [], $pgState, 'Search ' . strtolower($pageTitle) . '...'); ?>
        <?php if (!$records): ?>
            <div class="empty-state">
                <h3><?= $pgState['q'] !== '' || $pgState['status'] !== 'all' ? 'No matching records found' : 'No ' . adminEscape(strtolower($pageTitle)) . ' yet' ?></h3>
                <p><?= $pgState['q'] !== '' || $pgState['status'] !== 'all' ? 'Try adjusting your search or status filter.' : 'Add your first ' . adminEscape(strtolower($recordLabel)) . ' to display it on the website.' ?></p>
            </div>
        <?php else: ?>
            <div class="table-scroll">
                <table class="admin-table">
                    <thead><tr><th scope="col">Order</th><th scope="col"><?= adminEscape($fields[$headingField][0]) ?></th><th scope="col">Status</th><th scope="col">Actions</th></tr></thead>
                    <tbody>
                    <?php foreach ($records as $record): ?>
                        <tr>
                            <td><?= (int) $record['sort_order'] ?></td>
                            <td><strong><?= adminEscape($record[$headingField]) ?></strong></td>
                            <td><span class="badge <?= $record['is_active'] ? 'badge-success' : 'badge-muted' ?>"><?= $record['is_active'] ? 'Active' : 'Inactive' ?></span></td>
                            <td>
                                <div class="table-actions">
                                    <a class="button button-sm" href="<?= $activePage ?>?edit=<?= (int) $record['id'] ?>"><i data-lucide="pencil" aria-hidden="true"></i><span>Edit</span></a>
                                    <form method="post" action="<?= $activePage ?>" onsubmit="return confirm('Delete this record permanently?');">
                                        <input type="hidden" name="csrf" value="<?= adminEscape($_SESSION['csrf']) ?>">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?= (int) $record['id'] ?>">
                                        <button type="submit" class="button button-sm button-danger"><i data-lucide="trash-2" aria-hidden="true"></i><span>Delete</span></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
        <?php adminPaginationFooter($activePage, $pgState, $pgMeta, strtolower($pageTitle)); ?>
    </section>
<?php endif; ?>

<?php else: ?>
<nav class="cms-breadcrumb" aria-label="Breadcrumb">
    <a href="<?= $activePage ?>"><?= adminEscape($pageTitle) ?></a>
    <span aria-hidden="true">/</span>
    <span><?= $editId ? 'Edit ' . adminEscape($recordLabel) : 'Add ' . adminEscape($recordLabel) ?></span>
</nav>
<div class="cms-page-header">
    <div class="cms-page-header-copy">
        <h1><?= $editId ? 'Edit ' . adminEscape($recordLabel) : 'Add ' . adminEscape($recordLabel) ?></h1>
        <p><?= adminEscape($moduleDesc) ?></p>
    </div>
    <div class="cms-page-header-actions">
        <?php if ($editId): ?>
            <span class="badge <?= $values['is_active'] ? 'badge-success' : 'badge-muted' ?>"><?= $values['is_active'] ? 'Active' : 'Inactive' ?></span>
        <?php endif; ?>
        <span class="badge badge-warning unsaved-pill" data-unsaved-badge hidden>Unsaved changes</span>
        <a class="button button-sm" href="<?= adminEscape($moduleUrl) ?>" target="_blank" rel="noopener">View on Website</a>
        <a class="button button-sm" href="<?= $activePage ?>">All <?= adminEscape($pageTitle) ?></a>
    </div>
</div>

<?php if ($error !== ''): ?>
    <p class="alert alert-error" role="alert"><?= adminEscape($error) ?></p>
<?php endif; ?>

<?php if ($available): ?>
    <section class="panel" aria-labelledby="content-form-heading">
        <form method="post" action="<?= $activePage ?>" class="admin-form" data-track-dirty>
            <input type="hidden" name="csrf" value="<?= adminEscape($_SESSION['csrf']) ?>">
            <input type="hidden" name="action" value="save">
            <input type="hidden" name="id" value="<?= $editId ?>">
            <fieldset class="field-group">
                <legend id="content-form-heading"><?= adminEscape($recordLabel) ?> Details</legend>
                <div class="form-grid-2">
                <?php foreach ($fields as $name => [$label, $type, $default, $limit]): ?>
                    <div class="form-field<?= $type === 'textarea' ? ' form-field-full' : '' ?>">
                        <label for="content-<?= $name ?>"><?= adminEscape($label) ?></label>
                        <?php if ($type === 'textarea'): ?>
                            <textarea id="content-<?= $name ?>" name="<?= $name ?>" rows="4" maxlength="<?= $limit ?>" required><?= adminEscape($values[$name]) ?></textarea>
                        <?php elseif ($type === 'select'): ?>
                            <select id="content-<?= $name ?>" name="<?= $name ?>">
                                <?php foreach ($limit as $option => $optionLabel): ?>
                                    <option value="<?= adminEscape((string) $option) ?>"<?= (string) $values[$name] === (string) $option ? ' selected' : '' ?>><?= adminEscape((string) $optionLabel) ?></option>
                                <?php endforeach; ?>
                            </select>
                        <?php else: ?>
                            <input id="content-<?= $name ?>" name="<?= $name ?>" type="text" maxlength="<?= $limit ?>" value="<?= adminEscape($values[$name]) ?>"<?= $name === 'client_role' ? '' : ' required' ?>>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
                </div>
            </fieldset>
            <fieldset class="field-group">
                <legend>Visibility &amp; Order</legend>
                <div class="form-grid-2">
                    <div class="form-field">
                        <label for="content-order">Display order</label>
                        <input id="content-order" name="sort_order" type="number" min="-2147483648" max="2147483647" value="<?= (int) $values['sort_order'] ?>" required>
                        <p class="form-hint">Lower numbers appear first.</p>
                    </div>
                    <div class="form-field">
                        <label for="content-status">Website status</label>
                        <select id="content-status" name="is_active">
                            <option value="0"<?= !$values['is_active'] ? ' selected' : '' ?>>Inactive (hidden)</option>
                            <option value="1"<?= $values['is_active'] ? ' selected' : '' ?>><?= $isTestimonial ? 'Active · genuine and approved for publication' : 'Active (visible)' ?></option>
                        </select>
                    </div>
                </div>
            </fieldset>
            <div class="form-actions form-actions-sticky">
                <button type="submit" class="button button-primary">Save Changes</button>
                <a class="button" href="<?= $activePage ?>">Cancel</a>
            </div>
        </form>
    </section>
<?php endif; ?>
<?php endif; ?>
<?php require __DIR__ . '/layout-footer.php'; ?>
