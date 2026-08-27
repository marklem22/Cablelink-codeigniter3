(function () {
  'use strict';

  var body = document.body;
  var sidebar = document.getElementById('admin-sidebar');
  var backdrop = document.querySelector('[data-admin-sidebar-backdrop]');

  function setExpanded(button, expanded) {
    if (button) button.setAttribute('aria-expanded', expanded ? 'true' : 'false');
  }

  function closeMobileSidebar() {
    body.classList.remove('ma-sidebar-mobile-open');
    if (backdrop) backdrop.hidden = true;
    setExpanded(document.querySelector('[data-admin-sidebar-toggle="mobile"]'), false);
  }

  document.querySelectorAll('[data-admin-sidebar-toggle]').forEach(function (button) {
    button.addEventListener('click', function () {
      var mode = button.getAttribute('data-admin-sidebar-toggle');
      if (mode === 'mobile') {
        var open = !body.classList.contains('ma-sidebar-mobile-open');
        body.classList.toggle('ma-sidebar-mobile-open', open);
        if (backdrop) backdrop.hidden = !open;
        setExpanded(button, open);
        return;
      }

      var collapsed = !body.classList.contains('ma-sidebar-collapsed');
      body.classList.toggle('ma-sidebar-collapsed', collapsed);
      setExpanded(button, !collapsed);
      try { localStorage.setItem('cablelinkAdminSidebarCollapsed', collapsed ? '1' : '0'); } catch (e) {}
    });
  });

  try {
    if (localStorage.getItem('cablelinkAdminSidebarCollapsed') === '1') {
      body.classList.add('ma-sidebar-collapsed');
      setExpanded(document.querySelector('[data-admin-sidebar-toggle="desktop"]'), false);
    }
  } catch (e) {}

  if (backdrop) backdrop.addEventListener('click', closeMobileSidebar);

  function getDrawer(target) {
    if (!target) return null;
    if (target.nodeType === 1) return target;
    return document.getElementById(String(target));
  }

  function openDrawer(target) {
    var drawer = getDrawer(target);
    if (!drawer) return;
    drawer.hidden = false;
    drawer.setAttribute('aria-hidden', 'false');
    drawer.classList.add('is-open');
    body.classList.add('ma-drawer-open');

    window.requestAnimationFrame(function () {
      var focusTarget = drawer.querySelector('input:not([type="hidden"]), select, textarea, button, a[href]');
      if (focusTarget) focusTarget.focus({ preventScroll: true });
    });
  }

  function closeDrawer(drawer) {
    drawer = getDrawer(drawer);
    if (!drawer) return;
    drawer.classList.remove('is-open');
    drawer.setAttribute('aria-hidden', 'true');
    drawer.hidden = true;
    if (!document.querySelector('[data-admin-drawer].is-open')) body.classList.remove('ma-drawer-open');
  }

  // Delegation keeps modal controls functional when an editor is loaded in
  // place after the initial page render.
  document.addEventListener('click', function (event) {
    var faqAnswerAddButton = event.target.closest('[data-faq-answer-add]');
    if (faqAnswerAddButton) {
      var answerEntryDrawer = document.getElementById('faq-answer-entry-editor');
      var answerEntryForm = answerEntryDrawer ? answerEntryDrawer.querySelector('[data-faq-answer-entry-form]') : null;
      if (answerEntryDrawer && answerEntryForm) {
        answerEntryForm.reset();
        var answerId = answerEntryForm.querySelector('input[name="id"]');
        var question = answerEntryForm.querySelector('[name="question"]');
        var answer = answerEntryForm.querySelector('[name="answer"]');
        var visibility = answerEntryForm.querySelector('input[name="display"]');
        var submit = answerEntryForm.querySelector('[data-faq-answer-entry-submit]');
        var heading = answerEntryDrawer.querySelector('.ma-modal-head h2');
        if (answerId) answerId.value = '0';
        if (question) question.value = '';
        if (answer) answer.value = '';
        if (visibility) visibility.checked = true;
        if (submit) submit.textContent = 'Add entry';
        if (heading) heading.textContent = 'Add entry';
        openDrawer(answerEntryDrawer);
      }
      return;
    }

    var applicationViewButton = event.target.closest('[data-application-view]');
    if (applicationViewButton) {
      var detailTemplate = document.getElementById(applicationViewButton.getAttribute('data-application-view'));
      var applicationViewer = document.getElementById('application-viewer');
      var viewerBody = applicationViewer ? applicationViewer.querySelector('[data-application-viewer-body]') : null;
      if (detailTemplate && detailTemplate.content && viewerBody) {
        viewerBody.replaceChildren(detailTemplate.content.cloneNode(true));
        openDrawer(applicationViewer);
      }
      return;
    }

    var switchButton = event.target.closest('[data-admin-drawer-switch]');
    if (switchButton) {
      var currentDrawer = switchButton.closest('[data-admin-drawer]');
      var targetDrawer = getDrawer(switchButton.getAttribute('data-admin-drawer-switch'));
      if (!targetDrawer || targetDrawer === currentDrawer) return;
      if (currentDrawer) closeDrawer(currentDrawer);
      openDrawer(targetDrawer);
      return;
    }

    var openButton = event.target.closest('[data-admin-drawer-open]');
    if (openButton) {
      openDrawer(openButton.getAttribute('data-admin-drawer-open'));
      return;
    }

    var closeButton = event.target.closest('[data-admin-drawer-close]');
    if (closeButton) closeDrawer(closeButton.closest('[data-admin-drawer]'));
  });

  document.querySelectorAll('[data-admin-drawer-open-default]').forEach(function (drawer) {
    openDrawer(drawer);
  });

  document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape') {
      var openDrawers = document.querySelectorAll('[data-admin-drawer].is-open');
      var open = openDrawers.length ? openDrawers[openDrawers.length - 1] : null;
      if (open) closeDrawer(open);
      closeMobileSidebar();
    }
  });

  document.addEventListener('submit', function (event) {
    var form = event.target.closest('form[data-confirm]');
    if (!form) return;
    var message = form.getAttribute('data-confirm') || 'Are you sure?';
    if (!window.confirm(message)) event.preventDefault();
  });

  document.addEventListener('change', function (event) {
    var control = event.target.closest('[data-admin-auto-submit]');
    if (control && control.form) control.form.submit();
  });

  // Live database filters. The full toolbar remains a standard GET form as a
  // no-JavaScript fallback, while supported browsers update its panel in place.
  var liveFilterTimer = null;
  var liveFilterRequests = typeof WeakMap === 'function' ? new WeakMap() : null;

  function isLiveFilterForm(form) {
    return form && form.matches('form.ma-toolbar') &&
      String(form.getAttribute('method') || 'get').toLowerCase() === 'get';
  }

  function liveFilterUrl(form) {
    var url = new URL(form.getAttribute('action') || window.location.href, window.location.href);
    url.search = '';
    new FormData(form).forEach(function (value, key) {
      if (String(value) !== '') url.searchParams.append(key, value);
    });
    return url;
  }

  function updateFilterPanel(form, requestedUrl) {
    var currentPanel = form.closest('.ma-panel');
    if (!currentPanel || !window.fetch || !window.DOMParser) {
      window.location.assign(requestedUrl.toString());
      return;
    }

    var toolbars = Array.prototype.slice.call(document.querySelectorAll('form.ma-toolbar'));
    var toolbarIndex = toolbars.indexOf(form);
    var activeField = document.activeElement;
    var activeName = activeField && activeField.form === form ? activeField.name : '';

    if (liveFilterRequests) {
      var previousRequest = liveFilterRequests.get(currentPanel);
      if (previousRequest) previousRequest.abort();
    }
    var controller = typeof AbortController === 'function' ? new AbortController() : null;
    if (liveFilterRequests && controller) liveFilterRequests.set(currentPanel, controller);

    currentPanel.classList.add('is-filtering');
    currentPanel.setAttribute('aria-busy', 'true');

    fetch(requestedUrl.toString(), {
      credentials: 'same-origin',
      headers: { 'X-Requested-With': 'XMLHttpRequest' },
      signal: controller ? controller.signal : undefined
    }).then(function (response) {
      if (!response.ok) throw new Error('Filter request failed');
      return response.text();
    }).then(function (html) {
      var nextDocument = new DOMParser().parseFromString(html, 'text/html');
      var nextToolbars = nextDocument.querySelectorAll('form.ma-toolbar');
      var nextForm = toolbarIndex >= 0 ? nextToolbars[toolbarIndex] : null;
      var nextPanel = nextForm ? nextForm.closest('.ma-panel') : null;
      if (!nextPanel) throw new Error('Filtered panel was not found');

      currentPanel.innerHTML = nextPanel.innerHTML;
      currentPanel.classList.remove('is-filtering');
      currentPanel.removeAttribute('aria-busy');
      window.history.replaceState({}, '', requestedUrl.toString());

      if (activeName) {
        var replacement = Array.prototype.slice.call(currentPanel.querySelectorAll('[name]')).find(function (field) {
          return field.name === activeName;
        });
        if (replacement) {
          replacement.focus({ preventScroll: true });
          if (typeof replacement.setSelectionRange === 'function') {
            var end = replacement.value.length;
            replacement.setSelectionRange(end, end);
          }
        }
      }
    }).catch(function (error) {
      if (error && error.name === 'AbortError') return;
      window.location.assign(requestedUrl.toString());
    });
  }

  function runLiveFilter(form, requestedUrl) {
    if (!isLiveFilterForm(form)) return;
    window.clearTimeout(liveFilterTimer);
    updateFilterPanel(form, requestedUrl || liveFilterUrl(form));
  }

  document.addEventListener('submit', function (event) {
    var form = event.target.closest('form.ma-toolbar');
    if (!isLiveFilterForm(form)) return;
    event.preventDefault();
    runLiveFilter(form);
  });

  document.addEventListener('change', function (event) {
    var control = event.target;
    var form = control.form;
    if (!isLiveFilterForm(form) || !control.matches('select')) return;
    runLiveFilter(form);
  });

  document.addEventListener('input', function (event) {
    var control = event.target;
    var form = control.form;
    if (!isLiveFilterForm(form) || !control.matches('input[type="search"]')) return;
    window.clearTimeout(liveFilterTimer);
    liveFilterTimer = window.setTimeout(function () { runLiveFilter(form); }, 320);
  });

  document.addEventListener('click', function (event) {
    var clearLink = event.target.closest('.ma-toolbar-actions a[href]');
    var form = clearLink ? clearLink.closest('form.ma-toolbar') : null;
    if (!isLiveFilterForm(form)) return;
    event.preventDefault();
    runLiveFilter(form, new URL(clearLink.href, window.location.href));
  });

  // Load record editors into their existing modal containers instead of
  // navigating the entire admin page to a query-string URL.
  var editorCache = new Map();
  var editorCacheLifetime = 30000;

  function editorUrl(link) {
    if (!link || !link.matches('a[href]')) return null;
    var url;
    try { url = new URL(link.href, window.location.href); } catch (error) { return null; }
    if (url.origin !== window.location.origin || url.pathname.indexOf('/admin/') === -1) return null;

    var opensEditor = false;
    url.searchParams.forEach(function (value, key) {
      if (key === 'edit' || key.indexOf('edit_') === 0 || key === 'answer' || key === 'subareas') {
        opensEditor = value !== '';
      }
    });
    return opensEditor ? url : null;
  }

  function requestEditor(url) {
    var key = url.toString();
    var cached = editorCache.get(key);
    if (cached && cached.expires > Date.now()) return cached.promise;

    var request = fetch(key, {
      credentials: 'same-origin',
      headers: { 'X-Requested-With': 'XMLHttpRequest' }
    }).then(function (response) {
      if (!response.ok) throw new Error('Editor request failed');
      return response.text();
    }).catch(function (error) {
      editorCache.delete(key);
      throw error;
    });

    editorCache.set(key, { promise: request, expires: Date.now() + editorCacheLifetime });
    return request;
  }

  function installEditor(html) {
    var nextDocument = new DOMParser().parseFromString(html, 'text/html');
    var defaultDrawerIds = Array.prototype.slice.call(nextDocument.querySelectorAll('[data-admin-drawer-open-default]')).map(function (drawer) { return drawer.id; });
    var nextDrawers = Array.prototype.slice.call(nextDocument.querySelectorAll('[data-admin-drawer]'));
    if (!defaultDrawerIds.length || !nextDrawers.length) return false;

    document.querySelectorAll('[data-admin-drawer].is-open').forEach(closeDrawer);
    nextDrawers.forEach(function (nextDrawer) {
      var importedDrawer = document.importNode(nextDrawer, true);
      var currentDrawer = importedDrawer.id ? document.getElementById(importedDrawer.id) : null;
      if (currentDrawer) currentDrawer.replaceWith(importedDrawer);
      else document.body.appendChild(importedDrawer);
      if (typeof window.CablelinkAdminSetupTabs === 'function') {
        importedDrawer.querySelectorAll('[data-admin-tabs], [data-career-tabs]').forEach(window.CablelinkAdminSetupTabs);
      }
    });

    var opened = false;
    defaultDrawerIds.forEach(function (drawerId) {
      var drawerToOpen = document.getElementById(drawerId);
      if (drawerToOpen) {
        openDrawer(drawerToOpen);
        opened = true;
      }
    });
    return opened;
  }

  function preloadEditorLink(link) {
    var url = editorUrl(link);
    if (url && window.fetch && window.DOMParser) requestEditor(url).catch(function () {});
  }

  document.addEventListener('pointerover', function (event) {
    preloadEditorLink(event.target.closest('a[href]'));
  });

  document.addEventListener('focusin', function (event) {
    preloadEditorLink(event.target.closest('a[href]'));
  });

  document.addEventListener('click', function (event) {
    var link = event.target.closest('a[href]');
    var url = editorUrl(link);
    if (!url || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
    if (!window.fetch || !window.DOMParser) return;

    event.preventDefault();
    link.classList.add('is-loading');
    link.setAttribute('aria-busy', 'true');
    requestEditor(url).then(function (html) {
      if (!installEditor(html)) window.location.assign(url.toString());
    }).catch(function () {
      window.location.assign(url.toString());
    }).finally(function () {
      link.classList.remove('is-loading');
      link.removeAttribute('aria-busy');
    });
  });

  // Lightweight reveal motion. Classes are added only when JS is running, so
  // content always remains visible if JavaScript or IntersectionObserver fails.
  var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var revealTargets = Array.prototype.slice.call(document.querySelectorAll(
    '.ma-page-header, .ma-tabs, .ma-panel, .ma-channel-card, .ma-media-row'
  ));

  if (!reduceMotion && revealTargets.length) {
    revealTargets.forEach(function (element, index) {
      element.classList.add('ma-reveal');
      element.style.setProperty('--ma-reveal-delay', Math.min(index % 6, 5) * 35 + 'ms');
    });

    if ('IntersectionObserver' in window) {
      var observer = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            entry.target.classList.add('is-visible');
            observer.unobserve(entry.target);
          }
        });
      }, { rootMargin: '0px 0px -24px 0px', threshold: 0.04 });
      revealTargets.forEach(function (element) { observer.observe(element); });
    } else {
      revealTargets.forEach(function (element) { element.classList.add('is-visible'); });
    }
  }
})();

