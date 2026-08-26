<?php $items=isset($items)?$items:array(); $editing=isset($editing)?$editing:null; ?>
<div class="ma-grid-2 ma-grid-2-wide-form">
<section class="ma-panel ma-form-panel">
  <div class="ma-panel-head"><div><p class="ma-kicker">Database: payment_partners</p><h2><?php echo $editing?'Edit payment partner':'Add payment partner'; ?></h2></div><?php if($editing): ?><a class="ma-link" href="<?php echo site_url('admin/payment-partners'); ?>">Cancel</a><?php endif; ?></div>
  <?php echo form_open_multipart('admin/payment-partners/save',array('class'=>'ma-form')); ?>
  <input type="hidden" name="id" value="<?php echo $editing?(int)$editing->ID:0; ?>">
  <label>Name<input type="text" name="name" required maxlength="150" value="<?php echo html_escape($editing?$editing->name:''); ?>"></label>
  <label>Slug<input type="text" name="slug" required maxlength="150" value="<?php echo html_escape($editing?$editing->slug:''); ?>" placeholder="bdo"></label>
  <label>Category<select name="category"><?php foreach(array('bank'=>'Bank','payment-center'=>'Payment Center','e-wallet'=>'E-Wallet','other'=>'Other') as $v=>$l): ?><option value="<?php echo $v; ?>" <?php echo $editing&&$editing->category===$v?'selected':''; ?>><?php echo $l; ?></option><?php endforeach; ?></select></label>
  <label>Logo path<input type="text" name="logo" value="<?php echo html_escape($editing?$editing->logo:''); ?>" placeholder="remittance/bdo.png"><small>Keep an existing relative path, or upload a replacement below.</small></label>
  <label>Upload logo<input type="file" name="logo_file" accept="image/*"></label>
  <label>Instructions / HTML<textarea name="instructions" rows="12"><?php echo html_escape($editing?$editing->instructions:''); ?></textarea><small>Existing legacy payment instructions may contain HTML.</small></label>
  <label>External URL<input type="url" name="url" maxlength="500" value="<?php echo html_escape($editing?$editing->url:''); ?>"></label>
  <div class="ma-field-row"><label>Display order<input type="number" name="display_order" value="<?php echo $editing?(int)$editing->display_order:0; ?>"></label><label class="ma-check"><input type="checkbox" name="display" value="1" <?php echo !$editing||(int)$editing->display===1?'checked':''; ?>>Visible</label></div>
  <button class="ma-btn ma-btn-primary" type="submit"><?php echo $editing?'Save partner':'Add partner'; ?></button>
  <?php echo form_close(); ?>
</section>
<section class="ma-panel"><div class="ma-panel-head"><div><p class="ma-kicker">Payment Facilities</p><h2>Partners</h2></div><span class="ma-count"><?php echo count($items); ?> records</span></div>
<div class="ma-list"><?php if(!$items): ?><p class="ma-empty">No payment partners. Run the CMS migration first.</p><?php endif; ?>
<?php foreach($items as $item): ?><article class="ma-media-row ma-media-row-no-thumb"><div class="ma-media-copy"><div class="ma-row-title"><strong><?php echo html_escape($item->name); ?></strong><span class="ma-pill"><?php echo html_escape($item->category); ?></span><span class="ma-status <?php echo (int)$item->display===1?'on':'off'; ?>"><?php echo (int)$item->display===1?'Live':'Hidden'; ?></span></div><p><?php echo html_escape($item->url); ?></p><small><?php echo html_escape($item->logo); ?> · order <?php echo (int)$item->display_order; ?></small></div><div class="ma-row-actions"><a class="ma-btn ma-btn-small" href="<?php echo site_url('admin/payment-partners').'?edit='.(int)$item->ID; ?>">Edit</a><form method="post" action="<?php echo site_url('admin/payment-partners/toggle/'.(int)$item->ID); ?>"><button class="ma-btn ma-btn-small" type="submit"><?php echo (int)$item->display===1?'Hide':'Show'; ?></button></form><form method="post" data-confirm="Delete this payment partner?" action="<?php echo site_url('admin/payment-partners/delete/'.(int)$item->ID); ?>"><button class="ma-btn ma-btn-small ma-btn-danger" type="submit">Delete</button></form></div></article><?php endforeach; ?></div>
</section></div>
