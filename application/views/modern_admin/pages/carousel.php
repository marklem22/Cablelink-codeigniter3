<?php
$e = isset($editing) ? $editing : null;
$items = isset($items) ? $items : array();
$search = isset($search) ? $search : '';
$status_filter = isset($status_filter) ? $status_filter : '';
$published_date = isset($published_date) ? $published_date : '';
?>
<section class="ma-panel">
  <div class="ma-panel-head ma-panel-head--toolbar">
    <div><p class="ma-kicker">Database: carousel</p><h2>Carousel slides</h2></div>
    <form class="ma-toolbar" method="get" action="<?php echo site_url('admin/carousel'); ?>">
      <label class="ma-toolbar-field"><span class="sr-only">Search slides</span><input type="search" name="search" value="<?php echo html_escape($search); ?>" placeholder="Search slides..."></label>
      <label class="ma-toolbar-field"><span>Published date</span><input type="date" name="published_date" value="<?php echo html_escape($published_date); ?>"></label>
      <label class="ma-toolbar-field"><span class="sr-only">Filter by status</span><select name="status"><option value="">All statuses</option><option value="live"<?php echo $status_filter === 'live' ? ' selected' : ''; ?>>Published</option><option value="hidden"<?php echo $status_filter === 'hidden' ? ' selected' : ''; ?>>Hidden</option></select></label>
      <?php if ($search !== '' || $status_filter !== '' || $published_date !== ''): ?><div class="ma-toolbar-actions"><a class="ma-btn ma-btn-secondary" href="<?php echo site_url('admin/carousel'); ?>">Clear</a></div><?php endif; ?>
    </form>
    <span class="ma-count"><?php echo (int)$pagination['total']; ?> records</span>
  </div>
  <?php if (!$items): ?><p class="ma-empty">No carousel slides match this view.</p><?php else: ?>
  <div class="ma-table-wrap"><table class="ma-table"><thead><tr><th>Preview</th><th>Slide</th><th>Order</th><th>Image file</th><th>Published date</th><th>Status</th><th>Actions</th></tr></thead><tbody>
    <?php foreach ($items as $item): ?><tr>
      <td><div class="ma-thumb ma-thumb-wide"><?php if ($item->img_name_bg): ?><img loading="lazy" decoding="async" src="<?php echo base_url('assets/img/carousel/' . rawurlencode(basename($item->img_name_bg))); ?>" alt=""><?php endif; ?></div></td>
      <td><strong><?php echo html_escape($item->title ?: $item->name); ?></strong><small class="ma-table-sub"><?php echo html_escape($item->name); ?></small></td><td><?php echo (int)$item->display_order; ?></td><td><?php echo html_escape($item->img_name_bg); ?></td><td><?php echo !empty($item->date_updated) ? html_escape(date('M j, Y', strtotime($item->date_updated))) : '&mdash;'; ?></td><td><span class="ma-status <?php echo $item->display ? 'on' : 'off'; ?>"><?php echo $item->display ? 'Published' : 'Hidden'; ?></span></td>
      <td><div class="ma-row-actions"><a class="ma-btn ma-btn-small" href="<?php echo site_url('admin/carousel') . '?edit=' . (int)$item->ID; ?>">Edit</a><form method="post" action="<?php echo site_url('admin/carousel/toggle/' . (int)$item->ID); ?>"><button class="ma-btn ma-btn-small ma-btn-ghost" type="submit"><?php echo $item->display ? 'Hide' : 'Publish'; ?></button></form></div></td>
    </tr><?php endforeach; ?>
  </tbody></table></div>
  <?php endif; ?>
  <?php $this->load->view('modern_admin/partials/pagination', array('pagination' => $pagination)); ?>
</section>

<?php $this->load->view('modern_admin/partials/drawer_start', array('drawer_id' => 'carousel-editor', 'drawer_kicker' => 'Carousel slide', 'drawer_title' => $e ? 'Edit slide' : 'Add carousel slide', 'drawer_open' => (bool)$e)); ?>
<form method="post" enctype="multipart/form-data" action="<?php echo site_url('admin/carousel/save'); ?>" class="ma-form">
  <input type="hidden" name="id" value="<?php echo $e ? (int)$e->ID : 0; ?>">
  <div class="ma-editor-tabs" data-admin-tabs>
    <div class="ma-career-tablist ma-editor-tablist" role="tablist" aria-label="Carousel editor sections">
      <button class="ma-career-tab is-active" type="button" role="tab" aria-selected="true" aria-controls="carousel-panel-details" data-admin-tab="details">Details</button>
      <button class="ma-career-tab" type="button" role="tab" aria-selected="false" aria-controls="carousel-panel-media" data-admin-tab="media" tabindex="-1">Images &amp; publishing</button>
    </div>
    <section class="ma-editor-tab-panel is-active" id="carousel-panel-details" role="tabpanel" data-admin-panel="details">
      <label><span>Name *</span><input name="name" maxlength="50" required value="<?php echo $e ? html_escape($e->name) : ''; ?>"></label>
      <label><span>Title</span><input name="title" maxlength="100" value="<?php echo $e ? html_escape($e->title) : ''; ?>"></label>
      <div class="ma-field-row"><label><span>Display order *</span><input name="display_order" type="number" required min="0" value="<?php echo $e ? (int)$e->display_order : 0; ?>"></label><label><span>Open link in</span><select name="banner_link_target"><option value="_self"<?php echo !$e || $e->banner_link_target !== '_blank' ? ' selected' : ''; ?>>Same tab</option><option value="_blank"<?php echo $e && $e->banner_link_target === '_blank' ? ' selected' : ''; ?>>New tab</option></select></label></div>
      <label><span>Banner link</span><input name="banner_link" placeholder="plans or www.example.com" value="<?php echo $e ? html_escape($e->banner_link) : ''; ?>"><small>Relative links use CodeIgniter routes. Website domains are opened as external HTTPS links.</small></label>
    </section>
    <section class="ma-editor-tab-panel" id="carousel-panel-media" role="tabpanel" data-admin-panel="media" hidden>
      <label><span>Desktop image <?php echo $e ? '' : '*'; ?></span><input type="file" name="desktop_image" accept="image/png,image/jpeg,image/gif" <?php echo $e ? '' : 'required'; ?>><?php if ($e && $e->img_name_bg): ?><small>Current: <?php echo html_escape($e->img_name_bg); ?></small><?php endif; ?></label>
      <label><span>Mobile image</span><input type="file" name="mobile_image" accept="image/png,image/jpeg,image/gif"><?php if ($e && $e->img_name_sm): ?><small>Current: <?php echo html_escape($e->img_name_sm); ?></small><?php endif; ?></label>
      <label class="ma-check"><input type="checkbox" name="display" value="1"<?php echo !$e || $e->display ? ' checked' : ''; ?>><span>Publish this slide</span></label>
    </section>
  </div>
  <button class="ma-btn ma-btn-primary" type="submit"><?php echo $e ? 'Save changes' : 'Add slide'; ?></button>
</form>
<?php $this->load->view('modern_admin/partials/drawer_end'); ?>
