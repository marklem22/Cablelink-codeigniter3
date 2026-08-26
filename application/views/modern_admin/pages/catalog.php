<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$packages = isset($packages) ? $packages : array();
$cabletv = isset($cabletv) ? $cabletv : array();
$package_editing = isset($package_editing) ? $package_editing : null;
$flyer_editing = isset($flyer_editing) ? $flyer_editing : null;

function ma_catalog_product_label($type)
{
    $type = (int) $type;
    if ($type === 1) return 'Basic 495';
    if ($type === 2) return 'Basic Plus';
    if ($type === 4) return 'Basic Lite';
    return 'Product type ' . $type;
}
?>

<section class="ma-panel ma-catalog-section">
  <div class="ma-catalog-heading">
    <span class="ma-catalog-heading-icon"><?php echo ma_icon('cube'); ?></span>
    <div><p class="ma-kicker">Plans &amp; Pricing</p><h2>Plan catalog</h2></div>
    <span class="ma-count"><?php echo count($packages); ?> records</span>
  </div>

  <div class="ma-catalog-layout">
    <form class="ma-form ma-catalog-editor" method="post" action="<?php echo site_url('admin/catalog/packages/save'); ?>">
      <div class="ma-catalog-editor-head">
        <span class="ma-catalog-form-icon"><?php echo ma_icon('document'); ?></span>
        <div><p class="ma-kicker">Package editor</p><h3><?php echo $package_editing ? 'Edit plan' : 'Add new plan'; ?></h3></div>
        <?php if ($package_editing): ?><a class="ma-link" href="<?php echo site_url('admin/catalog'); ?>">Cancel</a><?php endif; ?>
      </div>
      <input type="hidden" name="id" value="<?php echo $package_editing ? (int) $package_editing->ID : 0; ?>">

      <label>Internal package key<input type="text" name="package_name" maxlength="100" required value="<?php echo $package_editing ? html_escape($package_editing->package_name) : ''; ?>" placeholder="e.g. supercharged-fiberlink-50"></label>
      <label>Display name<input type="text" name="display_name" maxlength="120" value="<?php echo $package_editing && isset($package_editing->display_name) ? html_escape($package_editing->display_name) : ''; ?>" placeholder="e.g. FiberLink@Home 50 Mbps"></label>
      <label>Service type<select name="service_type"><option value="">Select service type</option><option value="cabletv" <?php echo $package_editing && $package_editing->service_type === 'cabletv' ? 'selected' : ''; ?>>Cable TV</option><option value="bundle" <?php echo $package_editing && $package_editing->service_type === 'bundle' ? 'selected' : ''; ?>>Bundle</option><option value="internet" <?php echo $package_editing && $package_editing->service_type === 'internet' ? 'selected' : ''; ?>>Internet</option></select></label>
      <div class="ma-field-row">
        <label>Plan family<select name="plan_family"><option value="">Select family</option><option value="supercharged" <?php echo $package_editing && isset($package_editing->plan_family) && $package_editing->plan_family === 'supercharged' ? 'selected' : ''; ?>>Supercharged</option><option value="turbocharged" <?php echo $package_editing && isset($package_editing->plan_family) && $package_editing->plan_family === 'turbocharged' ? 'selected' : ''; ?>>Turbocharged</option></select></label>
        <label>Technology<select name="technology"><option value="">Select technology</option><option value="iblaze" <?php echo $package_editing && isset($package_editing->technology) && $package_editing->technology === 'iblaze' ? 'selected' : ''; ?>>I-Blaze / DOCSIS</option><option value="fiberlink" <?php echo $package_editing && isset($package_editing->technology) && $package_editing->technology === 'fiberlink' ? 'selected' : ''; ?>>FiberLink / FTTH</option></select></label>
      </div>
      <div class="ma-field-row">
        <label>Speed (Mbps)<input type="number" min="0" name="speed_mbps" value="<?php echo $package_editing && isset($package_editing->speed_mbps) ? (int) $package_editing->speed_mbps : ''; ?>" placeholder="Download speed"></label>
        <label>Monthly price (PHP)<input type="number" min="0" step="0.01" name="monthly_price" value="<?php echo $package_editing && isset($package_editing->monthly_price) ? html_escape($package_editing->monthly_price) : ''; ?>" placeholder="0.00"></label>
      </div>
      <label>Included TV package<input type="text" name="tv_package" maxlength="100" value="<?php echo $package_editing && isset($package_editing->tv_package) ? html_escape($package_editing->tv_package) : ''; ?>" placeholder="e.g. Basic Plus"></label>
      <label>Description<textarea name="description" rows="3" placeholder="Enter plan description..."><?php echo $package_editing && isset($package_editing->description) ? html_escape($package_editing->description) : ''; ?></textarea></label>
      <label>Features <small>One item per line</small><textarea name="features" rows="5" placeholder="e.g. Unlimited data&#10;Free installation&#10;24/7 support"><?php echo $package_editing && isset($package_editing->features) ? html_escape($package_editing->features) : ''; ?></textarea></label>
      <label>Badge<input type="text" name="badge" maxlength="100" value="<?php echo $package_editing && isset($package_editing->badge) ? html_escape($package_editing->badge) : ''; ?>" placeholder="Select or enter badge"></label>
      <div class="ma-catalog-order-row"><label class="ma-check"><input type="checkbox" name="display" value="1" <?php echo !$package_editing || !isset($package_editing->display) || (int) $package_editing->display === 1 ? 'checked' : ''; ?>>Visible / active</label><label>Display order<input type="number" name="display_order" value="<?php echo $package_editing && isset($package_editing->display_order) ? (int) $package_editing->display_order : 0; ?>"></label></div>
      <button class="ma-btn ma-btn-primary ma-btn-block" type="submit">+ <?php echo $package_editing ? 'Save plan' : 'Add plan'; ?></button>
    </form>

    <div class="ma-catalog-records">
      <div class="ma-table-wrap ma-catalog-table-wrap">
        <table class="ma-table ma-catalog-table"><thead><tr><th>ID</th><th>Plan</th><th>Family / Tech</th><th>Speed</th><th>Price</th><th>TV Package</th><th>Status</th><th>Action</th></tr></thead><tbody>
          <?php foreach ($packages as $item): ?>
          <tr>
            <td><?php echo (int) $item->ID; ?></td>
            <td><strong><?php echo html_escape(isset($item->display_name) && trim((string) $item->display_name) !== '' ? $item->display_name : $item->package_name); ?></strong><small class="ma-table-sub"><?php echo html_escape($item->package_name); ?> &middot; <?php echo html_escape(isset($item->service_type) && $item->service_type !== '' ? $item->service_type : 'unspecified'); ?></small></td>
            <td><?php echo isset($item->plan_family) && trim((string) $item->plan_family) !== '' ? html_escape($item->plan_family) : '&mdash;'; ?><small class="ma-table-sub"><?php echo html_escape(isset($item->technology) ? $item->technology : ''); ?></small></td>
            <td><?php echo isset($item->speed_mbps) && $item->speed_mbps !== null ? (int) $item->speed_mbps . ' Mbps' : '&mdash;'; ?></td>
            <td><?php echo isset($item->monthly_price) && $item->monthly_price !== null ? '&#8369;' . number_format((float) $item->monthly_price, 2) : '&mdash;'; ?></td>
            <td><?php echo isset($item->tv_package) && trim((string) $item->tv_package) !== '' ? html_escape($item->tv_package) : '&mdash;'; ?></td>
            <td><?php if (isset($item->display)): ?><span class="ma-status <?php echo (int) $item->display === 1 ? 'on' : 'off'; ?>"><?php echo (int) $item->display === 1 ? 'Live' : 'Hidden'; ?></span><?php else: ?><span class="ma-status off">Legacy</span><?php endif; ?></td>
            <td><a class="ma-btn ma-btn-small" href="<?php echo site_url('admin/catalog') . '?edit_package=' . (int) $item->ID; ?>">Edit</a></td>
          </tr>
          <?php endforeach; ?>
          <?php if (!$packages): ?><tr><td colspan="8" class="ma-empty">No package records found.</td></tr><?php endif; ?>
        </tbody></table>
      </div>
      <p class="ma-catalog-results">Showing <?php echo count($packages); ?> catalog records.</p>
    </div>
  </div>
  <p class="ma-note"><span class="ma-note-icon"><?php echo ma_icon('database', 'h-4 w-4'); ?></span><span>Run <code>database/2026-08-26_cms_requirements.sql</code> once to enable current plan fields. Existing legacy package records are preserved.</span></p>
