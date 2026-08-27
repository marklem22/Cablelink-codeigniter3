<?php
$categories = isset($categories) ? $categories : array();
$category_options = isset($category_options) ? $category_options : $categories;
$items = isset($items) ? $items : array();
$editing_category = isset($editing_category) ? $editing_category : null;
$editing_channel = isset($editing_channel) ? $editing_channel : null;
$selected_category_id = isset($selected_category_id) ? (int)$selected_category_id : 0;
$active_view = isset($active_view) && $active_view === 'channels' ? 'channels' : 'categories';
$category_search = isset($category_search) ? (string)$category_search : '';
$category_product_type = isset($category_product_type) ? $category_product_type : null;
$channel_search = isset($channel_search) ? (string)$channel_search : '';
$channel_type = isset($channel_type) ? (string)$channel_type : '';
if (!function_exists('ma_product_type_label')) {
  function ma_product_type_label($type) { $type = (int)$type; if ($type === 1) return 'Basic 495'; if ($type === 2) return 'Basic Plus extension'; if ($type === 4) return 'Basic Lite'; return 'Other legacy type'; }
}
if (!function_exists('ma_channel_type_label')) {
  function ma_channel_type_label($type) { $labels = array('basic495' => 'Basic 495', 'basicplus' => 'Basic Plus', 'addons' => 'Add-ons', 'otherpackage' => 'Other package'); return isset($labels[$type]) ? $labels[$type] : ucfirst((string)$type); }
}
?>

<nav class="ma-tabs" aria-label="Channel lineup sections">
  <a class="ma-tab <?php echo $active_view === 'categories' ? 'is-active' : ''; ?>" href="<?php echo site_url('admin/channels?view=categories'); ?>"<?php echo $active_view === 'categories' ? ' aria-current="page"' : ''; ?>>Categories</a>
  <a class="ma-tab <?php echo $active_view === 'channels' ? 'is-active' : ''; ?>" href="<?php echo site_url('admin/channels?view=channels'); ?>"<?php echo $active_view === 'channels' ? ' aria-current="page"' : ''; ?>>Channels</a>
</nav>

<?php if ($active_view === 'categories'): ?>
<section class="ma-panel">
  <div class="ma-panel-head"><div><p class="ma-kicker">Database: channelcategory</p><h2>Channel categories</h2></div><span class="ma-count"><?php echo (int)$category_pagination['total']; ?> categories</span></div>
  <form class="ma-toolbar" method="get" action="<?php echo site_url('admin/channels'); ?>">
    <input type="hidden" name="view" value="categories">
    <label class="ma-toolbar-field"><span class="sr-only">Search categories</span><input type="search" name="category_search" value="<?php echo html_escape($category_search); ?>" placeholder="Search categories..."></label>
    <label class="ma-toolbar-field"><span class="sr-only">Filter product type</span><select name="category_product_type"><option value="">All product types</option><option value="1"<?php echo (int)$category_product_type === 1 ? ' selected' : ''; ?>>Basic 495</option><option value="2"<?php echo (int)$category_product_type === 2 ? ' selected' : ''; ?>>Basic Plus extension</option><option value="4"<?php echo (int)$category_product_type === 4 ? ' selected' : ''; ?>>Basic Lite</option><option value="3"<?php echo (int)$category_product_type === 3 ? ' selected' : ''; ?>>Other legacy type</option></select></label>
    <div class="ma-toolbar-actions"><button class="ma-btn" type="submit">Filter</button><?php if ($category_search !== '' || $category_product_type): ?><a class="ma-btn ma-btn-secondary" href="<?php echo site_url('admin/channels?view=categories'); ?>">Clear</a><?php endif; ?></div>
  </form>

  <?php if (!$categories): ?>
    <p class="ma-empty">No channel categories match the selected filters.</p>
  <?php else: ?>
    <div class="ma-table-wrap"><table class="ma-table ma-table-compact">
      <thead><tr><th>Category</th><th>Product type</th><th>Channels</th><th>Column</th><th>Actions</th></tr></thead>
      <tbody><?php foreach ($categories as $category): ?><tr>
        <td><strong><?php echo html_escape($category->name); ?></strong></td>
        <td><span class="ma-pill"><?php echo html_escape(ma_product_type_label($category->Product_type)); ?></span></td>
        <td><?php echo (int)$category->channel_count; ?></td>
        <td><?php echo (int)$category->Column_no; ?></td>
        <td><div class="ma-row-actions">
          <a class="ma-btn ma-btn-small" href="<?php echo site_url('admin/channels') . '?view=channels&category=' . (int)$category->ID; ?>">View channels</a>
          <a class="ma-btn ma-btn-small" href="<?php echo site_url('admin/channels') . '?view=categories&edit_category=' . (int)$category->ID; ?>">Edit</a>
          <?php if ((int)$category->channel_count === 0): ?><form method="post" data-confirm="Delete this empty channel category?" action="<?php echo site_url('admin/channels/categories/delete/' . (int)$category->ID); ?>"><button class="ma-btn ma-btn-small ma-btn-danger" type="submit">Delete</button></form><?php endif; ?>
        </div></td>
      </tr><?php endforeach; ?></tbody>
    </table></div>
  <?php endif; ?>
  <?php $this->load->view('modern_admin/partials/pagination', array('pagination' => $category_pagination)); ?>
