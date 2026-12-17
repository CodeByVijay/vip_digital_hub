<?php

require __DIR__ . '/private/site-editor.php';
require __DIR__ . '/private/enquiry-view.php';
require dirname(__DIR__) . '/includes/enquiry-mail.php';
$db = adminDb();
$id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if (!$id || !vipEnquiryTablesAvailable($db)) {
    http_response_code(404);
    exit('Enquiry unavailable.');
}
$query = $db->prepare('SELECT * FROM vip_enquiries WHERE id = ?');
$query->execute([$id]);
$row = $query->fetch();
if (!$row) {
    http_response_code(404);
    exit('Enquiry unavailable.');
}

$pageTitle = $row['reference'];
$activePage = 'enquiries.php?type=' . $row['type'];
$detailUrl = 'enquiry.php?id=' . $id;
$notes = $row['notes'] ?? '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        siteEditorCsrf();
        switch (siteEditorInput('action')) {
            case 'status':
                $status = siteEditorInput('status');
                if (!isset(VIP_ENQUIRY_STATUSES[$status])) {
                    throw new InvalidArgumentException('Select an available status.');
                }
                $db->prepare('UPDATE vip_enquiries SET status = ? WHERE id = ?')->execute([$status, $id]);
                siteEditorSave($detailUrl);
                break;
            case 'notes':
                $notes = siteEditorInput('notes');
                if (!is_string($_POST['notes'] ?? null) || !mb_check_encoding($notes, 'UTF-8') || mb_strlen($notes, 'UTF-8') > 10000) {
                    throw new InvalidArgumentException('Enter notes of up to 10,000 characters.');
                }
                $db->prepare('UPDATE vip_enquiries SET notes = ? WHERE id = ?')->execute([$notes, $id]);
                siteEditorSave($detailUrl);
                break;
            case 'retry':
                $audience = siteEditorInput('audience');
                if (!in_array($audience, ['admin', 'customer'], true)) {
                    throw new InvalidArgumentException('Select an available notification.');
                }
                $settings = vipMailSettings($db);
                if (!$settings['enabled'] || !$settings['send_' . $audience]) {
                    throw new InvalidArgumentException('Enable this notification in Email / SMTP before retrying.');
                }
                // The database claim prevents simultaneous retries from two admins.
                session_write_close();
                vipNotifyEnquiry($db, $id, $audience, true);
                adminRedirect($detailUrl);
                break;
            default:
                throw new InvalidArgumentException('Select an available action.');
        }
    } catch (InvalidArgumentException $error) {
        $siteEditorError = $error->getMessage();
    } catch (Throwable $error) {
        $siteEditorError = 'The enquiry action could not be completed. Refresh to review the latest details.';
    }
}
$query = $db->prepare('SELECT * FROM vip_enquiry_delivery WHERE enquiry_id = ?');
$query->execute([$id]);
$deliveries = array_column($query->fetchAll(), null, 'audience');
$recipients = ['admin' => 'Admin notification', 'customer' => 'Customer acknowledgement'];
$deliveryLabels = ['sent' => 'Accepted by SMTP', 'failed' => 'Failed', 'not_attempted' => 'Not attempted', 'sending' => 'Acceptance pending'];
$deliveryBadges = ['sent' => 'success', 'failed' => 'danger', 'not_attempted' => 'muted', 'sending' => 'warning'];
require __DIR__ . '/private/layout-header.php';
?>
<div class="cms-page-header">
    <div class="cms-page-header-copy"><h1><?= adminEscape($row['reference']) ?></h1><p><?= VIP_ENQUIRY_TYPES[$row['type']] ?> · <?= adminEscape($row['created_at']) ?></p></div>
    <div class="cms-page-header-actions">
        <a class="button button-sm" href="<?= adminEscape($activePage) ?>">Back to Enquiries</a>
        <a class="button button-sm" href="mailto:<?= adminEscape(str_replace('%40', '@', rawurlencode($row['email']))) ?>?subject=<?= rawurlencode('Re: ' . $row['reference']) ?>">Reply via Email</a>
        <?php if (preg_match('/^[1-9][0-9]{6,14}$/D', $row['phone_digits'])): ?>
            <a class="button button-sm" href="https://wa.me/<?= adminEscape($row['phone_digits']) ?>" target="_blank" rel="noopener noreferrer">Contact via WhatsApp</a>
        <?php endif; ?>
    </div>
</div>
<?php siteEditorMessages($siteEditorError, $siteEditorNotice); ?>
<div class="dashboard-split">
    <section class="panel">
        <div class="panel-heading"><h2>Submitted Details</h2><?php vipStatusBadge($row['status']); ?></div>
        <div class="table-scroll">
            <table class="admin-table"><tbody>
            <?php foreach (['Customer name' => $row['full_name'], 'Email' => $row['email'], 'Phone' => $row['phone'],
                'Submitted' => $row['created_at']] + vipEnquiryDetails($row) as $label => $value): ?>
                <tr><th scope="row"><?= adminEscape($label) ?></th><td style="overflow-wrap:anywhere"><?= nl2br(adminEscape($value)) ?></td></tr>
            <?php endforeach; ?>
            </tbody></table>
        </div>
    </section>
    <section class="panel">
        <div class="panel-heading"><h2>Enquiry Management</h2></div>
        <form method="post" class="admin-form">
            <?php siteEditorToken(); ?>
            <?php vipAdminSelect('status', 'Current status', VIP_ENQUIRY_STATUSES, $row['status']); ?>
            <div class="form-actions"><button class="button button-primary" name="action" value="status">Update Status</button></div>
        </form>
        <form method="post" class="admin-form">
            <?php siteEditorToken(); ?>
            <?php siteEditorField('notes', 'Internal Notes', $notes, 'textarea', false, 'Visible only to administrators.'); ?>
            <div class="form-actions"><button class="button button-primary" name="action" value="notes">Save Notes</button></div>
        </form>
    </section>
</div>
<section class="panel overview-spaced">
    <div class="panel-heading"><h2>Email Notifications</h2></div>
    <div class="table-scroll">
        <table class="admin-table">
            <thead><tr><th>Notification</th><th>Status</th><th>Last updated</th><th>Details</th><th>Actions</th></tr></thead>
            <tbody>
                <?php foreach ($recipients as $audience => $label): ?>
                    <?php $delivery = $deliveries[$audience] ?? []; $status = $delivery['status'] ?? 'not_attempted'; ?>
                    <tr>
                        <th scope="row"><?= adminEscape($label) ?></th>
                        <td><span class="badge badge-<?= $deliveryBadges[$status] ?>"><?= $deliveryLabels[$status] ?></span></td>
                        <td><?= adminEscape($delivery['updated_at'] ?? '—') ?></td>
                        <td><?= adminEscape(($delivery['error_message'] ?? '') ?: ($status === 'sending' ? 'Check SMTP records if this status persists.' : '—')) ?></td>
                        <td><?php if ($status === 'failed' && !empty($delivery['retryable'])): ?>
                            <form method="post">
                                <?php siteEditorToken(); ?>
                                <input type="hidden" name="audience" value="<?= $audience ?>">
                                <button class="button button-sm" name="action" value="retry">Retry Email</button>
                            </form>
                        <?php endif; ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
<?php require __DIR__ . '/private/layout-footer.php'; ?>
