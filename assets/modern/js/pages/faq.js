(function () {
  'use strict';

  var audienceTabs = Array.prototype.slice.call(document.querySelectorAll('[data-faq-audience]'));
  var audiencePanels = Array.prototype.slice.call(document.querySelectorAll('.faq-audience-panel'));
  var accordions = Array.prototype.slice.call(document.querySelectorAll('.faq-accordion'));
  var searchForm = document.querySelector('[data-faq-search-form]');
  var searchInput = document.getElementById('faq-search-input');
  var searchResults = document.getElementById('faq-search-results');
  var searchStatus = document.querySelector('[data-faq-search-status]');
  var searchClear = document.querySelector('[data-faq-search-clear]');
  var lastMatches = [];

  document.querySelectorAll('.faq-accordion__answer').forEach(function (answer) {
    answer.innerHTML = answer.innerHTML.replace(/\(\(02\) 8988-5465\)/g, '(02) 8988-5465');
  });

  function normalize(value) {
    return String(value || '').toLowerCase().replace(/[^a-z0-9]+/g, ' ').trim();
  }

  function activateAudience(key) {
    audienceTabs.forEach(function (tab) {
      var active = tab.dataset.faqAudience === key;
      tab.classList.toggle('is-active', active);
      tab.setAttribute('aria-selected', String(active));
    });
    audiencePanels.forEach(function (panel) {
      panel.hidden = panel.id !== key + '-faqs';
    });
  }

  function activateCategory(panel, key) {
    panel.querySelectorAll('[data-faq-category]').forEach(function (tab) {
      var active = tab.dataset.faqCategory === key;
      tab.classList.toggle('is-active', active);
      tab.setAttribute('aria-selected', String(active));
    });
    panel.querySelectorAll('.faq-category-panel').forEach(function (categoryPanel) {
      categoryPanel.hidden = categoryPanel.id !== key;
    });
  }

  function setAccordionOpen(item, open) {
    if (!item) return;
    var button = item.querySelector('.faq-accordion__trigger');
    var answer = button ? document.getElementById(button.getAttribute('aria-controls')) : null;
    if (!button || !answer) return;
    button.setAttribute('aria-expanded', String(open));
    item.classList.toggle('is-open', open);
    answer.hidden = !open;
  }

  function revealAccordion(item, scroll) {
    var audiencePanel;
    var categoryPanel;
    if (!item) return;
    audiencePanel = item.closest('.faq-audience-panel');
    categoryPanel = item.closest('.faq-category-panel');
    activateAudience(audiencePanel.id.replace('-faqs', ''));
    activateCategory(audiencePanel, categoryPanel.id);
    setAccordionOpen(item, true);
    item.classList.remove('is-targeted');
    void item.offsetWidth;
    item.classList.add('is-targeted');
    if (scroll !== false) {
      window.requestAnimationFrame(function () {
        window.requestAnimationFrame(function () {
          item.scrollIntoView({ behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth', block: 'start' });
          item.querySelector('.faq-accordion__trigger').focus({ preventScroll: true });
        });
      });
    }
  }

  audienceTabs.forEach(function (tab) {
    tab.addEventListener('click', function () { activateAudience(tab.dataset.faqAudience); });
  });

  audiencePanels.forEach(function (panel) {
    panel.querySelectorAll('[data-faq-category]').forEach(function (tab) {
      tab.addEventListener('click', function () { activateCategory(panel, tab.dataset.faqCategory); });
    });
  });

  document.querySelectorAll('.faq-accordion__trigger').forEach(function (button) {
    button.addEventListener('click', function () {
      setAccordionOpen(button.closest('.faq-accordion'), button.getAttribute('aria-expanded') !== 'true');
    });
  });

  function scrollToPanel(panel) {
    window.requestAnimationFrame(function () {
      window.requestAnimationFrame(function () { panel.scrollIntoView({ block: 'start' }); });
    });
  }

  function applyHashTarget() {
    var hash = window.location.hash.slice(1);
    var target = hash ? document.getElementById(hash) : null;
    var audiencePanel;
    if (!target) return;
    if (target.classList.contains('faq-accordion')) {
      revealAccordion(target, true);
    } else if (target.classList.contains('faq-accordion__panel')) {
      revealAccordion(target.closest('.faq-accordion'), true);
    } else if (target.classList.contains('faq-category-panel')) {
      audiencePanel = target.closest('.faq-audience-panel');
      activateAudience(audiencePanel.id.replace('-faqs', ''));
      activateCategory(audiencePanel, target.id);
      scrollToPanel(target);
    } else if (target.classList.contains('faq-audience-panel')) {
      activateAudience(target.id.replace('-faqs', ''));
      scrollToPanel(target);
    } else if (target.closest('.faq-audience-panel')) {
      audiencePanel = target.closest('.faq-audience-panel');
      activateAudience(audiencePanel.id.replace('-faqs', ''));
      if (target.closest('.faq-category-panel')) activateCategory(audiencePanel, target.closest('.faq-category-panel').id);
    }
  }

  function closeSearchResults() {
    if (searchResults) searchResults.hidden = true;
  }

  function renderSearch(query) {
    var normalizedQuery = normalize(query);
    var terms = normalizedQuery.split(/\s+/).filter(Boolean);
    lastMatches = [];
    searchResults.textContent = '';
    searchClear.hidden = !normalizedQuery;

    if (!terms.length) {
      searchStatus.textContent = '';
      closeSearchResults();
      return;
    }

    lastMatches = accordions.reduce(function (matches, item) {
      var haystack = normalize(item.dataset.faqSearch);
      var question = normalize(item.querySelector('.faq-accordion__trigger').textContent);
      if (!terms.every(function (term) { return haystack.indexOf(term) !== -1; })) return matches;
      matches.push({
        item: item,
        score: terms.reduce(function (score, term) { return score + (question.indexOf(term) !== -1 ? 3 : 1); }, 0) + (question.indexOf(normalizedQuery) !== -1 ? 4 : 0)
      });
      return matches;
    }, []).sort(function (a, b) { return b.score - a.score; });

    searchStatus.textContent = lastMatches.length
      ? lastMatches.length + (lastMatches.length === 1 ? ' matching question' : ' matching questions')
      : 'No questions match “' + query.trim() + '”. Try a broader keyword.';

    lastMatches.slice(0, 10).forEach(function (match) {
      var item = match.item;
      var option = document.createElement('button');
      var title = document.createElement('strong');
      var meta = document.createElement('small');
      option.className = 'faq-search-result';
      option.type = 'button';
      option.setAttribute('role', 'option');
      title.textContent = item.querySelector('.faq-accordion__trigger span').textContent;
      meta.textContent = item.dataset.faqAudienceLabel + ' · ' + item.dataset.faqCategoryLabel + ' · ' + item.dataset.faqTopicLabel;
      option.appendChild(title);
      option.appendChild(meta);
      option.addEventListener('click', function () {
        window.history.pushState(null, '', '#' + item.id);
        closeSearchResults();
        searchStatus.textContent = 'Showing: ' + title.textContent;
        revealAccordion(item, true);
      });
      searchResults.appendChild(option);
    });
    searchResults.hidden = lastMatches.length === 0;
  }

  if (searchForm && searchInput && searchResults && searchStatus && searchClear) {
    searchInput.addEventListener('input', function () { renderSearch(searchInput.value); });
    searchInput.addEventListener('focus', function () {
      if (lastMatches.length && searchInput.value.trim()) searchResults.hidden = false;
    });
    searchClear.addEventListener('click', function () {
      searchInput.value = '';
      renderSearch('');
      searchInput.focus();
    });
    searchForm.addEventListener('submit', function (event) {
      event.preventDefault();
      renderSearch(searchInput.value);
      if (lastMatches.length) {
        window.history.pushState(null, '', '#' + lastMatches[0].item.id);
        closeSearchResults();
        revealAccordion(lastMatches[0].item, true);
      }
    });
    document.addEventListener('click', function (event) {
      if (!searchForm.contains(event.target)) closeSearchResults();
    });
    searchForm.addEventListener('keydown', function (event) {
      if (event.key === 'Escape') closeSearchResults();
    });
  }

  applyHashTarget();
  window.addEventListener('hashchange', applyHashTarget);
}());
