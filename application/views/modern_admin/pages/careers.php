<?php
$editing = isset($editing) ? $editing : null;
$items = isset($items) ? $items : array();
$descriptions = isset($descriptions) ? $descriptions : array();
?>
<div class="ma-grid-2">
<section class="ma-panel ma-form-panel">
  <div class="ma-panel-head">
    <div><p class="ma-kicker">Database: careers</p><h2><?php echo $editing ? 'Edit vacancy' : 'Add vacancy'; ?></h2></div>
    <?php if ($editing): ?><a class="ma-link" href="<?php echo site_url('admin/careers'); ?>">Cancel edit</a><?php endif; ?>
  </div>
  <?php echo form_open('admin/careers/save', array('class' => 'ma-form')); ?>
    <input type="hidden" name="id" value="<?php echo $editing ? (int)$editing->ID : 0; ?>">
    <label>Job title<input type="text" name="job_title" required maxlength="100" value="<?php echo html_escape($editing ? $editing->job_title : ''); ?>"></label>
    <label>Location<input type="text" name="location" required maxlength="100" value="<?php echo html_escape($editing ? $editing->location : ''); ?>"></label>
    <label>Department<input type="text" name="department" required maxlength="100" value="<?php echo html_escape($editing ? $editing->department : ''); ?>"></label>
    <div class="ma-field-row">
      <label>Gender
        <select name="gender">
          <?php foreach (array('Female / Male','Male','Female') as $gender): ?>
          <option value="<?php echo html_escape($gender); ?>" <?php echo $editing && $editing->gender === $gender ? 'selected' : ''; ?>><?php echo html_escape($gender); ?></option>
          <?php endforeach; ?>
        </select>
      </label>
      <label>Age / age range<input type="text" name="age" maxlength="50" value="<?php echo html_escape($editing ? $editing->age : ''); ?>"></label>
    </div>
    <label>Course / education<textarea name="course" rows="4"><?php echo html_escape($editing ? $editing->course : ''); ?></textarea></label>
    <label>Experience / requirements<textarea name="experience" rows="5"><?php echo html_escape($editing ? $editing->experience : ''); ?></textarea></label>
    <label class="ma-check"><input type="checkbox" name="featured" value="1" <?php echo (!$editing || (int)$editing->featured === 1) ? 'checked' : ''; ?>> Show on modern Careers page</label>
    <button class="ma-btn ma-btn-primary" type="submit"><?php echo $editing ? 'Save vacancy' : 'Add vacancy'; ?></button>
  <?php echo form_close(); ?>

  <?php if ($editing): ?>
  <div class="ma-subform ma-subform-spaced">
    <strong>Job descriptions</strong>
    <?php if ($descriptions): ?>
      <div class="ma-mini-list">
      <?php foreach ($descriptions as $description): ?>
        <div class="ma-mechanic-row">
          <p><?php echo nl2br(html_escape(strip_tags((string)$description->detail))); ?></p>
          <?php echo form_open('admin/careers/descriptions/delete/' . (int)$editing->ID . '/' . (int)$description->ID, array('data-confirm' => 'Remove this job description?')); ?>
            <button class="ma-btn ma-btn-small" type="submit">Remove</button>
          <?php echo form_close(); ?>
        </div>
      <?php endforeach; ?>
      </div>
    <?php else: ?><p class="ma-empty">No child descriptions yet.</p><?php endif; ?>
    <?php echo form_open('admin/careers/descriptions/save', array('class' => 'ma-form ma-form-spaced')); ?>
      <input type="hidden" name="career_id" value="<?php echo (int)$editing->ID; ?>">
      <label>Add job description<textarea name="detail" rows="3" required></textarea></label>
      <button class="ma-btn" type="submit">Add description</button>
    <?php echo form_close(); ?>
  </div>
  <?php endif; ?>
</section>

<section class="ma-panel">
  <div class="ma-panel-head"><div><p class="ma-kicker">Public jobs</p><h2>Career records</h2></div><span class="ma-count"><?php echo count($items); ?> records</span></div>
  <?php if (!$items): ?><p class="ma-empty">No career records found.</p><?php else: ?>
  <div class="ma-list">
  <?php foreach ($items as $item): ?>
    <div class="ma-media-row ma-media-row-no-thumb">
      <div class="ma-media-copy">
        <div class="ma-row-title"><strong><?php echo html_escape($item->job_title); ?></strong><span class="ma-status <?php echo (int)$item->featured === 1 ? 'on' : 'off'; ?>"><?php echo (int)$item->featured === 1 ? 'Featured' : 'Hidden'; ?></span></div>
        <p><?php echo html_escape($item->department); ?> · <?php echo html_escape($item->location); ?></p>
        <small><?php echo html_escape($item->gender); ?><?php if (trim((string)$item->age) !== ''): ?> · <?php echo html_escape($item->age); ?><?php endif; ?></small>
      </div>
      <div class="ma-row-actions"><a class="ma-btn ma-btn-small" href="<?php echo site_url('admin/careers') . '?edit=' . (int)$item->ID; ?>">Edit</a></div>
    </div>
  <?php endforeach; ?>
  </div>
  <?php endif; ?>
</section>
</div>
