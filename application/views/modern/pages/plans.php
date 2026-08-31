<?php
$cable_plans = isset($cable_plans) && is_array($cable_plans) ? $cable_plans : array();
$channel_lineups = isset($channel_lineups) && is_array($channel_lineups) ? $channel_lineups : array();
$internet_plans = isset($internet_plans) && is_array($internet_plans) ? $internet_plans : array();
$plans_hero_image = base_url('assets/modern/hero_bg/plans_bg.png');
$basic_lite_count = isset($channel_lineups['basic']) && (int)$channel_lineups['basic']->channel_count > 0 ? (int)$channel_lineups['basic']->channel_count : 53;
$basic_495_count = isset($channel_lineups['plus']) && (int)$channel_lineups['plus']->channel_count > 0 ? (int)$channel_lineups['plus']->channel_count : 65;
$basic_plus_count = isset($channel_lineups['premium']) && (int)$channel_lineups['premium']->channel_count > 0 ? (int)$channel_lineups['premium']->channel_count : 126;
$cable_plan_payload = array();
foreach ($cable_plans as $plan) {
    $cable_plan_payload[] = array('name'=>(string)$plan->name,'channels'=>(int)$plan->channels,'price'=>$plan->price===null?null:(int)$plan->price,'cableType'=>(string)$plan->cableType,'flyer'=>(string)$plan->flyer,'features'=>isset($plan->features) ? $plan->features : array(),'badge'=>isset($plan->badge) ? (string)$plan->badge : '');
}
$bundle_plan_payload = array();
$meta_defs = array(
    'supercharged:iblaze'=>array('key'=>'sc_docsis','topClass'=>'ct-super','cardType'=>'super','techLabel'=>'DOCSIS Cable','techSVG'=>'wifi','subLabel'=>'I-Blaze@Home','channels'=>$basic_plus_count,'tv'=>'Basic Plus','searchTerms'=>'I-Blaze DOCSIS cable internet','subIcon'=>'assets/modern/icons/Iblaze.png'),
    'supercharged:fiberlink'=>array('key'=>'sc_ftth','topClass'=>'ct-super','cardType'=>'super','techLabel'=>'FTTH Fiber','techSVG'=>'bolt','subLabel'=>'FiberLink@Home','channels'=>$basic_plus_count,'tv'=>'Basic Plus','searchTerms'=>'FiberLink FTTH fiber internet','subIcon'=>'assets/modern/icons/Fiberlink_Home.png'),
    'turbocharged:iblaze'=>array('key'=>'tc_docsis','topClass'=>'ct-turbo','cardType'=>'turbo','techLabel'=>'DOCSIS Cable','techSVG'=>'wifi','subLabel'=>'I-Blaze@Home','channels'=>$basic_lite_count,'tv'=>'Basic Lite','searchTerms'=>'I-Blaze DOCSIS cable internet','subIcon'=>'assets/modern/icons/Iblaze.png'),
    'turbocharged:fiberlink'=>array('key'=>'tc_ftth','topClass'=>'ct-turbo','cardType'=>'turbo','techLabel'=>'FTTH Fiber','techSVG'=>'bolt','subLabel'=>'FiberLink@Home','channels'=>$basic_lite_count,'tv'=>'Basic Lite','searchTerms'=>'FiberLink FTTH fiber internet','subIcon'=>'assets/modern/icons/Fiberlink_Home.png'),
);
foreach ($meta_defs as $meta_key=>$meta) { $bundle_plan_payload[$meta['key']]=$meta; $bundle_plan_payload[$meta['key']]['items']=array(); unset($bundle_plan_payload[$meta['key']]['key']); }
foreach ($internet_plans as $row) {
    $k=strtolower((string)$row->plan_family).':'.strtolower((string)$row->technology);
    if (!isset($meta_defs[$k])) continue;
    $target=$meta_defs[$k]['key'];
    $badge=trim((string)$row->badge);
    $bclass=''; if (stripos($badge,'popular')!==false) $bclass='pop'; elseif ($badge!=='') $bclass='val';
    $features = isset($row->features) ? preg_split('/\r\n|\r|\n/', (string) $row->features) : array();
    $features = array_values(array_filter(array_map('trim', $features), function ($feature) { return $feature !== ''; }));
    $bundle_plan_payload[$target]['items'][]=array('id'=>(int)$row->ID,'spd'=>(int)$row->speed_mbps,'price'=>(int)$row->monthly_price,'badge'=>$badge,'bClass'=>$bclass,'features'=>$features);
}
if (empty($bundle_plan_payload['sc_docsis']['items'])) {
    $bundle_plan_payload['sc_docsis']['items']=array(array('spd'=>20,'price'=>588),array('spd'=>30,'price'=>888),array('spd'=>35,'price'=>999),array('spd'=>50,'price'=>1088),array('spd'=>88,'price'=>1388),array('spd'=>120,'price'=>1699));
    $bundle_plan_payload['sc_ftth']['items']=array(array('spd'=>50,'price'=>888,'badge'=>'Most Popular','bClass'=>'pop'),array('spd'=>75,'price'=>999),array('spd'=>88,'price'=>1088),array('spd'=>188,'price'=>1388),array('spd'=>300,'price'=>1699));
    $bundle_plan_payload['tc_docsis']['items']=array(array('spd'=>30,'price'=>599),array('spd'=>50,'price'=>999),array('spd'=>100,'price'=>1499));
    $bundle_plan_payload['tc_ftth']['items']=array(array('spd'=>50,'price'=>599,'badge'=>'Best Value','bClass'=>'val'),array('spd'=>200,'price'=>999),array('spd'=>300,'price'=>1299));
}
?>
<main id="main-content">

