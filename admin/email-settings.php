<?php

require __DIR__ . '/private/site-editor.php';
require __DIR__ . '/private/enquiry-view.php';
require dirname(__DIR__) . '/includes/enquiry-mail.php';

$pageTitle = 'Email / SMTP';
$activePage = 'email-settings.php';
$tabs = ['smtp' => 'SMTP Settings', 'test' => 'Test Email', 'templates' => 'Email Templates'];
$tab = is_string($_GET['tab'] ?? null) && isset($tabs[$_GET['tab']]) ? $_GET['tab'] : 'smtp';
$testRecipient = '';
$db = adminDb();
$ready = vipEnquiryTablesAvailable($db);
$settings = $ready ? vipMailSettings($db) : [];
$templates = $ready ? vipMailTemplates($db) : [];
$templateLabels = ['contact' => 'Contact Enquiry Acknowledgement', 'consultation' => 'Free Consultation Acknowledgement',
    'project' => 'Project Request Acknowledgement', 'admin' => 'Admin Enquiry Notification'];
$smtpFields = [
    'host' => ['SMTP host', 'text', 'Use the hostname provided by your email provider.'],
    'port' => ['SMTP port', 'number', 'Providers commonly use 587 for TLS or 465 for SSL.'],
    'username' => ['SMTP username', 'text', 'Leave blank for a relay that requires no sign-in.'],
    'sender_name' => ['Sender name', 'text', 'The name recipients see in their inbox.'],
    'sender_email' => ['Sender email', 'email', 'Use an address authorized by your provider.'],
    'reply_to' => ['Reply-to email', 'email', 'Optional address for replies.'],
    'recipients' => ['Admin notification addresses', 'textarea', 'Separate up to 10 addresses with commas or new lines.'],
    'website_url' => ['Website address', 'url', 'Enter the full site URL, including any subdirectory. Used for links and branding in emails.'],
];
if (!$ready) {
    $siteEditorError = 'Import the Phase 2.3 database tables to configure email.';
}
if ($ready && $_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        siteEditorCsrf();
        switch (siteEditorInput('action')) {
            case 'settings':
                $tab = 'smtp';
                $input = [];
                foreach (array_keys($smtpFields) as $field) {
                    $input[$field] = siteEditorInput($field);
                }
                foreach (['enabled', 'send_admin', 'send_customer'] as $field) {
                    $input[$field] = ($_POST[$field] ?? '') === '1';
                }
                $input['encryption'] = siteEditorInput('encryption');
                $password = is_string($_POST['smtp_password'] ?? null) ? $_POST['smtp_password'] : '';
                if (!in_array($input['encryption'], ['none', 'ssl', 'tls'], true)
                    || filter_var($input['port'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 65535]]) === false) {
                    throw new InvalidArgumentException('Choose an encryption option and enter a port from 1 to 65535.');
                }
                if (($input['host'] !== '' || $input['enabled'])
                    && !preg_match('/^[a-z0-9](?:[a-z0-9.-]{0,251}[a-z0-9])?$/iD', $input['host'])) {
                    throw new InvalidArgumentException('Enter an SMTP hostname or IPv4 address without a scheme or port.');
                }
                if ($input['username'] !== '' && $input['encryption'] === 'none') {
                    throw new InvalidArgumentException('Choose SSL or TLS to use SMTP sign-in.');
                }
                if ($input['username'] !== '' && $password === '' && !$settings['password_ciphertext']) {
                    throw new InvalidArgumentException('Enter the SMTP password for this username.');
                }
                if ($input['enabled'] && $input['sender_name'] === '') {
                    throw new InvalidArgumentException('Enter a sender name to enable email.');
                }
                foreach (['username' => 254, 'sender_name' => 100] as $field => $max) {
                    if (!mb_check_encoding($input[$field], 'UTF-8') || mb_strlen($input[$field], 'UTF-8') > $max
                        || preg_match('/[\x00-\x1F\x7F]/', $input[$field])) {
                        throw new InvalidArgumentException('Enter a valid SMTP username and sender name.');
                    }
                }
                if (strlen($password) > 1024 || preg_match('/[\x00\r\n]/', $password)) {
                    throw new InvalidArgumentException('Enter an SMTP password of up to 1,024 bytes without line breaks.');
                }
                $recipients = vipMailRecipients($input['recipients']);
                if (count($recipients) > 10 || ($input['send_admin'] && !$recipients)) {
                    throw new InvalidArgumentException('Enter between one and ten addresses to enable admin notifications.');
                }
                $addresses = $recipients;
                foreach (['sender_email', 'reply_to'] as $field) {
                    if ($input[$field] !== '' || ($field === 'sender_email' && $input['enabled'])) {
                        $addresses[] = $input[$field];
                    }
                }
                foreach ($addresses as $address) {
                    if (!filter_var($address, FILTER_VALIDATE_EMAIL) || preg_match('/[^\x21-\x7E]|[<>]/', $address)) {
                        throw new InvalidArgumentException('Check the sender, reply-to and admin email addresses.');
                    }
                }
                $input['recipients'] = implode("\n", $recipients);
                $url = $input['website_url'];
                if (strlen($url) > 500 || !preg_match('~^https?://~i', $url) || !siteValidUrl($url)
                    || parse_url($url, PHP_URL_QUERY) !== null || parse_url($url, PHP_URL_FRAGMENT) !== null) {
                    throw new InvalidArgumentException('Enter the full website address without a query or fragment.');
                }
                $ciphertext = $password === '' ? null : vipEncryptSmtpPassword($password);
                $json = json_encode($input, JSON_UNESCAPED_UNICODE);
                $db->prepare('INSERT INTO vip_email_settings (id, settings, password_ciphertext) VALUES (1, ?, ?)
                    ON DUPLICATE KEY UPDATE settings = ?, password_ciphertext = COALESCE(?, password_ciphertext)')
                    ->execute([$json, $ciphertext, $json, $ciphertext]);
                siteEditorSave($activePage . '?tab=smtp');
                break;
            case 'template':
                $tab = 'templates';
                $key = siteEditorInput('template_key');
                $subject = siteEditorInput('subject_' . $key);
                $body = siteEditorInput('body_' . $key);
                if (!isset($templates[$key])) {
                    throw new InvalidArgumentException('Select an available template.');
                }
                $templates[$key] = ['subject' => $subject, 'body' => $body];
                if ($subject === '' || $body === '' || mb_strlen($subject, 'UTF-8') > 200 || mb_strlen($body, 'UTF-8') > 7000
                    || !mb_check_encoding($subject . $body, 'UTF-8') || preg_match('/[\x00-\x1F\x7F]/', $subject)
                    || preg_match('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/', $body)) {
                    throw new InvalidArgumentException('Enter a single-line subject up to 200 characters and a message up to 7,000 characters.');
                }
                $tokens = array_map(function ($name) { return '{{' . $name . '}}'; }, VIP_MAIL_PLACEHOLDERS);
                $remaining = str_replace($tokens, '', $subject . "\n" . $body);
                if (strpos($remaining, '{{') !== false || strpos($remaining, '}}') !== false) {
                    throw new InvalidArgumentException('Use the supported placeholders exactly as shown.');
                }
                $db->prepare('INSERT INTO vip_email_templates (template_key, subject, body) VALUES (?, ?, ?)
                    ON DUPLICATE KEY UPDATE subject = ?, body = ?')->execute([$key, $subject, $body, $subject, $body]);
                siteEditorSave($activePage . '?tab=templates');
                break;
            case 'test':
                $tab = 'test';
                $recipient = siteEditorInput('recipient');
                $testRecipient = $recipient;
                if (!filter_var($recipient, FILTER_VALIDATE_EMAIL) || preg_match('/[^\x21-\x7E]|[<>]/', $recipient)) {
                    throw new InvalidArgumentException('Enter a valid test recipient email.');
                }
                $request = siteEditorInput('test_request');
                if (!isset($_SESSION['smtp_test_request']) || !hash_equals($_SESSION['smtp_test_request'], $request)) {
                    throw new InvalidArgumentException('This test request was already used. Submit the current form to send another.');
                }
                unset($_SESSION['smtp_test_request']);
                $company = siteSetting('company_name', 'VIP Digital Hub');
                vipSmtpSend($settings, vipDecryptSmtpPassword($settings['password_ciphertext']), [$recipient],
                    'SMTP test from ' . $company, 'This is a test email from ' . $company . '.',
                    '<p>This is a test email from ' . siteEscape($company) . '.</p>');
                $_SESSION['site_editor_notice'] = 'The SMTP server accepted the test email. Check the recipient inbox to verify delivery.';
                adminRedirect($activePage . '?tab=test');
                break;
            default:
                throw new InvalidArgumentException('Select an available email action.');
        }
    } catch (InvalidArgumentException $error) {
        $siteEditorError = $error->getMessage();
    } catch (VipSmtpException $error) {
        $siteEditorError = $error->getMessage();
    } catch (Throwable $error) {
        $siteEditorError = 'Email settings could not be processed. Check the configuration and access to the protected SMTP key.';
    }
}
if ($ready && !isset($_SESSION['smtp_test_request'])) {
    $_SESSION['smtp_test_request'] = bin2hex(random_bytes(16));
}
require __DIR__ . '/private/layout-header.php';
?>
<div class="cms-page-header">
    <div class="cms-page-header-copy"><h1>Email / SMTP</h1><p>Configure enquiry notifications, test your connection and edit message templates.</p></div>
