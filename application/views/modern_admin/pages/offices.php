<?php
$editing = isset($editing) ? $editing : null;
$items = isset($items) ? $items : array();
$search = isset($search) ? $search : '';
$current_work_days = $editing ? trim((string) $editing->work_days) : '';
$current_work_hours = $editing ? trim((string) $editing->work_hours) : '';
$weekday_options = array(
  '' => 'Select day',
  'Monday' => 'Monday',
  'Tuesday' => 'Tuesday',
  'Wednesday' => 'Wednesday',
  'Thursday' => 'Thursday',
  'Friday' => 'Friday',
  'Saturday' => 'Saturday',
  'Sunday' => 'Sunday',
);
$work_day_from_options = array('' => 'From day') + array_slice($weekday_options, 1, null, true);
$work_day_to_options = array('' => 'To day') + array_slice($weekday_options, 1, null, true);
$work_hour_options = array(
  '' => 'Select work hours',
  '8:00 AM – 5:00 PM' => '8:00 AM – 5:00 PM',
  '8:00 AM – 6:00 PM' => '8:00 AM – 6:00 PM',
  '9:00 AM – 5:00 PM' => '9:00 AM – 5:00 PM',
  '9:00 AM – 6:00 PM' => '9:00 AM – 6:00 PM',
  '24 hours' => '24 hours',
);
if ($current_work_hours !== '' && !isset($work_hour_options[$current_work_hours])) $work_hour_options[$current_work_hours] = $current_work_hours;
$work_time_options = array(
  '' => 'Select time',
  '1:00 AM' => '1:00 AM', '2:00 AM' => '2:00 AM', '3:00 AM' => '3:00 AM',
  '4:00 AM' => '4:00 AM', '5:00 AM' => '5:00 AM',
  '6:00 AM' => '6:00 AM', '7:00 AM' => '7:00 AM', '8:00 AM' => '8:00 AM',
  '9:00 AM' => '9:00 AM', '10:00 AM' => '10:00 AM', '11:00 AM' => '11:00 AM',
  '12:00 PM' => '12:00 PM', '1:00 PM' => '1:00 PM', '2:00 PM' => '2:00 PM',
  '3:00 PM' => '3:00 PM', '4:00 PM' => '4:00 PM', '5:00 PM' => '5:00 PM',
  '6:00 PM' => '6:00 PM', '7:00 PM' => '7:00 PM', '8:00 PM' => '8:00 PM',
  '9:00 PM' => '9:00 PM',
);
$work_hour_from_options = array('' => 'From time') + array_slice($work_time_options, 1, null, true);
$work_hour_to_options = array('' => 'To time') + array_slice($work_time_options, 1, null, true);

$work_day_aliases = array(
  'mon' => 'Monday', 'monday' => 'Monday',
  'tue' => 'Tuesday', 'tues' => 'Tuesday', 'tuesday' => 'Tuesday',
  'wed' => 'Wednesday', 'wednesday' => 'Wednesday',
  'thu' => 'Thursday', 'thur' => 'Thursday', 'thurs' => 'Thursday', 'thursday' => 'Thursday',
  'fri' => 'Friday', 'friday' => 'Friday',
  'sat' => 'Saturday', 'saturday' => 'Saturday',
  'sun' => 'Sunday', 'sunday' => 'Sunday',
);
$work_day_from = '';
$work_day_to = '';
if (strtolower($current_work_days) === 'daily') {
  $work_day_from = 'Monday';
  $work_day_to = 'Sunday';
} elseif ($current_work_days !== '') {
  $work_day_range = preg_split('/\s*[-\x{2013}\x{2014}]\s*/u', $current_work_days);
  if (count($work_day_range) === 2) {
    $work_day_from_key = strtolower(trim($work_day_range[0]));
    $work_day_to_key = strtolower(trim($work_day_range[1]));
    $work_day_from = isset($work_day_aliases[$work_day_from_key]) ? $work_day_aliases[$work_day_from_key] : '';
    $work_day_to = isset($work_day_aliases[$work_day_to_key]) ? $work_day_aliases[$work_day_to_key] : '';
  } else {
    $work_day_single_key = strtolower(trim($current_work_days));
    $work_day_from = isset($work_day_aliases[$work_day_single_key]) ? $work_day_aliases[$work_day_single_key] : '';
    $work_day_to = $work_day_from;
  }
}

