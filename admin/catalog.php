<?php

require __DIR__ . '/private/site-editor.php';
require_once __DIR__ . '/private/pagination.php';
$labels = ['service'=>'Services','industry'=>'Industries','project'=>'Projects','study'=>'Case Studies','post'=>'Blog Posts','category'=>'Blog Categories','platform'=>'Platforms','team'=>'Team Members'];
$kind = $_GET['kind'] ?? '';
if (!is_string($kind) || !isset($labels[$kind])) { http_response_code(404); exit; }
$pageTitle = $labels[$kind];
$activePage = 'catalog.php?kind=' . $kind;
$db = siteDb();
$id = filter_input(INPUT_GET,'edit',FILTER_VALIDATE_INT) ?: 0;
$rows = [];
$related = [''=>'None'];
$relatedKind = $kind === 'study' ? 'project' : ($kind === 'post' ? 'category' : '');
$status = ['0'=>$kind === 'post' ? 'Draft' : 'Inactive','1'=>$kind === 'post' ? 'Published' : ($kind === 'team' ? 'Active · genuine and approved' : 'Active')];
$visible = ['0'=>'Hidden','1'=>'Visible'];
$fields = ['title'=>['Title','text'],'slug'=>['Slug','text']];
if (!in_array($kind,['category','platform'],true)) {
    if (in_array($kind,['project','industry','study','post'],true)) {
    $fields['home_title'] = ['Homepage title override','text'];
    $fields['home_excerpt'] = ['Homepage description override','textarea'];
    if ($kind === 'project') { $fields['home_label'] = ['Homepage category caption override','text']; }
    if ($kind === 'post') { $fields['home_image'] = ['Homepage image override','image']; }
}
$fields += ['excerpt'=>['Short description','textarea'],'body'=>['Detail content','textarea'],'image'=>['Cover image','image']];
}
if (in_array($kind,['industry','service','platform'],true)) {
    $fields['icon'] = ['Section Icon','icon'];
}
if ($kind === 'service') {
    $fields['category'] = ['Homepage service tab',['marketing'=>'Digital Marketing','seo'=>'SEO','web'=>'Web & App','creative'=>'Creative']];
} elseif (in_array($kind,['project','study','team'],true)) {
    $fields['category'] = [$kind === 'team' ? 'Designation' : 'Category','text'];
}
if ($kind === 'project' || $kind === 'study') {
    $fields['is_concept'] = ['Classification',['1'=>$kind === 'study' ? 'Illustrative framework' : 'Concept project','0'=>'Client project']];
}
if ($kind === 'project') {
    $fields['url'] = ['Live website URL','url'];
    $fields['show_listing'] = ['Portfolio visibility',$visible];
}
if ($kind === 'post') { $fields['published_on'] = ['Publication date','date']; }
if (in_array($kind,['service','industry','project','study','post'],true)) { $fields['show_home'] = ['Homepage visibility',$visible]; }
if ($kind === 'team') {
    foreach (['linkedin','facebook','instagram'] as $network) {
        $fields['social_' . $network] = [ucfirst($network) . ' URL','url'];
    }
}
$fields += ['sort_order'=>['Display order','number'],'is_active'=>['Status',$status]];

