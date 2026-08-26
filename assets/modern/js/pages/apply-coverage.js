(function () {
  'use strict';

  var section = document.getElementById('coverage-areas');
  var mapElement = document.getElementById('coverage-map');
  var fallback = document.querySelector('.coverage-map-fallback');
  var tabs = Array.prototype.slice.call(document.querySelectorAll('.coverage-tab'));
  var panels = Array.prototype.slice.call(document.querySelectorAll('.coverage-items[data-panel]'));
  var items = Array.prototype.slice.call(document.querySelectorAll('.coverage-item'));
  var viewAll = document.querySelector('.coverage-view-all');
  var areas = Array.isArray(window.CableLinkCoverageAreas) && window.CableLinkCoverageAreas.length ? window.CableLinkCoverageAreas : [];
  var map;
  var layerSets = new Map();
  var activeItem = null;
  var activeProvider = 'iblaze';

  if (!section || !mapElement || !fallback) return;

  function keyFor(area) {
    return area.provider + '|' + area.name;
  }

  function setActiveItem(item) {
    if (activeItem) activeItem.classList.remove('is-active');
    activeItem = item || null;
    if (activeItem) activeItem.classList.add('is-active');
  }

  function visibleFor(area) {
    if (activeItem) return keyFor(area) === activeItem.dataset.provider + '|' + activeItem.dataset.area;
    return activeProvider === 'all' || area.provider === activeProvider;
  }

  function syncMap() {
    if (!map) return;
    layerSets.forEach(function (set) {
      var visible = visibleFor(set.area);
      var showLabel = Boolean(activeItem) && visible;
      if (visible) {
        if (!map.hasLayer(set.circle)) set.circle.addTo(map);
      } else if (map.hasLayer(set.circle)) {
        map.removeLayer(set.circle);
      }
      if (showLabel) {
        if (!map.hasLayer(set.label)) set.label.addTo(map);
      } else if (map.hasLayer(set.label)) {
        map.removeLayer(set.label);
      }
    });
  }

  function fitMap() {
    var points = [];
    layerSets.forEach(function (set) {
      if (visibleFor(set.area)) points.push([set.area.lat, set.area.lng]);
    });
    if (points.length) map.fitBounds(points, { padding: [20, 20], maxZoom: activeProvider === 'all' ? 11 : 12 });
  }

  function setProvider(provider) {
    activeProvider = provider;
    setActiveItem(null);
    tabs.forEach(function (tab) {
      var selected = provider !== 'all' && tab.dataset.tab === provider;
      tab.classList.toggle('is-active', selected);
      tab.setAttribute('aria-selected', String(selected));
    });
    panels.forEach(function (panel) {
      panel.hidden = provider !== 'all' && panel.dataset.panel !== provider;
    });
    if (map) {
      syncMap();
      fitMap();
    }
  }

  function focusArea(item) {
    var set = layerSets.get(item.dataset.provider + '|' + item.dataset.area);
    if (!set || !map) return;
    setActiveItem(item);
    syncMap();
    map.fitBounds(set.circle.getBounds(), { padding: [20, 20], maxZoom: Number(item.dataset.zoom) || 13 });
    set.circle.openPopup();
  }

  tabs.forEach(function (tab) {
    tab.addEventListener('click', function () { setProvider(tab.dataset.tab); });
  });
  if (viewAll) viewAll.addEventListener('click', function () { setProvider('all'); });

  if (!window.L) {
    fallback.textContent = 'The coverage map could not be loaded right now. Please reload the page and try again.';
    return;
  }

  map = window.L.map(mapElement, { scrollWheelZoom: false, zoomControl: true });
  window.L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '&copy; OpenStreetMap contributors'
  }).addTo(map);

  areas.forEach(function (area) {
    var isIblaze = area.provider === 'iblaze';
    var color = isIblaze ? '#F78220' : '#007AFE';
    var circle = window.L.circle([area.lat, area.lng], {
      radius: area.radius, color: color, weight: 2, opacity: .95, fillColor: color, fillOpacity: .24
    });
    var label = window.L.marker([area.lat, area.lng], {
      interactive: false,
      icon: window.L.divIcon({
        className: 'coverage-label-wrap',
        html: '<div class="coverage-label ' + area.provider + '">' + area.name + '</div>',
        iconSize: null,
        iconAnchor: [0, 0]
      })
    });
    circle.bindPopup('<strong>' + area.name + '</strong><span>' + (isIblaze ? 'I-Blaze' : 'FiberLink') + ' proposed coverage area. ' + area.notes + '</span>');
    layerSets.set(keyFor(area), { area: area, circle: circle, label: label });
  });

  items.forEach(function (item) {
    item.addEventListener('click', function () { focusArea(item); });
  });

  setProvider(activeProvider);
  fallback.style.display = 'none';
  window.setTimeout(function () { map.invalidateSize(); }, 0);
}());
