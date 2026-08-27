<?php
$e = isset($editing) ? $editing : null;
$items = isset($items) ? $items : array();
$search = isset($search) ? $search : '';
$status_filter = isset($status_filter) ? $status_filter : '';
?>
<section class="ma-panel">
  <div class="ma-panel-head"><div><p class="ma-kicker">Database: tvc</p><h2>TVC library</h2></div><span class="ma-count"><?php echo (int)$pagination['total']; ?> records</span></div>
  <form class="ma-toolbar" method="get" action="<?php echo site_url('admin/tvc'); ?>">
    <label class="ma-toolbar-field"><span class="sr-only">Search TVCs</span><input type="search" name="search" value="<?php echo html_escape($search); ?>" placeholder="Search video filenames..."></label>
    <label class="ma-toolbar-field"><span class="sr-only">Filter by status</span><select name="status"><option value="">All statuses</option><option value="live"<?php echo $status_filter === 'live' ? ' selected' : ''; ?>>Published</option><option value="hidden"<?php echo $status_filter === 'hidden' ? ' selected' : ''; ?>>Hidden</option></select></label>
    <div class="ma-toolbar-actions"><button class="ma-btn" type="submit">Filter</button><?php if ($search !== '' || $status_filter !== ''): ?><a class="ma-btn ma-btn-secondary" href="<?php echo site_url('admin/tvc'); ?>">Clear</a><?php endif; ?></div>
  </form>
  <?php if (!$items): ?><p class="ma-empty">No TVC records match this view.</p><?php else: ?>
  <div class="ma-table-wrap"><table class="ma-table"><thead><tr><th>Type</th><th>Commercial</th><th>Video file</th><th>Date</th><th>Status</th><th>Actions</th></tr></thead><tbody>
    <?php foreach ($items as $item): ?><tr><td><div class="ma-video-thumb ma-video-placeholder" aria-hidden="true"><span>MP4</span></div></td><td><strong><?php echo html_escape(ucwords(preg_replace('/[_-]+/', ' ', pathinfo($item->Path, PATHINFO_FILENAME)))); ?></strong></td><td><?php echo html_escape($item->Path); ?></td><td><?php echo !empty($item->Date) ? html_escape($item->Date) : '&mdash;'; ?></td><td><span class="ma-status <?php echo $item->display ? 'on' : 'off'; ?>"><?php echo $item->display ? 'Published' : 'Hidden'; ?></span></td><td><div class="ma-row-actions"><a class="ma-btn ma-btn-small" href="<?php echo site_url('admin/tvc') . '?edit=' . (int)$item->ID; ?>">Replace</a><form method="post" action="<?php echo site_url('admin/tvc/toggle/' . (int)$item->ID); ?>"><button class="ma-btn ma-btn-small ma-btn-ghost" type="submit"><?php echo $item->display ? 'Hide' : 'Publish'; ?></button></form></div></td></tr><?php endforeach; ?>
  </tbody></table></div>
  <?php endif; ?>
  <?php $this->load->view('modern_admin/partials/pagination', array('pagination' => $pagination)); ?>
</section>

<?php $this->load->view('modern_admin/partials/drawer_start', array('drawer_id' => 'tvc-editor', 'drawer_kicker' => 'TVC record', 'drawer_title' => $e ? 'Replace commercial' : 'Upload commercial', 'drawer_open' => (bool)$e)); ?>
<form method="post" enctype="multipart/form-data" action="<?php echo site_url('admin/tvc/save'); ?>" class="ma-form">
  <input type="hidden" name="id" value="<?php echo $e ? (int)$e->ID : 0; ?>">
  <label><span>MP4 video <?php echo $e ? '' : '*'; ?></span><input type="file" name="video_file" accept="video/mp4" <?php echo $e ? '' : 'required'; ?>><?php if ($e && $e->Path): ?><small>Current: <?php echo html_escape($e->Path); ?></small><?php endif; ?><small>Stored in <code>assets/img/tvc/</code>; the database stores only the filename.</small></label>
  <label class="ma-check"><input type="checkbox" name="display" value="1"<?php echo !$e || $e->display ? ' checked' : ''; ?>><span>Publish this TVC</span></label>
  <button class="ma-btn ma-btn-primary" type="submit"><?php echo $e ? 'Save changes' : 'Upload TVC'; ?></button>
</form>
<div class="ma-note ma-note-top"><strong>Filename-based titles:</strong> the existing <code>tvc</code> table has no title column, so the modern website converts each filename into a readable title.</div>
<?php $this->load->view('modern_admin/partials/drawer_end'); ?>
