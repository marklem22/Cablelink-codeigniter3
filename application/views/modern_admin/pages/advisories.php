<?php
$items = isset($items) ? $items : array();
$editing = isset($editing) ? $editing : null;
$details = isset($details) ? $details : array();
$detail_editing = isset($detail_editing) ? $detail_editing : null;
$search = isset($search) ? $search : '';
$status_filter = isset($status_filter) ? $status_filter : '';
?>
<section class="ma-panel">
  <div class="ma-panel-head"><div><p class="ma-kicker">Database: advisory</p><h2>Advisories</h2></div><span class="ma-count"><?php echo (int)$pagination['total']; ?> records</span></div>
  <form class="ma-toolbar" method="get" action="<?php echo site_url('admin/advisories'); ?>"><label class="ma-toolbar-field"><span class="sr-only">Search advisories</span><input type="search" name="search" value="<?php echo html_escape($search); ?>" placeholder="Search advisory titles..."></label><label class="ma-toolbar-field"><span class="sr-only">Filter status</span><select name="status"><option value="">All statuses</option><option value="live"<?php echo $status_filter === 'live' ? ' selected' : ''; ?>>Live</option><option value="hidden"<?php echo $status_filter === 'hidden' ? ' selected' : ''; ?>>Hidden</option></select></label><div class="ma-toolbar-actions"><button class="ma-btn" type="submit">Filter</button><?php if ($search !== '' || $status_filter !== ''): ?><a class="ma-btn ma-btn-secondary" href="<?php echo site_url('admin/advisories'); ?>">Clear</a><?php endif; ?></div></form>
  <?php if (!$items): ?><p class="ma-empty">No advisories match this view.</p><?php else: ?><div class="ma-table-wrap"><table class="ma-table"><thead><tr><th>Image</th><th>Advisory</th><th>Card summary</th><th>Details</th><th>Status</th><th>Actions</th></tr></thead><tbody><?php foreach ($items as $item): ?><tr><td><div class="ma-thumb"><?php if (trim((string)$item->img_name_bg) !== ''): ?><img loading="lazy" decoding="async" src="<?php echo base_url('assets/img/advisory/' . rawurlencode($item->img_name_bg)); ?>" alt=""><?php endif; ?></div></td><td><strong><?php echo html_escape(character_limiter(strip_tags((string)$item->title), 78)); ?></strong></td><td><?php echo html_escape(character_limiter(strip_tags((string)$item->under_title), 120)); ?></td><td><?php echo (int)$item->detail_count; ?> rows</td><td><span class="ma-status <?php echo (int)$item->display === 1 ? 'on' : 'off'; ?>"><?php echo (int)$item->display === 1 ? 'Live' : 'Hidden'; ?></span></td><td><div class="ma-row-actions"><a class="ma-btn ma-btn-small" href="<?php echo site_url('admin/advisories') . '?edit=' . (int)$item->ID; ?>">Edit</a><form method="post" action="<?php echo site_url('admin/advisories/toggle/' . (int)$item->ID); ?>"><button class="ma-btn ma-btn-small" type="submit"><?php echo (int)$item->display === 1 ? 'Hide' : 'Show'; ?></button></form></div></td></tr><?php endforeach; ?></tbody></table></div><?php endif; ?>
  <?php $this->load->view('modern_admin/partials/pagination', array('pagination' => $pagination)); ?>
</section>

<?php $this->load->view('modern_admin/partials/drawer_start', array('drawer_id' => 'advisory-editor', 'drawer_kicker' => 'Advisory record', 'drawer_title' => $editing ? 'Edit advisory' : 'Add advisory', 'drawer_open' => (bool)$editing)); ?>
<form class="ma-form" method="post" enctype="multipart/form-data" action="<?php echo site_url('admin/advisories/save'); ?>">
  <input type="hidden" name="id" value="<?php echo $editing ? (int)$editing->ID : 0; ?>">
  <label>Title<textarea name="title" rows="3" required><?php echo $editing ? html_escape($editing->title) : ''; ?></textarea></label>
  <label>Under title <small>Shown on the advisory card.</small><textarea name="under_title" rows="3"><?php echo $editing ? html_escape($editing->under_title) : ''; ?></textarea></label>
  <?php $advisory_text = ''; foreach ($details as $detail) $advisory_text .= ($advisory_text === '' ? '' : "\n\n") . $detail->detail; if ($advisory_text === '' && $editing) $advisory_text = (string) $editing->under_title; ?>
  <label>Advisory text <small>Shown after visitors select Learn more.</small><textarea name="advisory_text" rows="10" required><?php echo html_escape($advisory_text); ?></textarea></label>
  <label>Short / SEO title<input type="text" name="s_title" maxlength="255" value="<?php echo $editing ? html_escape($editing->s_title) : ''; ?>"></label>
  <?php $advisory_type = $editing && isset($editing->advisory_type) ? $editing->advisory_type : 'channel'; ?>
  <label>Advisory type<select name="advisory_type" required><option value="channel"<?php echo $advisory_type === 'channel' ? ' selected' : ''; ?>>Channel Advisory</option><option value="service"<?php echo $advisory_type === 'service' ? ' selected' : ''; ?>>Service Advisory</option></select><small>Used by the public advisories filter.</small></label>
  <label>Advisory image<input type="file" name="advisory_image" accept="image/png,image/jpeg,image/gif"><small><?php echo $editing && trim((string)$editing->img_name_bg) !== '' ? 'Current: ' . html_escape($editing->img_name_bg) : 'Stored in assets/img/advisory/'; ?></small></label>
  <label class="ma-check"><input type="checkbox" name="display" value="1"<?php echo $editing && (int)$editing->display === 1 ? ' checked' : ''; ?>>Visible on website</label>
  <button class="ma-btn ma-btn-primary" type="submit"><?php echo $editing ? 'Save advisory' : 'Add advisory'; ?></button>
</form>
<?php $this->load->view('modern_admin/partials/drawer_end'); ?>
