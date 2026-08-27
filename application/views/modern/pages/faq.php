<?php
$faq_groups = isset($faq_groups) && is_array($faq_groups) ? $faq_groups : array('subs' => array(), 'non_subs' => array());
$slugify = function ($value) {
    $value = strtolower(trim(strip_tags((string) $value)));
    $value = preg_replace('/[^a-z0-9]+/', '-', $value);
    return trim($value, '-') ?: 'general';
};
$audiences = array(
    'subs' => array('title' => 'Subscriber', 'eyebrow' => 'Current customer', 'copy' => 'Billing, account, and technical support', 'heading' => 'Subscriber FAQs', 'desc' => 'Already a Cablelink subscriber? Find answers for sales, billing, and service concerns.'),
    'non_subs' => array('title' => 'Non-Subscriber', 'eyebrow' => 'New customer', 'copy' => 'Plans, installation, and getting connected', 'heading' => 'Non-Subscriber FAQs', 'desc' => 'Planning a new connection? Find answers about plans, installation, pricing, and availability.'),
);
?>
<main id="main-content">
<section aria-labelledby="faq-title" class="hero hero--compact support-hero faq-hero"><div class="container hero__inner"><div class="hero__content">
<nav aria-label="Breadcrumb" class="breadcrumb"><a href="<?php echo site_url('faq'); ?>">Support</a><span aria-hidden="true" class="bc-sep">›</span><span aria-current="page" class="bc-cur">FAQ</span></nav>
<span class="section__tag hero__eyebrow">Support Center</span><h1 class="hero__title" id="faq-title">Frequently Asked Questions<span class="dot">.</span></h1>
<p class="hero__description">Answers below are loaded from Cablelink's existing FAQ database.</p>
</div></div></section>
<section aria-labelledby="faq-audience-title" class="section faq-directory"><div class="container">
<header class="section__header section-header--center"><span class="section__tag">Find your answer</span><h2 id="faq-audience-title">How can we help?</h2><p>Choose the group that best describes you, then select a topic.</p></header>
<form class="faq-search" data-faq-search-form role="search">
<label class="sr-only" for="faq-search-input">Search frequently asked questions</label>
<span aria-hidden="true" class="faq-search__icon"><svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="6.5"></circle><path d="m16 16 4 4"></path></svg></span>
<input aria-autocomplete="list" aria-controls="faq-search-results" autocomplete="off" id="faq-search-input" placeholder="Search for a question..." type="search">
<button aria-label="Clear FAQ search" class="faq-search__clear" data-faq-search-clear hidden type="button">&times;</button>
<div class="faq-search-results" id="faq-search-results" role="listbox" hidden></div>
<p aria-live="polite" class="faq-search__status" data-faq-search-status></p>
</form>
<div aria-label="FAQ audience" class="faq-audience-tabs" role="tablist">
<?php $audience_index = 0; foreach ($audiences as $audience_key => $meta): ?>
<button aria-controls="<?php echo $audience_key; ?>-faqs" aria-selected="<?php echo $audience_index === 0 ? 'true' : 'false'; ?>" class="faq-audience-tab<?php echo $audience_index === 0 ? ' is-active' : ''; ?>" data-faq-audience="<?php echo $audience_key; ?>" id="<?php echo $audience_key; ?>-tab" role="tab" type="button">
<span aria-hidden="true" class="faq-audience-tab__icon"><svg viewBox="0 0 24 24"><?php if ($audience_key === 'subs'): ?><circle cx="12" cy="8" r="3.25"></circle><path d="M5.5 20a6.5 6.5 0 0 1 13 0"></path><?php else: ?><circle cx="12" cy="12" r="8.5"></circle><path d="M12 8v8M8 12h8"></path><?php endif; ?></svg></span>
<span class="faq-audience-tab__content"><span class="faq-audience-tab__eyebrow"><?php echo html_escape($meta['eyebrow']); ?></span><span class="faq-audience-tab__title"><?php echo html_escape($meta['title']); ?></span><span class="faq-audience-tab__copy"><?php echo html_escape($meta['copy']); ?></span></span>
<span aria-hidden="true" class="faq-audience-tab__arrow action-arrow"><svg viewBox="0 0 24 24"><line x1="5" x2="19" y1="12" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg></span>
</button>
<?php $audience_index++; endforeach; ?>
</div>