</section>
<?php else: ?>
<section class="ma-panel" id="channel-records">
  <div class="ma-panel-head"><div><p class="ma-kicker">Database: channels</p><h2><?php echo $selected_category_id ? 'Channels in selected category' : 'All channels'; ?></h2></div><span class="ma-count"><?php echo (int)$pagination['total']; ?> records</span></div>
  <form class="ma-toolbar" method="get" action="<?php echo site_url('admin/channels'); ?>">
    <input type="hidden" name="view" value="channels">
    <label class="ma-toolbar-field"><span class="sr-only">Search channels</span><input type="search" name="channel_search" value="<?php echo html_escape($channel_search); ?>" placeholder="Search channels..."></label>
    <label class="ma-toolbar-field"><span class="sr-only">Filter category</span><select name="category"><option value="">All categories</option><?php foreach ($category_options as $category): ?><option value="<?php echo (int)$category->ID; ?>"<?php echo $selected_category_id === (int)$category->ID ? ' selected' : ''; ?>><?php echo html_escape(ma_product_type_label($category->Product_type) . ' – ' . $category->name); ?></option><?php endforeach; ?></select></label>
    <label class="ma-toolbar-field"><span class="sr-only">Filter channel type</span><select name="channel_type"><option value="">All channel types</option><option value="basic495"<?php echo $channel_type === 'basic495' ? ' selected' : ''; ?>>Basic 495</option><option value="basicplus"<?php echo $channel_type === 'basicplus' ? ' selected' : ''; ?>>Basic Plus</option><option value="addons"<?php echo $channel_type === 'addons' ? ' selected' : ''; ?>>Add-ons</option><option value="otherpackage"<?php echo $channel_type === 'otherpackage' ? ' selected' : ''; ?>>Other package</option></select></label>
    <div class="ma-toolbar-actions"><button class="ma-btn" type="submit">Filter</button><?php if ($selected_category_id || $channel_search !== '' || $channel_type !== ''): ?><a class="ma-btn ma-btn-secondary" href="<?php echo site_url('admin/channels?view=channels'); ?>">Clear</a><?php endif; ?></div>
  </form>

  <div class="ma-table-wrap"><table class="ma-table"><thead><tr><th>Channel</th><th>No.</th><th>Category</th><th>Type</th><th>Price</th><th>Availability</th><th>Actions</th></tr></thead><tbody>
    <?php foreach ($items as $item): ?><tr><td><strong><?php echo html_escape(strip_tags((string)$item->name)); ?></strong></td><td><?php echo str_pad((string)(int)$item->channel_no, 3, '0', STR_PAD_LEFT); ?></td><td><?php echo html_escape(isset($item->category_name) ? $item->category_name : ''); ?><span class="ma-table-sub"><?php echo html_escape(isset($item->Product_type) ? ma_product_type_label($item->Product_type) : ''); ?></span></td><td><?php echo html_escape(ma_channel_type_label($item->channel_type)); ?></td><td><?php echo html_escape($item->price); ?></td><td><span class="ma-status <?php echo (int)$item->NA_someArea === 1 ? 'off' : 'on'; ?>"><?php echo (int)$item->NA_someArea === 1 ? 'Limited areas' : 'Available'; ?></span></td><td><div class="ma-row-actions"><a class="ma-btn ma-btn-small" href="<?php echo site_url('admin/channels') . '?view=channels&category=' . (int)$item->category . '&edit_channel=' . (int)$item->ID; ?>">Edit</a><form method="post" data-confirm="Delete this channel record?" action="<?php echo site_url('admin/channels/delete/' . (int)$item->ID); ?>"><button class="ma-btn ma-btn-small ma-btn-danger" type="submit">Delete</button></form></div></td></tr><?php endforeach; ?>
    <?php if (!$items): ?><tr><td colspan="7" class="ma-empty">No channels match the selected filters.</td></tr><?php endif; ?>
  </tbody></table></div>
  <?php $this->load->view('modern_admin/partials/pagination', array('pagination' => $pagination)); ?>
</section>
<?php endif; ?>

