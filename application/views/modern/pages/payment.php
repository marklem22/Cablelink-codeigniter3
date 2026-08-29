<?php $payment_partners = isset($payment_partners) && is_array($payment_partners) ? $payment_partners : array(); ?>
<?php $payment_types = payment_instruction_types(); ?>
<style>
.payment-instructions{color:#60738e;text-align:left}
.payment-instructions__section{padding:21px 0;border-bottom:1px solid #cfe5fb}
.payment-instructions__section:first-child{padding-top:12px}
.payment-instructions__section h3{margin:0 0 12px;color:#007afe;font-size:14px;font-weight:800}
.payment-instructions__content{font-size:13px;line-height:1.65}
.payment-instructions__content p{margin:0 0 12px}.payment-instructions__content p:last-child{margin-bottom:0}
.payment-instructions__content h3,.payment-instructions__content h4{margin:0 0 8px;color:#0d1b3e;font-size:14px;font-weight:800}
.payment-instructions__content ul,.payment-instructions__content ol{display:block!important;margin:8px 0 12px!important;padding-left:22px!important;list-style-position:outside!important}
.payment-instructions__content ul{list-style-type:disc!important}.payment-instructions__content ol{list-style-type:decimal!important}
.payment-instructions__content ol.payment-instructions__list--lettered{list-style-type:upper-alpha!important}
.payment-instructions__content li{display:list-item!important;margin:0 0 7px!important;padding-left:2px!important}
.payment-instructions__content a{color:#007afe;font-weight:700;text-decoration:underline;text-underline-offset:2px}
.payment-instructions__external{margin:20px 0 0;text-align:left}
.payment-instructions__continue{width:100%;margin-top:24px;background:#ff7b1a!important;border-color:#ff7b1a!important;color:#fff!important}
@media(max-width:640px){.payment-instructions__section{padding:17px 0}.payment-instructions__content{font-size:12.5px}}
</style>
<main id="main-content">
<section class="hero hero--payment" id="payment-facilities">
<div class="hero-glow-1"></div>
<div class="hero-glow-2"></div>
<div class="container hero__inner">
<div class="hero__content">
<div class="breadcrumb">
<a href="<?php echo site_url(); ?>">Home</a>
<svg viewbox="0 0 24 24"><polyline points="9 18 15 12 9 6"></polyline></svg>
<span>Payment Facilities</span>
</div>
<span class="welcome-tag hero__eyebrow">Billing &amp; Payments</span>
<h1 class="hero__title">Cablelink Payment Options<span class="dot">.</span></h1>
<p class="hero__description">Review the payment partners, facilities, and general instructions currently listed by Cablelink.</p>
</div>
</div>
</section>
<section class="banks-section background-fixed" id="partners">
<div class="container">
  <div class="section__header"><span class="section__tag">Accredited Partners</span><h2>Payment Partners</h2><p>Select a partner to view its available Cablelink payment instructions.</p></div>
  <?php if (!empty($payment_partners)): ?>
  <div class="banks-grid">
    <?php foreach ($payment_partners as $partner):
      $dialog_id='bank-details-'.preg_replace('/[^a-z0-9-]+/','-',strtolower($partner->slug));
      $instruction_sections = !empty($partner->instruction_sections)
        ? $partner->instruction_sections
        : payment_instruction_sections_from_content($partner->instructions);
    ?>
      <button class="bank-card" type="button" aria-label="View <?php echo html_escape($partner->name); ?> payment instructions" aria-haspopup="dialog" aria-controls="<?php echo html_escape($dialog_id); ?>" data-bank-dialog="<?php echo html_escape($dialog_id); ?>">
        <span class="bank-logo-ph"><?php if (!empty($partner->logo)): ?><img src="<?php echo base_url('assets/modern/'.ltrim($partner->logo,'/')); ?>" alt="<?php echo html_escape($partner->name); ?>"><?php endif; ?></span>
        <span class="bank-name"><?php echo html_escape($partner->name); ?></span>
      </button>
      <div class="bank-details-modal" id="<?php echo html_escape($dialog_id); ?>" role="dialog" aria-modal="true" aria-labelledby="<?php echo html_escape($dialog_id); ?>-title" hidden>
        <div class="modal-dialog modal-md" role="document"><div class="modal-content">
          <div class="modal-header gradient-bg img-header"><h2 class="bank-details-modal__title" id="<?php echo html_escape($dialog_id); ?>-title">Payment instructions</h2><button class="bank-details-modal__close" type="button" data-bank-modal-close aria-label="Close payment instructions">&times;</button><?php if (!empty($partner->logo)): ?><img src="<?php echo base_url('assets/modern/'.ltrim($partner->logo,'/')); ?>" alt="<?php echo html_escape($partner->name); ?>"><?php endif; ?></div>
          <div class="modal-body">
            <div class="payment-instructions">
              <?php $has_instruction_section = false; foreach ($payment_types as $type => $label):
                $section = isset($instruction_sections[$type]) ? $instruction_sections[$type] : array('enabled'=>0,'content'=>'');
                if (empty($section['enabled'])) continue;
                $has_instruction_section = true;
              ?>
                <section class="payment-instructions__section">
                  <h3><?php echo html_escape($label); ?></h3>
                  <div class="payment-instructions__content"><?php echo (string) $section['content']; ?></div>
                </section>
              <?php endforeach; ?>
              <?php if (!$has_instruction_section): ?><p>Payment instructions are not available for this facility yet.</p><?php endif; ?>
              <?php if (!empty($partner->url)): ?><p class="payment-instructions__external"><a href="<?php echo html_escape($partner->url); ?>" target="_blank" rel="noopener noreferrer">Open payment partner website</a></p><?php endif; ?>
              <button class="button button--primary payment-instructions__continue" type="button" data-bank-modal-close>Continue</button>
            </div>
          </div>
        </div></div>
      </div>
    <?php endforeach; ?>
  </div>
  <?php else: ?><p class="modern-content-empty">Payment partners are not configured yet. Run the CMS database migration, then manage them from Admin.</p><?php endif; ?>
  <div class="walkin-overview" id="satellite-offices">
    <header class="section__header">
      <span class="section__tag">Walk-In Payment</span>
      <h2>Visit our Satellite Offices</h2>
      <p>Prefer paying in person? Our offices are open to assist you with billing and payments.</p>
    </header>
    <div class="walkin-overview__actions"><a class="button button--primary" href="<?php echo site_url('offices'); ?>">View Satellite Offices</a></div>
  </div>
</div>
</section>
<section aria-labelledby="auto-debit-title" class="auto-debit-section" id="auto-debit">
<div class="container auto-debit-layout">
<div class="auto-debit-intro">
<span class="section__tag">Auto Debit Arrangement</span>
<h2 id="auto-debit-title">Enroll in Auto Debit</h2>
<p>Settle your monthly charges conveniently through an approved automatic debit arrangement.</p>
<div class="integration-note" role="note">
<strong>What happens next?</strong> Upon submission of your Auto Debit Application, you will receive an email acknowledgment from Cablelink’s Billing Department, together with further instructions to complete your enrollment. For assistance, contact <a href="mailto:billing_collection@cablelink.com.ph">billing_collection@cablelink.com.ph</a>.
      </div>
</div>
<form class="auto-debit-form" id="auto-debit-form" novalidate="">
<div class="auto-debit-form__grid">
<div class="field">
<label for="ada-account-number">Account Number <span aria-hidden="true">*</span></label>
<input autocomplete="off" id="ada-account-number" name="account_number" required="" type="text"/>
</div>
<div class="field">
<label for="ada-account-name">Account Name <span aria-hidden="true">*</span></label>
<input autocomplete="name" id="ada-account-name" name="account_name" required="" type="text"/>
</div>
<div class="field">
<label for="ada-email">Email Address <span aria-hidden="true">*</span></label>
<input autocomplete="email" id="ada-email" name="email" required="" type="email"/>
</div>
<div class="field">
<label for="ada-mobile">Mobile No. <span aria-hidden="true">*</span></label>
<input autocomplete="tel" id="ada-mobile" inputmode="tel" name="mobile_number" required="" type="tel"/>
</div>
</div>
<p class="auto-debit-privacy">By clicking Submit, I agree to Cablelink’s <a href="<?php echo site_url('privacy'); ?>">Privacy Policy</a>. This legacy project wording remains subject to client legal approval.</p>
<button class="button button--primary" type="submit">Submit</button>
<p aria-live="polite" class="application-status" id="auto-debit-status" role="status"></p>
</form>
</div>
</section>
<section class="reminders-section" id="reminders">
<div class="container">
<div class="section__header">
<span class="section__tag">Helpful Reminders</span>
<h2>General Payment Reminders</h2>
<p>A few important notes to keep in mind whichever payment channel you choose.</p>
</div>
<div class="reminders-layout">
<div class="reminders-column">
<article class="reminder-card">
<span aria-hidden="true" class="reminder-icon reminder-icon--blue">
<svg viewbox="0 0 24 24"><path d="M3 10h18M5 10v8m4-8v8m6-8v8m4-8v8M3 20h18M4 7l8-4 8 4v2H4z"></path></svg>
</span>
<div class="reminder-body">
<h4>Over-the-Counter Payment</h4>
<p>Always bring your Service Invoice (SI) when paying through accredited payment centers and banks.</p>
<p>Available at Bayad Center, 7-Eleven, and GPRS.</p>
</div>
</article>
<article class="reminder-card">
<span aria-hidden="true" class="reminder-icon reminder-icon--orange">
<svg viewbox="0 0 24 24"><rect height="14" rx="2" width="19" x="2.5" y="5"></rect><path d="M2.5 10h19M6 15h4"></path></svg>
</span>
<div class="reminder-body">
<h4>Credit Card Payment — Two Ways to Pay</h4>
<ul>
<li><strong>Auto Debit Arrangement</strong> — Subscribers may enroll at any Cable Link satellite office or fill out the application form provided above.</li>
<li><strong>Over-the-Counter</strong> — Credit card payment is accepted at selected Cablelink offices. Visa, Mastercard, AMEX, and JCB are accepted.</li>
</ul>
</div>
</article>
<article class="reminder-card">
<span aria-hidden="true" class="reminder-icon reminder-icon--green">
<svg viewbox="0 0 24 24"><path d="M4 7.5h13a2 2 0 0 1 2 2V18a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h10"></path><path d="M16 11h4v4h-4a2 2 0 0 1 0-4Z"></path><circle cx="16.5" cy="13" r=".5"></circle></svg>
</span>
<div class="reminder-body">
<h4>e-Wallets &amp; Digital Payments</h4>
<p>GCash, Maya, ShopeePay, GrabPay, Peppermint, Bayad Online, Coins.ph, Sold, JuanPay, Diskartech, Juan Cash, WeChat Pay, and BaryaCard.</p>
</div>
</article>
</div>
<figure class="reminders-visual">
<img alt="Checklist with a payment shield" src="assets/modern/images/checklist.png"/>
</figure>
<div class="reminders-column">
<article class="reminder-card">
<span aria-hidden="true" class="reminder-icon reminder-icon--cyan">
<svg viewbox="0 0 24 24"><path d="M4 7h16v13H4zM6 4h12v3H6zM8 11h8M8 15h5"></path></svg>
</span>
<div class="reminder-body">
<h4>Cheque Payments</h4>
<p>Please make your cheque payable to <strong>Cable Link and Holdings Corp.</strong></p>
</div>
</article>
<article class="reminder-card">
<span aria-hidden="true" class="reminder-icon reminder-icon--orange">
<svg viewbox="0 0 24 24"><rect height="18" rx="2" width="16" x="4" y="3"></rect><path d="M8 7h8M8 11h8M8 15h5"></path></svg>
</span>
<div class="reminder-body">
<h4>Pay Without Your Service Invoice</h4>
<p>You can conveniently pay without your Service Invoice (SI) at Cablelink satellite offices, banks, payment centers, and digital platforms.</p>
</div>
</article>
<article class="reminder-card">
<span aria-hidden="true" class="reminder-icon reminder-icon--purple">
<svg viewbox="0 0 24 24"><circle cx="12" cy="12" r="8.5"></circle><path d="M12 7v5l3 2"></path></svg>
</span>
<div class="reminder-body">
<h4>Crediting of Payments</h4>
<p>Payments made through payment centers, banks, and credit cards will be credited to your account after 3 working days.</p>
</div>
</article>
</div>
</div>
<div class="reminders-faq-action">
<a class="button button--primary" href="<?php echo site_url('faq'); ?>#subs-billing-related-concerns">View Billing FAQs <span aria-hidden="true" class="action-arrow"><svg viewbox="0 0 24 24"><line x1="5" x2="19" y1="12" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg></span></a>
</div>
<div class="reminder-note">
<svg viewbox="0 0 24 24"><path d="M12 9v4m0 4h.01M10.29 3.86l-8.18 14.18A2 2 0 0 0 3.82 21h16.36a2 2 0 0 0 1.71-2.96L13.71 3.86a2 2 0 0 0-3.42 0z"></path></svg>
      For questions about a specific payment, please contact our billing hotline or visit any Cablelink office.
    </div>
</div>
</section>
<div class="cta-strip">
<div class="container cta-strip__inner">
<h2>Need Help With Your Bill?</h2>
<p>Our billing team is ready to assist you. Reach us by phone, email, or visit any of our offices.</p>
<div aria-label="Billing contact details" class="cta-strip__billing-contact">
<div class="cta-strip__billing-card">
<strong>Specific Contact for Billing:</strong>
<a href="mailto:customerservice@cablelink.com.ph"><b>Email:</b> customerservice@cablelink.com.ph</a>
<a href="tel:+63289885465"><b>Hotline:</b> (02)8988-5465</a>
</div>
</div>
</div>
</div>
</main>
