<?php
$editing = isset($editing) ? $editing : null;
$items = isset($items) ? $items : array();
?>
<div class="ma-grid-2">
<section class="ma-panel ma-form-panel">
  <div class="ma-panel-head">
    <div><p class="ma-kicker">Database: troubleshoot</p><h2><?php echo $editing ? 'Edit guide' : 'Add guide'; ?></h2></div>
    <?php if ($editing): ?><a class="ma-link" href="<?php echo site_url('admin/troubleshooting'); ?>">Cancel edit</a><?php endif; ?>
  </div>
  <?php echo form_open_multipart('admin/troubleshooting/save', array('class' => 'ma-form')); ?>
    <input type="hidden" name="id" value="<?php echo $editing ? (int)$editing->ID : 0; ?>">
    <label>Category
      <select name="Category">
        <?php $current_category = $editing ? strtoupper(trim((string)$editing->Category)) : 'INTERNET'; ?>
        <?php foreach (array('CABLE TV','INTERNET','OTHER') as $category): ?><option value="<?php echo $category; ?>" <?php echo $current_category === $category ? 'selected' : ''; ?>><?php echo $category; ?></option><?php endforeach; ?>
      </select>
    </label>
    <label>Guide image
      <input type="file" name="guide_image" accept="image/png,image/jpeg,image/gif">
      <small>Stored in <code>assets/pdf/</code> to match the legacy site. <?php if ($editing && trim((string)$editing->Troubleshoot_img) !== ''): ?>Current: <?php echo html_escape($editing->Troubleshoot_img); ?><?php endif; ?></small>
    </label>
    <label>PDF
      <input type="file" name="guide_pdf" accept="application/pdf">
      <small><?php if ($editing && trim((string)$editing->PDF) !== ''): ?>Current: <?php echo html_escape($editing->PDF); ?><?php else: ?>Optional.<?php endif; ?></small>
    </label>
    <label>YouTube URL / embed value
      <textarea name="Youtube" rows="3"><?php echo html_escape($editing ? $editing->Youtube : ''); ?></textarea>
    </label>
    <label class="ma-check"><input type="checkbox" name="display" value="1" <?php echo (!$editing || (int)$editing->display === 1) ? 'checked' : ''; ?>> Display publicly</label>
    <button class="ma-btn ma-btn-primary" type="submit"><?php echo $editing ? 'Save guide' : 'Add guide'; ?></button>
  <?php echo form_close(); ?>
</section>

<section class="ma-panel">
  <div class="ma-panel-head"><div><p class="ma-kicker">Support content</p><h2>Troubleshooting records</h2></div><span class="ma-count"><?php echo count($items); ?> records</span></div>
  <?php if (!$items): ?><p class="ma-empty">No troubleshooting records found.</p><?php else: ?>
  <div class="ma-list">
  <?php foreach ($items as $item): ?>
    <div class="ma-media-row">
      <div class="ma-thumb">
        <?php if (trim((string)$item->Troubleshoot_img) !== ''): ?><img src="<?php echo base_url('assets/pdf/' . rawurlencode($item->Troubleshoot_img)); ?>" alt=""><?php endif; ?>
      </div>
      <div class="ma-media-copy">
        <div class="ma-row-title"><strong><?php echo html_escape($item->Category); ?></strong><span class="ma-status <?php echo (int)$item->display === 1 ? 'on' : 'off'; ?>"><?php echo (int)$item->display === 1 ? 'Live' : 'Hidden'; ?></span></div>
        <?php if (trim((string)$item->PDF) !== ''): ?><p>PDF: <?php echo html_escape($item->PDF); ?></p><?php endif; ?>
        <?php if (trim((string)$item->Youtube) !== ''): ?><small>YouTube: <?php echo html_escape(character_limiter(strip_tags((string)$item->Youtube), 90)); ?></small><?php endif; ?>
      </div>
      <div class="ma-row-actions"><a class="ma-btn ma-btn-small" href="<?php echo site_url('admin/troubleshooting') . '?edit=' . (int)$item->ID; ?>">Edit</a></div>
    </div>
  <?php endforeach; ?>
  </div>
  <?php endif; ?>
</section>
</div>
