<?php
$categories = isset($categories) ? $categories : array();
$category_options = isset($category_options) ? $category_options : $categories;
$items = isset($items) ? $items : array();
$editing_category = isset($editing_category) ? $editing_category : null;
$editing_channel = isset($editing_channel) ? $editing_channel : null;
$managing_category = isset($managing_category) ? $managing_category : null;
$managed_channels = isset($managed_channels) ? $managed_channels : array();
$channel_number_reservations = isset($channel_number_reservations) ? $channel_number_reservations : array();
$show_channel_editor = !empty($show_channel_editor);
$selected_category_id = isset($selected_category_id) ? (int)$selected_category_id : 0;
$channel_selected_category = $editing_channel ? (int)$editing_channel->category : ($managing_category ? (int)$managing_category->ID : $selected_category_id);
$channel_selected_plan_type = '';
foreach ($category_options as $channel_category_option) {
  if ((int)$channel_category_option->ID === $channel_selected_category) {
    $channel_selected_plan_type = (string)(int)$channel_category_option->Product_type;
    break;
  }
}
$active_view = isset($active_view) && $active_view === 'channels' ? 'channels' : 'categories';
$category_search = isset($category_search) ? (string)$category_search : '';
$category_product_type = isset($category_product_type) ? $category_product_type : null;
$category_sort = isset($category_sort) ? (string)$category_sort : 'plan';
$category_direction = isset($category_direction) && $category_direction === 'desc' ? 'desc' : 'asc';
$channel_search = isset($channel_search) ? (string)$channel_search : '';
$channel_plan_product_type = isset($channel_plan_product_type) ? $channel_plan_product_type : null;
if (!function_exists('ma_product_type_label')) {
  function ma_product_type_label($type) { $type = (int)$type; if ($type === 1) return 'Basic 495'; if ($type === 2) return 'Basic Plus'; if ($type === 4) return 'Basic Lite'; return 'Legacy / other'; }
}
?>

