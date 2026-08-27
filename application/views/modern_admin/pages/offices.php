<?php
$editing = isset($editing) ? $editing : null;
$items = isset($items) ? $items : array();
$search = isset($search) ? $search : '';
?>
<section class="ma-panel">
  <div class="ma-panel-head"><div><p class="ma-kicker">Database: offices</p><h2>Office records</h2></div><span class="ma-count"><?php echo (int)$pagination['total']; ?> records</span></div>
  <form class="ma-toolbar" method="get" action="<?php echo site_url('admin/offices'); ?>"><label class="ma-toolbar-field"><span class="sr-only">Search offices</span><input type="search" name="search" value="<?php echo html_escape($search); ?>" placeholder="Search offices, codes, or addresses..."></label><div class="ma-toolbar-actions"><button class="ma-btn" type="submit">Search</button><?php if ($search !== ''): ?><a class="ma-btn ma-btn-secondary" href="<?php echo site_url('admin/offices'); ?>">Clear</a><?php endif; ?></div></form>
  <?php if (!$items): ?><p class="ma-empty">No office records match this view.</p><?php else: ?><div class="ma-table-wrap"><table class="ma-table"><thead><tr><th>Office</th><th>Code</th><th>Address</th><th>Schedule</th><th>Contact</th><th>Action</th></tr></thead><tbody><?php foreach ($items as $item): ?><tr><td><strong><?php echo html_escape($item->name); ?></strong></td><td><?php echo trim((string)$item->code) !== '' ? html_escape($item->code) : '&mdash;'; ?></td><td><?php echo html_escape(strip_tags((string)$item->address)); ?></td><td><?php echo html_escape(trim((string)$item->work_days . ' ' . (string)$item->work_hours)); ?></td><td><?php echo trim((string)$item->Phone) !== '' ? html_escape($item->Phone) : '&mdash;'; ?></td><td><a class="ma-btn ma-btn-small" href="<?php echo site_url('admin/offices') . '?edit=' . (int)$item->ID; ?>">Edit</a></td></tr><?php endforeach; ?></tbody></table></div><?php endif; ?>
  <?php $this->load->view('modern_admin/partials/pagination', array('pagination' => $pagination)); ?>
</section>

<?php $this->load->view('modern_admin/partials/drawer_start', array('drawer_id' => 'office-editor', 'drawer_kicker' => 'Office record', 'drawer_title' => $editing ? 'Edit office' : 'Add office', 'drawer_open' => (bool)$editing)); ?>
<?php echo form_open('admin/offices/save', array('class' => 'ma-form')); ?>
  <input type="hidden" name="id" value="<?php echo $editing ? (int)$editing->ID : 0; ?>">
  <div class="ma-editor-tabs" data-admin-tabs>
    <div class="ma-career-tablist ma-editor-tablist" role="tablist" aria-label="Office editor sections">
      <button class="ma-career-tab is-active" type="button" role="tab" aria-selected="true" aria-controls="office-panel-details" data-admin-tab="details">Details</button>
      <button class="ma-career-tab" type="button" role="tab" aria-selected="false" aria-controls="office-panel-maps" data-admin-tab="maps" tabindex="-1">Maps &amp; directions</button>
    </div>
    <section class="ma-editor-tab-panel is-active" id="office-panel-details" role="tabpanel" data-admin-panel="details">
  <label>Office name<input type="text" name="name" required maxlength="100" value="<?php echo html_escape($editing ? $editing->name : ''); ?>"></label>
  <label>Code<input type="text" name="code" maxlength="50" value="<?php echo html_escape($editing ? $editing->code : ''); ?>"><small>Existing short code used by the legacy site.</small></label>
  <label>Address<textarea name="address" rows="3" required><?php echo html_escape($editing ? $editing->address : ''); ?></textarea></label>
  <div class="ma-field-row"><label>Phone<input type="text" name="Phone" maxlength="20" value="<?php echo html_escape($editing ? $editing->Phone : ''); ?>"></label><label>Work days<input type="text" name="work_days" value="<?php echo html_escape($editing ? $editing->work_days : ''); ?>" placeholder="Mon – Fri"></label></div>
  <label>Work hours<input type="text" name="work_hours" value="<?php echo html_escape($editing ? $editing->work_hours : ''); ?>" placeholder="8:00 AM – 5:00 PM"></label>
    </section>
    <section class="ma-editor-tab-panel" id="office-panel-maps" role="tabpanel" data-admin-panel="maps" hidden>
  <label>Google Maps embed / iframe<textarea name="google_map" rows="5"><?php echo html_escape($editing ? $editing->google_map : ''); ?></textarea></label>
  <label>View map URL<textarea name="view_map" rows="2"><?php echo html_escape($editing ? $editing->view_map : ''); ?></textarea></label>
  <label>Directions URL<textarea name="view_directions" rows="2"><?php echo html_escape($editing ? $editing->view_directions : ''); ?></textarea></label>
  <label>Street View URL<textarea name="view_street" rows="2"><?php echo html_escape($editing ? $editing->view_street : ''); ?></textarea></label>
    </section>
  </div>
  <button class="ma-btn ma-btn-primary" type="submit"><?php echo $editing ? 'Save office' : 'Add office'; ?></button>
<?php echo form_close(); ?>
<?php $this->load->view('modern_admin/partials/drawer_end'); ?>
