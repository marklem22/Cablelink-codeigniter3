<?php
$channel_lineups = isset($channel_lineups) && is_array($channel_lineups) ? $channel_lineups : array();
$tier_meta = array(
    'basic' => array('intro' => 'Essentials Lineup'),
    'plus' => array('intro' => 'Basic Cable Lineup'),
    'premium' => array('intro' => 'The Full Lineup'),
);
?>
<main id="main-content">
<section class="hero hero--channels"><div class="container hero__inner"><div class="hero__content">
<nav aria-label="Breadcrumb" class="breadcrumb"><a href="<?php echo site_url('services'); ?>">Services</a><span aria-hidden="true" class="bc-sep">›</span><span aria-current="page" class="bc-cur">Channel Lineup</span></nav>
<span class="section__tag hero__eyebrow" style="color:var(--orange)">Channel Lineup</span><h1 class="hero__title">Every channel, organized by plan<span class="dot">.</span></h1><p class="hero__description">Channel categories, numbers, names, and availability are loaded from Cablelink's existing channel database.</p>
</div></div></section>
<?php if ($channel_lineups): ?>
<div class="tier-nav"><div class="container tier-tabs">
<?php $ti=0; foreach ($channel_lineups as $key => $tier): ?><button class="tier-tab<?php echo $ti===0?' active':''; ?>" data-tier="<?php echo html_escape($key); ?>"><?php echo html_escape($tier->label); ?></button><?php $ti++; endforeach; ?>
</div></div>
<section class="channels-section" id="channels"><div class="container channels-wrapper">
<?php $ti=0; foreach ($channel_lineups as $key => $tier): ?>
<section class="tier-section<?php echo $ti===0?' active':''; ?>" data-tier-section="<?php echo html_escape($key); ?>">
<div class="tier-intro"><h2><?php echo html_escape(isset($tier_meta[$key]['intro'])?$tier_meta[$key]['intro']:$tier->label); ?></h2><span class="tier-count"><?php echo (int)$tier->channel_count; ?> channel<?php echo (int)$tier->channel_count===1?'':'s'; ?></span></div>
<div class="tier-categories">
<?php if (!empty($tier->groups)): foreach ($tier->groups as $category_name => $channels): if (!$channels) continue; $channel_total = count($channels); ?>
<div class="category-group" data-channel-category><div class="category-label-row"><div class="category-label"><?php echo html_escape(ucwords(strtolower($category_name))); ?></div></div><div class="channel-grid">
<?php foreach ($channels as $channel_index => $channel):
  $channel_name = trim(html_entity_decode(strip_tags((string)$channel->name), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
  $channel_link = isset($channel->navlink) ? trim((string)$channel->navlink) : '';
  $channel_scheme = $channel_link !== '' ? strtolower((string)parse_url($channel_link, PHP_URL_SCHEME)) : '';
  $channel_link_is_safe = filter_var($channel_link, FILTER_VALIDATE_URL) !== false && in_array($channel_scheme, array('http', 'https'), true);
?>
<div class="channel-card<?php echo $channel_index >= 10 ? ' is-hidden-by-limit' : ''; ?>"><span class="ch-num"><?php echo str_pad((string)(int)$channel->channel_no,3,'0',STR_PAD_LEFT); ?></span><p><?php if ($channel_link_is_safe): ?><a href="<?php echo html_escape($channel_link); ?>" target="_blank" rel="noopener noreferrer"><?php echo html_escape($channel_name); ?></a><?php else: ?><?php echo html_escape($channel_name); ?><?php endif; ?><?php if ((int)$channel->NA_someArea===1): ?><sup title="Not available in some areas">*</sup><?php endif; ?></p></div>
<?php endforeach; ?>
</div><?php if ($channel_total > 10): ?><button class="category-see-more" type="button" data-channel-see-more data-remaining-count="<?php echo (int)($channel_total - 10); ?>" aria-expanded="false">See <?php echo (int)($channel_total - 10); ?> more channels</button><?php endif; ?></div>
<?php endforeach; else: ?><p class="modern-content-empty">No channels are currently assigned to this plan in the database.</p><?php endif; ?>
</div></section>
<?php $ti++; endforeach; ?>
<p class="channels-note"><strong>*</strong> Availability may vary by area. Channel inclusions and pricing may change without prior notice.</p>
</div></section>
<?php else: ?><section class="section"><div class="container"><p class="modern-content-empty">No channel lineup records are currently available.</p></div></section><?php endif; ?>
</main>
<script>
(function(){
  var tabs=[].slice.call(document.querySelectorAll('.tier-tab'));
  var sections=[].slice.call(document.querySelectorAll('.tier-section'));
  tabs.forEach(function(tab){tab.addEventListener('click',function(){var key=tab.getAttribute('data-tier');tabs.forEach(function(t){t.classList.toggle('active',t===tab);});sections.forEach(function(s){s.classList.toggle('active',s.getAttribute('data-tier-section')===key);});});});
  [].slice.call(document.querySelectorAll('[data-channel-see-more]')).forEach(function(button){
    button.addEventListener('click',function(){
      var group=button.closest('[data-channel-category]');
      var expanded=button.getAttribute('aria-expanded') === 'true';
      if (!group) return;
      [].slice.call(group.querySelectorAll('.channel-card.is-hidden-by-limit')).forEach(function(card){ card.classList.remove('is-hidden-by-limit'); });
      if (expanded) {
        [].slice.call(group.querySelectorAll('.channel-card')).forEach(function(card,index){ if (index >= 10) card.classList.add('is-hidden-by-limit'); });
        button.setAttribute('aria-expanded','false');
        button.textContent='See '+button.getAttribute('data-remaining-count')+' more channels';
      } else {
        button.setAttribute('aria-expanded','true');
        button.textContent='Show fewer channels';
      }
    });
  });
})();
</script>