$work_hour_from = '';
$work_hour_to = '';
if ($current_work_hours !== '') {
  $work_hour_range = preg_split('/\s*[-\x{2013}\x{2014}]\s*/u', $current_work_hours);
  if (count($work_hour_range) === 2) {
    $work_hour_from_candidate = trim($work_hour_range[0]);
    $work_hour_to_candidate = trim($work_hour_range[1]);
    $work_hour_from = isset($work_time_options[$work_hour_from_candidate]) ? $work_hour_from_candidate : '';
    $work_hour_to = isset($work_time_options[$work_hour_to_candidate]) ? $work_hour_to_candidate : '';
  }
}
?>
<section class="ma-panel">
  <div class="ma-panel-head"><div><p class="ma-kicker">Database: offices</p><h2>Office records</h2></div><span class="ma-count"><?php echo (int)$pagination['total']; ?> records</span></div>
  <form class="ma-toolbar" method="get" action="<?php echo site_url('admin/offices'); ?>"><label class="ma-toolbar-field"><span class="sr-only">Search offices</span><input type="search" name="search" value="<?php echo html_escape($search); ?>" placeholder="Search offices, codes, or addresses..."></label><?php if ($search !== ''): ?><div class="ma-toolbar-actions"><a class="ma-btn ma-btn-secondary" href="<?php echo site_url('admin/offices'); ?>">Clear</a></div><?php endif; ?></form>
  <?php if (!$items): ?><p class="ma-empty">No office records match this view.</p><?php else: ?><div class="ma-table-wrap"><table class="ma-table"><thead><tr><th>Office</th><th>Code</th><th>Address</th><th>Schedule</th><th>Contact</th><th>Action</th></tr></thead><tbody><?php foreach ($items as $item): ?><tr><td><strong><?php echo html_escape($item->name); ?></strong></td><td><?php echo trim((string)$item->code) !== '' ? html_escape($item->code) : '&mdash;'; ?></td><td><?php echo html_escape(strip_tags((string)$item->address)); ?></td><td><?php echo html_escape(trim((string)$item->work_days . ' ' . (string)$item->work_hours)); ?></td><td><?php echo trim((string)$item->Phone) !== '' ? html_escape($item->Phone) : '&mdash;'; ?></td><td><a class="ma-btn ma-btn-small" href="<?php echo site_url('admin/offices') . '?edit=' . (int)$item->ID; ?>">Edit</a></td></tr><?php endforeach; ?></tbody></table></div><?php endif; ?>
  <?php $this->load->view('modern_admin/partials/pagination', array('pagination' => $pagination)); ?>
</section>