</div>
<nav class="cms-tabs" aria-label="Email settings">
    <?php foreach ($tabs as $tabKey => $tabLabel): ?>
        <a class="cms-tab" href="<?= $activePage ?>?tab=<?= $tabKey ?>"<?= $tab === $tabKey ? ' aria-current="page"' : '' ?>><?= adminEscape($tabLabel) ?></a>
    <?php endforeach; ?>
</nav>
<?php siteEditorMessages($siteEditorError, $siteEditorNotice); ?>
<?php if ($ready): ?>
<?php if ($tab === 'smtp'): ?>
<section class="panel" id="smtp">
    <div class="panel-heading"><h2>SMTP Settings</h2></div>
    <form method="post" action="<?= $activePage ?>?tab=smtp" class="admin-form" data-track-dirty>
        <?php siteEditorToken(); ?>
        <p>Use your provider’s SMTP settings and an app password if required. Choose TLS for STARTTLS or SSL for encryption on connection. Use None only with a trusted relay that accepts mail without sign-in.</p>
        <div class="form-grid-3">
            <?php foreach (['enabled' => 'Enable email', 'send_admin' => 'Notify administrators', 'send_customer' => 'Acknowledge enquiries'] as $key => $label): ?>
                <label class="checkbox-field"><input type="checkbox" name="<?= $key ?>" value="1"<?= $settings[$key] ? ' checked' : '' ?>><span><?= adminEscape($label) ?></span></label>
            <?php endforeach; ?>
        </div>
        <div class="form-grid-2">
            <?php
            vipAdminSelect('encryption', 'Encryption', ['none' => 'None', 'ssl' => 'SSL', 'tls' => 'TLS (STARTTLS)'], $settings['encryption']);
            foreach ($smtpFields as $name => [$label, $type, $hint]) {
                siteEditorField($name, $label, $settings[$name], $type, in_array($name, ['port', 'website_url'], true), $hint);
            }
            ?>
            <div class="form-field">
                <label for="smtp-password">SMTP password</label>
                <input type="password" id="smtp-password" name="smtp_password" autocomplete="new-password" maxlength="1024"
                    placeholder="<?= $settings['password_ciphertext'] ? '••••••••' : 'Enter password' ?>">
                <p class="form-hint"><?= $settings['password_ciphertext'] ? 'A password is saved. Leave blank to keep it.' : 'Enter the provider password or app password if SMTP sign-in is required.' ?></p>
            </div>
        </div>
        <div class="form-actions"><button class="button button-primary" name="action" value="settings">Save SMTP Settings</button></div>
    </form>
