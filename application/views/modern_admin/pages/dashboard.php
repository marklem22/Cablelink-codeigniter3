<section class="ma-dashboard-hero">
  <div><p class="ma-kicker">Website control center</p><h2>Everything in one modern admin.</h2><p>Manage the content already stored in Cablelink's existing database without jumping back to the legacy admin pages.</p></div>
  <a class="ma-btn ma-btn-primary" href="<?php echo site_url(); ?>" target="_blank" rel="noopener">Open public website</a>
</section>
<section class="ma-stats">
<div class="ma-stat"><span>Active carousel slides</span><strong><?php echo (int) $counts['carousel_active']; ?></strong><a href="<?php echo site_url('admin/carousel'); ?>">Manage carousel</a></div>
<div class="ma-stat"><span>Live promotions</span><strong><?php echo (int) $counts['promo_active']; ?></strong><a href="<?php echo site_url('admin/promos'); ?>">Manage promos</a></div>
<div class="ma-stat"><span>Active TVCs</span><strong><?php echo (int) $counts['tvc_active']; ?></strong><a href="<?php echo site_url('admin/tvc'); ?>">Manage TVCs</a></div>
<div class="ma-stat"><span>Active advisories</span><strong><?php echo (int) $counts['advisory_active']; ?></strong><a href="<?php echo site_url('admin/advisories'); ?>">Manage advisories</a></div>
<div class="ma-stat"><span>Active FAQ topics</span><strong><?php echo (int) $counts['faq_active']; ?></strong><a href="<?php echo site_url('admin/faq'); ?>">Manage FAQ</a></div>
<div class="ma-stat"><span>FAQ answers</span><strong><?php echo (int) $counts['faq_answers']; ?></strong><a href="<?php echo site_url('admin/faq'); ?>">Review answers</a></div>
<div class="ma-stat"><span>Offices</span><strong><?php echo (int) $counts['offices']; ?></strong><a href="<?php echo site_url('admin/offices'); ?>">Manage offices</a></div>
<div class="ma-stat"><span>Featured careers</span><strong><?php echo (int) $counts['career_featured']; ?></strong><a href="<?php echo site_url('admin/careers'); ?>">Manage careers</a></div>
<div class="ma-stat"><span>Channel records</span><strong><?php echo (int) $counts['channels']; ?></strong><a href="<?php echo site_url('admin/channels'); ?>">Manage channels</a></div>
<div class="ma-stat"><span>Package records</span><strong><?php echo (int) $counts['packages']; ?></strong><a href="<?php echo site_url('admin/catalog'); ?>">Manage catalog</a></div>
<div class="ma-stat"><span>Applications</span><strong><?php echo (int) $counts['applications']; ?></strong><a href="<?php echo site_url('admin/applications'); ?>">View applications</a></div>
<div class="ma-stat"><span>Live troubleshooting guides</span><strong><?php echo (int) $counts['troubleshooting_active']; ?></strong><a href="<?php echo site_url('admin/troubleshooting'); ?>">Manage guides</a></div>
<div class="ma-stat"><span>Payment partners</span><strong><?php echo (int) $counts['payment_partners']; ?></strong><a href="<?php echo site_url('admin/payment-partners'); ?>">Manage partners</a></div>
<div class="ma-stat"><span>Service areas</span><strong><?php echo (int) $counts['service_areas']; ?></strong><a href="<?php echo site_url('admin/service-areas'); ?>">Manage coverage</a></div>
</section>
<section class="ma-panel">
<div class="ma-panel-head"><div><p class="ma-kicker">Database map</p><h2>What each admin module controls</h2></div><span class="ma-count">Existing Cablelink DB</span></div>
<div class="ma-map-grid">
<div><strong>Homepage</strong><code>carousel · promo · tvc</code><p>Hero slides, promotions, promo mechanics and TV commercials.</p></div>
<div><strong>Support &amp; locations</strong><code>faq · faq_answers · offices · troubleshoot</code><p>Subscriber/non-subscriber FAQ, office information and troubleshooting guides.</p></div>
<div><strong>Notices &amp; jobs</strong><code>advisory · advisory_text · careers · jobdescription</code><p>Public advisories, their detail paragraphs and the current careers listing.</p></div>
<div><strong>Channel catalog</strong><code>channelcategory · channels</code><p>Basic Lite, Basic 495, Basic Plus and other channel group records.</p></div>
<div><strong>Plans &amp; flyers</strong><code>packages · cabletv</code><p>Internet speed/price tiers, bundled TV details, visibility, ordering and Cable TV flyer images.</p></div>
<div><strong>Payment &amp; coverage</strong><code>payment_partners · areas · newratesareas</code><p>Payment instructions, partner links, service-area availability and coverage metadata.</p></div><div><strong>Applications</strong><code>application_2</code><p>Modern Apply Now submissions, customer documents and the WEB-YYYYMMDD-##### application reference.</p></div>
</div>
<p class="ma-note">Run <code>database/2026-08-26_cms_requirements.sql</code> once. It extends the existing package and service-area tables only where required by the client CMS scope, while preserving legacy rows.</p>
</section>