/* Repeatable plain-text fields used by the Careers vacancy modal. */
(function () {
  'use strict';

  function appendFromTemplate(listId, templateId) {
    var list = document.getElementById(listId);
    var template = document.getElementById(templateId);
    if (!list || !template || !template.content) return;
    var fragment = template.content.cloneNode(true);
    list.appendChild(fragment);
    var fields = list.querySelectorAll('textarea, input, select');
    var latest = fields.length ? fields[fields.length - 1] : null;
    if (latest) latest.focus({ preventScroll: true });
  }

  document.addEventListener('click', function (event) {
    var add = event.target.closest('[data-repeat-add]');
    if (add) {
      event.preventDefault();
      appendFromTemplate(add.getAttribute('data-repeat-add'), add.getAttribute('data-repeat-template'));
      return;
    }

    var remove = event.target.closest('[data-repeat-remove]');
    if (remove) {
      event.preventDefault();
      var row = remove.closest('.ma-repeat-row');
      if (!row) return;
      var list = row.closest('[data-repeat-list]');
      row.remove();
      // Keep one empty row available so the section never becomes confusingly blank.
      if (list && !list.querySelector('.ma-repeat-row')) {
        var addButton = document.querySelector('[data-repeat-add="' + list.id + '"]');
        if (addButton) appendFromTemplate(list.id, addButton.getAttribute('data-repeat-template'));
      }
    }
  });
})();

