<?php
$carousel_items = isset($carousel_items) && is_array($carousel_items) ? $carousel_items : array();
$promo_items = isset($promo_items) && is_array($promo_items) ? $promo_items : array();
$tvc_items = isset($tvc_items) && is_array($tvc_items) ? $tvc_items : array();

$resolve_banner_link = function ($link) {
    $link = trim((string) $link);
    if ($link === '') return '';
    if (preg_match('#^(?:https?:)?//#i', $link) || strpos($link, '#') === 0 || strpos($link, 'mailto:') === 0 || strpos($link, 'tel:') === 0) return $link;
    if (preg_match('#^(?:[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?\.)+[a-z]{2,63}(?::\d{2,5})?(?:[/?\#][^\s]*)?$#i', $link)) return 'https://' . $link;
    return site_url(ltrim($link, '/'));
};
$humanize_media_name = function ($filename) {
    $name = pathinfo((string) $filename, PATHINFO_FILENAME);
    $name = preg_replace('/[_-]+/', ' ', $name);
    return ucwords(trim($name));
};

$carousel_js = array();
foreach ($carousel_items as $item) {
    if (empty($item->img_name_bg)) continue;
    $carousel_js[] = array(
        'desktop' => base_url('assets/img/carousel/' . rawurlencode(basename($item->img_name_bg))),
        'mobile' => !empty($item->img_name_sm) ? base_url('assets/img/carousel/' . rawurlencode(basename($item->img_name_sm))) : '',
        'title' => !empty($item->title) ? $item->title : (!empty($item->name) ? $item->name : 'Cablelink banner'),
        'href' => $resolve_banner_link(isset($item->banner_link) ? $item->banner_link : ''),
        'target' => isset($item->banner_link_target) && $item->banner_link_target === '_blank' ? '_blank' : '_self',
    );
}

$promo_js = array();
foreach ($promo_items as $item) {
    if (empty($item->img_home)) continue;
    $promo_js[] = array(
        'id' => 'promo-' . (int) $item->ID,
        'image' => base_url('assets/img/promo/' . rawurlencode(basename($item->img_home))),
        'title' => !empty($item->title) ? $item->title : (!empty($item->name) ? $item->name : 'Cablelink promotion'),
        'href' => site_url('promos') . '?promo=promo-' . (int) $item->ID . '#promo-' . (int) $item->ID,
    );
}

$tvc_js = array();
foreach ($tvc_items as $item) {
    if (empty($item->Path)) continue;
    $tvc_js[] = array(
        'file' => basename($item->Path),
        'title' => $humanize_media_name($item->Path),
    );
}
?>
<main id="main-content">

<section class="hero hero--home hero--campaign" id="home">
<div class="container hero__inner">
<div class="hero__content">
<span class="welcome-tag hero__eyebrow">Welcome to Cablelink</span>
<h1 class="hero__title">High-Speed Internet and Cable TV Bundled<span class="dot">.</span></h1>
<p class="hero__description">Fast, reliable fiber and cable internet with included TV packages — with honest
            pricing, no hidden fees, and
            real human support whenever you need it.</p>
<div class="hero__actions">
<a class="button button--primary btn-solid" href="<?php echo site_url('services'); ?>">Get Started</a>
<a class="button button--outline btn-ghost" href="<?php echo site_url('plans'); ?>">View Plans</a>
</div>
</div>
</div>
</section>

<section aria-label="Featured offers" class="banner-carousel" id="bannerCarousel"<?php echo empty($carousel_js) ? ' hidden' : ''; ?>>
<div class="container">
<div class="banner-carousel__stage">
<div class="banner-track-wrap">
<div class="banner-track" id="bannerTrack"></div>
</div>
<button aria-label="Previous slide" class="banner-arrow ba-prev" id="bannerPrev">
<svg viewbox="0 0 24 24">
<polyline points="15 18 9 12 15 6"></polyline>
</svg>
</button>
<button aria-label="Next slide" class="banner-arrow ba-next" id="bannerNext">
<svg viewbox="0 0 24 24">
<polyline points="9 18 15 12 9 6"></polyline>
</svg>
</button>
</div>
<div class="banner-dots" id="bannerDots"></div>
</div>
</section>



