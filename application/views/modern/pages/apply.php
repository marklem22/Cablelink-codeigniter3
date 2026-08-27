<?php
$service_areas = isset($service_areas) ? $service_areas : array();
$internet_plans = isset($internet_plans) ? $internet_plans : array();
$cable_plans = isset($cable_plans) ? $cable_plans : array();
$coverage_map = array();
foreach ($service_areas as $area) {
    $notes = trim((string)$area->region_name);
    if ($notes === '' && !empty($area->subareas)) {
        $names = array();
        foreach ($area->subareas as $sub) $names[] = trim((string)$sub->name);
        $notes = implode(', ', array_slice(array_filter($names), 0, 3));
    }
    if ($area->latitude !== null && $area->longitude !== null) {
        if (!empty($area->iblaze_available)) $coverage_map[] = array('provider'=>'iblaze','name'=>(string)$area->name,'lat'=>(float)$area->latitude,'lng'=>(float)$area->longitude,'radius'=>4500,'notes'=>$notes);
        if (!empty($area->fiberlink_available)) $coverage_map[] = array('provider'=>'fiberlink','name'=>(string)$area->name,'lat'=>(float)$area->latitude,'lng'=>(float)$area->longitude,'radius'=>4500,'notes'=>$notes);
    }
}
$js_plans = array('supercharged'=>array('iblaze'=>array(),'fiberlink'=>array()),'turbocharged'=>array('iblaze'=>array(),'fiberlink'=>array()));
foreach ($internet_plans as $plan) {
    $family = strtolower(trim((string)$plan->plan_family));
    $tech = strtolower(trim((string)$plan->technology));
    if (!isset($js_plans[$family]) || !isset($js_plans[$family][$tech])) continue;
    $js_plans[$family][$tech][] = array('speed'=>(int)$plan->speed_mbps . ' Mbps','price'=>'₱' . number_format((float)$plan->monthly_price, 0),'tech'=>$tech === 'fiberlink' ? 'FiberLink FTTH' : 'I-Blaze DOCSIS','tv'=>(string)$plan->tv_package,'key'=>(string)$plan->package_name);
}
?>
<script>window.CableLinkCoverageAreas = <?php echo json_encode($coverage_map, JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE); ?>;</script>
<main id="main-content">
<section aria-labelledby="apply-title" class="hero hero--apply hero--compact">
<div class="hero__glow hero__glow--apply"></div>
<div class="container hero__inner">
<div class="hero__content">
<nav aria-label="Breadcrumb" class="breadcrumb">
<a href="<?php echo site_url(); ?>">Home</a>
<span aria-hidden="true" class="bc-sep">›</span>
<span aria-current="page" class="bc-cur">Apply for Service</span>
</nav>
<span class="section__tag hero__eyebrow">New Connection</span>
<h1 class="hero__title" id="apply-title">Apply for a New Connection</h1>
<p class="hero__description">Get connected with CableLink Internet and Cable TV services in just a few simple steps.</p>
</div>
</div>
</section>
<!-- COVERAGE AREAS -->
<section aria-labelledby="coverage-title" class="coverage-section background-fixed" id="coverage-areas">
<div class="container coverage-layout">
<div class="coverage-panel">
<header class="section__header coverage-head">
<span class="section__tag">Service Availability</span>
<h2 id="coverage-title">Coverage Areas for Iblaze &amp; Fiberlink</h2>
<p>Explore the available service areas and find coverage in your location before choosing a plan.</p>
</header>
<div aria-label="Coverage provider" class="coverage-tabs" role="tablist">
<button aria-selected="true" class="coverage-tab is-active" data-tab="iblaze" role="tab" type="button"><span class="coverage-tab-dot iblaze"></span>Iblaze <span class="coverage-tab-sub">(Cable Internet)</span></button>
<button aria-selected="false" class="coverage-tab" data-tab="fiberlink" role="tab" type="button"><span class="coverage-tab-dot fiberlink"></span>Fiberlink <span class="coverage-tab-sub">(Fiber Internet)</span></button>
</div>
<div class="coverage-items" data-panel="iblaze">
<?php $shown=0; foreach($service_areas as $area): if(empty($area->iblaze_available)) continue; $meta=trim((string)$area->region_name); if($meta===''&&!empty($area->subareas)) $meta=count($area->subareas).' listed service locations'; ?>
<button class="coverage-item" data-area="<?php echo html_escape($area->name); ?>" data-provider="iblaze" data-zoom="12.5" type="button"><span aria-hidden="true" class="coverage-item-pin iblaze">●</span><span class="coverage-item-text"><span class="coverage-item-name"><?php echo html_escape($area->name); ?></span><span class="coverage-item-meta"><?php echo html_escape($meta!==''?$meta:'I-Blaze service area'); ?></span></span><span aria-hidden="true" class="coverage-item-chevron">›</span></button>
<?php $shown++; endforeach; if(!$shown): ?><p class="modern-content-empty">No I-Blaze service areas are currently published.</p><?php endif; ?>
</div>
<div class="coverage-items" data-panel="fiberlink" hidden="">
<?php $shown=0; foreach($service_areas as $area): if(empty($area->fiberlink_available)) continue; $meta=trim((string)$area->region_name); if($meta===''&&!empty($area->subareas)) $meta=count($area->subareas).' listed service locations'; ?>
<button class="coverage-item" data-area="<?php echo html_escape($area->name); ?>" data-provider="fiberlink" data-zoom="12.5" type="button"><span aria-hidden="true" class="coverage-item-pin fiberlink">●</span><span class="coverage-item-text"><span class="coverage-item-name"><?php echo html_escape($area->name); ?></span><span class="coverage-item-meta"><?php echo html_escape($meta!==''?$meta:'FiberLink service area'); ?></span></span><span aria-hidden="true" class="coverage-item-chevron">›</span></button>
<?php $shown++; endforeach; if(!$shown): ?><p class="modern-content-empty">No FiberLink service areas are currently published.</p><?php endif; ?>
</div>
<button class="coverage-view-all" type="button">View All Coverage Areas <span aria-hidden="true">→</span></button>
</div>
<div aria-label="Coverage area map" class="coverage-map-shell">
<div aria-hidden="true" class="coverage-map-toolbar"><div class="coverage-map-pill"><span class="iblaze"></span>Iblaze Coverage</div><div class="coverage-map-pill"><span class="fiberlink"></span>Fiberlink Coverage</div></div>
<div aria-label="Cable Link proposed coverage area map" class="coverage-map" id="coverage-map" role="application"></div>
<div class="coverage-map-fallback">Loading coverage map...</div>
</div>
</div>
</section>
<!-- APPLICATION FORM -->
<section class="apply-section" id="application-journey">
<div class="container apply-layout">
<!-- STEP INDICATOR -->
<div class="steps-strip">
<ul class="steps-list" id="stepsList">
<li class="step-item active" id="si1">
<div class="step-num"><span class="n">1</span></div>
<div class="step-label">Service</div>
</li>
<div class="step-connector" id="sc1"></div>
<li class="step-item" id="si2">
<div class="step-num"><span class="n">2</span></div>
<div class="step-label">Plan</div>
</li>
<div class="step-connector" id="sc2"></div>
<li class="step-item" id="si3">
<div class="step-num"><span class="n">3</span></div>
<div class="step-label">Personal Info</div>
</li>
<div class="step-connector" id="sc3"></div>
<li class="step-item" id="si4">
<div class="step-num"><span class="n">4</span></div>
<div class="step-label">Address</div>
</li>
<div class="step-connector" id="sc4"></div>
<li class="step-item" id="si5">
<div class="step-num"><span class="n">5</span></div>
<div class="step-label">Review</div>
</li>
</ul>
</div>
<!-- FORM AREA -->
<div class="form-area" id="formArea">
<!-- STEP 1: Service Selection -->
<div class="step-block active-step" id="step1">
<div class="step-card step-card--service">
<div class="step-card-head">
<div class="step-num-badge"><div class="badge-dot"></div> Step 1 of 5</div>
<h2>Choose Your Service</h2>
<p>Select the type of connection you'd like to apply for.</p>
</div>
<div class="service-cards">
<div class="svc-select-card" id="svcTV" onclick="selectService('tv')">
<div class="svc-check"><svg viewbox="0 0 24 24"><polyline points="20 6 9 17 4 12"></polyline></svg></div>
<div class="svc-select-icon">
<svg viewbox="0 0 24 24"><rect height="15" rx="2" width="20" x="2" y="7"></rect><polyline points="17 2 12 7 7 2"></polyline></svg>
</div>
<h3>Cable TV</h3>
<p>53–126 live channels across Basic, Basic Lite, and Basic Plus packages.</p>
</div>
<div class="svc-select-card" id="svcBundle" onclick="selectService('bundle')">
<div class="svc-check"><svg viewbox="0 0 24 24"><polyline points="20 6 9 17 4 12"></polyline></svg></div>
<div class="svc-select-icon">
<svg viewbox="0 0 24 24"><path d="M5 12.55a11 11 0 0 1 14.08 0M1.42 9a16 16 0 0 1 21.16 0M8.53 16.11a6 6 0 0 1 6.95 0M12 20h.01"></path></svg>
</div>
<h3>Internet Bundle</h3>
<p>High-speed internet plus included Cable TV — Supercharged or Turbocharged.</p>
</div>
</div>
<div class="step-nav">
<p class="service-step-legal">By continuing, you acknowledge CableLink’s <a href="<?php echo site_url('terms'); ?>" rel="noopener noreferrer" target="_blank">Terms of Service</a> and <a href="<?php echo site_url('privacy'); ?>" rel="noopener noreferrer" target="_blank">Privacy Policy</a>.</p>
<button class="button button--primary btn-next" disabled="" id="nextBtn1" onclick="goStep(2)">
            Continue <svg viewbox="0 0 24 24"><polyline points="9 18 15 12 9 6"></polyline></svg>
