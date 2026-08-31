<?php
$troubleshooting_groups = isset($troubleshooting_groups) && is_array($troubleshooting_groups) ? $troubleshooting_groups : array('CABLE TV'=>array(),'INTERNET'=>array(),'OTHER'=>array());
$sections = array(
    'CABLE TV' => array('id'=>'cable-tv','tag'=>'Cable TV','title'=>'Cable TV Troubleshooting','copy'=>'Review the published Cable TV troubleshooting guides.'),
    'INTERNET' => array('id'=>'internet','tag'=>'Internet','title'=>'Internet Troubleshooting','copy'=>'Review the published Internet troubleshooting guides.'),
);
?>
<main id="main-content">
<section aria-labelledby="troubleshooting-title" class="hero hero--compact troubleshooting-hero"><div class="container hero__inner"><div class="hero__content">
<nav aria-label="Breadcrumb" class="breadcrumb"><a href="<?php echo site_url('faq'); ?>">Support</a><span aria-hidden="true" class="bc-sep">›</span><span aria-current="page" class="bc-cur">Basic Troubleshooting</span></nav>
<span class="section__tag hero__eyebrow">Subscriber Support</span><h1 class="hero__title" id="troubleshooting-title">Basic Troubleshooting<span class="dot">.</span></h1><p class="hero__description">Published guide images, PDFs, and video links are loaded from Cablelink's troubleshooting database.</p>
</div></div></section>
<?php foreach ($sections as $category => $meta): $items = isset($troubleshooting_groups[$category]) ? $troubleshooting_groups[$category] : array(); ?>
<section aria-labelledby="<?php echo $meta['id']; ?>-title" class="section troubleshooting-section<?php echo $category==='INTERNET'?' troubleshooting-section--internet':''; ?>" id="<?php echo $meta['id']; ?>"><div class="container">
<header class="section__header troubleshooting-section__header"><span class="section__tag"><?php echo html_escape($meta['tag']); ?></span><h2 id="<?php echo $meta['id']; ?>-title"><?php echo html_escape($meta['title']); ?></h2><p><?php echo html_escape($meta['copy']); ?></p></header>
<?php if ($items): ?>
<div class="troubleshooting-guides troubleshooting-guides--<?php echo $category==='INTERNET'?'internet':'cable'; ?>">
<?php foreach ($items as $item): ?>
<?php $img = trim((string)$item->Troubleshoot_img); $pdf=trim((string)$item->PDF); $youtube=trim((string)$item->Youtube); ?>
<figure class="troubleshooting-guide-card">
<?php if ($pdf !== ''): ?><div class="troubleshooting-download"><a class="btn btn-primary" download href="<?php echo base_url('assets/pdf/'.rawurlencode($pdf)); ?>">Download PDF <span aria-hidden="true">↓</span></a></div><?php endif; ?>
<?php if ($img !== ''): ?><button aria-label="View <?php echo html_escape($meta['tag']); ?> troubleshooting guide full screen" class="troubleshooting-guide-image-button" data-troubleshooting-image data-image-src="<?php echo html_escape(base_url('assets/pdf/'.rawurlencode($img))); ?>" data-image-alt="<?php echo html_escape($meta['title']); ?>" type="button"><img alt="<?php echo html_escape($meta['title']); ?>" loading="lazy" src="<?php echo base_url('assets/pdf/'.rawurlencode($img)); ?>"></button><?php endif; ?>
<figcaption><?php echo html_escape($meta['title']); ?><?php if ($youtube !== ''): ?> · <a href="<?php echo html_escape($youtube); ?>" target="_blank" rel="noopener">Watch video</a><?php endif; ?></figcaption>
</figure>
<?php endforeach; ?>
</div>
<?php else: ?><p class="modern-content-empty">No published <?php echo html_escape(strtolower($meta['tag'])); ?> troubleshooting records are available.</p><?php endif; ?>
</div></section>
<?php endforeach; ?>
</main>
<div aria-hidden="true" aria-label="Troubleshooting guide preview" class="troubleshooting-image-modal" data-troubleshooting-modal role="dialog">
  <button aria-label="Close full-screen image" class="troubleshooting-image-modal__close" data-troubleshooting-modal-close type="button">&times;</button>
  <img alt="" class="troubleshooting-image-modal__image" data-troubleshooting-modal-image>
</div>
<script>
(function(){
  var modal=document.querySelector('[data-troubleshooting-modal]');
  var modalImage=document.querySelector('[data-troubleshooting-modal-image]');
  var lastTrigger=null;
  function closeModal(){
    if (!modal) return;
    modal.classList.remove('is-open');
    modal.setAttribute('aria-hidden','true');
    if (modalImage) modalImage.removeAttribute('src');
    if (lastTrigger) lastTrigger.focus();
  }
  [].slice.call(document.querySelectorAll('[data-troubleshooting-image]')).forEach(function(trigger){
    trigger.addEventListener('click',function(){
      if (!modal || !modalImage) return;
      lastTrigger=trigger;
      modalImage.src=trigger.getAttribute('data-image-src') || '';
      modalImage.alt=trigger.getAttribute('data-image-alt') || 'Troubleshooting guide';
      modal.classList.add('is-open');
      modal.setAttribute('aria-hidden','false');
      var closeButton=modal.querySelector('[data-troubleshooting-modal-close]');
      if (closeButton) closeButton.focus();
    });
  });
  if (modal) {
    modal.addEventListener('click',function(event){ if (event.target === modal) closeModal(); });
    var closeButton=modal.querySelector('[data-troubleshooting-modal-close]');
    if (closeButton) closeButton.addEventListener('click',closeModal);
    document.addEventListener('keydown',function(event){ if (event.key === 'Escape' && modal.classList.contains('is-open')) closeModal(); });
  }
})();
</script>
