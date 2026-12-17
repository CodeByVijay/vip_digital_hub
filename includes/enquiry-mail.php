<?php

require_once __DIR__ . '/enquiries.php';
require_once __DIR__ . '/smtp.php';

function vipMailSettings(PDO $db): array
{
    $row = $db->query('SELECT settings, password_ciphertext FROM vip_email_settings WHERE id = 1')->fetch();
    $defaults = [
        'enabled' => false, 'send_admin' => false, 'send_customer' => false,
        'host' => '', 'port' => '587', 'encryption' => 'tls', 'username' => '',
        'sender_name' => siteSetting('company_name', 'VIP Digital Hub'), 'sender_email' => siteSetting('email'),
        'reply_to' => '', 'recipients' => '', 'website_url' => 'https://vipdigitalhub.com/',
        'password_ciphertext' => $row['password_ciphertext'] ?? null,
    ];
    return array_intersect_key(json_decode($row['settings'] ?? '{}', true) ?: [], array_diff_key($defaults, ['password_ciphertext' => true])) + $defaults;
}

function vipMailTemplates(PDO $db): array
{
    $templates = [
        'contact' => ['subject' => 'We received your message | {{enquiry_reference}}',
            'body' => "Hello {{customer_name}},\n\nThank you for contacting {{company_name}}. We received your message and will review the details you shared."],
        'consultation' => ['subject' => 'We received your consultation request | {{enquiry_reference}}',
            'body' => "Hello {{customer_name}},\n\nThank you for requesting a consultation with {{company_name}}. We received your request and will use the information you provided to prepare for the conversation."],
        'project' => ['subject' => 'We received your project brief | {{enquiry_reference}}',
            'body' => "Hello {{customer_name}},\n\nThank you for sharing your project brief with {{company_name}}. We received your requirements and will review your brief."],
        'admin' => ['subject' => 'New {{enquiry_type}} | {{enquiry_reference}}',
            'body' => "A new enquiry has been received from {{customer_name}}. Review the submission below."],
    ];
    foreach ($db->query('SELECT template_key, subject, body FROM vip_email_templates') as $row) {
        if (isset($templates[$row['template_key']])) {
            $templates[$row['template_key']] = ['subject' => $row['subject'], 'body' => $row['body']];
        }
    }
    return $templates;
}

const VIP_MAIL_PLACEHOLDERS = [
    'customer_name', 'enquiry_reference', 'enquiry_type', 'company_name', 'company_email', 'company_phone', 'website_url',
];

function vipMailRender(array $settings, array $template, array $row, string $audience): array
{
    $website = rtrim($settings['website_url'], '/') . '/';
    $company = siteSetting('company_name', 'VIP Digital Hub');
    $email = siteSetting('email');
    $phone = siteSetting('phone');
    $values = array_combine(array_map(function ($name) {
        return '{{' . $name . '}}';
    }, VIP_MAIL_PLACEHOLDERS), [$row['full_name'], $row['reference'], VIP_ENQUIRY_TYPES[$row['type']], $company, $email, $phone, $website]);
    $subject = strtr($template['subject'], $values);
    $body = strtr($template['body'], $values);
    $details = ['Enquiry reference' => $row['reference'], 'Enquiry type' => VIP_ENQUIRY_TYPES[$row['type']]];
    $link = $website;
    $linkLabel = 'Visit our website';
    if ($audience === 'admin') {
        $details += ['Customer' => $row['full_name'], 'Email' => $row['email'], 'Phone' => $row['phone'],
            'Submitted' => $row['created_at']] + vipEnquiryDetails($row);
        $link .= 'admin/enquiry.php?id=' . (int) $row['id'];
        $linkLabel = 'View enquiry in admin';
    }

    $logo = siteImage(siteSetting('logo', 'assets/images/logos/company-logo.jpg'));
    $logoHtml = $logo === '' ? '' : '<img width="48" height="48" alt="" style="display:block;margin-bottom:8px" src="'
        . siteEscape($website . ltrim($logo, '/')) . '">';
    $detailsHtml = '';
    $detailsText = '';
    foreach ($details as $label => $value) {
        $detailsHtml .= '<p style="margin:0 0 8px"><strong>' . siteEscape($label) . ':</strong> '
            . nl2br(siteEscape($value)) . '</p>';
        $detailsText .= $label . ': ' . $value . "\r\n";
    }
    $contact = implode(' | ', array_filter([$company, $email, $phone]));
    $plain = $body . "\r\n\r\n" . $detailsText . "\r\n" . $linkLabel . ': ' . $link . "\r\n\r\n" . $contact;
    $html = '<!doctype html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width">'
        . '</head><body style="margin:0;background:#f6f6f6;font-family:Arial,sans-serif;color:#242424">'
        . '<table role="presentation" width="100%" cellspacing="0" cellpadding="12"><tr><td align="center">'
        . '<table role="presentation" width="100%" cellspacing="0" cellpadding="20" style="max-width:600px;background:#fff;text-align:left">'
        . '<tr><td style="border-top:4px solid #ed6901">' . $logoHtml . '<strong>' . siteEscape($company) . '</strong></td></tr>'
        . '<tr><td style="font-size:16px;line-height:1.5;overflow-wrap:anywhere">' . nl2br(siteEscape($body))
        . '<div style="margin:20px 0">' . $detailsHtml . '</div><a style="color:#a34300" href="' . siteEscape($link) . '">'
        . siteEscape($linkLabel) . '</a></td></tr><tr><td style="font-size:13px;color:#555;background:#fafafa">'
        . siteEscape($contact) . '</td></tr></table></td></tr></table></body></html>';
    return [$subject, $plain, $html];
}

