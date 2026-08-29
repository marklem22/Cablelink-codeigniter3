<?php
defined('BASEPATH') OR exit('No direct script access allowed');
$page_description = isset($page_description) ? (string) $page_description : '';
$page_actions = isset($page_actions) && is_array($page_actions) ? $page_actions : array();
?>
<section class="ma-page-header">
  <div class="ma-page-heading">
    <p class="ma-kicker">Cablelink Website CMS</p>
    <h1><?php echo html_escape($page_title); ?></h1>
    <?php if ($page_description !== ''): ?><p><?php echo html_escape($page_description); ?></p><?php endif; ?>
  </div>
  <?php if ($page_actions): ?><div class="ma-page-actions">
    <?php foreach ($page_actions as $action): ?>
      <?php if (!empty($action['drawer'])): ?>
        <button class="ma-btn <?php echo !empty($action['primary']) ? 'ma-btn-primary' : 'ma-btn-secondary'; ?>" type="button" data-admin-drawer-open="<?php echo html_escape($action['drawer']); ?>" data-admin-drawer-fresh-url="<?php echo html_escape(site_url(uri_string())); ?>"><?php echo !empty($action['icon']) ? ma_icon($action['icon'], 'h-4 w-4') : ''; ?><?php echo html_escape($action['label']); ?></button>
      <?php else: ?>
        <a class="ma-btn <?php echo !empty($action['primary']) ? 'ma-btn-primary' : 'ma-btn-secondary'; ?>" href="<?php echo html_escape($action['url']); ?>"<?php echo !empty($action['target']) ? ' target="'.html_escape($action['target']).'" rel="noopener"' : ''; ?>><?php echo !empty($action['icon']) ? ma_icon($action['icon'], 'h-4 w-4') : ''; ?><?php echo html_escape($action['label']); ?></a>
      <?php endif; ?>
    <?php endforeach; ?>
  </div><?php endif; ?>
</section>