$values = [
    'title'=>'', 'slug'=>'', 'excerpt'=>'', 'body'=>'', 'category'=>$kind==='service'?'marketing':'',
    'icon'=>'', 'image'=>'', 'screenshots'=>'[]', 'extra'=>'{}', 'url'=>'', 'related_id'=>null,
    'is_concept'=>in_array($kind,['project','study'],true)?1:0, 'is_active'=>in_array($kind,['team','post'],true)?0:1,
    'show_home'=>0, 'show_listing'=>1, 'sort_order'=>0, 'published_on'=>null,
];
if (!$db) {
    http_response_code(503);
    $siteEditorError = 'Import config/database.sql to enable website management.';
} else {
    try {
        if ($relatedKind !== '') {
            $query = $db->prepare('SELECT id,title FROM site_catalog WHERE kind = ? ORDER BY sort_order,id');
            $query->execute([$relatedKind]);
            $related += $query->fetchAll(PDO::FETCH_KEY_PAIR);
            $fields['related_id'] = [$kind === 'study' ? 'Related project' : 'Blog category',$related];
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            siteEditorCsrf();
            $id = (int)siteEditorInput('id');
        }
        if ($id) {
            $query = $db->prepare('SELECT * FROM site_catalog WHERE id = ? AND kind = ?');
            $query->execute([$id,$kind]);
            $record = $query->fetch();
            if (!$record) {
                http_response_code(404);
                throw new InvalidArgumentException('This record no longer exists.');
            }
            $values = array_replace($values,$record);
        }
        $extra = json_decode($values['extra'] ?? '',true) ?: [];
        $shots = json_decode($values['screenshots'] ?? '',true) ?: [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (siteEditorInput('action') === 'delete' && $id) {
                $db->beginTransaction();
                $db->prepare('DELETE FROM site_catalog WHERE kind=? AND id=?')->execute([$kind,$id]);
                try {
                    $db->prepare('DELETE FROM site_seo WHERE page_key = ?')->execute(['record:' . $id]);
                } catch (PDOException $error) {
                    if ($error->getCode() !== '42S02') {
                        throw $error;
                    }
                }
                $db->commit();
                siteEditorSave($activePage);
            }
            $db->beginTransaction();
            foreach ($fields as $name => [$label,$type]) {
                $value = siteEditorInput($name);
                if (is_array($type) && !array_key_exists($value,$type)) { throw new InvalidArgumentException('Choose a valid value for ' . $label . '.'); }
                if ($type === 'image') { siteEditorImage($db,$value); }
                if ($type === 'url' && $value !== '' && !preg_match('~^https?://~i',$value)) { throw new InvalidArgumentException('Enter an HTTP or HTTPS URL.'); }
                if ($type === 'url' && $value !== '' && !siteValidUrl($value)) { throw new InvalidArgumentException('Enter a valid URL.'); }
                if ($type === 'date' && $value !== '' && (!preg_match('/^\d{4}-\d{2}-\d{2}$/D',$value) || date('Y-m-d',strtotime($value)) !== $value)) {
                    throw new InvalidArgumentException('Enter a valid publication date.');
                }
                if (strpos($name,'social_') === 0 || strpos($name,'home_') === 0) {
                    if (array_key_exists($name,$_POST)) {
                        if (mb_strlen($value,'UTF-8') > 8000) { throw new InvalidArgumentException('Check the homepage override length.'); }
                        $extra[$name] = $value;
                    }
                } else { $values[$name] = $value; }
            }
            if ($values['title'] === '' || mb_strlen($values['title'],'UTF-8') > 255
                || !preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/D',$values['slug']) || strlen($values['slug']) > 140
                || !preg_match('/^[a-z0-9-]{0,60}$/D',$values['icon']) || mb_strlen($values['category'],'UTF-8') > 100
                || strlen($values['excerpt']) > 12000 || strlen($values['body']) > 120000
                || strlen($values['url']) > 600) {
                throw new InvalidArgumentException('Check the title, slug and content lengths. Use letters, digits and hyphens for the slug and icon.');
            }
            if ($kind === 'post' && $values['is_active'] === '1' && !$values['published_on']) { throw new InvalidArgumentException('Choose a publication date.'); }
            $values['published_on'] = $values['published_on'] ?: null;
            $values['related_id'] = $values['related_id'] ?: null;
            $values['sort_order'] = siteEditorOrder((string)$values['sort_order']);
            $alias = $db->prepare('SELECT id FROM site_catalog WHERE kind=? AND legacy_slug=? AND id<>?');
            $alias->execute([$kind,$values['slug'],$id]);
            if ($alias->fetchColumn()) { throw new InvalidArgumentException('That slug is reserved by an existing public URL.'); }
            if ($kind === 'project') {
                $shots = [];
                foreach (range(1,8) as $slot) {
                    $image = siteEditorInput('screenshot_' . $slot);
                    if ($image !== '') { $shots[] = siteEditorImage($db,$image); }
                }
                $shots = array_values(array_unique($shots));
            }
            foreach ($extra as $field => $old) {
                if (strpos($field,'detail_') === 0 || $field === 'intro') {
                    $extra[$field] = siteEditorInput($field);
                    if (mb_strlen($extra[$field],'UTF-8') > 8000) { throw new InvalidArgumentException('Detail fields must be under 8,000 characters.'); }
                }
            }
            $values['screenshots'] = $shots ? json_encode($shots) : null;
            $values['extra'] = $extra ? json_encode($extra,JSON_UNESCAPED_UNICODE) : null;
            $columns = ['slug','title','excerpt','body','category','icon','image','screenshots','extra','url','related_id','is_concept','is_active','show_home','show_listing','sort_order','published_on'];
            $parameters = [];
            foreach ($columns as $column) { $parameters[] = $values[$column]; }
            if ($id) {
                $db->prepare('UPDATE site_catalog SET ' . implode('=?, ', $columns) . '=? WHERE kind=? AND id=?')->execute(array_merge($parameters,[$kind,$id]));
            } else {
                $db->prepare('INSERT INTO site_catalog (kind,' . implode(',',$columns) . ') VALUES (' . implode(',',array_fill(0,count($columns)+1,'?')) . ')')->execute(array_merge([$kind],$parameters));
            }
            $db->commit();
            siteEditorSave($activePage);
        }
    } catch (Throwable $error) {
        if ($db->inTransaction()) { $db->rollBack(); }
        $siteEditorError = $error instanceof PDOException ? siteEditorDatabaseError($error) : $error->getMessage();
    }
    $pgState = adminPaginationRead(true);
    $where = ['kind = ?'];
    $bind = [$kind];
    if ($pgState['q'] !== '') {
        $where[] = '(title LIKE ? OR slug LIKE ?)';
        $like = '%' . $pgState['q'] . '%';
        $bind[] = $like;
        $bind[] = $like;
    }
    if ($pgState['status'] !== 'all') {
        $where[] = 'is_active = ?';
        $bind[] = (int)$pgState['status'];
    }
    $whereSql = implode(' AND ', $where);
    $countStmt = $db->prepare("SELECT COUNT(*) FROM site_catalog WHERE $whereSql");
    $countStmt->execute($bind);
    $pgMeta = adminPaginationCompute((int)$countStmt->fetchColumn(), $pgState['page'], $pgState['per_page']);
    $query = $db->prepare("SELECT id,title,slug,image,icon,is_active,sort_order FROM site_catalog WHERE $whereSql ORDER BY sort_order,id LIMIT " . (int)$pgMeta['per_page'] . ' OFFSET ' . (int)$pgMeta['offset']);
    $query->execute($bind);
    $rows = $query->fetchAll();
}
$catalogMeta = [
    'service' => ['Manage individual service pages, tabs, and detail descriptions.', '../services/index.php'],
    'industry' => ['Manage industry solutions shown on the Industries page and homepage.', '../industries/index.php'],
    'project' => ['Manage portfolio showcases, concept demos, and client projects.', '../portfolio/index.php'],
    'study' => ['Manage strategic case studies linked to your portfolio.', '../case-studies/index.php'],
    'post' => ['Write and publish blog articles and growth playbooks.', '../blog/index.php'],
    'category' => ['Organize blog articles into clear topic categories.', '../blog/index.php'],
    'platform' => ['Manage marketing and technology platforms shown in the homepage marquee.', '../index.php'],
    'team' => ['Manage team member profiles, designations, and social links.', '../index.php#team'],
];
[$catalogDesc, $catalogUrl] = $catalogMeta[$kind];
$fieldHints = [
    'slug' => 'URL-friendly name using lowercase letters, numbers, and hyphens (e.g. meta-ads).',
    'icon' => 'Lucide icon identifier (e.g. target, trending-up, code, globe).',
    'sort_order' => 'Lower numbers appear first on the website.',
    'show_home' => 'Choose whether this item also appears on the homepage.',
    'show_listing' => 'Choose whether this project appears on the main Portfolio page.',
    'home_title' => 'Optional shorter title used only on the homepage card.',
    'home_excerpt' => 'Optional shorter summary used only on the homepage card.',
];
$isFormMode = $id > 0 || isset($_GET['new']) || $_SERVER['REQUEST_METHOD'] === 'POST';
$singularLabels = ['service'=>'Service','industry'=>'Industry','project'=>'Portfolio Project','study'=>'Case Study','post'=>'Blog Post','category'=>'Blog Category','platform'=>'Platform','team'=>'Team Member'];
$singular = $singularLabels[$kind] ?? 'Record';
require __DIR__ . '/private/layout-header.php';
?>
<?php if (!$isFormMode): ?>
<div class="cms-page-header">
    <div class="cms-page-header-copy">
        <h1><?= adminEscape($pageTitle) ?></h1>
        <p><?= adminEscape($catalogDesc) ?></p>
    </div>
    <div class="cms-page-header-actions">
        <a class="button button-sm" href="<?= adminEscape($catalogUrl) ?>" target="_blank" rel="noopener">
            <i data-lucide="external-link" aria-hidden="true"></i>
            <span>View on Website</span>
        </a>
        <?php if ($db): ?>
        <a class="button button-sm button-primary" href="<?= adminEscape($activePage) ?>&amp;new=1">
            <i data-lucide="plus" aria-hidden="true"></i>
            <span>Add <?= adminEscape($singular) ?></span>
        </a>
        <?php endif; ?>
    </div>