<?php if ($active_view === 'categories'): ?>
<section class="ma-panel">
  <div class="ma-panel-head"><div><p class="ma-kicker">Database: channelcategory</p><h2>Channel categories</h2></div><span class="ma-count"><?php echo (int)$category_pagination['total']; ?> categories</span></div>
  <form class="ma-toolbar ma-channel-toolbar" id="channel-category-toolbar" method="get" action="<?php echo site_url('admin/channels'); ?>">
    <input type="hidden" name="view" value="categories">
    <input type="hidden" name="category_sort" value="<?php echo html_escape($category_sort); ?>">
    <input type="hidden" name="category_direction" value="<?php echo html_escape($category_direction); ?>">
    <div class="ma-channel-filter-cluster"><label class="ma-toolbar-field ma-toolbar-plan-filter"><span class="ma-toolbar-filter-label">Cable plan</span><select name="category_product_type"><option value="">All cable plans</option><option value="1"<?php echo (int)$category_product_type === 1 ? ' selected' : ''; ?>>Basic 495</option><option value="2"<?php echo (int)$category_product_type === 2 ? ' selected' : ''; ?>>Basic Plus</option><option value="4"<?php echo (int)$category_product_type === 4 ? ' selected' : ''; ?>>Basic Lite</option><option value="3"<?php echo (int)$category_product_type === 3 ? ' selected' : ''; ?>>Legacy / other</option></select></label><?php if ($category_search !== '' || $category_product_type): ?><a class="ma-btn ma-btn-secondary" href="<?php echo site_url('admin/channels?view=categories'); ?>">Clear</a><?php endif; ?></div>
    <label class="ma-toolbar-field ma-toolbar-search-filter"><span class="ma-toolbar-filter-label">Search categories</span><input type="search" name="category_search" value="<?php echo html_escape($category_search); ?>" placeholder="Search categories..."></label>
  </form>
  <?php if (!$categories): ?><p class="ma-empty">No channel categories match the selected filters.</p><?php else: ?>
    <div class="ma-table-wrap"><table class="ma-table ma-table-compact"><thead><tr><th aria-sort="<?php echo $category_sort === 'name' ? ($category_direction === 'asc' ? 'ascending' : 'descending') : 'none'; ?>"><button class="ma-table-sort" type="button" data-live-filter-sort data-live-filter-form="channel-category-toolbar" data-sort-key="name">Category <span aria-hidden="true"><?php echo $category_sort === 'name' ? ($category_direction === 'asc' ? '&uarr;' : '&darr;') : '&harr;'; ?></span></button></th><th aria-sort="<?php echo $category_sort === 'plan' ? ($category_direction === 'asc' ? 'ascending' : 'descending') : 'none'; ?>"><button class="ma-table-sort" type="button" data-live-filter-sort data-live-filter-form="channel-category-toolbar" data-sort-key="plan">Cable plan <span aria-hidden="true"><?php echo $category_sort === 'plan' ? ($category_direction === 'asc' ? '&uarr;' : '&darr;') : '&harr;'; ?></span></button></th><th aria-sort="<?php echo $category_sort === 'channels' ? ($category_direction === 'asc' ? 'ascending' : 'descending') : 'none'; ?>"><button class="ma-table-sort" type="button" data-live-filter-sort data-live-filter-form="channel-category-toolbar" data-sort-key="channels">Channels <span aria-hidden="true"><?php echo $category_sort === 'channels' ? ($category_direction === 'asc' ? '&uarr;' : '&darr;') : '&harr;'; ?></span></button></th><th>Actions</th></tr></thead><tbody><?php foreach ($categories as $category): ?><tr>
      <td><strong><?php echo html_escape($category->name); ?></strong></td><td><span class="ma-pill"><?php echo html_escape(ma_product_type_label($category->Product_type)); ?></span></td><td><?php echo (int)$category->channel_count; ?></td><td><div class="ma-row-actions"><a class="ma-btn ma-btn-small" href="<?php echo site_url('admin/channels') . '?view=categories&manage_channels=' . (int)$category->ID; ?>">View channels</a><a class="ma-btn ma-btn-small" href="<?php echo site_url('admin/channels') . '?view=categories&edit_category=' . (int)$category->ID; ?>">Edit</a><?php if ((int)$category->channel_count === 0): ?><form method="post" data-confirm="Delete this empty channel category?" action="<?php echo site_url('admin/channels/categories/delete/' . (int)$category->ID); ?>"><button class="ma-btn ma-btn-small ma-btn-danger" type="submit">Delete</button></form><?php endif; ?></div></td>
    </tr><?php endforeach; ?></tbody></table></div>
  <?php endif; ?>
  <?php $this->load->view('modern_admin/partials/pagination', array('pagination' => $category_pagination)); ?>
