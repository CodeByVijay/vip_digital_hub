<?php

require __DIR__ . '/private/bootstrap.php';
require __DIR__ . '/private/enquiry-view.php';
require_once dirname(__DIR__) . '/includes/site-data.php';
$admin = adminRequireUser();
$pageTitle = 'Dashboard';
$activePage = 'dashboard.php';

$range = (int)($_GET['range'] ?? 30);
if (!in_array($range, [7, 30, 90], true)) {
    $range = 30;
}

$enquiryKpis = ['total' => 0, 'new' => 0, 'consultation' => 0, 'project' => 0];
$statusCounts = ['new' => 0, 'in_progress' => 0, 'completed' => 0, 'closed' => 0];
$typeCounts = ['contact' => 0, 'consultation' => 0, 'project' => 0];
$recentEnquiries = [];
$trendBuckets = [];
$enquiriesReady = false;

$db = adminDb();
if ($db && vipEnquiryTablesAvailable($db)) {
    $enquiriesReady = true;
    try {
        $enquiryKpis['total'] = (int)$db->query('SELECT COUNT(*) FROM vip_enquiries')->fetchColumn();
        foreach ($db->query('SELECT status, COUNT(*) AS cnt FROM vip_enquiries GROUP BY status') as $r) {
            if (isset($statusCounts[$r['status']])) {
                $statusCounts[$r['status']] = (int)$r['cnt'];
            }
        }
        foreach ($db->query('SELECT type, COUNT(*) AS cnt FROM vip_enquiries GROUP BY type') as $r) {
            if (isset($typeCounts[$r['type']])) {
                $typeCounts[$r['type']] = (int)$r['cnt'];
            }
        }
        $enquiryKpis['new'] = $statusCounts['new'];
        $enquiryKpis['consultation'] = $typeCounts['consultation'];
        $enquiryKpis['project'] = $typeCounts['project'];

        $recentEnquiries = $db->query('SELECT id, reference, type, status, full_name, email, phone, created_at, details FROM vip_enquiries ORDER BY created_at DESC, id DESC LIMIT 5')->fetchAll();

        $since = date('Y-m-d 00:00:00', strtotime('-' . ($range - 1) . ' days'));
        $trendStmt = $db->prepare('SELECT DATE(created_at) AS d, COUNT(*) AS cnt FROM vip_enquiries WHERE created_at >= ? GROUP BY DATE(created_at) ORDER BY d ASC');
        $trendStmt->execute([$since]);
        $byDate = [];
        foreach ($trendStmt->fetchAll() as $tr) {
            $byDate[$tr['d']] = (int)$tr['cnt'];
        }
        for ($i = $range - 1; $i >= 0; $i--) {
            $d = date('Y-m-d', strtotime('-' . $i . ' days'));
            $trendBuckets[$d] = $byDate[$d] ?? 0;
        }
    } catch (Throwable $e) {
        // Keep safe defaults
    }
}

$contentCounts = ['service' => 0, 'industry' => 0, 'project' => 0, 'post' => 0, 'media' => 0];
$siteDb = siteDb();
if ($siteDb) {
    try {
        foreach (['service', 'industry', 'project', 'post'] as $kind) {
            $st = $siteDb->prepare('SELECT COUNT(*) FROM site_catalog WHERE kind = ? AND is_active = 1');
            $st->execute([$kind]);
            $contentCounts[$kind] = (int)$st->fetchColumn();
        }
        $contentCounts['media'] = (int)$siteDb->query('SELECT COUNT(*) FROM site_media')->fetchColumn();
    } catch (Throwable $e) {
        // Keep safe defaults
    }
}

$kpiCards = [
    ['Total Enquiries', $enquiryKpis['total'], 'All submitted leads', 'inbox', 'enquiries.php', 'kpi-accent-orange'],
    ['New Enquiries', $enquiryKpis['new'], 'Awaiting first review', 'mail-plus', 'enquiries.php?status=new', 'kpi-accent-blue'],
    ['Free Consultations', $enquiryKpis['consultation'], 'Strategy call requests', 'calendar-days', 'enquiries.php?type=consultation', 'kpi-accent-green'],
    ['Project Requests', $enquiryKpis['project'], 'Wizard project briefs', 'folder-plus', 'enquiries.php?type=project', 'kpi-accent-purple'],
];

