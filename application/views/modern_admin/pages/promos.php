<?php
$e = isset($editing) ? $editing : null;
$items = isset($items) ? $items : array();
$search = isset($search) ? $search : '';
$status_filter = isset($status_filter) ? $status_filter : '';
?>
<section class="ma-panel">
  <div class="ma-panel-head"><div><p class="ma-kicker">Database: promo</p><h2>Promotion library</h2></div><span class="ma-count"><?php echo (int)$pagination['total']; ?> records</span></div>
  <form class="ma-toolbar" method="get" action="<?php echo site_url('admin/promos'); ?>">
    <label class="ma-toolbar-field"><span class="sr-only">Search promotions</span><input type="search" name="search" value="<?php echo html_escape($search); ?>" placeholder="Search promotions..."></label>
    <label class="ma-toolbar-field"><span class="sr-only">Filter by status</span><select name="status"><option value="">All statuses</option><option value="live"<?php echo $status_filter === 'live' ? ' selected' : ''; ?>>Published</option><option value="hidden"<?php echo $status_filter === 'hidden' ? ' selected' : ''; ?>>Hidden</option><option value="archived"<?php echo $status_filter === 'archived' ? ' selected' : ''; ?>>Archived</option></select></label>
    <div class="ma-toolbar-actions"><button class="ma-btn" type="submit">Filter</button><?php if ($search !== '' || $status_filter !== ''): ?><a class="ma-btn ma-btn-secondary" href="<?php echo site_url('admin/promos'); ?>">Clear</a><?php endif; ?></div>
  </form>
  <?php if (!$items): ?><p class="ma-empty">No promotions match this view.</p><?php else: ?>
  <div class="ma-table-wrap"><table class="ma-table"><thead><tr><th>Preview</th><th>Promotion</th><th>Name</th><th>Summary</th><th>Status</th><th>Actions</th></tr></thead><tbody>
    <?php foreach ($items as $item): ?><tr><td><div class="ma-thumb"><?php if ($item->img_home): ?><img loading="lazy" decoding="async" src="<?php echo base_url('assets/img/promo/' . rawurlencode(basename($item->img_home))); ?>" alt=""><?php endif; ?></div></td><td><strong><?php echo html_escape($item->title); ?></strong></td><td><?php echo html_escape($item->name); ?></td><td><?php echo html_escape(character_limiter(trim(strip_tags($item->detail)), 90)); ?></td><td><?php if ($item->expired): ?><span class="ma-status archived">Archived</span><?php else: ?><span class="ma-status <?php echo $item->display ? 'on' : 'off'; ?>"><?php echo $item->display ? 'Published' : 'Hidden'; ?></span><?php endif; ?></td><td><div class="ma-row-actions"><a class="ma-btn ma-btn-small" href="<?php echo site_url('admin/promos') . '?edit=' . (int)$item->ID; ?>">Edit</a><form method="post" action="<?php echo site_url('admin/promos/toggle/' . (int)$item->ID); ?>"><button class="ma-btn ma-btn-small ma-btn-ghost" type="submit"><?php echo $item->display ? 'Hide' : 'Publish'; ?></button></form><form method="post" action="<?php echo site_url('admin/promos/archive/' . (int)$item->ID); ?>" data-confirm="<?php echo $item->expired ? 'Restore this promotion?' : 'Archive this promotion? It will be hidden from the public site.'; ?>"><button class="ma-btn ma-btn-small ma-btn-ghost" type="submit"><?php echo $item->expired ? 'Restore' : 'Archive'; ?></button></form></div></td></tr><?php endforeach; ?>
  </tbody></table></div>
  <?php endif; ?>
  <?php $this->load->view('modern_admin/partials/pagination', array('pagination' => $pagination)); ?>
</section>

