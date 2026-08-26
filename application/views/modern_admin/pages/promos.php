<?php $e = $editing; ?>
<div class="ma-grid-2">
<section class="ma-panel ma-form-panel">
<div class="ma-panel-head"><div><p class="ma-kicker"><?php echo $e ? 'Edit promotion' : 'New promotion'; ?></p><h2><?php echo $e ? html_escape($e->title) : 'Add promotion'; ?></h2></div><?php if ($e): ?><a class="ma-link" href="<?php echo site_url('admin/promos'); ?>">Cancel edit</a><?php endif; ?></div>
<form method="post" enctype="multipart/form-data" action="<?php echo site_url('admin/promos/save'); ?>" class="ma-form">
<input type="hidden" name="id" value="<?php echo $e ? (int) $e->ID : 0; ?>">
<label><span>Internal name *</span><input name="name" maxlength="100" required value="<?php echo $e ? html_escape($e->name) : ''; ?>"><small>Short category/name used by the promo card.</small></label>
<label><span>Public title *</span><input name="title" maxlength="100" required value="<?php echo $e ? html_escape($e->title) : ''; ?>"></label>
<label><span>Promo summary</span><textarea name="detail" rows="8"><?php echo $e ? html_escape($e->detail) : ''; ?></textarea><small>Optional. If blank, the public page uses text items from Promo Mechanics below.</small></label>
<label><span>Main promo image <?php echo $e ? '' : '*'; ?></span><input type="file" name="main_image" accept="image/png,image/jpeg,image/gif" <?php echo $e ? '' : 'required'; ?>><?php if ($e && $e->img_home): ?><small>Current: <?php echo html_escape($e->img_home); ?></small><?php endif; ?></label>
<label><span>Background/detail image</span><input type="file" name="background_image" accept="image/png,image/jpeg,image/gif"><?php if ($e && $e->img_bg): ?><small>Current: <?php echo html_escape($e->img_bg); ?></small><?php endif; ?></label>
<label><span>Google form URL</span><input name="google_form" placeholder="https://..." value="<?php echo $e ? html_escape($e->google_form) : ''; ?>"></label>
<label><span>Promo form / external URL</span><input name="promo_form" placeholder="https://..." value="<?php echo $e ? html_escape($e->promo_form) : ''; ?>"></label>
<div class="ma-check-row"><label class="ma-check"><input type="checkbox" name="display" value="1"<?php echo !$e || $e->display ? ' checked' : ''; ?>><span>Publish promo</span></label><label class="ma-check"><input type="checkbox" name="expired" value="1"<?php echo $e && $e->expired ? ' checked' : ''; ?>><span>Expired / archived</span></label></div>
<button class="ma-btn ma-btn-primary" type="submit"><?php echo $e ? 'Save Changes' : 'Add Promotion'; ?></button>
</form>
</section>
<section class="ma-panel">
<div class="ma-panel-head"><div><p class="ma-kicker">Database: promo</p><h2>Promotion library</h2></div><span class="ma-count"><?php echo count($items); ?> records</span></div>
<div class="ma-list">
<?php foreach ($items as $item): ?>
<article class="ma-media-row">
<div class="ma-thumb"><?php if ($item->img_home): ?><img src="<?php echo base_url('assets/img/promo/' . rawurlencode(basename($item->img_home))); ?>" alt=""><?php endif; ?></div>
<div class="ma-media-copy"><div class="ma-row-title"><strong><?php echo html_escape($item->title); ?></strong><?php if ($item->expired): ?><span class="ma-status archived">Archived</span><?php else: ?><span class="ma-status <?php echo $item->display ? 'on' : 'off'; ?>"><?php echo $item->display ? 'Published' : 'Hidden'; ?></span><?php endif; ?></div><p><?php echo html_escape($item->name); ?></p><small><?php echo html_escape(character_limiter(trim(strip_tags($item->detail)), 90)); ?></small></div>
<div class="ma-row-actions"><a class="ma-btn ma-btn-small" href="<?php echo site_url('admin/promos') . '?edit=' . (int) $item->ID; ?>">Edit</a><form method="post" action="<?php echo site_url('admin/promos/toggle/' . (int) $item->ID); ?>"><button class="ma-btn ma-btn-small ma-btn-ghost" type="submit"><?php echo $item->display ? 'Hide' : 'Publish'; ?></button></form><form method="post" action="<?php echo site_url('admin/promos/archive/' . (int) $item->ID); ?>" data-confirm="<?php echo $item->expired ? 'Restore this promotion?' : 'Archive this promotion? It will be hidden from the public site.'; ?>"><button class="ma-btn ma-btn-small ma-btn-ghost" type="submit"><?php echo $item->expired ? 'Restore' : 'Archive'; ?></button></form></div>
</article>
<?php endforeach; ?>
<?php if (!$items): ?><p class="ma-empty">No promotion records yet.</p><?php endif; ?>
</div>
</section>
</div>

<?php if ($e): ?>
<section class="ma-panel" style="margin-top:20px">
<div class="ma-panel-head"><div><p class="ma-kicker">Database: promomechanics</p><h2>Promo mechanics for <?php echo html_escape($e->title); ?></h2></div><span class="ma-count"><?php echo count($mechanics); ?> items</span></div>
<div class="ma-mechanics-grid">
<div>
<?php if ($mechanics): ?><div class="ma-list">
<?php foreach ($mechanics as $mechanic): ?>
<article class="ma-mechanic-row"><div><span class="ma-status on"><?php echo html_escape($mechanic->type); ?></span><p><?php echo html_escape(character_limiter(trim(strip_tags(html_entity_decode($mechanic->mechanics, ENT_QUOTES, 'UTF-8'))), 180)); ?></p><?php if ($mechanic->url): ?><small><?php echo html_escape($mechanic->url); ?></small><?php endif; ?></div><form method="post" action="<?php echo site_url('admin/promos/mechanics/delete/' . (int) $e->ID . '/' . (int) $mechanic->ID); ?>" data-confirm="Remove this mechanic?"><button class="ma-btn ma-btn-small ma-btn-ghost" type="submit">Remove</button></form></article>
<?php endforeach; ?></div><?php else: ?><p class="ma-empty">No mechanics yet. The modern promo page falls back to the promo detail field.</p><?php endif; ?>
</div>
<form method="post" action="<?php echo site_url('admin/promos/mechanics/save'); ?>" class="ma-form ma-subform">
<input type="hidden" name="promo_id" value="<?php echo (int) $e->ID; ?>">
<label><span>Type</span><select name="type"><option value="text">Text</option><option value="link">Link</option><option value="img">Image reference</option></select></label>
<label><span>Mechanics / label</span><textarea name="mechanics" rows="5" placeholder="Promo mechanics text"></textarea></label>
<label><span>URL or image filename</span><input name="url" placeholder="https://... or promo_image.jpg"></label>
<button class="ma-btn ma-btn-primary" type="submit">Add Mechanic</button>
</form>
</div>
</section>
<?php endif; ?>