<section class="promo-section" id="promos">
<div class="container">
<div class="section__header">
<span class="section__tag">Hot Deals</span>
<h2>Exclusive Promos &amp; Bundles</h2>
<p>Limited-time offers, seasonal discounts, and special bundles tailored to get you connected for less.</p>
</div>
<div class="fan-stage" id="fanStage"></div>
<?php if (empty($promo_js)): ?><p class="modern-content-empty">No active promotions are published right now.</p><?php endif; ?>
<div class="fan-controls"<?php echo empty($promo_js) ? ' hidden' : ''; ?>>
<button aria-label="Previous" class="fan-btn" id="fanPrev">
<svg viewbox="0 0 24 24">
<polyline points="15 18 9 12 15 6"></polyline>
</svg>
</button>
<div class="fan-dots" id="fanDots"></div>
<button aria-label="Next" class="fan-btn" id="fanNext">
<svg viewbox="0 0 24 24">
<polyline points="9 18 15 12 9 6"></polyline>
</svg>
</button>
</div>
<div class="promo-cta">
<a class="button button--primary svc-btn" href="<?php echo site_url('promos'); ?>">See All Promos</a>
</div>
</div>
</section>

<section class="tvc-section" id="tvc"<?php echo empty($tvc_js) ? ' hidden' : ''; ?>>
<div class="tvc-glow"></div>
<div class="tvc-glow-2"></div>
<div class="container tvc-inner">
<div class="section__header">
<span class="section__tag">On Air</span>
<h2>Watch Our Commercials</h2>
<p>See Cablelink in action — from high-speed internet promos to cable TV highlights, watch our latest TV
            commercials.</p>
</div>

<div class="tvc-featured" id="tvcFeatured">
<video class="tvc-featured-video" id="tvcFeaturedVideo" loop="" muted="" playsinline="" poster="" preload="metadata">
<source id="tvcFeaturedSrc" src="" type="video/mp4"/>
            Your browser does not support the video tag.
          </video>
<div class="tvc-featured-overlay" id="tvcFeaturedOverlay">
<div class="tvc-play-btn" id="tvcPlayBtn">
<svg viewbox="0 0 24 24">
<polygon points="5 3 19 12 5 21 5 3"></polygon>
</svg>
</div>
<div class="tvc-featured-meta">
<span class="tvc-featured-label">Now Playing</span>
<div class="tvc-featured-title" id="tvcFeaturedTitle">Cablelink TVC</div>
</div>
</div>
</div>
<div class="tvc-rail">

<div class="tvc-thumbs" id="tvcThumbs"></div>

<div class="tvc-nav" id="tvcNav">
<button aria-label="Previous" class="tvc-nav-btn" id="tvcPrev">
<svg viewbox="0 0 24 24">
<polyline points="15 18 9 12 15 6"></polyline>
</svg>
</button>
<div class="tvc-nav-dots" id="tvcDots"></div>
<button aria-label="Next" class="tvc-nav-btn" id="tvcNext">
<svg viewbox="0 0 24 24">
<polyline points="9 18 15 12 9 6"></polyline>
</svg>
</button>
</div>
</div>
</div>
</section>

<div class="tvc-modal" id="tvcModal">
<div class="tvc-modal-inner">
<video class="tvc-modal-video" controls="" id="tvcModalVideo"></video>
<button class="tvc-modal-close" id="tvcModalClose">✕</button>
</div>
</div>

