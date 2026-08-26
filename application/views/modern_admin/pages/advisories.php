<?php
$items = isset($items) ? $items : array();
$editing = isset($editing) ? $editing : null;
$details = isset($details) ? $details : array();
$detail_editing = isset($detail_editing) ? $detail_editing : null;
?>
<section class="ma-grid-2">
  <aside class="ma-panel ma-form-panel">
    <div class="ma-panel-head"><div><p class="ma-kicker">Advisory record</p><h2><?php echo $editing ? 'Edit advisory' : 'Add advisory'; ?></h2></div><?php if ($editing): ?><a class="ma-link" href="<?php echo site_url('admin/advisories'); ?>">Cancel</a><?php endif; ?></div>
    <form class="ma-form" method="post" enctype="multipart/form-data" action="<?php echo site_url('admin/advisories/save'); ?>">
      <input type="hidden" name="id" value="<?php echo $editing ? (int)$editing->ID : 0; ?>">
      <label>Title<textarea name="title" rows="3" required><?php echo $editing ? html_escape($editing->title) : ''; ?></textarea></label>
      <label>Subtitle / effective date<textarea name="under_title" rows="3"><?php echo $editing ? html_escape($editing->under_title) : ''; ?></textarea></label>
      <label>Short / SEO title<input type="text" name="s_title" maxlength="255" value="<?php echo $editing ? html_escape($editing->s_title) : ''; ?>"></label>
      <label>Column number<input type="number" min="1" name="column_no" required value="<?php echo $editing ? (int)$editing->column_no : 1; ?>"><small>Preserves the existing <code>column_no</code> field used by the legacy data model.</small></label>
      <label>Advisory image<input type="file" name="advisory_image" accept="image/png,image/jpeg,image/gif"><small><?php echo $editing && trim((string)$editing->img_name_bg)!=='' ? 'Current: '.html_escape($editing->img_name_bg) : 'Stored in assets/img/advisory/'; ?></small></label>
      <label class="ma-check"><input type="checkbox" name="display" value="1" <?php echo $editing && (int)$editing->display===1 ? 'checked' : ''; ?>>Visible on website</label>
      <button class="ma-btn ma-btn-primary" type="submit"><?php echo $editing ? 'Save advisory' : 'Add advisory'; ?></button>
    </form>
  </aside>
  <section class="ma-panel">
    <div class="ma-panel-head"><div><p class="ma-kicker">Database: advisory</p><h2>Advisories</h2></div><span class="ma-count"><?php echo count($items); ?> records</span></div>
    <?php if (!$items): ?><p class="ma-empty">No advisories found.</p><?php else: ?><div class="ma-list">
    <?php foreach ($items as $item): ?>
      <article class="ma-media-row">
        <div class="ma-thumb"><?php if (trim((string)$item->img_name_bg)!==''): ?><img src="<?php echo base_url('assets/img/advisory/'.rawurlencode($item->img_name_bg)); ?>" alt=""><?php endif; ?></div>
        <div class="ma-media-copy"><div class="ma-row-title"><strong><?php echo html_escape(character_limiter(strip_tags((string)$item->title), 78)); ?></strong><span class="ma-status <?php echo (int)$item->display===1?'on':'off'; ?>"><?php echo (int)$item->display===1?'Live':'Hidden'; ?></span></div><p><?php echo html_escape(character_limiter(strip_tags((string)$item->under_title), 120)); ?></p><small><?php echo (int)$item->detail_count; ?> detail rows · Column <?php echo (int)$item->column_no; ?> · ID <?php echo (int)$item->ID; ?></small></div>
        <div class="ma-row-actions"><a class="ma-btn ma-btn-small" href="<?php echo site_url('admin/advisories').'?edit='.(int)$item->ID; ?>">Edit &amp; details</a><form method="post" action="<?php echo site_url('admin/advisories/toggle/'.(int)$item->ID); ?>"><button class="ma-btn ma-btn-small" type="submit"><?php echo (int)$item->display===1?'Hide':'Show'; ?></button></form></div>
      </article>
    <?php endforeach; ?>
    </div><?php endif; ?>
  </section>
</section>

<?php if ($editing): ?>
<section class="ma-panel">
  <div class="ma-panel-head"><div><p class="ma-kicker">Database: advisory_text</p><h2>Advisory details</h2></div><span class="ma-count"><?php echo count($details); ?> paragraphs</span></div>
  <div class="ma-mechanics-grid">
    <div class="ma-mini-list">
      <?php if (!$details): ?><p class="ma-empty">No detail paragraphs yet.</p><?php endif; ?>
      <?php foreach ($details as $detail): ?>
      <article class="ma-answer-row"><div><strong>Detail #<?php echo (int)$detail->ID; ?></strong><p><?php echo html_escape(character_limiter(trim(strip_tags(html_entity_decode((string)$detail->detail, ENT_QUOTES, 'UTF-8'))), 250)); ?></p></div><div class="ma-row-actions"><a class="ma-btn ma-btn-small" href="<?php echo site_url('admin/advisories').'?edit='.(int)$editing->ID.'&detail='.(int)$detail->ID; ?>">Edit</a><form method="post" data-confirm="Delete this advisory detail?" action="<?php echo site_url('admin/advisories/details/delete/'.(int)$editing->ID.'/'.(int)$detail->ID); ?>"><button class="ma-btn ma-btn-small ma-btn-danger" type="submit">Delete</button></form></div></article>
      <?php endforeach; ?>
    </div>
    <aside class="ma-subform">
      <div class="ma-panel-head"><div><p class="ma-kicker">Detail paragraph</p><h2><?php echo $detail_editing ? 'Edit detail' : 'Add detail'; ?></h2></div><?php if ($detail_editing): ?><a class="ma-link" href="<?php echo site_url('admin/advisories').'?edit='.(int)$editing->ID; ?>">Cancel</a><?php endif; ?></div>
      <form class="ma-form" method="post" action="<?php echo site_url('admin/advisories/details/save'); ?>"><input type="hidden" name="advisory_id" value="<?php echo (int)$editing->ID; ?>"><input type="hidden" name="id" value="<?php echo $detail_editing ? (int)$detail_editing->ID : 0; ?>"><label>Detail<textarea name="detail" rows="10" required><?php echo $detail_editing ? html_escape($detail_editing->detail) : ''; ?></textarea></label><button class="ma-btn ma-btn-primary" type="submit"><?php echo $detail_editing ? 'Save detail' : 'Add detail'; ?></button></form>
    </aside>
  </div>
</section>
<?php endif; ?>
