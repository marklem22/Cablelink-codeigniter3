<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$dashboard_cards = array(
    array('carousel_active', 'Carousel Slides', 'Manage carousel', 'admin/carousel', 'carousel'),
    array('promo_active', 'Live Promotions', 'Manage promos', 'admin/promos', 'promos'),
    array('tvc_active', 'Active TVCs', 'Manage TVCs', 'admin/tvc', 'tvc'),
    array('advisory_active', 'Active Advisories', 'Manage advisories', 'admin/advisories', 'advisories'),
    array('faq_active', 'FAQ Topics', 'Manage FAQ', 'admin/faq', 'faq'),
    array('faq_answers', 'FAQ Answers', 'Review answers', 'admin/faq', 'answers'),
    array('offices', 'Offices', 'Manage offices', 'admin/offices', 'offices'),
    array('career_featured', 'Featured Careers', 'Manage careers', 'admin/careers', 'careers'),
    array('channels', 'Channel Records', 'Manage channels', 'admin/channels', 'channels'),
    array('packages', 'Package Records', 'Manage catalog', 'admin/catalog', 'catalog'),
    array('applications', 'Applications', 'View applications', 'admin/applications', 'applications'),
    array('troubleshooting_active', 'Troubleshooting Guides', 'Manage guides', 'admin/troubleshooting', 'troubleshooting'),
    array('payment_partners', 'Payment Partners', 'Manage partners', 'admin/payment-partners', 'payments'),
    array('service_areas', 'Service Areas', 'Manage coverage', 'admin/service-areas', 'areas'),
);

$dashboard_icon = function ($icon) {
    $paths = array(
        'carousel' => '<path d="M4 12a8 8 0 0 1 13.7-5.7"/><path d="M17.7 2.8v4.8h-4.8"/><path d="M20 12a8 8 0 0 1-13.7 5.7"/><path d="M6.3 21.2v-4.8h4.8"/>',
        'promos' => '<path d="M3 12 12 3h7a2 2 0 0 1 2 2v7l-9 9L3 12Z"/><circle cx="16.5" cy="7.5" r="1"/>',
        'tvc' => '<rect x="3" y="6" width="14" height="12" rx="2"/><path d="m9 10 4 2-4 2v-4ZM17 10l4-2v8l-4-2"/>',
        'advisories' => '<path d="M4 13V9l12-5v14L4 13Z"/><path d="M8 14l1 5h3l-1-4M18 9h2M18 13h2"/>',
        'faq' => '<circle cx="12" cy="12" r="8"/><path d="M9.5 9a2.7 2.7 0 1 1 4.2 2.2c-1.2.8-1.7 1.3-1.7 2.8M12 17h.01"/>',
        'answers' => '<path d="M20 11a7 7 0 0 1-7 7H8l-4 3 1.4-4.3A7 7 0 1 1 20 11Z"/><path d="M9 11h.01M12 11h.01M15 11h.01"/>',
        'offices' => '<rect x="6" y="3" width="12" height="18" rx="1"/><path d="M9 7h1M14 7h1M9 11h1M14 11h1M10 21v-5h4v5"/>',
        'careers' => '<rect x="3" y="7" width="18" height="12" rx="2"/><path d="M9 7V5h6v2M3 12h18M10 12v2h4v-2"/>',
        'channels' => '<rect x="3" y="6" width="18" height="13" rx="2"/><path d="M8 3l4 3 4-3M8 21h8M12 19v2M8 10h.01M12 10h.01M16 10h.01"/>',
        'catalog' => '<path d="m12 3 8 4.5v9L12 21l-8-4.5v-9L12 3Z"/><path d="m4 7.5 8 4.5 8-4.5M12 12v9"/>',
        'applications' => '<path d="M6 3h8l4 4v14H6V3Z"/><path d="M14 3v5h5M9 13h6M9 17h6"/>',
        'troubleshooting' => '<path d="m14.6 5.1 2.3-2.3 2.8 2.8-2.3 2.3 1.8 1.8-3 3-1.8-1.8-7.5 7.5-2.8-2.8 7.5-7.5-1.8-1.8 3-3 1.8 1.8Z"/><path d="m5 5 14 14M7.2 4.2 4.2 7.2l2.2 2.2 3-3-2.2-2.2Z"/>',
        'payments' => '<rect x="3" y="6" width="18" height="12" rx="2"/><path d="M3 10h18M7 15h4"/>',
        'areas' => '<path d="M19 10c0 5-7 10-7 10S5 15 5 10a7 7 0 1 1 14 0Z"/><circle cx="12" cy="10" r="2"/>',
    );
    return '<svg viewBox="0 0 24 24" role="img" aria-hidden="true" focusable="false">' . $paths[$icon] . '</svg>';
};
?>

