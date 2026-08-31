(function () {
  'use strict';

  function parseCoordinate(input, min, max) {
    var value = String(input && input.value || '').trim();
    if (value === '') return null;
    var coordinate = Number(value);
    return Number.isFinite(coordinate) && coordinate >= min && coordinate <= max ? coordinate : null;
  }

  function setupOfficeMapPreview(root) {
    var editor = root && root.matches && root.matches('[data-office-coordinate-editor]') ? root : null;
    if (!editor && root && root.querySelector) editor = root.querySelector('[data-office-coordinate-editor]');
    if (!editor) editor = document.querySelector('[data-office-coordinate-editor]');
    if (!editor) return;
    if (editor.getAttribute('data-office-map-ready') === 'true') return;
    editor.setAttribute('data-office-map-ready', 'true');

    var mapElement = editor.querySelector('[data-office-map-preview]');
    var latitudeInput = editor.querySelector('[name="latitude"]');
    var longitudeInput = editor.querySelector('[name="longitude"]');
    var googleMapInput = editor.querySelector('[data-office-google-map]');
    var nameInput = editor.querySelector('[name="name"]');
    var addressInput = editor.querySelector('[name="address"]');
    var phoneInput = editor.querySelector('[name="Phone"]');
    var workDayFromInput = editor.querySelector('[name="work_day_from"]');
    var workDayToInput = editor.querySelector('[name="work_day_to"]');
    var workHourFromInput = editor.querySelector('[name="work_hour_from"]');
    var workHourToInput = editor.querySelector('[name="work_hour_to"]');
    var nameOutput = editor.querySelector('[data-office-preview-name]');
    var addressOutput = editor.querySelector('[data-office-preview-address]');
    var phoneOutput = editor.querySelector('[data-office-preview-phone]');
    var hoursOutput = editor.querySelector('[data-office-preview-hours]');
    var statusOutput = editor.querySelector('[data-office-map-status]');
    if (!mapElement) return;

    var fallback = [14.5995, 120.9842];
    var initialLatitude = parseCoordinate(latitudeInput, -90, 90);
    var initialLongitude = parseCoordinate(longitudeInput, -180, 180);
    var map = null;
    if (window.L) {
      map = window.L.map(mapElement, { scrollWheelZoom: false, zoomControl: true })
        .setView(initialLatitude !== null && initialLongitude !== null ? [initialLatitude, initialLongitude] : fallback, initialLatitude !== null && initialLongitude !== null ? 16 : 11);
      window.L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap contributors'
      }).addTo(map);
    }
    var marker = null;
    var embedFrame = null;

    function googleEmbedUrl(value) {
      var source = String(value || '').trim();
      if (!source) return '';
      var match = source.match(/<iframe\b[\s\S]*?\bsrc\s*=\s*(["'])([\s\S]*?)\1/i);
      var candidate = match ? match[2] : source;
      candidate = candidate.replace(/&amp;/g, '&');
      try {
        var url = new URL(candidate, window.location.href);
        var host = url.hostname.toLowerCase();
        var isGoogleMaps = host === 'google.com' || host === 'www.google.com' || host === 'maps.google.com';
        return url.protocol === 'https:' && isGoogleMaps && url.pathname.indexOf('/maps/') === 0 ? url.href : '';
      } catch (error) {
        return '';
      }
    }

    function refreshGoogleEmbed() {
      var url = googleEmbedUrl(googleMapInput && googleMapInput.value);
      if (!url) {
        if (embedFrame) {
          embedFrame.remove();
          embedFrame = null;
        }
        return false;
      }
      if (!embedFrame) {
        embedFrame = document.createElement('iframe');
        embedFrame.className = 'ma-office-map-preview-embed';
        embedFrame.title = 'Google Maps office location preview';
        embedFrame.loading = 'lazy';
        embedFrame.referrerPolicy = 'no-referrer-when-downgrade';
        embedFrame.setAttribute('allowfullscreen', '');
        mapElement.appendChild(embedFrame);
      }
      if (embedFrame.src !== url) embedFrame.src = url;
      if (statusOutput) statusOutput.textContent = 'Google Maps embed preview.';
      return true;
    }

    function selectedValue(input) {
      return input ? String(input.value || '').trim() : '';
    }

    function rangeLabel(from, to, special) {
      if (from === special) return special;
      if (!from && !to) return '';
      if (from && to) return from === to ? from : from + ' - ' + to;
      return from || to;
    }

    function limitEndOptions(fromInput, toInput, order, allowSameValue) {
      if (!fromInput || !toInput) return;
      var fromValue = selectedValue(fromInput);
      Array.prototype.forEach.call(toInput.options, function (option) {
        if (!option.value) return;
        var invalid = fromValue && order[option.value] !== undefined && order[fromValue] !== undefined
          && (allowSameValue ? order[option.value] < order[fromValue] : order[option.value] <= order[fromValue]);
        option.disabled = invalid;
        option.hidden = invalid;
      });
      var selectedTo = selectedValue(toInput);
      if (selectedTo && toInput.options[toInput.selectedIndex].disabled) toInput.value = '';
    }

    function updateScheduleChoices() {
      limitEndOptions(workDayFromInput, workDayToInput, {
        Monday: 1, Tuesday: 2, Wednesday: 3, Thursday: 4,
        Friday: 5, Saturday: 6, Sunday: 7
      }, true);
      limitEndOptions(workHourFromInput, workHourToInput, {
        '1:00 AM': 1, '2:00 AM': 2, '3:00 AM': 3, '4:00 AM': 4, '5:00 AM': 5,
        '6:00 AM': 6, '7:00 AM': 7, '8:00 AM': 8, '9:00 AM': 9, '10:00 AM': 10,
        '11:00 AM': 11, '12:00 PM': 12, '1:00 PM': 13, '2:00 PM': 14, '3:00 PM': 15,
        '4:00 PM': 16, '5:00 PM': 17, '6:00 PM': 18, '7:00 PM': 19, '8:00 PM': 20,
        '9:00 PM': 21
      }, false);
    }

    function refreshSummary() {
      if (nameOutput) nameOutput.textContent = String(nameInput && nameInput.value || '').trim() || 'Office location';
      if (addressOutput) addressOutput.textContent = String(addressInput && addressInput.value || '').trim() || 'Enter an office address';
      if (phoneOutput) phoneOutput.textContent = String(phoneInput && phoneInput.value || '').trim() || 'Enter a phone number';
      if (hoursOutput) {
        var workDays = rangeLabel(selectedValue(workDayFromInput), selectedValue(workDayToInput), '');
        var workHours = rangeLabel(selectedValue(workHourFromInput), selectedValue(workHourToInput), '');
        hoursOutput.textContent = [workDays, workHours].filter(Boolean).join(', ') || 'Set working days and hours';
      }
    }

    function refreshMap() {
      var latitude = parseCoordinate(latitudeInput, -90, 90);
      var longitude = parseCoordinate(longitudeInput, -180, 180);
      refreshSummary();
      if (refreshGoogleEmbed()) return;
      if (!map) {
        if (statusOutput) statusOutput.textContent = 'Add a Google Maps embed or enable the coordinate map preview.';
        return;
      }
      if (latitude === null || longitude === null) {
        if (marker) {
          map.removeLayer(marker);
          marker = null;
        }
        map.setView(fallback, 11);
        if (statusOutput) statusOutput.textContent = 'Enter valid latitude and longitude to preview the office location.';
        return;
      }
      var location = [latitude, longitude];
      if (!marker) marker = window.L.marker(location).addTo(map);
      else marker.setLatLng(location);
      map.setView(location, 16);
      if (statusOutput) statusOutput.textContent = 'Live preview: ' + latitude.toFixed(7) + ', ' + longitude.toFixed(7);
    }

    if (latitudeInput) latitudeInput.addEventListener('input', refreshMap);
    if (longitudeInput) longitudeInput.addEventListener('input', refreshMap);
    if (googleMapInput) googleMapInput.addEventListener('input', refreshMap);
    if (nameInput) nameInput.addEventListener('input', refreshSummary);
    if (addressInput) addressInput.addEventListener('input', refreshSummary);
    if (phoneInput) phoneInput.addEventListener('input', refreshSummary);
    [workDayFromInput, workDayToInput, workHourFromInput, workHourToInput].forEach(function (input) {
      if (input) input.addEventListener('change', function () {
        updateScheduleChoices();
        refreshSummary();
      });
    });
    editor.addEventListener('admin:drawer-open', function () {
      window.setTimeout(function () { if (map) map.invalidateSize(); }, 0);
    });
    updateScheduleChoices();
    refreshMap();
    window.setTimeout(function () { if (map) map.invalidateSize(); }, 0);
  }

  window.CablelinkAdminSetupOfficeMapPreview = setupOfficeMapPreview;
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', setupOfficeMapPreview);
  else setupOfficeMapPreview();
}());