$trendTotal = array_sum($trendBuckets);
$trendMax = $trendBuckets ? max(1, max($trendBuckets)) : 1;

require __DIR__ . '/private/layout-header.php';
?>
<div class="cms-page-header">
    <div class="cms-page-header-copy">
        <h1>Welcome back, <?= adminEscape($admin['username']) ?></h1>
        <p><?= adminEscape(date('l, F j, Y')) ?> &middot; Monitor incoming client enquiries and manage your agency website.</p>
    </div>
    <div class="cms-page-header-actions">
        <a class="button button-sm" href="../index.php" target="_blank" rel="noopener">
            <i data-lucide="external-link" aria-hidden="true"></i>
            <span>View Website</span>
        </a>
        <a class="button button-sm button-primary" href="pages.php?group=home">
            <i data-lucide="panels-top-left" aria-hidden="true"></i>
            <span>Edit Homepage</span>
        </a>
    </div>
</div>

<section aria-label="Primary business KPIs" class="kpi-grid">
    <?php foreach ($kpiCards as [$label, $value, $sub, $icon, $href, $accent]): ?>
        <a class="kpi-card <?= $accent ?>" href="<?= adminEscape($href) ?>">
            <div>
                <div class="kpi-label"><?= adminEscape($label) ?></div>
                <div class="kpi-value"><?= (int)$value ?></div>
                <div class="kpi-sub"><?= adminEscape($sub) ?></div>
            </div>
            <span class="kpi-icon"><i data-lucide="<?= $icon ?>" aria-hidden="true"></i></span>
        </a>
    <?php endforeach; ?>
</section>

