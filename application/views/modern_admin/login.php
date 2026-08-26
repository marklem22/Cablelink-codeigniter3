<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?php echo html_escape($page_title); ?> — Cablelink</title>
<link rel="stylesheet" href="<?php echo base_url('assets/modern/admin/admin.css?v=20260826-tailwind-admin'); ?>">
</head>
<body class="ma-login-body">
<?php $this->load->view('modern_admin/partials/icons'); ?>
<div class="ma-login-shell">
<section class="ma-login-brand-panel">
  <a class="ma-login-brand" href="<?php echo site_url(); ?>"><span class="ma-brand-mark">CL</span><span><strong>Cablelink</strong><small>Website Administration</small></span></a>
  <div class="ma-login-copy">
    <p class="ma-kicker ma-kicker-light">Cablelink CMS</p>
    <h1>Manage the modern website from one place.</h1>
    <p>Carousel, promotions, TVCs, advisories, FAQs, offices, careers, channels, applications and the existing Cable TV catalog all use the current Cablelink database.</p>
  </div>
  <p class="ma-login-foot">Uses the existing <code>adminlogin</code> accounts.</p>
</section>
<section class="ma-login-card-wrap">
  <div class="ma-login-card">
    <div class="ma-login-heading"><p class="ma-kicker">Secure access</p><h2>Admin login</h2><p>Enter the same username and password used by the existing Cablelink admin.</p></div>
    <?php if (!empty($login_error)): ?><div class="ma-alert ma-alert-error ma-login-alert"><?php echo html_escape($login_error); ?></div><?php endif; ?>
    <form class="ma-form ma-login-form" method="post" action="<?php echo site_url('admin/login'); ?>" autocomplete="on">
      <label>Username<input type="text" name="username" autocomplete="username" required autofocus></label>
      <label>Password<input type="password" name="password" autocomplete="current-password" required></label>
      <button class="ma-btn ma-btn-primary ma-btn-block" type="submit">Sign in to admin</button>
    </form>
    <a class="ma-login-back" href="<?php echo site_url(); ?>">← Back to website</a>
  </div>
</section>
</div>
</body>
</html>