<section class="hero hero--plans" id="plans">
<img alt="" aria-hidden="true" class="plans-hero__background" src="<?php echo html_escape($plans_hero_image); ?>">
<div class="ph-glow1"></div>
<div class="ph-glow2"></div>
<div class="ph-cross" style="top:15%;left:8%">+</div>
<div class="container hero__inner">
<div class="hero__content ph-inner">
<div class="breadcrumb">
<a href="<?php echo site_url('services'); ?>">Services</a>
<span class="bc-sep">›</span>
<span class="bc-cur">Plans &amp; Pricing</span>
</div>
<span class="page-tag hero__eyebrow">Transparent Pricing — No Hidden Fees</span>
<h1 class="hero__title">Find Your Perfect Plan<span class="dot">.</span></h1>
<p class="hero__description">From digital cable TV to blazing-fast fiber internet bundles — pick the plan that
            fits your lifestyle and budget.</p>
<div class="ph-stats">
<div class="ph-stat">
<div class="ph-stat-num"><?php echo count($internet_plans) + count($cable_plan_payload); ?><span class="ph-stat-sym">+</span></div>
<div class="ph-stat-lbl">Plan Options</div>
</div>
<div class="ph-stat-div"></div>
<div class="ph-stat">
<div class="ph-stat-num"><span class="ph-stat-sym">₱</span>495</div>
<div class="ph-stat-lbl">Starting Price</div>
</div>
<div class="ph-stat-div"></div>
<div class="ph-stat">
<div class="ph-stat-num"><em><?php $speeds=array_map(function($p){return isset($p->speed_mbps)?(int)$p->speed_mbps:0;},$internet_plans); echo $speeds?max($speeds):300; ?></em></div>
<div class="ph-stat-lbl">Max Mbps</div>
</div>
<div class="ph-stat-div"></div>
<div class="ph-stat">
<div class="ph-stat-num"><em><?php echo $basic_plus_count; ?></em></div>
<div class="ph-stat-lbl">Live Channels</div>
</div>
</div>
</div>
</div>
</section>

