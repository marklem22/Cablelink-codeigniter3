<?php
$channel_lineups = isset($channel_lineups) && is_array($channel_lineups) ? $channel_lineups : array();
$internet_plans = isset($internet_plans) && is_array($internet_plans) ? $internet_plans : array();
$basic_lite_count = isset($channel_lineups['basic']) && (int)$channel_lineups['basic']->channel_count > 0 ? (int)$channel_lineups['basic']->channel_count : 53;
$basic_plus_count = isset($channel_lineups['premium']) && (int)$channel_lineups['premium']->channel_count > 0 ? (int)$channel_lineups['premium']->channel_count : 126;

$plan_catalog = array();
foreach ($internet_plans as $row) {
    $tech = strtolower((string)$row->technology) === 'fiberlink' ? 'fiber' : 'iblaze';
    $family = strtolower((string)$row->plan_family) === 'turbocharged' ? 'turbo' : 'super';
    $key = $tech . ':' . $family;
    if (!isset($plan_catalog[$key])) {
        $is_fiber = $tech === 'fiber';
        $is_turbo = $family === 'turbo';
        $plan_catalog[$key] = array(
            'themeClass' => 'theme-' . ($is_fiber ? 'fiber' : 'iblaze') . '-' . ($is_turbo ? 'turbo' : 'super'),
            'techLabel' => $is_fiber ? 'Fiber-to-Home (FTTH)' : 'DOCSIS Internet',
            'tierLabel' => $is_turbo ? 'Turbocharged' : 'Supercharged',
            'nameMain' => $is_fiber ? 'FiberLink@Home' : 'I-Blaze@Home',
            'bundle' => ($is_turbo ? 'Basic Lite · ' . $basic_lite_count : 'Basic Plus · ' . $basic_plus_count) . ' Channels',
            'desc' => trim((string)$row->description),
            'features' => !empty($row->feature_items) ? $row->feature_items : array(),
            'tiers' => array(),
        );
    }
    $plan_catalog[$key]['tiers'][] = array(
        'id' => (int)$row->ID,
        'speed' => (string)(int)$row->speed_mbps,
        'price' => (int)$row->monthly_price,
        'badge' => (string)$row->badge,
    );
}
if (!$plan_catalog) {
    $plan_catalog = array(
        'iblaze:super'=>array('themeClass'=>'theme-iblaze-super','techLabel'=>'DOCSIS Internet','tierLabel'=>'Supercharged','nameMain'=>'I-Blaze@Home','bundle'=>'Basic Plus · '.$basic_plus_count.' Channels','desc'=>'Full cable internet bundled with Basic Plus.','features'=>array('DOCSIS Technology',$basic_plus_count.' Live TV Channels','No Hidden Fees','24/7 Support','Free Installation'),'tiers'=>array(array('speed'=>'20','price'=>588),array('speed'=>'30','price'=>888),array('speed'=>'35','price'=>999),array('speed'=>'50','price'=>1088),array('speed'=>'88','price'=>1388),array('speed'=>'120','price'=>1699))),
        'iblaze:turbo'=>array('themeClass'=>'theme-iblaze-turbo','techLabel'=>'DOCSIS Internet','tierLabel'=>'Turbocharged','nameMain'=>'I-Blaze@Home','bundle'=>'Basic Lite · '.$basic_lite_count.' Channels','desc'=>'Budget-friendly DOCSIS internet bundled with Basic Lite.','features'=>array('DOCSIS Technology',$basic_lite_count.' Live TV Channels','Budget-Friendly','No Contracts','Free Installation'),'tiers'=>array(array('speed'=>'30','price'=>599),array('speed'=>'50','price'=>999),array('speed'=>'100','price'=>1499))),
        'fiber:super'=>array('themeClass'=>'theme-fiber-super','techLabel'=>'Fiber-to-Home (FTTH)','tierLabel'=>'Supercharged','nameMain'=>'FiberLink@Home','bundle'=>'Basic Plus · '.$basic_plus_count.' Channels','desc'=>'Dedicated FTTH fiber bundled with Basic Plus.','features'=>array('Dedicated Fiber Line',$basic_plus_count.' Live TV Channels','Free Router Included','Priority Support','Free Installation'),'tiers'=>array(array('speed'=>'50','price'=>888),array('speed'=>'75','price'=>999),array('speed'=>'88','price'=>1088),array('speed'=>'188','price'=>1388),array('speed'=>'300','price'=>1699))),
        'fiber:turbo'=>array('themeClass'=>'theme-fiber-turbo','techLabel'=>'Fiber-to-Home (FTTH)','tierLabel'=>'Turbocharged','nameMain'=>'FiberLink@Home','bundle'=>'Basic Lite · '.$basic_lite_count.' Channels','desc'=>'Gigabit-ready FTTH fiber bundled with Basic Lite.','features'=>array('Dedicated Fiber Line',$basic_lite_count.' Live TV Channels','Gigabit-Ready Line','Budget-Friendly','Free Installation'),'tiers'=>array(array('speed'=>'50','price'=>599),array('speed'=>'200','price'=>999),array('speed'=>'300','price'=>1299))),
    );
}
$plan_js = array(
    'iblaze'=>array('super'=>$plan_catalog['iblaze:super'], 'turbo'=>$plan_catalog['iblaze:turbo']),
    'fiber'=>array('super'=>$plan_catalog['fiber:super'], 'turbo'=>$plan_catalog['fiber:turbo']),
);
?>
<main id="main-content">
<section aria-labelledby="plans-heading" class="hero hero--internet">
<div class="container hero__inner">
<div class="hero__content">
<nav aria-label="Breadcrumb" class="breadcrumb">
<a href="<?php echo site_url('services'); ?>">Services</a>
<span aria-hidden="true" class="bc-sep">›</span>
<span aria-current="page" class="bc-cur">Internet Plans</span>
</nav>
<span class="section__tag hero__eyebrow">Plans &amp; Pricing</span>
<h1 class="hero__title" id="plans-heading">Choose the <span class="text-accent">best plan</span> for you<span class="dot">.</span></h1>
<p class="hero__description">No introductory rates that skyrocket after year one. No surprise fees. Just one clear monthly price.</p>
</div>
</div>
</section>
<section aria-labelledby="plans-heading" class="pricing" id="plans">
<div class="container pricing__content">
<div aria-label="Plan selection" class="plans-toggle-bar" role="group">
<div aria-label="Connection technology" class="plans-toggle-group" id="tech-toggle" role="group">
<button aria-pressed="true" class="plans-toggle-btn active" data-tech="iblaze" id="btn-iblaze" onclick="setTech('iblaze')">
<svg aria-hidden="true" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" viewbox="0 0 24 24">
<path d="M5 12.55a11 11 0 0 1 14.08 0"></path>
<path d="M1.42 9a16 16 0 0 1 21.16 0"></path>
<path d="M8.53 16.11a6 6 0 0 1 6.95 0"></path>
<circle cx="12" cy="20" fill="currentColor" r="1"></circle>
</svg>
              I-Blaze (DOCSIS)
            </button>