<?php $this->load->view('modern_admin/partials/drawer_start', array('drawer_id' => 'channel-category-editor', 'drawer_kicker' => 'Channel category', 'drawer_title' => $editing_category ? 'Edit category' : 'Add category', 'drawer_open' => (bool)$editing_category)); ?>
<form class="ma-form" method="post" action="<?php echo site_url('admin/channels/categories/save'); ?>"><input type="hidden" name="id" value="<?php echo $editing_category ? (int)$editing_category->ID : 0; ?>"><label>Name<input type="text" name="name" required maxlength="100" value="<?php echo $editing_category ? html_escape($editing_category->name) : ''; ?>" placeholder="e.g. MOVIES"></label><label>Product type<select name="Product_type"><option value="1"<?php echo !$editing_category || (int)$editing_category->Product_type === 1 ? ' selected' : ''; ?>>Basic 495</option><option value="2"<?php echo $editing_category && (int)$editing_category->Product_type === 2 ? ' selected' : ''; ?>>Basic Plus extension</option><option value="4"<?php echo $editing_category && (int)$editing_category->Product_type === 4 ? ' selected' : ''; ?>>Basic Lite</option><option value="3"<?php echo $editing_category && (int)$editing_category->Product_type === 3 ? ' selected' : ''; ?>>Other legacy type</option></select></label><label>Column<input type="number" min="1" name="Column_no" required value="<?php echo $editing_category ? (int)$editing_category->Column_no : 1; ?>"></label><button class="ma-btn ma-btn-primary" type="submit"><?php echo $editing_category ? 'Save category' : 'Add category'; ?></button></form>
<?php $this->load->view('modern_admin/partials/drawer_end'); ?>

<?php $this->load->view('modern_admin/partials/drawer_start', array('drawer_id' => 'channel-editor', 'drawer_kicker' => 'Channel record', 'drawer_title' => $editing_channel ? 'Edit channel' : 'Add channel', 'drawer_open' => (bool)$editing_channel)); ?>
<form class="ma-form" method="post" action="<?php echo site_url('admin/channels/save'); ?>">
  <input type="hidden" name="id" value="<?php echo $editing_channel ? (int)$editing_channel->ID : 0; ?>">
  <input type="hidden" name="return_page" value="<?php echo (int)$pagination['page']; ?>">
  <label>Category<select name="category" required><option value="">Select category</option><?php foreach ($category_options as $category): $selected = $editing_channel ? (int)$editing_channel->category : $selected_category_id; ?><option value="<?php echo (int)$category->ID; ?>"<?php echo $selected === (int)$category->ID ? ' selected' : ''; ?>><?php echo html_escape(ma_product_type_label($category->Product_type) . ' – ' . $category->name); ?></option><?php endforeach; ?></select></label>
  <div class="ma-field-row"><label>Channel number<input type="number" min="0" max="999" name="channel_no" required value="<?php echo $editing_channel ? (int)$editing_channel->channel_no : ''; ?>" placeholder="e.g. 002"></label><label>Channel type<select name="channel_type"><option value="basic495"<?php echo !$editing_channel || $editing_channel->channel_type === 'basic495' ? ' selected' : ''; ?>>Basic 495</option><option value="basicplus"<?php echo $editing_channel && $editing_channel->channel_type === 'basicplus' ? ' selected' : ''; ?>>Basic Plus</option><option value="addons"<?php echo $editing_channel && $editing_channel->channel_type === 'addons' ? ' selected' : ''; ?>>Add-ons</option><option value="otherpackage"<?php echo $editing_channel && $editing_channel->channel_type === 'otherpackage' ? ' selected' : ''; ?>>Other package</option></select></label></div>
  <label>Channel name<input type="text" name="name" maxlength="150" required value="<?php echo $editing_channel ? html_escape(strip_tags((string)$editing_channel->name)) : ''; ?>" placeholder="e.g. HBO"></label>
  <label>Channel website link<input type="url" name="navlink" maxlength="255" value="<?php echo $editing_channel && isset($editing_channel->navlink) ? html_escape($editing_channel->navlink) : ''; ?>" placeholder="https://example.com/"><small>Optional. Only http:// and https:// links are accepted.</small></label>
  <div class="ma-field-row"><label>Price<input type="text" name="price" maxlength="50" value="<?php echo $editing_channel ? html_escape($editing_channel->price) : '0.00'; ?>"></label><label>Image filename<input type="text" name="img" maxlength="100" value="<?php echo $editing_channel ? html_escape($editing_channel->img) : ''; ?>" placeholder="e.g. alltv.png"></label></div>
  <label class="ma-check"><input type="checkbox" name="NA_someArea" value="1"<?php echo $editing_channel && (int)$editing_channel->NA_someArea === 1 ? ' checked' : ''; ?>>Not available in some areas</label>
  <button class="ma-btn ma-btn-primary" type="submit"><?php echo $editing_channel ? 'Save channel' : 'Add channel'; ?></button>
</form>
<?php $this->load->view('modern_admin/partials/drawer_end'); ?>
