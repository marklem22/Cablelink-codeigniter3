<?php
$categories = isset($categories) ? $categories : array();
$items = isset($items) ? $items : array();
$editing_category = isset($editing_category) ? $editing_category : null;
$editing_channel = isset($editing_channel) ? $editing_channel : null;
$selected_category_id = isset($selected_category_id) ? (int)$selected_category_id : 0;
function ma_product_type_label($type){$type=(int)$type; if($type===1)return 'Basic 495'; if($type===2)return 'Basic Plus extension'; if($type===4)return 'Basic Lite'; return 'Product type '.$type;}
?>
<section class="ma-panel">
  <div class="ma-panel-head"><div><p class="ma-kicker">Existing Cablelink lineup</p><h2>Channel categories</h2></div><span class="ma-count"><?php echo count($categories); ?> categories</span></div>
  <div class="ma-catalog-split">
    <form class="ma-form ma-subform" method="post" action="<?php echo site_url('admin/channels/categories/save'); ?>">
      <div class="ma-panel-head"><div><p class="ma-kicker">Category</p><h2><?php echo $editing_category ? 'Edit category' : 'Add category'; ?></h2></div><?php if($editing_category): ?><a class="ma-link" href="<?php echo site_url('admin/channels'); ?>">Cancel</a><?php endif; ?></div>
      <input type="hidden" name="id" value="<?php echo $editing_category ? (int)$editing_category->ID : 0; ?>">
      <label>Name<input type="text" name="name" required maxlength="100" value="<?php echo $editing_category ? html_escape($editing_category->name) : ''; ?>" placeholder="e.g. MOVIES"></label>
      <div class="ma-field-row"><label>Product type<select name="Product_type"><option value="1" <?php echo !$editing_category || (int)$editing_category->Product_type===1?'selected':''; ?>>1 — Basic 495</option><option value="2" <?php echo $editing_category && (int)$editing_category->Product_type===2?'selected':''; ?>>2 — Basic Plus extension</option><option value="4" <?php echo $editing_category && (int)$editing_category->Product_type===4?'selected':''; ?>>4 — Basic Lite</option><option value="3" <?php echo $editing_category && (int)$editing_category->Product_type===3?'selected':''; ?>>3 — Other legacy type</option></select></label><label>Column<input type="number" min="1" name="Column_no" required value="<?php echo $editing_category ? (int)$editing_category->Column_no : 1; ?>"></label></div>
      <button class="ma-btn ma-btn-primary" type="submit"><?php echo $editing_category ? 'Save category' : 'Add category'; ?></button>
    </form>
    <div class="ma-category-grid">
      <?php foreach($categories as $category): ?>
      <article class="ma-category-card <?php echo $selected_category_id===(int)$category->ID?'selected':''; ?>"><div><span class="ma-pill"><?php echo html_escape(ma_product_type_label($category->Product_type)); ?></span><h3><?php echo html_escape($category->name); ?></h3><p><?php echo (int)$category->channel_count; ?> channels · Column <?php echo (int)$category->Column_no; ?> · ID <?php echo (int)$category->ID; ?></p></div><div class="ma-row-actions"><a class="ma-btn ma-btn-small" href="<?php echo site_url('admin/channels').'?category='.(int)$category->ID; ?>">View channels</a><a class="ma-btn ma-btn-small" href="<?php echo site_url('admin/channels').'?edit_category='.(int)$category->ID; ?>">Edit</a><?php if((int)$category->channel_count===0): ?><form method="post" data-confirm="Delete this empty channel category?" action="<?php echo site_url('admin/channels/categories/delete/'.(int)$category->ID); ?>"><button class="ma-btn ma-btn-small ma-btn-danger" type="submit">Delete</button></form><?php endif; ?></div></article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="ma-grid-2 ma-grid-2-wide-form">
  <aside class="ma-panel ma-form-panel">
    <div class="ma-panel-head"><div><p class="ma-kicker">Channel record</p><h2><?php echo $editing_channel ? 'Edit channel' : 'Add channel'; ?></h2></div><?php if($editing_channel): ?><a class="ma-link" href="<?php echo site_url('admin/channels').'?category='.(int)$editing_channel->category; ?>">Cancel</a><?php endif; ?></div>
    <form class="ma-form" method="post" action="<?php echo site_url('admin/channels/save'); ?>">
      <input type="hidden" name="id" value="<?php echo $editing_channel ? (int)$editing_channel->ID : 0; ?>">
      <label>Category<select name="category" required><option value="">Select category</option><?php foreach($categories as $category): $sel=$editing_channel?(int)$editing_channel->category:$selected_category_id; ?><option value="<?php echo (int)$category->ID; ?>" <?php echo $sel===(int)$category->ID?'selected':''; ?>><?php echo html_escape(ma_product_type_label($category->Product_type).' — '.$category->name); ?></option><?php endforeach; ?></select></label>
      <div class="ma-field-row"><label>Channel number<input type="number" min="0" max="999" name="channel_no" required value="<?php echo $editing_channel ? (int)$editing_channel->channel_no : ''; ?>"></label><label>Channel type<select name="channel_type"><option value="basic495" <?php echo !$editing_channel||$editing_channel->channel_type==='basic495'?'selected':''; ?>>basic495</option><option value="basicplus" <?php echo $editing_channel&&$editing_channel->channel_type==='basicplus'?'selected':''; ?>>basicplus</option><option value="addons" <?php echo $editing_channel&&$editing_channel->channel_type==='addons'?'selected':''; ?>>addons</option><option value="otherpackage" <?php echo $editing_channel&&$editing_channel->channel_type==='otherpackage'?'selected':''; ?>>otherpackage</option></select></label></div>
      <label>Channel name<textarea name="name" rows="3" required><?php echo $editing_channel ? html_escape($editing_channel->name) : ''; ?></textarea><small>Some existing records contain legacy HTML links. They are preserved when editing.</small></label>
      <div class="ma-field-row"><label>Price<input type="text" name="price" maxlength="50" value="<?php echo $editing_channel ? html_escape($editing_channel->price) : '0.00'; ?>"></label><label>Image filename<input type="text" name="img" maxlength="100" value="<?php echo $editing_channel ? html_escape($editing_channel->img) : ''; ?>"></label></div>
      <label class="ma-check"><input type="checkbox" name="NA_someArea" value="1" <?php echo $editing_channel && (int)$editing_channel->NA_someArea===1?'checked':''; ?>>Not available in some areas</label>
      <button class="ma-btn ma-btn-primary" type="submit"><?php echo $editing_channel ? 'Save channel' : 'Add channel'; ?></button>
    </form>
  </aside>
  <section class="ma-panel">
    <div class="ma-panel-head"><div><p class="ma-kicker">Database: channels</p><h2><?php echo $selected_category_id ? 'Channels in selected category' : 'All channels'; ?></h2></div><div class="ma-panel-actions"><?php if($selected_category_id): ?><a class="ma-btn ma-btn-small" href="<?php echo site_url('admin/channels'); ?>">Show all</a><?php endif; ?><span class="ma-count"><?php echo count($items); ?> records</span></div></div>
    <div class="ma-table-wrap"><table class="ma-table"><thead><tr><th>No.</th><th>Channel</th><th>Category</th><th>Type</th><th>Price</th><th>Availability</th><th>Actions</th></tr></thead><tbody>
      <?php foreach($items as $item): ?>
      <tr><td><strong><?php echo str_pad((string)(int)$item->channel_no,3,'0',STR_PAD_LEFT); ?></strong></td><td><?php echo html_escape(strip_tags((string)$item->name)); ?><span class="ma-table-sub">ID <?php echo (int)$item->ID; ?></span></td><td><?php echo html_escape(isset($item->category_name)?$item->category_name:''); ?><span class="ma-table-sub"><?php echo html_escape(isset($item->Product_type)?ma_product_type_label($item->Product_type):''); ?></span></td><td><?php echo html_escape($item->channel_type); ?></td><td><?php echo html_escape($item->price); ?></td><td><?php echo (int)$item->NA_someArea===1?'Limited areas':'Standard'; ?></td><td><div class="ma-row-actions"><a class="ma-btn ma-btn-small" href="<?php echo site_url('admin/channels').'?category='.(int)$item->category.'&edit_channel='.(int)$item->ID; ?>">Edit</a><form method="post" data-confirm="Delete this channel record?" action="<?php echo site_url('admin/channels/delete/'.(int)$item->ID); ?>"><button class="ma-btn ma-btn-small ma-btn-danger" type="submit">Delete</button></form></div></td></tr>
      <?php endforeach; ?>
      <?php if(!$items): ?><tr><td colspan="7" class="ma-empty">No channels found for this selection.</td></tr><?php endif; ?>
    </tbody></table></div>
  </section>
</section>
