<?php
$editing = isset($editing) ? $editing : null;
$items = isset($items) ? $items : array();
?>
<div class="ma-grid-2">
<section class="ma-panel ma-form-panel">
  <div class="ma-panel-head">
    <div><p class="ma-kicker">Database: offices</p><h2><?php echo $editing ? 'Edit office' : 'Add office'; ?></h2></div>
    <?php if ($editing): ?><a class="ma-link" href="<?php echo site_url('admin/offices'); ?>">Cancel edit</a><?php endif; ?>
  </div>
  <?php echo form_open('admin/offices/save', array('class' => 'ma-form')); ?>
    <input type="hidden" name="id" value="<?php echo $editing ? (int)$editing->ID : 0; ?>">
    <label>Office name
      <input type="text" name="name" required maxlength="100" value="<?php echo html_escape($editing ? $editing->name : ''); ?>">
    </label>
    <label>Code
      <input type="text" name="code" maxlength="50" value="<?php echo html_escape($editing ? $editing->code : ''); ?>">
      <small>Existing short code used by the legacy site.</small>
    </label>
    <label>Address
      <textarea name="address" rows="3" required><?php echo html_escape($editing ? $editing->address : ''); ?></textarea>
    </label>
    <div class="ma-field-row">
      <label>Phone
        <input type="text" name="Phone" maxlength="20" value="<?php echo html_escape($editing ? $editing->Phone : ''); ?>">
      </label>
      <label>Work days
        <input type="text" name="work_days" value="<?php echo html_escape($editing ? $editing->work_days : ''); ?>" placeholder="Mon – Fri">
      </label>
    </div>
    <label>Work hours
      <input type="text" name="work_hours" value="<?php echo html_escape($editing ? $editing->work_hours : ''); ?>" placeholder="8:00 AM – 5:00 PM">
    </label>
    <label>Google Maps embed / iframe
      <textarea name="google_map" rows="5"><?php echo html_escape($editing ? $editing->google_map : ''); ?></textarea>
    </label>
    <label>View map URL
      <textarea name="view_map" rows="2"><?php echo html_escape($editing ? $editing->view_map : ''); ?></textarea>
    </label>
    <label>Directions URL
      <textarea name="view_directions" rows="2"><?php echo html_escape($editing ? $editing->view_directions : ''); ?></textarea>
    </label>
    <label>Street View URL
      <textarea name="view_street" rows="2"><?php echo html_escape($editing ? $editing->view_street : ''); ?></textarea>
    </label>
    <button class="ma-btn ma-btn-primary" type="submit"><?php echo $editing ? 'Save office' : 'Add office'; ?></button>
  <?php echo form_close(); ?>
</section>

<section class="ma-panel">
  <div class="ma-panel-head"><div><p class="ma-kicker">Public data</p><h2>Office records</h2></div><span class="ma-count"><?php echo count($items); ?> records</span></div>
  <?php if (!$items): ?>
    <p class="ma-empty">No office records found.</p>
  <?php else: ?>
    <div class="ma-list">
      <?php foreach ($items as $item): ?>
      <div class="ma-media-row ma-media-row-no-thumb">
        <div class="ma-media-copy">
          <div class="ma-row-title"><strong><?php echo html_escape($item->name); ?></strong><?php if (trim((string)$item->code) !== ''): ?><span class="ma-status on"><?php echo html_escape($item->code); ?></span><?php endif; ?></div>
          <p><?php echo html_escape(strip_tags((string)$item->address)); ?></p>
          <small><?php echo html_escape(trim((string)$item->work_days . ' ' . (string)$item->work_hours)); ?><?php if (trim((string)$item->Phone) !== ''): ?> · <?php echo html_escape($item->Phone); ?><?php endif; ?></small>
        </div>
        <div class="ma-row-actions"><a class="ma-btn ma-btn-small" href="<?php echo site_url('admin/offices') . '?edit=' . (int)$item->ID; ?>">Edit</a></div>
      </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</section>
</div>