</button>
</div>
</div>
</div>
<!-- STEP 2: Plan Selection -->
<div class="step-block" id="step2">
<div class="step-card">
<div class="step-card-head">
<div class="step-num-badge"><div class="badge-dot"></div> Step 2 of 5</div>
<h2>Choose Your Plan</h2>
<p id="step2Desc">Select the plan that suits your needs.</p>
</div>
<!-- TV Plans -->
<div id="tvPlanSection">
<div class="plan-info-banner">
<svg viewbox="0 0 24 24"><circle cx="12" cy="12" r="10"></circle><line x1="12" x2="12" y1="8" y2="12"></line><line x1="12" x2="12.01" y1="16" y2="16"></line></svg>
<p>Cable TV plans are available in Digitally Activated service areas. Contact us to verify coverage in your area.</p>
</div>
<div class="tv-plan-cards">
<?php foreach($cable_plans as $plan): $package_key=!empty($plan->package_key)?(string)$plan->package_key:strtolower(preg_replace('/[^a-z0-9]+/i','',(string)$plan->name)); $price_label=$plan->price!==null?'₱'.number_format((float)$plan->price,0).'/month':'Contact us'; ?>
<div class="tv-plan-card" onclick="selectTVPlan(<?php echo htmlspecialchars(json_encode($package_key),ENT_QUOTES,'UTF-8'); ?>,<?php echo htmlspecialchars(json_encode($plan->name),ENT_QUOTES,'UTF-8'); ?>,<?php echo htmlspecialchars(json_encode($price_label),ENT_QUOTES,'UTF-8'); ?>,this)">
<div class="tv-plan-price-box"><div class="tv-plan-price"><?php echo $plan->price!==null?'₱'.number_format((float)$plan->price,0):html_escape($plan->name); ?><?php if($plan->price!==null): ?><span>/month</span><?php endif; ?></div></div>
<div class="tv-plan-name"><?php echo html_escape($plan->name); ?></div>
<div class="tv-plan-channels"><svg viewbox="0 0 24 24"><rect height="15" rx="2" width="20" x="2" y="7"></rect><polyline points="17 2 12 7 7 2"></polyline></svg><?php echo (int)$plan->channels; ?> Live Channels</div>
<div class="tv-plan-area"><svg viewbox="0 0 24 24"><circle cx="12" cy="12" r="10"></circle><line x1="2" x2="22" y1="12" y2="12"></line><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path></svg><?php echo html_escape($plan->cableType); ?></div>
</div>
<?php endforeach; ?>
</div>
</div>
<!-- Internet Bundle Plans -->
<div class="hidden" id="bundlePlanSection">
<!-- Family Toggle -->
<div class="plan-group">
<span class="plan-group-label">Bundle Type</span>
<div class="toggle-group family-toggle">
<button class="toggle-btn active" id="fam-supercharged" onclick="selectFamily('supercharged')">⚡ Supercharged</button>
<button class="toggle-btn" id="fam-turbocharged" onclick="selectFamily('turbocharged')">🚀 Turbocharged</button>
</div>
<p id="familyDesc" style="margin-top:.6rem;font-size:.8rem;color:var(--muted)">Includes Basic Plus TV — 126 channels.</p>
</div>
<!-- Tech Toggle -->
<div class="plan-group">
<span class="plan-group-label">Technology</span>
<div class="toggle-group tech-toggle">
<button class="toggle-btn active" id="tech-iblaze" onclick="selectTech('iblaze')">Iblaze (DOCSIS)</button>
<button class="toggle-btn" id="tech-fiberlink" onclick="selectTech('fiberlink')">Fiberlink (FTTH)</button>
</div>
</div>
<!-- Speed Cards -->
<div class="plan-group">
<span class="plan-group-label">Choose Speed</span>
<div class="speed-cards" id="speedCards"></div>
</div>
</div>
<div class="step-nav step-nav--legal">
<button class="button button--secondary btn-prev" onclick="goStep(1)">
<svg viewbox="0 0 24 24"><polyline points="15 18 9 12 15 6"></polyline></svg> Back
          </button>