<section class="analytics-grid" aria-label="Enquiry analytics">
    <div class="panel">
        <div class="panel-heading">
            <div>
                <h2>Enquiry Trends</h2>
                <p class="form-hint"><?= $enquiriesReady ? (int)$trendTotal . ' enquiries in the last ' . $range . ' days' : 'Enquiry tracking is not yet available' ?></p>
            </div>
            <div class="range-pills" role="group" aria-label="Select date range">
                <?php foreach ([7 => '7d', 30 => '30d', 90 => '90d'] as $rDays => $rLabel): ?>
                    <a class="range-pill<?= $range === $rDays ? ' is-active' : '' ?>" href="dashboard.php?range=<?= $rDays ?>"><?= $rLabel ?></a>
                <?php endforeach; ?>
            </div>
        </div>
        <?php if ($enquiriesReady && $trendTotal > 0): ?>
            <div class="svg-chart-wrap">
                <?php
                $barCount = count($trendBuckets);
                $svgW = 600;
                $svgH = 160;
                $step = $svgW / max(1, $barCount);
                $barW = max(2, $step * 0.68);
                ?>
                <svg class="svg-chart" viewBox="0 0 <?= $svgW ?> <?= $svgH ?>" preserveAspectRatio="none" role="img" aria-label="Enquiry volume over the last <?= $range ?> days">
                    <line x1="0" y1="140" x2="<?= $svgW ?>" y2="140" stroke="#E5E7EB" stroke-width="1" />
                    <line x1="0" y1="70" x2="<?= $svgW ?>" y2="70" stroke="#F3F4F6" stroke-width="1" stroke-dasharray="4 4" />
                    <?php $idx = 0; foreach ($trendBuckets as $dateKey => $cnt):
                        $h = $cnt > 0 ? max(6, round(($cnt / $trendMax) * 124)) : 2;
                        $x = round($idx * $step + ($step - $barW) / 2, 2);
                        $y = 140 - $h;
                        $fill = $cnt > 0 ? '#F9760C' : '#E5E7EB';
                    ?>
                        <rect x="<?= $x ?>" y="<?= $y ?>" width="<?= round($barW, 2) ?>" height="<?= $h ?>" rx="2" fill="<?= $fill ?>">
                            <title><?= adminEscape($dateKey . ': ' . $cnt) ?></title>
                        </rect>
                    <?php $idx++; endforeach; ?>
                </svg>
                <div class="chart-axis-labels">
                    <span><?= adminEscape(date('M j', strtotime('-' . ($range - 1) . ' days'))) ?></span>
                    <span>Today</span>
                </div>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <span class="empty-state-icon"><i data-lucide="bar-chart-3" aria-hidden="true"></i></span>
                <h3>No enquiry activity in this period</h3>
                <p>Daily enquiry volume will appear here automatically as visitors submit contact, consultation, or project forms.</p>
            </div>
        <?php endif; ?>
    </div>

    <div class="panel">
        <div class="panel-heading">
            <h2>Enquiry Breakdown</h2>
        </div>
        <div class="breakdown-section">
            <div>
                <div class="breakdown-group-title">By Type</div>
                <div class="breakdown-list">
                    <?php $totalSafe = max(1, $enquiryKpis['total']); ?>
                    <?php foreach (VIP_ENQUIRY_TYPES as $tKey => $tLabel):
                        $cnt = $typeCounts[$tKey] ?? 0;
                        $pct = $enquiryKpis['total'] > 0 ? round(($cnt / $totalSafe) * 100) : 0;
                    ?>
                    <div class="breakdown-row">
                        <div class="breakdown-meta"><span><?= adminEscape($tLabel) ?></span><span><?= $cnt ?></span></div>
                        <div class="breakdown-track"><div class="breakdown-fill" style="width: <?= $pct ?>%"></div></div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <div>
                <div class="breakdown-group-title">By Status</div>
                <div class="breakdown-list">
                    <?php
                    $statusClasses = ['new' => 'fill-info', 'in_progress' => 'fill-warning', 'completed' => 'fill-success', 'closed' => 'fill-muted'];
                    foreach (VIP_ENQUIRY_STATUSES as $sKey => $sLabel):
                        $cnt = $statusCounts[$sKey] ?? 0;
                        $pct = $enquiryKpis['total'] > 0 ? round(($cnt / $totalSafe) * 100) : 0;
                    ?>
                    <div class="breakdown-row">
                        <div class="breakdown-meta"><span><?= adminEscape($sLabel) ?></span><span><?= $cnt ?></span></div>
                        <div class="breakdown-track"><div class="breakdown-fill <?= $statusClasses[$sKey] ?>" style="width: <?= $pct ?>%"></div></div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<section aria-label="Website content overview" class="content-summary-strip">
    <a class="content-chip-card" href="catalog.php?kind=service">
        <span class="table-icon-box"><i data-lucide="briefcase-business" aria-hidden="true"></i></span>
        <div><div class="content-chip-val"><?= $contentCounts['service'] ?></div><div class="content-chip-label">Active Services</div></div>
    </a>
    <a class="content-chip-card" href="catalog.php?kind=industry">
        <span class="table-icon-box"><i data-lucide="building-2" aria-hidden="true"></i></span>
        <div><div class="content-chip-val"><?= $contentCounts['industry'] ?></div><div class="content-chip-label">Active Industries</div></div>
    </a>
    <a class="content-chip-card" href="catalog.php?kind=project">
        <span class="table-icon-box"><i data-lucide="folder-open" aria-hidden="true"></i></span>
        <div><div class="content-chip-val"><?= $contentCounts['project'] ?></div><div class="content-chip-label">Portfolio Projects</div></div>
    </a>
    <a class="content-chip-card" href="catalog.php?kind=post">
        <span class="table-icon-box"><i data-lucide="newspaper" aria-hidden="true"></i></span>
        <div><div class="content-chip-val"><?= $contentCounts['post'] ?></div><div class="content-chip-label">Published Posts</div></div>
    </a>
    <a class="content-chip-card" href="media.php">
        <span class="table-icon-box"><i data-lucide="images" aria-hidden="true"></i></span>
        <div><div class="content-chip-val"><?= $contentCounts['media'] ?></div><div class="content-chip-label">Media Assets</div></div>
    </a>
