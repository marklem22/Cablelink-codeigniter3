<header class="global-header">
<div class="container global-header-inner">
<a class="skip-link" href="#main-content">Skip to main content</a>
<a class="global-logo" href="<?php echo site_url(); ?>#home">
<img alt="" height="34" src="assets/modern/icons/cablelink_logo.png" width="34"/>
<span>CABLELINK</span>
</a>
<nav aria-label="Primary navigation" class="global-primary-nav">
<ul class="global-nav">
<li><a data-page-link="home" href="<?php echo site_url(); ?>#home">Home</a></li>
<!-- <li><a data-page-link="about" href="<?php echo site_url('about'); ?>">About Us</a></li> -->
<li class="global-nav__item global-nav__item--services">
<a aria-controls="services-mega-menu" aria-expanded="false" aria-haspopup="true" class="global-nav__services-link" data-page-link="services" href="<?php echo site_url('services'); ?>">Services</a>
<div aria-label="Cablelink services" class="mega-menu" id="services-mega-menu">
<div class="container mega-menu__inner">
<div class="mega-menu__group">
<div class="mega-menu__group-heading">
<span aria-hidden="true" class="mega-menu__icon mega-menu__icon--internet">
<svg viewbox="0 0 24 24"><path d="M4.9 9.1a10.2 10.2 0 0 1 14.2 0M7.8 12a6.1 6.1 0 0 1 8.4 0M10.7 14.9a2 2 0 0 1 2.6 0"></path><circle cx="12" cy="18" r=".8"></circle></svg>
</span>
<a class="mega-menu__title" href="<?php echo site_url('internet-plans'); ?>">Internet</a>
</div>
<p class="mega-menu__description">Cable and fiber plans for your home.</p>
<ul class="mega-menu__links">
<li><a href="<?php echo site_url('internet-plans'); ?>">Explore Internet Plans</a></li>
<li><span class="mega-menu__links-heading">Supercharged</span></li>
<li class="mega-menu__link-item">
<a href="<?php echo site_url('plans'); ?>#sc-docsis">Supercharged iBlaze @Home</a>
<span class="mega-menu__link-copy">(DOCSIS Internet + Basic Plus)</span>
</li>
<li class="mega-menu__link-item">
<a href="<?php echo site_url('plans'); ?>#sc-ftth">Supercharged Fiberlink</a>
<span class="mega-menu__link-copy">(FTTH Internet + Basic Plus)</span>
</li>
<li><span class="mega-menu__links-heading">Turbocharged</span></li>
<li class="mega-menu__link-item">
<a href="<?php echo site_url('plans'); ?>#tc-docsis">Turbocharged iBlaze @Home</a>
<span class="mega-menu__link-copy">(DOCSIS Internet + Basic Lite)</span>
</li>
<li class="mega-menu__link-item">
<a href="<?php echo site_url('plans'); ?>#tc-ftth">Turbocharged Fiberlink</a>
<span class="mega-menu__link-copy">(FTTH Internet + Basic Lite)</span>
</li>
</ul>
</div>
<div class="mega-menu__group">
<div class="mega-menu__group-heading">
<span aria-hidden="true" class="mega-menu__icon mega-menu__icon--cable">
<svg viewbox="0 0 24 24"><rect height="15" rx="2" width="18" x="3" y="5"></rect><path d="m8 2 4 3 4-3M9 10h6M9 14h3"></path></svg>
</span>
<a class="mega-menu__title" href="<?php echo site_url('plans'); ?>#group-cable">Cable TV</a>
</div>
<p class="mega-menu__description">Digital cable packages for activated areas.</p>
<ul class="mega-menu__links">
<li><a href="<?php echo site_url('plans'); ?>#group-cable">Basic 495 — 65 Channels</a></li>
<li><a href="<?php echo site_url('plans'); ?>#group-cable">Basic Lite — 53 Channels</a></li>
<li><a href="<?php echo site_url('plans'); ?>#group-cable">Basic Plus — 126 Channels</a></li>
<li><a href="<?php echo site_url('channels'); ?>">See Channel Lineup</a></li>
</ul>
</div>
<div class="mega-menu__group mega-menu__group--corporate">
<div class="mega-menu__group-heading">
<span aria-hidden="true" class="mega-menu__icon mega-menu__icon--corporate">
<svg viewbox="0 0 24 24"><rect height="13" rx="2" width="18" x="3" y="7"></rect><path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2M3 12h18M10 12v2h4v-2"></path></svg>
</span>
<a class="mega-menu__title" href="<?php echo site_url('services'); ?>">Enterprise</a>
</div>
<p class="mega-menu__description">Final enterprise products and availability require client confirmation.</p>
<ul class="mega-menu__links">
<li><a href="<?php echo site_url('services'); ?>#enterprise-service-catalog">Contact Us</a></li>
</ul>
</div>
<aside class="mega-menu__help">
<div>
<p class="mega-menu__help-title">Talk to Us.</p>
<p class="mega-menu__help-copy">Choose an available support channel or use the contact page.</p>
<div class="mega-menu__help-actions">
<!-- <a class="btn btn-secondary mega-menu__cta" data-config-link="messenger" target="_blank" rel="noopener noreferrer" hidden>Messenger</a>
                <a class="btn btn-secondary mega-menu__cta" data-config-link="viber" target="_blank" rel="noopener noreferrer" hidden>Viber</a> -->