<button class="button button--primary btn-next" disabled="" id="nextBtn2" onclick="goStep(3)">
            Continue <svg viewbox="0 0 24 24"><polyline points="9 18 15 12 9 6"></polyline></svg>
</button>
<p class="service-step-legal">By continuing, you acknowledge CableLink’s <a href="<?php echo site_url('terms'); ?>" rel="noopener noreferrer" target="_blank">Terms of Service</a> and <a href="<?php echo site_url('privacy'); ?>" rel="noopener noreferrer" target="_blank">Privacy Policy</a>.</p>
</div>
</div>
</div>
<!-- STEP 3: Personal Information -->
<div class="step-block" id="step3">
<div class="step-card">
<div class="step-card-head">
<div class="step-num-badge"><div class="badge-dot"></div> Step 3 of 5</div>
<h2>Personal Information</h2>
<p>Tell us a bit about yourself so we can process your application.</p>
</div>
<div class="form-grid form-row-3" id="nameGrid">
<div class="field">
<label for="fname">First Name <span style="color:#e53e3e">*</span></label>
<input autocomplete="given-name" id="fname" name="first_name" placeholder="e.g. Juan" type="text"/>
</div>
<div class="field">
<label for="mname">Middle Name</label>
<input autocomplete="additional-name" id="mname" name="middle_name" placeholder="Optional" type="text"/>
</div>
<div class="field">
<label for="lname">Last Name <span style="color:#e53e3e">*</span></label>
<input autocomplete="family-name" id="lname" name="last_name" placeholder="e.g. Dela Cruz" type="text"/>
</div>
</div>
<div class="form-grid form-row-2" style="margin-top:1.1rem">
<div class="field">
<label for="mobile">Mobile Number <span style="color:#e53e3e">*</span></label>
<input autocomplete="tel" id="mobile" maxlength="11" name="mobile" placeholder="09XX XXX XXXX" type="tel"/>
</div>
<div class="field">
<label for="email">Email Address <span style="color:#e53e3e">*</span></label>
<input autocomplete="email" id="email" name="email" placeholder="your@email.com" type="email"/>
</div>
</div>
<div class="step-nav step-nav--legal">
<button class="button button--secondary btn-prev" onclick="goStep(2)">
<svg viewbox="0 0 24 24"><polyline points="15 18 9 12 15 6"></polyline></svg> Back
          </button>
<button class="button button--primary btn-next" onclick="validateStep3()">
            Continue <svg viewbox="0 0 24 24"><polyline points="9 18 15 12 9 6"></polyline></svg>
</button>
<p class="service-step-legal">By continuing, you acknowledge CableLink’s <a href="<?php echo site_url('terms'); ?>" rel="noopener noreferrer" target="_blank">Terms of Service</a> and <a href="<?php echo site_url('privacy'); ?>" rel="noopener noreferrer" target="_blank">Privacy Policy</a>.</p>
</div>
</div>
</div>
<!-- STEP 4: Installation Address -->
<div class="step-block" id="step4">
<div class="step-card">
<div class="step-card-head">
<div class="step-num-badge"><div class="badge-dot"></div> Step 4 of 5</div>
<h2>Installation Address</h2>
<p>Where would you like your CableLink service installed?</p>
</div>
<div class="form-grid form-row-2">
<div class="field">
<label for="province">Province <span style="color:#e53e3e">*</span></label>
<input autocomplete="address-level1" id="province" name="province" placeholder="e.g. La Union" type="text"/>
</div>
<div class="field">
<label for="city">City / Municipality <span style="color:#e53e3e">*</span></label>
<input autocomplete="address-level2" id="city" name="city" placeholder="e.g. San Fernando" type="text"/>
</div>
<div class="field">
<label for="barangay">Barangay <span style="color:#e53e3e">*</span></label>
<input autocomplete="address-level3" id="barangay" name="barangay" placeholder="e.g. Brgy. Pagudpud" type="text"/>
</div>
<div class="field">
<label for="housenum">House Number <span style="color:#e53e3e">*</span></label>
<input autocomplete="address-line2" id="housenum" name="house_number" placeholder="e.g. 123" type="text"/>
</div>
<div class="field">
<label for="street">Street Name <span style="color:#e53e3e">*</span></label>
<input autocomplete="street-address" id="street" name="street" placeholder="e.g. Quezon Ave." type="text"/>
</div>
<div class="field">
<label for="village">Village / Subdivision</label>
<input autocomplete="address-line1" id="village" name="village" placeholder="e.g. Greenview Subd." type="text"/>
</div>
</div>
<!-- Property Type -->
<div style="margin-top:1.5rem">
<span class="seg-label">Property Type <span style="color:#e53e3e">*</span></span>
<div class="seg-ctrl">
<button class="seg-opt active" id="prop-owner" onclick="selectProp('owner')">Owner</button>
<button class="seg-opt" id="prop-tenant" onclick="selectProp('tenant')">Tenant</button>
</div>
</div>
<div class="step-nav step-nav--legal">
<button class="button button--secondary btn-prev" onclick="goStep(3)">
<svg viewbox="0 0 24 24"><polyline points="15 18 9 12 15 6"></polyline></svg> Back
          </button>
