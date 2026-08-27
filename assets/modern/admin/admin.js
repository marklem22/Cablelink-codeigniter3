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

  document.querySelectorAll('[data-admin-drawer-open]').forEach(function (button) {
    button.addEventListener('click', function () {
      openDrawer(button.getAttribute('data-admin-drawer-open'));
    });
  });

  document.querySelectorAll('[data-admin-drawer-close]').forEach(function (button) {
    button.addEventListener('click', function () {
      closeDrawer(button.closest('[data-admin-drawer]'));
    });
  });

  document.querySelectorAll('[data-admin-drawer-open-default]').forEach(function (drawer) {
    openDrawer(drawer);
  });

  document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape') {
      var open = document.querySelector('[data-admin-drawer].is-open');
      if (open) closeDrawer(open);
      closeMobileSidebar();
    }
  });

  document.querySelectorAll('form[data-confirm]').forEach(function (form) {
    form.addEventListener('submit', function (event) {
      var message = form.getAttribute('data-confirm') || 'Are you sure?';
      if (!window.confirm(message)) event.preventDefault();
    });
  });

  document.querySelectorAll('[data-admin-auto-submit]').forEach(function (control) {
    control.addEventListener('change', function () {
      if (control.form) control.form.submit();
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

/* Careers vacancy editor tabs. */
(function () {
  'use strict';

  function setupTabs(root) {
    var tabs = Array.prototype.slice.call(root.querySelectorAll('[data-career-tab]'));
    var panels = Array.prototype.slice.call(root.querySelectorAll('[data-career-panel]'));
    if (!tabs.length || !panels.length) return;

    function activate(name, moveFocus) {
      var selectedTab = null;
      tabs.forEach(function (tab) {
        var active = tab.getAttribute('data-career-tab') === name;
        tab.classList.toggle('is-active', active);
        tab.setAttribute('aria-selected', active ? 'true' : 'false');
        tab.tabIndex = active ? 0 : -1;
        if (active) selectedTab = tab;
      });
      panels.forEach(function (panel) {
        var active = panel.getAttribute('data-career-panel') === name;
        panel.hidden = !active;
        panel.classList.toggle('is-active', active);
      });
      if (moveFocus && selectedTab) selectedTab.focus({ preventScroll: true });
    }

    tabs.forEach(function (tab, index) {
      tab.addEventListener('click', function () {
        activate(tab.getAttribute('data-career-tab'), false);
      });

      tab.addEventListener('keydown', function (event) {
        if (!['ArrowLeft', 'ArrowRight', 'Home', 'End'].includes(event.key)) return;
        event.preventDefault();
        var next = index;
        if (event.key === 'ArrowRight') next = (index + 1) % tabs.length;
        if (event.key === 'ArrowLeft') next = (index - 1 + tabs.length) % tabs.length;
        if (event.key === 'Home') next = 0;
        if (event.key === 'End') next = tabs.length - 1;
        activate(tabs[next].getAttribute('data-career-tab'), true);
      });
    });

    // If native validation finds an invalid field on an inactive tab, reveal that tab first.
    var form = root.closest('form');
    if (form) {
      form.addEventListener('invalid', function (event) {
        var panel = event.target.closest('[data-career-panel]');
        if (panel && panel.hidden) {
          activate(panel.getAttribute('data-career-panel'), false);
          window.requestAnimationFrame(function () {
            if (typeof event.target.focus === 'function') event.target.focus({ preventScroll: true });
          });
        }
      }, true);
    }

    activate((tabs.find(function (tab) { return tab.classList.contains('is-active'); }) || tabs[0]).getAttribute('data-career-tab'), false);
  }

  document.querySelectorAll('[data-career-tabs]').forEach(setupTabs);
})();