<?php $audience_index = 0; foreach ($audiences as $audience_key => $meta): ?>
<?php $categories = isset($faq_groups[$audience_key]) && is_array($faq_groups[$audience_key]) ? $faq_groups[$audience_key] : array(); ?>
<section aria-labelledby="<?php echo $audience_key; ?>-tab" class="faq-audience-panel" id="<?php echo $audience_key; ?>-faqs" role="tabpanel"<?php echo $audience_index === 0 ? '' : ' hidden'; ?>>
<header class="faq-audience-panel__header"><h2><?php echo html_escape($meta['heading']); ?></h2><p><?php echo html_escape($meta['desc']); ?></p></header>
<?php if ($categories): ?>
<div aria-label="<?php echo html_escape($meta['title']); ?> FAQ categories" class="faq-category-tabs" role="tablist">
<?php $category_index = 0; foreach ($categories as $category_name => $topics): $panel_id = $audience_key . '-' . $slugify($category_name); ?>
<button aria-controls="<?php echo html_escape($panel_id); ?>" aria-selected="<?php echo $category_index === 0 ? 'true' : 'false'; ?>" class="faq-category-tab<?php echo $category_index === 0 ? ' is-active' : ''; ?>" data-faq-category="<?php echo html_escape($panel_id); ?>" role="tab" type="button"><?php echo html_escape($category_name); ?></button>
<?php $category_index++; endforeach; ?>
</div>
<?php $category_index = 0; foreach ($categories as $category_name => $topics): $panel_id = $audience_key . '-' . $slugify($category_name); ?>
<section class="faq-category-panel" id="<?php echo html_escape($panel_id); ?>" role="tabpanel"<?php echo $category_index === 0 ? '' : ' hidden'; ?>>
<?php $category_question_count = 0; foreach ($topics as $count_topic) $category_question_count += count($count_topic->items); ?>
<header class="faq-category-panel__header"><span aria-hidden="true" class="faq-category-panel__icon"><svg viewBox="0 0 24 24"><path d="M6 3h9l4 4v14H6z"></path><path d="M15 3v5h5M9 12h6M9 16h6"></path></svg></span><h3><?php echo html_escape($category_name); ?></h3><span class="faq-category-panel__count"><?php echo (int) $category_question_count; ?> <?php echo $category_question_count === 1 ? 'question' : 'questions'; ?></span></header>
<div class="faq-topic-list">
<?php foreach ($topics as $topic_index => $topic): ?>
<section aria-labelledby="<?php echo html_escape($panel_id . '-topic-' . $topic->id); ?>" class="faq-topic-group">
<header class="faq-topic-group__header"><h4 id="<?php echo html_escape($panel_id . '-topic-' . $topic->id); ?>"><?php echo html_escape($topic->title); ?></h4></header>
<?php foreach ($topic->items as $question_index => $item): $qid = 'faq-topic-' . (int) $topic->id . '-answer-' . (int) $item->id; $answer_id = $qid . '-content'; ?>
<article class="faq-accordion" data-faq-audience-label="<?php echo html_escape($meta['title']); ?>" data-faq-category-label="<?php echo html_escape($category_name); ?>" data-faq-search="<?php echo html_escape($item->question . ' ' . $topic->title . ' ' . $category_name . ' ' . strip_tags((string) $item->answer)); ?>" data-faq-topic-label="<?php echo html_escape($topic->title); ?>" id="<?php echo html_escape($qid); ?>"><h4><button aria-controls="<?php echo html_escape($answer_id); ?>" aria-expanded="false" class="faq-accordion__trigger" type="button"><span><?php echo html_escape($item->question); ?></span><span aria-hidden="true" class="faq-accordion__icon">+</span></button></h4><div class="faq-accordion__panel" hidden id="<?php echo html_escape($answer_id); ?>"><div class="faq-accordion__answer"><?php echo trim((string) $item->answer) !== '' ? $item->answer : '<p>Contact Cablelink customer service for more information.</p>'; ?></div></div></article>
<?php endforeach; ?>
</section>
<?php endforeach; ?>
</div>
</section>
<?php $category_index++; endforeach; ?>
<?php else: ?><p class="modern-content-empty">No published FAQ records are currently available for this audience.</p><?php endif; ?>
</section>
<?php $audience_index++; endforeach; ?>
</div></section>
<section aria-labelledby="faq-help-cta-title" class="faq-help-cta"><div class="container faq-help-cta__inner"><div class="faq-help-cta__content"><span class="eyebrow">Still need help?</span><h2 class="section-title" id="faq-help-cta-title">Talk to the Cablelink team.</h2><p>Our customer service team is ready to help with your account, service, or plan questions.</p></div><nav aria-label="More ways to get support" class="faq-help-cta__actions"><a class="faq-help-cta__card" data-config-link="viber" href="<?php echo site_url('contact'); ?>"><span class="faq-help-cta__card-copy"><strong>Chat with us</strong><small>Talk to our team via Viber Business</small></span></a><a class="faq-help-cta__card faq-help-cta__card--light" href="<?php echo site_url('contact'); ?>"><span class="faq-help-cta__card-copy"><strong>Contact us</strong><small>Speak with our customer care team</small></span></a></nav></div></section>
</main>
