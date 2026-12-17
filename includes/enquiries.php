<?php

require_once __DIR__ . '/site-data.php';

const VIP_ENQUIRY_TYPES = ['contact' => 'Contact Enquiry', 'consultation' => 'Free Consultation', 'project' => 'Project Request'];
const VIP_ENQUIRY_STATUSES = ['new' => 'New', 'in_progress' => 'In Progress', 'completed' => 'Completed', 'closed' => 'Closed'];
const VIP_ENQUIRY_FIELDS = [
    'source' => 'Submission form', 'country_code' => 'Country code', 'phone' => 'Phone as entered', 'business_name' => 'Business name',
    'website_url' => 'Website', 'service' => 'Interested service', 'services' => 'Requested services',
    'industry' => 'Industry', 'target_country' => 'Target country', 'currency' => 'Currency',
    'budget_range' => 'Budget range', 'requirements' => 'Requirements', 'message' => 'Message',
];

function vipEnquiryDetails(array $row): array
{
    $result = [];
    foreach (json_decode($row['details'], true) as $key => $value) {
        if (isset(VIP_ENQUIRY_FIELDS[$key]) && $value !== '' && $value !== []) {
            $result[VIP_ENQUIRY_FIELDS[$key]] = is_array($value) ? implode(', ', $value) : $value;
        }
    }
    return $result;
}

function vipEnquiryRequirement(array $row): string
{
    $details = vipEnquiryDetails($row);
    return $details['Interested service'] ?? $details['Requested services'] ?? $details['Requirements'] ?? $details['Message'] ?? '';
}

function vipOptionValues(string $options): array
{
    $values = [];
    foreach (preg_split('/\R/u', $options) ?: [] as $line) {
        $parts = explode('|', $line, 2);
        if (isset($parts[1]) && trim($parts[1]) !== '') {
            $values[] = trim($parts[0]);
        }
    }
    return $values;
}

