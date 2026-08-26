<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?php echo html_escape($page_title); ?> — Cablelink Admin</title>
<link rel="stylesheet" href="<?php echo base_url('assets/modern/admin/admin.css?v=20260826-tailwind-admin'); ?>">
</head>
<body class="ma-body">
<div class="ma-shell">
<?php $this->load->view('modern_admin/partials/icons'); ?>
<div class="ma-sidebar-backdrop" data-admin-sidebar-backdrop hidden></div>
<?php $this->load->view('modern_admin/partials/sidebar'); ?>
<div class="ma-main">
<header class="ma-topbar">
<div><p class="ma-kicker">Cablelink Website CMS</p><h1><?php echo html_escape($page_title); ?></h1></div>
<div class="ma-top-actions"><a class="ma-btn ma-btn-ghost" href="<?php echo site_url(); ?>" target="_blank" rel="noopener"><?php echo ma_icon('external', 'h-4 w-4'); ?>View Website</a><span class="ma-user"><?php echo ma_icon('user', 'h-4 w-4'); ?><?php echo html_escape(isset($admin_username) ? (string) $admin_username : 'Admin'); ?></span><a class="ma-btn ma-btn-ghost" href="<?php echo site_url('admin/logout'); ?>"><?php echo ma_icon('logout', 'h-4 w-4'); ?>Log out</a></div>
<button class="ma-topbar-menu" type="button" data-admin-sidebar-toggle="mobile" aria-controls="admin-sidebar" aria-expanded="false"><span class="sr-only">Toggle navigation</span><?php echo ma_icon('menu'); ?></button>
</header>
<?php if ($this->session->flashdata('admin_success')): ?><div class="ma-alert ma-alert-success"><?php echo html_escape($this->session->flashdata('admin_success')); ?></div><?php endif; ?>
<?php if ($this->session->flashdata('admin_error')): ?><div class="ma-alert ma-alert-error"><?php echo html_escape($this->session->flashdata('admin_error')); ?></div><?php endif; ?>
<main class="ma-content"><?php $this->load->view($content_view); ?></main>
</div>
</div>
<script src="<?php echo base_url('assets/modern/admin/admin.js?v=20260826-tailwind-admin'); ?>"></script>
</body>
</html>
