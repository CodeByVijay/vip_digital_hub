<?php

function adminPaginationRead(bool $withStatus = true): array
{
    $q = is_string($_GET['q'] ?? null) ? trim($_GET['q']) : '';
    $perPage = (int)($_GET['per_page'] ?? 10);
    if (!in_array($perPage, [10, 25, 50, 100], true)) {
        $perPage = 10;
    }
    $page = filter_var($_GET['p'] ?? 1, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: 1;
    $status = 'all';
    if ($withStatus) {
        $rawStatus = $_GET['status'] ?? 'all';
        if (in_array($rawStatus, ['all', '1', '0'], true)) {
            $status = $rawStatus;
        }
    }
    return [
        'q' => $q,
        'status' => $status,
        'per_page' => $perPage,
        'page' => $page,
    ];
}

function adminPaginationCompute(int $total, int $page, int $perPage): array
{
    $totalPages = $total > 0 ? (int)ceil($total / $perPage) : 1;
    $currentPage = max(1, min($page, $totalPages));
    $offset = ($currentPage - 1) * $perPage;
    $from = $total > 0 ? $offset + 1 : 0;
    $to = $total > 0 ? min($total, $offset + $perPage) : 0;

    return [
        'total' => $total,
        'total_pages' => $totalPages,
        'page' => $currentPage,
        'per_page' => $perPage,
        'offset' => $offset,
        'from' => $from,
        'to' => $to,
    ];
}

function adminPaginationUrl(string $baseUrl, array $params): string
{
    $sep = strpos($baseUrl, '?') === false ? '?' : '&';
    $filtered = [];
    foreach ($params as $k => $v) {
        if ($v !== '' && $v !== null) {
            $filtered[$k] = $v;
        }
    }
    return $filtered ? $baseUrl . $sep . http_build_query($filtered) : $baseUrl;
}

function adminPaginationToolbar(
    string $actionUrl,
    array $hiddenParams,
    array $state,
    string $searchPlaceholder = 'Search records...',
    bool $showStatus = true,
    array $statusLabels = ['1' => 'Active', '0' => 'Inactive']
): void {
    $hasFilters = $state['q'] !== '' || ($showStatus && $state['status'] !== 'all') || $state['per_page'] !== 10;
    ?>
    <div class="table-toolbar">
        <form method="get" action="<?= adminEscape($actionUrl) ?>" class="table-toolbar-form" data-pagination-form>
            <?php foreach ($hiddenParams as $hk => $hv): ?>
                <input type="hidden" name="<?= adminEscape((string)$hk) ?>" value="<?= adminEscape((string)$hv) ?>">
            <?php endforeach; ?>
            <div class="table-toolbar-filters">
                <div class="table-search-wrap">
                    <i data-lucide="search" aria-hidden="true"></i>
                    <input type="search" class="quick-filter" name="q" value="<?= adminEscape($state['q']) ?>" placeholder="<?= adminEscape($searchPlaceholder) ?>" aria-label="<?= adminEscape($searchPlaceholder) ?>">
                </div>
                <?php if ($showStatus): ?>
                    <select class="table-select" name="status" aria-label="Filter by status" data-auto-submit>
                        <option value="all"<?= $state['status'] === 'all' ? ' selected' : '' ?>>All Statuses</option>
                        <?php foreach ($statusLabels as $sVal => $sLabel): ?>
                            <option value="<?= adminEscape((string)$sVal) ?>"<?= $state['status'] === (string)$sVal ? ' selected' : '' ?>><?= adminEscape((string)$sLabel) ?></option>
                        <?php endforeach; ?>
                    </select>
                <?php endif; ?>
                <button type="submit" class="button button-sm">Search</button>
                <?php if ($hasFilters): ?>
                    <a class="button button-sm" href="<?= adminEscape(adminPaginationUrl($actionUrl, $hiddenParams)) ?>">Reset</a>
                <?php endif; ?>
            </div>
            <div class="table-toolbar-meta">
                <label for="per-page-select" class="form-hint">Rows:</label>
                <select id="per-page-select" class="table-select" name="per_page" aria-label="Records per page" data-auto-submit>
                    <?php foreach ([10, 25, 50, 100] as $size): ?>
                        <option value="<?= $size ?>"<?= $state['per_page'] === $size ? ' selected' : '' ?>><?= $size ?> / page</option>
                    <?php endforeach; ?>
                </select>
            </div>
        </form>
    </div>
    <?php
}

function adminPaginationFooter(string $baseUrl, array $state, array $meta, string $noun = 'records'): void
{
    $queryBase = [
        'q' => $state['q'],
        'per_page' => $state['per_page'],
    ];
    if ($state['status'] !== 'all') {
        $queryBase['status'] = $state['status'];
    }
    $totalPages = $meta['total_pages'];
    $current = $meta['page'];
    ?>
    <div class="table-footer">
        <div class="table-summary">
            <?php if ($meta['total'] === 0): ?>
                Showing 0 <?= adminEscape($noun) ?>
            <?php else: ?>
                Showing <?= (int)$meta['from'] ?>&ndash;<?= (int)$meta['to'] ?> of <?= (int)$meta['total'] ?> <?= adminEscape($noun) ?>
            <?php endif; ?>
        </div>
        <?php if ($totalPages > 1): ?>
            <nav class="pagination" aria-label="Pagination">
                <?php if ($current > 1): ?>
                    <a href="<?= adminEscape(adminPaginationUrl($baseUrl, $queryBase + ['p' => 1])) ?>" aria-label="First page">&laquo; First</a>
                    <a href="<?= adminEscape(adminPaginationUrl($baseUrl, $queryBase + ['p' => $current - 1])) ?>" aria-label="Previous page">Previous</a>
                <?php else: ?>
                    <span class="page-disabled" aria-disabled="true">&laquo; First</span>
                    <span class="page-disabled" aria-disabled="true">Previous</span>
                <?php endif; ?>

                <?php
                $start = max(1, $current - 2);
                $end = min($totalPages, $current + 2);
                for ($i = $start; $i <= $end; $i++):
                ?>
                    <?php if ($i === $current): ?>
                        <a href="<?= adminEscape(adminPaginationUrl($baseUrl, $queryBase + ['p' => $i])) ?>" aria-current="page"><?= $i ?></a>
                    <?php else: ?>
                        <a href="<?= adminEscape(adminPaginationUrl($baseUrl, $queryBase + ['p' => $i])) ?>"><?= $i ?></a>
                    <?php endif; ?>
                <?php endfor; ?>

                <?php if ($current < $totalPages): ?>
                    <a href="<?= adminEscape(adminPaginationUrl($baseUrl, $queryBase + ['p' => $current + 1])) ?>" aria-label="Next page">Next</a>
                    <a href="<?= adminEscape(adminPaginationUrl($baseUrl, $queryBase + ['p' => $totalPages])) ?>" aria-label="Last page">Last &raquo;</a>
                <?php else: ?>
                    <span class="page-disabled" aria-disabled="true">Next</span>
                    <span class="page-disabled" aria-disabled="true">Last &raquo;</span>
                <?php endif; ?>
            </nav>
        <?php endif; ?>
    </div>
    <?php
}