</div>
<?php siteEditorMessages($siteEditorError,$siteEditorNotice); if ($db): ?>
<section class="panel panel-tight">
   <div class="panel-header-bar">
       <h2>All <?= adminEscape($pageTitle) ?> (<?= (int)$pgMeta['total'] ?>)</h2>
   </div>
   <?php adminPaginationToolbar('catalog.php', ['kind' => $kind], $pgState, 'Search ' . strtolower($pageTitle) . '...', true, $kind === 'post' ? ['1' => 'Published', '0' => 'Draft'] : ['1' => 'Active', '0' => 'Inactive']); ?>
   <?php if ($rows): ?>
   <div class="table-scroll">
       <table class="admin-table">
           <thead>
               <tr>
                   <th scope="col">Order</th>
                   <th scope="col">Title</th>
                   <th scope="col">Status</th>
                   <th scope="col">Actions</th>
               </tr>
           </thead>
           <tbody>
               <?php foreach ($rows as $row):
                   $badgeClass = $row['is_active'] ? 'badge-success' : ($kind === 'post' ? 'badge-warning' : 'badge-muted');
               ?>
               <tr>
                   <td><?= (int)$row['sort_order'] ?></td>
                   <td>
                       <div class="table-cell-primary">
                           <?php if (!empty($row['image'])): ?>
                               <img class="table-thumb" src="<?= adminEscape(siteImage($row['image'], '../')) ?>" alt="">
                           <?php elseif (!empty($row['icon'])): ?>
                               <span class="table-icon-box"><i data-lucide="<?= adminEscape($row['icon']) ?>" aria-hidden="true"></i></span>
                           <?php endif; ?>
                           <div>
                               <strong><?= adminEscape($row['title']) ?></strong>
                               <span class="table-cell-sub">/<?= adminEscape($row['slug']) ?></span>
                           </div>
                       </div>
                   </td>
                   <td><span class="badge <?= $badgeClass ?>"><?= adminEscape($status[$row['is_active']]) ?></span></td>
                   <td>
                       <div class="table-actions">
                           <a class="button button-sm" href="<?= adminEscape($activePage) ?>&amp;edit=<?= (int)$row['id'] ?>" title="Edit"><i data-lucide="pencil" aria-hidden="true"></i><span>Edit</span></a>
                           <form method="post" action="<?= adminEscape($activePage) ?>" onsubmit="return confirm('Delete this record permanently?');">
                               <?php siteEditorToken(); ?><input type="hidden" name="id" value="<?= (int)$row['id'] ?>">
                               <button class="button button-sm button-danger" name="action" value="delete" title="Delete"><i data-lucide="trash-2" aria-hidden="true"></i><span>Delete</span></button>
                           </form>
                       </div>
                   </td>
               </tr>
               <?php endforeach; ?>
           </tbody>
       </table>
   </div>
   <?php else: ?>
   <div class="empty-state">
       <h3><?= $pgState['q'] !== '' || $pgState['status'] !== 'all' ? 'No matching records found' : 'No ' . adminEscape(strtolower($pageTitle)) . ' yet' ?></h3>
       <p><?= $pgState['q'] !== '' || $pgState['status'] !== 'all' ? 'Try adjusting your search or status filter.' : 'Create your first ' . adminEscape(strtolower($singular)) . ' to display it on the website.' ?></p>
   </div>
   <?php endif; ?>
   <?php adminPaginationFooter($activePage, $pgState, $pgMeta, strtolower($pageTitle)); ?>
