<?php
$packages = isset($packages) ? $packages : array();
$cabletv = isset($cabletv) ? $cabletv : array();
$package_editing = isset($package_editing) ? $package_editing : null;
$flyer_editing = isset($flyer_editing) ? $flyer_editing : null;
function ma_catalog_product_label($type){$type=(int)$type;if($type===1)return 'Basic 495';if($type===2)return 'Basic Plus';if($type===4)return 'Basic Lite';return 'Product type '.$type;}
?>
<section class="ma-panel">
  <div class="ma-panel-head"><div><p class="ma-kicker">Database: packages</p><h2>Plans & pricing</h2></div><span class="ma-count"><?php echo count($packages); ?> records</span></div>
  <div class="ma-catalog-split">
    <form class="ma-form ma-subform" method="post" action="<?php echo site_url('admin/catalog/packages/save'); ?>">
      <div class="ma-panel-head"><div><p class="ma-kicker">Package</p><h2><?php echo $package_editing ? 'Edit plan' : 'Add plan'; ?></h2></div><?php if($package_editing): ?><a class="ma-link" href="<?php echo site_url('admin/catalog'); ?>">Cancel</a><?php endif; ?></div>
      <input type="hidden" name="id" value="<?php echo $package_editing ? (int)$package_editing->ID : 0; ?>">
      <label>Internal package key<input type="text" name="package_name" maxlength="100" required value="<?php echo $package_editing ? html_escape($package_editing->package_name) : ''; ?>" placeholder="supercharged-fiberlink-50"></label>
      <label>Display name<input type="text" name="display_name" maxlength="120" value="<?php echo $package_editing && isset($package_editing->display_name) ? html_escape($package_editing->display_name) : ''; ?>" placeholder="FiberLink@Home 50 Mbps"></label>
      <label>Service type<select name="service_type"><option value="cabletv" <?php echo $package_editing&&$package_editing->service_type==='cabletv'?'selected':''; ?>>Cable TV</option><option value="bundle" <?php echo $package_editing&&$package_editing->service_type==='bundle'?'selected':''; ?>>Bundle</option><option value="internet" <?php echo $package_editing&&$package_editing->service_type==='internet'?'selected':''; ?>>Internet</option><option value="" <?php echo !$package_editing||$package_editing->service_type===''?'selected':''; ?>>Unspecified</option></select></label>
      <div class="ma-field-row"><label>Plan family<select name="plan_family"><option value="">—</option><option value="supercharged" <?php echo $package_editing&&isset($package_editing->plan_family)&&$package_editing->plan_family==='supercharged'?'selected':''; ?>>Supercharged</option><option value="turbocharged" <?php echo $package_editing&&isset($package_editing->plan_family)&&$package_editing->plan_family==='turbocharged'?'selected':''; ?>>Turbocharged</option></select></label><label>Technology<select name="technology"><option value="">—</option><option value="iblaze" <?php echo $package_editing&&isset($package_editing->technology)&&$package_editing->technology==='iblaze'?'selected':''; ?>>I-Blaze / DOCSIS</option><option value="fiberlink" <?php echo $package_editing&&isset($package_editing->technology)&&$package_editing->technology==='fiberlink'?'selected':''; ?>>FiberLink / FTTH</option></select></label></div>
      <div class="ma-field-row"><label>Speed (Mbps)<input type="number" min="0" name="speed_mbps" value="<?php echo $package_editing&&isset($package_editing->speed_mbps)?(int)$package_editing->speed_mbps:''; ?>"></label><label>Monthly price (PHP)<input type="number" min="0" step="0.01" name="monthly_price" value="<?php echo $package_editing&&isset($package_editing->monthly_price)?html_escape($package_editing->monthly_price):''; ?>"></label></div>
      <label>Included TV package<input type="text" name="tv_package" maxlength="100" value="<?php echo $package_editing&&isset($package_editing->tv_package)?html_escape($package_editing->tv_package):''; ?>" placeholder="Basic Plus"></label>
      <label>Description<textarea name="description" rows="3"><?php echo $package_editing&&isset($package_editing->description)?html_escape($package_editing->description):''; ?></textarea></label>
      <label>Features <small>One item per line</small><textarea name="features" rows="6"><?php echo $package_editing&&isset($package_editing->features)?html_escape($package_editing->features):''; ?></textarea></label>
      <label>Badge<input type="text" name="badge" maxlength="100" value="<?php echo $package_editing&&isset($package_editing->badge)?html_escape($package_editing->badge):''; ?>" placeholder="Most Popular"></label>
      <div class="ma-field-row"><label>Display order<input type="number" name="display_order" value="<?php echo $package_editing&&isset($package_editing->display_order)?(int)$package_editing->display_order:0; ?>"></label><label class="ma-check"><input type="checkbox" name="display" value="1" <?php echo !$package_editing||!isset($package_editing->display)||(int)$package_editing->display===1?'checked':''; ?>>Visible</label></div>
      <button class="ma-btn ma-btn-primary" type="submit"><?php echo $package_editing ? 'Save plan' : 'Add plan'; ?></button>
    </form>
    <div class="ma-table-wrap"><table class="ma-table"><thead><tr><th>ID</th><th>Plan</th><th>Family / Tech</th><th>Speed</th><th>Price</th><th>TV</th><th>Status</th><th>Action</th></tr></thead><tbody>
      <?php foreach($packages as $item): ?><tr><td><?php echo (int)$item->ID; ?></td><td><strong><?php echo html_escape(isset($item->display_name)&&trim((string)$item->display_name)!==''?$item->display_name:$item->package_name); ?></strong><small class="ma-table-sub"><?php echo html_escape($item->package_name); ?> · <?php echo html_escape($item->service_type!==''?$item->service_type:'unspecified'); ?></small></td><td><?php echo html_escape(isset($item->plan_family)?$item->plan_family:''); ?><small class="ma-table-sub"><?php echo html_escape(isset($item->technology)?$item->technology:''); ?></small></td><td><?php echo isset($item->speed_mbps)&&$item->speed_mbps!==null?(int)$item->speed_mbps.' Mbps':'—'; ?></td><td><?php echo isset($item->monthly_price)&&$item->monthly_price!==null?'₱'.number_format((float)$item->monthly_price,2):'—'; ?></td><td><?php echo html_escape(isset($item->tv_package)?$item->tv_package:''); ?></td><td><?php if(isset($item->display)): ?><span class="ma-status <?php echo (int)$item->display===1?'on':'off'; ?>"><?php echo (int)$item->display===1?'Live':'Hidden'; ?></span><?php else: ?>Legacy<?php endif; ?></td><td><a class="ma-btn ma-btn-small" href="<?php echo site_url('admin/catalog').'?edit_package='.(int)$item->ID; ?>">Edit</a></td></tr><?php endforeach; ?>
    </tbody></table></div>
  </div>
  <p class="ma-note">Run <code>database/2026-08-26_cms_requirements.sql</code> once to enable the current speed, price, technology, feature, visibility, and ordering fields. Existing legacy package records are preserved.</p>