<button class="button button--primary btn-next" onclick="validateStep4()">
            Continue <svg viewbox="0 0 24 24"><polyline points="9 18 15 12 9 6"></polyline></svg>
</button>
<p class="service-step-legal">By continuing, you acknowledge CableLink’s <a href="<?php echo site_url('terms'); ?>" rel="noopener noreferrer" target="_blank">Terms of Service</a> and <a href="<?php echo site_url('privacy'); ?>" rel="noopener noreferrer" target="_blank">Privacy Policy</a>.</p>
</div>
</div>
</div>
<!-- STEP 5: Review & Submit -->
<div class="step-block" id="step5">
<div class="step-card">
<div class="step-card-head">
<div class="step-num-badge"><div class="badge-dot"></div> Step 5 of 5</div>
<h2>Review Your Application</h2>
<p>Please verify all information before submitting your application.</p>
</div>
<!-- Service & Plan -->
<div class="review-section">
<span class="review-section-title">Service &amp; Plan</span>
<div class="review-grid">
<div class="review-row">
<div class="review-key">Service Type</div>
<div class="review-val highlight" id="rv-service">—</div>
</div>
<div class="review-row">
<div class="review-key">Plan</div>
<div class="review-val" id="rv-plan">—</div>
</div>
<div class="review-row">
<div class="review-key">Monthly Fee</div>
<div class="review-val highlight" id="rv-fee">—</div>
</div>
<div class="review-row">
<div class="review-key">TV Package</div>
<div class="review-val" id="rv-tv">—</div>
</div>
</div>
<button class="review-edit" onclick="goStep(2)">
<svg viewbox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>
            Edit Plan
          </button>
</div>
<!-- Contact Info -->
<div class="review-section">
<span class="review-section-title">Contact Information</span>
<div class="review-grid">
<div class="review-row">
<div class="review-key">Full Name</div>
<div class="review-val" id="rv-name">—</div>
</div>
<div class="review-row">
<div class="review-key">Mobile</div>
<div class="review-val" id="rv-mobile">—</div>
</div>
<div class="review-row">
<div class="review-key">Email</div>
<div class="review-val" id="rv-email">—</div>
</div>
</div>
<button class="review-edit" onclick="goStep(3)">
<svg viewbox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>
            Edit Info
          </button>
</div>
<!-- Address -->
<div class="review-section">
<span class="review-section-title">Installation Address</span>
<div class="review-grid">
<div class="review-row">
<div class="review-key">Address</div>
<div class="review-val" id="rv-address">—</div>
</div>
<div class="review-row">
<div class="review-key">Property Type</div>
<div class="review-val" id="rv-prop">—</div>
</div>
</div>
<button class="review-edit" onclick="goStep(4)">
<svg viewbox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>
            Edit Address
          </button>
</div>
<div class="review-section application-attachments">
<span class="review-section-title">Supporting Documents</span>
<p class="application-note">Valid ID and Proof of Billing are securely uploaded with your application. Accepted formats: PDF, JPG, JPEG, PNG. Maximum 5 MB per file.</p>
<div class="form-grid form-row-2">
<div class="field">
<label for="valid-id">Valid ID <span aria-hidden="true">*</span></label>
<input id="valid-id" accept=".pdf,.jpg,.jpeg,.png,application/pdf,image/jpeg,image/png" name="valid_id" required="" type="file"/>
</div>
<div class="field">
<label for="proof-billing">Proof of Billing <span aria-hidden="true">*</span></label>
<input id="proof-billing" accept=".pdf,.jpg,.jpeg,.png,application/pdf,image/jpeg,image/png" name="proof_billing" required="" type="file"/>
</div>
</div>
<div class="application-consent-list">
<label class="application-consent" for="terms-consent">
<input id="terms-consent" name="terms_consent" required="" type="checkbox"/>
<span>I have opened and accepted the <button class="application-agreement-link" data-agreement-open="terms" type="button">Terms of Service</button>. Final legal content is pending client approval.</span>
</label>
<label class="application-consent" for="privacy-consent">
<input id="privacy-consent" name="privacy_consent" required="" type="checkbox"/>
<span>I have opened and accepted the <button class="application-agreement-link" data-agreement-open="privacy" type="button">Privacy Policy</button>. Final legal content is pending client approval.</span>
</label>
</div>
</div>
<!-- Submission boundary -->
<div class="submit-cta">
<p>Your application will be saved to Cablelink's application database. Supporting documents are validated and stored securely with your application reference.</p>
<button class="button button--primary btn-apply" disabled="" id="application-submit" onclick="submitApplication()" type="button">
            Submit Application
            <svg viewbox="0 0 24 24"><line x1="5" x2="19" y1="12" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
</button>
<p aria-live="polite" class="application-status" id="application-submit-status" role="status"></p>
</div>
<div class="step-nav" style="border-top:none;margin-top:1rem;justify-content:flex-start">
<button class="button button--secondary btn-prev" onclick="goStep(4)">
<svg viewbox="0 0 24 24"><polyline points="15 18 9 12 15 6"></polyline></svg> Back
          </button>
