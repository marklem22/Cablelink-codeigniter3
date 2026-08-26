<?php
$promo_items = isset($promo_items) && is_array($promo_items) ? $promo_items : array();
$featured_promo = !empty($promo_items) ? $promo_items[0] : null;
$promo_image = function ($filename) {
    return $filename ? base_url('assets/img/promo/' . rawurlencode(basename($filename))) : '';
};
$promo_action = function ($promo) {
    foreach (array('google_form', 'promo_form') as $field) {
        $value = isset($promo->{$field}) ? trim((string) $promo->{$field}) : '';
        if ($value && preg_match('#^https?://#i', $value)) return $value;
    }
    return site_url('contact');
};
$promo_is_external = function ($url) {
    return (bool) preg_match('#^https?://#i', (string) $url);
};
?>
<main id="main-content">
<section aria-label="Featured Promotions" class="hero hero--promos">
<div aria-hidden="true" class="hero-radial-1"></div>
<div aria-hidden="true" class="hero-radial-2"></div>
<div class="container hero__inner">
<div class="hero__content">
<span class="section__tag hero__eyebrow anim-1">Cablelink Special Offers</span>
<h1 class="hero__title anim-2">Discover More Ways to Save and <span class="hero__stay-connected">Stay Connected<span class="dot">.</span></span></h1>
<p class="hero__description anim-3">Explore the latest Cablelink offers for faster internet, better TV, and more value at home. Promotions shown here are published directly from the Cablelink content database.</p>
<div class="hero__actions anim-4">
<a class="button button--primary btn-primary" href="#promos">Browse All Promos <span aria-hidden="true" class="action-arrow"><svg viewBox="0 0 24 24"><line x1="5" x2="19" y1="12" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg></span></a>
<a class="button button--outline btn-outline-white" href="<?php echo site_url('plans'); ?>">View Plans <svg viewBox="0 0 24 24"><polyline points="9 18 15 12 9 6"></polyline><polyline points="3 18 9 12 3 6"></polyline></svg></a>
</div>
<div class="hero-trust anim-4">
<div class="trust-pill"><svg viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>Official Cablelink Offers</div>
<div class="trust-pill"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>Updated from Admin</div>
<div class="trust-pill"><svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"></polyline></svg>Active Promos Only</div>
</div>
</div>

<?php if ($featured_promo):
    $featured_image = $promo_image(!empty($featured_promo->img_bg) ? $featured_promo->img_bg : $featured_promo->img_home);
    $featured_action = $promo_action($featured_promo);
?>
<div aria-hidden="true" class="hero-featured-wrap">
<div class="hero-float-badge badge-left"><div class="fb-icon blue"><svg viewBox="0 0 24 24"><path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"></path></svg></div><div><div class="fb-num">LIVE</div><div class="fb-lbl">Published Promo</div></div></div>
<div class="hero-float-badge badge-right"><div class="fb-icon orange"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"></circle><path d="M12 8v4l3 3"></path></svg></div><div><div class="fb-num" style="color:var(--orange)">NEW</div><div class="fb-lbl">Latest Offer</div></div></div>
<div class="hero-featured-card">
<div class="hfc-image hero-promo-image" style="background-image:linear-gradient(180deg,rgba(0,35,110,.12),rgba(0,35,110,.2)),url('<?php echo html_escape($featured_image); ?>')"><div class="hfc-img-pattern"></div><div class="hfc-badge">Featured Cablelink Deal</div></div>
<div class="hfc-body">
<div class="hfc-cat"><?php echo html_escape($featured_promo->name); ?></div>
<div class="hfc-title"><?php echo html_escape($featured_promo->title); ?></div>
<div class="hfc-desc"><?php echo html_escape(character_limiter(trim((string) $featured_promo->public_detail), 180)); ?></div>
<a class="hfc-cta" href="<?php echo html_escape($featured_action); ?>"<?php echo $promo_is_external($featured_action) ? ' target="_blank" rel="noopener"' : ''; ?>>View Offer <span aria-hidden="true" class="action-arrow"><svg viewBox="0 0 24 24"><line x1="5" x2="19" y1="12" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg></span></a>
</div>
</div>
</div>
<?php endif; ?>
</div>
</section>

<section aria-label="Promotions grid" class="promo-section" id="promos">
<div aria-hidden="true" class="container section-label"><div class="section-label-line"></div><span class="section-label-text">Current Promotions</span><div class="section-label-line"></div></div>
<div class="container promo-grid" id="promoCards" role="list">
<?php foreach ($promo_items as $index => $promo):
    $image = $promo_image($promo->img_home);
    $action = $promo_action($promo);
    $category = trim((string) $promo->name) !== '' ? $promo->name : 'Cablelink Promo';
    $updated = !empty($promo->date_updated) && $promo->date_updated !== '0000-00-00 00:00:00' ? date('M j, Y', strtotime($promo->date_updated)) : 'Current offer';