</section>
<?php elseif ($tab === 'test'): ?>
<section class="panel security-card" id="test-email">
    <div class="panel-heading"><h2>Test Email</h2></div>
    <form method="post" action="<?= $activePage ?>?tab=test" class="admin-form">
        <?php siteEditorToken(); ?>
        <input type="hidden" name="test_request" value="<?= adminEscape($_SESSION['smtp_test_request']) ?>">
        <?php siteEditorField('recipient', 'Test recipient', $testRecipient, 'email', true, 'Uses saved SMTP settings. Enter an inbox you control.'); ?>
        <div class="form-actions"><button class="button button-primary" name="action" value="test">Send Test Email</button></div>
    </form>
</section>
<?php elseif ($tab === 'templates'): ?>
<section class="panel" id="templates">
    <div class="panel-heading"><h2>Email Templates</h2></div>
    <div class="admin-form">
        <p class="form-hint">Use plain text and the supported placeholders below. Emails include branding and the enquiry reference. Admin notifications also include submitted information and the admin link.</p>
        <div class="password-requirements">
            <strong>Supported placeholders:</strong>
            <ul>
                <?php foreach (VIP_MAIL_PLACEHOLDERS as $placeholder): ?>
                    <li><code>{{<?= $placeholder ?>}}</code> &mdash; <?= adminEscape(ucwords(str_replace('_', ' ', $placeholder))) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <?php foreach ($templates as $key => $template): ?>
            <form method="post" action="<?= $activePage ?>?tab=templates" data-track-dirty>
                <?php siteEditorToken(); ?>
                <input type="hidden" name="template_key" value="<?= $key ?>">
                <fieldset class="field-group">
                    <legend><?= $templateLabels[$key] ?></legend>
                    <div class="admin-form">
                        <?php siteEditorField('subject_' . $key, 'Subject', $template['subject'], 'text', true, '', true); ?>
                        <?php siteEditorField('body_' . $key, 'Message', $template['body'], 'textarea', true, '', true); ?>
                        <div class="form-actions"><button class="button button-primary" name="action" value="template">Save Template</button></div>
                    </div>
                </fieldset>
            </form>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>
<?php endif; ?>
<?php require __DIR__ . '/private/layout-footer.php'; ?>
