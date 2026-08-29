<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$dashboard_cards = array(
    array('carousel_active', 'Carousel Slides', 'Manage carousel', 'admin/carousel', 'carousel', 'carousel'),
    array('promo_active', 'Live Promotions', 'Manage promos', 'admin/promos', 'promos', 'tag'),
    array('tvc_active', 'Active TVCs', 'Manage TVCs', 'admin/tvc', 'tvc', 'video'),
    array('advisory_active', 'Active Advisories', 'Manage advisories', 'admin/advisories', 'advisories', 'megaphone'),
    array('faq_active', 'FAQ Topics', 'Manage FAQ', 'admin/faq', 'faq', 'question'),
    array('faq_answers', 'FAQ Answers', 'Review answers', 'admin/faq', 'answers', 'chat'),
    array('offices', 'Offices', 'Manage offices', 'admin/offices', 'offices', 'building'),
    array('career_featured', 'Featured Careers', 'Manage careers', 'admin/careers', 'careers', 'briefcase'),
    array('channels', 'Channel Records', 'Manage channels', 'admin/channels', 'channels', 'television'),
    array('packages', 'Package Records', 'Manage catalog', 'admin/catalog', 'catalog', 'cube'),
    array('applications', 'Applications', 'View applications', 'admin/applications', 'applications', 'document'),
    array('troubleshooting_active', 'Troubleshooting Guides', 'Manage guides', 'admin/troubleshooting', 'troubleshooting', 'tools'),
    array('payment_partners', 'Payment Partners', 'Manage partners', 'admin/payment-partners', 'payments', 'credit-card'),
    array('service_areas', 'Service Areas', 'Manage coverage', 'admin/service-areas', 'areas', 'map-pin'),
);
?>

<section class="ma-dashboard-hero">
  <div class="ma-dashboard-hero-icon" aria-hidden="true"><span></span><i></i><b></b></div>
  <div class="ma-dashboard-hero-copy">
    <p class="ma-kicker">Welcome back, <?php echo html_escape($admin_username); ?></p>
    <h2>Everything in one modern admin.</h2>
    <p>Manage the content already stored in Cablelink's existing database without jumping back to legacy admin pages.</p>
  </div>
  <a class="ma-btn ma-btn-primary ma-dashboard-hero-action" href="<?php echo site_url(); ?>" target="_blank" rel="noopener">Open public website <?php echo ma_icon('external', 'h-4 w-4'); ?></a>
</section>

<section class="ma-stats" aria-label="Content overview">
<?php foreach ($dashboard_cards as $card): ?>
  <article class="ma-stat ma-stat--<?php echo html_escape($card[4]); ?>">
    <span class="ma-stat-icon"><?php echo ma_icon($card[5]); ?></span>
    <div class="ma-stat-copy">
      <span><?php echo html_escape($card[1]); ?></span>
      <strong><?php echo (int) $counts[$card[0]]; ?></strong>
      <a href="<?php echo site_url($card[3]); ?>"><?php echo html_escape($card[2]); ?> <span aria-hidden="true">&rarr;</span></a>
    </div>
  </article>
<?php endforeach; ?>
</section>

<section class="ma-panel ma-dashboard-map">
  <div class="ma-panel-head">
    <div><p class="ma-kicker">Database map</p><h2>What each admin module controls</h2></div>
    <span class="ma-count">Existing Cablelink DB</span>
  </div>
  <div class="ma-map-grid">
    <article><div class="ma-map-title"><strong>Homepage</strong><code>carousel &middot; promo &middot; tvc</code></div><p>Hero slides, promotions, promo mechanics and TV commercials.</p></article>
    <article><div class="ma-map-title"><strong>Support &amp; locations</strong><code>faq &middot; faq_answers &middot; offices &middot; troubleshoot</code></div><p>Subscriber/non-subscriber FAQ, office information and troubleshooting guides.</p></article>
    <article><div class="ma-map-title"><strong>Notices &amp; jobs</strong><code>advisory &middot; advisory_text &middot; careers &middot; jobdescription</code></div><p>Public advisories, their detail paragraphs and the current careers listing.</p></article>
    <article><div class="ma-map-title"><strong>Channel catalog</strong><code>channelcategory &middot; channels</code></div><p>Basic Lite, Basic 495, Basic Plus and other channel group records.</p></article>
    <article><div class="ma-map-title"><strong>Plans &amp; flyers</strong><code>packages &middot; cabletv</code></div><p>Internet speed/price tiers, bundled TV details, visibility, ordering and Cable TV flyer images.</p></article>
    <article><div class="ma-map-title"><strong>Payment &amp; coverage</strong><code>payment_partners &middot; payment_partner_instructions &middot; areas &middot; newratesareas</code></div><p>Payment facilities, normalized instruction sections, partner links, service-area availability and coverage metadata.</p></article>
    <article><div class="ma-map-title"><strong>Applications</strong><code>application_2</code></div><p>Modern Apply Now submissions, customer documents and the WEB-YYYYMMDD-00001 application reference.</p></article>
  </div>
  <p class="ma-note"><span class="ma-note-icon"><?php echo ma_icon('database', 'h-4 w-4'); ?></span><span><strong>Database scope</strong><br>The dashboard uses the existing Cablelink tables. Review database migrations separately before applying them to any environment.</span></p>
</section>
