<?php

require __DIR__ . '/private/bootstrap.php';
$admin = adminRequireUser();
$pageTitle = 'Change Password';
$activePage = 'change-password.php';
$error = '';
$changed = !empty($_SESSION['password_changed']);
unset($_SESSION['password_changed']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $current = is_string($_POST['current_password'] ?? null) ? $_POST['current_password'] : '';
    $password = is_string($_POST['new_password'] ?? null) ? $_POST['new_password'] : '';
    $confirmation = is_string($_POST['confirm_password'] ?? null) ? $_POST['confirm_password'] : '';

    if (!adminCsrfValid()) {
        http_response_code(403);
        $error = 'Your form expired. Please try again.';
    } elseif (strlen($current) > 72 || strpos($current, "\0") !== false || !password_verify($current, $admin['password_hash'])) {
        $error = 'The current password is incorrect.';
    } elseif ($password !== $confirmation) {
        $error = 'The new passwords do not match.';
    } else {
        $error = adminPasswordError($password) ?? '';
        if ($error === '') {
            try {
                if (!session_regenerate_id(true)) {
                    throw new RuntimeException('Could not regenerate the admin session.');
                }
                $update = adminDb()->prepare(
                    'UPDATE admin_users SET password_hash = ?, session_version = session_version + 1
                     WHERE id = ? AND session_version = ?'
                );
                $update->execute([password_hash($password, PASSWORD_DEFAULT), $admin['id'], $admin['session_version']]);
                if ($update->rowCount() !== 1) {
                    $_SESSION = [];
                    adminRedirect('login.php');
                }

                $_SESSION['session_version']++;
                $_SESSION['csrf'] = bin2hex(random_bytes(32));
                $_SESSION['password_changed'] = true;
                adminRedirect('change-password.php');
            } catch (Throwable $exception) {
                error_log('VIP admin password update error: ' . $exception->getCode());
                http_response_code(503);
                $error = 'The password could not be changed. Please try again.';
            }
        }
    }
}

require __DIR__ . '/private/layout-header.php';
?>
<div class="cms-page-header">
    <div class="cms-page-header-copy">
        <h1>Change Password</h1>
        <p>Update the password for your administrator account.</p>
    </div>
</div>

<section class="panel security-card" aria-label="Password settings">
    <div class="panel-heading">
        <div>
            <h2>Account Security</h2>
            <p class="form-hint">Signed in as <strong><?= adminEscape($admin['username']) ?></strong></p>
        </div>
        <span class="kpi-icon"><i data-lucide="shield-check" aria-hidden="true"></i></span>
    </div>

    <?php if ($error): ?>
        <p class="alert alert-error" role="alert"><?= adminEscape($error) ?></p>
    <?php elseif ($changed): ?>
        <p class="alert alert-success" role="status">Password updated. Other sessions have been signed out.</p>
    <?php endif; ?>

    <form method="post" class="admin-form" data-track-dirty>
        <input type="hidden" name="csrf" value="<?= adminEscape($_SESSION['csrf']) ?>">
        <div class="form-field">
            <label for="current-password">Current password<span class="required-mark" aria-hidden="true">*</span></label>
            <div class="password-input-wrap">
                <input id="current-password" name="current_password" type="password" autocomplete="current-password" required>
                <button type="button" class="password-toggle" data-toggle-password="#current-password" aria-label="Show current password" aria-pressed="false">
                    <i data-lucide="eye" aria-hidden="true"></i>
                </button>
            </div>
        </div>
        <div class="form-field">
            <label for="new-password">New password<span class="required-mark" aria-hidden="true">*</span></label>
            <div class="password-input-wrap">
                <input id="new-password" name="new_password" type="password" autocomplete="new-password" minlength="8" pattern=".{8,}" title="Use at least 8 characters" aria-describedby="password-hint" required>
                <button type="button" class="password-toggle" data-toggle-password="#new-password" aria-label="Show new password" aria-pressed="false">
                    <i data-lucide="eye" aria-hidden="true"></i>
                </button>
            </div>
        </div>
        <div class="form-field">
            <label for="confirm-password">Confirm new password<span class="required-mark" aria-hidden="true">*</span></label>
            <div class="password-input-wrap">
                <input id="confirm-password" name="confirm_password" type="password" autocomplete="new-password" minlength="8" pattern=".{8,}" title="Use at least 8 characters" required>
                <button type="button" class="password-toggle" data-toggle-password="#confirm-password" aria-label="Show confirm password" aria-pressed="false">
                    <i data-lucide="eye" aria-hidden="true"></i>
                </button>
            </div>
        </div>
        <div id="password-hint" class="password-requirements">
            <strong>Password requirements:</strong>
            <ul>
                <li>At least 8 characters long (maximum 72 bytes).</li>
                <li>Avoid reusing your current password or common phrases.</li>
                <li>Updating your password automatically signs out all other active sessions.</li>
            </ul>
        </div>
        <div class="form-actions">
            <button class="button button-primary" type="submit">Update Password</button>
            <a class="button" href="dashboard.php">Cancel</a>
        </div>
    </form>
</section>
<?php require __DIR__ . '/private/layout-footer.php'; ?>