</section>

<section class="ma-panel">
  <div class="ma-panel-head"><div><p class="ma-kicker">Database: cabletv</p><h2>Cable TV flyer records</h2></div><span class="ma-count"><?php echo count($cabletv); ?> records</span></div>
  <div class="ma-catalog-split">
    <form class="ma-form ma-subform" method="post" enctype="multipart/form-data" action="<?php echo site_url('admin/catalog/cabletv/save'); ?>">
      <div class="ma-panel-head"><div><p class="ma-kicker">Flyer</p><h2><?php echo $flyer_editing ? 'Edit flyer' : 'Add flyer'; ?></h2></div><?php if($flyer_editing): ?><a class="ma-link" href="<?php echo site_url('admin/catalog'); ?>">Cancel</a><?php endif; ?></div>
      <input type="hidden" name="id" value="<?php echo $flyer_editing ? (int)$flyer_editing->ID : 0; ?>">
      <label>Product type<select name="Product_type"><option value="1" <?php echo !$flyer_editing||(int)$flyer_editing->Product_type===1?'selected':''; ?>>1 — Basic 495</option><option value="2" <?php echo $flyer_editing&&(int)$flyer_editing->Product_type===2?'selected':''; ?>>2 — Basic Plus</option><option value="4" <?php echo $flyer_editing&&(int)$flyer_editing->Product_type===4?'selected':''; ?>>4 — Basic Lite</option><option value="3" <?php echo $flyer_editing&&(int)$flyer_editing->Product_type===3?'selected':''; ?>>3 — Other legacy type</option></select></label>
      <label>Flyer image<input type="file" name="flyer_image" accept="image/png,image/jpeg,image/gif" <?php echo $flyer_editing?'':'required'; ?>><small><?php echo $flyer_editing && trim((string)$flyer_editing->img_name_bg)!=='' ? 'Current: '.html_escape($flyer_editing->img_name_bg) : 'Stored in assets/img/cabletv/'; ?></small></label>
      <label class="ma-check"><input type="checkbox" name="display" value="1" <?php echo $flyer_editing && (int)$flyer_editing->display===1?'checked':''; ?>>Visible / active</label>
      <button class="ma-btn ma-btn-primary" type="submit"><?php echo $flyer_editing ? 'Save flyer' : 'Add flyer'; ?></button>
    </form>
    <div class="ma-list">
      <?php if(!$cabletv): ?><p class="ma-empty">No Cable TV flyer records found.</p><?php endif; ?>
      <?php foreach($cabletv as $item): ?>
      <article class="ma-media-row"><div class="ma-thumb"><?php if(trim((string)$item->img_name_bg)!==''): ?><img src="<?php echo base_url('assets/img/cabletv/'.rawurlencode($item->img_name_bg)); ?>" alt=""><?php endif; ?></div><div class="ma-media-copy"><div class="ma-row-title"><strong><?php echo html_escape(ma_catalog_product_label($item->Product_type)); ?></strong><span class="ma-status <?php echo (int)$item->display===1?'on':'off'; ?>"><?php echo (int)$item->display===1?'Live':'Hidden'; ?></span></div><p><?php echo html_escape($item->img_name_bg); ?></p><small>ID <?php echo (int)$item->ID; ?> · <?php echo html_escape($item->date_updated); ?></small></div><div class="ma-row-actions"><a class="ma-btn ma-btn-small" href="<?php echo site_url('admin/catalog').'?edit_flyer='.(int)$item->ID; ?>">Edit</a><form method="post" action="<?php echo site_url('admin/catalog/cabletv/toggle/'.(int)$item->ID); ?>"><button class="ma-btn ma-btn-small" type="submit"><?php echo (int)$item->display===1?'Hide':'Show'; ?></button></form></div></article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