<div class="cta-strip">
<div class="container cta-strip__inner">
<h2>Ready to Get Connected?</h2>
<p>Join thousands of happy customers across the Philippines enjoying fast, reliable Cablelink service.</p>
<div class="cta-strip-btns">
<a class="button button--primary btn-solid" href="<?php echo site_url('apply'); ?>">Get Connected</a>
<a class="button button--outline btn-ghost" href="<?php echo site_url('contact'); ?>">Contact Us</a>
</div>
</div>
</div>
</main>
<script>
    (function () {

      function escapeHtml(value) {
        return String(value == null ? '' : value).replace(/[&<>"']/g, function (ch) {
          return ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'})[ch];
        });
      }

      /* ============================================================
         1. BANNER CAROUSEL — full-width image slider above hero
         ============================================================ */
      function addSwipeNavigation(element, onPrevious, onNext) {
        if (!element) return;
        var startX = 0;
        var startY = 0;
        var minimumSwipeDistance = 40;
        var didSwipe = false;

        element.addEventListener('pointerdown', function (event) {
          if (!event.isPrimary) return;
          didSwipe = false;
          startX = event.clientX;
          startY = event.clientY;
        });
        element.addEventListener('pointerup', function (event) {
          if (!event.isPrimary) return;
          var deltaX = event.clientX - startX;
          var deltaY = event.clientY - startY;
          if (Math.abs(deltaX) < minimumSwipeDistance || Math.abs(deltaX) <= Math.abs(deltaY)) return;
          didSwipe = true;
          if (deltaX < 0) onNext();
          else onPrevious();
        });
        element.addEventListener('pointercancel', function () { didSwipe = false; });
        element.addEventListener('click', function (event) {
          if (!didSwipe) return;
          event.preventDefault();
          event.stopPropagation();
          didSwipe = false;
        }, true);
      }

      var bannerSlides = <?php echo json_encode($carousel_js, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
      var bCur = 0, bN = bannerSlides.length, bTimer;
      var bTrack = document.getElementById('bannerTrack');
      var bDotsWrap = document.getElementById('bannerDots');
      var INTERVAL = 5000;
      if (bN > 0) {
      function syncBannerHeight() {
        var activeSlide = bTrack.children[bCur];
        var activeImage = activeSlide && activeSlide.querySelector('img');

        if (!activeImage) return;

        function applyHeight() {
          bTrack.parentElement.style.height = Math.ceil(activeImage.getBoundingClientRect().height) + 'px';
        }

        if (activeImage.complete) applyHeight();
        else activeImage.addEventListener('load', applyHeight, { once: true });
      }
      bTrack.innerHTML = bannerSlides.map(function (slide, i) {
        var mobileSource = slide.mobile ? '<source media="(max-width: 767px)" srcset="' + escapeHtml(slide.mobile) + '">' : '';
        var image = '<picture>' + mobileSource + '<img src="' + escapeHtml(slide.desktop) + '" alt="' + escapeHtml(slide.title || ('Cablelink banner ' + (i + 1))) + '" loading="' + (i === 0 ? 'eager' : 'lazy') + '"></picture>';
        var content = slide.href ? '<a class="banner-slide__link" href="' + escapeHtml(slide.href) + '" target="' + escapeHtml(slide.target) + '"' + (slide.target === '_blank' ? ' rel="noopener"' : '') + ' aria-label="' + escapeHtml(slide.title || 'Open banner') + '">' + image + '</a>' : image;
        return '<div class="banner-slide">' + content + '</div>';
      }).join('');
      bDotsWrap.innerHTML = bannerSlides.map(function (_, i) {
        return '<button class="banner-dot' + (i === 0 ? ' on' : '') + '" data-i="' + i + '" aria-label="Slide ' + (i + 1) + '"></button>';
      }).join('');
      var bDotEls = bDotsWrap.querySelectorAll('.banner-dot');

      function bGo(n) {
        bCur = ((n % bN) + bN) % bN;
        bTrack.style.transform = 'translateX(-' + (bCur * 100) + '%)';
        bDotEls.forEach(function (d, i) { d.classList.toggle('on', i === bCur) });
        syncBannerHeight();
      }
      function bReset() {
        clearInterval(bTimer);
        bTimer = setInterval(function () { bGo(bCur + 1) }, INTERVAL);
      }
      document.getElementById('bannerPrev').addEventListener('click', function () { bGo(bCur - 1); bReset() });
      document.getElementById('bannerNext').addEventListener('click', function () { bGo(bCur + 1); bReset() });
      bDotEls.forEach(function (d) { d.addEventListener('click', function () { bGo(+d.dataset.i); bReset() }) });

      addSwipeNavigation(bTrack.parentElement, function () { bGo(bCur - 1); bReset() }, function () { bGo(bCur + 1); bReset() });
      var bWrap = document.getElementById('bannerCarousel');
      bWrap.addEventListener('mouseenter', function () { clearInterval(bTimer) });
      bWrap.addEventListener('mouseleave', function () { bReset() });
      window.addEventListener('resize', syncBannerHeight);
      requestAnimationFrame(syncBannerHeight);
      bReset();
      }


      /* ============================================================
         2. FAN CAROUSEL — 3D fan in promo section
         ============================================================ */
      var fanPromos = <?php echo json_encode($promo_js, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
      var cur = 0, n = fanPromos.length, timer;
      var stage = document.getElementById('fanStage');
      var dotsWrap = document.getElementById('fanDots');

      if (n > 0) {
      var cards = fanPromos.map(function (promo, i) {
        var d = document.createElement('div');
        d.className = 'fan-card';
        d.dataset.promoHref = promo.href;
        d.setAttribute('role', 'link');
        d.tabIndex = 0;
        d.setAttribute('aria-label', 'Open promo: ' + promo.title);
        var img = document.createElement('img');
        img.src = promo.image;
        img.alt = promo.title;
        d.appendChild(img);
        d.addEventListener('click', function () { window.location.assign(d.dataset.promoHref); });
        d.addEventListener('keydown', function (event) {
          if (event.key === 'Enter') window.location.assign(d.dataset.promoHref);
        });
        stage.appendChild(d);
        return d;
      });
      dotsWrap.innerHTML = fanPromos.map(function (_, i) {
        return '<button class="fan-dot' + (i === 0 ? ' on' : '') + '" data-i="' + i + '" aria-label="Slide ' + (i + 1) + '"></button>';
      }).join('');
      var dots = dotsWrap.querySelectorAll('.fan-dot');

      function mod(x) { return ((x % n) + n) % n }
      function getClass(i) {
        var d = mod(i - cur);
        if (d === 0) return 'active';
        if (d === 1) return 'next';
        if (d === n - 1) return 'prev';
        if (d === 2) return 'far-next';
        if (d === n - 2) return 'far-prev';
        return 'hidden';
      }
      function syncFanStageHeight() {
        var activeCard = cards[cur];
        var activeImage = activeCard && activeCard.querySelector('img');
        if (!activeImage || !activeImage.complete || !activeImage.naturalHeight) return;
        // offsetHeight excludes the carousel transform. Measuring the animated
        // bounding box here caused the stage to shrink while a side card was
        // still scaled down, allowing the next active card to overlap nearby UI.
        var imageHeight = activeImage.offsetHeight;
        if (imageHeight) stage.style.height = Math.ceil(imageHeight * 1.06) + 'px';
      }
      cards.forEach(function (card) {
        card.querySelector('img').addEventListener('load', syncFanStageHeight);
      });
      function render() {
        cards.forEach(function (c, i) { c.className = 'fan-card ' + getClass(i) });
        dots.forEach(function (d, i) { d.classList.toggle('on', i === cur) });
        window.requestAnimationFrame(syncFanStageHeight);
      }
      function go(idx) { cur = mod(idx); render() }
      function reset() { clearInterval(timer); timer = setInterval(function () { go(cur + 1) }, 4500) }

      document.getElementById('fanPrev').addEventListener('click', function () { go(cur - 1); reset() });
      document.getElementById('fanNext').addEventListener('click', function () { go(cur + 1); reset() });
      dots.forEach(function (d) { d.addEventListener('click', function () { go(+d.dataset.i); reset() }) });
      addSwipeNavigation(stage, function () { go(cur - 1); reset() }, function () { go(cur + 1); reset() });
      render();
      window.addEventListener('resize', syncFanStageHeight);
      reset();
      }


      /* ============================================================
         3. TVC SECTION — video gallery with featured + thumbnail grid
         ============================================================ */
      var tvcClips = <?php echo json_encode($tvc_js, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;

      var THUMBS_PER_PAGE = 4;
      var tvcActivePage = 0;
      var tvcActiveClip = 0;
      var tvcPages = Math.ceil(tvcClips.length / THUMBS_PER_PAGE);

      var tvcFeaturedVideo = document.getElementById('tvcFeaturedVideo');
      var tvcFeaturedSrc = document.getElementById('tvcFeaturedSrc');
      var tvcFeaturedTitle = document.getElementById('tvcFeaturedTitle');
      var tvcFeaturedOverlay = document.getElementById('tvcFeaturedOverlay');
      var tvcThumbsWrap = document.getElementById('tvcThumbs');
      var tvcDotsWrap = document.getElementById('tvcDots');
      var tvcModal = document.getElementById('tvcModal');
      var tvcModalVideo = document.getElementById('tvcModalVideo');
      var tvcModalClose = document.getElementById('tvcModalClose');
      var tvcNavWrap = document.getElementById('tvcNav');
      var tvcSection = document.getElementById('tvc');
      var tvcIsOnScreen = false;

      if (tvcClips.length > 0) {
      tvcFeaturedVideo.muted = true;
      tvcFeaturedVideo.loop = true;
      tvcFeaturedVideo.playsInline = true;

      var tvcBasePath = <?php echo json_encode(rtrim(base_url('assets/img/tvc/'), '/') . '/'); ?>;
      function tvcPath(file) { return tvcBasePath + encodeURIComponent(file); }

      function tvcPauseFeatured() {
        tvcFeaturedVideo.pause();
        document.getElementById('tvcFeatured').classList.remove('is-playing');
      }

      function tvcPlayFeatured() {
        if (!tvcIsOnScreen || tvcModal.classList.contains('open')) return;
        var playPromise = tvcFeaturedVideo.play();
        if (playPromise && typeof playPromise.then === 'function') {
          playPromise
            .then(function () {
              document.getElementById('tvcFeatured').classList.add('is-playing');
            })
            .catch(function () {
              document.getElementById('tvcFeatured').classList.remove('is-playing');
            });
        } else {
          document.getElementById('tvcFeatured').classList.add('is-playing');
        }
      }

      function tvcSetFeatured(idx) {
        tvcActiveClip = idx;
        var clip = tvcClips[idx];
        tvcPauseFeatured();
        tvcFeaturedSrc.src = tvcPath(clip.file);
        tvcFeaturedVideo.load();
        tvcFeaturedTitle.textContent = clip.title;
        tvcThumbsWrap.querySelectorAll('.tvc-thumb').forEach(function (t) {
          t.classList.toggle('tvc-active', +t.dataset.idx === idx);
        });
        tvcFeaturedVideo.addEventListener('loadedmetadata', tvcPlayFeatured, { once: true });
      }

      function tvcRenderPage(page) {
        tvcActivePage = page;
        var start = page * THUMBS_PER_PAGE;
        var pageClips = tvcClips.slice(start, start + THUMBS_PER_PAGE);

        tvcThumbsWrap.innerHTML = pageClips.map(function (clip, i) {
          var globalIdx = start + i;
          var isActive = globalIdx === tvcActiveClip;
          var src = tvcPath(clip.file) + '#t=1';
          return [
            '<div class="tvc-thumb' + (isActive ? ' tvc-active' : '') + '" data-idx="' + globalIdx + '" data-src="' + tvcPath(clip.file) + '">',
            '<video class="tvc-thumb-video" preload="metadata" muted playsinline>',
            '<source src="' + src + '" type="video/mp4">',
            '</video>',
            '<div class="tvc-thumb-overlay">',
            '<div class="tvc-thumb-play"><svg viewBox="0 0 24 24"><polygon points="5 3 19 12 5 21 5 3"/></svg></div>',
            '</div>',
            '<div class="tvc-thumb-bar"><div class="tvc-thumb-name">' + clip.title + '</div></div>',
            '</div>'
          ].join('');
        }).join('');

        tvcDotsWrap.querySelectorAll('.tvc-nav-dot').forEach(function (d, i) { d.classList.toggle('on', i === page) });
        tvcThumbsWrap.querySelectorAll('.tvc-thumb').forEach(function (thumb) {
          thumb.addEventListener('click', function () { tvcSetFeatured(+thumb.dataset.idx); });
        });
      }

      if (tvcPages > 1) {
        tvcDotsWrap.innerHTML = Array.from({ length: tvcPages }, function (_, i) {
          return '<button class="tvc-nav-dot' + (i === 0 ? ' on' : '') + '" data-p="' + i + '" aria-label="Page ' + (i + 1) + '"></button>';
        }).join('');
        tvcDotsWrap.querySelectorAll('.tvc-nav-dot').forEach(function (d) {
          d.addEventListener('click', function () { tvcRenderPage(+d.dataset.p) });
        });
      } else {
        tvcNavWrap.style.display = 'none';
      }

      document.getElementById('tvcPrev').addEventListener('click', function () {
        tvcRenderPage((tvcActivePage - 1 + tvcPages) % tvcPages);
      });
      document.getElementById('tvcNext').addEventListener('click', function () {
        tvcRenderPage((tvcActivePage + 1) % tvcPages);
      });

      tvcFeaturedOverlay.addEventListener('click', function () {
        tvcPauseFeatured();
        tvcModalVideo.src = tvcPath(tvcClips[tvcActiveClip].file);
        tvcModal.classList.add('open');
        tvcModalVideo.play();
      });
      tvcModalClose.addEventListener('click', function () {
        tvcModal.classList.remove('open');
        tvcModalVideo.pause(); tvcModalVideo.src = '';
        tvcPlayFeatured();
      });
      tvcModal.addEventListener('click', function (e) {
        if (e.target === tvcModal) { tvcModal.classList.remove('open'); tvcModalVideo.pause(); tvcModalVideo.src = ''; tvcPlayFeatured(); }
      });
      document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && tvcModal.classList.contains('open')) {
          tvcModal.classList.remove('open'); tvcModalVideo.pause(); tvcModalVideo.src = '';
          tvcPlayFeatured();
        }
      });

      tvcSetFeatured(0);
      tvcRenderPage(0);

      if ('IntersectionObserver' in window) {
        var tvcObserver = new IntersectionObserver(function (entries) {
          tvcIsOnScreen = entries[0].isIntersecting;
          if (tvcIsOnScreen) {
            tvcPlayFeatured();
          } else {
            tvcPauseFeatured();
          }
        }, { threshold: 0.35 });
        tvcObserver.observe(tvcSection);
      } else {
        tvcIsOnScreen = true;
        tvcPlayFeatured();
      }
      }


    })();
  </script>
