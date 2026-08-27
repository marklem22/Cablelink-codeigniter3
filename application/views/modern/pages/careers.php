<?php
$career_items = isset($career_items) && is_array($career_items) ? $career_items : array();
$to_lines = function ($value) {
    $value = preg_replace('/<\s*br\s*\/?\s*>/i', "\n", (string) $value);
    $value = preg_replace('/<\s*\/\s*li\s*>/i', "\n", $value);
    $value = html_entity_decode(strip_tags($value), ENT_QUOTES, 'UTF-8');
    $parts = preg_split('/[\r\n]+/', $value);
    $out = array();
    foreach ($parts as $part) {
        $part = trim(preg_replace('/^[\s•\-]+/', '', $part));
        if ($part !== '') $out[] = $part;
    }
    return $out;
};
?>
<main id="main-content">
<section aria-labelledby="careers-title" class="hero hero--compact support-hero careers-hero"><div class="container hero__inner"><div class="hero__content">
<nav aria-label="Breadcrumb" class="breadcrumb"><a href="<?php echo site_url(); ?>">Home</a><span aria-hidden="true" class="bc-sep">›</span><span aria-current="page" class="bc-cur">Careers</span></nav>
<span class="section__tag hero__eyebrow">Careers at Cablelink</span><h1 class="hero__title" id="careers-title">Build the next connection with us<span class="dot">.</span></h1><p class="hero__description">Featured positions and their requirements are loaded from Cablelink's careers database.</p>
</div></div></section>
<section aria-labelledby="featured-careers-title" class="section careers-opportunities"><div class="container careers-opportunities__layout">
<div class="careers-listing"><header class="section-header section-header--left"><span class="section__tag">Featured Careers</span><h2 class="section-title" id="featured-careers-title">Find a role that interests you.</h2><p>Select a published featured position to prepare an application inquiry.</p></header>
<div aria-label="Featured Cablelink careers" class="careers-list">
<?php if ($career_items): foreach ($career_items as $career): ?>
<?php $experience_lines = $to_lines($career->experience); ?>
<article class="card career-card" data-career-card="<?php echo (int) $career->ID; ?>">
<div class="career-card__top"><div><span class="career-card__department"><?php echo html_escape($career->department); ?></span><h3 class="card-title"><?php echo html_escape($career->job_title); ?></h3><span class="career-card__vacancies"><?php echo (int) $career->vacancies_available; ?> <?php echo (int) $career->vacancies_available === 1 ? 'vacancy' : 'vacancies'; ?> available</span><p class="career-card__location"><?php echo html_escape($career->location); ?></p></div><button aria-pressed="false" class="btn btn--secondary btn--sm career-card__select" data-select-career="<?php echo (int) $career->ID; ?>" type="button">Select role</button></div>
<details class="career-card__details"><summary>View requirements and responsibilities</summary><dl class="career-card__requirements">
<?php if (trim((string) $career->gender) !== '' || trim((string) $career->age) !== ''): ?><div><dt>Candidate profile</dt><dd><?php echo html_escape(trim((string) $career->gender . (trim((string) $career->age) !== '' ? '; ' . $career->age : ''))); ?></dd></div><?php endif; ?>
<?php if (trim(strip_tags((string) $career->course)) !== ''): ?><div><dt>Education</dt><dd><?php echo html_escape(trim(strip_tags(html_entity_decode((string) $career->course, ENT_QUOTES, 'UTF-8')))); ?></dd></div><?php endif; ?>
<?php if ($experience_lines): ?><div><dt>Experience and skills</dt><dd><ul><?php foreach ($experience_lines as $line): ?><li><?php echo html_escape($line); ?></li><?php endforeach; ?></ul></dd></div><?php endif; ?>
<?php if (!empty($career->descriptions)): ?><div><dt>Job description</dt><dd><ul><?php foreach ($career->descriptions as $description): ?><li><?php echo html_escape(trim(strip_tags(html_entity_decode((string) $description->detail, ENT_QUOTES, 'UTF-8')))); ?></li><?php endforeach; ?></ul></dd></div><?php endif; ?>
</dl></details>
</article>
<?php endforeach; else: ?><p class="modern-content-empty">No featured career records are currently published.</p><?php endif; ?>
</div></div>
<aside aria-labelledby="career-application-title" class="card careers-application"><div class="careers-application__heading"><span class="section__tag">Application inquiry</span><h2 class="card-title" id="career-application-title">Interested in a role?</h2><p>Select a position and provide your contact details. This continues to use Cablelink's existing careers submission workflow.</p></div>
<form action="<?php echo site_url('careers/upload_file'); ?>" class="careers-form" id="career-inquiry-form" method="post" novalidate>
<div class="field"><label class="field__label" for="career-position">Job position <span aria-hidden="true">*</span></label><select class="field__control" id="career-position" name="position" required><option value="">Select a featured position</option><?php foreach ($career_items as $career): ?><option data-location="<?php echo html_escape($career->location); ?>" value="<?php echo (int) $career->ID; ?>"><?php echo html_escape($career->job_title); ?> — <?php echo (int) $career->vacancies_available; ?> <?php echo (int) $career->vacancies_available === 1 ? 'vacancy' : 'vacancies'; ?></option><?php endforeach; ?></select></div>
<div class="field"><label class="field__label" for="career-office">Office or area</label><input aria-describedby="career-office-help" class="field__control" id="career-office" name="offices" readonly type="text"><p class="field__help" id="career-office-help">This is filled from the selected role.</p></div>
<div class="careers-form__row"><div class="field"><label class="field__label" for="career-name">Full name <span aria-hidden="true">*</span></label><input autocomplete="name" class="field__control" id="career-name" name="name" required type="text"></div><div class="field"><label class="field__label" for="career-contact-number">Contact number <span aria-hidden="true">*</span></label><input autocomplete="tel" class="field__control" id="career-contact-number" name="contactno" required type="tel"></div></div>
<div class="field"><label class="field__label" for="career-address">Address <span aria-hidden="true">*</span></label><input autocomplete="street-address" class="field__control" id="career-address" name="address" required type="text"></div>
<div class="field"><label class="field__label" for="career-email">Email address <span aria-hidden="true">*</span></label><input autocomplete="email" class="field__control" id="career-email" name="email" required type="email"></div>
<div class="careers-form__consent"><input id="career-privacy" name="dprivacy" required type="checkbox" value="1"><label for="career-privacy">I have read Cablelink's <a href="<?php echo site_url('privacy'); ?>">Privacy Notice</a> and consent to the use of my information for this employment inquiry.</label></div>
<button class="btn btn--primary btn--block" type="submit">Submit application inquiry <span aria-hidden="true" class="action-arrow"><svg viewBox="0 0 24 24"><line x1="5" x2="19" y1="12" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg></span></button><p aria-live="polite" class="form-status" hidden id="career-form-status" role="status"></p>
</form></aside>
</div></section>
</main>
