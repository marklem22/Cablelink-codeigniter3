<?php
$items = isset($items) ? $items : array();
$editing = isset($editing) ? $editing : null;
$subarea_area = isset($subarea_area) ? $subarea_area : null;
$subareas = isset($subareas) ? $subareas : array();
$subarea_editing = isset($subarea_editing) ? $subarea_editing : null;
$search = isset($search) ? $search : '';
$dwelling_filter = isset($dwelling_filter) ? $dwelling_filter : '';
$status_filter = isset($status_filter) ? $status_filter : '';
?>
<section class="ma-panel">
  <div class="ma-panel-head">
    <div><p class="ma-kicker">Database: areas</p><h2>Service areas</h2></div>
    <span class="ma-count"><?php echo (int)$pagination['total']; ?> areas</span>
  </div>

  <form class="ma-toolbar" method="get" action="<?php echo site_url('admin/service-areas'); ?>">
    <label class="ma-toolbar-field"><span class="sr-only">Search service areas</span><input type="search" name="search" value="<?php echo html_escape($search); ?>" placeholder="Search areas or regions..."></label>
    <label class="ma-toolbar-field"><span class="sr-only">Filter dwelling type</span><select name="dwelling"><option value="">All dwelling types</option><option value="all"<?php echo $dwelling_filter === 'all' ? ' selected' : ''; ?>>All</option><option value="sdu"<?php echo $dwelling_filter === 'sdu' ? ' selected' : ''; ?>>SDU</option><option value="mdu"<?php echo $dwelling_filter === 'mdu' ? ' selected' : ''; ?>>MDU</option></select></label>
    <label class="ma-toolbar-field"><span class="sr-only">Filter status</span><select name="status"><option value="">All statuses</option><option value="live"<?php echo $status_filter === 'live' ? ' selected' : ''; ?>>Live</option><option value="hidden"<?php echo $status_filter === 'hidden' ? ' selected' : ''; ?>>Hidden</option></select></label>
    <div class="ma-toolbar-actions"><button class="ma-btn" type="submit">Filter</button><?php if ($search !== '' || $dwelling_filter !== '' || $status_filter !== ''): ?><a class="ma-btn ma-btn-secondary" href="<?php echo site_url('admin/service-areas'); ?>">Clear</a><?php endif; ?></div>
  </form>

  <?php if (!$items): ?>
    <p class="ma-empty">No service areas match this view.</p>
  <?php else: ?>
    <div class="ma-table-wrap"><table class="ma-table"><thead><tr><th>Area</th><th>Region / dwelling</th><th>Sub-areas</th><th>Service availability</th><th>Status</th><th>Actions</th></tr></thead><tbody>
      <?php foreach ($items as $item): ?><tr><td><strong><?php echo html_escape($item->name); ?></strong></td><td><?php echo !empty($item->region_name) ? html_escape($item->region_name) : html_escape($item->dwelling_type); ?></td><td><?php echo (int)$item->subarea_count; ?></td><td><?php if (isset($item->iblaze_available)): ?>I-Blaze <?php echo (int)$item->iblaze_available ? 'Yes' : 'No'; ?><small class="ma-table-sub">FiberLink <?php echo (int)$item->fiberlink_available ? 'Yes' : 'No'; ?></small><?php else: ?>&mdash;<?php endif; ?></td><td><?php if (isset($item->display)): ?><span class="ma-status <?php echo (int)$item->display === 1 ? 'on' : 'off'; ?>"><?php echo (int)$item->display === 1 ? 'Live' : 'Hidden'; ?></span><?php else: ?>&mdash;<?php endif; ?></td><td><div class="ma-row-actions"><a class="ma-btn ma-btn-small" href="<?php echo site_url('admin/service-areas') . '?subareas=' . (int)$item->ID; ?>">Sub-areas</a><a class="ma-btn ma-btn-small" href="<?php echo site_url('admin/service-areas') . '?edit=' . (int)$item->ID; ?>">Edit</a><?php if (isset($item->display)): ?><form method="post" action="<?php echo site_url('admin/service-areas/toggle/' . (int)$item->ID); ?>"><button class="ma-btn ma-btn-small" type="submit"><?php echo (int)$item->display === 1 ? 'Hide' : 'Show'; ?></button></form><?php endif; ?></div></td></tr><?php endforeach; ?>
    </tbody></table></div>
  <?php endif; ?>
  <?php $this->load->view('modern_admin/partials/pagination', array('pagination' => $pagination)); ?>
</section>