<?php $this->load->view('modern_admin/partials/drawer_start', array('drawer_id' => 'office-editor', 'drawer_kicker' => 'Office record', 'drawer_title' => $editing ? 'Edit office' : 'Add office', 'drawer_class' => 'ma-modal-office-editor', 'drawer_open' => (bool)$editing)); ?>
<?php echo form_open('admin/offices/save', array('class' => 'ma-form')); ?>
  <input type="hidden" name="id" value="<?php echo $editing ? (int)$editing->ID : 0; ?>">
  <div class="ma-office-editor-layout" data-office-coordinate-editor>
    <div class="ma-office-editor-controls">
      <div class="ma-editor-tabs" data-admin-tabs>
        <div class="ma-career-tablist ma-editor-tablist" role="tablist" aria-label="Office editor sections">
          <button class="ma-career-tab is-active" type="button" role="tab" aria-selected="true" aria-controls="office-panel-details" data-admin-tab="details">Details</button>
          <button class="ma-career-tab" type="button" role="tab" aria-selected="false" aria-controls="office-panel-maps" data-admin-tab="maps" tabindex="-1">Maps &amp; directions</button>
        </div>
        <section class="ma-editor-tab-panel is-active" id="office-panel-details" role="tabpanel" data-admin-panel="details">
          <label>Office name<input type="text" name="name" required maxlength="100" value="<?php echo html_escape($editing ? $editing->name : ''); ?>"></label>
          <label>Code<input type="text" name="code" maxlength="50" value="<?php echo html_escape($editing ? $editing->code : ''); ?>"><small>Existing short code used by the legacy site.</small></label>
          <label>Address<textarea name="address" rows="3" required><?php echo html_escape($editing ? $editing->address : ''); ?></textarea></label>
          <label>Phone<input type="text" name="Phone" maxlength="20" value="<?php echo html_escape($editing ? $editing->Phone : ''); ?>"></label>
          <div class="ma-field-row"><label>From day<select name="work_day_from"><?php foreach ($work_day_from_options as $value => $label): ?><option value="<?php echo html_escape($value); ?>"<?php echo $value === '' ? ' disabled hidden' : ''; ?><?php echo $work_day_from === $value ? ' selected' : ''; ?>><?php echo html_escape($label); ?></option><?php endforeach; ?></select></label><label>To day<select name="work_day_to"><?php foreach ($work_day_to_options as $value => $label): ?><option value="<?php echo html_escape($value); ?>"<?php echo $value === '' ? ' disabled hidden' : ''; ?><?php echo $work_day_to === $value ? ' selected' : ''; ?>><?php echo html_escape($label); ?></option><?php endforeach; ?></select></label></div>
          <div class="ma-field-row"><label>From time<select name="work_hour_from"><?php foreach ($work_hour_from_options as $value => $label): ?><option value="<?php echo html_escape($value); ?>"<?php echo $value === '' ? ' disabled hidden' : ''; ?><?php echo $work_hour_from === $value ? ' selected' : ''; ?>><?php echo html_escape($label); ?></option><?php endforeach; ?></select></label><label>To time<select name="work_hour_to"><?php foreach ($work_hour_to_options as $value => $label): ?><option value="<?php echo html_escape($value); ?>"<?php echo $value === '' ? ' disabled hidden' : ''; ?><?php echo $work_hour_to === $value ? ' selected' : ''; ?>><?php echo html_escape($label); ?></option><?php endforeach; ?></select></label></div>
        </section>
        <section class="ma-editor-tab-panel" id="office-panel-maps" role="tabpanel" data-admin-panel="maps" hidden>
          <div class="ma-field-row"><label>Latitude<input type="number" step="any" min="-90" max="90" name="latitude" value="<?php echo html_escape($editing && isset($editing->latitude) && $editing->latitude !== null ? $editing->latitude : ''); ?>"><small>Example: 14.4803822</small></label><label>Longitude<input type="number" step="any" min="-180" max="180" name="longitude" value="<?php echo html_escape($editing && isset($editing->longitude) && $editing->longitude !== null ? $editing->longitude : ''); ?>"><small>Example: 120.9811340</small></label></div>
          <p class="ma-office-coordinate-help">Coordinates are used by the public office map. Existing map links remain available for directions and Street View.</p>
          <label>Google Maps embed / iframe<textarea name="google_map" rows="5"><?php echo html_escape($editing ? $editing->google_map : ''); ?></textarea></label>
          <label>View map URL<textarea name="view_map" rows="2"><?php echo html_escape($editing ? $editing->view_map : ''); ?></textarea></label>
          <label>Directions URL<textarea name="view_directions" rows="2"><?php echo html_escape($editing ? $editing->view_directions : ''); ?></textarea></label>
          <label>Street View URL<textarea name="view_street" rows="2"><?php echo html_escape($editing ? $editing->view_street : ''); ?></textarea></label>
        </section>
      </div>
    </div>
    <aside class="ma-office-map-preview-card" aria-label="Office location preview">
      <div class="ma-office-map-preview-head"><p class="ma-kicker">Location preview</p><h3>Office map</h3></div>
      <div class="ma-office-map-preview-map" data-office-map-preview></div>
      <div class="ma-office-map-preview-summary"><p class="ma-kicker">Selected office</p><strong data-office-preview-name><?php echo html_escape($editing ? $editing->name : 'Office location'); ?></strong><div class="ma-office-map-preview-details"><div><span>Address</span><p data-office-preview-address><?php echo html_escape($editing ? $editing->address : 'Enter an office address'); ?></p></div><div><span>Office hours</span><p data-office-preview-hours><?php echo html_escape($editing ? trim((string) $editing->work_days . ', ' . (string) $editing->work_hours, ', ') : 'Set working days and hours'); ?></p></div><div><span>Phone</span><p data-office-preview-phone><?php echo html_escape($editing && trim((string) $editing->Phone) !== '' ? $editing->Phone : 'Enter a phone number'); ?></p></div></div><small data-office-map-status>Enter valid latitude and longitude to preview the office location.</small></div>
    </aside>
  </div>
  <div class="ma-office-editor-actions">
    <button class="ma-btn ma-btn-secondary" type="button" data-admin-drawer-close>Cancel</button>
    <button class="ma-btn ma-btn-primary" type="submit"><?php echo $editing ? 'Save office' : 'Add office'; ?></button>
  </div>
<?php echo form_close(); ?>
<?php $this->load->view('modern_admin/partials/drawer_end'); ?>