</section>
<?php else: ?>
<section class="ma-panel" id="channel-records">
  <div class="ma-panel-head"><div><p class="ma-kicker">Database: channels</p><h2><?php echo $selected_category_id ? 'Channels in selected category' : 'All channels'; ?></h2></div><span class="ma-count"><?php echo (int)$pagination['total']; ?> records</span></div>
  <form class="ma-toolbar ma-channel-toolbar" method="get" action="<?php echo site_url('admin/channels'); ?>">
    <input type="hidden" name="view" value="channels">
    <div class="ma-channel-filter-cluster"><label class="ma-toolbar-field ma-toolbar-plan-filter"><span class="ma-toolbar-filter-label">Plan</span><select name="channel_plan" onchange="this.form.submit()"><option value="">All plans</option><option value="1"<?php echo (int)$channel_plan_product_type === 1 ? ' selected' : ''; ?>>Basic 495</option><option value="2"<?php echo (int)$channel_plan_product_type === 2 ? ' selected' : ''; ?>>Basic Plus</option><option value="4"<?php echo (int)$channel_plan_product_type === 4 ? ' selected' : ''; ?>>Basic Lite</option><option value="3"<?php echo (int)$channel_plan_product_type === 3 ? ' selected' : ''; ?>>Legacy / other</option></select></label><label class="ma-toolbar-field ma-toolbar-plan-filter"><span class="ma-toolbar-filter-label">Category</span><select name="category"<?php echo $channel_plan_product_type === null ? ' disabled' : ''; ?> onchange="this.form.submit()"><option value=""><?php echo $channel_plan_product_type === null ? 'Select a plan first' : 'All categories'; ?></option><?php foreach ($category_options as $category): ?><?php if ($channel_plan_product_type !== null && (int)$category->Product_type === (int)$channel_plan_product_type): ?><option value="<?php echo (int)$category->ID; ?>"<?php echo $selected_category_id === (int)$category->ID ? ' selected' : ''; ?>><?php echo html_escape($category->name); ?></option><?php endif; ?><?php endforeach; ?></select></label><?php if ($selected_category_id || $channel_search !== '' || $channel_plan_product_type !== null): ?><a class="ma-btn ma-btn-secondary" href="<?php echo site_url('admin/channels?view=channels'); ?>">Clear</a><?php endif; ?></div>
    <label class="ma-toolbar-field ma-toolbar-search-filter"><span class="ma-toolbar-filter-label">Search channels</span><input type="search" name="channel_search" value="<?php echo html_escape($channel_search); ?>" placeholder="Search channels..."></label>
  </form>
  <div class="ma-table-wrap"><table class="ma-table"><thead><tr><th>Channel</th><th>No.</th><th>Category</th><th>Availability</th><th>Actions</th></tr></thead><tbody>
    <?php foreach ($items as $item): ?><tr><td><strong><?php echo html_escape(strip_tags((string)$item->name)); ?></strong></td><td><?php echo str_pad((string)(int)$item->channel_no, 3, '0', STR_PAD_LEFT); ?></td><td><?php echo html_escape(isset($item->category_name) ? $item->category_name : ''); ?><span class="ma-table-sub"><?php echo html_escape(isset($item->Product_type) ? ma_product_type_label($item->Product_type) : ''); ?></span></td><td><span class="ma-status <?php echo (int)$item->NA_someArea === 1 ? 'off' : 'on'; ?>"><?php echo (int)$item->NA_someArea === 1 ? 'Limited areas' : 'Available'; ?></span></td><td><div class="ma-row-actions"><a class="ma-btn ma-btn-small" href="<?php echo site_url('admin/channels') . '?view=channels&category=' . (int)$item->category . '&edit_channel=' . (int)$item->ID; ?>">Edit</a><form method="post" data-confirm="Delete this channel record?" action="<?php echo site_url('admin/channels/delete/' . (int)$item->ID); ?>"><button class="ma-btn ma-btn-small ma-btn-danger" type="submit">Delete</button></form></div></td></tr><?php endforeach; ?>
    <?php if (!$items): ?><tr><td colspan="5" class="ma-empty">No channels match the selected filters.</td></tr><?php endif; ?>
  </tbody></table></div>
  <?php $this->load->view('modern_admin/partials/pagination', array('pagination' => $pagination)); ?>
</section>
<?php endif; ?>