</section>

<section class="ma-panel ma-catalog-section ma-catalog-flyers-section">
  <div class="ma-catalog-heading">
    <span class="ma-catalog-heading-icon ma-catalog-heading-icon--violet"><?php echo ma_icon('television'); ?></span>
    <div><p class="ma-kicker">Cable TV flyer records</p><h2>Flyer library</h2></div>
    <span class="ma-count"><?php echo count($cabletv); ?> records</span>
  </div>

  <div class="ma-catalog-layout">
    <form class="ma-form ma-catalog-editor ma-catalog-editor--violet" method="post" enctype="multipart/form-data" action="<?php echo site_url('admin/catalog/cabletv/save'); ?>">
      <div class="ma-catalog-editor-head"><span class="ma-catalog-form-icon"><?php echo ma_icon('television'); ?></span><div><p class="ma-kicker">Flyer editor</p><h3><?php echo $flyer_editing ? 'Edit flyer' : 'Add new flyer'; ?></h3></div><?php if ($flyer_editing): ?><a class="ma-link" href="<?php echo site_url('admin/catalog'); ?>">Cancel</a><?php endif; ?></div>
      <input type="hidden" name="id" value="<?php echo $flyer_editing ? (int) $flyer_editing->ID : 0; ?>">
      <label>Product type<select name="Product_type"><option value="1" <?php echo !$flyer_editing || (int) $flyer_editing->Product_type === 1 ? 'selected' : ''; ?>>Basic 495</option><option value="2" <?php echo $flyer_editing && (int) $flyer_editing->Product_type === 2 ? 'selected' : ''; ?>>Basic Plus</option><option value="4" <?php echo $flyer_editing && (int) $flyer_editing->Product_type === 4 ? 'selected' : ''; ?>>Basic Lite</option><option value="3" <?php echo $flyer_editing && (int) $flyer_editing->Product_type === 3 ? 'selected' : ''; ?>>Other legacy type</option></select></label>
      <label class="ma-catalog-file-field">Flyer image<input type="file" name="flyer_image" accept="image/png,image/jpeg,image/gif" <?php echo $flyer_editing ? '' : 'required'; ?>><span><?php echo $flyer_editing && trim((string) $flyer_editing->img_name_bg) !== '' ? 'Current file: ' . html_escape($flyer_editing->img_name_bg) : 'Choose a PNG, JPG, or GIF image'; ?></span><small>Stored in assets/img/cabletv/</small></label>
      <label class="ma-check"><input type="checkbox" name="display" value="1" <?php echo $flyer_editing && (int) $flyer_editing->display === 1 ? 'checked' : ''; ?>>Visible / active</label>
      <button class="ma-btn ma-btn-primary ma-btn-block" type="submit">+ <?php echo $flyer_editing ? 'Save flyer' : 'Add flyer'; ?></button>
    </form>

    <div class="ma-catalog-flyer-list">
      <?php if (!$cabletv): ?><p class="ma-empty">No Cable TV flyer records found.</p><?php endif; ?>
      <?php foreach ($cabletv as $item): ?>
      <article class="ma-catalog-flyer-row">
        <div class="ma-catalog-flyer-thumb"><?php if (trim((string) $item->img_name_bg) !== ''): ?><img src="<?php echo base_url('assets/img/cabletv/' . rawurlencode($item->img_name_bg)); ?>" alt="<?php echo html_escape(ma_catalog_product_label($item->Product_type)); ?> flyer"><?php endif; ?></div>
        <div class="ma-media-copy"><div class="ma-row-title"><strong><?php echo html_escape(ma_catalog_product_label($item->Product_type)); ?></strong><span class="ma-status <?php echo (int) $item->display === 1 ? 'on' : 'off'; ?>"><?php echo (int) $item->display === 1 ? 'Live' : 'Hidden'; ?></span></div><p><?php echo html_escape($item->img_name_bg); ?></p><small>ID: <?php echo (int) $item->ID; ?> &middot; <?php echo html_escape($item->date_updated); ?></small></div>
        <div class="ma-row-actions"><a class="ma-btn ma-btn-small" href="<?php echo site_url('admin/catalog') . '?edit_flyer=' . (int) $item->ID; ?>">Edit</a><form method="post" action="<?php echo site_url('admin/catalog/cabletv/toggle/' . (int) $item->ID); ?>"><button class="ma-btn ma-btn-small" type="submit"><?php echo (int) $item->display === 1 ? 'Hide' : 'Show'; ?></button></form></div>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
  <p class="ma-note ma-catalog-tip"><span class="ma-note-icon"><?php echo ma_icon('question', 'h-4 w-4'); ?></span><span><strong>Tip:</strong> Use descriptive display names and keep flyers updated for the best customer experience.</span></p>
</section>