</div>
</div>
</div>
</div><!-- /form-area -->
<!-- SIDEBAR -->
<aside class="summary-sidebar">
<div class="summary-card">
<h3>Application Summary</h3>
<div class="summary-item">
<div class="summary-item-label">Service</div>
<div class="summary-item-val" id="sum-service"><span class="empty">Not selected</span></div>
</div>
<div class="summary-divider"></div>
<div class="summary-item">
<div class="summary-item-label">Plan</div>
<div class="summary-item-val" id="sum-plan"><span class="empty">Not selected</span></div>
</div>
<div class="summary-item">
<div class="summary-item-label">Speed</div>
<div class="summary-item-val" id="sum-speed"><span class="empty">—</span></div>
</div>
<div class="summary-item">
<div class="summary-item-label">TV Package</div>
<div class="summary-item-val" id="sum-tv"><span class="empty">—</span></div>
</div>
<div class="summary-price-box" id="sumPriceBox">
<div class="summary-price-label">Monthly Fee</div>
<div class="summary-price-val" id="sum-price">—</div>
<div class="summary-price-period" id="sum-period">per month</div>
</div>
</div>
</aside>
<aside aria-labelledby="help-card-title" class="help-card">
<div class="help-card__heading">
<div><h4 id="help-card-title">Need help choosing?</h4><p>We’re here to help you find the best CableLink service for you.</p></div>
<span aria-hidden="true" class="help-card__headset"><svg viewbox="0 0 48 48"><path d="M8 25a16 16 0 0 1 32 0"></path><path d="M8 25v11M40 25v11M8 36h5v-9H8M35 36h5v-9h-5M35 36c0 4-3 6-7 6h-3"></path><circle cx="25" cy="42" r="1"></circle></svg></span>
</div>
<div class="help-card__actions">
<a class="help-link help-link--services" href="<?php echo site_url('services'); ?>"><span aria-hidden="true" class="help-link__icon"><svg viewbox="0 0 24 24"><rect height="6" rx="1" width="6" x="4" y="4"></rect><rect height="6" rx="1" width="6" x="14" y="4"></rect><rect height="6" rx="1" width="6" x="4" y="14"></rect><rect height="6" rx="1" width="6" x="14" y="14"></rect></svg></span><span class="help-link__content"><strong>Explore Services</strong><small>View and compare Internet, Cable TV, and bundle plans.</small></span><span aria-hidden="true" class="help-link__arrow">→</span></a>
<a class="help-link help-link--faq" href="<?php echo site_url('faq'); ?>#non_subs-faqs"><span aria-hidden="true" class="help-link__icon"><svg viewbox="0 0 24 24"><circle cx="12" cy="12" r="8"></circle><path d="M9.5 9a2.6 2.6 0 1 1 4.3 2l-1.3 1.1V14M12 17h.01"></path></svg></span><span class="help-link__content"><strong>Sales FAQs</strong><small>Get answers to common sales-related questions.</small></span><span aria-hidden="true" class="help-link__arrow">→</span></a>
<a class="help-link help-link--chat" data-config-link="viber" hidden="" rel="noopener noreferrer" target="_blank"><span aria-hidden="true" class="help-link__icon"><svg viewbox="0 0 24 24"><path d="M5 4h14v12H9l-4 4z"></path><path d="M9 8.5c.7 2.2 2.2 3.7 4.5 4.5l1.4-1.3 1.7 1.2c-.4.7-1.1 1.1-1.9.9-3.5-.8-5.8-3.1-6.6-6.6-.2-.8.2-1.5.9-1.9l1.2 1.7z"></path></svg></span><span class="help-link__content"><strong>Chat With Us</strong><small>Chat with our team via Viber Business.</small></span><span aria-hidden="true" class="help-link__arrow">→</span></a>
<a class="help-link help-link--contact" href="<?php echo site_url('contact'); ?>"><span aria-hidden="true" class="help-link__icon"><svg viewbox="0 0 24 24"><path d="M6.4 3.8 9.5 7l-1.8 3.1c1.3 2.7 3.5 4.9 6.2 6.2l3.1-1.8 3.2 3.1-1.7 2.7c-.5.8-1.4 1.1-2.3.9C9.1 19.5 4.5 14.9 2.8 7.8c-.2-.9.1-1.8.9-2.3l2.7-1.7Z"></path></svg></span><span class="help-link__content"><strong>Contact Us</strong><small>Call or message our customer service team.</small></span><span aria-hidden="true" class="help-link__arrow">→</span></a>
</div>
</aside>
<!-- Application sidebar closes above; the help panel is a separate layout row. -->
</div><!-- /apply-layout -->
</section>
<div aria-labelledby="terms-agreement-title" aria-modal="true" class="agreement-modal" hidden="" id="terms-agreement-modal" role="dialog">
<div class="agreement-modal__backdrop" data-agreement-close=""></div>
<div class="agreement-modal__dialog">
<button aria-label="Close Terms of Service" class="agreement-modal__close" data-agreement-close="" type="button">×</button>
<header class="agreement-modal__header">
<h2 id="terms-agreement-title">Terms of Service</h2>
<p>The final client-approved Terms of Service has not yet been supplied.</p>
</header>
<div class="agreement-modal__body">
<div class="status-panel" role="note">
<h3>Legal content pending approval</h3>
<p>No Terms of Service language has been invented. Open the prepared Terms route to review its current status.</p>
<a class="button button--secondary" href="<?php echo site_url('terms'); ?>" rel="noopener noreferrer" target="_blank">Open Terms Route</a>
</div>
</div>
<div class="agreement-modal__actions">
<button class="button button--secondary" data-agreement-close="" type="button">Cancel</button>
<button class="button button--primary" data-agreement-accept="terms" type="button">Accept Terms</button>
</div>
</div>
</div>
<div aria-labelledby="privacy-agreement-title" aria-modal="true" class="agreement-modal" hidden="" id="privacy-agreement-modal" role="dialog">
<div class="agreement-modal__backdrop" data-agreement-close=""></div>
<div class="agreement-modal__dialog">
<button aria-label="Close Privacy Policy" class="agreement-modal__close" data-agreement-close="" type="button">×</button>
<header class="agreement-modal__header">
<h2 id="privacy-agreement-title">Privacy Policy</h2>
<p>The final client-approved Privacy Policy has not yet been supplied.</p>
</header>
<div class="agreement-modal__body">
<div class="status-panel" role="note">
<h3>Legal content pending approval</h3>
<p>No privacy language has been invented. Open the prepared Privacy Notice route to review its current status.</p>
<a class="button button--secondary" href="<?php echo site_url('privacy'); ?>" rel="noopener noreferrer" target="_blank">Open Privacy Route</a>
</div>
</div>
<div class="agreement-modal__actions">
<button class="button button--secondary" data-agreement-close="" type="button">Cancel</button>
<button class="button button--primary" data-agreement-accept="privacy" type="button">Accept Privacy Policy</button>
</div>
</div>
</div>
</main>
<script>
(function(){
  // ===== STATE =====
  var state = {
    service: null,           // 'tv' | 'bundle'
    tvPlan: null,            // object
    bundleFamily: 'supercharged',
    bundleTech: 'iblaze',
    bundleSpeed: null,       // object
    propType: 'owner',
    currentStep: 1
  };

  // Plan data comes from the packages CMS.
  var plans = <?php echo json_encode($js_plans, JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE); ?>;

  // ===== STEP NAV =====
  window.goStep = function(n){
    document.querySelectorAll('.step-block').forEach(function(b){b.classList.remove('active-step')});
    var el = document.getElementById('step'+n);
    if(el) el.classList.add('active-step');
    state.currentStep = n;
    updateStepIndicator();
    if(n===5) populateReview();
    window.scrollTo({top:document.querySelector('.apply-layout').offsetTop - 80, behavior:'smooth'});
  };

  function updateStepIndicator(){
    var n = state.currentStep;
    for(var i=1;i<=5;i++){
      var si = document.getElementById('si'+i);
      si.classList.remove('active','done');
      if(i < n) si.classList.add('done');
      else if(i === n) si.classList.add('active');
    }
    for(var j=1;j<=4;j++){
      var sc = document.getElementById('sc'+j);
      sc.classList.toggle('done', j < n);
    }
  }

  // ===== SERVICE SELECTION =====
  window.selectService = function(type){
    state.service = type;
    document.getElementById('svcTV').classList.toggle('selected', type==='tv');
    document.getElementById('svcBundle').classList.toggle('selected', type==='bundle');
    document.getElementById('nextBtn1').disabled = false;
    // Show/hide plan sections on step 2
    document.getElementById('tvPlanSection').classList.toggle('hidden', type!=='tv');
    document.getElementById('bundlePlanSection').classList.toggle('hidden', type!=='bundle');
    // Reset plan
    state.tvPlan = null; state.bundleSpeed = null;
    document.getElementById('nextBtn2').disabled = true;
    // Update summary
    document.getElementById('sum-service').innerHTML = type==='tv' ? 'Cable TV' : 'Internet Bundle';
    document.getElementById('sum-plan').innerHTML = '<span class="empty">Not selected</span>';
    document.getElementById('sum-speed').innerHTML = '<span class="empty">—</span>';
    document.getElementById('sum-tv').innerHTML = '<span class="empty">—</span>';
    document.getElementById('sum-price').textContent = '—';
    if(type==='bundle') renderSpeedCards();
  };

  // ===== TV PLAN =====
  window.selectTVPlan = function(id, name, price, sourceCard){
    state.tvPlan = {id:id, name:name, price:price};
    document.querySelectorAll('.tv-plan-card').forEach(function(c){c.classList.remove('selected')});
    if(sourceCard) sourceCard.classList.add('selected');
    document.getElementById('nextBtn2').disabled = false;
    document.getElementById('sum-plan').textContent = name;
    document.getElementById('sum-tv').textContent = name;
    document.getElementById('sum-speed').innerHTML = '<span class="empty">—</span>';
    document.getElementById('sum-price').textContent = price;
  };

  // ===== BUNDLE: FAMILY =====
  window.selectFamily = function(fam){
    state.bundleFamily = fam;
    state.bundleSpeed = null;
    document.getElementById('nextBtn2').disabled = true;
    document.getElementById('fam-supercharged').classList.toggle('active', fam==='supercharged');
    document.getElementById('fam-turbocharged').classList.toggle('active', fam==='turbocharged');
    document.getElementById('familyDesc').textContent = fam==='supercharged' ?
      'Includes Basic Plus TV — 126 channels.' : 'Includes Basic Lite TV — 53 channels.';
    renderSpeedCards();
    document.getElementById('sum-plan').innerHTML = '<span class="empty">Not selected</span>';
    document.getElementById('sum-price').textContent = '—';
  };

  // ===== BUNDLE: TECH =====
  window.selectTech = function(tech){
    state.bundleTech = tech;
    state.bundleSpeed = null;
    document.getElementById('nextBtn2').disabled = true;
    document.getElementById('tech-iblaze').classList.toggle('active', tech==='iblaze');
    document.getElementById('tech-fiberlink').classList.toggle('active', tech==='fiberlink');
    renderSpeedCards();
    document.getElementById('sum-plan').innerHTML = '<span class="empty">Not selected</span>';
    document.getElementById('sum-price').textContent = '—';
  };

  // ===== RENDER SPEED CARDS =====
  function renderSpeedCards(){
    var data = plans[state.bundleFamily][state.bundleTech];
    var html = data.map(function(p, i){
      var speedNum = p.speed.replace(' Mbps','');
      return '<div class="speed-card" onclick="selectSpeed('+i+')" id="sc'+i+'">' +
        '<div class="speed-card-top">' +
          '<div class="speed-badge">'+p.tech+'</div>' +
          '<div class="speed-select-dot"></div>' +
        '</div>' +
        '<div class="speed-val">'+speedNum+'</div>' +
        '<div class="speed-unit">Mbps</div>' +
        '<div class="speed-tv">'+p.tv+' Included</div>' +
        '<div class="speed-price">'+p.price+'<span>/mo</span></div>' +
      '</div>';
    }).join('');
    document.getElementById('speedCards').innerHTML = html;
  }

  // ===== SELECT SPEED =====
  window.selectSpeed = function(i){
    var data = plans[state.bundleFamily][state.bundleTech];
    state.bundleSpeed = data[i];
    document.querySelectorAll('#speedCards .speed-card').forEach(function(c,j){
      c.classList.toggle('selected', j===i);
    });
    document.getElementById('nextBtn2').disabled = false;
    var p = state.bundleSpeed;
    var famLabel = state.bundleFamily==='supercharged' ? 'Supercharged' : 'Turbocharged';
    var techLabel = state.bundleTech==='iblaze' ? 'Iblaze' : 'Fiberlink';
    document.getElementById('sum-plan').textContent = famLabel+' '+techLabel;
    document.getElementById('sum-speed').textContent = p.speed;
    document.getElementById('sum-tv').textContent = p.tv;
    document.getElementById('sum-price').textContent = p.price;
  };

  // ===== PROPERTY TYPE =====
  window.selectProp = function(type){
    state.propType = type;
    document.getElementById('prop-owner').classList.toggle('active', type==='owner');
    document.getElementById('prop-tenant').classList.toggle('active', type==='tenant');
  };

  // ===== VALIDATE STEP 3 =====
  window.validateStep3 = function(){
    var ok = true;
    ['fname','lname','mobile','email'].forEach(function(id){
      var el = document.getElementById(id);
      el.classList.remove('error');
      if(!el.value.trim()){el.classList.add('error');ok=false;}
    });
    var emailEl = document.getElementById('email');
    if(emailEl.value && !/^[^@]+@[^@]+\.[^@]+$/.test(emailEl.value)){
      emailEl.classList.add('error');ok=false;
    }
    if(ok) goStep(4);
    else { var first = document.querySelector('#step3 .error'); if(first) first.scrollIntoView({behavior:'smooth',block:'center'});}
  };

  // ===== VALIDATE STEP 4 =====
  window.validateStep4 = function(){
    var ok = true;
    ['province','city','barangay','housenum','street'].forEach(function(id){
      var el = document.getElementById(id);
      el.classList.remove('error');
      if(!el.value.trim()){el.classList.add('error');ok=false;}
    });
    if(ok) goStep(5);
    else { var first = document.querySelector('#step4 .error'); if(first) first.scrollIntoView({behavior:'smooth',block:'center'});}
  };

  // ===== POPULATE REVIEW =====
  function populateReview(){
    // Service & Plan
    if(state.service==='tv'){
      var tp = state.tvPlan;
      document.getElementById('rv-service').textContent = 'Cable TV';
      document.getElementById('rv-plan').textContent = tp ? tp.name : '—';
      document.getElementById('rv-fee').textContent = tp ? tp.price : '—';
      document.getElementById('rv-tv').textContent = tp ? tp.name : '—';
    } else {
      var sp = state.bundleSpeed;
      var fam = state.bundleFamily==='supercharged' ? 'Supercharged' : 'Turbocharged';
      var tech = state.bundleTech==='iblaze' ? 'Iblaze' : 'Fiberlink';
      document.getElementById('rv-service').textContent = 'Internet Bundle';
      document.getElementById('rv-plan').textContent = sp ? fam+' '+tech+' — '+sp.speed : '—';
      document.getElementById('rv-fee').textContent = sp ? sp.price+'/month' : '—';
      document.getElementById('rv-tv').textContent = sp ? sp.tv : '—';
    }
    // Personal
    var fn=document.getElementById('fname').value.trim();
    var mn=document.getElementById('mname').value.trim();
    var ln=document.getElementById('lname').value.trim();
    document.getElementById('rv-name').textContent = [fn,mn,ln].filter(Boolean).join(' ');
    document.getElementById('rv-mobile').textContent = document.getElementById('mobile').value.trim();
    document.getElementById('rv-email').textContent = document.getElementById('email').value.trim();
    // Address
    var hn=document.getElementById('housenum').value.trim();
    var st=document.getElementById('street').value.trim();
    var vl=document.getElementById('village').value.trim();
    var br=document.getElementById('barangay').value.trim();
    var ct=document.getElementById('city').value.trim();
    var pv=document.getElementById('province').value.trim();
    var addr = [hn+' '+st, vl, br, ct, pv].filter(Boolean).join(', ');
    document.getElementById('rv-address').textContent = addr;
    document.getElementById('rv-prop').textContent = state.propType==='owner' ? 'Property Owner' : 'Tenant';
  }

  // ===== SUBMIT =====
  window.submitApplication = function(){
    var endpoint = window.CableLinkEndpoints && window.CableLinkEndpoints.application;
    var validId=document.getElementById('valid-id'), proof=document.getElementById('proof-billing'), terms=document.getElementById('terms-consent'), privacy=document.getElementById('privacy-consent'), status=document.getElementById('application-submit-status'), submit=document.getElementById('application-submit');
    var firstInvalid=!validId.files.length?validId:!proof.files.length?proof:!terms.checked?terms:!privacy.checked?privacy:null;
    if(firstInvalid){status.textContent='Add the required Valid ID and Proof of Billing, then accept both the Terms of Service and Privacy Policy.';status.className='application-status is-error';firstInvalid.focus();return;}
    if(!endpoint){status.textContent='Application endpoint is unavailable.';status.className='application-status is-error';return;}
    var data=new FormData();
    data.append('service_type',state.service==='tv'?'CableTV':'Internet');
    var packageName=state.service==='tv'&&state.tvPlan?state.tvPlan.id:(state.bundleSpeed?(state.bundleSpeed.key||((state.bundleFamily+'-'+state.bundleTech+'-'+state.bundleSpeed.speed).replace(/\s+/g,'-'))):'');
    var allowedExtensions=['pdf','jpg','jpeg','png'], maxBytes=5*1024*1024;
    for(var fileInput of [validId,proof]){
      var file=fileInput.files[0], ext=file&&file.name.indexOf('.')!==-1?file.name.split('.').pop().toLowerCase():'';
      if(!file||allowedExtensions.indexOf(ext)===-1){status.textContent='Supporting documents must be PDF, JPG, JPEG, or PNG files.';status.className='application-status is-error';fileInput.focus();return;}
      if(file.size>maxBytes){status.textContent='Each supporting document must be 5 MB or smaller.';status.className='application-status is-error';fileInput.focus();return;}
    }
    data.append('package',packageName); data.append('first_name',document.getElementById('fname').value.trim()); data.append('middle_name',document.getElementById('mname').value.trim()); data.append('last_name',document.getElementById('lname').value.trim()); data.append('mobile',document.getElementById('mobile').value.trim()); data.append('email',document.getElementById('email').value.trim()); data.append('province',document.getElementById('province').value.trim()); data.append('city',document.getElementById('city').value.trim()); data.append('barangay',document.getElementById('barangay').value.trim()); data.append('house_number',document.getElementById('housenum').value.trim()); data.append('street',document.getElementById('street').value.trim()); data.append('village',document.getElementById('village').value.trim()); data.append('resident_type',state.propType==='tenant'?'Tenant':'Owner'); data.append('preferred_contact','Email'); data.append('terms_consent',terms.checked?'1':'0'); data.append('privacy_consent',privacy.checked?'1':'0'); data.append('valid_id',validId.files[0]); data.append('proof_billing',proof.files[0]);
    submit.disabled=true;status.textContent='Submitting your application…';status.className='application-status is-warning';
    fetch(endpoint,{method:'POST',body:data,credentials:'same-origin',headers:{'X-Requested-With':'XMLHttpRequest'}}).then(function(r){return r.text().then(function(t){var j;try{j=JSON.parse(t);}catch(e){throw new Error(t||'Unexpected server response.');}if(!r.ok&&(!j||j.ok!==false))throw new Error('The server returned HTTP '+r.status+'.');return j;});}).then(function(result){if(result&&result.ok===false)throw new Error(result.message||'Application could not be submitted.');if(result&&result.application_ref_no){var mailNote=result.notification_mode==='test'?(result.email_sent?' A test notification email was sent to the configured testing inbox.':' The application was saved, but the test email could not be sent from this local environment. Check SMTP connectivity.'):'';status.textContent='Application submitted successfully. Your reference number is '+result.application_ref_no+'. Please save this number for follow-up.'+mailNote;status.className='application-status is-success';submit.textContent='Submitted — '+result.application_ref_no;submit.disabled=true;[validId,proof,terms,privacy].forEach(function(el){el.disabled=true;});return;}throw new Error((result&&result.message)||'Please check the application fields and try again.');}).catch(function(err){status.textContent=err.message||'Application could not be submitted.';status.className='application-status is-error';submit.disabled=false;syncSubmitAvailability();});
  };

  // ===== AGREEMENTS + SUBMIT STATE =====
  function syncSubmitAvailability(){
    var submit=document.getElementById('application-submit');
    var validId=document.getElementById('valid-id');
    var proof=document.getElementById('proof-billing');
    var terms=document.getElementById('terms-consent');
    var privacy=document.getElementById('privacy-consent');
    if(!submit||!validId||!proof||!terms||!privacy)return;
    submit.disabled=!(validId.files.length&&proof.files.length&&terms.checked&&privacy.checked);
  }

  ['valid-id','proof-billing','terms-consent','privacy-consent'].forEach(function(id){
    var el=document.getElementById(id);
    if(el)el.addEventListener('change',syncSubmitAvailability);
  });

  document.querySelectorAll('[data-agreement-open]').forEach(function(btn){
    btn.addEventListener('click',function(){
      var kind=btn.getAttribute('data-agreement-open');
      var modal=document.getElementById(kind+'-agreement-modal');
      if(!modal)return;
      modal.hidden=false;
      document.body.style.overflow='hidden';
      var close=modal.querySelector('[data-agreement-close]');
      if(close)close.focus();
    });
  });

  document.querySelectorAll('[data-agreement-close]').forEach(function(btn){
    btn.addEventListener('click',function(){
      var modal=btn.closest('.agreement-modal');
      if(modal)modal.hidden=true;
      document.body.style.overflow='';
    });
  });

  document.querySelectorAll('[data-agreement-accept]').forEach(function(btn){
    btn.addEventListener('click',function(){
      var kind=btn.getAttribute('data-agreement-accept');
      var checkbox=document.getElementById(kind+'-consent');
      if(checkbox)checkbox.checked=true;
      var modal=btn.closest('.agreement-modal');
      if(modal)modal.hidden=true;
      document.body.style.overflow='';
      syncSubmitAvailability();
    });
  });

  document.addEventListener('keydown',function(event){
    if(event.key!=='Escape')return;
    document.querySelectorAll('.agreement-modal:not([hidden])').forEach(function(modal){modal.hidden=true;});
    document.body.style.overflow='';
  });

  // ===== INIT =====
  renderSpeedCards();
  syncSubmitAvailability();


  // ===== PRE-FILL FROM URL PARAMS =====
  (function prefillFromURL(){
    var params = new URLSearchParams(window.location.search);
    var service = params.get('service');   // 'bundle' | 'tv'
    if(!service) return;

    // Step 1: select service
    selectService(service);

    if(service === 'bundle'){
      var family = params.get('family') || 'supercharged'; // 'super' | 'turbo'
      var tech   = params.get('tech')   || 'iblaze';       // 'iblaze' | 'fiberlink'
      var speed  = params.get('speed');
      var price  = params.get('price');
      var tv     = params.get('tv');

      // Normalise family: plans page uses 'super'/'turbo' card types
      if(family === 'super') family = 'supercharged';
      if(family === 'turbo') family = 'turbocharged';
      if(tech === 'fiber') tech = 'fiberlink';

      selectFamily(family);
      selectTech(tech === 'fiberlink' ? 'fiberlink' : 'iblaze');

      // Wait a tick for speed cards to render then select the matching card
      setTimeout(function(){
        if(speed){
          var cards = document.querySelectorAll('#speedCards .speed-card');
          cards.forEach(function(card){
            var cardSpeed = card.querySelector('.speed-val');
            if(cardSpeed && cardSpeed.textContent.trim() === speed + ''){
              card.click();
            }
          });
        }
        // If everything is filled, jump to step 2 (plan already chosen)
        if(speed && price){
          document.getElementById('nextBtn2').disabled = false;
          goStep(2);
        } else {
          goStep(2);
        }
      }, 80);

    } else if(service === 'tv'){
      var tvplan = params.get('tvplan'); // slug like 'basic-495'
      var tvname = params.get('tvname'); // display name
      var price  = params.get('price');

      // Map slug to the selectTVPlan call params
      var slugMap = {
        'basic-495': ['basic495', 'Basic 495', price ? '₱'+price+'/month' : '—'],
        'basic-lite': ['basiclite', 'Basic Lite', '—'],
        'basic-plus': ['basicplus', 'Basic Plus', '—']
      };
      var mapped = slugMap[tvplan];
      if(mapped) selectTVPlan(mapped[0], mapped[1], mapped[2]);
      goStep(2);
    }
  })();

})();
</script>