<?php $this->load->view('modern_admin/partials/drawer_start', array('drawer_id' => 'channel-category-channels-editor', 'drawer_kicker' => 'Channel category', 'drawer_title' => $managing_category ? $managing_category->name . ' channels' : 'Category channels', 'drawer_class' => 'ma-modal-channel-manager', 'drawer_open' => (bool) ($managing_category && !$show_channel_editor))); ?>
<?php if ($managing_category): ?>
  <div class="ma-form-section-head ma-channel-manage-head">
    <div><p class="ma-kicker"><?php echo html_escape(ma_product_type_label($managing_category->Product_type)); ?></p><h3><?php echo html_escape($managing_category->name); ?></h3><p>Manage the channels assigned to this category.</p></div>
    <div class="ma-channel-manage-actions"><span class="ma-count"><?php echo count($managed_channels); ?> channels</span><a class="ma-btn ma-btn-primary" href="<?php echo site_url('admin/channels') . '?view=categories&manage_channels=' . (int)$managing_category->ID . '&add_channel=1'; ?>"><?php echo ma_icon('plus', 'h-4 w-4'); ?>Add channel</a></div>
  </div>
  <?php if ($managed_channels): ?>
    <div class="ma-table-wrap"><table class="ma-table ma-table-compact"><thead><tr><th>Channel</th><th>No.</th><th>Availability</th><th>Actions</th></tr></thead><tbody><?php foreach ($managed_channels as $channel): ?><tr><td><strong><?php echo html_escape(strip_tags((string)$channel->name)); ?></strong></td><td><?php echo str_pad((string)(int)$channel->channel_no, 3, '0', STR_PAD_LEFT); ?></td><td><span class="ma-status <?php echo (int)$channel->NA_someArea === 1 ? 'off' : 'on'; ?>"><?php echo (int)$channel->NA_someArea === 1 ? 'Limited areas' : 'Available'; ?></span></td><td><div class="ma-row-actions"><a class="ma-btn ma-btn-small" href="<?php echo site_url('admin/channels') . '?view=categories&manage_channels=' . (int)$managing_category->ID . '&edit_channel=' . (int)$channel->ID; ?>">Edit</a><form method="post" data-confirm="Delete this channel record?" action="<?php echo site_url('admin/channels/delete/' . (int)$channel->ID) . '?view=categories&manage_channels=' . (int)$managing_category->ID; ?>"><button class="ma-btn ma-btn-small ma-btn-danger" type="submit">Delete</button></form></div></td></tr><?php endforeach; ?></tbody></table></div>
  <?php else: ?><p class="ma-empty">No channels have been added to this category yet.</p><?php endif; ?>
<?php endif; ?>
<?php $this->load->view('modern_admin/partials/drawer_end'); ?>

<?php $this->load->view('modern_admin/partials/drawer_start', array('drawer_id' => 'channel-category-editor', 'drawer_kicker' => 'Channel category', 'drawer_title' => $editing_category ? 'Edit category' : 'Add category', 'drawer_class' => 'ma-modal-compact', 'drawer_open' => (bool)$editing_category)); ?>
<form class="ma-form" method="post" action="<?php echo site_url('admin/channels/categories/save'); ?>" data-channel-category-form data-channel-category-reservations="<?php echo html_escape(json_encode($category_options)); ?>"><input type="hidden" name="id" value="<?php echo $editing_category ? (int)$editing_category->ID : 0; ?>"><label>Name<input type="text" name="name" required maxlength="100" value="<?php echo $editing_category ? html_escape($editing_category->name) : ''; ?>" placeholder="e.g. MOVIES"><small>Must be unique within the selected cable plan.</small></label><label>Cable plan<select name="Product_type"><option value="1"<?php echo !$editing_category || (int)$editing_category->Product_type === 1 ? ' selected' : ''; ?>>Basic 495</option><option value="2"<?php echo $editing_category && (int)$editing_category->Product_type === 2 ? ' selected' : ''; ?>>Basic Plus</option><option value="4"<?php echo $editing_category && (int)$editing_category->Product_type === 4 ? ' selected' : ''; ?>>Basic Lite</option><option value="3"<?php echo $editing_category && (int)$editing_category->Product_type === 3 ? ' selected' : ''; ?>>Legacy / other</option></select></label><button class="ma-btn ma-btn-primary" type="submit"><?php echo $editing_category ? 'Save category' : 'Add category'; ?></button></form>
<?php $this->load->view('modern_admin/partials/drawer_end'); ?>

