(function () {
  'use strict';

  function numberValue(input) {
    var value = parseFloat(input && input.value);
    return Number.isFinite(value) ? value : null;
  }

  function setup(root) {
    var editor = (root && root.matches && root.matches('[data-service-area-editor]')) ? root : (root || document).querySelector('[data-service-area-editor]');
    if (!editor || editor.dataset.mapPreviewReady === 'true') return;
    editor.dataset.mapPreviewReady = 'true';

    var mapElement = editor.querySelector('[data-service-area-map-preview]');
    var latitude = editor.querySelector('[name="latitude"]');
    var longitude = editor.querySelector('[name="longitude"]');
    var radius = editor.querySelector('[name="coverage_radius"]');
    var name = editor.querySelector('[name="name"]');
    var iblaze = editor.querySelector('[name="iblaze_available"]');
    var fiberlink = editor.querySelector('[name="fiberlink_available"]');
    var nameOutput = editor.querySelector('[data-service-area-preview-name]');
    var status = editor.querySelector('[data-service-area-map-status]');
    var iblazePill = editor.querySelector('[data-service-area-preview-iblaze]');
    var fiberlinkPill = editor.querySelector('[data-service-area-preview-fiberlink]');
    var radiusOutput = editor.querySelector('[data-service-area-radius-output]');
    if (!mapElement || !window.L) return;

    var map = window.L.map(mapElement, { scrollWheelZoom: false, zoomControl: true });
    window.L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
      attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);
    map.setView([14.48, 120.98], 11);

    var coverage;
    var label;
    function update() {
      var lat = numberValue(latitude);
      var lng = numberValue(longitude);
      var radiusValue = Math.max(1000, Math.min(20000, Math.round(numberValue(radius) || 4500)));
      var areaName = name && name.value.trim() ? name.value.trim() : 'Service area';
      var isIblaze = !iblaze || iblaze.checked;
      var isFiberlink = fiberlink && fiberlink.checked;
      var color = isIblaze ? '#f78220' : '#007afe';

      if (nameOutput) nameOutput.textContent = areaName;
      if (radiusOutput) radiusOutput.textContent = radiusValue.toLocaleString('en-PH') + ' m';
      if (iblazePill) iblazePill.hidden = !isIblaze;
      if (fiberlinkPill) fiberlinkPill.hidden = !isFiberlink;
      if (coverage) map.removeLayer(coverage);
      if (label) map.removeLayer(label);
      coverage = null;
      label = null;

      if (lat === null || lng === null || lat < -90 || lat > 90 || lng < -180 || lng > 180) {
        if (status) status.textContent = 'Enter valid latitude and longitude to preview the coverage area.';
        return;
      }

      coverage = window.L.circle([lat, lng], {
        radius: radiusValue, color: color, weight: 2, opacity: .95, fillColor: color, fillOpacity: .25
      }).addTo(map);
      label = window.L.marker([lat, lng], {
        interactive: false,
        icon: window.L.divIcon({
          className: 'ma-service-area-map-label-wrap',
          html: '<span class="ma-service-area-map-label ' + (isIblaze ? '' : 'is-fiberlink') + '">' + areaName.replace(/[&<>"]/g, function (character) { return ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' })[character]; }) + '</span>',
          iconSize: null,
          iconAnchor: [0, 0]
        })
      }).addTo(map);
      map.fitBounds(coverage.getBounds(), { padding: [24, 24], maxZoom: 13 });
      if (status) status.textContent = (isIblaze ? 'I-Blaze' : '') + (isIblaze && isFiberlink ? ' and ' : '') + (isFiberlink ? 'FiberLink' : 'No') + ' coverage preview.';
    }

    [latitude, longitude, radius, name, iblaze, fiberlink].forEach(function (input) {
      if (!input) return;
      input.addEventListener('input', update);
      input.addEventListener('change', update);
    });
    editor.addEventListener('admin:drawer-open', function () { window.setTimeout(function () { map.invalidateSize(); update(); }, 0); });
    update();
    window.setTimeout(function () { map.invalidateSize(); }, 0);
  }

  window.CablelinkAdminSetupServiceAreaMapPreview = setup;
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', function () { setup(document); });
  else setup(document);
}());