<section class="ma-dashboard-hero">
  <div class="ma-dashboard-hero-icon" aria-hidden="true"><span></span><i></i><b></b></div>
  <div class="ma-dashboard-hero-copy">
    <p class="ma-kicker">Welcome back, <?php echo html_escape($admin_username); ?></p>
    <h2>Everything in one modern admin.</h2>
    <p>Manage the content already stored in Cablelink's existing database without jumping back to legacy admin pages.</p>
  </div>
  <a class="ma-btn ma-btn-primary ma-dashboard-hero-action" href="<?php echo site_url(); ?>" target="_blank" rel="noopener">Open public website <span aria-hidden="true">↗</span></a>
</section>

<section class="ma-stats" aria-label="Content overview">
<?php foreach ($dashboard_cards as $card): ?>
  <article class="ma-stat ma-stat--<?php echo html_escape($card[4]); ?>">
    <span class="ma-stat-icon"><?php echo $dashboard_icon($card[4]); ?></span>
    <div class="ma-stat-copy">
      <span><?php echo html_escape($card[1]); ?></span>
      <strong><?php echo (int) $counts[$card[0]]; ?></strong>
      <a href="<?php echo site_url($card[3]); ?>"><?php echo html_escape($card[2]); ?> <span aria-hidden="true">→</span></a>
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
    <article><div class="ma-map-title"><strong>Homepage</strong><code>carousel · promo · tvc</code></div><p>Hero slides, promotions, promo mechanics and TV commercials.</p></article>
    <article><div class="ma-map-title"><strong>Support &amp; locations</strong><code>faq · faq_answers · offices · troubleshoot</code></div><p>Subscriber/non-subscriber FAQ, office information and troubleshooting guides.</p></article>
    <article><div class="ma-map-title"><strong>Notices &amp; jobs</strong><code>advisory · advisory_text · careers · jobdescription</code></div><p>Public advisories, their detail paragraphs and the current careers listing.</p></article>
    <article><div class="ma-map-title"><strong>Channel catalog</strong><code>channelcategory · channels</code></div><p>Basic Lite, Basic 495, Basic Plus and other channel group records.</p></article>
    <article><div class="ma-map-title"><strong>Plans &amp; flyers</strong><code>packages · cabletv</code></div><p>Internet speed/price tiers, bundled TV details, visibility, ordering and Cable TV flyer images.</p></article>
    <article><div class="ma-map-title"><strong>Payment &amp; coverage</strong><code>payment_partners · areas · newratesareas</code></div><p>Payment instructions, partner links, service-area availability and coverage metadata.</p></article>
    <article><div class="ma-map-title"><strong>Applications</strong><code>application_2</code></div><p>Modern Apply Now submissions, customer documents and the WEB-YYYYMMDD-##### application reference.</p></article>
  </div>
  <p class="ma-note"><span class="ma-note-icon" aria-hidden="true">▤</span><span><strong>Database scope</strong><br>The dashboard uses the existing Cablelink tables. Review database migrations separately before applying them to any environment.</span></p>
</section>
