<?php $e = $editing; ?>
<div class="ma-grid-2">
<section class="ma-panel ma-form-panel">
<div class="ma-panel-head"><div><p class="ma-kicker"><?php echo $e ? 'Edit TVC' : 'New TVC'; ?></p><h2><?php echo $e ? html_escape($e->Path) : 'Upload commercial'; ?></h2></div><?php if ($e): ?><a class="ma-link" href="<?php echo site_url('admin/tvc'); ?>">Cancel edit</a><?php endif; ?></div>
<form method="post" enctype="multipart/form-data" action="<?php echo site_url('admin/tvc/save'); ?>" class="ma-form">
<input type="hidden" name="id" value="<?php echo $e ? (int) $e->ID : 0; ?>">
<label><span>MP4 video <?php echo $e ? '' : '*'; ?></span><input type="file" name="video_file" accept="video/mp4" <?php echo $e ? '' : 'required'; ?>><?php if ($e && $e->Path): ?><small>Current: <?php echo html_escape($e->Path); ?></small><?php endif; ?><small>Stored in <code>assets/img/tvc/</code>. Database stores only the filename.</small></label>
<label class="ma-check"><input type="checkbox" name="display" value="1"<?php echo !$e || $e->display ? ' checked' : ''; ?>><span>Publish this TVC</span></label>
<button class="ma-btn ma-btn-primary" type="submit"><?php echo $e ? 'Save Changes' : 'Upload TVC'; ?></button>
</form>
<div class="ma-note"><strong>Why there is no title field:</strong> the current <code>tvc</code> table has only ID, Path, display, and Date. The modern website converts the filename into a readable title automatically.</div>
</section>
<section class="ma-panel">
<div class="ma-panel-head"><div><p class="ma-kicker">Database: tvc</p><h2>TVC library</h2></div><span class="ma-count"><?php echo count($items); ?> records</span></div>
<div class="ma-list">
<?php foreach ($items as $item): ?>
<article class="ma-media-row">
<div class="ma-video-thumb"><video muted preload="metadata"><source src="<?php echo base_url('assets/img/tvc/' . rawurlencode(basename($item->Path))); ?>#t=1" type="video/mp4"></video></div>
<div class="ma-media-copy"><div class="ma-row-title"><strong><?php echo html_escape(ucwords(preg_replace('/[_-]+/', ' ', pathinfo($item->Path, PATHINFO_FILENAME)))); ?></strong><span class="ma-status <?php echo $item->display ? 'on' : 'off'; ?>"><?php echo $item->display ? 'Published' : 'Hidden'; ?></span></div><p><?php echo html_escape($item->Path); ?></p><small><?php echo !empty($item->Date) ? html_escape($item->Date) : ''; ?></small></div>
<div class="ma-row-actions"><a class="ma-btn ma-btn-small" href="<?php echo site_url('admin/tvc') . '?edit=' . (int) $item->ID; ?>">Replace</a><form method="post" action="<?php echo site_url('admin/tvc/toggle/' . (int) $item->ID); ?>"><button class="ma-btn ma-btn-small ma-btn-ghost" type="submit"><?php echo $item->display ? 'Hide' : 'Publish'; ?></button></form></div>
</article>
<?php endforeach; ?>
<?php if (!$items): ?><p class="ma-empty">No TVC records yet.</p><?php endif; ?>
</div>
</section>
</div>
