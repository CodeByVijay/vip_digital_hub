<?php

require_once dirname(__DIR__, 2) . '/includes/enquiries.php';

function vipAdminSelect(string $name, string $label, array $choices, string $value): void
{
    ?>
    <div class="form-field">
        <label for="<?= adminEscape($name) ?>"><?= adminEscape($label) ?></label>
        <select id="<?= adminEscape($name) ?>" name="<?= adminEscape($name) ?>">
            <?php foreach ($choices as $key => $text): ?>
                <option value="<?= adminEscape($key) ?>"<?= (string) $key === $value ? ' selected' : '' ?>><?= adminEscape($text) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <?php
}

function vipStatusBadge(string $status): void
{
    $styles = ['new' => 'info', 'in_progress' => 'warning', 'completed' => 'success', 'closed' => 'muted'];
    echo '<span class="badge badge-' . $styles[$status] . '">' . VIP_ENQUIRY_STATUSES[$status] . '</span>';
}

function vipEnquiryTablesAvailable(PDO $db): bool
{
    try {
        $db->query('SELECT id FROM vip_enquiries LIMIT 0');
        return true;
    } catch (PDOException $error) {
        if ($error->getCode() !== '42S02') {
            throw $error;
        }
        return false;
    }
}

function vipAdminEnquiryTable(array $rows, bool $compact = false): void
{
    ?>
    <div class="table-scroll">
        <table class="admin-table">
            <thead>
                <tr><th>Reference</th><th>Customer</th><?php if (!$compact): ?><th>Email</th><th>Phone</th><?php endif; ?>
                    <th>Type</th><?php if (!$compact): ?><th>Service or requirement</th><?php endif; ?>
                    <th>Submitted</th><th>Status</th><th>Actions</th></tr>
            </thead>
            <tbody>
                <?php foreach ($rows as $row): ?>
                    <tr>
                        <td><?= adminEscape($row['reference']) ?></td>
                        <td><?= adminEscape($row['full_name']) ?></td>
                        <?php if (!$compact): ?>
                            <td><?= adminEscape($row['email']) ?></td><td><?= adminEscape($row['phone']) ?></td>
                        <?php endif; ?>
                        <td><?= VIP_ENQUIRY_TYPES[$row['type']] ?></td>
                        <?php if (!$compact): ?>
                            <td><?= adminEscape(mb_strimwidth(vipEnquiryRequirement($row), 0, 100, '…', 'UTF-8') ?: '—') ?></td>
                        <?php endif; ?>
                        <td><?= adminEscape($row['created_at']) ?></td>
                        <td><?php vipStatusBadge($row['status']); ?></td>
                        <td><a class="button button-sm" href="enquiry.php?id=<?= (int) $row['id'] ?>">View</a></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php
}
