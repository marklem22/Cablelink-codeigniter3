<?php
$advisory_items = isset($advisory_items) && is_array($advisory_items) ? $advisory_items : array();
$advisory_payload = array();
foreach ($advisory_items as $item) {
    $advisory_payload[(string) $item->ID] = array(
        'id' => (int) $item->ID,
        'title' => trim((string) $item->title) !== '' ? (string) $item->title : (string) $item->s_title,
        'type' => $item->public_category === 'service' ? 'Service Advisory' : 'Channel Advisory',
        'category' => $item->public_category,
        'image' => base_url('assets/img/advisory/' . rawurlencode((string) $item->img_name_bg)),
        'detail' => (string) $item->full_detail,
    );
}
?>
<main id="main-content">
<section aria-labelledby="advisories-title" class="hero hero--compact advisories-hero"><div class="container hero__inner"><div class="hero__content advisories-hero__content">
<nav aria-label="Breadcrumb" class="breadcrumb"><a href="<?php echo site_url(); ?>">Home</a><span aria-hidden="true" class="bc-sep">/</span><a href="<?php echo site_url('faq'); ?>">Support</a><span aria-hidden="true" class="bc-sep">/</span><span aria-current="page" class="bc-cur">Advisories</span></nav>
<span class="section__tag hero__eyebrow">Stay informed</span><h1 class="page-title hero__title" id="advisories-title">Cablelink Advisories<span class="dot">.</span></h1><p class="body-copy hero__description">Published advisories are loaded directly from Cablelink's existing advisory database.</p>
</div></div></section>
<section aria-labelledby="advisories-list-title" class="advisories-section section"><div class="container">
<header class="section-header section-header--center section-header--narrow"><span class="eyebrow">Latest updates</span><h2 class="section-title" id="advisories-list-title">What's new at Cablelink</h2><p class="section-description">Browse all currently published announcements.</p></header>
<div aria-label="Advisory categories" class="advisory-tabs" role="tablist"><button aria-controls="advisory-gallery" aria-selected="true" class="btn btn--secondary advisory-tabs__button is-active" data-advisory-tab="all" role="tab" type="button">All Advisories</button><button aria-controls="advisory-gallery" aria-selected="false" class="btn btn--secondary advisory-tabs__button" data-advisory-tab="channel" role="tab" type="button">Channel Advisories</button><button aria-controls="advisory-gallery" aria-selected="false" class="btn btn--secondary advisory-tabs__button" data-advisory-tab="service" role="tab" type="button">Service Advisories</button></div>
<p class="advisory-empty" data-advisory-empty hidden>No published advisories are available in this category.</p>
<div class="card-grid advisory-gallery" id="advisory-gallery" role="tabpanel">
<?php if ($advisory_items): ?>
<?php foreach ($advisory_items as $index => $item): ?>
<?php $title = trim((string) $item->title) !== '' ? (string) $item->title : (string) $item->s_title; ?>
<article class="card advisory-card" data-advisory-category="<?php echo html_escape($item->public_category); ?>" data-advisory-id="<?php echo (int) $item->ID; ?>">
<?php if (trim((string) $item->img_name_bg) !== ''): ?><div class="advisory-card__image"><img alt="<?php echo html_escape($title); ?>" loading="<?php echo $index < 2 ? 'eager' : 'lazy'; ?>" src="<?php echo base_url('assets/img/advisory/' . rawurlencode((string) $item->img_name_bg)); ?>"></div><?php endif; ?>
<div class="advisory-card__content"><h3 class="advisory-card__title"><?php echo html_escape($title); ?></h3><?php if (trim((string) $item->public_summary) !== ''): ?><p class="advisory-card__summary"><?php echo html_escape($item->public_summary); ?></p><?php endif; ?><button aria-haspopup="dialog" class="btn btn--primary btn--sm advisory-card__link" data-advisory-open type="button">Learn more</button></div>
</article>
<?php endforeach; ?>
<?php else: ?><p class="modern-content-empty">No published advisories are currently available.</p><?php endif; ?>
</div></div></section>
<dialog aria-labelledby="advisory-dialog-title" class="advisory-dialog" data-advisory-dialog><div class="advisory-dialog__layout"><button aria-label="Close advisory details" class="advisory-dialog__close" data-advisory-close type="button">×</button><div class="advisory-dialog__media"><img alt="" data-advisory-dialog-image src=""></div><div class="advisory-dialog__content"><p class="advisory-dialog__type" data-advisory-dialog-type></p><h2 data-advisory-dialog-title id="advisory-dialog-title"></h2><div class="advisory-dialog__detail" data-advisory-dialog-detail></div></div></div></dialog>
<script>window.CablelinkAdvisories=<?php echo json_encode($advisory_payload, JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE|JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT); ?>;</script>
</main>