<a class="btn btn-secondary mega-menu__cta" href="<?php echo site_url('contact'); ?>">Contact Us <span aria-hidden="true" class="action-arrow"><svg viewbox="0 0 24 24"><line x1="5" x2="19" y1="12" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg></span></a>
</div>
</div>
</aside>
</div>
</div>
</li>
<!-- <li class="global-nav__item global-nav__item--need-help">
      <a class="global-nav__need-help-link" href="<?php echo site_url('faq'); ?>" aria-controls="need-help-menu" aria-expanded="false" aria-haspopup="true">Need Help</a>
      <div class="support-menu" id="need-help-menu" aria-label="Need help">
        <a href="<?php echo site_url('plans'); ?>">Plans &amp; Pricing</a>
        <a href="<?php echo site_url('services'); ?>">Choose a Service</a>
        <a href="<?php echo site_url('faq'); ?>#non_subs-faqs">Sales FAQs</a>
        <a href="<?php echo site_url('contact'); ?>">Talk to Us</a>
        <a data-config-link="viber" target="_blank" rel="noopener noreferrer" hidden>Chat with Us on Viber</a>
      </div>
    </li> -->
<li><a data-page-link="promos" href="<?php echo site_url('promos'); ?>">Promos</a></li>
<li><a data-page-link="payment" href="<?php echo site_url('payment'); ?>#payment-facilities">Payment Facilities</a></li>
<li class="global-nav__item global-nav__item--support">
<a aria-controls="support-mega-menu" aria-expanded="false" aria-haspopup="true" class="global-nav__support-link" data-page-link="support" href="<?php echo site_url('faq'); ?>">Support</a>
<div aria-label="Cablelink support" class="mega-menu mega-menu--support" id="support-mega-menu">
<div class="container mega-menu__inner support-mega__inner">
<aside aria-label="Cablelink support center" class="support-mega__intro">
<div class="support-mega__intro-copy">
<span class="support-mega__eyebrow">Support Center</span>
<p class="support-mega__headline">We’re here to help you</p>
<p>Find answers, manage your account, and get the support you need—fast and easy.</p>
</div>
<img alt="" aria-hidden="true" class="support-mega__art" height="1024" src="assets/modern/images/support_megamenu.png" width="1024"/>
<a class="support-mega__hotline" href="tel:+63289885465">
<span aria-hidden="true" class="support-mega__hotline-icon"><svg viewbox="0 0 24 24"><circle cx="12" cy="12" r="9"></circle><path d="M12 7v5l3 2"></path></svg></span>
<span><strong>Need immediate help?</strong><small>Call our Customer Hotline</small><b>(02) 8988-5465</b></span>
</a>
</aside>
<section aria-labelledby="support-inquiries-title" class="support-mega__column">
<header class="support-mega__column-header">
<span aria-hidden="true" class="support-mega__column-icon support-mega__column-icon--orange"><svg viewbox="0 0 24 24"><rect height="14" rx="2" width="18" x="3" y="5"></rect><path d="M8 10h8M8 14h5"></path></svg></span>
<div><h2 id="support-inquiries-title">For Inquiries</h2><p>(non-subscribers)</p></div>
</header>
<p class="support-mega__column-copy">New to Cablelink? Start here for application and general questions.</p>
<nav aria-label="Inquiry support links" class="support-mega__links">
<a class="support-mega__link support-mega__link--featured" href="<?php echo site_url('services'); ?>"><span aria-hidden="true" class="support-mega__item-icon"><svg viewbox="0 0 24 24"><path d="m3 11 18-8-8 18-2-8-8-2Z"></path><path d="m11 13 4-4"></path></svg></span><span><strong>Get Started</strong><small>Apply for new service</small></span><span aria-hidden="true" class="action-arrow"><svg viewbox="0 0 24 24"><line x1="5" x2="19" y1="12" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg></span></a>
<a class="support-mega__link" href="<?php echo site_url('faq'); ?>#non_subs-faqs"><span aria-hidden="true" class="support-mega__item-icon"><svg viewbox="0 0 24 24"><circle cx="12" cy="12" r="8"></circle><path d="M9.5 9a2.6 2.6 0 1 1 4.3 2l-1.3 1.1V14M12 17h.01"></path></svg></span><span><strong>FAQ</strong><small>Frequently asked questions</small></span><span aria-hidden="true" class="action-arrow"><svg viewbox="0 0 24 24"><line x1="5" x2="19" y1="12" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg></span></a>
<a class="support-mega__link" href="<?php echo site_url('apply'); ?>#coverage-areas"><span aria-hidden="true" class="support-mega__item-icon"><svg viewbox="0 0 24 24"><path d="M19 10c0 5-7 10-7 10S5 15 5 10a7 7 0 1 1 14 0Z"></path><circle cx="12" cy="10" r="2"></circle></svg></span><span><strong>Service Areas</strong><small>Check availability in your area</small></span><span aria-hidden="true" class="action-arrow"><svg viewbox="0 0 24 24"><line x1="5" x2="19" y1="12" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg></span></a>
<a class="support-mega__link" href="<?php echo site_url('apply'); ?>"><span aria-hidden="true" class="support-mega__item-icon"><svg viewbox="0 0 24 24"><path d="M6 3h9l4 4v14H6z"></path><path d="M15 3v5h5M9 12h6M9 16h6"></path></svg></span><span><strong>Application Process</strong><small>Step-by-step guide</small></span><span aria-hidden="true" class="action-arrow"><svg viewbox="0 0 24 24"><line x1="5" x2="19" y1="12" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg></span></a>
<a class="support-mega__link" href="<?php echo site_url('contact'); ?>"><span aria-hidden="true" class="support-mega__item-icon"><svg viewbox="0 0 24 24"><path d="M20 11a7 7 0 0 1-7 7H8l-4 3 1.3-4.1A7 7 0 1 1 20 11Z"></path><path d="M9 11h.01M12 11h.01M15 11h.01"></path></svg></span><span><strong>Contact Us</strong><small>Talk to our support team</small></span><span aria-hidden="true" class="action-arrow"><svg viewbox="0 0 24 24"><line x1="5" x2="19" y1="12" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg></span></a>
</nav>
</section>
<section aria-labelledby="support-subscribers-title" class="support-mega__column support-mega__column--subscribers">
<header class="support-mega__column-header">
<span aria-hidden="true" class="support-mega__column-icon support-mega__column-icon--orange"><svg viewbox="0 0 24 24"><circle cx="12" cy="8" r="4"></circle><path d="M4 21a8 8 0 0 1 16 0"></path></svg></span>
<div><h2 id="support-subscribers-title">For Existing Subscribers</h2></div>
</header>
<p class="support-mega__column-copy">Billing help, basic troubleshooting, and connection tools for your account.</p>
<nav aria-label="Existing subscriber support links" class="support-mega__links">
<a class="support-mega__link" href="<?php echo site_url('faq'); ?>#subs-billing-related-concerns"><span aria-hidden="true" class="support-mega__item-icon"><svg viewbox="0 0 24 24"><path d="M6 3h9l4 4v14H6z"></path><path d="M15 3v5h5M9 12h6M9 16h6"></path></svg></span><span><strong>Billing FAQ</strong><small>Payments, receipts, and billing concerns</small></span><span aria-hidden="true" class="action-arrow"><svg viewbox="0 0 24 24"><line x1="5" x2="19" y1="12" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg></span></a>
<div class="support-mega__troubleshooting">
<a class="support-mega__link" href="<?php echo site_url('troubleshooting'); ?>"><span aria-hidden="true" class="support-mega__item-icon"><svg viewbox="0 0 24 24"><path d="m14 6 4-4 4 4-4 4M13 7l4 4-8 8-4-4 8-8Z"></path></svg></span><span><strong>Basic Troubleshooting</strong><small>Fix common connection issues</small></span><span aria-hidden="true" class="action-arrow"><svg viewbox="0 0 24 24"><line x1="5" x2="19" y1="12" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg></span></a>
<div aria-label="Basic troubleshooting options" class="support-mega__troubleshooting-children">
<a class="support-mega__link" href="<?php echo site_url('troubleshooting'); ?>#cable-tv"><span aria-hidden="true" class="support-mega__item-icon"><svg viewbox="0 0 24 24"><rect height="12" rx="2" width="16" x="4" y="5"></rect><path d="M8 21h8M12 17v4M8 9h.01M12 9h.01M16 9h.01"></path></svg></span><span><strong>CATV <em>(including set-top box)</em></strong><small>Channel guide, signal, and device help</small></span><span aria-hidden="true" class="action-arrow"><svg viewbox="0 0 24 24"><line x1="5" x2="19" y1="12" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg></span></a>
<a class="support-mega__link" href="<?php echo site_url('troubleshooting'); ?>#internet"><span aria-hidden="true" class="support-mega__item-icon"><svg viewbox="0 0 24 24"><path d="M4 9a12 12 0 0 1 16 0M7 12a7.5 7.5 0 0 1 10 0M10 15a3 3 0 0 1 4 0"></path><circle cx="12" cy="18" r=".8"></circle></svg></span><span><strong>Internet <em>(including Cable Modem &amp; ONU)</em></strong><small>Connection, WiFi, and device setup</small></span><span aria-hidden="true" class="action-arrow"><svg viewbox="0 0 24 24"><line x1="5" x2="19" y1="12" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg></span></a>
</div>
</div>
<a class="support-mega__link" href="https://iblaze.speedtestcustom.com/" rel="noopener noreferrer" target="_blank"><span aria-hidden="true" class="support-mega__item-icon"><svg viewbox="0 0 24 24"><path d="M4 15a8 8 0 1 1 16 0"></path><path d="m12 15 4-4M6 18h.01M18 18h.01M12 20h.01"></path></svg></span><span><strong>Speed Test</strong><small>Check your internet speed</small></span><span aria-hidden="true" class="action-arrow"><svg viewbox="0 0 24 24"><line x1="5" x2="19" y1="12" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg></span></a>
</nav>
</section>
<nav aria-label="Quick account help" class="support-mega__quick-help">
<strong>Quick help for your account</strong>
<a class="support-mega__quick-help-payment" href="<?php echo site_url('payment'); ?>#payment-facilities"><span aria-hidden="true" class="support-mega__quick-help-icon"><svg viewbox="0 0 24 24"><rect height="14" rx="2" width="18" x="3" y="5"></rect><path d="M3 10h18M7 15h4"></path></svg></span>Pay My Bill <span aria-hidden="true" class="action-arrow"><svg viewbox="0 0 24 24"><line x1="5" x2="19" y1="12" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg></span></a>
<a href="<?php echo site_url('advisories'); ?>"><span aria-hidden="true">⚠</span>Service Advisories <span aria-hidden="true" class="action-arrow"><svg viewbox="0 0 24 24"><line x1="5" x2="19" y1="12" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg></span></a>
<a href="<?php echo site_url('faq'); ?>#subs-sales-related-concerns"><span aria-hidden="true">↑</span>Upgrade My Plan <span aria-hidden="true" class="action-arrow"><svg viewbox="0 0 24 24"><line x1="5" x2="19" y1="12" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg></span></a>
<a href="<?php echo site_url('contact'); ?>"><span aria-hidden="true">☺</span>Account Help <span aria-hidden="true" class="action-arrow"><svg viewbox="0 0 24 24"><line x1="5" x2="19" y1="12" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg></span></a>
</nav>
</div>
</div>
</li>
<li><a data-page-link="advisories" href="<?php echo site_url('advisories'); ?>">Advisories</a></li>
</ul>
</nav>
<div class="global-header__cta-group">
<div class="global-header__actions">
<a class="global-nav__contact" data-page-link="contact" href="<?php echo site_url('contact'); ?>">Contact Us</a>
<a class="btn global-cta" href="<?php echo site_url('apply'); ?>">Get Connected</a>
<span aria-hidden="true" class="global-header__divider"></span>
<a aria-disabled="true" aria-label="My Link" class="btn global-my-link" data-config-placeholder-link="myLink" data-tooltip="MY LINK">
<span aria-hidden="true" class="global-my-link__profile"><svg viewbox="0 0 24 24"><circle cx="12" cy="8" r="3.5"></circle><path d="M5 21a7 7 0 0 1 14 0"></path></svg></span>
</a>
<button aria-controls="site-search-modal" aria-haspopup="dialog" aria-label="Search" class="global-search-button" data-tooltip="Search" type="button">
<span aria-hidden="true"><svg viewbox="0 0 24 24"><circle cx="11" cy="11" r="7"></circle><path d="m20 20-4-4"></path></svg></span>
</button>
</div>
</div>
<button aria-controls="mobile-navigation" aria-expanded="false" aria-label="Open menu" class="global-menu-button" type="button">
<span aria-hidden="true" class="global-menu-button__icon">
<span></span>
<span></span>
<span></span>
</span>
</button>
</div>
</header>
<nav aria-hidden="true" aria-label="Mobile navigation" class="global-mobile-menu" id="mobile-navigation">
<div class="global-mobile-menu__links">
<a data-page-link="home" href="<?php echo site_url(); ?>#home">Home</a>
<!-- <a data-page-link="about" href="<?php echo site_url('about'); ?>">About Us</a> -->
<a data-page-link="services" href="<?php echo site_url('services'); ?>">Services</a>
<a class="global-mobile-menu__sub-link" href="<?php echo site_url('internet-plans'); ?>">Internet</a>
<a class="global-mobile-menu__sub-link" href="<?php echo site_url('channels'); ?>">Cable TV / Channel Line-up</a>
<a class="global-mobile-menu__sub-link" href="<?php echo site_url('plans'); ?>#group-cable">Basic 495, Lite &amp; Plus</a>
<a class="global-mobile-menu__sub-link" href="<?php echo site_url('services'); ?>">Commercial / Enterprise</a>
<a class="global-mobile-menu__sub-link" href="<?php echo site_url('plans'); ?>">Plans &amp; Pricing</a>
<a href="<?php echo site_url('faq'); ?>#non_subs-faqs">Need Help</a>
<a class="global-mobile-menu__sub-link" href="<?php echo site_url('plans'); ?>">Plans &amp; Pricing</a>
<a class="global-mobile-menu__sub-link" href="<?php echo site_url('faq'); ?>#non_subs-faqs">Sales FAQs</a>
<a class="global-mobile-menu__sub-link" href="<?php echo site_url('contact'); ?>">Talk to Us</a>
<a class="global-mobile-menu__sub-link" data-config-link="viber" hidden="" rel="noopener noreferrer" target="_blank">Chat with Us on Viber</a>
<a data-page-link="promos" href="<?php echo site_url('promos'); ?>">Promos</a>
<a data-page-link="payment" href="<?php echo site_url('payment'); ?>#payment-facilities">Payment Facilities</a>
<a data-page-link="support" href="<?php echo site_url('faq'); ?>">Support</a>
<span class="global-mobile-menu__section-label">Inquiry (non-subscribers)</span>
<a class="global-mobile-menu__sub-link" href="<?php echo site_url('apply'); ?>">Get Started</a>
<a class="global-mobile-menu__sub-link" href="<?php echo site_url('faq'); ?>#non_subs-faqs">FAQ</a>
<span class="global-mobile-menu__section-label">Existing Subscribers</span>
<a class="global-mobile-menu__sub-link" href="<?php echo site_url('faq'); ?>#subs-billing-related-concerns">Billing FAQ</a>
<a class="global-mobile-menu__sub-link" href="<?php echo site_url('troubleshooting'); ?>">Basic Troubleshooting</a>
<a class="global-mobile-menu__sub-link" href="<?php echo site_url('troubleshooting'); ?>#cable-tv">CATV (including set-top box)</a>
<a class="global-mobile-menu__sub-link" href="<?php echo site_url('troubleshooting'); ?>#internet">Internet (including Cable Modem &amp; ONU)</a>
<a class="global-mobile-menu__sub-link" href="https://iblaze.speedtestcustom.com/" rel="noopener noreferrer" target="_blank">Speed Test</a>
<a data-page-link="advisories" href="<?php echo site_url('advisories'); ?>">Advisories</a>
<a data-page-link="contact" href="<?php echo site_url('contact'); ?>">Contact Us</a>
<button aria-controls="site-search-modal" class="global-mobile-menu__button global-mobile-search-button" type="button">Search</button>
<a aria-disabled="true" class="global-mobile-menu__placeholder" data-config-placeholder-link="myLink">MY LINK</a>
</div>
<a class="global-cta" href="<?php echo site_url('apply'); ?>">Get Connected</a>
</nav>