<?php $this->load->view('modern_admin/partials/drawer_start', array('drawer_id' => 'channel-editor', 'drawer_kicker' => 'Channel record', 'drawer_title' => $editing_channel ? 'Edit channel' : 'Add channel', 'drawer_return' => $managing_category ? 'channel-category-channels-editor' : '', 'drawer_open' => $show_channel_editor)); ?>
<form class="ma-form" method="post" action="<?php echo site_url('admin/channels/save'); ?>" data-channel-number-form data-channel-number-reservations="<?php echo html_escape(json_encode($channel_number_reservations)); ?>">
  <input type="hidden" name="id" value="<?php echo $editing_channel ? (int)$editing_channel->ID : 0; ?>">
  <input type="hidden" name="return_page" value="<?php echo (int)$pagination['page']; ?>">
  <input type="hidden" name="return_view" value="<?php echo html_escape($active_view); ?>">
  <input type="hidden" name="manage_channels" value="<?php echo $managing_category ? (int)$managing_category->ID : 0; ?>">
  <div class="ma-field-row">
    <?php if ($managing_category): ?>
      <input type="hidden" name="category_plan_type" value="<?php echo (int)$managing_category->Product_type; ?>">
      <input type="hidden" name="category" value="<?php echo (int)$managing_category->ID; ?>">
      <label>Cable plan<input type="text" value="<?php echo html_escape(ma_product_type_label($managing_category->Product_type)); ?>" readonly></label>
      <label>Category<input type="text" value="<?php echo html_escape($managing_category->name); ?>" readonly><small>This channel will be added to this category.</small></label>
    <?php else: ?>
      <label>Cable plan<select name="category_plan_type" data-channel-plan-type required><option value="">Select cable plan</option><option value="1"<?php echo $channel_selected_plan_type === '1' ? ' selected' : ''; ?>>Basic 495</option><option value="2"<?php echo $channel_selected_plan_type === '2' ? ' selected' : ''; ?>>Basic Plus</option><option value="4"<?php echo $channel_selected_plan_type === '4' ? ' selected' : ''; ?>>Basic Lite</option><option value="3"<?php echo $channel_selected_plan_type === '3' ? ' selected' : ''; ?>>Legacy / other</option></select></label>
      <label>Category<select name="category" data-channel-category required><option value="">Select category</option><?php foreach ($category_options as $category): ?><option value="<?php echo (int)$category->ID; ?>" data-channel-plan-type="<?php echo (int)$category->Product_type; ?>"<?php echo $channel_selected_category === (int)$category->ID ? ' selected' : ''; ?>><?php echo html_escape($category->name); ?></option><?php endforeach; ?></select></label>
    <?php endif; ?>
  </div>
  <label>Channel number<input type="number" min="0" max="999" name="channel_no" required value="<?php echo $editing_channel ? (int)$editing_channel->channel_no : ''; ?>" placeholder="e.g. 002"><small>Must be unique within the selected cable plan.</small></label>
  <label>Channel name<input type="text" name="name" maxlength="150" required value="<?php echo $editing_channel ? html_escape(strip_tags((string)$editing_channel->name)) : ''; ?>" placeholder="e.g. HBO"></label>
  <label>Channel website link<input type="url" name="navlink" maxlength="255" value="<?php echo $editing_channel && isset($editing_channel->navlink) ? html_escape($editing_channel->navlink) : ''; ?>" placeholder="https://example.com/"><small>Optional. Only http:// and https:// links are accepted.</small></label>
  <label>Image filename<input type="text" name="img" maxlength="100" value="<?php echo $editing_channel ? html_escape($editing_channel->img) : ''; ?>" placeholder="e.g. alltv.png"></label>
  <label class="ma-check"><input type="checkbox" name="NA_someArea" value="1"<?php echo $editing_channel && (int)$editing_channel->NA_someArea === 1 ? ' checked' : ''; ?>>Not available in some areas</label>
  <button class="ma-btn ma-btn-primary" type="submit"><?php echo $editing_channel ? 'Save channel' : 'Add channel'; ?></button>
</form>
<?php $this->load->view('modern_admin/partials/drawer_end'); ?>
