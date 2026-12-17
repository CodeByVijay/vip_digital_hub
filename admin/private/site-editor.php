<?php

require __DIR__ . '/bootstrap.php';
require_once dirname(__DIR__, 2) . '/includes/site-data.php';
$admin = adminRequireUser();

$siteEditorError = '';
$siteEditorNotice = $_SESSION['site_editor_notice'] ?? '';
unset($_SESSION['site_editor_notice']);

function siteEditorInput(string $name): string
{
    return is_string($_POST[$name] ?? null) ? trim($_POST[$name]) : '';
}

function siteEditorSave(string $page): void
{
    $_SESSION['site_editor_notice'] = 'Changes saved.';
    adminRedirect($page);
}

function siteEditorCsrf(): void
{
    if (!adminCsrfValid()) {
        http_response_code(403);
        throw new InvalidArgumentException('Your form expired. Please try again.');
    }
}

function siteEditorImage(PDO $db, string $value): string
{
    if ($value === '') {
        return '';
    }
    if (preg_match('/^media:(\d+)$/D', $value, $matches)) {
        $query = $db->prepare('SELECT id FROM site_media WHERE id = ? FOR UPDATE');
        $query->execute([(int)$matches[1]]);
        if ($query->fetchColumn()) {
            return $value;
        }
    } elseif (preg_match('~^assets/images/[a-z0-9_/-]+\.(jpg|jpeg|png|gif|webp|svg)$~iD', $value)
        && is_file(dirname(__DIR__, 2) . '/' . $value)) {
        return $value;
    }
    throw new InvalidArgumentException('Select an available image.');
}

function siteEditorImageOptions(): array
{
    static $images;
    if ($images === null) {
        $images = ['' => 'No image'];
        foreach (siteMedia() as $id => $image) {
            $images['media:' . $id] = $image['name'];
        }
        $root = dirname(__DIR__, 2);
        foreach (glob($root . '/assets/images/{*,*/*}.{jpg,jpeg,png,gif,webp,svg}', GLOB_BRACE) as $asset) {
            $images[substr($asset, strlen($root) + 1)] = basename($asset);
        }
    }
    return $images;
}

function siteEditorImageUrlMap(): array
{
    static $map;
    if ($map === null) {
        $map = ['' => ''];
        foreach (siteEditorImageOptions() as $option => $description) {
            if ($option !== '') {
                $map[(string)$option] = siteImage((string)$option, '../');
            }
        }
    }
    return $map;
}

function siteEditorHumanLabel(string $field): string
{
    if (preg_match('/^(copy|text|heading|button|link|image|label|option|options)_(\d+|[a-z_]+)$/i', $field, $m)) {
        $prefixes = [
            'copy' => 'Text Block',
            'text' => 'Short Text',
            'heading' => 'Heading',
            'button' => 'Button Label',
            'link' => 'Destination Link',
            'image' => 'Image',
            'label' => 'Form Field Label',
            'option' => 'Dropdown Option',
            'options' => 'Dropdown Options',
        ];
        $base = $prefixes[strtolower($m[1])] ?? ucfirst($m[1]);
        $suffix = ucwords(str_replace('_', ' ', $m[2]));
        return $base . ' ' . $suffix;
    }
    return ucfirst(str_replace('_', ' ', $field));
}

function siteEditorOrder(string $input): int
{
    $order = filter_var($input, FILTER_VALIDATE_INT, ['options' => ['min_range'=>-2147483648, 'max_range'=>2147483647]]);
    if ($order === false) {
        throw new InvalidArgumentException('Enter a whole number for display order.');
    }
    return $order;
}

function siteEditorIconList(): array
{
    return [
        'target', 'trending-up', 'bar-chart-3', 'megaphone', 'globe', 'search',
        'code', 'smartphone', 'shopping-bag', 'layers', 'palette', 'sparkles',
        'zap', 'shield-check', 'award', 'briefcase-business', 'building-2',
        'users', 'heart-handshake', 'rocket', 'compass', 'cpu', 'database',
        'mail', 'phone', 'message-circle', 'calendar', 'check-circle-2', 'star',
    ];
}

