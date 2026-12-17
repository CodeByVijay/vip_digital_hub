<?php

require __DIR__ . '/private/bootstrap.php';
$admin = adminRequireUser();
$pageTitle = 'My Profile';
$activePage = 'profile.php';
$error = '';
$saved = !empty($_SESSION['profile_saved']);
unset($_SESSION['profile_saved']);

$name = $admin['username'];
$email = $admin['email'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = is_string($_POST['username'] ?? null) ? trim($_POST['username']) : '';

    if (!adminCsrfValid()) {
        http_response_code(403);
        $error = 'Your form expired. Please try again.';
    } elseif ($name === '' || mb_strlen($name, 'UTF-8') > 64 || preg_match('/[\x00-\x1F\x7F]/', $name)) {
        $error = 'Enter a valid name between 1 and 64 characters.';
    } else {
        try {
            $db = adminDb();
            $dup = $db->prepare('SELECT id FROM admin_users WHERE username = ? AND id <> ?');
            $dup->execute([$name, $admin['id']]);
            if ($dup->fetchColumn()) {
                $error = 'That name is already in use by another administrator.';
            } else {
                $update = $db->prepare('UPDATE admin_users SET username = ? WHERE id = ?');
                $update->execute([$name, $admin['id']]);
                $_SESSION['admin_username'] = $name;
                $_SESSION['profile_saved'] = true;
                adminRedirect('profile.php');
            }
        } catch (Throwable $exception) {
            error_log('VIP admin profile update error: ' . $exception->getCode());
            http_response_code(503);
            $error = 'Your profile could not be updated. Please try again.';
        }
    }
}

require __DIR__ . '/private/layout-header.php';
?>
<div class="cms-page-header">
    <div class="cms-page-header-copy">
        <h1>My Profile</h1>
        <p>View your administrator account details and update your display name.</p>
    </div>
    <div class="cms-page-header-actions">
        <a class="button button-sm" href="change-password.php">
            <i data-lucide="key-round" aria-hidden="true"></i>
            <span>Change Password</span>
        </a>
    </div>
</div>

<section class="panel security-card" aria-label="Profile details">
    <div class="panel-heading">
        <div>
            <h2>Account Details</h2>
            <p class="form-hint">Signed in as <strong><?= adminEscape($admin['username']) ?></strong></p>
        </div>
        <span class="kpi-icon"><i data-lucide="user" aria-hidden="true"></i></span>
    </div>

    <?php if ($error !== ''): ?>
        <p class="alert alert-error" role="alert"><?= adminEscape($error) ?></p>
    <?php elseif ($saved): ?>
        <p class="alert alert-success" role="status">Your profile name has been updated.</p>
    <?php endif; ?>

    <form method="post" class="admin-form" data-track-dirty>
        <input type="hidden" name="csrf" value="<?= adminEscape($_SESSION['csrf']) ?>">
        <div class="form-field">
            <label for="profile-username">Name<span class="required-mark" aria-hidden="true">*</span></label>
            <input id="profile-username" name="username" type="text" maxlength="64" value="<?= adminEscape($name) ?>" required>
            <p class="form-hint">Displayed in the admin header, sidebar, and dashboard greeting.</p>
        </div>
        <div class="form-field">
            <label for="profile-email">Email</label>
            <input id="profile-email" type="email" value="<?= adminEscape($email) ?>" readonly disabled>
            <p class="form-hint">Your account email address is read-only.</p>
        </div>
        <div class="form-actions">
            <button class="button button-primary" type="submit">Save Profile</button>
            <a class="button" href="dashboard.php">Cancel</a>
        </div>
    </form>
</section>
<?php require __DIR__ . '/private/layout-footer.php'; ?>