</section>
<?php endif; ?>

<?php else: ?>
<nav class="cms-breadcrumb" aria-label="Breadcrumb">
    <a href="<?= adminEscape($activePage) ?>"><?= adminEscape($pageTitle) ?></a>
    <span aria-hidden="true">/</span>
    <span><?= $id ? 'Edit ' . adminEscape($singular) : 'Add ' . adminEscape($singular) ?></span>
</nav>
<div class="cms-page-header">
    <div class="cms-page-header-copy">
        <h1><?= $id ? 'Edit ' . adminEscape($singular) : 'Add ' . adminEscape($singular) ?></h1>
        <p><?= adminEscape($catalogDesc) ?></p>
    </div>
    <div class="cms-page-header-actions">
        <?php if ($id): ?>
            <span class="badge <?= $values['is_active'] ? 'badge-success' : ($kind === 'post' ? 'badge-warning' : 'badge-muted') ?>"><?= adminEscape($status[$values['is_active']]) ?></span>
        <?php endif; ?>
        <span class="badge badge-warning unsaved-pill" data-unsaved-badge hidden>Unsaved changes</span>
        <a class="button button-sm" href="<?= adminEscape($catalogUrl) ?>" target="_blank" rel="noopener">View on Website</a>
        <a class="button button-sm" href="<?= adminEscape($activePage) ?>">All <?= adminEscape($pageTitle) ?></a>
    </div>