<button aria-pressed="false" class="plans-toggle-btn" data-tech="fiber" id="btn-fiber" onclick="setTech('fiber')">
<svg aria-hidden="true" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" viewbox="0 0 24 24">
<path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"></path>
</svg>
              FiberLink (FTTH)
            </button>
</div>
<div aria-hidden="true" class="plans-toggle-sep"></div>
<div aria-label="Plan tier" class="plans-toggle-group" id="tier-toggle" role="group">
<button aria-pressed="true" class="plans-toggle-btn active" data-tier="super" id="btn-super" onclick="setTier('super')">
<svg aria-hidden="true" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" viewbox="0 0 24 24">
<polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon>
</svg>
              Supercharged
            </button>
<button aria-pressed="false" class="plans-toggle-btn" data-tier="turbo" id="btn-turbo" onclick="setTier('turbo')">
<svg aria-hidden="true" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" viewbox="0 0 24 24">
<path d="M12 2C6.5 2 2 6.5 2 12s4.5 10 10 10 10-4.5 10-10S17.5 2 12 2z"></path>
<path d="M12 8v4l3 3"></path>
</svg>
              Turbocharged
            </button>
</div>
</div>
<div id="plan-card-container"></div>
<a class="plans-help" href="<?php echo site_url('contact'); ?>">
<span aria-hidden="true" class="plans-help__icon">
<svg fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" viewbox="0 0 24 24"><path d="M4 14v-2a8 8 0 0 1 16 0v2"></path><path d="M18 14h1a1 1 0 0 1 1 1v2a1 1 0 0 1-1 1h-1zM6 14H5a1 1 0 0 0-1 1v2a1 1 0 0 0 1 1h1z"></path><path d="M18 18c0 1.1-.9 2-2 2h-2"></path></svg>
</span>
<span class="plans-help__copy">
<span>Need help choosing? <strong>Reach out to the Cablelink team</strong> for availability in your area.</span>
</span>
<svg aria-hidden="true" class="plans-help__arrow" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" viewbox="0 0 24 24"><path d="M9 18l6-6-6-6"></path></svg>
</a>
</div>
</section>
</main>
<script>
    (() => {
      const PLANS = <?php echo json_encode($plan_js, JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE); ?>;

      let curTech = 'iblaze';
      let curTier = 'super';

      // Pre-apply filters from URL params (?tech=iblaze|fiber &tier=super|turbo)
      (function applyURLParams() {
        var params = new URLSearchParams(window.location.search);
        var t = (params.get('tech') || '').toLowerCase();
        var r = (params.get('tier') || '').toLowerCase();
        if (t === 'fiber') curTech = 'fiber';
        if (r === 'turbo') curTier = 'turbo';
      })();

      window.setTech = function (tech) {
        curTech = tech;
        document.getElementById('btn-iblaze').classList.toggle('active', tech === 'iblaze');
        document.getElementById('btn-fiber').classList.toggle('active', tech === 'fiber');
        document.getElementById('btn-iblaze').setAttribute('aria-pressed', String(tech === 'iblaze'));
        document.getElementById('btn-fiber').setAttribute('aria-pressed', String(tech === 'fiber'));
        render();
      };

      window.setTier = function (tier) {
        curTier = tier;
        const isSuper = tier === 'super';
        const btnSuper = document.getElementById('btn-super');
        const btnTurbo = document.getElementById('btn-turbo');
        btnSuper.classList.toggle('active', isSuper);
        btnTurbo.classList.toggle('active', !isSuper);
        btnTurbo.classList.toggle('active-turbo', !isSuper);
        btnSuper.setAttribute('aria-pressed', String(isSuper));
        btnTurbo.setAttribute('aria-pressed', String(!isSuper));
        render();
      };

      function isTurbo() {
        return curTier === 'turbo';
      }

      function checkIcon() {
        return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>';
      }

      function arrowIcon() {
        return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M12 5l7 7-7 7"/></svg>';
      }

      function render() {
        const plan = PLANS[curTech][curTier];
        const turbo = isTurbo();
        const prices = plan.tiers.map(t => t.price);
        const speeds = plan.tiers.map(t => parseInt(t.speed, 10));
        const minPrice = Math.min(...prices);
        const maxSpeed = Math.max(...speeds);
        const minSpeed = Math.min(...speeds);
        const tierCount = plan.tiers.length;
        const accentCls = turbo ? 'accent-turbo' : 'accent';
        const ctaClass = turbo ? 'plan-cta-primary turbo-cta' : 'plan-cta-primary';
        const familyParam = curTier;
        const techParam = curTech === 'fiber' ? 'fiberlink' : 'iblaze';
        const applyHref = `<?php echo site_url('apply'); ?>?service=bundle&family=${encodeURIComponent(familyParam)}&tech=${encodeURIComponent(techParam)}&speed=${encodeURIComponent(String(minSpeed))}&price=${encodeURIComponent(String(minPrice))}`;

        const featureItems = plan.features.map(f => `<div class="plan-feature-item${turbo ? ' turbo-feat' : ''}">${checkIcon()}<span>${f}</span></div>`).join('');

        document.getElementById('plan-card-container').innerHTML = `
          <div class="plan-card-wrap">
            <div class="plan-card">
              <div class="plan-img-panel ${plan.themeClass}" aria-hidden="true">
                <div class="plan-img-orb"></div>
                <div class="plan-img-content">
                  <div class="plan-img-tier-badge">${plan.techLabel}</div>
                  <div class="plan-img-name">
                    ${plan.tierLabel}
                    <span>${plan.nameMain}</span>
                  </div>
                  <div class="plan-img-bundle">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="7" width="20" height="15" rx="2"/><path d="M17 2l-5 5-5-5"/></svg>
                    ${plan.bundle}
                  </div>
                </div>
              </div>
              <div class="plan-details-panel">
                <p class="plan-desc-text">${plan.desc}</p>
                <div class="plan-divider"></div>
                <div class="plan-summary-row">
                  <div class="plan-stat">
                    <span class="plan-stat__label">Starts at</span>
                    <span class="plan-stat__value ${accentCls}">₱${minPrice.toLocaleString()}</span>
                    <span class="plan-stat__sub">per month</span>
                  </div>
                  <div class="plan-stat-sep"></div>
                  <div class="plan-stat">
                    <span class="plan-stat__label">Speed range</span>
                    <span class="plan-stat__value">${minSpeed}–${maxSpeed}</span>
                    <span class="plan-stat__sub">Mbps</span>
                  </div>
                  <div class="plan-stat-sep"></div>
                  <div class="plan-stat">
                    <span class="plan-stat__label">Available tiers</span>
                    <span class="plan-stat__value">${tierCount}</span>
                    <span class="plan-stat__sub">plans to choose from</span>
                  </div>
                </div>
                <div class="plan-divider"></div>
                <div class="plan-price-row">
                  <div class="plan-features-row" style="flex:1">${featureItems}</div>
                  <div class="plan-cta-group">
                    <a class="${ctaClass}" href="${applyHref}">Get Connected ${arrowIcon()}</a>
                    <a class="plan-cta-secondary" href="<?php echo site_url('plans'); ?>">See all tiers</a>
                  </div>
                </div>
              </div>
            </div>
          </div>
        `;
      }

      // Sync button states to match URL-seeded curTech / curTier before first render
      document.getElementById('btn-iblaze').classList.toggle('active', curTech === 'iblaze');
      document.getElementById('btn-fiber').classList.toggle('active', curTech === 'fiber');
      document.getElementById('btn-iblaze').setAttribute('aria-pressed', String(curTech === 'iblaze'));
      document.getElementById('btn-fiber').setAttribute('aria-pressed', String(curTech === 'fiber'));
      document.getElementById('btn-super').classList.toggle('active', curTier === 'super');
      document.getElementById('btn-turbo').classList.toggle('active', curTier === 'turbo');
      document.getElementById('btn-turbo').classList.toggle('active-turbo', curTier === 'turbo');
      document.getElementById('btn-super').setAttribute('aria-pressed', String(curTier === 'super'));
      document.getElementById('btn-turbo').setAttribute('aria-pressed', String(curTier === 'turbo'));

      render();
    })();
  </script>
