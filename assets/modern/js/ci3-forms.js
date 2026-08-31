(function () {
  'use strict';

  var endpoints = window.CableLinkEndpoints || {};

  function setStatus(element, message, state) {
    if (!element) return;
    element.hidden = false;
    element.textContent = message || '';
    element.className = 'form-status' + (state ? ' is-' + state : '');
  }

  function clearErrors(form) {
    form.querySelectorAll('[aria-invalid="true"]').forEach(function (field) {
      field.removeAttribute('aria-invalid');
    });
    form.querySelectorAll('.ci3-field-error').forEach(function (error) { error.remove(); });
  }

  function showFieldErrors(form, payload) {
    var first = null;
    Object.keys(payload || {}).forEach(function (name) {
      var message = payload[name];
      if (!message || typeof message !== 'string') return;
      var field = form.querySelector('[name="' + CSS.escape(name) + '"]');
      if (!field) return;
      field.setAttribute('aria-invalid', 'true');
      var error = document.createElement('p');
      error.className = 'field__error ci3-field-error';
      error.textContent = message;
      field.insertAdjacentElement('afterend', error);
      if (!first) first = field;
    });
    if (first) first.focus();
    return first;
  }

  function postForm(form, endpoint, status, successMessage) {
    if (!endpoint) return;
    clearErrors(form);
    setStatus(status, 'Submitting…', 'loading');
    var submit = form.querySelector('[type="submit"]');
    if (submit) submit.disabled = true;

    fetch(endpoint, {
      method: 'POST',
      body: new FormData(form),
      credentials: 'same-origin',
      headers: { 'X-Requested-With': 'XMLHttpRequest' }
    }).then(function (response) {
      return response.text().then(function (text) {
        var data;
        try { data = JSON.parse(text); }
        catch (error) { throw new Error(text || ('HTTP ' + response.status)); }
        if (!response.ok) throw new Error(data.message || ('HTTP ' + response.status));
        return data;
      });
    }).then(function (data) {
      if (data && data.ok === false && data.message) throw new Error(data.message);
      var isSuccessfulResponse = data && (data.refresh_form || data.reload_page || data.ok === true || typeof data.email_sent !== 'undefined');
      var firstError = isSuccessfulResponse ? null : showFieldErrors(form, data);
      if (firstError) {
        setStatus(status, 'Please correct the highlighted fields.', 'error');
        return;
      }
      var confirmation = (data && data.message) || successMessage || 'Submitted successfully.';
      if (data && data.reload_page) {
        setStatus(status, confirmation, 'success');
        window.setTimeout(function () { window.location.href = data.reload_page; }, 250);
        return;
      }
      if (data && data.refresh_form) {
        form.reset();
        setStatus(status, confirmation, 'success');
        return;
      }
      setStatus(status, confirmation, 'success');
    }).catch(function (error) {
      setStatus(status, error.message || 'We could not submit the form. Please try again.', 'error');
    }).finally(function () {
      if (submit) submit.disabled = false;
    });
  }

  function setupContact() {
    var form = document.getElementById('contactus-form');
    if (!form || !endpoints.contact) return;
    form.removeAttribute('action');
    form.removeAttribute('enctype');
    form.addEventListener('submit', function (event) {
      event.preventDefault();
      if (!form.reportValidity()) return;
      var status = document.getElementById('contact-form-status');
      postForm(form, endpoints.contact, status, 'Your message has been sent to Cablelink.');
    });
  }

  function setupCareers() {
    var form = document.getElementById('career-inquiry-form');
    if (!form || !endpoints.careers) return;
    form.addEventListener('submit', function (event) {
      event.preventDefault();
      if (!form.reportValidity()) return;
      var status = document.getElementById('career-form-status');
      postForm(form, endpoints.careers, status, 'Your career inquiry has been submitted.');
    });
  }

  function init() {
    setupContact();
    setupCareers();
  }

  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init);
  else init();
}());