<?php $this->load->view('modern_admin/partials/drawer_start', array(
  'drawer_id' => 'service-area-editor',
  'drawer_kicker' => 'Coverage area',
  'drawer_title' => $editing ? 'Edit service area' : 'Add service area',
  'drawer_open' => (bool)$editing,
)); ?>
<?php echo form_open('admin/service-areas/save', array('class' => 'ma-form')); ?>
  <input type="hidden" name="id" value="<?php echo $editing ? (int)$editing->ID : 0; ?>">
  <div class="ma-editor-tabs" data-admin-tabs>
    <div class="ma-career-tablist ma-editor-tablist" role="tablist" aria-label="Service area editor sections">
      <button class="ma-career-tab is-active" type="button" role="tab" aria-selected="true" aria-controls="area-panel-details" data-admin-tab="details">Area details</button>
      <button class="ma-career-tab" type="button" role="tab" aria-selected="false" aria-controls="area-panel-coverage" data-admin-tab="coverage" tabindex="-1">Map &amp; availability</button>
    </div>
    <section class="ma-editor-tab-panel is-active" id="area-panel-details" role="tabpanel" data-admin-panel="details">
  <label>Area name<input type="text" name="name" required maxlength="100" value="<?php echo html_escape($editing ? $editing->name : ''); ?>"></label>
  <label>Region / notes<input type="text" name="region_name" maxlength="100" value="<?php echo html_escape($editing && isset($editing->region_name) ? $editing->region_name : ''); ?>"></label>
  <div class="ma-field-row">
    <label>Dwelling type<select name="dwelling_type"><?php foreach (array('all' => 'All','sdu' => 'SDU','mdu' => 'MDU') as $value => $label): ?><option value="<?php echo $value; ?>"<?php echo $editing && $editing->dwelling_type === $value ? ' selected' : ''; ?>><?php echo $label; ?></option><?php endforeach; ?></select></label>
    <label>Rate scope<select name="type_of_new_rate"><option value="entire"<?php echo !$editing || $editing->type_of_new_rate === 'entire' ? ' selected' : ''; ?>>Entire area</option><option value="selected"<?php echo $editing && $editing->type_of_new_rate === 'selected' ? ' selected' : ''; ?>>Selected sub-areas</option></select></label>
  </div>
    </section>
    <section class="ma-editor-tab-panel" id="area-panel-coverage" role="tabpanel" data-admin-panel="coverage" hidden>
  <div class="ma-field-row"><label>Latitude<input type="number" step="0.0000001" name="latitude" value="<?php echo html_escape($editing && isset($editing->latitude) ? $editing->latitude : ''); ?>"></label><label>Longitude<input type="number" step="0.0000001" name="longitude" value="<?php echo html_escape($editing && isset($editing->longitude) ? $editing->longitude : ''); ?>"></label></div>
  <div class="ma-check-row"><label class="ma-check"><input type="checkbox" name="iblaze_available" value="1"<?php echo !$editing || !isset($editing->iblaze_available) || (int)$editing->iblaze_available === 1 ? ' checked' : ''; ?>>I-Blaze</label><label class="ma-check"><input type="checkbox" name="fiberlink_available" value="1"<?php echo $editing && isset($editing->fiberlink_available) && (int)$editing->fiberlink_available === 1 ? ' checked' : ''; ?>>FiberLink</label><label class="ma-check"><input type="checkbox" name="display" value="1"<?php echo !$editing || !isset($editing->display) || (int)$editing->display === 1 ? ' checked' : ''; ?>>Visible</label></div>
  <label>Display order<input type="number" name="display_order" value="<?php echo $editing && isset($editing->display_order) ? (int)$editing->display_order : 0; ?>"></label>
    </section>
  </div>
  <button class="ma-btn ma-btn-primary" type="submit"><?php echo $editing ? 'Save area' : 'Add area'; ?></button>
<?php echo form_close(); ?>
<?php $this->load->view('modern_admin/partials/drawer_end'); ?>

<?php $this->load->view('modern_admin/partials/drawer_start', array(
  'drawer_id' => 'service-subareas-editor',
  'drawer_kicker' => 'Database: newratesareas',
  'drawer_title' => $subarea_area ? 'Sub-areas for ' . $subarea_area->name : 'Manage sub-areas',
  'drawer_open' => (bool)$subarea_area,
)); ?>
<?php if ($subarea_area): ?>
  <div class="ma-subarea-stack">
    <div class="ma-subarea-summary"><span class="ma-count"><?php echo count($subareas); ?> records</span><p>Manage the developments or sub-areas that belong to this service area without leaving the list page.</p></div>
    <div class="ma-mini-list ma-subarea-list">
      <?php if (!$subareas): ?><p class="ma-empty">No sub-areas have been added yet.</p><?php endif; ?>
      <?php foreach ($subareas as $sub): ?>
        <article class="ma-answer-row">
          <strong><?php echo html_escape($sub->name); ?></strong>
          <div class="ma-row-actions">
            <a class="ma-btn ma-btn-small" href="<?php echo site_url('admin/service-areas') . '?subareas=' . (int)$subarea_area->ID . '&edit_subarea=' . (int)$sub->ID; ?>">Edit</a>
            <form method="post" data-confirm="Delete this sub-area?" action="<?php echo site_url('admin/service-areas/subareas/delete/' . (int)$subarea_area->ID . '/' . (int)$sub->ID); ?>"><button class="ma-btn ma-btn-small ma-btn-danger" type="submit">Delete</button></form>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
    <?php echo form_open('admin/service-areas/subareas/save', array('class' => 'ma-form ma-subform')); ?>
      <input type="hidden" name="area_id" value="<?php echo (int)$subarea_area->ID; ?>">
      <input type="hidden" name="id" value="<?php echo $subarea_editing ? (int)$subarea_editing->ID : 0; ?>">
      <label>Sub-area / development<input type="text" name="name" required value="<?php echo html_escape($subarea_editing ? $subarea_editing->name : ''); ?>" placeholder="e.g. Filinvest City"></label>
      <div class="ma-row-actions">
        <?php if ($subarea_editing): ?><a class="ma-btn ma-btn-secondary" href="<?php echo site_url('admin/service-areas') . '?subareas=' . (int)$subarea_area->ID; ?>">Cancel edit</a><?php endif; ?>
        <button class="ma-btn ma-btn-primary" type="submit"><?php echo $subarea_editing ? 'Save sub-area' : 'Add sub-area'; ?></button>
      </div>
    <?php echo form_close(); ?>
  </div>
<?php endif; ?>
<?php $this->load->view('modern_admin/partials/drawer_end'); ?>