function siteEditorField(string $name, string $label, string $value, $type = 'text', bool $required = false, string $hint = '', bool $fullWidth = false): void
{
    $id = 'site-field-' . $name;
    $isFull = $fullWidth || $type === 'textarea' || $type === 'image' || $type === 'icon';
    ?>
    <div class="form-field<?= $isFull ? ' form-field-full' : '' ?>">
        <label for="<?= adminEscape($id) ?>"><?= adminEscape($label) ?><?php if ($required): ?><span class="required-mark" aria-hidden="true">*</span><?php endif; ?></label>
        <?php if ($type === 'icon'): ?>
            <?php $icons = siteEditorIconList(); $currentIcon = $value !== '' ? $value : 'target'; ?>
            <div class="icon-picker" data-icon-picker>
                <div class="icon-picker-current">
                    <span class="icon-picker-badge" data-icon-current><i data-lucide="<?= adminEscape($currentIcon) ?>" aria-hidden="true"></i></span>
                    <input id="<?= adminEscape($id) ?>" type="text" name="<?= adminEscape($name) ?>" value="<?= adminEscape($value) ?>" data-icon-input placeholder="Select an icon below or enter name"<?= $required ? ' required' : '' ?>>
                </div>
                <div class="icon-picker-grid" role="group" aria-label="Choose an icon">
                    <?php foreach ($icons as $iconName): $selected = ($value === $iconName); ?>
                        <button type="button" class="icon-choice<?= $selected ? ' is-selected' : '' ?>" data-icon-choice="<?= adminEscape($iconName) ?>" title="<?= adminEscape($iconName) ?>" aria-label="<?= adminEscape($iconName) ?>" aria-pressed="<?= $selected ? 'true' : 'false' ?>">
                            <i data-lucide="<?= adminEscape($iconName) ?>" aria-hidden="true"></i>
                        </button>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php elseif ($type === 'image'): ?>
            <?php $imageMap = siteEditorImageUrlMap(); $previewUrl = $value !== '' ? siteImage($value, '../') : ''; ?>
            <div class="image-picker" data-image-picker>
                <div class="image-picker-preview">
                    <img class="site-editor-preview" data-image-preview src="<?= adminEscape($previewUrl) ?>" alt="Selected image preview"<?= $previewUrl === '' ? ' hidden' : '' ?>>
                    <span class="image-picker-empty" data-image-empty<?= $previewUrl !== '' ? ' hidden' : '' ?>>No image selected</span>
                </div>
                <div class="image-picker-controls">
                    <select id="<?= adminEscape($id) ?>" name="<?= adminEscape($name) ?>" data-image-select>
                    <?php foreach (siteEditorImageOptions() as $option => $description): ?>
                        <option value="<?= adminEscape((string)$option) ?>" data-preview="<?= adminEscape($imageMap[(string)$option] ?? '') ?>"<?= $value === (string)$option ? ' selected' : '' ?>><?= adminEscape((string)$description) ?></option>
                    <?php endforeach; ?>
                    </select>
                    <div class="image-picker-actions">
                        <a class="button button-sm" href="media.php" target="_blank" rel="noopener">Upload in Media Library</a>
                        <button type="button" class="button button-sm button-danger" data-image-clear<?= $value === '' ? ' hidden' : '' ?>>Remove</button>
                    </div>
                </div>
            </div>
        <?php elseif (is_array($type)): ?>
            <select id="<?= adminEscape($id) ?>" name="<?= adminEscape($name) ?>">
            <?php foreach ($type as $option => $description): ?>
                <option value="<?= adminEscape((string)$option) ?>"<?= $value === (string)$option ? ' selected' : '' ?>><?= adminEscape((string)$description) ?></option>
            <?php endforeach; ?>
            </select>
        <?php elseif ($type === 'textarea'): ?>
            <textarea id="<?= adminEscape($id) ?>" name="<?= adminEscape($name) ?>" rows="3"<?= $required ? ' required' : '' ?>><?= adminEscape($value) ?></textarea>
        <?php else: ?>
            <input id="<?= adminEscape($id) ?>" type="<?= adminEscape($type) ?>" name="<?= adminEscape($name) ?>" value="<?= adminEscape($value) ?>"<?= $required ? ' required' : '' ?>>
        <?php endif; ?>
        <?php if ($hint !== ''): ?><p class="form-hint"><?= adminEscape($hint) ?></p><?php endif; ?>
    </div>
    <?php
}

function siteEditorContextBar(string $title, string $description, string $publicUrl = '', ?int $isActive = null, string $activeLabel = 'Visible on website', string $inactiveLabel = 'Hidden from website'): void
{
    ?>
    <div class="context-banner">
        <div class="context-banner-copy">
            <div class="context-banner-title">
                <h2><?= adminEscape($title) ?></h2>
                <?php if ($isActive !== null): ?>
                    <span class="badge <?= $isActive ? 'badge-success' : 'badge-muted' ?>"><?= adminEscape($isActive ? $activeLabel : $inactiveLabel) ?></span>
                <?php endif; ?>
                <span class="badge badge-warning unsaved-pill" data-unsaved-badge hidden>Unsaved changes</span>
            </div>
            <?php if ($description !== ''): ?><p><?= adminEscape($description) ?></p><?php endif; ?>
        </div>
        <?php if ($publicUrl !== ''): ?>
            <a class="button button-sm" href="<?= adminEscape($publicUrl) ?>" target="_blank" rel="noopener">
                <i data-lucide="external-link" aria-hidden="true"></i>
                <span>View on Website</span>
            </a>
        <?php endif; ?>
    </div>
    <?php
}

function siteEditorToken(): void
{
    ?><input type="hidden" name="csrf" value="<?= adminEscape($_SESSION['csrf']) ?>"><?php
}

function siteEditorMessages(string $error, string $notice): void
{
    if ($error !== '') {
        ?><p class="alert alert-error" role="alert"><?= adminEscape($error) ?></p><?php
    } elseif ($notice !== '') {
        ?><p class="alert alert-success" role="status"><?= adminEscape($notice) ?></p><?php
    }
}

function siteEditorDatabaseError(PDOException $error): string
{
    error_log('VIP website database error: ' . $error->getCode());
    return $error->getCode() === '23000'
        ? 'This record conflicts with an existing record or is still in use.'
        : 'The database could not save these changes.';
}
