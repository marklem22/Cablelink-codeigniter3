(function () {
  'use strict';

  function setupOfficeLocator() {
    var officeCards = Array.prototype.slice.call(document.querySelectorAll('.office-card[data-lat][data-lng]'));
    var mapElement = document.getElementById('office-map');
    var mapFallback = document.querySelector('.map-fallback');
    var detailName = document.getElementById('selected-office-name');
    var detailAddress = document.getElementById('selected-office-address');
    var detailHours = document.getElementById('selected-office-hours');
    var detailPhoneRow = document.getElementById('selected-office-phone-row');
    var detailPhone = document.getElementById('selected-office-phone');
    var detailActions = document.getElementById('selected-office-actions');
    var activeCard = null;
    var map = null;
    var cardMarkers = new Map();
    var googleEmbedFrame = null;

    if (!officeCards.length) return;

    function getOfficeDetails(card) {
      return {
        name: card.dataset.office || card.querySelector('.office-name').textContent.trim(),
        address: card.dataset.address || card.querySelector('.office-addr').textContent.trim(),
        phone: card.dataset.phone || '',
        workDays: card.dataset.workDays || '',
        workHours: card.dataset.workHours || '',
        googleMap: card.dataset.googleMap || '',
        mapUrl: card.dataset.mapUrl || '',
        directionsUrl: card.dataset.directionsUrl || '',
        streetUrl: card.dataset.streetUrl || ''
      };
    }

    function safeMapUrl(value) {
      try {
        var url = new URL(String(value || '').trim(), window.location.href);
        return /^https?:$/.test(url.protocol) ? url.href : '';
      } catch (error) {
        return '';
      }
    }

    function googleEmbedUrl(value) {
      var source = String(value || '').trim();
      if (!source) return '';
      var match = source.match(/<iframe\b[\s\S]*?\bsrc\s*=\s*(["'])([\s\S]*?)\1/i);
      var candidate = (match ? match[2] : source).replace(/&amp;/g, '&');
      try {
        var url = new URL(candidate, window.location.href);
        var host = url.hostname.toLowerCase();
        var isGoogleMaps = host === 'google.com' || host === 'www.google.com' || host === 'maps.google.com';
        return url.protocol === 'https:' && isGoogleMaps && url.pathname.indexOf('/maps/') === 0 ? url.href : '';
      } catch (error) {
        return '';
      }
    }

    function updateGoogleEmbed(value) {
      var url = googleEmbedUrl(value);
      if (!url) {
        if (googleEmbedFrame) {
          googleEmbedFrame.remove();
          googleEmbedFrame = null;
        }
        return false;
      }
      if (!mapElement) return false;
      if (!googleEmbedFrame) {
        googleEmbedFrame = document.createElement('iframe');
        googleEmbedFrame.className = 'office-map-embed';
        googleEmbedFrame.title = 'Google Maps office location';
        googleEmbedFrame.loading = 'lazy';
        googleEmbedFrame.referrerPolicy = 'no-referrer-when-downgrade';
        googleEmbedFrame.setAttribute('allowfullscreen', '');
        mapElement.appendChild(googleEmbedFrame);
      }
      if (googleEmbedFrame.src !== url) googleEmbedFrame.src = url;
      if (mapFallback) mapFallback.hidden = true;
      return true;
    }

    function actionIcon(type) {
      if (type === 'directions') return '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M13 4l7 7-7 7"></path><path d="M4 11h15"></path><path d="M4 7v8"></path></svg>';
      if (type === 'map') return '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="m9 18-6 3V6l6-3 6 3 6-3v15l-6 3-6-3Z"></path><path d="M9 3v15"></path><path d="M15 6v15"></path></svg>';
      return '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3v18"></path><path d="M8 7h8"></path><path d="M9 21h6"></path><circle cx="12" cy="12" r="4"></circle></svg>';
    }

    function updateOfficeActions(details) {
      if (!detailActions) return;
      var actions = [
        { label: 'Directions', type: 'directions', url: safeMapUrl(details.directionsUrl), className: 'office-details__action--primary' },
        { label: 'View on Map', type: 'map', url: safeMapUrl(details.mapUrl), className: 'office-details__action--map' },
        { label: 'Street View', type: 'street', url: safeMapUrl(details.streetUrl), className: 'office-details__action--street' }
      ].filter(function (action) { return action.url !== ''; });

      detailActions.replaceChildren();
      detailActions.hidden = actions.length === 0;
      actions.forEach(function (action) {
        var link = document.createElement('a');
        link.className = 'office-details__action ' + action.className;
        link.href = action.url;
        link.target = '_blank';
        link.rel = 'noopener noreferrer';
        link.innerHTML = actionIcon(action.type) + '<span></span>';
        link.querySelector('span').textContent = action.label;
        detailActions.appendChild(link);
      });
    }

    function updateOfficeDetails(card) {
      var details = getOfficeDetails(card);
      var hours = [details.workDays, details.workHours].filter(Boolean).join(', ');

      if (detailName) detailName.textContent = details.name;
      if (detailAddress) detailAddress.textContent = details.address;
      if (detailHours) detailHours.textContent = hours || 'Hours not listed';

      if (detailPhoneRow) detailPhoneRow.hidden = !details.phone;
      if (detailPhone) {
        detailPhone.textContent = details.phone;
        detailPhone.href = details.phone ? 'tel:' + details.phone.replace(/[^\d+]/g, '') : 'tel:';
      }
      updateOfficeActions(details);
    }

    function setActiveCard(card) {
      if (activeCard) {
        activeCard.classList.remove('is-active');
        activeCard.setAttribute('aria-pressed', 'false');
      }

      activeCard = card;
      activeCard.classList.add('is-active');
      activeCard.setAttribute('aria-pressed', 'true');
      updateOfficeDetails(activeCard);
    }

    function focusOffice(card, shouldOpenPopup) {
      var marker;

      setActiveCard(card);
      if (updateGoogleEmbed(getOfficeDetails(card).googleMap)) return;
      marker = cardMarkers.get(card);
      if (!map || !marker) return;

      map.flyTo(marker.getLatLng(), 14, { duration: 1.25 });
      if (shouldOpenPopup) marker.openPopup();
    }

    officeCards.forEach(function (card) {
      card.addEventListener('click', function () {
        focusOffice(card, true);
      });

      card.addEventListener('keydown', function (event) {
        if (event.key === 'Enter' || event.key === ' ') {
          event.preventDefault();
          focusOffice(card, true);
        }
      });
    });

    if (mapElement && window.L) {
      var markerIcon = L.divIcon({
        className: '',
        html: '<div class="office-map-marker"></div>',
        iconSize: [18, 18],
        iconAnchor: [9, 9],
        popupAnchor: [0, -10]
      });
      var bounds = [];

      map = L.map(mapElement, { scrollWheelZoom: false });
      L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
      }).addTo(map);

      officeCards.forEach(function (card) {
        var lat = Number(card.dataset.lat);
        var lng = Number(card.dataset.lng);
        var details;
        var marker;

        if (Number.isNaN(lat) || Number.isNaN(lng)) return;

        details = getOfficeDetails(card);
        marker = L.marker([lat, lng], { icon: markerIcon }).addTo(map);
        marker.bindPopup('<strong>' + details.name + '</strong><span>' + details.address + '</span>');
        marker.on('click', function () { focusOffice(card, false); });

        cardMarkers.set(card, marker);
        bounds.push([lat, lng]);
      });

      if (bounds.length) {
        map.fitBounds(bounds, { padding: [36, 36] });
        setTimeout(function () {
          map.invalidateSize();
        }, 0);
      }

      if (mapFallback) mapFallback.hidden = true;
    } else if (mapFallback) {
      mapFallback.textContent = 'The map could not be loaded right now. Please check your internet connection and reload the page.';
    }

    function findOfficeFromHash() {
      var target = window.location.hash.slice(1);
      if (!target) return null;
      return officeCards.find(function (card) { return card.id === target; }) || null;
    }

    function selectInitialOffice() {
      var requestedCard = findOfficeFromHash();
      focusOffice(requestedCard || officeCards[0], Boolean(requestedCard));
    }

    window.addEventListener('hashchange', selectInitialOffice);
    selectInitialOffice();
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', setupOfficeLocator);
  } else {
    setupOfficeLocator();
  }
}());