/* Reusable tabs for longer admin editors, including Careers. */
(function () {
  'use strict';

  function setupTabs(root) {
    var tabs = Array.prototype.slice.call(root.querySelectorAll('[data-admin-tab], [data-career-tab]'));
    var panels = Array.prototype.slice.call(root.querySelectorAll('[data-admin-panel], [data-career-panel]'));
    if (!tabs.length || !panels.length) return;

    function tabName(tab) {
      return tab.getAttribute('data-admin-tab') || tab.getAttribute('data-career-tab');
    }

    function panelName(panel) {
      return panel.getAttribute('data-admin-panel') || panel.getAttribute('data-career-panel');
    }

    function activate(name, moveFocus) {
      var selectedTab = null;
      tabs.forEach(function (tab) {
        var active = tabName(tab) === name;
        tab.classList.toggle('is-active', active);
        tab.setAttribute('aria-selected', active ? 'true' : 'false');
        tab.tabIndex = active ? 0 : -1;
        if (active) selectedTab = tab;
      });
      panels.forEach(function (panel) {
        var active = panelName(panel) === name;
        panel.hidden = !active;
        panel.classList.toggle('is-active', active);
      });
      if (moveFocus && selectedTab) selectedTab.focus({ preventScroll: true });
    }

    tabs.forEach(function (tab, index) {
      tab.addEventListener('click', function () {
        activate(tabName(tab), false);
      });

      tab.addEventListener('keydown', function (event) {
        if (!['ArrowLeft', 'ArrowRight', 'Home', 'End'].includes(event.key)) return;
        event.preventDefault();
        var next = index;
        if (event.key === 'ArrowRight') next = (index + 1) % tabs.length;
        if (event.key === 'ArrowLeft') next = (index - 1 + tabs.length) % tabs.length;
        if (event.key === 'Home') next = 0;
        if (event.key === 'End') next = tabs.length - 1;
        activate(tabName(tabs[next]), true);
      });
    });

    // If native validation finds an invalid field on an inactive tab, reveal that tab first.
    var form = root.closest('form');
    if (form) {
      form.addEventListener('invalid', function (event) {
        var panel = event.target.closest('[data-admin-panel], [data-career-panel]');
        if (panel && panel.hidden) {
          activate(panelName(panel), false);
          window.requestAnimationFrame(function () {
            if (typeof event.target.focus === 'function') event.target.focus({ preventScroll: true });
          });
        }
      }, true);
    }

    activate(tabName(tabs.find(function (tab) { return tab.classList.contains('is-active'); }) || tabs[0]), false);
  }

  window.CablelinkAdminSetupTabs = setupTabs;
  document.querySelectorAll('[data-admin-tabs], [data-career-tabs]').forEach(setupTabs);
})();
