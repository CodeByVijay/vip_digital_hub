<?php

require __DIR__ . '/private/site-editor.php';
require_once dirname(__DIR__) . '/includes/story-helpers.php';

$pageTitle = 'Our Story Sections';
$activePage = 'pages.php?group=static';
$selfUrl = 'our-story.php';
$db = siteDb();
$mediaDir = dirname(__DIR__) . '/config/media/';

$sectionTypes = [
    'text' => 'Text Only',
    'image' => 'Image Only',
    'video' => 'Video Only',
    'text_image' => 'Text + Image',
    'text_video' => 'Text + Video',
];
$alignments = [
    'right' => 'Image on Right',
    'left' => 'Image on Left',
];
$videoModes = [
    'url' => 'YouTube / Vimeo URL',
    'mp4' => 'Upload MP4 Video',
];

$editId = filter_input(INPUT_GET, 'edit', FILTER_VALIDATE_INT) ?: 0;
$isNew = ($_GET['action'] ?? '') === 'new';
$tableReady = true;
$sections = [];

$values = [
    'section_type' => 'text_image',
    'heading' => '',
    'body' => '',
    'image' => '',
    'image_alt' => '',
    'image_align' => 'right',
    'video_type' => 'url',
    'video_value' => '',
    'is_active' => '1',
    'sort_order' => '10',
];

if (!$db) {
    http_response_code(503);
    $siteEditorError = 'Website management is currently unavailable.';
} else {
    try {
        $db->query('SELECT id FROM site_story_sections LIMIT 0');
    } catch (PDOException $error) {
        if ($error->getCode() === '42S02') {
            $tableReady = false;
            $siteEditorError = 'Our Story sections are not yet available. Apply the database update first.';
        } else {
            throw $error;
        }
    }
}

