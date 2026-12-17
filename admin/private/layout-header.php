<?php
if (!isset($admin, $pageTitle, $activePage)) {
    http_response_code(404);
    exit;
}

$menuSections = [
    'Overview' => [
        ['Dashboard', 'layout-dashboard', 'dashboard.php'],
        ['Enquiries', 'inbox', ['All Enquiries' => 'enquiries.php', 'Contact Enquiries' => 'enquiries.php?type=contact', 'Free Consultations' => 'enquiries.php?type=consultation', 'Project Requests' => 'enquiries.php?type=project']],
    ],
    'Website & Pages' => [
        ['Website Management', 'panels-top-left', [
            'Homepage Sections' => 'pages.php?group=home',
            'Static Pages' => 'pages.php?group=static',
            'Header & Footer' => 'settings.php?group=header-footer',
            'Navigation & Custom Links' => 'links.php',
            'Platforms' => 'catalog.php?kind=platform',
            'Why Choose Us' => 'why-choose-us.php',
            'Working Process' => 'working-process.php',
            'FAQs' => 'faqs.php',
            'Testimonials' => 'testimonials.php',
            'Team Members' => 'catalog.php?kind=team',
        ]],
    ],
    'Catalog & Media' => [
        ['Services', 'briefcase-business', ['All Services' => 'catalog.php?kind=service']],
        ['Industries', 'building-2', ['All Industries' => 'catalog.php?kind=industry']],
        ['Portfolio', 'folder-open', ['All Projects' => 'catalog.php?kind=project', 'Case Studies' => 'catalog.php?kind=study']],
        ['Blog', 'newspaper', ['All Posts' => 'catalog.php?kind=post', 'Categories' => 'catalog.php?kind=category']],
        ['Media Library', 'images', 'media.php'],
    ],
    'System' => [
        ['SEO & Tracking', 'chart-no-axes-combined', ['Page-wise SEO' => 'seo-pages.php', 'Analytics & Tracking' => 'tracking.php', 'Sitemap & Indexing' => 'seo-indexing.php']],
        ['Settings', 'settings', [
            'General Settings' => 'settings.php?group=general',
            'Brand & Logo' => 'settings.php?group=branding',
            'Contact & Social Links' => 'settings.php?group=contact',
            'Country Dial Codes' => 'country-codes.php',
            'Email / SMTP' => 'email-settings.php',
            'My Profile' => 'profile.php',
            'Change Password' => 'change-password.php',
        ]],
    ],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title><?= adminEscape($pageTitle) ?> | VIP Digital Hub</title>
    <link rel="icon" type="image/jpeg" href="<?= adminAssetUrl('assets/images/logos/company-logo.jpg') ?>">
    <link rel="stylesheet" href="<?= adminAssetUrl('assets/css/fonts.css') ?>">
    <link rel="stylesheet" href="<?= adminAssetUrl('assets/css/admin.css') ?>">
    <script defer src="<?= adminAssetUrl('assets/js/vendor/jquery.min.js') ?>"></script>
    <script defer src="<?= adminAssetUrl('assets/js/vendor/lucide.min.js') ?>"></script>
    <script defer src="<?= adminAssetUrl('assets/js/admin.js') ?>"></script>
</head>
<body class="admin-shell">
    <a class="skip-link" href="#main-content">Skip to content</a>
    <div class="sidebar-backdrop" id="sidebar-backdrop" hidden></div>
    <aside class="sidebar" id="admin-sidebar" aria-label="Admin sidebar">
        <div class="sidebar-brand">
            <a href="dashboard.php" class="brand-link">
                <img src="<?= adminAssetUrl('assets/images/logos/company-logo.jpg') ?>" width="32" height="32" alt="">
                <span>VIP Digital Hub<small>CMS Workspace</small></span>
            </a>
            <button class="drawer-close" id="drawer-close" type="button" aria-label="Close navigation">
                <i data-lucide="x" aria-hidden="true"></i>
            </button>
        </div>
        <nav class="sidebar-nav" aria-label="Admin navigation">
            <?php foreach ($menuSections as $sectionName => $items): ?>
                <div class="nav-section-label"><?= adminEscape($sectionName) ?></div>
                <?php foreach ($items as [$label, $icon, $target]): ?>
                    <?php if (is_array($target)): ?>
                        <?php $parentActive = in_array($activePage, $target, true); ?>
                        <details class="nav-group"<?= $parentActive ? ' open' : '' ?>>
                            <summary class="nav-item<?= $parentActive ? ' active-parent' : '' ?>" data-tooltip="<?= adminEscape($label) ?>" aria-label="<?= adminEscape($label) ?>">
                                <i data-lucide="<?= $icon ?>" aria-hidden="true"></i>
                                <span><?= adminEscape($label) ?></span>
                                <i class="chevron" data-lucide="chevron-down" aria-hidden="true"></i>
                            </summary>
                            <ul class="submenu">
                                <?php foreach ($target as $name => $url): ?>
                                    <li>
                                        <?php if (is_int($name)): ?>
                                            <span class="submenu-item upcoming"><?= adminEscape($url) ?><small>Soon</small></span>
                                        <?php else: ?>
                                            <a class="submenu-item" href="<?= $url ?>"<?= $activePage === $url ? ' aria-current="page"' : '' ?>><?= adminEscape($name) ?></a>
                                        <?php endif; ?>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </details>
                    <?php elseif (is_string($target)): ?>
                        <a class="nav-item" href="<?= $target ?>" data-tooltip="<?= adminEscape($label) ?>" aria-label="<?= adminEscape($label) ?>"<?= $activePage === $target ? ' aria-current="page"' : '' ?>>
                            <i data-lucide="<?= $icon ?>" aria-hidden="true"></i><span><?= adminEscape($label) ?></span>
                        </a>
                    <?php else: ?>
                        <span class="nav-item upcoming" data-tooltip="<?= adminEscape($label) ?>">
                            <i data-lucide="<?= $icon ?>" aria-hidden="true"></i><span><?= adminEscape($label) ?></span><small>Soon</small>
                        </span>
                    <?php endif; ?>
                <?php endforeach; ?>
            <?php endforeach; ?>
        </nav>
        <div class="sidebar-footer">
            <div class="sidebar-user">
                <span class="avatar" aria-hidden="true"><?= adminEscape(strtoupper(substr($admin['username'], 0, 1))) ?></span>
                <div class="sidebar-user-meta">
                    <span class="sidebar-user-name"><?= adminEscape($admin['username']) ?></span>
                    <span class="sidebar-user-role">Administrator</span>
                </div>
            </div>
        </div>
    </aside>
    <div class="admin-workspace" id="admin-workspace">
        <header class="topbar">
            <div class="topbar-inner">
                <div class="page-heading">
                    <button class="icon-button sidebar-toggle" id="sidebar-toggle" type="button" aria-label="Toggle navigation" aria-expanded="true" aria-controls="admin-sidebar">
                        <i data-lucide="panel-left" aria-hidden="true"></i>
                    </button>
                    <span class="page-heading-title"><?= adminEscape($pageTitle) ?></span>
                </div>
                <div class="topbar-actions">
                    <a class="website-link icon-button" href="../index.php" target="_blank" rel="noopener" aria-label="View Website (opens in a new tab)">
                        <span>View Website</span><i data-lucide="external-link" aria-hidden="true"></i>
                    </a>
                    <details class="profile" id="admin-profile">
                        <summary class="profile-trigger" aria-label="Admin profile">
                            <span class="avatar" aria-hidden="true"><?= adminEscape(strtoupper(substr($admin['username'], 0, 1))) ?></span>
                            <span class="profile-name"><?= adminEscape($admin['username']) ?></span>
                            <i class="chevron" data-lucide="chevron-down" aria-hidden="true"></i>
                        </summary>
                        <div class="profile-menu">
                            <p><?= adminEscape($admin['username']) ?></p>
                            <a href="profile.php"><i data-lucide="user" aria-hidden="true"></i>My Profile</a>
                            <a href="change-password.php"><i data-lucide="key-round" aria-hidden="true"></i>Change Password</a>
                            <form method="post" action="logout.php">
                                <input type="hidden" name="csrf" value="<?= adminEscape($_SESSION['csrf']) ?>">
                                <button type="submit"><i data-lucide="log-out" aria-hidden="true"></i>Logout</button>
                            </form>
                        </div>
                    </details>
                </div>
            </div>
        </header>
        <main id="main-content" class="main-content" tabindex="-1">