<?php if ($e): ?>
<section class="ma-panel">
  <div class="ma-panel-head"><div><p class="ma-kicker">Database: promomechanics</p><h2>Mechanics for <?php echo html_escape($e->title); ?></h2></div><span class="ma-count"><?php echo count($mechanics); ?> items</span></div>
  <div class="ma-mechanics-grid"><div><?php if ($mechanics): ?><div class="ma-list"><?php foreach ($mechanics as $mechanic): ?><article class="ma-mechanic-row"><div><span class="ma-status on"><?php echo html_escape($mechanic->type); ?></span><p><?php echo html_escape(character_limiter(trim(strip_tags(html_entity_decode($mechanic->mechanics, ENT_QUOTES, 'UTF-8'))), 180)); ?></p><?php if ($mechanic->url): ?><small><?php echo html_escape($mechanic->url); ?></small><?php endif; ?></div><form method="post" action="<?php echo site_url('admin/promos/mechanics/delete/' . (int)$e->ID . '/' . (int)$mechanic->ID); ?>" data-confirm="Remove this mechanic?"><button class="ma-btn ma-btn-small ma-btn-danger" type="submit">Remove</button></form></article><?php endforeach; ?></div><?php else: ?><p class="ma-empty">No mechanics yet. The public page falls back to the promo summary.</p><?php endif; ?></div>
  <form method="post" action="<?php echo site_url('admin/promos/mechanics/save'); ?>" class="ma-form ma-subform"><input type="hidden" name="promo_id" value="<?php echo (int)$e->ID; ?>"><label><span>Type</span><select name="type"><option value="text">Text</option><option value="link">Link</option><option value="img">Image reference</option></select></label><label><span>Mechanics / label</span><textarea name="mechanics" rows="5"></textarea></label><label><span>URL or image filename</span><input name="url" placeholder="https://... or promo_image.jpg"></label><button class="ma-btn ma-btn-primary" type="submit">Add mechanic</button></form></div>
</section>
<?php endif; ?>

<?php $this->load->view('modern_admin/partials/drawer_start', array('drawer_id' => 'promo-editor', 'drawer_kicker' => 'Promotion', 'drawer_title' => $e ? 'Edit promotion' : 'Add promotion', 'drawer_open' => (bool)$e)); ?>
<form method="post" enctype="multipart/form-data" action="<?php echo site_url('admin/promos/save'); ?>" class="ma-form">
  <input type="hidden" name="id" value="<?php echo $e ? (int)$e->ID : 0; ?>">
  <div class="ma-editor-tabs" data-admin-tabs>
    <div class="ma-career-tablist ma-editor-tablist" role="tablist" aria-label="Promotion editor sections">
      <button class="ma-career-tab is-active" type="button" role="tab" aria-selected="true" aria-controls="promo-panel-content" data-admin-tab="content">Content</button>
      <button class="ma-career-tab" type="button" role="tab" aria-selected="false" aria-controls="promo-panel-media" data-admin-tab="media" tabindex="-1">Media &amp; links</button>
      <button class="ma-career-tab" type="button" role="tab" aria-selected="false" aria-controls="promo-panel-publishing" data-admin-tab="publishing" tabindex="-1">Publishing</button>
    </div>
    <section class="ma-editor-tab-panel is-active" id="promo-panel-content" role="tabpanel" data-admin-panel="content">
      <label><span>Internal name *</span><input name="name" maxlength="100" required value="<?php echo $e ? html_escape($e->name) : ''; ?>"><small>Short category/name used by the promo card.</small></label>
      <label><span>Public title *</span><input name="title" maxlength="100" required value="<?php echo $e ? html_escape($e->title) : ''; ?>"></label>
      <label><span>Promo summary</span><textarea name="detail" rows="7"><?php echo $e ? html_escape($e->detail) : ''; ?></textarea></label>
    </section>
    <section class="ma-editor-tab-panel" id="promo-panel-media" role="tabpanel" data-admin-panel="media" hidden>
      <label><span>Main promo image <?php echo $e ? '' : '*'; ?></span><input type="file" name="main_image" accept="image/png,image/jpeg,image/gif" <?php echo $e ? '' : 'required'; ?>><?php if ($e && $e->img_home): ?><small>Current: <?php echo html_escape($e->img_home); ?></small><?php endif; ?></label>
      <label><span>Background/detail image</span><input type="file" name="background_image" accept="image/png,image/jpeg,image/gif"><?php if ($e && $e->img_bg): ?><small>Current: <?php echo html_escape($e->img_bg); ?></small><?php endif; ?></label>
      <label><span>Google form URL</span><input name="google_form" placeholder="https://..." value="<?php echo $e ? html_escape($e->google_form) : ''; ?>"></label>
      <label><span>Promo form / external URL</span><input name="promo_form" placeholder="https://..." value="<?php echo $e ? html_escape($e->promo_form) : ''; ?>"></label>
    </section>
    <section class="ma-editor-tab-panel" id="promo-panel-publishing" role="tabpanel" data-admin-panel="publishing" hidden>
      <div class="ma-check-row"><label class="ma-check"><input type="checkbox" name="display" value="1"<?php echo !$e || $e->display ? ' checked' : ''; ?>><span>Publish promo</span></label><label class="ma-check"><input type="checkbox" name="expired" value="1"<?php echo $e && $e->expired ? ' checked' : ''; ?>><span>Expired / archived</span></label></div>
    </section>
  </div>
  <button class="ma-btn ma-btn-primary" type="submit"><?php echo $e ? 'Save changes' : 'Add promotion'; ?></button>
</form>
<?php $this->load->view('modern_admin/partials/drawer_end'); ?>
