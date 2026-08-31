<?php
$office_items = isset($office_items) && is_array($office_items) ? $office_items : array();
$first_office = !empty($office_items) ? $office_items[0] : null;
?>
<main id="main-content">
<section class="hero hero--compact support-hero">
<div class="container hero__inner"><div class="hero__content">
<span class="section__tag">Walk-In Payment</span>
<h1 class="hero__title">Visit Our Payment Centers<span class="dot">.</span></h1>
<p class="hero__description">Prefer paying in person? Browse the Cablelink office details currently maintained in the website database.</p>
</div></div>
</section>
<section class="offices-section background-fixed" id="offices">
<div class="container"><div class="walkin-grid">
<div class="office-list custom-locations">
<?php if ($office_items): ?>
<?php foreach ($office_items as $index => $office): ?>
<?php
    $name = trim((string) $office->name);
    $address = trim(strip_tags((string) $office->address));
    $phone = trim((string) $office->Phone);
    $days = trim(strip_tags((string) $office->work_days));
    $hours = trim(strip_tags((string) $office->work_hours));
?>
<div aria-controls="selected-office-details" aria-pressed="<?php echo $index === 0 ? 'true' : 'false'; ?>"
     class="office-card<?php echo $index === 0 ? ' is-active' : ''; ?>"
     data-office="<?php echo html_escape($name); ?>"
     data-address="<?php echo html_escape($address); ?>"
     data-phone="<?php echo html_escape($phone); ?>"
     data-work-days="<?php echo html_escape($days); ?>"
     data-work-hours="<?php echo html_escape($hours); ?>"
     data-lat="<?php echo $office->latitude !== null ? html_escape((string) $office->latitude) : ''; ?>"
     data-lng="<?php echo $office->longitude !== null ? html_escape((string) $office->longitude) : ''; ?>"
     data-google-map="<?php echo html_escape(isset($office->google_map) ? trim((string) $office->google_map) : ''); ?>"
     data-map-url="<?php echo html_escape(trim((string) $office->view_map)); ?>"
     data-directions-url="<?php echo html_escape(trim((string) $office->view_directions)); ?>"
     data-street-url="<?php echo html_escape(trim((string) $office->view_street)); ?>"
     role="button" tabindex="0">
<div class="office-icon<?php echo $index % 2 ? ' orange-bg' : ''; ?>">
<svg viewBox="0 0 24 24" aria-hidden="true"><?php if ($index % 2): ?><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle><?php else: ?><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline><?php endif; ?></svg>
</div>
<div>
<div class="office-name"><?php echo html_escape($name); ?></div>
<div class="office-addr"><?php echo html_escape($address); ?></div>
<div class="office-hours"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg><?php echo html_escape(trim($days . ($days && $hours ? ', ' : '') . $hours)); ?></div>
</div>
</div>
<?php endforeach; ?>
<?php else: ?>
<p class="modern-content-empty">No office records are currently available.</p>
<?php endif; ?>
</div>

<div aria-label="Office locator map" class="map-panel">
<div class="map-panel__canvas">
<div class="map-status"><div class="map-badge"><svg viewBox="0 0 24 24"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg><?php echo count($office_items); ?> Listed Location<?php echo count($office_items) === 1 ? '' : 's'; ?></div><div class="map-help">Select a branch or map pin</div></div>
<div aria-label="Cablelink office locations map" class="map-canvas" id="office-map" role="application"></div>
<div class="map-fallback">Select an office to view its location details.</div>
</div>
<section aria-atomic="true" aria-live="polite" class="office-details" id="selected-office-details">
<div class="office-details__header"><span class="office-details__eyebrow">Selected payment center</span><h3 id="selected-office-name"><?php echo $first_office ? html_escape($first_office->name) : 'Cablelink Office'; ?></h3></div>
<dl class="office-details__fields">
<div class="office-details__field office-details__field--address"><dt><svg aria-hidden="true" viewBox="0 0 24 24"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>Address</dt><dd id="selected-office-address"><?php echo $first_office ? html_escape(strip_tags($first_office->address)) : '—'; ?></dd></div>
<div class="office-details__field" id="selected-office-phone-row"<?php echo (!$first_office || trim((string) $first_office->Phone) === '') ? ' hidden' : ''; ?>><dt><svg aria-hidden="true" viewBox="0 0 24 24"><path d="M5 4h4l2 5-2.5 1.5a12 12 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2C10.3 21 3 13.7 3 6a2 2 0 0 1 2-2Z"></path></svg>Phone</dt><dd><a href="<?php echo $first_office && trim((string) $first_office->Phone) !== '' ? 'tel:' . preg_replace('/[^0-9+]/', '', $first_office->Phone) : ''; ?>" id="selected-office-phone"><?php echo $first_office ? html_escape($first_office->Phone) : ''; ?></a></dd></div>
<div class="office-details__field"><dt><svg aria-hidden="true" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"></circle><path d="M12 7v5l3 2"></path></svg>Office hours</dt><dd id="selected-office-hours"><?php echo $first_office ? html_escape(trim(strip_tags($first_office->work_days) . ', ' . strip_tags($first_office->work_hours))) : '—'; ?></dd></div>
</dl>
<div class="office-details__actions" id="selected-office-actions"></div>
</section>
</div>
</div></div>
</section>
</main>