<div class="container">
<div class="filter-bar">
<div class="filter-inner">
<div class="filter-selection">
<span class="filter-label">Choose Your Plan</span>
<div class="filter-tabs">
<button class="ftab active" data-filter="all">All Plans</button>
<div class="f-sep"></div>
<button class="ftab" data-filter="supercharged">Supercharged</button>
<button class="ftab" data-filter="turbocharged">Turbocharged</button>
<div class="f-sep"></div>
<button class="ftab tv" data-filter="cable">Cable TV Only</button>
</div>
</div>
<div class="filter-tools">
<label class="sort-label" for="plan-sort">Sort by:</label>
<select aria-label="Sort plans" class="plan-sort" id="plan-sort">
<option value="price-asc">Price (Low - High)</option>
<option value="price-desc">Price (High - Low)</option>
</select>
<label class="plan-search" for="plan-search">
<span class="sr-only">Search plans</span>
<input autocomplete="off" id="plan-search" placeholder="Search plans..." type="search"/>
<svg aria-hidden="true" viewbox="0 0 24 24">
<circle cx="11" cy="11" r="6"></circle>
<path d="m16 16 4 4"></path>
</svg>
</label>
</div>
</div>
<div class="tech-explainer">
<div class="te-item">
<div class="te-icon ti-blue">
<svg viewbox="0 0 24 24">
<circle cx="12" cy="12" r="3"></circle>
<path d="M6.3 6.3a8 8 0 0 0 0 11.4M17.7 6.3a8 8 0 0 1 0 11.4"></path>
</svg>
</div>
<div class="te-text">
<h4>I-Blaze@Home — DOCSIS Cable</h4>
<p>Delivered via cable infrastructure. Reliable and widely available in covered areas. Speeds up to 120
                Mbps.</p>
</div>
</div>
<div class="te-item">
<div class="te-icon ti-orange">
<svg viewbox="0 0 24 24">
<path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"></path>
</svg>
</div>
<div class="te-text">
<h4>FiberLink@Home — FTTH Fiber</h4>
<p>Pure fiber-optic line straight to your home. Lower latency and higher speeds — up to 300 Mbps for
                demanding households.</p>
</div>
</div>
</div>
</div>
</div>

<section class="plans-section" id="bundle-groups">
<div class="container plans-container">
<p class="plan-no-results" hidden="" id="plan-no-results" role="status">No plans match your current search and
          category.</p>



<div class="plan-group" id="group-supercharged">
<div class="pgh">
<div class="pgh-icon blue-icon">
<svg viewbox="0 0 24 24">
<path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"></path>
</svg>
</div>
<div class="pgh-text">
<h3>Supercharged <span class="pgh-pill blue-pill">Internet + Basic Plus</span></h3>
<p>High-speed internet bundled with <strong>126 Live Channels</strong> of cable TV. Available in DOCSIS
                cable and FTTH fiber variants across covered areas.</p>
</div>
</div>

<div class="plan-subgroup" id="sc-docsis">
<div class="sub-lbl">
<span class="sub-badge docsis">I-Blaze@Home · DOCSIS Cable</span>
<div class="sub-line"></div>
</div>
<div class="plan-grid" id="sc-docsis-grid"></div>
</div>

<div class="plan-subgroup" id="sc-ftth">
<div class="sub-lbl">
<span class="sub-badge ftth">FiberLink@Home · FTTH Fiber</span>
<div class="sub-line"></div>
</div>
<div class="plan-grid" id="sc-ftth-grid"></div>
</div>
</div>

<div class="plan-group" id="group-turbocharged">
<div class="pgh">
<div class="pgh-icon orange-icon">
<svg viewbox="0 0 24 24">
<circle cx="12" cy="12" r="3"></circle>
<path d="M6.3 6.3a8 8 0 0 0 0 11.4M17.7 6.3a8 8 0 0 1 0 11.4M3.5 3.5a13 13 0 0 0 0 17M20.5 3.5a13 13 0 0 1 0 17"></path>
</svg>
</div>
<div class="pgh-text">
<h3>Turbocharged <span class="pgh-pill orange-pill">Internet + Basic Lite</span></h3>
<p>Fast, reliable internet bundled with <strong>53 Live Channels</strong>. A great-value bundle for homes
                that want solid connectivity without extras.</p>
