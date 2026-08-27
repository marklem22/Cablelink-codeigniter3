<?php
$items = isset($items) ? $items : array();
$editing = isset($editing) ? $editing : null;
$search = isset($search) ? $search : '';
$category_filter = isset($category_filter) ? $category_filter : '';
$status_filter = isset($status_filter) ? $status_filter : '';
$categories = array('bank' => 'Bank', 'payment-center' => 'Payment Center', 'e-wallet' => 'E-Wallet', 'other' => 'Other');
?>
<section class="ma-panel">
  <div class="ma-panel-head"><div><p class="ma-kicker">Database: payment_partners</p><h2>Payment partners</h2></div><span class="ma-count"><?php echo (int)$pagination['total']; ?> records</span></div>
  <form class="ma-toolbar" method="get" action="<?php echo site_url('admin/payment-partners'); ?>"><label class="ma-toolbar-field"><span class="sr-only">Search partners</span><input type="search" name="search" value="<?php echo html_escape($search); ?>" placeholder="Search partners, slugs, or URLs..."></label><label class="ma-toolbar-field"><span class="sr-only">Filter category</span><select name="category"><option value="">All categories</option><?php foreach ($categories as $value => $label): ?><option value="<?php echo $value; ?>"<?php echo $category_filter === $value ? ' selected' : ''; ?>><?php echo $label; ?></option><?php endforeach; ?></select></label><label class="ma-toolbar-field"><span class="sr-only">Filter status</span><select name="status"><option value="">All statuses</option><option value="live"<?php echo $status_filter === 'live' ? ' selected' : ''; ?>>Live</option><option value="hidden"<?php echo $status_filter === 'hidden' ? ' selected' : ''; ?>>Hidden</option></select></label><div class="ma-toolbar-actions"><button class="ma-btn" type="submit">Filter</button><?php if ($search !== '' || $category_filter !== '' || $status_filter !== ''): ?><a class="ma-btn ma-btn-secondary" href="<?php echo site_url('admin/payment-partners'); ?>">Clear</a><?php endif; ?></div></form>
  <?php if (!$items): ?><p class="ma-empty">No payment partners match this view.</p><?php else: ?><div class="ma-table-wrap"><table class="ma-table"><thead><tr><th>Partner</th><th>Category</th><th>Logo / order</th><th>Website</th><th>Status</th><th>Actions</th></tr></thead><tbody><?php foreach ($items as $item): ?><tr><td><strong><?php echo html_escape($item->name); ?></strong></td><td><span class="ma-pill"><?php echo html_escape(isset($categories[$item->category]) ? $categories[$item->category] : $item->category); ?></span></td><td><?php echo html_escape($item->logo); ?><small class="ma-table-sub">Order <?php echo (int)$item->display_order; ?></small></td><td><?php if (trim((string)$item->url) !== ''): ?><a class="ma-link" href="<?php echo html_escape($item->url); ?>" target="_blank" rel="noopener">Open website</a><?php else: ?>&mdash;<?php endif; ?></td><td><span class="ma-status <?php echo (int)$item->display === 1 ? 'on' : 'off'; ?>"><?php echo (int)$item->display === 1 ? 'Live' : 'Hidden'; ?></span></td><td><div class="ma-row-actions"><a class="ma-btn ma-btn-small" href="<?php echo site_url('admin/payment-partners') . '?edit=' . (int)$item->ID; ?>">Edit</a><form method="post" action="<?php echo site_url('admin/payment-partners/toggle/' . (int)$item->ID); ?>"><button class="ma-btn ma-btn-small" type="submit"><?php echo (int)$item->display === 1 ? 'Hide' : 'Show'; ?></button></form><form method="post" data-confirm="Delete this payment partner?" action="<?php echo site_url('admin/payment-partners/delete/' . (int)$item->ID); ?>"><button class="ma-btn ma-btn-small ma-btn-danger" type="submit">Delete</button></form></div></td></tr><?php endforeach; ?></tbody></table></div><?php endif; ?>
  <?php $this->load->view('modern_admin/partials/pagination', array('pagination' => $pagination)); ?>
</section>

<?php $this->load->view('modern_admin/partials/drawer_start', array('drawer_id' => 'payment-partner-editor', 'drawer_kicker' => 'Payment facility', 'drawer_title' => $editing ? 'Edit payment partner' : 'Add payment partner', 'drawer_open' => (bool)$editing)); ?>
<?php echo form_open_multipart('admin/payment-partners/save', array('class' => 'ma-form')); ?>
  <input type="hidden" name="id" value="<?php echo $editing ? (int)$editing->ID : 0; ?>">
  <div class="ma-editor-tabs" data-admin-tabs>
    <div class="ma-career-tablist ma-editor-tablist" role="tablist" aria-label="Payment partner editor sections">
      <button class="ma-career-tab is-active" type="button" role="tab" aria-selected="true" aria-controls="payment-panel-details" data-admin-tab="details">Details</button>
      <button class="ma-career-tab" type="button" role="tab" aria-selected="false" aria-controls="payment-panel-instructions" data-admin-tab="instructions" tabindex="-1">Instructions &amp; link</button>
      <button class="ma-career-tab" type="button" role="tab" aria-selected="false" aria-controls="payment-panel-publishing" data-admin-tab="publishing" tabindex="-1">Publishing</button>
    </div>
    <section class="ma-editor-tab-panel is-active" id="payment-panel-details" role="tabpanel" data-admin-panel="details">
      <label>Name<input type="text" name="name" required maxlength="150" value="<?php echo html_escape($editing ? $editing->name : ''); ?>"></label>
      <label>Slug<input type="text" name="slug" required maxlength="150" value="<?php echo html_escape($editing ? $editing->slug : ''); ?>" placeholder="bdo"></label>
      <label>Category<select name="category"><?php foreach ($categories as $value => $label): ?><option value="<?php echo $value; ?>"<?php echo $editing && $editing->category === $value ? ' selected' : ''; ?>><?php echo $label; ?></option><?php endforeach; ?></select></label>
      <label>Logo path<input type="text" name="logo" value="<?php echo html_escape($editing ? $editing->logo : ''); ?>" placeholder="remittance/bdo.png"><small>Keep an existing relative path, or upload a replacement.</small></label>
      <label>Upload logo<input type="file" name="logo_file" accept="image/*"></label>
    </section>
    <section class="ma-editor-tab-panel" id="payment-panel-instructions" role="tabpanel" data-admin-panel="instructions" hidden>
      <label>Instructions / HTML<textarea name="instructions" rows="12"><?php echo html_escape($editing ? $editing->instructions : ''); ?></textarea><small>Existing legacy payment instructions may contain HTML.</small></label>
      <label>External URL<input type="url" name="url" maxlength="500" value="<?php echo html_escape($editing ? $editing->url : ''); ?>"></label>
    </section>
    <section class="ma-editor-tab-panel" id="payment-panel-publishing" role="tabpanel" data-admin-panel="publishing" hidden>
      <div class="ma-field-row"><label>Display order<input type="number" name="display_order" value="<?php echo $editing ? (int)$editing->display_order : 0; ?>"></label><label class="ma-check"><input type="checkbox" name="display" value="1"<?php echo !$editing || (int)$editing->display === 1 ? ' checked' : ''; ?>>Visible</label></div>
    </section>
  </div>
  <button class="ma-btn ma-btn-primary" type="submit"><?php echo $editing ? 'Save partner' : 'Add partner'; ?></button>
<?php echo form_close(); ?>
<?php $this->load->view('modern_admin/partials/drawer_end'); ?>
