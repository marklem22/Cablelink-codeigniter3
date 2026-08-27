<?php
$editing = isset($editing) ? $editing : null;
$items = isset($items) ? $items : array();
$search = isset($search) ? $search : '';
$status_filter = isset($status_filter) ? $status_filter : '';
?>
<section class="ma-panel">
  <div class="ma-panel-head"><div><p class="ma-kicker">Database: troubleshoot</p><h2>Troubleshooting guides</h2></div><span class="ma-count"><?php echo (int)$pagination['total']; ?> records</span></div>
  <form class="ma-toolbar" method="get" action="<?php echo site_url('admin/troubleshooting'); ?>"><label class="ma-toolbar-field"><span class="sr-only">Search guides</span><input type="search" name="search" value="<?php echo html_escape($search); ?>" placeholder="Search categories or files..."></label><label class="ma-toolbar-field"><span class="sr-only">Filter by status</span><select name="status"><option value="">All statuses</option><option value="live"<?php echo $status_filter === 'live' ? ' selected' : ''; ?>>Live</option><option value="hidden"<?php echo $status_filter === 'hidden' ? ' selected' : ''; ?>>Hidden</option></select></label><div class="ma-toolbar-actions"><button class="ma-btn" type="submit">Filter</button><?php if ($search !== '' || $status_filter !== ''): ?><a class="ma-btn ma-btn-secondary" href="<?php echo site_url('admin/troubleshooting'); ?>">Clear</a><?php endif; ?></div></form>
  <?php if (!$items): ?><p class="ma-empty">No troubleshooting guides match this view.</p><?php else: ?><div class="ma-table-wrap"><table class="ma-table"><thead><tr><th>Preview</th><th>Category</th><th>PDF</th><th>Video link</th><th>Status</th><th>Action</th></tr></thead><tbody><?php foreach ($items as $item): ?><tr><td><div class="ma-thumb"><?php if (trim((string)$item->Troubleshoot_img) !== ''): ?><img loading="lazy" decoding="async" src="<?php echo base_url('assets/pdf/' . rawurlencode($item->Troubleshoot_img)); ?>" alt=""><?php endif; ?></div></td><td><strong><?php echo html_escape($item->Category); ?></strong></td><td><?php echo trim((string)$item->PDF) !== '' ? html_escape($item->PDF) : '&mdash;'; ?></td><td><?php echo trim((string)$item->Youtube) !== '' ? html_escape(character_limiter(strip_tags((string)$item->Youtube), 90)) : '&mdash;'; ?></td><td><span class="ma-status <?php echo (int)$item->display === 1 ? 'on' : 'off'; ?>"><?php echo (int)$item->display === 1 ? 'Live' : 'Hidden'; ?></span></td><td><a class="ma-btn ma-btn-small" href="<?php echo site_url('admin/troubleshooting') . '?edit=' . (int)$item->ID; ?>">Edit</a></td></tr><?php endforeach; ?></tbody></table></div><?php endif; ?>
  <?php $this->load->view('modern_admin/partials/pagination', array('pagination' => $pagination)); ?>
</section>

<?php $this->load->view('modern_admin/partials/drawer_start', array('drawer_id' => 'troubleshooting-editor', 'drawer_kicker' => 'Support guide', 'drawer_title' => $editing ? 'Edit guide' : 'Add guide', 'drawer_open' => (bool)$editing)); ?>
<?php echo form_open_multipart('admin/troubleshooting/save', array('class' => 'ma-form')); ?>
  <input type="hidden" name="id" value="<?php echo $editing ? (int)$editing->ID : 0; ?>">
  <label>Category<select name="Category"><?php $current_category = $editing ? strtoupper(trim((string)$editing->Category)) : 'INTERNET'; ?><?php foreach (array('CABLE TV','INTERNET','OTHER') as $category): ?><option value="<?php echo $category; ?>"<?php echo $current_category === $category ? ' selected' : ''; ?>><?php echo $category; ?></option><?php endforeach; ?></select></label>
  <label>Guide image<input type="file" name="guide_image" accept="image/png,image/jpeg,image/gif"><small>Stored in <code>assets/pdf/</code> to match the legacy site. <?php if ($editing && trim((string)$editing->Troubleshoot_img) !== ''): ?>Current: <?php echo html_escape($editing->Troubleshoot_img); ?><?php endif; ?></small></label>
  <label>PDF<input type="file" name="guide_pdf" accept="application/pdf"><small><?php echo $editing && trim((string)$editing->PDF) !== '' ? 'Current: ' . html_escape($editing->PDF) : 'Optional.'; ?></small></label>
  <label>YouTube URL / embed value<textarea name="Youtube" rows="3"><?php echo html_escape($editing ? $editing->Youtube : ''); ?></textarea></label>
  <label class="ma-check"><input type="checkbox" name="display" value="1"<?php echo !$editing || (int)$editing->display === 1 ? ' checked' : ''; ?>> Display publicly</label>
  <button class="ma-btn ma-btn-primary" type="submit"><?php echo $editing ? 'Save guide' : 'Add guide'; ?></button>
<?php echo form_close(); ?>
<?php $this->load->view('modern_admin/partials/drawer_end'); ?>
