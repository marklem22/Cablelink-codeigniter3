<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?php echo html_escape($page_title); ?> &mdash; Cablelink Admin</title>
<link rel="stylesheet" href="<?php echo base_url('assets/modern/admin/admin.css?v=20260827-admin-system'); ?>">
<link rel="stylesheet" href="<?php echo base_url('assets/modern/admin/admin-enhancements.css?v=20260901-service-area-radius'); ?>">
<?php if (isset($content_view) && ($content_view === 'modern_admin/pages/offices' || $content_view === 'modern_admin/pages/service_areas')): ?>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
<?php endif; ?>
<style>
/* Same Cablelink logo typeface and proportions used by the public website. */
@font-face{
  font-family:"SF Grandezza";
  src:url("<?php echo base_url('assets/modern/fonts/SF Grandezza Medium V2.woff2'); ?>") format("woff2"),
      url("<?php echo base_url('assets/modern/fonts/SF Grandezza Medium V2.woff'); ?>") format("woff"),
      url("<?php echo base_url('assets/modern/fonts/SF Grandezza Medium V2.ttf'); ?>") format("truetype");
  font-style:normal;
  font-weight:500;
  font-display:swap;
}
.ma-brand--website,.ma-topbar-brand.ma-brand--website{gap:10px}
.ma-brand-logo-image{display:block;width:34px;height:34px;object-fit:contain;flex:0 0 34px}
.ma-brand-copy{display:grid;gap:2px;min-width:0}
.ma-brand-copy strong{font-family:"SF Grandezza","Montserrat",sans-serif;font-size:clamp(1.1rem,1.3vw,1.34rem);line-height:1;font-weight:500;letter-spacing:.015em;white-space:nowrap}
.ma-brand-copy small{font-family:"Montserrat",Arial,sans-serif;font-size:10px;line-height:1.25;white-space:nowrap}
.ma-sidebar .ma-brand--website{gap:8px}
.ma-sidebar .ma-brand-copy strong{font-size:1rem}
.ma-topbar-brand .ma-brand-logo-image{width:30px;height:30px;flex-basis:30px}
.ma-topbar-brand .ma-brand-copy strong{font-size:1rem}
.ma-topbar-view-site{display:none}
@media(min-width:640px){
  .ma-topbar-view-site{display:inline-flex;flex:0 0 auto}
  .ma-top-actions{margin-left:auto}
}
@media(max-width:640px){
  .ma-topbar-brand .ma-brand-copy small{display:none}
}
</style>
</head>
<body class="ma-body">
<div class="ma-shell">
<?php $this->load->view('modern_admin/partials/icons'); ?>
<div class="ma-sidebar-backdrop" data-admin-sidebar-backdrop hidden></div>
<?php $this->load->view('modern_admin/partials/sidebar'); ?>
<div class="ma-main">
<header class="ma-topbar">
<button class="ma-topbar-menu" type="button" data-admin-sidebar-toggle="mobile" aria-controls="admin-sidebar" aria-expanded="false"><span class="sr-only">Toggle navigation</span><?php echo ma_icon('menu'); ?></button>
<a class="ma-topbar-brand ma-brand--website" href="<?php echo site_url('admin'); ?>"><img class="ma-brand-logo-image" src="<?php echo base_url('assets/modern/icons/cablelink_logo.png'); ?>" alt="Cablelink"><span class="ma-brand-copy"><strong>CABLELINK</strong><small>Website Admin</small></span></a>
<a class="ma-btn ma-btn-ghost ma-topbar-view-site" href="<?php echo site_url(); ?>" target="_blank" rel="noopener"><?php echo ma_icon('external', 'h-4 w-4'); ?>View Website</a>
<div class="ma-top-actions"><span class="ma-user"><?php echo ma_icon('user', 'h-4 w-4'); ?><?php echo html_escape(isset($admin_username) ? (string) $admin_username : 'Admin'); ?></span><a class="ma-btn ma-btn-ghost" href="<?php echo site_url('admin/logout'); ?>"><?php echo ma_icon('logout', 'h-4 w-4'); ?>Log out</a></div>
</header>
<main class="ma-content"><div class="ma-page-stack">
<?php $this->load->view('modern_admin/partials/page_header'); ?>
<?php if ($this->session->flashdata('admin_success')): ?><div class="ma-alert ma-alert-success"><?php echo html_escape($this->session->flashdata('admin_success')); ?></div><?php endif; ?>
<?php if ($this->session->flashdata('admin_error')): ?><div class="ma-alert ma-alert-error" data-admin-error-notice><?php echo html_escape($this->session->flashdata('admin_error')); ?></div><?php endif; ?>
<div class="ma-page-content"><?php $this->load->view($content_view); ?></div>
</div></main>
</div>
</div>
<div class="ma-confirm" id="admin-action-confirm" aria-hidden="true" hidden>
  <button class="ma-confirm__backdrop" type="button" data-admin-confirm-cancel tabindex="-1" aria-label="Cancel"></button>
  <section class="ma-confirm__panel" role="dialog" aria-modal="true" aria-labelledby="admin-action-confirm-title" aria-describedby="admin-action-confirm-message">
    <p class="ma-kicker" data-admin-confirm-kicker>Confirm action</p>
    <h2 id="admin-action-confirm-title" data-admin-confirm-title>Save changes?</h2>
    <p class="ma-confirm__message" id="admin-action-confirm-message" data-admin-confirm-message>Your changes will be saved.</p>
    <div class="ma-confirm__actions">
      <button class="ma-btn ma-btn-secondary" type="button" data-admin-confirm-cancel>Cancel</button>
      <button class="ma-btn ma-btn-primary" type="button" data-admin-confirm-approve>Save changes</button>
    </div>
  </section>
</div>
<script src="<?php echo base_url('assets/modern/admin/admin.js?v=20260901-carousel-published-date'); ?>"></script>
<?php if (isset($content_view) && ($content_view === 'modern_admin/pages/offices' || $content_view === 'modern_admin/pages/service_areas')): ?>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<?php endif; ?>
<?php if (isset($content_view) && $content_view === 'modern_admin/pages/offices'): ?>
<script src="<?php echo base_url('assets/modern/admin/office-map-preview.js?v=20260901-office-coordinates-hidden'); ?>"></script>
<?php endif; ?>
<?php if (isset($content_view) && $content_view === 'modern_admin/pages/service_areas'): ?>
<script src="<?php echo base_url('assets/modern/admin/service-area-map-preview.js?v=20260901-radius'); ?>"></script>
<?php endif; ?>
</body>
</html>