</div>
</div>

<div class="plan-subgroup" id="tc-docsis">
<div class="sub-lbl">
<span class="sub-badge docsis">I-Blaze@Home · DOCSIS Cable</span>
<div class="sub-line"></div>
</div>
<div class="plan-grid" id="tc-docsis-grid"></div>
</div>

<div class="plan-subgroup" id="tc-ftth">
<div class="sub-lbl">
<span class="sub-badge ftth">FiberLink@Home · FTTH Fiber</span>
<div class="sub-line"></div>
</div>
<div class="plan-grid" id="tc-ftth-grid"></div>
</div>
</div>

<div class="plan-group" id="group-cable">
<div class="pgh">
<div class="pgh-icon orange-icon">
<svg viewbox="0 0 24 24">
<rect height="15" rx="2" width="20" x="2" y="7"></rect>
<polyline points="17 2 12 7 7 2"></polyline>
</svg>
</div>
<div class="pgh-text">
<h3>Cable TV Only <span class="pgh-pill orange-pill">Basic 495, Basic Lite &amp; Basic Plus</span></h3>
<p>Standalone cable TV plans. No internet subscription required.</p>
</div>
</div>
<div class="cable-grid" id="cable-grid"></div>
</div>

<div class="plan-group" id="group-enterprise">
<div class="pgh">
<div class="pgh-icon blue-icon">
<svg aria-hidden="true" viewbox="0 0 24 24"><rect height="13" rx="2" width="18" x="3" y="7"></rect><path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2M3 12h18M10 12v2h4v-2"></path></svg>
</div>
<div class="pgh-text">
<h3>Enterprise <span class="pgh-pill blue-pill">Business Services</span></h3>
<p>Enterprise products and availability require client confirmation.</p>
</div>
</div>
<div class="enterprise-plan-grid">
<article class="plan-card cable-only enterprise-plan-card">
<div class="card-top ct-super">
<div class="ct-tech"><svg aria-hidden="true" viewbox="0 0 24 24"><rect height="13" rx="2" width="18" x="3" y="7"></rect><path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2M3 12h18M10 12v2h4v-2"></path></svg>Enterprise</div>
<div class="ct-plan-name">Enterprise</div>
<div class="ct-sub">Business Solutions</div>
</div>
<div class="card-body">
<div class="card-price"><span class="cp-na">Contact for Price</span></div>
<ul class="card-feats">
<li><svg aria-hidden="true" class="ck-blue" viewbox="0 0 24 24"><polyline points="20 6 9 17 4 12"></polyline></svg>Enterprise service catalog</li>
<li><svg aria-hidden="true" class="ck-blue" viewbox="0 0 24 24"><polyline points="20 6 9 17 4 12"></polyline></svg>Business connectivity solutions</li>
<li><svg aria-hidden="true" class="ck-blue" viewbox="0 0 24 24"><polyline points="20 6 9 17 4 12"></polyline></svg>Availability subject to confirmation</li>
</ul>
<a class="card-cta cta-blue" href="<?php echo site_url('services'); ?>#enterprise-service-catalog">Talk to Us</a>
</div>
</article>
</div>
</div>
</div>
</section>



