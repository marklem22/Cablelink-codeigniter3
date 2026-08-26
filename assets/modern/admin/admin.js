(function () {
  'use strict';

  var body = document.body;
  var toggles = document.querySelectorAll('[data-admin-sidebar-toggle]');
  var sidebar = document.getElementById('admin-sidebar');
  var backdrop = document.querySelector('[data-admin-sidebar-backdrop]');
  var lastFocused = null;
  var storageKey = 'cablelink-admin-sidebar-collapsed';

  function isMobile() { return window.matchMedia('(max-width: 1023px)').matches; }
  function syncToggle() {
    var expanded = isMobile() ? body.classList.contains('ma-sidebar-open') : !body.classList.contains('ma-sidebar-collapsed');
    toggles.forEach(function (toggle) { toggle.setAttribute('aria-expanded', String(expanded)); });
  }
  function setOpen(open) {
    body.classList.toggle('ma-sidebar-open', open);
    syncToggle();
    if (backdrop) backdrop.hidden = !open;
    if (open) {
      lastFocused = document.activeElement;
      var firstLink = sidebar && sidebar.querySelector('a,button');
      if (firstLink) firstLink.focus();
    } else if (lastFocused && typeof lastFocused.focus === 'function') {
      lastFocused.focus();
    }
  }
  function toggleSidebar() {
    if (isMobile()) { setOpen(!body.classList.contains('ma-sidebar-open')); return; }
    var collapsed = !body.classList.contains('ma-sidebar-collapsed');
    body.classList.toggle('ma-sidebar-collapsed', collapsed);
    try { localStorage.setItem(storageKey, collapsed ? '1' : '0'); } catch (e) {}
    syncToggle();
  }

  try { if (!isMobile() && localStorage.getItem(storageKey) === '1') body.classList.add('ma-sidebar-collapsed'); } catch (e) {}
  syncToggle();
  toggles.forEach(function (toggle) { toggle.addEventListener('click', toggleSidebar); });
  if (backdrop) backdrop.addEventListener('click', function () { setOpen(false); });
  document.addEventListener('keydown', function (event) { if (event.key === 'Escape' && body.classList.contains('ma-sidebar-open')) setOpen(false); });
  document.querySelectorAll('#admin-sidebar a').forEach(function (link) { link.addEventListener('click', function () { if (isMobile()) setOpen(false); }); });
  window.addEventListener('resize', function () { if (!isMobile()) body.classList.remove('ma-sidebar-open'); syncToggle(); });
  document.querySelectorAll('[data-confirm]').forEach(function (form) { form.addEventListener('submit', function (event) { if (!window.confirm(form.getAttribute('data-confirm'))) event.preventDefault(); }); });
}());
