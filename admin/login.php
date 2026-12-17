<?php

require __DIR__ . '/private/bootstrap.php';

if (isset($_SESSION['admin_id'])) {
    adminRequireUser();
    adminRedirect('dashboard.php');
}

$identity = '';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identity = is_string($_POST['identity'] ?? null) ? trim($_POST['identity']) : '';
    $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';

    if (!adminCsrfValid()) {
        http_response_code(403);
        $error = 'Your sign-in form expired. Please try again.';
    } elseif ($identity === '' || $password === '') {
        $error = 'Enter your username or email and password.';
    } else {
        try {
            $db = adminDb();
            $ip = inet_pton($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0') ?: inet_pton('0.0.0.0');
            if (!adminLoginAllowed($db, $ip)) {
                http_response_code(429);
                $error = 'Too many sign-in attempts. Please try again in up to 15 minutes.';
            } else {
                $admin = false;
                if (strlen($identity) <= 254) {
                    $column = strpos($identity, '@') !== false ? 'email' : 'username';
                    $query = $db->prepare("SELECT id, password_hash, session_version FROM admin_users WHERE $column = ?");
                    $query->execute([$identity]);
                    $admin = $query->fetch();
                }

                // Use a dummy hash so unknown usernames still incur the password verification cost.
                $hash = $admin['password_hash'] ?? '$2y$12$fhYDFSimlHPSDT3cKyUmx.E95y/FCEMRfRdUEMK5UszDHY4EQZmwq';
                $verified = adminPasswordError($password) === null && password_verify($password, $hash);
                if ($admin && $verified) {
                    if (!session_regenerate_id(true)) {
                        throw new RuntimeException('Could not regenerate the admin session.');
                    }
                    $_SESSION = [
                        'admin_id' => (int) $admin['id'],
                        'session_version' => (int) $admin['session_version'],
                        'last_activity' => time(),
                        'csrf' => bin2hex(random_bytes(32)),
                    ];
                    adminRedirect('dashboard.php');
                }
                $error = 'The username, email or password is incorrect.';
            }
        } catch (Throwable $exception) {
            error_log('VIP admin sign-in error: ' . $exception->getCode());
            http_response_code(503);
            $error = 'Sign-in is temporarily unavailable. Please try again later.';
        }
    }
}

$notice = !empty($_SESSION['expired']) ? 'Your session expired. Please sign in again.' : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Sign In — VIP Digital Hub</title>
  <meta name="robots" content="noindex, nofollow">
  <link rel="icon" type="image/jpeg" href="<?php echo adminAssetUrl('assets/images/logos/company-logo.jpg'); ?>">
  <link rel="stylesheet" href="<?php echo adminAssetUrl('assets/css/fonts.css'); ?>">
  <link rel="stylesheet" href="<?php echo adminAssetUrl('assets/css/tailwind.min.css'); ?>">
  <link rel="stylesheet" href="<?php echo adminAssetUrl('assets/css/admin-login.css'); ?>">