</section>

<div class="dashboard-split">
    <section class="panel panel-tight" aria-labelledby="recent-heading">
        <div class="panel-header-bar">
            <h2 id="recent-heading">Recent Enquiries</h2>
            <a class="button button-sm" href="enquiries.php">View All Enquiries</a>
        </div>
        <?php if ($recentEnquiries): ?>
            <?php vipAdminEnquiryTable($recentEnquiries, true); ?>
        <?php else: ?>
            <div class="empty-state">
                <span class="empty-state-icon"><i data-lucide="inbox" aria-hidden="true"></i></span>
                <h3>No enquiries received yet</h3>
                <p>The latest 5 client enquiries from your website forms will appear here.</p>
            </div>
        <?php endif; ?>
    </section>

    <section class="panel" aria-labelledby="actions-heading">
        <div class="panel-heading">
            <h2 id="actions-heading">Quick Actions</h2>
        </div>
        <div class="shortcut-grid">
            <a class="shortcut-card" href="pages.php?group=home">
                <span class="table-icon-box"><i data-lucide="layout-template" aria-hidden="true"></i></span>
                <div class="shortcut-card-copy"><strong>Edit Homepage</strong><small>Reorder sections &amp; update hero copy</small></div>
                <i data-lucide="chevron-right" aria-hidden="true"></i>
            </a>
            <a class="shortcut-card" href="catalog.php?kind=service&amp;new=1">
                <span class="table-icon-box"><i data-lucide="plus-circle" aria-hidden="true"></i></span>
                <div class="shortcut-card-copy"><strong>Add Service</strong><small>Create a new service offering</small></div>
                <i data-lucide="chevron-right" aria-hidden="true"></i>
            </a>
            <a class="shortcut-card" href="catalog.php?kind=project&amp;new=1">
                <span class="table-icon-box"><i data-lucide="folder-plus" aria-hidden="true"></i></span>
                <div class="shortcut-card-copy"><strong>Add Portfolio Project</strong><small>Publish a new showcase item</small></div>
                <i data-lucide="chevron-right" aria-hidden="true"></i>
            </a>
            <a class="shortcut-card" href="catalog.php?kind=post&amp;new=1">
                <span class="table-icon-box"><i data-lucide="pen-square" aria-hidden="true"></i></span>
                <div class="shortcut-card-copy"><strong>Create Blog Post</strong><small>Write and publish a new article</small></div>
                <i data-lucide="chevron-right" aria-hidden="true"></i>
            </a>
            <a class="shortcut-card" href="media.php">
                <span class="table-icon-box"><i data-lucide="upload" aria-hidden="true"></i></span>
                <div class="shortcut-card-copy"><strong>Upload Media</strong><small>Add images to your media library</small></div>
                <i data-lucide="chevron-right" aria-hidden="true"></i>
            </a>
            <a class="shortcut-card" href="enquiries.php">
                <span class="table-icon-box"><i data-lucide="inbox" aria-hidden="true"></i></span>
                <div class="shortcut-card-copy"><strong>Manage Enquiries</strong><small>Review leads &amp; export CSV</small></div>
                <i data-lucide="chevron-right" aria-hidden="true"></i>
            </a>
            <a class="shortcut-card" href="email-settings.php">
                <span class="table-icon-box"><i data-lucide="mail" aria-hidden="true"></i></span>
                <div class="shortcut-card-copy"><strong>Email / SMTP Settings</strong><small>Configure notifications &amp; mail delivery</small></div>
                <i data-lucide="chevron-right" aria-hidden="true"></i>
            </a>
        </div>
    </section>
</div>
<?php require __DIR__ . '/private/layout-footer.php'; ?>