function vipNotifyEnquiry(PDO $db, int $id, string $audience, bool $retry = false): void
{
    $settings = vipMailSettings($db);
    if (!$settings['enabled'] || !$settings['send_' . $audience]) {
        if (!$retry) {
            $db->prepare("INSERT IGNORE INTO vip_enquiry_delivery (enquiry_id, audience, status, error_message)
                VALUES (?, ?, 'not_attempted', 'This notification was disabled.')")->execute([$id, $audience]);
        }
        return;
    }

    if ($retry) {
        $claim = $db->prepare("UPDATE vip_enquiry_delivery SET status = 'sending', updated_at = NOW(), retryable = 0, error_message = ''
            WHERE enquiry_id = ? AND audience = ? AND status = 'failed' AND retryable = 1");
    } else {
        $claim = $db->prepare("INSERT IGNORE INTO vip_enquiry_delivery (enquiry_id, audience, status) VALUES (?, ?, 'sending')");
    }
    $claim->execute([$id, $audience]);
    if (!$claim->rowCount()) {
        return;
    }

    $status = 'sent';
    $message = '';
    $retryable = 0;
    try {
        $query = $db->prepare('SELECT * FROM vip_enquiries WHERE id = ?');
        $query->execute([$id]);
        $row = $query->fetch();
        $templates = vipMailTemplates($db);
        $template = $templates[$audience === 'admin' ? 'admin' : $row['type']];
        [$subject, $plain, $html] = vipMailRender($settings, $template, $row, $audience);
        $recipients = $audience === 'admin' ? vipMailRecipients($settings['recipients']) : [$row['email']];
        vipSmtpSend($settings, vipDecryptSmtpPassword($settings['password_ciphertext']), $recipients, $subject, $plain, $html);
    } catch (Throwable $error) {
        $status = 'failed';
        $retryable = (int) !($error instanceof VipSmtpException && $error->getCode() === 1);
        $message = $error instanceof VipSmtpException ? $error->getMessage() : 'Could not prepare the email. Check the saved configuration and password.';
    }
    $db->prepare('UPDATE vip_enquiry_delivery SET status = ?, updated_at = NOW(), error_message = ?, retryable = ?
        WHERE enquiry_id = ? AND audience = ?')->execute([$status, $message, $retryable, $id, $audience]);
}

function vipMailRecipients(string $input): array
{
    return array_values(array_unique(preg_split('/[\s,;]+/', trim($input), -1, PREG_SPLIT_NO_EMPTY)));
}