</head>
<body class="min-h-screen flex items-center justify-center p-3 sm:p-6 lg:p-10">

  <main class="w-full max-w-6xl bg-white rounded-3xl shadow-lg border border-gray-200 overflow-hidden grid grid-cols-1 lg:grid-cols-12 admin-enter">

    <!-- Left Branded Panel (Desktop Split-Screen / Compact Mobile Header) -->
    <section class="lg:col-span-6 admin-brand-panel text-white p-6 sm:p-8 lg:p-12 flex flex-col justify-between relative overflow-hidden">
      <div class="flex flex-wrap items-center justify-between gap-2 relative z-10">
        <a href="../index.php" class="inline-flex items-center gap-3 group">
          <img src="<?php echo adminAssetUrl('assets/images/logos/company-logo.jpg'); ?>" alt="VIP Digital Hub Logo" width="56" height="56" class="w-12 h-12 sm:w-14 sm:h-14 rounded-full object-cover bg-white border-2 border-brand-orange shrink-0">
          <span class="font-display font-bold text-lg sm:text-xl tracking-tight text-white">VipDigital<span class="text-brand-gradient">Hub</span></span>
        </a>
        <span class="font-mono text-xs uppercase tracking-widest text-brand-orange px-3 py-1 rounded-full border border-brand-orange/40 bg-black/40">Admin</span>
      </div>

      <div class="my-6 lg:my-10 space-y-4 relative z-10">
        <p class="font-mono text-xs uppercase tracking-widest text-brand-orange">Management Portal</p>
        <h1 class="font-display text-2xl sm:text-3xl lg:text-4xl font-bold leading-tight">
          Manage Your Digital <span class="text-brand-gradient">Workspace.</span>
        </h1>
        <p class="hidden sm:block text-sm text-gray-300 leading-relaxed max-w-md">
          Sign in to access services, portfolio showcases, insights, enquiries, and website settings for VIP Digital Hub.
        </p>
      </div>

      <!-- Subtle Animated Geometric SVG (Desktop) -->
      <div class="hidden lg:flex items-center justify-between pt-4 border-t border-gray-800 relative z-10">
        <div class="text-xs text-gray-400">
          <p class="font-display font-semibold text-white">VIP Digital Hub</p>
          <p>Bhopal, India &middot; Global Agency</p>
        </div>
        <svg viewBox="0 0 120 120" class="w-24 h-24 shrink-0" aria-hidden="true">
          <circle cx="60" cy="60" r="48" fill="none" stroke="rgba(249,118,12,0.28)" stroke-width="1.5" stroke-dasharray="6 6" class="admin-orbit"/>
          <circle cx="60" cy="60" r="32" fill="none" stroke="rgba(228,17,12,0.45)" stroke-width="1.5" class="admin-pulse"/>
          <circle cx="60" cy="60" r="6" fill="#F9760C"/>
        </svg>
      </div>
    </section>

    <!-- Right Login Form Panel -->
    <section class="lg:col-span-6 p-6 sm:p-10 lg:p-14 flex flex-col justify-center bg-white">
      <div class="w-full max-w-md mx-auto space-y-6">
        <div class="space-y-2">
          <h2 class="font-display text-2xl sm:text-3xl font-bold text-brand-black">Welcome Back</h2>
          <p class="text-sm text-gray-600">Enter your credentials to sign in to the admin panel.</p>
        </div>

        <!-- Validation / Status Message -->
        <?php if ($error !== '' || $notice !== ''): ?>
          <div id="login-alert" class="p-3.5 rounded-xl border text-sm leading-relaxed <?php echo $error ? 'bg-red-50 border-red-200 text-red-700' : 'bg-gray-50 border-gray-200 text-gray-700'; ?>" role="alert"><?php echo adminEscape($error ?: $notice); ?></div>
        <?php endif; ?>

        <form id="admin-login-form" class="space-y-5" method="post">
          <input type="hidden" name="csrf" value="<?php echo adminEscape($_SESSION['csrf']); ?>">
          <div>
            <label for="login-identity" class="block text-xs font-semibold uppercase tracking-wider text-gray-600 mb-1.5">Username or Email</label>
            <input id="login-identity" name="identity" type="text" autocomplete="username" maxlength="254" value="<?php echo adminEscape(mb_strcut($identity, 0, 254, 'UTF-8')); ?>" required placeholder="admin@vipdigitalhub.com" class="admin-input">
          </div>

          <div>
            <label for="login-password" class="block text-xs font-semibold uppercase tracking-wider text-gray-600 mb-1.5">Password</label>
            <div class="relative">
              <input id="login-password" name="password" type="password" autocomplete="current-password" minlength="8" pattern=".{8,}" title="Use at least 8 characters" required placeholder="Enter your password" class="admin-input pr-12">
              <button type="button" id="toggle-password" class="absolute right-2 top-1/2 transform -translate-y-1/2 w-9 h-9 rounded-lg flex items-center justify-center text-gray-500 hover:text-brand-black focus:outline-none" aria-label="Show password" aria-pressed="false">
                <i data-lucide="eye" id="eye-icon" class="w-4 h-4"></i>
              </button>
            </div>
          </div>

          <button type="submit" class="admin-btn-primary">
            <span>Sign In</span>
            <i data-lucide="arrow-right" class="w-4 h-4"></i>
          </button>
        </form>

        <div class="pt-4 border-t border-gray-200 flex items-center justify-between text-xs text-gray-500">
          <a href="../index.php" class="inline-flex items-center gap-1.5 font-display font-semibold text-brand-black hover:text-brand-orange transition-colors">
            <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
            <span>Back to Website</span>
          </a>
        </div>
      </div>
    </section>

  </main>

  <script src="<?php echo adminAssetUrl('assets/js/vendor/jquery.min.js'); ?>" defer></script>
  <script src="<?php echo adminAssetUrl('assets/js/vendor/lucide.min.js'); ?>" defer></script>
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      if (window.lucide && typeof window.lucide.createIcons === 'function') {
        window.lucide.createIcons();
      }

      var $password = jQuery('#login-password');
      var $toggle = jQuery('#toggle-password');

      $toggle.on('click', function () {
        var isPwd = $password.attr('type') === 'password';
        $password.attr('type', isPwd ? 'text' : 'password');
        $toggle.attr('aria-pressed', String(isPwd)).attr('aria-label', isPwd ? 'Hide password' : 'Show password');
        jQuery('#eye-icon').attr('data-lucide', isPwd ? 'eye-off' : 'eye');
        if (window.lucide) window.lucide.createIcons();
      });
    });
  </script>
</body>
</html>