<div class="cta-strip">
<div class="container cta-strip__inner">
<h2>Ready to Get Connected?</h2>
<p>Review the available plans, then provide your location for a serviceability review.</p>
<div class="cta-btns">
<a class="button button--primary btn-solid" href="<?php echo site_url('apply'); ?>">Get Connected</a>
<a class="button button--outline btn-ghost" href="<?php echo site_url('contact'); ?>">Contact Us</a>
</div>
</div>
</div>
</main>
<script>
    (function () {

      /* ── Plan Data ── */
      var plans = <?php echo json_encode($bundle_plan_payload, JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE); ?>;

      var cablePlans = <?php echo json_encode($cable_plan_payload, JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE); ?>;
      cablePlans = cablePlans.map(function(plan){
        if (plan.name === 'Basic Plus' || plan.badge) plan.highlight = true;
        return plan;
      });

      /* ── SVG Helpers ── */
      var SVG = {
        wifi: '<svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"/><path d="M6.3 6.3a8 8 0 0 0 0 11.4M17.7 6.3a8 8 0 0 1 0 11.4"/></svg>',
        bolt: '<svg viewBox="0 0 24 24"><path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/></svg>',
        tv: '<svg viewBox="0 0 24 24"><rect x="2" y="7" width="20" height="15" rx="2"/><polyline points="17 2 12 7 7 2"/></svg>',
        ckB: '<svg class="ck-blue" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>',
        ckO: '<svg class="ck-orange" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>',
        net: '<svg viewBox="0 0 24 24"><path d="M2 12h20M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/><circle cx="12" cy="12" r="10"/></svg>',
        tv2: '<svg viewBox="0 0 24 24"><rect x="2" y="7" width="20" height="15" rx="2"/><polyline points="17 2 12 7 7 2"/></svg>'
      };

      function fmt(n) { return n.toLocaleString('en-PH') }
      function esc(value) { return String(value || '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;').replace(/'/g, '&#39;'); }

      /* ── Build Bundle Card ── */
      function bundleCard(item, meta) {
        var hasBadge = item.badge;
        var isPopular = item.bClass === 'pop';
        var isValue = item.bClass === 'val';
        var cardExtra = hasBadge ? ' is-' + (isPopular ? 'popular' : 'value') : '';
        var ck = meta.techSVG === 'wifi' ? SVG.ckO : SVG.ckB;
        var ctaCls = meta.techSVG === 'wifi' ? (isPopular ? 'cta-orange-glow' : 'cta-orange') : 'cta-blue';
        var familyLabel = meta.cardType === 'turbo' ? 'Turbocharged' : 'Supercharged';
        var technologyClass = meta.techSVG === 'wifi' ? ' is-iblaze' : ' is-fiberlink';
        var planFeatures = item.features && item.features.length ? item.features.slice() : [item.spd + ' Mbps Internet', meta.channels + ' Live Channels', meta.tv + ' Cable Package', meta.techLabel];
        var speedFeatureIndex = planFeatures.findIndex(function (feature) { return /^\s*\d+\s*mbps\s+internet\b/i.test(String(feature || '')); });
        if (speedFeatureIndex === -1) planFeatures.unshift(item.spd + ' Mbps Internet');
        else planFeatures[speedFeatureIndex] = item.spd + ' Mbps Internet';
        var featureMarkup = planFeatures.map(function (feature) { return '<li>' + ck + ' ' + esc(feature) + '</li>'; }).join('');

        return '<div class="plan-card ' + meta.cardType + technologyClass + cardExtra + '" data-search="' + meta.searchTerms + '">'
          + (hasBadge ? '<div class="card-badge ' + item.bClass + '">' + item.badge + '</div>' : '')
          + '<div class="card-top ' + meta.topClass + '">'
          + '<div class="ct-tech">' + SVG[meta.techSVG] + ' ' + familyLabel + '</div>'
          + '<div class="ct-num"><span class="num-big">' + item.spd + '</span><span class="num-unit">Mbps</span></div>'
          + '<div class="ct-sub ct-sub-img"><img src="' + meta.subIcon + '" alt="' + meta.subLabel + '" /></div>'
          + '</div>'
          + '<div class="card-body">'
          + '<div class="card-price"><span class="cp-sym">₱</span><span class="cp-val">' + fmt(item.price) + '</span><span class="cp-mo">/mo</span></div>'
          + '<ul class="card-feats">' + featureMarkup + '</ul>'
          + '<a href="<?php echo site_url('apply'); ?>?service=bundle&family=' + meta.cardType + '&tech=' + (meta.techSVG === 'wifi' ? 'iblaze' : 'fiberlink') + '&speed=' + item.spd + '&price=' + item.price + '&tv=' + encodeURIComponent(meta.tv) + '" class="card-cta ' + ctaCls + '">Get Connected</a>'
          + '</div>'
          + '</div>';
      }

      /* ── Build Cable TV Card ── */
      function cableCard(plan) {
        var hasPrice = plan.price !== null;
        var highlight = plan.highlight;
        var cableFeatures = plan.features && plan.features.length ? plan.features : [plan.channels + ' Live Channels', plan.cableType, 'No Internet Required'];
        var cableFeatureMarkup = cableFeatures.map(function (feature) { return '<li>' + SVG.ckO + ' ' + esc(feature) + '</li>'; }).join('');
        var cardExtra = highlight ? ' is-popular' : '';
        var applyParams = '?service=tv&tvplan=' + encodeURIComponent(plan.name.toLowerCase().replace(/\s+/g, '-')) + '&tvname=' + encodeURIComponent(plan.name) + (hasPrice ? '&price=' + plan.price : '');
        var destination = hasPrice ? '<?php echo site_url('apply'); ?>' + applyParams : '<?php echo site_url('contact'); ?>';
        return '<div class="plan-card cable-only' + cardExtra + '">'
          + (highlight ? '<div class="card-badge pop">' + esc(plan.badge || 'Most Channels') + '</div>' : '')
          + '<div class="card-top ct-cable">'
          + '<div class="ct-tech">' + SVG.tv + 'Cable TV</div>'
          + '<div class="ct-plan-name">' + plan.name + '</div>'
          + '<div class="ct-sub">' + plan.channels + ' Live Channels</div>'
          + '</div>'
          + '<div class="card-body">'
          + '<div class="card-price">'
          + (hasPrice
            ? '<span class="cp-sym">₱</span><span class="cp-val">' + fmt(plan.price) + '</span><span class="cp-mo">/mo</span>'
            : '<span class="cp-na">Inquire for Price</span>')
          + '</div>'
          + '<ul class="card-feats">' + cableFeatureMarkup + '</ul>'
          + '<a href="' + destination + '" class="card-cta ' + (hasPrice ? 'cta-orange-glow' : 'cta-outline') + '">' +
          (hasPrice ? 'Get Connected' : 'Contact for Price') + '</a>'
          + '</div>'
          + '</div>';
      }

      /* ── Render ── */
      var activeFilter = 'all';
      var activeLine = 'all'; /* iblaze | fiberlink | all */
      var searchQuery = '';
      var sortOrder = 'price-asc';

      function sortByPrice(items) {
        return items.slice().sort(function (a, b) {
          if (a.price === null) return 1;
          if (b.price === null) return -1;
          return sortOrder === 'price-desc' ? b.price - a.price : a.price - b.price;
        });
      }

      function render() {
        document.getElementById('sc-docsis-grid').innerHTML = sortByPrice(plans.sc_docsis.items).map(function (i) { return bundleCard(i, plans.sc_docsis) }).join('');
        document.getElementById('sc-ftth-grid').innerHTML = sortByPrice(plans.sc_ftth.items).map(function (i) { return bundleCard(i, plans.sc_ftth) }).join('');
        document.getElementById('tc-docsis-grid').innerHTML = sortByPrice(plans.tc_docsis.items).map(function (i) { return bundleCard(i, plans.tc_docsis) }).join('');
        document.getElementById('tc-ftth-grid').innerHTML = sortByPrice(plans.tc_ftth.items).map(function (i) { return bundleCard(i, plans.tc_ftth) }).join('');
        document.getElementById('cable-grid').innerHTML = sortByPrice(cablePlans).map(cableCard).join('');
      }

      /* ── Filter ── */
      function applyFilter() {
        var groups = {
          supercharged: document.getElementById('group-supercharged'),
          turbocharged: document.getElementById('group-turbocharged'),
          cable: document.getElementById('group-cable'),
          enterprise: document.getElementById('group-enterprise')
        };

        /* line-based subgroup visibility: iblaze = docsis subgroups, fiberlink = ftth subgroups */
        var lineMap = {
          'sc-docsis': 'iblaze',
          'tc-docsis': 'iblaze',
          'sc-ftth': 'fiberlink',
          'tc-ftth': 'fiberlink'
        };

        document.querySelectorAll('.plan-card').forEach(function (card) {
          var searchableText = (card.textContent + ' ' + (card.dataset.search || '')).toLowerCase().replace(/[^a-z0-9]+/g, '');
          var normalizedQuery = searchQuery.replace(/[^a-z0-9]+/g, '');
          card.classList.toggle('search-hidden', normalizedQuery && searchableText.indexOf(normalizedQuery) === -1);
        });

        document.querySelectorAll('.plan-subgroup').forEach(function (subgroup) {
          var hasMatch = Array.prototype.some.call(subgroup.querySelectorAll('.plan-card'), function (card) {
            return !card.classList.contains('search-hidden');
          });
          var lineMatch = activeLine === 'all' || lineMap[subgroup.id] === activeLine || !lineMap[subgroup.id];
          subgroup.classList.toggle('hidden', !hasMatch || !lineMatch);
        });

        Object.keys(groups).forEach(function (k) {
          var hasMatch = Array.prototype.some.call(groups[k].querySelectorAll('.plan-card'), function (card) {
            return !card.classList.contains('search-hidden');
          });
          groups[k].classList.toggle('hidden', (activeFilter !== 'all' && activeFilter !== k) || !hasMatch);
        });

        document.getElementById('plan-no-results').hidden = Array.prototype.some.call(
          document.querySelectorAll('.plan-group'),
          function (group) { return !group.classList.contains('hidden'); }
        );
      }

      /* ── Init ── */
      document.addEventListener('DOMContentLoaded', function () {
        // Pre-apply filter from URL param (?filter=supercharged|turbocharged|cable|all &line=iblaze|fiberlink)
        (function applyURLParams() {
          var params = new URLSearchParams(window.location.search);
          var f = (params.get('filter') || '').toLowerCase();
          var l = (params.get('line') || '').toLowerCase();
          var validFilters = ['all', 'supercharged', 'turbocharged', 'cable'];
          var validLines = ['iblaze', 'fiberlink'];

          if (f && validFilters.indexOf(f) !== -1) {
            var tabs = document.querySelectorAll('.ftab');
            tabs.forEach(function (t) {
              var match = t.dataset.filter === f;
              t.classList.toggle('active', match);
              if (match) activeFilter = f;
            });
          }
          if (l && validLines.indexOf(l) !== -1) {
            activeLine = l;
          }
        })();

        render();
        applyFilter(); // apply URL-seeded filter on first paint

        // Scroll to first visible plan group if arriving from a search link (#bundle-groups)
        if (window.location.hash === '#bundle-groups') {
          window.setTimeout(function () {
            var firstGroup = document.querySelector('.plan-group:not(.hidden)');
            var target = firstGroup || document.getElementById('bundle-groups');
            if (target) {
              var headerHeight = parseInt(getComputedStyle(document.documentElement).getPropertyValue('--header-height')) || 68;
              var top = target.getBoundingClientRect().top + window.scrollY - (headerHeight + 32);
              window.scrollTo({ top: top, behavior: 'smooth' });
            }
          }, 80);
        }

        /* Filter tabs */
        var tabs = document.querySelectorAll('.ftab');
        tabs.forEach(function (tab) {
          tab.addEventListener('click', function () {
            tabs.forEach(function (t) { t.classList.remove('active') });
            this.classList.add('active');
            activeFilter = this.dataset.filter;
            applyFilter();
          });
        });

        document.getElementById('plan-search').addEventListener('input', function () {
          searchQuery = this.value.trim().toLowerCase();
          applyFilter();
        });

        document.getElementById('plan-sort').addEventListener('change', function () {
          sortOrder = this.value;
          render();
          applyFilter();
        });

      });

    })();
  </script>
