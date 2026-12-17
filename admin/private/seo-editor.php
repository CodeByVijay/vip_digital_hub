<?php

require __DIR__ . '/site-editor.php';
require dirname(__DIR__, 2) . '/includes/seo.php';

function vipSeoAdminText(string $field, string $label, int $limit): string
{
    $value = siteEditorInput($field);
    if (!mb_check_encoding($value, 'UTF-8') || mb_strlen($value, 'UTF-8') > $limit
        || preg_match('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/', $value)) {
        throw new InvalidArgumentException($label . ' must contain valid text up to ' . $limit . ' characters.');
    }
    return $value;
}

function vipSeoAdminSelect(string $name, string $label, array $options, string $value, string $hint): void
{
    ?>
    <div class="form-field">
        <label for="<?= adminEscape($name) ?>"><?= adminEscape($label) ?></label>
        <select name="<?= adminEscape($name) ?>" id="<?= adminEscape($name) ?>">
            <?php foreach ($options as $key => $text): ?>
                <option value="<?= adminEscape($key) ?>"<?= $key === $value ? ' selected' : '' ?>><?= adminEscape($text) ?></option>
            <?php endforeach; ?>
        </select>
        <small class="form-hint"><?= adminEscape($hint) ?></small>
    </div>
    <?php
}

function vipSeoAdminSetting(PDO $db, string $key, string $value): void
{
    $db->prepare('INSERT INTO site_settings (setting_key, setting_value) VALUES (?, ?)
        ON DUPLICATE KEY UPDATE setting_value = ?')->execute([$key, $value, $value]);
}
