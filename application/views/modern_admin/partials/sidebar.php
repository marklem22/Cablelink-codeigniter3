<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$path = trim($this->uri->uri_string(), '/');
$channel_view = $this->input->get('view', TRUE) === 'channels' ? 'channels' : 'categories';
$sections = array(
    'Overview' => array(array('Dashboard', 'admin', 'dashboard')),
    'Homepage' => array(
        array('Carousel', 'admin/carousel', 'carousel'),
        array('Promotions', 'admin/promos', 'tag'),
        array('TVC Library', 'admin/tvc', 'video'),
    ),
    'Website Content' => array(
        array('Advisories', 'admin/advisories', 'megaphone'),
        array('FAQ', 'admin/faq', 'question'),
        array('Offices', 'admin/offices', 'building'),
        array('Careers', 'admin/careers', 'briefcase'),
        array('Troubleshooting', 'admin/troubleshooting', 'tools'),
        array('Payment Facilities', 'admin/payment-partners', 'credit-card'),
        array('Service Areas', 'admin/service-areas', 'map-pin'),
        array('Privacy Notice', 'admin/privacy', 'document'),
    ),
    'Catalog' => array(
        array('Channel Lineup', 'admin/channels', 'list'),
        array('Plans & Cable TV', 'admin/catalog', 'cube'),
    ),
    'Customer Data' => array(array('Applications', 'admin/applications', 'document')),
);
?>
<aside class="ma-sidebar" id="admin-sidebar" aria-label="Admin navigation">
  <div class="ma-brand-row">
    <a class="ma-brand ma-brand--website" href="<?php echo site_url('admin'); ?>">
      <img class="ma-brand-logo-image" src="<?php echo base_url('assets/modern/icons/cablelink_logo.png'); ?>" alt="Cablelink">
      <span class="ma-brand-copy"><strong>CABLELINK</strong><small>Website Admin</small></span>
    </a>
    <button class="ma-sidebar-toggle" type="button" data-admin-sidebar-toggle="desktop" aria-controls="admin-sidebar" aria-expanded="true"><span class="sr-only">Collapse navigation</span><?php echo ma_icon('menu'); ?></button>
  </div>
  <nav class="ma-nav">
    <?php foreach ($sections as $label => $items): ?>
      <p class="ma-nav-label"><?php echo html_escape($label); ?></p>
      <?php foreach ($items as $item): ?>
        <?php $active = $item[1] === 'admin' ? $path === 'admin' : strpos($path, $item[1]) === 0; ?>
        <a class="<?php echo $active ? 'active' : ''; ?>" href="<?php echo site_url($item[1]); ?>"<?php echo $active ? ' aria-current="page"' : ''; ?> title="<?php echo html_escape($item[0]); ?>">
          <span class="ma-nav-icon"><?php echo ma_icon($item[2]); ?></span><span class="ma-nav-text"><?php echo html_escape($item[0]); ?></span>
        </a>
        <?php if ($item[1] === 'admin/channels' && $active): ?>
          <div class="ma-nav-sub" aria-label="Channel Lineup sections">
            <a class="<?php echo $channel_view === 'categories' ? 'active' : ''; ?>" href="<?php echo site_url('admin/channels?view=categories'); ?>"<?php echo $channel_view === 'categories' ? ' aria-current="page"' : ''; ?>><span class="ma-nav-text">Categories</span></a>
            <a class="<?php echo $channel_view === 'channels' ? 'active' : ''; ?>" href="<?php echo site_url('admin/channels?view=channels'); ?>"<?php echo $channel_view === 'channels' ? ' aria-current="page"' : ''; ?>><span class="ma-nav-text">Channels</span></a>
          </div>
        <?php endif; ?>
      <?php endforeach; ?>
    <?php endforeach; ?>
  </nav>
  <div class="ma-sidebar-note"><strong>Single admin UI</strong><br>These pages edit the same existing Cablelink tables used by the public modern website.</div>
</aside>
