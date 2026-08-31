<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <base href="<?php echo html_escape(base_url()); ?>">
  <title><?php echo html_escape($page_title); ?></title>
  <?php if (!empty($meta_description)): ?><meta name="description" content="<?php echo html_escape($meta_description); ?>"><?php endif; ?>
  <?php foreach ($stylesheets as $href): ?>
    <link rel="stylesheet" href="<?php echo html_escape($href); ?>">
  <?php endforeach; ?>
  <script>
    window.CableLinkEndpoints = Object.freeze({
      contact: <?php echo json_encode(site_url('contactus/leave_message')); ?>,
      careers: <?php echo json_encode(site_url('careers/upload_file')); ?>,
      autoDebit: <?php echo json_encode(site_url('ada/adasubmission')); ?>,
      application: <?php echo json_encode(site_url('apply_now/apply')); ?>
    });
    window.CableLinkRoutes = Object.freeze({
      home: <?php echo json_encode(site_url()); ?>,
      about: <?php echo json_encode(site_url('about')); ?>,
      advisories: <?php echo json_encode(site_url('advisories')); ?>,
      apply: <?php echo json_encode(site_url('apply')); ?>,
      faq: <?php echo json_encode(site_url('faq')); ?>,
      careers: <?php echo json_encode(site_url('careers')); ?>,
      channels: <?php echo json_encode(site_url('channels')); ?>,
      contact: <?php echo json_encode(site_url('contact')); ?>,
      internetPlans: <?php echo json_encode(site_url('internet-plans')); ?>,
      offices: <?php echo json_encode(site_url('offices')); ?>,
      payment: <?php echo json_encode(site_url('payment')); ?>,
      plans: <?php echo json_encode(site_url('plans')); ?>,
      privacy: <?php echo json_encode(site_url('privacy')); ?>,
      promos: <?php echo json_encode(site_url('promos')); ?>,
      services: <?php echo json_encode(site_url('services')); ?>,
      terms: <?php echo json_encode(site_url('terms')); ?>,
      troubleshooting: <?php echo json_encode(site_url('troubleshooting')); ?>
    });
    window.CableLinkFaqSearchEntries = <?php echo json_encode(isset($faq_search_entries) ? $faq_search_entries : array(), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
  </script>
  <script src="assets/modern/js/site-config.js?v=ci3-20260823" defer></script>
  <script src="assets/modern/js/site-shell-ci3.js?v=ci3-20260828-privacy-modal" defer></script>
  <script src="assets/modern/js/ci3-forms.js?v=ci3-20260831-careers-delivery" defer></script>
  <?php foreach ($head_scripts as $src): ?>
    <script src="<?php echo html_escape($src); ?>" defer></script>
  <?php endforeach; ?>
</head>
<body<?php echo $body_class ? ' class="'.html_escape($body_class).'"' : ''; ?> data-page="<?php echo html_escape(isset($body_page) && $body_page !== '' ? $body_page : $nav_page); ?>" data-nav-page="<?php echo html_escape($nav_page); ?>">
  <?php $this->load->view('modern/partials/header'); ?>
  <?php $this->load->view($content_view, isset($content_data) ? $content_data : array()); ?>
  <?php $this->load->view('modern/partials/footer'); ?>
  <?php $this->load->view('modern/partials/privacy_modal'); ?>
  <?php $this->load->view('modern/partials/search_modal'); ?>
</body>
</html>