?>
<article aria-label="<?php echo html_escape($promo->title); ?>" class="promo-card<?php echo $index === 0 ? ' featured' : ''; ?>" data-category="<?php echo html_escape(strtolower($category)); ?>" data-date="<?php echo html_escape(substr((string) $promo->date_updated, 0, 10)); ?>" data-price="0" id="promo-<?php echo (int) $promo->ID; ?>" role="listitem">
<div class="card-image promo-photo-image" style="background-image:linear-gradient(180deg,rgba(0,35,110,.12),rgba(0,35,110,.24)),url('<?php echo html_escape($image); ?>')">
<div class="card-img-grid"></div>
<div class="promo-badge-overlay"><?php if ($index === 0): ?><span class="promo-badge badge-featured">⭐ Featured</span><?php endif; ?><span class="promo-badge badge-new">Active</span></div>
</div>
<div class="card-body">
<div class="card-meta"><span class="card-cat<?php echo $index === 0 ? ' cat-orange' : ''; ?>"><?php echo html_escape($category); ?></span><div class="card-cat-dot"></div><span class="card-validity"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg><?php echo html_escape($updated); ?></span></div>
<h2 class="card-title"><?php echo html_escape($promo->title); ?></h2>
<span class="card-mechanics-label">Details</span>
<p class="card-desc"><?php echo html_escape(trim((string) $promo->public_detail)); ?></p>
<div class="card-tags"><span class="card-tag">Cablelink Offer</span><span class="card-tag">Limited Availability</span></div>
<div class="card-footer"><div class="card-price">Contact us<span class="price-period"> for complete mechanics</span></div><a aria-label="View <?php echo html_escape($promo->title); ?>" class="card-learn<?php echo $index === 0 ? ' orange-btn' : ''; ?>" href="<?php echo html_escape($action); ?>"<?php echo $promo_is_external($action) ? ' target="_blank" rel="noopener"' : ''; ?>><?php echo $promo_is_external($action) ? 'Open Promo' : 'Inquire Now'; ?> <span aria-hidden="true" class="action-arrow"><svg viewBox="0 0 24 24"><line x1="5" x2="19" y1="12" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg></span></a></div>
</div>
</article>
<?php endforeach; ?>

<?php if (empty($promo_items)): ?>
<div aria-live="polite" class="empty-state" id="emptyState" style="display:flex">
<div class="empty-icon"><svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"></circle><line x1="21" x2="16.65" y1="21" y2="16.65"></line></svg></div>
<h3>No active promos</h3><p>No promotions are currently marked as visible and unexpired in the database.</p>
</div>
<?php else: ?><div aria-live="polite" class="empty-state" id="emptyState"><div class="empty-icon"><svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"></circle><line x1="21" x2="16.65" y1="21" y2="16.65"></line></svg></div><h3>No promos found</h3><p>Try a different filter or search term.</p></div><?php endif; ?>
</div>
</section>

<section aria-label="Call to action" class="cta-section">
<div aria-hidden="true" class="cta-bg-accent"></div>
<div class="container cta-inner"><span class="section__tag">Choose Your Next Step</span><h2 class="cta-h2">Ready to Get <span class="cta-accent">Connected?</span></h2><p class="cta-desc">Review the available plans, then provide your location for a serviceability review.</p><div class="cta-buttons"><a class="button button--primary btn-cta-primary" href="<?php echo site_url('plans'); ?>"><svg viewBox="0 0 24 24"><rect height="14" rx="2" width="20" x="2" y="3"></rect><line x1="8" x2="16" y1="21" y2="21"></line><line x1="12" x2="12" y1="17" y2="21"></line></svg>View All Plans</a><a class="button button--primary btn-cta-orange" href="<?php echo site_url('apply'); ?>">Get Connected <span aria-hidden="true" class="action-arrow"><svg viewBox="0 0 24 24"><line x1="5" x2="19" y1="12" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg></span></a></div></div>
</section>

<dialog aria-labelledby="promo-dialog-title" class="promo-dialog" id="promo-dialog">
<button aria-label="Close promo details" class="promo-dialog__close" data-promo-dialog-close type="button">×</button>
<div class="promo-dialog__layout"><div aria-hidden="true" class="promo-dialog__media" data-promo-dialog-media></div><div class="promo-dialog__content"><p class="promo-dialog__type" data-promo-dialog-type></p><h2 data-promo-dialog-title id="promo-dialog-title"></h2><p data-promo-dialog-detail></p><div class="promo-dialog__footer"><p class="promo-dialog__price" data-promo-dialog-price></p><a class="card-learn" data-promo-dialog-action></a></div></div></div>
</dialog>
</main>
<script>
(function(){
  'use strict';
  var cards = Array.from(document.querySelectorAll('.promo-card[data-category]'));
  if ('IntersectionObserver' in window) {
    var observer = new IntersectionObserver(function(entries){entries.forEach(function(entry){if(entry.isIntersecting){entry.target.classList.add('visible');observer.unobserve(entry.target);}});},{threshold:0.12,rootMargin:'0px 0px -40px 0px'});
    cards.forEach(function(card){observer.observe(card);});
  } else { cards.forEach(function(card){card.classList.add('visible');}); }
  document.querySelectorAll('a[href="#promos"]').forEach(function(a){a.addEventListener('click',function(e){e.preventDefault();document.getElementById('promos').scrollIntoView({behavior:'smooth',block:'start'});});});
}());
</script>