if ($db && $tableReady && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $uploadedVideo = null;
    try {
        siteEditorCsrf();
        $action = siteEditorInput('action');
        $postId = (int) siteEditorInput('id');
        $previous = null;
        if ($postId > 0) {
            $stmt = $db->prepare('SELECT * FROM site_story_sections WHERE id = ?');
            $stmt->execute([$postId]);
            $previous = $stmt->fetch(PDO::FETCH_ASSOC);
            if (!$previous) {
                throw new InvalidArgumentException('This story section no longer exists.');
            }
        }

        if ($action === 'delete') {
            if (!$previous) {
                throw new InvalidArgumentException('Select a section to delete.');
            }
            $db->prepare('DELETE FROM site_story_sections WHERE id = ?')->execute([$postId]);
            if ($previous['video_type'] === 'mp4' && preg_match('/^[a-f0-9]{32}\.mp4$/D', $previous['video_value'])) {
                $oldFile = $mediaDir . $previous['video_value'];
                if (is_file($oldFile)) {
                    @unlink($oldFile);
                }
            }
            siteEditorSave($selfUrl);
        }

        $values['section_type'] = siteEditorInput('section_type');
        $values['heading'] = siteEditorInput('heading');
        $values['body'] = siteEditorInput('body');
        $values['image'] = siteEditorInput('image');
        $values['image_alt'] = siteEditorInput('image_alt');
        $values['image_align'] = siteEditorInput('image_align') === 'left' ? 'left' : 'right';
        $values['video_type'] = siteEditorInput('video_type') === 'mp4' ? 'mp4' : 'url';
        $values['video_value'] = siteEditorInput('video_url');
        $values['is_active'] = siteEditorInput('is_active') === '1' ? '1' : '0';
        $values['sort_order'] = (string) siteEditorOrder(siteEditorInput('sort_order'));

        if (!isset($sectionTypes[$values['section_type']])) {
            throw new InvalidArgumentException('Select a valid section type.');
        }
        if (mb_strlen($values['heading'], 'UTF-8') > 255) {
            throw new InvalidArgumentException('Heading must be 255 characters or fewer.');
        }
        if (mb_strlen($values['body'], 'UTF-8') > 20000) {
            throw new InvalidArgumentException('Body text must be 20,000 characters or fewer.');
        }
        if (mb_strlen($values['image_alt'], 'UTF-8') > 255) {
            throw new InvalidArgumentException('Image alt text must be 255 characters or fewer.');
        }

        $needsText = in_array($values['section_type'], ['text', 'text_image', 'text_video'], true);
        $needsImage = in_array($values['section_type'], ['image', 'text_image'], true);
        $needsVideo = in_array($values['section_type'], ['video', 'text_video'], true);

        if ($needsText && $values['heading'] === '' && $values['body'] === '') {
            throw new InvalidArgumentException('Enter a heading or body text for this section.');
        }

        if ($needsImage) {
            if ($values['image'] === '') {
                throw new InvalidArgumentException('Select an image from the Media Library.');
            }
            $values['image'] = siteEditorImage($db, $values['image']);
        } else {
            $values['image'] = '';
            $values['image_alt'] = '';
        }

        $oldMp4ToDelete = '';
        if ($needsVideo) {
            if ($values['video_type'] === 'mp4') {
                $upload = $_FILES['video_file'] ?? [];
                $err = $upload['error'] ?? UPLOAD_ERR_NO_FILE;
                if ($err === UPLOAD_ERR_NO_FILE) {
                    if ($previous && $previous['video_type'] === 'mp4' && preg_match('/^[a-f0-9]{32}\.mp4$/D', $previous['video_value'])) {
                        $values['video_value'] = $previous['video_value'];
                    } else {
                        throw new InvalidArgumentException('Upload an MP4 video file (up to 25 MB).');
                    }
                } elseif ($err === UPLOAD_ERR_INI_SIZE || $err === UPLOAD_ERR_FORM_SIZE) {
                    throw new InvalidArgumentException('Video file exceeds the maximum allowed upload size (25 MB).');
                } elseif ($err !== UPLOAD_ERR_OK || !is_uploaded_file($upload['tmp_name'])) {
                    throw new InvalidArgumentException('Video upload failed. Please try again.');
                } else {
                    if ($upload['size'] < 1 || $upload['size'] > 25 * 1024 * 1024) {
                        throw new InvalidArgumentException('Upload an MP4 video file up to 25 MB.');
                    }
                    $ext = strtolower(pathinfo((string) $upload['name'], PATHINFO_EXTENSION));
                    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($upload['tmp_name']);
                    $head = @file_get_contents($upload['tmp_name'], false, null, 0, 12);
                    if ($ext !== 'mp4' || !in_array($mime, ['video/mp4', 'application/mp4'], true)
                        || !is_string($head) || strlen($head) < 8 || substr($head, 4, 4) !== 'ftyp') {
                        throw new InvalidArgumentException('The uploaded file is not a valid MP4 video.');
                    }
                    $filename = bin2hex(random_bytes(16)) . '.mp4';
                    if (!move_uploaded_file($upload['tmp_name'], $mediaDir . $filename)) {
                        throw new InvalidArgumentException('The media directory must be writable by PHP.');
                    }
                    $uploadedVideo = $mediaDir . $filename;
                    $values['video_value'] = $filename;
                    if ($previous && $previous['video_type'] === 'mp4' && preg_match('/^[a-f0-9]{32}\.mp4$/D', $previous['video_value'])) {
                        $oldMp4ToDelete = $mediaDir . $previous['video_value'];
                    }
                }
            } else {
                $embed = vipStoryVideoEmbed($values['video_value']);
                if ($embed === '') {
                    throw new InvalidArgumentException('Enter a valid YouTube or Vimeo URL.');
                }
                $values['video_value'] = $embed;
                if ($previous && $previous['video_type'] === 'mp4' && preg_match('/^[a-f0-9]{32}\.mp4$/D', $previous['video_value'])) {
                    $oldMp4ToDelete = $mediaDir . $previous['video_value'];
                }
            }
        } else {
            if ($previous && $previous['video_type'] === 'mp4' && preg_match('/^[a-f0-9]{32}\.mp4$/D', $previous['video_value'])) {
                $oldMp4ToDelete = $mediaDir . $previous['video_value'];
            }
            $values['video_type'] = '';
            $values['video_value'] = '';
        }

        if ($previous) {
            $stmt = $db->prepare('UPDATE site_story_sections SET section_type=?, heading=?, body=?, image=?, image_alt=?, image_align=?, video_type=?, video_value=?, is_active=?, sort_order=? WHERE id=?');
            $stmt->execute([
                $values['section_type'], $values['heading'], $values['body'],
                $values['image'], $values['image_alt'], $values['image_align'],
                $values['video_type'], $values['video_value'],
                (int) $values['is_active'], (int) $values['sort_order'], $postId,
            ]);
        } else {
            $stmt = $db->prepare('INSERT INTO site_story_sections (section_type, heading, body, image, image_alt, image_align, video_type, video_value, is_active, sort_order) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
            $stmt->execute([
                $values['section_type'], $values['heading'], $values['body'],
                $values['image'], $values['image_alt'], $values['image_align'],
                $values['video_type'], $values['video_value'],
                (int) $values['is_active'], (int) $values['sort_order'],
            ]);
        }

        if ($oldMp4ToDelete !== '' && is_file($oldMp4ToDelete)) {
            @unlink($oldMp4ToDelete);
        }
        siteEditorSave($selfUrl);
    } catch (Throwable $error) {
        if ($uploadedVideo && is_file($uploadedVideo)) {
            @unlink($uploadedVideo);
        }
        $siteEditorError = $error instanceof PDOException ? siteEditorDatabaseError($error) : $error->getMessage();
        $isNew = $postId === 0;
        $editId = $postId;
    }
}

if ($db && $tableReady) {
    $sections = vipStorySections(false);
    if ($editId > 0 && $_SERVER['REQUEST_METHOD'] !== 'POST') {
        $found = null;
        foreach ($sections as $row) {
            if ((int) $row['id'] === $editId) {
                $found = $row;
                break;
            }
        }
        if (!$found) {
            http_response_code(404);
            exit;
        }
        $values = [
            'section_type' => $found['section_type'],
            'heading' => $found['heading'],
            'body' => $found['body'],
            'image' => $found['image'],
            'image_alt' => $found['image_alt'],
            'image_align' => $found['image_align'] ?: 'right',
            'video_type' => $found['video_type'] ?: 'url',
            'video_value' => $found['video_value'],
            'is_active' => (string) $found['is_active'],
            'sort_order' => (string) $found['sort_order'],
        ];
    }
}

$showForm = $isNew || $editId > 0;
require __DIR__ . '/private/layout-header.php';
?>

<nav class="cms-breadcrumb" aria-label="Breadcrumb">
    <a href="pages.php?group=static">Static Pages</a>
    <span aria-hidden="true">/</span>
    <a href="pages.php?group=static&amp;page=static-our-story">Our Story</a>
    <span aria-hidden="true">/</span>
    <span><?= $showForm ? ($editId > 0 ? 'Edit Section' : 'Add Section') : 'Story Sections' ?></span>
</nav>

<div class="cms-page-header">
    <div class="cms-page-header-copy">
        <h1><?= $showForm ? ($editId > 0 ? 'Edit Story Section' : 'Add Story Section') : 'Our Story Sections' ?></h1>
        <p>Manage text, image, and video blocks displayed on the Our Story page.</p>
    </div>
    <div class="cms-page-header-actions">
        <?php if (!$showForm && $tableReady && $db): ?>
            <a class="button button-sm button-primary" href="<?= $selfUrl ?>?action=new">Add Section</a>
        <?php elseif ($showForm): ?>
            <a class="button button-sm" href="<?= $selfUrl ?>">All Sections</a>
        <?php endif; ?>
        <a class="button button-sm" href="pages.php?group=static&amp;page=static-our-story">Page Settings</a>
        <a class="button button-sm" href="../our-story" target="_blank" rel="noopener">
            <i data-lucide="external-link" aria-hidden="true"></i>
            <span>View on Website</span>
        </a>
    </div>
</div>

<?php siteEditorMessages($siteEditorError, $siteEditorNotice); ?>

<?php if ($db && $tableReady): ?>
    <?php if (!$showForm): ?>
        <div class="cms-workspace has-preview">
            <section class="panel">
                <div class="panel-heading">
                    <h2>Content Sections</h2>
                    <a class="button button-sm button-primary" href="<?= $selfUrl ?>?action=new">Add Section</a>
                </div>
                <?php if (!$sections): ?>
                    <p class="form-hint">No story sections have been added yet. Click <strong>Add Section</strong> to create your first text, image, or video block.</p>
                <?php else: ?>
                    <div class="table-scroll">
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>Order</th>
                                    <th>Section</th>
                                    <th>Type</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($sections as $row): ?>
                                    <tr>
                                        <td><?= (int) $row['sort_order'] ?></td>
                                        <td>
                                            <strong><?= adminEscape($row['heading'] !== '' ? $row['heading'] : ($sectionTypes[$row['section_type']] ?? 'Story Block')) ?></strong>
                                            <?php if ($row['body'] !== ''): ?>
                                                <div class="table-cell-sub"><?= adminEscape(mb_substr($row['body'], 0, 80)) ?><?= mb_strlen($row['body'], 'UTF-8') > 80 ? '…' : '' ?></div>
                                            <?php endif; ?>
                                        </td>
                                        <td><?= adminEscape($sectionTypes[$row['section_type']] ?? $row['section_type']) ?></td>
                                        <td>
                                            <span class="badge <?= (int) $row['is_active'] === 1 ? 'badge-success' : 'badge-muted' ?>">
                                                <?= (int) $row['is_active'] === 1 ? 'Active' : 'Inactive' ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="table-actions">
                                                <a class="button button-sm" href="<?= $selfUrl ?>?edit=<?= (int) $row['id'] ?>">Edit</a>
                                                <form method="post" action="<?= $selfUrl ?>" style="display:inline;" onsubmit="return confirm('Delete this story section?');">
                                                    <?php siteEditorToken(); ?>
                                                    <input type="hidden" name="action" value="delete">
                                                    <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                                                    <button class="button button-sm" type="submit">Delete</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </section>

            <aside class="panel cms-preview-pane" aria-label="Live website preview">
                <div class="panel-heading">
                    <h2>Live Preview</h2>
                    <span class="badge badge-muted">Published</span>
                </div>
                <div class="published-frame-wrap">
                    <iframe class="published-frame" src="../our-story" title="Live preview of Our Story"></iframe>
                </div>
            </aside>
        </div>
    <?php else: ?>
        <div class="cms-workspace has-preview">
            <section class="panel">
                <form method="post" enctype="multipart/form-data" class="admin-form" data-track-dirty>
                    <?php siteEditorToken(); ?>
                    <input type="hidden" name="id" value="<?= (int) $editId ?>">
                    <fieldset class="field-group">
                        <legend>Layout &amp; Visibility</legend>
                        <div class="form-grid-2">
                            <?php
                            siteEditorField('section_type', 'Section Type', $values['section_type'], $sectionTypes, true);
                            siteEditorField('image_align', 'Image Alignment (Text + Image)', $values['image_align'], $alignments);
                            siteEditorField('is_active', 'Visibility', $values['is_active'], ['1' => 'Active (Visible)', '0' => 'Inactive (Hidden)']);
                            siteEditorField('sort_order', 'Display Order', $values['sort_order'], 'number', true, 'Lower numbers appear higher on the page.');
                            ?>
                        </div>
                    </fieldset>

                    <fieldset class="field-group">
                        <legend>Text Content</legend>
                        <div class="form-grid-2">
                            <?php
                            siteEditorField('heading', 'Section Heading', $values['heading'], 'text', false, 'Optional heading for this section.', true);
                            siteEditorField('body', 'Body Copy', $values['body'], 'textarea', false, 'Separate paragraphs with a blank line.', true);
                            ?>
                        </div>
                    </fieldset>

                    <fieldset class="field-group">
                        <legend>Image (for Image &amp; Text + Image sections)</legend>
                        <div class="form-grid-2">
                            <?php
                            siteEditorField('image', 'Image', $values['image'], 'image', false, 'Choose from Media Library or site assets.');
                            siteEditorField('image_alt', 'Image Alt Text', $values['image_alt'], 'text', false, 'Describe the image for accessibility.');
                            ?>
                        </div>
                    </fieldset>

                    <fieldset class="field-group">
                        <legend>Video (for Video &amp; Text + Video sections)</legend>
                        <div class="form-grid-2">
                            <?php
                            siteEditorField('video_type', 'Video Source', $values['video_type'], $videoModes);
                            siteEditorField('video_url', 'YouTube or Vimeo URL', $values['video_type'] === 'url' ? $values['video_value'] : '', 'url', false, 'Example: https://www.youtube.com/watch?v=... or https://vimeo.com/...');
                            ?>
                            <div class="field-control field-full">
                                <label class="field-label" for="field-video_file">Upload MP4 Video (up to 25 MB)</label>
                                <input class="field-input" id="field-video_file" type="file" name="video_file" accept="video/mp4">
                                <?php if ($values['video_type'] === 'mp4' && $values['video_value'] !== ''): ?>
                                    <p class="form-hint">Current MP4 file uploaded. Upload a new MP4 to replace it.</p>
                                <?php else: ?>
                                    <p class="form-hint">Videos never autoplay with sound and use standard browser playback controls.</p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </fieldset>

                    <div class="form-actions form-actions-sticky">
                        <button class="button button-primary" type="submit">Save Section</button>
                        <a class="button" href="<?= $selfUrl ?>">Cancel</a>
                    </div>
                </form>
            </section>

            <aside class="panel cms-preview-pane" aria-label="Live website preview">
                <div class="panel-heading">
                    <h2>Live Preview</h2>
                    <span class="badge badge-muted">Published</span>
                </div>
                <div class="published-frame-wrap">
                    <iframe class="published-frame" src="../our-story" title="Live preview of Our Story"></iframe>
                </div>
            </aside>
        </div>
    <?php endif; ?>
<?php endif; ?>

<?php require __DIR__ . '/private/layout-footer.php'; ?>
