<?php $e = $editing; ?>
<div class="ma-grid-2">
<section class="ma-panel ma-form-panel">
<div class="ma-panel-head"><div><p class="ma-kicker"><?php echo $e ? 'Edit slide' : 'New slide'; ?></p><h2><?php echo $e ? html_escape($e->title ?: $e->name) : 'Add carousel slide'; ?></h2></div><?php if ($e): ?><a class="ma-link" href="<?php echo site_url('admin/carousel'); ?>">Cancel edit</a><?php endif; ?></div>
<form method="post" enctype="multipart/form-data" action="<?php echo site_url('admin/carousel/save'); ?>" class="ma-form">
<input type="hidden" name="id" value="<?php echo $e ? (int) $e->ID : 0; ?>">
<label><span>Name *</span><input name="name" maxlength="50" required value="<?php echo $e ? html_escape($e->name) : ''; ?>"></label>
<label><span>Title</span><input name="title" maxlength="100" value="<?php echo $e ? html_escape($e->title) : ''; ?>"></label>
<div class="ma-field-row"><label><span>Display order *</span><input name="display_order" type="number" required min="0" value="<?php echo $e ? (int) $e->display_order : 0; ?>"></label><label><span>Open link in</span><select name="banner_link_target"><option value="_self"<?php echo !$e || $e->banner_link_target !== '_blank' ? ' selected' : ''; ?>>Same tab</option><option value="_blank"<?php echo $e && $e->banner_link_target === '_blank' ? ' selected' : ''; ?>>New tab</option></select></label></div>
<label><span>Banner link</span><input name="banner_link" placeholder="plans or https://example.com" value="<?php echo $e ? html_escape($e->banner_link) : ''; ?>"><small>Relative links are routed through CodeIgniter. Full https:// links are kept external.</small></label>
<label><span>Desktop image <?php echo $e ? '' : '*'; ?></span><input type="file" name="desktop_image" accept="image/png,image/jpeg,image/gif" <?php echo $e ? '' : 'required'; ?>><?php if ($e && $e->img_name_bg): ?><small>Current: <?php echo html_escape($e->img_name_bg); ?></small><?php endif; ?></label>
<label><span>Mobile image</span><input type="file" name="mobile_image" accept="image/png,image/jpeg,image/gif"><?php if ($e && $e->img_name_sm): ?><small>Current: <?php echo html_escape($e->img_name_sm); ?></small><?php endif; ?></label>
<label class="ma-check"><input type="checkbox" name="display" value="1"<?php echo !$e || $e->display ? ' checked' : ''; ?>><span>Publish this slide</span></label>
<button class="ma-btn ma-btn-primary" type="submit"><?php echo $e ? 'Save Changes' : 'Add Slide'; ?></button>
</form>
</section>
<section class="ma-panel">
<div class="ma-panel-head"><div><p class="ma-kicker">Database: carousel</p><h2>Carousel slides</h2></div><span class="ma-count"><?php echo count($items); ?> records</span></div>
<div class="ma-list">
<?php foreach ($items as $item): ?>
<article class="ma-media-row">
<div class="ma-thumb ma-thumb-wide"><?php if ($item->img_name_bg): ?><img src="<?php echo base_url('assets/img/carousel/' . rawurlencode(basename($item->img_name_bg))); ?>" alt=""><?php endif; ?></div>
<div class="ma-media-copy"><div class="ma-row-title"><strong><?php echo html_escape($item->title ?: $item->name); ?></strong><span class="ma-status <?php echo $item->display ? 'on' : 'off'; ?>"><?php echo $item->display ? 'Published' : 'Hidden'; ?></span></div><p><?php echo html_escape($item->name); ?> · Order <?php echo (int) $item->display_order; ?></p><small><?php echo html_escape($item->img_name_bg); ?></small></div>
<div class="ma-row-actions"><a class="ma-btn ma-btn-small" href="<?php echo site_url('admin/carousel') . '?edit=' . (int) $item->ID; ?>">Edit</a><form method="post" action="<?php echo site_url('admin/carousel/toggle/' . (int) $item->ID); ?>"><button class="ma-btn ma-btn-small ma-btn-ghost" type="submit"><?php echo $item->display ? 'Hide' : 'Publish'; ?></button></form></div>
</article>
<?php endforeach; ?>
<?php if (!$items): ?><p class="ma-empty">No carousel records yet.</p><?php endif; ?>
</div>
</section>
</div>