</div>
<?php siteEditorMessages($siteEditorError,$siteEditorNotice); if ($db): ?>
<?php
$primaryFields = [];
$homeFields = [];
$visibilityFields = [];
foreach ($fields as $field => $def) {
    if (strpos($field, 'home_') === 0) {
        $homeFields[$field] = $def;
    } elseif (in_array($field, ['sort_order', 'is_active', 'show_home', 'show_listing', 'is_concept', 'published_on'], true)) {
        $visibilityFields[$field] = $def;
    } else {
        $primaryFields[$field] = $def;
    }
}
?>
<section class="panel">
  <form method="post" class="admin-form" action="<?= adminEscape($activePage) ?>" data-track-dirty>
    <?php siteEditorToken(); ?><input type="hidden" name="id" value="<?= $id ?>">
    <fieldset class="field-group">
        <legend>Content &amp; Details</legend>
        <div class="form-grid-2">
            <?php foreach ($primaryFields as $field => [$label,$type]) {
                $value = (strpos($field,'social_') === 0) ? ($extra[$field] ?? '') : ($values[$field] ?? '');
                siteEditorField($field,$label,(string)$value,$type,in_array($field,['title','slug'],true), $fieldHints[$field] ?? '');
            } ?>
        </div>
    </fieldset>
    <?php if ($visibilityFields): ?>
    <fieldset class="field-group">
        <legend>Visibility &amp; Publishing</legend>
        <div class="form-grid-3">
            <?php foreach ($visibilityFields as $field => [$label,$type]) {
                siteEditorField($field,$label,(string)($values[$field] ?? ''),$type,$field === 'sort_order', $fieldHints[$field] ?? '');
            } ?>
        </div>
    </fieldset>
    <?php endif; ?>
    <?php if ($homeFields): ?>
    <details class="cms-accordion">
        <summary>Homepage Card Overrides (Optional) <span class="badge badge-muted"><?= count($homeFields) ?> fields</span></summary>
        <div class="form-grid-2">
            <?php foreach ($homeFields as $field => [$label,$type]) {
                siteEditorField($field,$label,(string)($extra[$field] ?? ''),$type,false, $fieldHints[$field] ?? '');
            } ?>
        </div>
    </details>
    <?php endif; ?>
    <?php if ($kind === 'project'): ?>
      <details class="cms-accordion"><summary>Project Screenshots (Optional Gallery)</summary>
      <div class="form-grid-2">
      <?php foreach (range(1,8) as $slot) { siteEditorField('screenshot_' . $slot,'Screenshot ' . $slot,$shots[$slot-1] ?? '','image'); } ?>
      </div>
      </details>
    <?php endif; ?>
    <?php foreach ($extra ?? [] as $field => $value): if (strpos($field,'detail_') !== 0 && $field !== 'intro') { continue; } ?>
       <?php siteEditorField($field,$field === 'intro' ? 'Detail page introduction' : 'Detail field ' . substr($field,7),(string)$value,'textarea'); ?>
    <?php endforeach; ?>
    <div class="form-actions form-actions-sticky">
      <button class="button button-primary" type="submit">Save Changes</button>
      <a class="button" href="<?= adminEscape($activePage) ?>">Cancel</a>
      <a class="button" href="<?= adminEscape($catalogUrl) ?>" target="_blank" rel="noopener">View on Website</a>
    </div>
  </form>
</section>
<?php endif; ?>
<?php endif; require __DIR__ . '/private/layout-footer.php'; ?>