function vipEnquiryRateAllowed(PDO $db): bool
{
    $now = time();
    if (random_int(1, 100) === 1) {
        $db->prepare('DELETE FROM vip_enquiry_limits WHERE expires_at <= ?')->execute([$now]);
    }
    $ip = hash('sha256', $_SERVER['REMOTE_ADDR'] ?? '');
    $db->beginTransaction();
    try {
        $db->prepare('INSERT INTO vip_enquiry_limits VALUES (?, 1, ?)
            ON DUPLICATE KEY UPDATE attempts = IF(expires_at <= ?, 1, LEAST(attempts + 1, 16)),
            expires_at = IF(expires_at <= ?, ?, expires_at)')
            ->execute([$ip, $now + 900, $now, $now, $now + 900]);
        $read = $db->prepare('SELECT attempts FROM vip_enquiry_limits WHERE ip_hash = ?');
        $read->execute([$ip]);
        $allowed = (int) $read->fetchColumn() <= 15;
        $db->commit();
        return $allowed;
    } catch (Throwable $error) {
        $db->rollBack();
        throw $error;
    }
}

function vipEnquiryForm(string $source, array $copy): array
{
    require_once __DIR__ . '/enquiry-options.php';
    $type = $source === 'audit' ? 'consultation' : $source;
    $options = vipEnquiryOptions($type, $copy);
    $route = ['contact' => 'contact#enquiry-form', 'consultation' => 'consultation#enquiry-form',
        'project' => 'start-project#enquiry-form', 'audit' => './#enquiry-form'][$source];

    header('Cache-Control: no-store');
    $path = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/') . '/';
    $secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (int) ($_SERVER['SERVER_PORT'] ?? 0) === 443;
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    session_name('VIPENQUIRY');
    if (PHP_VERSION_ID >= 70300) {
        session_set_cookie_params(['path' => $path, 'secure' => $secure, 'httponly' => true, 'samesite' => 'Lax']);
    } else {
        session_set_cookie_params(0, $path . '; SameSite=Lax', '', $secure, true);
    }
    session_start();
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    $form = ['csrf' => $_SESSION['csrf'], 'submission' => bin2hex(random_bytes(16)),
        'values' => [], 'errors' => [], 'notice' => $_SESSION['receipt'][$source] ?? '', 'options' => $options];
    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        $form['conversion'] = $_SESSION['conversion'][$source] ?? null;
        unset($_SESSION['receipt'][$source], $_SESSION['conversion'][$source]);
    }
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        session_write_close();
        return $form;
    }

    $required = ['full_name', 'email', 'phone', 'country_code'];
    $lengths = ['full_name' => 120, 'email' => 254, 'phone' => 40, 'country_code' => 12];
    if ($type === 'contact') {
        $required[] = 'message';
        $lengths['message'] = 5000;
    } elseif ($type === 'consultation') {
        $required = array_merge($required, ['business_name', 'service']);
        $lengths += ['business_name' => 160, 'website_url' => 500, 'service' => 255, 'requirements' => 5000];
    } else {
        $required = array_merge($required, ['industry', 'target_country', 'currency', 'budget_range']);
        $lengths += ['industry' => 255, 'target_country' => 255, 'currency' => 60, 'budget_range' => 255, 'requirements' => 5000];
    }

    foreach ($lengths as $key => $limit) {
        $raw = $_POST[$key] ?? '';
        $value = is_string($raw) ? trim($raw) : '';
        $form['values'][$key] = mb_substr($value, 0, $limit + 1, 'UTF-8');
        if (!is_string($raw) || !mb_check_encoding($value, 'UTF-8') || mb_strlen($value, 'UTF-8') > $limit
            || preg_match('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/', $value)
            || (!in_array($key, ['message', 'requirements'], true) && preg_match('/[\r\n\t]/', $value))) {
            $form['errors'][$key] = 'Use valid text up to ' . $limit . ' characters.';
        } elseif ($value === '' && in_array($key, $required, true)) {
            $form['errors'][$key] = 'This field is required.';
        }
    }
    $values = &$form['values'];
    $errors = &$form['errors'];
    if (!isset($errors['email']) && !filter_var($values['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Enter a valid email address.';
    }
    if (!empty($values['website_url']) && (!preg_match('~^https?://~i', $values['website_url'])
        || !filter_var($values['website_url'], FILTER_VALIDATE_URL))) {
        $errors['website_url'] = 'Enter a valid website URL starting with https:// or http://.';
    }
    $dial = explode('-', $values['country_code'], 2)[0];
    $phone = $values['phone'];
    $localDigits = preg_replace('/\D/', '', $phone);
    if ($dial === '+91' && strpos($phone, '+') !== 0 && preg_match('/^0[0-9]{10}$/D', $localDigits)) {
        $localDigits = substr($localDigits, 1);
    }
    $digits = strpos($phone, '+') === 0 ? $localDigits : ltrim($dial, '+') . $localDigits;
    $countryLengthInvalid = (strpos($digits, '91') === 0 && strlen($digits) !== 12)
        || (strpos($digits, '1') === 0 && strlen($digits) !== 11);
    if (!isset($errors['phone']) && (!preg_match('/^\+?[0-9(). -]+$/D', $phone)
        || strlen($localDigits) < 7 || $countryLengthInvalid || !preg_match('/^[1-9][0-9]{6,14}$/D', $digits))) {
        $errors['phone'] = 'Enter a valid phone number for your country, or enter the full number starting with +.';
    }
    $choices = $options['selects'];
    if ($type === 'project') {
        $choices['budget_range'] = $options['budgets'][$values['currency']] ?? $options['budgets']['INR'];
        $services = $_POST['services'] ?? [];
        $allowedServices = array_map('strval', array_keys($options['services']));
        $selected = is_array($services) ? array_values(array_intersect($allowedServices, array_filter($services, 'is_string'))) : [];
        if (!is_array($services) || count($services) !== count($selected)) {
            $errors['services'] = 'Select services from the available options.';
        } elseif ($options['services'] && count($selected) === 0) {
            $errors['services'] = 'Please select at least one service.';
        }
        $values['services'] = $selected;
    }
    foreach ($choices as $key => $list) {
        if ($values[$key] !== '' && !in_array($values[$key], vipOptionValues($list), true)) {
            $errors[$key] = 'Choose one of the available options.';
        }
    }

    $csrf = $_POST['csrf'] ?? null;
    $submission = $_POST['submission'] ?? null;
    if (!is_string($csrf) || !hash_equals($form['csrf'], $csrf)
        || !is_string($submission) || !preg_match('/^[a-f0-9]{32}$/D', $submission)) {
        http_response_code(403);
        $errors['form'] = 'Your form expired. Review your entries and submit again.';
        session_write_close();
        return $form;
    }
    $form['submission'] = $submission;
    if (($_POST['company_fax'] ?? '') !== '') {
        http_response_code(422);
        $errors['form'] = 'The form could not be submitted. Please try again.';
        session_write_close();
        return $form;
    }

    try {
        $db = adminDb();
        $key = hash('sha256', $form['csrf'] . $source . $submission);
        $lookup = $db->prepare('SELECT reference FROM vip_enquiries WHERE submission_key = ?');
        $lookup->execute([$key]);
        $reference = $lookup->fetchColumn();
        $enquiryId = 0;
        if (!$reference) {
            if (!vipEnquiryRateAllowed($db)) {
                http_response_code(429);
                $errors['form'] = 'Too many submission attempts. Wait a few minutes and try again.';
            } elseif ($errors) {
                http_response_code(422);
            } else {
                $details = array_diff_key($values, array_flip(['full_name', 'email']));
                $details['source'] = ['contact' => 'Contact Us', 'consultation' => 'Free Consultation',
                    'audit' => 'Homepage Growth Audit', 'project' => 'Start a Project'][$source];
                if ($type === 'project') {
                    $details['services'] = array_map(function ($service) use ($options) {
                        return $options['services'][$service];
                    }, $values['services']);
                }
                $reference = 'VIP-' . strtoupper(bin2hex(random_bytes(6)));
                $insert = $db->prepare('INSERT INTO vip_enquiries
                    (reference, submission_key, type, full_name, email, phone, phone_digits, details)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
                $insert->execute([$reference, $key, $type, $values['full_name'], $values['email'],
                    '+' . $digits, $digits, json_encode($details, JSON_UNESCAPED_UNICODE)]);
                $enquiryId = (int) $db->lastInsertId();
            }
        }
    } catch (Throwable $error) {
        http_response_code(503);
        $errors['form'] = 'We could not save your enquiry right now. Please try again.';
        session_write_close();
        return $form;
    }

    if ($reference) {
        $_SESSION['receipt'][$source] = 'We received your enquiry. Your reference is ' . $reference . '.';
        if ($enquiryId) {
            $_SESSION['conversion'][$source] = ['source' => $source, 'once' => $submission];
        }
        session_write_close();
        if ($enquiryId) {
            require_once __DIR__ . '/enquiry-mail.php';
            foreach (['admin', 'customer'] as $audience) {
                try {
                    vipNotifyEnquiry($db, $enquiryId, $audience);
                } catch (Throwable $error) {
                    error_log('VIP enquiry notification state could not be recorded.');
                }
            }
        }
        header('Location: ' . $route, true, 303);
        exit;
    }
    session_write_close();
    return $form;
}

function vipFormValue(array $form, string $field): string
{
    return siteEscape($form['values'][$field] ?? '');
}

function vipFormError(array $form, string $field): void
{
    $message = $form['errors'][$field] ?? '';
    echo '<p id="enquiry-error-' . siteEscape($field) . '" data-error-for="' . siteEscape($field) . '" aria-live="polite" class="text-xs text-red-600 mt-1'
        . ($message === '' ? ' hidden' : '') . '">' . siteEscape($message) . '</p>';
}

function vipFormMarkup(array $form): void
{
    foreach (['csrf', 'submission'] as $field) {
        echo '<input type="hidden" name="' . $field . '" value="' . siteEscape($form[$field]) . '">';
    }
    echo '<div hidden><label>Leave empty <input name="company_fax" tabindex="-1" autocomplete="off"></label></div>';
    if ($form['notice']) {
        echo '<p role="status" class="p-4 rounded-xl border text-sm">' . siteEscape($form['notice']) . '</p>';
    } elseif ($form['errors']) {
        echo '<p role="alert" class="p-4 rounded-xl border text-sm text-red-600">'
            . siteEscape($form['errors']['form'] ?? 'Review the highlighted fields and submit again.') . '</p>';
    }
}
