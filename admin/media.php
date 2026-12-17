<?php

require __DIR__ . '/private/site-editor.php';
require_once __DIR__ . '/private/pagination.php';
$pageTitle = 'Media Library';
$activePage = 'media.php';
$db = siteDb();
$directory = dirname(__DIR__) . '/config/media/';
$media = siteMedia();
$id = filter_input(INPUT_GET, 'edit', FILTER_VALIDATE_INT) ?: 0;
if (!$db) {
    http_response_code(503);
    $siteEditorError = 'Website management is currently unavailable.';
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $newFile = null;
    try {
        siteEditorCsrf();
        $db->beginTransaction();
        $id = (int)siteEditorInput('id');
        $previous = null;
        if ($id) {
            $query = $db->prepare('SELECT * FROM site_media WHERE id = ? FOR UPDATE');
            $query->execute([$id]);
            $previous = $query->fetch();
            if (!$previous) { throw new InvalidArgumentException('This image no longer exists.'); }
        }
        if (siteEditorInput('action') === 'delete') {
            if (!$previous) { throw new InvalidArgumentException('Select an image to delete.'); }
            $reference = 'media:' . $id;
            $query = $db->prepare("SELECT
                EXISTS(SELECT 1 FROM site_catalog WHERE image = ? OR JSON_SEARCH(screenshots, 'one', ?) IS NOT NULL OR JSON_SEARCH(extra, 'one', ?) IS NOT NULL)
                OR EXISTS(SELECT 1 FROM site_pages WHERE JSON_SEARCH(fields, 'one', ?) IS NOT NULL)
                OR EXISTS(SELECT 1 FROM site_settings WHERE setting_value = ?
                    OR (setting_key = 'seo_global' AND JSON_SEARCH(IF(JSON_VALID(setting_value), setting_value, '{}'), 'one', ?, NULL, '$.default_image') IS NOT NULL))");
            $query->execute(array_fill(0, 6, $reference));
            if ($query->fetchColumn()) { throw new InvalidArgumentException('This image is still used by website content.'); }
            try {
                $seoUse = $db->prepare("SELECT 1 FROM site_seo
                    WHERE JSON_SEARCH(settings, 'one', ?, NULL, '$.og_image', '$.social_image') IS NOT NULL LIMIT 1");
                $seoUse->execute([$reference]);
                if ($seoUse->fetchColumn()) {
                    throw new InvalidArgumentException('This image is still used in page SEO settings.');
                }
            } catch (PDOException $error) {
                if ($error->getCode() !== '42S02') {
                    throw $error;
                }
            }
            try {
                $storyUse = $db->prepare('SELECT 1 FROM site_story_sections WHERE image = ? LIMIT 1');
                $storyUse->execute([$reference]);
                if ($storyUse->fetchColumn()) {
                    throw new InvalidArgumentException('This image is still used in an Our Story section.');
                }
            } catch (PDOException $error) {
                if ($error->getCode() !== '42S02') {
                    throw $error;
                }
            }
            $db->prepare('DELETE FROM site_media WHERE id = ?')->execute([$id]);
        } else {
            $name = siteEditorInput('name');
            $upload = $_FILES['image'] ?? [];
            $types = [IMAGETYPE_JPEG=>'jpg',IMAGETYPE_PNG=>'png',IMAGETYPE_WEBP=>'webp',IMAGETYPE_GIF=>'gif'];
            if ($name === '' || mb_strlen($name,'UTF-8') > 160) { throw new InvalidArgumentException('Enter an image name of up to 160 characters.'); }
            if (($upload['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK || !is_uploaded_file($upload['tmp_name'])
                || $upload['size'] > 5 * 1024 * 1024 || $upload['size'] < 1) {
                throw new InvalidArgumentException('Upload a JPEG, PNG, WebP or GIF image up to 5 MB.');
            }
            $info = @getimagesize($upload['tmp_name']);
            $extension = strtolower(pathinfo($upload['name'], PATHINFO_EXTENSION));
            $canonicalExtension = $extension === 'jpeg' ? 'jpg' : $extension;
            $mime = (new finfo(FILEINFO_MIME_TYPE))->file($upload['tmp_name']);
            if (!$info || !isset($types[$info[2]]) || $canonicalExtension !== $types[$info[2]]
                || $mime !== ($info['mime'] ?? '') || $info[0] > 10000 || $info[1] > 10000) {
                throw new InvalidArgumentException('The uploaded file is not a supported image.');
            }
            $filename = bin2hex(random_bytes(16)) . '.' . $types[$info[2]];
            if (!move_uploaded_file($upload['tmp_name'], $directory . $filename)) {
                throw new InvalidArgumentException('The media directory must be writable by PHP.');
            }
            $newFile = $directory . $filename;
            if ($previous) {
                $db->prepare('UPDATE site_media SET name=?, filename=? WHERE id=?')->execute([$name,$filename,$id]);
            } else {
                $db->prepare('INSERT INTO site_media (name, filename) VALUES (?,?)')->execute([$name,$filename]);
            }
        }
        $db->commit();
        if ($previous && preg_match('/^[a-f0-9]{32}\.(jpg|png|webp|gif)$/D',$previous['filename']) && is_file($directory . $previous['filename'])) {
            unlink($directory . $previous['filename']);
        }
        siteEditorSave($activePage);
    } catch (Throwable $error) {
        if ($db->inTransaction()) { $db->rollBack(); }
        if ($newFile && is_file($newFile)) { unlink($newFile); }
        $siteEditorError = $error instanceof PDOException ? siteEditorDatabaseError($error) : $error->getMessage();
    }
}
$pgState = adminPaginationRead(false);
$filteredMedia = [];
foreach ($media as $imageId => $image) {
    if ($pgState['q'] !== '' && strpos(strtolower($image['name']), strtolower($pgState['q'])) === false) {
        continue;
    }
    $filteredMedia[$imageId] = $image;
}
$pgMeta = adminPaginationCompute(count($filteredMedia), $pgState['page'], $pgState['per_page']);
$pagedMedia = array_slice($filteredMedia, $pgMeta['offset'], $pgMeta['per_page'], true);
require __DIR__ . '/private/layout-header.php';
?>
<div class="cms-page-header">
    <div class="cms-page-header-copy">
        <h1>Media Library</h1>
        <p>Upload, replace, and organize images used across your homepage, services, portfolio, and blog.</p>
    </div>
    <div class="cms-page-header-actions">
        <span class="badge badge-warning unsaved-pill" data-unsaved-badge hidden>Unsaved changes</span>
    </div>
</div>
<?php siteEditorMessages($siteEditorError,$siteEditorNotice); if ($db): ?>
<section class="panel overview">
    <div class="panel-heading">
        <h2><?= $id ? 'Replace Selected Image' : 'Upload New Image' ?></h2>
    </div>
    <form method="post" enctype="multipart/form-data" class="admin-form" data-track-dirty>
      <?php siteEditorToken(); ?>
      <input type="hidden" name="id" value="<?= $id ?>">
      <div class="form-grid-2">
          <?php siteEditorField('name','Image Name',$media[$id]['name'] ?? '', 'text', true, 'Give this image a descriptive name so it is easy to find in dropdowns.'); ?>
          <div class="form-field">
              <label for="media-upload">Image File (JPEG, PNG, WebP, GIF · max 5 MB)</label>
              <input type="file" id="media-upload" name="image" accept="image/jpeg,image/png,image/webp,image/gif" required>
              <p class="form-hint">Images currently used on pages or settings cannot be deleted until replaced.</p>
          </div>
      </div>
      <div class="form-actions">
          <button class="button button-primary" type="submit"><?= $id ? 'Save Replacement' : 'Upload Image' ?></button>
          <?php if ($id): ?><a class="button" href="media.php">Cancel</a><?php endif; ?>
      </div>
    </form>
</section>
<section class="panel panel-tight">
    <div class="panel-header-bar">
        <h2>Uploaded Images (<?= (int)$pgMeta['total'] ?>)</h2>
    </div>
    <?php adminPaginationToolbar('media.php', [], $pgState, 'Search uploaded images by name...', false); ?>
    <div style="padding: 1.25rem;">
    <?php if (!$pagedMedia): ?>
        <div class="empty-state">
            <span class="empty-state-icon"><i data-lucide="images" aria-hidden="true"></i></span>
            <h3><?= $pgState['q'] !== '' ? 'No matching images found' : 'No custom images uploaded yet' ?></h3>
            <p><?= $pgState['q'] !== '' ? 'Try a different image name.' : 'Use the upload form above to add your first image.' ?></p>
        </div>
    <?php else: ?>
        <ul class="media-grid">
          <?php foreach ($pagedMedia as $imageId => $image): ?>
            <li class="media-card">
              <img class="media-card-thumb" src="<?= adminEscape(siteImage('media:' . $imageId,'../')) ?>" alt="<?= adminEscape($image['name']) ?>">
              <p class="media-card-title"><?= adminEscape($image['name']) ?></p>
              <div class="table-actions">
                <a class="button button-sm" href="media.php?edit=<?= (int)$imageId ?>">Replace</a>
                <form method="post" onsubmit="return confirm('Delete this image permanently?');"><?php siteEditorToken(); ?>
                  <input type="hidden" name="id" value="<?= (int)$imageId ?>"><button class="button button-sm button-danger" name="action" value="delete">Delete</button>
                </form>
              </div>
            </li>
          <?php endforeach; ?>
        </ul>
    <?php endif; ?>
    <details class="media-built-in">
        <summary class="button button-sm">View Built-in Site Images</summary>
        <ul class="media-grid">
          <?php foreach (siteEditorImageOptions() as $asset => $name): if (strpos($asset,'assets/') !== 0) { continue; } ?>
            <li class="media-card">
                <img class="media-card-thumb" src="<?= adminEscape(siteImage($asset,'../')) ?>" alt="<?= adminEscape($name) ?>">
                <p class="media-card-title"><?= adminEscape($name) ?></p>
            </li>
          <?php endforeach; ?>
        </ul>
    </details>
    </div>
    <?php adminPaginationFooter('media.php', $pgState, $pgMeta, 'images'); ?>
</section>
<?php endif; require __DIR__ . '/private/layout-footer.php'; ?>
