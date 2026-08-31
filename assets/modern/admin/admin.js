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
    drawer.dispatchEvent(new CustomEvent('admin:drawer-open', { bubbles: true }));

    window.requestAnimationFrame(function () {
      var focusTarget = drawer.querySelector('input:not([type="hidden"]), select, textarea, button, a[href]');
      if (focusTarget) focusTarget.focus({ preventScroll: true });
    });
  }

  function closeDrawer(drawer) {
    drawer = getDrawer(drawer);
    if (!drawer) return;
    var returnDrawerId = drawer.getAttribute('data-admin-drawer-return');
    drawer.classList.remove('is-open');
    drawer.setAttribute('aria-hidden', 'true');
    drawer.hidden = true;
    var returnDrawer = returnDrawerId ? getDrawer(returnDrawerId) : null;
    if (returnDrawer && returnDrawer !== drawer) {
      openDrawer(returnDrawer);
      return;
    }
    if (!document.querySelector('[data-admin-drawer].is-open')) body.classList.remove('ma-drawer-open');
  }

  function showFaqLinkNotice(message) {
    if (typeof window.CablelinkAdminConfirm === 'function') {
      window.CablelinkAdminConfirm({
        kicker: 'FAQ link',
        title: 'Link could not be added',
        message: message,
        confirmLabel: 'Okay',
        notice: true
      });
      return;
    }
    window.alert(message);
  }

  function normaliseFaqLink(value) {
    value = String(value || '').trim();
    if (value.charAt(0) === '/' || value.charAt(0) === '#') return value;
    try {
      var url = new URL(value);
      return /^https?:$/.test(url.protocol) ? url.href : '';
    } catch (error) {
      return '';
    }
  }

  function faqAnswerLinkText(value) {
    return String(value).replace(/</g, '&lt;').replace(/>/g, '&gt;');
  }

  function faqAnswerLinkAttribute(value) {
    return String(value).replace(/&/g, '&amp;').replace(/"/g, '&quot;').replace(/</g, '&lt;');
  }

  // Delegation keeps modal controls functional when an editor is loaded in
  // place after the initial page render.
  document.addEventListener('click', function (event) {
    var faqLinkButton = event.target.closest('[data-faq-answer-link]');
    if (faqLinkButton) {
      event.preventDefault();
      var faqLinkForm = faqLinkButton.closest('form');
      var answerField = faqLinkForm ? faqLinkForm.querySelector('[data-faq-answer-content]') : null;
      var urlField = faqLinkForm ? faqLinkForm.querySelector('[data-faq-answer-link-url]') : null;
      var linkUrl = normaliseFaqLink(urlField && urlField.value);
      if (!answerField || !urlField) return;
      if (!linkUrl) {
        showFaqLinkNotice('Enter a valid internal page path such as /contact, or an http:// or https:// URL.');
        urlField.focus();
        return;
      }
      var selectionStart = typeof answerField.selectionStart === 'number' ? answerField.selectionStart : 0;
      var selectionEnd = typeof answerField.selectionEnd === 'number' ? answerField.selectionEnd : 0;
      if (selectionStart === selectionEnd) {
        showFaqLinkNotice('Select the words in the answer that should become a link first.');
        answerField.focus();
        return;
      }
      var selectedText = answerField.value.slice(selectionStart, selectionEnd);
      if (/<\/?[a-z][^>]*>/i.test(selectedText)) {
        showFaqLinkNotice('Select plain answer text only. Do not select existing HTML tags or links.');
        answerField.focus();
        return;
      }
      var external = /^https?:\/\//i.test(linkUrl);
      var anchor = '<a href="' + faqAnswerLinkAttribute(linkUrl) + '"' + (external ? ' target="_blank" rel="noopener noreferrer"' : '') + '>' + faqAnswerLinkText(selectedText) + '</a>';
      answerField.value = answerField.value.slice(0, selectionStart) + anchor + answerField.value.slice(selectionEnd);
      urlField.value = '';
      answerField.dispatchEvent(new Event('input', { bubbles: true }));
      answerField.focus();
      return;
    }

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
      var drawerId = openButton.getAttribute('data-admin-drawer-open');
      var freshUrl = openButton.getAttribute('data-admin-drawer-fresh-url');
      if (freshUrl && window.fetch && window.DOMParser) {
        var cleanUrl;
        try { cleanUrl = new URL(freshUrl, window.location.href); } catch (error) { cleanUrl = null; }
        if (cleanUrl) {
          openButton.disabled = true;
          openButton.setAttribute('aria-busy', 'true');
          requestEditor(cleanUrl).then(function (html) {
            if (!installEditor(html, drawerId)) openDrawer(drawerId);
          }).catch(function () {
            openDrawer(drawerId);
          }).finally(function () {
            openButton.disabled = false;
            openButton.removeAttribute('aria-busy');
          });
          return;
        }
      }
      openDrawer(drawerId);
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
      if (confirmation && !confirmation.hidden) {
        closeConfirmation(false);
        return;
      }
      var openDrawers = document.querySelectorAll('[data-admin-drawer].is-open');
      var open = openDrawers.length ? openDrawers[openDrawers.length - 1] : null;
      if (open) closeDrawer(open);
      closeMobileSidebar();
    }
  });

  // Shared confirmation dialog for every state-changing admin form. This
  // excludes GET filters and lets the browser finish native validation first.
  var confirmation = document.getElementById('admin-action-confirm');
  var confirmationTitle = confirmation ? confirmation.querySelector('[data-admin-confirm-title]') : null;
  var confirmationMessage = confirmation ? confirmation.querySelector('[data-admin-confirm-message]') : null;
  var confirmationKicker = confirmation ? confirmation.querySelector('[data-admin-confirm-kicker]') : null;
  var confirmationApprove = confirmation ? confirmation.querySelector('[data-admin-confirm-approve]') : null;
  var confirmationCancel = confirmation ? confirmation.querySelectorAll('[data-admin-confirm-cancel]') : [];
  var confirmationActionCancel = confirmation ? confirmation.querySelector('.ma-confirm__actions [data-admin-confirm-cancel]') : null;
  var confirmationResolve = null;
  var confirmationFocus = null;

  function cleanActionLabel(value) {
    return String(value || '').replace(/\s+/g, ' ').trim();
  }

  function confirmationOptions(options) {
    options = options || {};
    var danger = !!options.danger;
    return {
      kicker: options.kicker || (danger ? 'Please confirm' : 'Confirm action'),
      title: options.title || (danger ? 'Continue with this action?' : 'Save changes?'),
      message: cleanActionLabel(options.message || 'Your changes will be saved.'),
      confirmLabel: cleanActionLabel(options.confirmLabel || options.label || 'Save changes'),
      danger: danger,
      notice: !!options.notice
    };
  }

  function closeConfirmation(approved) {
    if (!confirmation || confirmation.hidden) return;
    confirmation.hidden = true;
    confirmation.setAttribute('aria-hidden', 'true');
    body.classList.remove('ma-confirm-open');
    var resolve = confirmationResolve;
    confirmationResolve = null;
    if (confirmationFocus && typeof confirmationFocus.focus === 'function') confirmationFocus.focus({ preventScroll: true });
    confirmationFocus = null;
    if (resolve) resolve(!!approved);
  }

  function confirmAdminAction(options) {
    if (!confirmation) return Promise.resolve(window.confirm((options && options.message) || 'Are you sure?'));
    if (confirmationResolve) closeConfirmation(false);
    var settings = confirmationOptions(options);
    confirmationFocus = document.activeElement;
    if (confirmationKicker) confirmationKicker.textContent = settings.kicker;
    if (confirmationTitle) confirmationTitle.textContent = settings.title;
    if (confirmationMessage) confirmationMessage.textContent = settings.message;
    if (confirmationApprove) {
      confirmationApprove.textContent = settings.confirmLabel;
      confirmationApprove.classList.toggle('ma-btn-danger', settings.danger);
      confirmationApprove.classList.toggle('ma-btn-primary', !settings.danger);
    }
    if (confirmationActionCancel) confirmationActionCancel.hidden = settings.notice;
    confirmation.hidden = false;
    confirmation.setAttribute('aria-hidden', 'false');
    body.classList.add('ma-confirm-open');
    window.requestAnimationFrame(function () {
      if (confirmationApprove) confirmationApprove.focus({ preventScroll: true });
    });
    return new Promise(function (resolve) { confirmationResolve = resolve; });
  }

  window.CablelinkAdminConfirm = confirmAdminAction;

  if (confirmationApprove) confirmationApprove.addEventListener('click', function () { closeConfirmation(true); });
  Array.prototype.forEach.call(confirmationCancel, function (button) {
    button.addEventListener('click', function () { closeConfirmation(false); });
  });

  var errorNotice = document.querySelector('[data-admin-error-notice]');
  if (errorNotice) {
    window.setTimeout(function () {
      confirmAdminAction({
        kicker: 'Unable to save',
        title: 'Please review the error',
        message: errorNotice.textContent,
        confirmLabel: 'Okay',
        notice: true
      });
    }, 0);
  }

  function formConfirmationOptions(form, submitter) {
    var actionLabel = cleanActionLabel(submitter && submitter.textContent) || 'Save changes';
    var explicitMessage = cleanActionLabel(form.getAttribute('data-confirm'));
    var explicitTitle = cleanActionLabel(form.getAttribute('data-confirm-title'));
    var explicitKicker = cleanActionLabel(form.getAttribute('data-confirm-kicker'));
    var action = String(form.getAttribute('action') || '').toLowerCase();
    var actionText = (actionLabel + ' ' + action + ' ' + explicitMessage).toLowerCase();
    var dangerous = /delete|remove|archive/.test(actionText);
    var visibilityChange = /hide|show|publish|restore|toggle/.test(actionText);
    return {
      kicker: explicitKicker || undefined,
      title: explicitTitle || (dangerous ? 'Confirm deletion?' : (visibilityChange ? 'Confirm status change?' : 'Save changes?')),
      message: explicitMessage || (dangerous ? 'This action cannot be undone.' : (visibilityChange ? 'This will update the public visibility of this item.' : 'Your changes will be saved.')),
      confirmLabel: actionLabel,
      danger: dangerous
    };
  }

  function officeScheduleValidationError(form) {
    if (!form || !form.querySelector('[data-office-coordinate-editor]')) return null;
    var dayOrder = { Monday: 1, Tuesday: 2, Wednesday: 3, Thursday: 4, Friday: 5, Saturday: 6, Sunday: 7 };
    var timeOrder = {
      '1:00 AM': 1, '2:00 AM': 2, '3:00 AM': 3, '4:00 AM': 4, '5:00 AM': 5,
      '6:00 AM': 6, '7:00 AM': 7, '8:00 AM': 8, '9:00 AM': 9, '10:00 AM': 10,
      '11:00 AM': 11, '12:00 PM': 12, '1:00 PM': 13, '2:00 PM': 14, '3:00 PM': 15,
      '4:00 PM': 16, '5:00 PM': 17, '6:00 PM': 18, '7:00 PM': 19, '8:00 PM': 20,
      '9:00 PM': 21
    };
    var dayFrom = form.querySelector('[name="work_day_from"]');
    var dayTo = form.querySelector('[name="work_day_to"]');
    var timeFrom = form.querySelector('[name="work_hour_from"]');
    var timeTo = form.querySelector('[name="work_hour_to"]');
    if (dayFrom && dayTo && dayFrom.value && dayTo.value && dayOrder[dayFrom.value] > dayOrder[dayTo.value]) {
      return { message: 'The To day must be the same day or after the From day.', field: dayTo };
    }
    if (timeFrom && timeTo && timeFrom.value && timeTo.value && timeOrder[timeFrom.value] >= timeOrder[timeTo.value]) {
      return { message: 'The To time must be later than the From time.', field: timeTo };
    }
    return null;
  }

  function duplicateChannelNumber(form) {
    if (!form || !form.matches('[data-channel-number-form]')) return null;
    var plan = form.querySelector('[name="category_plan_type"]');
    var number = form.querySelector('[name="channel_no"]');
    var id = form.querySelector('[name="id"]');
    if (!plan || !number || plan.value === '' || number.value === '') return null;
    var reservations;
    try { reservations = JSON.parse(form.getAttribute('data-channel-number-reservations') || '[]'); } catch (error) { return null; }
    if (!Array.isArray(reservations)) return null;
    var channelNumber = Number(number.value);
    var channelId = id ? Number(id.value || 0) : 0;
    var match = reservations.some(function (reservation) {
      return Number(reservation.Product_type) === Number(plan.value) &&
        Number(reservation.channel_no) === channelNumber &&
        Number(reservation.ID) !== channelId;
    });
    if (!match) return null;
    var selectedPlan = plan.options[plan.selectedIndex];
    return {
      number: String(Math.max(0, channelNumber)).padStart(3, '0'),
      plan: selectedPlan ? selectedPlan.textContent.trim() : 'selected plan'
    };
  }

  function duplicateChannelCategory(form) {
    if (!form || !form.matches('[data-channel-category-form]')) return null;
    var plan = form.querySelector('[name="Product_type"]');
    var name = form.querySelector('[name="name"]');
    var id = form.querySelector('[name="id"]');
    if (!plan || !name || plan.value === '' || name.value.trim() === '') return null;
    var reservations;
    try { reservations = JSON.parse(form.getAttribute('data-channel-category-reservations') || '[]'); } catch (error) { return null; }
    if (!Array.isArray(reservations)) return null;
    var categoryName = name.value.trim().toLocaleUpperCase();
    var categoryId = id ? Number(id.value || 0) : 0;
    var match = reservations.some(function (reservation) {
      return Number(reservation.Product_type) === Number(plan.value) &&
        String(reservation.name || '').trim().toLocaleUpperCase() === categoryName &&
        Number(reservation.ID) !== categoryId;
    });
    if (!match) return null;
    var selectedPlan = plan.options[plan.selectedIndex];
    return { name: categoryName, plan: selectedPlan ? selectedPlan.textContent.trim() : 'selected plan' };
  }

  document.addEventListener('submit', function (event) {
    var form = event.target && event.target.closest ? event.target.closest('form') : null;
    if (!form || String(form.getAttribute('method') || 'get').toLowerCase() !== 'post') return;
    var officeScheduleError = officeScheduleValidationError(form);
    if (officeScheduleError) {
      event.preventDefault();
      event.stopImmediatePropagation();
      confirmAdminAction({
        kicker: 'Office schedule',
        title: 'Choose a valid time range',
        message: officeScheduleError.message,
        confirmLabel: 'Okay',
        notice: true
      }).then(function () {
        if (officeScheduleError.field) officeScheduleError.field.focus({ preventScroll: true });
      });
      return;
    }
    var duplicateCategory = form.getAttribute('data-admin-confirmed') !== '1' ? duplicateChannelCategory(form) : null;
    if (duplicateCategory) {
      event.preventDefault();
      event.stopImmediatePropagation();
      confirmAdminAction({
        kicker: 'Category unavailable',
        title: 'Category already exists',
        message: duplicateCategory.name + ' already exists in the ' + duplicateCategory.plan + ' plan. Choose a different category name.',
        confirmLabel: 'Okay',
        notice: true
      });
      return;
    }
    var duplicate = form.getAttribute('data-admin-confirmed') !== '1' ? duplicateChannelNumber(form) : null;
    if (duplicate) {
      event.preventDefault();
      event.stopImmediatePropagation();
      confirmAdminAction({
        kicker: 'Channel number unavailable',
        title: 'Channel already exists',
        message: 'Channel ' + duplicate.number + ' is already assigned to the ' + duplicate.plan + ' plan. Choose a different number.',
        confirmLabel: 'Okay',
        notice: true
      });
      return;
    }
    if (event.defaultPrevented) {
      form.removeAttribute('data-admin-confirmed');
      return;
    }
    if (form.hasAttribute('data-admin-skip-confirm')) return;
    if (form.getAttribute('data-admin-confirmed') === '1') {
      form.removeAttribute('data-admin-confirmed');
      return;
    }
    event.preventDefault();
    event.stopImmediatePropagation();
    var submitter = event.submitter || (document.activeElement && document.activeElement.form === form ? document.activeElement : null);
    confirmAdminAction(formConfirmationOptions(form, submitter)).then(function (approved) {
      if (!approved) return;
      form.setAttribute('data-admin-confirmed', '1');
      if (typeof form.requestSubmit === 'function') form.requestSubmit(submitter || undefined);
      else form.submit();
    });
  }, true);

  // Editor forms share one small set of safeguards: a save control is only
  // enabled after a real change, and leaving a dirty editor asks the user to
  // confirm that those changes should be discarded.  Keeping this here (rather
  // than duplicating it in every page view) also covers drawers loaded through
  // the no-refresh editor navigation above.
  function isManagedEditorForm(form) {
    if (!form || String(form.getAttribute('method') || 'get').toLowerCase() !== 'post') return false;
    if (form.matches('[data-admin-skip-form-state]')) return false;
    var action = String(form.getAttribute('action') || '').toLowerCase();
    if (!/\/save(?:[/?#]|$)/.test(action)) return false;
    return !!form.closest('[data-admin-drawer]') || form.id === 'privacy-visual-form';
  }

  function editorFormSignature(form) {
    var values = [];
    try {
      new FormData(form).forEach(function (value, key) {
        if (typeof File !== 'undefined' && value instanceof File) {
          // Browsers create a fresh empty File for every FormData snapshot.
          // Its timestamp can differ even though the administrator has not
          // selected an upload, which incorrectly marks file-based editors
          // (for example promos) as dirty. Treat an empty file field as one
          // stable value; selected files still use their full identity.
          values.push(value.name || value.size ? [key, 'file', value.name, value.size, value.lastModified] : [key, 'file', '']);
        } else {
          values.push([key, 'value', String(value)]);
        }
      });
    } catch (error) {}

    // Payment and privacy editors use rich, contenteditable regions. Their
    // hidden fields normally mirror the content, but recording the HTML here
    // makes the dirty state dependable even before a toolbar action syncs it.
    form.querySelectorAll('[contenteditable="true"]').forEach(function (field, index) {
      values.push(['rich-' + index, field.innerHTML]);
    });
    return JSON.stringify(values);
  }

  function setEditorSaveState(form) {
    if (!form || !form.__maEditorInitialSignature) return;
    var changed = editorFormSignature(form) !== form.__maEditorInitialSignature;
    form.__maEditorDirty = changed;
    form.querySelectorAll('button[type="submit"]').forEach(function (button) {
      button.disabled = !changed;
      button.setAttribute('aria-disabled', changed ? 'false' : 'true');
    });
  }

  function addEditorCancelAction(form) {
    if (!form || form.querySelector('[data-admin-editor-cancel]')) return;
    var saveButton = form.querySelector('button[type="submit"]');
    if (!saveButton) return;
    var existingCancel = form.querySelector('[data-admin-drawer-close]');
    if (existingCancel) {
      existingCancel.setAttribute('data-admin-editor-cancel', '');
      return;
    }

    var actions = saveButton.closest('.ma-modal-footer, .pfe-settings-actions, .ma-office-editor-actions, .ma-editor-actions');
    if (!actions) {
      actions = document.createElement('div');
      actions.className = 'ma-editor-actions';
      saveButton.parentNode.insertBefore(actions, saveButton);
      actions.appendChild(saveButton);
    }

    var cancel = document.createElement('button');
    cancel.type = 'button';
    cancel.className = 'ma-btn ma-btn-secondary';
    cancel.textContent = 'Cancel';
    cancel.setAttribute('data-admin-editor-cancel', '');
    if (form.closest('[data-admin-drawer]') && !form.matches('.ma-subform')) cancel.setAttribute('data-admin-drawer-close', '');
    actions.insertBefore(cancel, saveButton);
  }

  function setupEditorFormState(root) {
    (root || document).querySelectorAll('form').forEach(function (form) {
      if (!isManagedEditorForm(form) || form.dataset.adminFormStateReady === 'true') return;
      form.dataset.adminFormStateReady = 'true';
      addEditorCancelAction(form);
      form.__maEditorInitialSignature = editorFormSignature(form);
      form.__maEditorDirty = false;
      setEditorSaveState(form);
      form.addEventListener('input', function () { setEditorSaveState(form); });
      form.addEventListener('change', function () { setEditorSaveState(form); });
    });
  }

  function editorFormIn(drawer) {
    if (!drawer) return null;
    return drawer.querySelector('form[data-admin-form-state-ready="true"]');
  }

  function dirtyEditorIn(drawer) {
    var form = editorFormIn(drawer);
    return form && form.__maEditorDirty ? form : null;
  }

  // Capture this before the existing delegated close handler runs. This covers
  // Cancel, the X button, and the modal backdrop consistently.
  document.addEventListener('click', function (event) {
    var closeControl = event.target.closest('[data-admin-drawer-close]');
    if (!closeControl) return;
    var drawer = closeControl.closest('[data-admin-drawer]');
    var dirtyForm = dirtyEditorIn(drawer);
    if (!dirtyForm) return;
    event.preventDefault();
    event.stopImmediatePropagation();
    confirmAdminAction({
      kicker: 'Discard changes',
      title: 'Discard unsaved changes?',
      message: 'Discard this editor and return to the saved version?',
      confirmLabel: 'Discard changes',
      danger: true
    }).then(function (approved) {
      if (!approved || !drawer) return;
      closeDrawer(drawer);
    });
  }, true);

  document.addEventListener('click', function (event) {
    var cancel = event.target.closest('[data-admin-editor-cancel]');
    if (!cancel) return;
    var form = cancel.closest('form');
    if (!form) return;
    if (form.matches('.ma-subform')) {
      event.preventDefault();
      var resetSubform = function () {
        form.reset();
        window.setTimeout(function () {
          form.__maEditorInitialSignature = editorFormSignature(form);
          setEditorSaveState(form);
        }, 0);
      };
      if (!form.__maEditorDirty) {
        resetSubform();
        return;
      }
      confirmAdminAction({
        kicker: 'Discard changes',
        title: 'Discard unsaved changes?',
        message: 'Your changes to this form have not been saved and will be lost.',
        confirmLabel: 'Discard changes',
        danger: true
      }).then(function (approved) {
        if (approved) resetSubform();
      });
      return;
    }
    if (cancel.closest('[data-admin-drawer]')) return;
    event.preventDefault();
    if (!form.__maEditorDirty) {
      window.location.reload();
      return;
    }
    confirmAdminAction({
      kicker: 'Discard changes',
      title: 'Discard unsaved changes?',
      message: 'Your changes have not been saved and will be lost.',
      confirmLabel: 'Discard changes',
      danger: true
    }).then(function (approved) {
      if (approved) window.location.reload();
    });
  }, true);

  document.addEventListener('keydown', function (event) {
    if (event.key !== 'Escape') return;
    var openDrawers = document.querySelectorAll('[data-admin-drawer].is-open');
    var drawer = openDrawers.length ? openDrawers[openDrawers.length - 1] : null;
    var dirtyForm = dirtyEditorIn(drawer);
    if (!dirtyForm) return;
    event.preventDefault();
    event.stopImmediatePropagation();
    confirmAdminAction({
      kicker: 'Discard changes',
      title: 'Discard unsaved changes?',
      message: 'Your changes have not been saved and will be lost.',
      confirmLabel: 'Discard changes',
      danger: true
    }).then(function (approved) {
      if (approved) closeDrawer(drawer);
    });
  }, true);

  // Rich-text toolbar buttons can change a contenteditable region without an
  // input event. Re-check after any in-editor button action.
  document.addEventListener('click', function (event) {
    var form = event.target.closest('form[data-admin-form-state-ready="true"]');
    if (!form) return;
    window.setTimeout(function () { setEditorSaveState(form); }, 0);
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
      setupSortableTables(currentPanel);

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

  document.addEventListener('click', function (event) {
    var sortButton = event.target.closest('[data-live-filter-sort]');
    if (!sortButton) return;
    var form = document.getElementById(sortButton.getAttribute('data-live-filter-form'));
    if (!isLiveFilterForm(form)) return;
    var sortField = form.querySelector('[name="category_sort"]');
    var directionField = form.querySelector('[name="category_direction"]');
    var sortKey = sortButton.getAttribute('data-sort-key');
    if (!sortField || !directionField || !sortKey) return;
    event.preventDefault();
    directionField.value = sortField.value === sortKey && directionField.value === 'asc' ? 'desc' : 'asc';
    sortField.value = sortKey;
    runLiveFilter(form);
  });

  document.addEventListener('change', function (event) {
    var control = event.target;
    var form = control.form;
    if (!isLiveFilterForm(form) || !control.matches('select, input[type="date"]')) return;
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

  function tableSortValue(cell) {
    var value = (cell.getAttribute('data-sort-value') || cell.textContent || '').trim().replace(/\s+/g, ' ');
    var dateMatch = value.match(/^\d{4}-\d{2}-\d{2}/);
    if (dateMatch) return { type: 'number', value: Date.parse(dateMatch[0]) || 0 };
    var numericValue = value.replace(/[₱,$]/g, '').replace(/,/g, '').trim();
    if (/^-?\d+(?:\.\d+)?(?:\s*(?:mbps|records?|channels?|answers?|categories?))?$/i.test(numericValue)) {
      return { type: 'number', value: parseFloat(numericValue) };
    }
    return { type: 'text', value: value.toLocaleLowerCase() };
  }

  function setupSortableTables(root) {
    (root || document).querySelectorAll('table.ma-table').forEach(function (table) {
      if (table.dataset.clientSortBound === 'true') return;
      var headerRow = table.tHead && table.tHead.rows.length ? table.tHead.rows[0] : null;
      var body = table.tBodies.length ? table.tBodies[0] : null;
      if (!headerRow || !body) return;

      Array.prototype.forEach.call(headerRow.cells, function (header, columnIndex) {
        var label = (header.textContent || '').trim();
        if (!label || /^(actions?|details?)$/i.test(label) || header.querySelector('button, a, input, select')) return;
        var button = document.createElement('button');
        button.type = 'button';
        button.className = 'ma-table-sort';
        button.setAttribute('aria-label', 'Sort by ' + label);
        button.innerHTML = '<span class="ma-table-sort__label"></span><span class="ma-table-sort__indicator" aria-hidden="true">↕</span>';
        button.querySelector('.ma-table-sort__label').textContent = label;
        header.textContent = '';
        header.appendChild(button);
        header.setAttribute('aria-sort', 'none');

        button.addEventListener('click', function () {
          var direction = header.getAttribute('aria-sort') === 'ascending' ? 'descending' : 'ascending';
          Array.prototype.forEach.call(headerRow.cells, function (otherHeader) {
            if (otherHeader !== header && otherHeader.hasAttribute('aria-sort')) otherHeader.setAttribute('aria-sort', 'none');
          });
          header.setAttribute('aria-sort', direction);
          button.querySelector('.ma-table-sort__indicator').textContent = direction === 'ascending' ? '↑' : '↓';

          Array.prototype.slice.call(body.rows).sort(function (left, right) {
            var leftValue = tableSortValue(left.cells[columnIndex] || document.createElement('td'));
            var rightValue = tableSortValue(right.cells[columnIndex] || document.createElement('td'));
            var result;
            if (leftValue.type === 'number' && rightValue.type === 'number') result = leftValue.value - rightValue.value;
            else result = String(leftValue.value).localeCompare(String(rightValue.value), undefined, { numeric: true, sensitivity: 'base' });
            return direction === 'ascending' ? result : -result;
          }).forEach(function (row) { body.appendChild(row); });
        });
      });
      table.dataset.clientSortBound = 'true';
    });
  }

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
      if (key === 'add' || key.indexOf('add_') === 0 || key === 'edit' || key.indexOf('edit_') === 0 || key === 'answer' || key === 'manage_channels') {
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

  function setupPlanBuilder(root) {
    (root || document).querySelectorAll('[data-plan-editor-preview]').forEach(function (editor) {
      if (editor.getAttribute('data-plan-builder-ready') === 'true') return;
      editor.setAttribute('data-plan-builder-ready', 'true');
      var form = editor.closest('form');
      if (!form) return;
      var featuresSource = form.querySelector('[data-plan-features-source]');
      var featuresList = form.querySelector('[data-plan-feature-list]');
      var manualKeyToggle = form.querySelector('[data-plan-key-manual]');
      var keyInput = form.elements.package_name;
      var isNewPlan = String(form.elements.id && form.elements.id.value) === '0';
      var draggedFeature = null;
      var tierList = form.querySelector('[data-plan-tier-list]');

      function setValue(name, nextValue) {
        var input = form.elements[name];
        if (!input) return;
        input.value = nextValue;
        input.dispatchEvent(new Event('input', { bubbles: true }));
        input.dispatchEvent(new Event('change', { bubbles: true }));
      }
      function slug(value) {
        return String(value || '').toLowerCase().trim().replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '');
      }
      function updateGeneratedKey() {
        if (!isNewPlan || !keyInput || (manualKeyToggle && manualKeyToggle.checked)) return;
        var family = slug(form.elements.plan_family && form.elements.plan_family.value);
        var technology = slug(form.elements.technology && form.elements.technology.value);
        var firstTierSpeed = form.querySelector('[name="tier_speed[]"]');
        var speed = slug(firstTierSpeed && firstTierSpeed.value);
        var service = slug(form.elements.service_type && form.elements.service_type.value);
        var parts = [family, technology, speed].filter(Boolean);
        if (!parts.length && service) parts.push(service, 'plan');
        keyInput.value = parts.join('-');
        keyInput.dispatchEvent(new Event('input', { bubbles: true }));
      }
      function updatePlanRequirements() {
        var service = String(form.elements.service_type && form.elements.service_type.value || '');
        var needsInternetFields = service === 'bundle' || service === 'internet';
        var tierEditor = form.querySelector('.ma-plan-tier-editor');
        if (tierEditor) tierEditor.hidden = service === 'cabletv';
        var cablePriceControl = form.querySelector('[data-cable-price-control]');
        if (cablePriceControl) cablePriceControl.hidden = service !== 'cabletv';
        ['plan_family', 'technology'].forEach(function (name) {
          if (form.elements[name]) form.elements[name].required = needsInternetFields;
        });
      }
      function applyFamilyPackageRule() {
        if (String(form.elements.service_type && form.elements.service_type.value || '') !== 'bundle') return;
        var family = String(form.elements.plan_family && form.elements.plan_family.value || '');
        if (family === 'supercharged') setValue('tv_package', 'Basic Plus');
        if (family === 'turbocharged') setValue('tv_package', 'Basic Lite');
      }
      function updatePlanSaveAvailability() {
        window.setTimeout(function () {
          var service = String(form.elements.service_type && form.elements.service_type.value || '');
          var internetPlan = service === 'bundle' || service === 'internet';
          var isComplete = Boolean(String(form.elements.display_name && form.elements.display_name.value || '').trim())
            && Boolean(service)
            && Boolean(String(featuresSource && featuresSource.value || '').trim());
          if (internetPlan) {
            isComplete = isComplete
              && Boolean(String(form.elements.plan_family && form.elements.plan_family.value || '').trim())
              && Boolean(String(form.elements.technology && form.elements.technology.value || '').trim())
              && Array.prototype.some.call(form.querySelectorAll('[name="tier_speed[]"]'), function (speedInput) { var row = speedInput.closest('.ma-plan-tier-row'); var priceInput = row && row.querySelector('[name="tier_price[]"]'); return Number(speedInput.value) > 0 && priceInput && Number(priceInput.value) > 0; });
          }
          form.querySelectorAll('button[type="submit"]').forEach(function (button) {
            button.disabled = !isComplete || !form.__maEditorDirty;
            button.setAttribute('aria-disabled', button.disabled ? 'true' : 'false');
          });
        }, 0);
      }
      function syncFeatureSource() {
        if (!featuresSource || !featuresList) return;
        var values = Array.prototype.map.call(featuresList.querySelectorAll('input'), function (input) { return input.value.trim(); }).filter(Boolean);
        featuresSource.value = values.join('\n');
        featuresSource.dispatchEvent(new Event('input', { bubbles: true }));
      }
      function addFeature(value) {
        if (!featuresList) return;
        var row = document.createElement('div');
        row.className = 'ma-plan-feature-row';
        row.draggable = true;
        row.setAttribute('data-plan-feature-row', '');
        row.innerHTML = '<span class="ma-plan-feature-grip" aria-hidden="true">&#10247;</span><input type="text" maxlength="180" placeholder="e.g. 50 Mbps Internet"><button class="ma-btn ma-btn-small ma-btn-danger" type="button" aria-label="Remove feature">Remove</button>';
        var input = row.querySelector('input');
        input.value = value || '';
        input.addEventListener('input', syncFeatureSource);
        row.querySelector('button').addEventListener('click', function () { row.remove(); syncFeatureSource(); });
        row.addEventListener('dragstart', function (event) { draggedFeature = row; row.classList.add('is-dragging'); event.dataTransfer.effectAllowed = 'move'; });
        row.addEventListener('dragend', function () { draggedFeature = null; row.classList.remove('is-dragging'); });
        row.addEventListener('dragover', function (event) { if (draggedFeature && draggedFeature !== row) event.preventDefault(); });
        row.addEventListener('drop', function (event) { if (!draggedFeature || draggedFeature === row) return; event.preventDefault(); featuresList.insertBefore(draggedFeature, row); syncFeatureSource(); });
        featuresList.appendChild(row);
      }
      function setFeatureLines(lines) {
        if (!featuresList) return;
        featuresList.replaceChildren();
        lines.forEach(addFeature);
        syncFeatureSource();
      }
      function syncInternetSpeedFeature() {
        var service = String(form.elements.service_type && form.elements.service_type.value || '');
        if (service !== 'bundle' && service !== 'internet') return;
        var firstSpeed = form.querySelector('[name="tier_speed[]"]');
        var speed = firstSpeed ? Math.round(Number(firstSpeed.value)) : 0;
        if (!speed || !featuresList) return;
        var speedLabel = speed + ' Mbps Internet';
        var featureInputs = Array.prototype.slice.call(featuresList.querySelectorAll('input'));
        var speedFeature = featureInputs.find(function (input) { return /^\s*\d+\s*mbps\s+internet\b/i.test(input.value); });
        if (speedFeature) {
          if (speedFeature.value !== speedLabel) {
            speedFeature.value = speedLabel;
            syncFeatureSource();
          }
          return;
        }
        addFeature(speedLabel);
        featuresList.insertBefore(featuresList.lastElementChild, featuresList.firstElementChild);
        syncFeatureSource();
      }

      if (featuresSource && featuresList) {
        var initialFeatures = String(featuresSource.value || '').split(/\r?\n/).map(function (line) { return line.trim(); }).filter(Boolean);
        setFeatureLines(initialFeatures);
      }
      var addFeatureButton = form.querySelector('[data-plan-feature-add]');
      if (addFeatureButton) addFeatureButton.addEventListener('click', function () { addFeature(''); var input = featuresList.lastElementChild.querySelector('input'); input.focus(); syncFeatureSource(); });

      if (manualKeyToggle && keyInput) {
        manualKeyToggle.addEventListener('change', function () { keyInput.readOnly = !manualKeyToggle.checked; if (!manualKeyToggle.checked) updateGeneratedKey(); });
      }
      ['service_type', 'plan_family', 'technology'].forEach(function (name) {
        var input = form.elements[name];
        if (input) input.addEventListener('input', updateGeneratedKey);
        if (input) input.addEventListener('change', updateGeneratedKey);
      });
      if (form.elements.plan_family) form.elements.plan_family.addEventListener('change', applyFamilyPackageRule);
      var cablePriceEnabled = form.querySelector('[data-cable-price-enabled]');
      var cablePrice = form.querySelector('[data-cable-price]');
      function updateCablePriceControl() {
        if (!cablePrice || !cablePriceEnabled) return;
        cablePrice.disabled = !cablePriceEnabled.checked;
        if (!cablePriceEnabled.checked) cablePrice.value = '';
      }
      if (cablePriceEnabled) cablePriceEnabled.addEventListener('change', updateCablePriceControl);
      updateCablePriceControl();
      function bindTierRow(row) {
        if (!row || row.getAttribute('data-plan-tier-ready') === 'true') return;
        row.setAttribute('data-plan-tier-ready', 'true');
        var removeButton = row.querySelector('[data-plan-tier-remove]');
        if (removeButton) removeButton.addEventListener('click', function () {
          var confirmRemoval = typeof window.CablelinkAdminConfirm === 'function'
            ? window.CablelinkAdminConfirm({
              kicker: 'Remove tier',
              title: 'Remove this speed and price tier?',
              message: 'This tier will be removed from the plan when you save your changes.',
              confirmLabel: 'Remove tier',
              danger: true
            })
            : Promise.resolve(window.confirm('Remove this speed and price tier?'));
          confirmRemoval.then(function (approved) {
            if (!approved) return;
            row.remove();
            normaliseTierDisplayNames();
            syncInternetSpeedFeature();
            updatePlanSaveAvailability();
          });
        });
        row.querySelectorAll('input').forEach(function (input) {
          input.addEventListener('input', function () {
            updateGeneratedKey();
            syncInternetSpeedFeature();
            updatePlanSaveAvailability();
          });
        });
      }
      function addTier(speed, price, badge, visible) {
        if (!tierList) return;
        var row = document.createElement('div');
        row.className = 'ma-plan-tier-row';
        row.innerHTML = '<label>Speed<input type="number" min="1" name="tier_speed[]" placeholder="Mbps"></label><label>Price<input type="number" min="0" step=".01" name="tier_price[]" placeholder="PHP"></label><label class="ma-check"><input type="checkbox" name="tier_popular[]" value="1">Mark as most popular</label><label class="ma-check"><input type="checkbox" name="tier_display[]" value="1" checked>Live</label><button type="button" class="ma-btn ma-btn-small ma-btn-danger" data-plan-tier-remove>Remove</button>';
        var inputs = row.querySelectorAll('input'); inputs[0].value = speed || ''; inputs[1].value = price || ''; inputs[2].checked = /popular/i.test(String(badge || '')); inputs[3].checked = visible !== false;
        bindTierRow(row);
        tierList.appendChild(row);
        normaliseTierDisplayNames();
      }
      function normaliseTierDisplayNames() {
        if (!tierList) return;
        tierList.querySelectorAll('.ma-plan-tier-row').forEach(function (row, index) {
          var toggle = row.querySelector('[name^="tier_display"]');
          if (toggle) toggle.name = 'tier_display[' + index + ']';
          var popularToggle = row.querySelector('[name^="tier_popular"]');
          if (popularToggle) popularToggle.name = 'tier_popular[' + index + ']';
        });
      }
      if (tierList) tierList.querySelectorAll('.ma-plan-tier-row').forEach(bindTierRow);
      if (tierList) tierList.addEventListener('change', function (event) {
        if (!event.target.matches('[name^="tier_popular"]') || !event.target.checked) return;
        tierList.querySelectorAll('[name^="tier_popular"]').forEach(function (toggle) { if (toggle !== event.target) toggle.checked = false; });
      });
      var addTierButton = form.querySelector('[data-plan-tier-add]');
      if (addTierButton) addTierButton.addEventListener('click', function () { addTier(); tierList.lastElementChild.querySelector('[name="tier_speed[]"]').focus(); updatePlanSaveAvailability(); });
      if (tierList && !tierList.children.length) addTier();
      normaliseTierDisplayNames();
      syncInternetSpeedFeature();
      form.addEventListener('input', function () { updatePlanRequirements(); updatePlanSaveAvailability(); });
      form.addEventListener('change', function () { updatePlanRequirements(); updatePlanSaveAvailability(); });

      var templates = {
        'super-iblaze': { service_type: 'bundle', plan_family: 'supercharged', technology: 'iblaze', tv_package: 'Basic Plus', description: 'DOCSIS cable internet bundled with Basic Plus.', features: ['30 Mbps Internet', '126 Live Channels', 'Basic Plus Cable Package', 'DOCSIS Cable'] },
        'super-fiberlink': { service_type: 'bundle', plan_family: 'supercharged', technology: 'fiberlink', tv_package: 'Basic Plus', description: 'FTTH fiber internet bundled with Basic Plus.', features: ['50 Mbps Internet', '126 Live Channels', 'Basic Plus Cable Package', 'FTTH Fiber'] },
        'turbo-iblaze': { service_type: 'bundle', plan_family: 'turbocharged', technology: 'iblaze', tv_package: 'Basic Lite', description: 'DOCSIS cable internet bundled with Basic Lite.', features: ['30 Mbps Internet', '54 Live Channels', 'Basic Lite Cable Package', 'DOCSIS Cable'] },
        'turbo-fiberlink': { service_type: 'bundle', plan_family: 'turbocharged', technology: 'fiberlink', tv_package: 'Basic Lite', description: 'FTTH fiber internet bundled with Basic Lite.', features: ['50 Mbps Internet', '54 Live Channels', 'Basic Lite Cable Package', 'FTTH Fiber'] }
      };
      function applyTemplate(templateKey) {
        var template = templates[templateKey];
        if (!template) return;
        ['service_type', 'plan_family', 'technology', 'tv_package', 'description'].forEach(function (name) { setValue(name, template[name]); });
        setFeatureLines(template.features);
        updateGeneratedKey();
      }
      form.querySelectorAll('[data-plan-template]').forEach(function (button) {
        button.addEventListener('click', function () {
          applyTemplate(button.getAttribute('data-plan-template'));
        });
      });
      var defaultTemplate = editor.getAttribute('data-plan-template-default');
      if (defaultTemplate && isNewPlan) applyTemplate(defaultTemplate);
      updatePlanRequirements();
      updateGeneratedKey();
      updatePlanSaveAvailability();
    });
  }

  function setupPlanEditorPreview(root) {
    (root || document).querySelectorAll('[data-plan-editor-preview]').forEach(function (editor) {
      if (editor.getAttribute('data-plan-preview-ready') === 'true') return;
      editor.setAttribute('data-plan-preview-ready', 'true');
      var form = editor.closest('form');
      if (!form) return;

      function field(name) { return form.elements[name]; }
      function value(name) { var input = field(name); return input ? String(input.value || '').trim() : ''; }
      function titleCase(value) { return value ? value.charAt(0).toUpperCase() + value.slice(1) : ''; }
      function update() {
        var family = value('plan_family');
        var technology = value('technology');
        var service = value('service_type');
        var isCable = service === 'cabletv';
        var firstTier = form.querySelector('[name="tier_speed[]"]');
        var firstTierRow = firstTier && firstTier.closest('.ma-plan-tier-row');
        var speed = firstTier ? String(firstTier.value || '').trim() : '';
        var priceField = firstTierRow && firstTierRow.querySelector('[name="tier_price[]"]');
        var price = isCable ? value('cable_price') : (priceField ? String(priceField.value || '').trim() : '');
        var tvPackage = value('tv_package');
        var description = value('description');
        var features = value('features').split(/\r?\n/).map(function (item) { return item.trim(); }).filter(Boolean);
        var popularTier = form.querySelector('[name^="tier_popular"]:checked');
        var badge = isCable ? (form.elements.badge ? value('badge') : String(editor.getAttribute('data-plan-badge') || '')) : (popularTier ? 'Most Popular' : '');
        var name = value('display_name') || value('package_name') || 'Plan name';
        var familyLabel = family ? titleCase(family) : (service === 'cabletv' ? 'Cable TV' : 'Plan family');
      var technologyLabel = technology === 'fiberlink' ? 'FiberLink@Home' : (technology === 'iblaze' ? 'I-Blaze@Home' : 'Choose a technology');
        var card = editor.querySelector('[data-plan-preview-card]');
        var top = editor.querySelector('[data-plan-preview-top]');
        var badgeNode = editor.querySelector('[data-plan-preview-badge]');
        if (!card || !top || !badgeNode) return;
        var cableCard = editor.querySelector('[data-cable-preview-card]');
        card.hidden = isCable;
        if (cableCard) cableCard.hidden = !isCable;
        if (isCable && cableCard) {
          var cableFeatures = features.length ? features : ['Add cable card features to see them here.'];
          var channelText = cableFeatures.find(function (item) { return /live channels/i.test(item); }) || 'Live Channels';
          cableCard.querySelector('[data-cable-preview-name]').textContent = name;
          cableCard.querySelector('[data-cable-preview-channels]').textContent = channelText;
          var cableBadge = cableCard.querySelector('[data-cable-preview-badge]');
          cableBadge.textContent = badge;
          cableBadge.hidden = !badge;
          var cablePriceBox = cableCard.querySelector('[data-cable-preview-price]');
          cablePriceBox.hidden = !price;
          cableCard.querySelector('[data-cable-preview-inquire]').hidden = Boolean(price);
          cableCard.querySelector('[data-cable-preview-price-value]').textContent = price ? Number(price).toLocaleString('en-PH', { minimumFractionDigits: 0, maximumFractionDigits: 2 }) : '\u2014';
          cableCard.querySelector('[data-cable-preview-cta]').textContent = price ? 'Get Connected' : 'Contact for Price';
          var cableList = cableCard.querySelector('[data-cable-preview-features]');
          cableList.replaceChildren();
          cableFeatures.forEach(function (item) { var li = document.createElement('li'); li.textContent = item; cableList.appendChild(li); });
          return;
        }

        card.classList.toggle('is-fiberlink', technology === 'fiberlink');
        card.classList.toggle('is-iblaze', technology === 'iblaze');
        card.classList.toggle('is-cable', isCable);
        top.classList.toggle('is-turbo', family === 'turbocharged' || technology === 'iblaze');
        editor.querySelector('[data-plan-preview-family]').textContent = isCable ? 'Cable TV' : familyLabel;
        editor.querySelector('[data-plan-preview-speed]').closest('.ma-plan-preview-speed').hidden = isCable;
        var cableName = editor.querySelector('[data-plan-preview-cable-name]');
        cableName.hidden = !isCable;
        cableName.textContent = name;
        editor.querySelector('[data-plan-preview-speed]').textContent = speed || '\u2014';
        var brand = editor.querySelector('[data-plan-preview-brand]');
      brand.hidden = !technology || isCable;
      if (technology) {
        brand.src = technology === 'fiberlink' ? brand.getAttribute('data-fiberlink-src') : brand.getAttribute('data-iblaze-src');
        brand.alt = technologyLabel;
      } else {
        brand.removeAttribute('src');
        brand.alt = '';
      }
        editor.querySelector('[data-plan-preview-name]').textContent = name;
        editor.querySelector('[data-plan-preview-name]').hidden = true;
        var priceBox = editor.querySelector('[data-plan-preview-price]').closest('.ma-plan-preview-price');
        var inquire = editor.querySelector('[data-plan-preview-inquire]');
        priceBox.hidden = isCable && !price;
        inquire.hidden = !isCable || Boolean(price);
        editor.querySelector('[data-plan-preview-price]').textContent = price ? Number(price).toLocaleString('en-PH', { minimumFractionDigits: 0, maximumFractionDigits: 2 }) : '\u2014';
        badgeNode.textContent = badge;
        badgeNode.hidden = !badge;

        if (!features.length) {
          if (speed) features.push(speed + ' Mbps Internet');
          if (tvPackage) features.push(tvPackage + ' Cable Package');
          if (technology) features.push(technology === 'fiberlink' ? 'FiberLink / FTTH' : 'I-Blaze / DOCSIS Cable');
          if (description) features.push(description);
        }
        if (!features.length) features.push('Add plan features to see them here.');
        var list = editor.querySelector('[data-plan-preview-features]');
        list.replaceChildren();
        features.forEach(function (item) {
          var li = document.createElement('li');
          li.textContent = item;
          list.appendChild(li);
        });
        editor.querySelector('.ma-plan-preview-cta').textContent = isCable && !price ? 'Contact for Price' : 'Get Connected';
      }

      form.addEventListener('input', update);
      form.addEventListener('change', update);
      update();
    });
  }

  function installEditor(html, requestedDrawerId) {
    var nextDocument = new DOMParser().parseFromString(html, 'text/html');
    var defaultDrawerIds = Array.prototype.slice.call(nextDocument.querySelectorAll('[data-admin-drawer-open-default]')).map(function (drawer) { return drawer.id; });
    var nextDrawers = Array.prototype.slice.call(nextDocument.querySelectorAll('[data-admin-drawer]'));
    var requestedDrawer = requestedDrawerId ? String(requestedDrawerId) : '';
    var hasRequestedDrawer = !requestedDrawer || nextDrawers.some(function (drawer) { return drawer.id === requestedDrawer; });
    if ((!defaultDrawerIds.length && !requestedDrawer) || !nextDrawers.length || !hasRequestedDrawer) return false;

    document.querySelectorAll('[data-admin-drawer].is-open').forEach(closeDrawer);
    nextDrawers.forEach(function (nextDrawer) {
      var importedDrawer = document.importNode(nextDrawer, true);
      var currentDrawer = importedDrawer.id ? document.getElementById(importedDrawer.id) : null;
      if (currentDrawer) currentDrawer.replaceWith(importedDrawer);
      else document.body.appendChild(importedDrawer);
      if (typeof window.CablelinkAdminSetupTabs === 'function') {
        importedDrawer.querySelectorAll('[data-admin-tabs], [data-career-tabs]').forEach(window.CablelinkAdminSetupTabs);
      }
      if (typeof window.CablelinkAdminSetupPaymentFacilityEditor === 'function') {
        window.CablelinkAdminSetupPaymentFacilityEditor(importedDrawer);
      }
      if (typeof window.CablelinkAdminSetupChannelPlanCategorySelector === 'function') {
        window.CablelinkAdminSetupChannelPlanCategorySelector(importedDrawer);
      }
      if (typeof window.CablelinkAdminSetupOfficeMapPreview === 'function') {
        window.CablelinkAdminSetupOfficeMapPreview(importedDrawer);
      }
      if (typeof window.CablelinkAdminSetupServiceAreaMapPreview === 'function') {
        window.CablelinkAdminSetupServiceAreaMapPreview(importedDrawer);
      }
      setupPlanBuilder(importedDrawer);
      setupPlanEditorPreview(importedDrawer);
      setupEditorFormState(importedDrawer);
      setupSortableTables(importedDrawer);
    });

    var opened = false;
    (requestedDrawer ? [requestedDrawer] : defaultDrawerIds).forEach(function (drawerId) {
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

  // Keep this in the same scope as setupSortableTables. The tabs initializer
  // below runs in its own closure, so calling it there prevents every admin
  // table from being enhanced at page load.
  setupPlanBuilder(document);
  setupPlanEditorPreview(document);
  setupEditorFormState(document);
  setupSortableTables(document);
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

  function setupChannelPlanCategorySelector(root) {
    (root || document).querySelectorAll('[data-channel-plan-type]').forEach(function (planSelect) {
      if (planSelect.dataset.channelPlanCategoryBound === 'true') return;
      var form = planSelect.closest('form');
      var categorySelect = form ? form.querySelector('[data-channel-category]') : null;
      if (!categorySelect) return;

      function syncCategories(clearInvalidSelection) {
        var selectedPlan = planSelect.value;
        Array.prototype.forEach.call(categorySelect.options, function (option) {
          if (!option.value) {
            option.hidden = false;
            option.disabled = false;
            return;
          }
          var isVisible = selectedPlan !== '' && option.getAttribute('data-channel-plan-type') === selectedPlan;
          option.hidden = !isVisible;
          option.disabled = !isVisible;
        });
        categorySelect.disabled = selectedPlan === '';
        var selectedOption = categorySelect.options[categorySelect.selectedIndex];
        if (clearInvalidSelection && selectedOption && selectedOption.value && selectedOption.getAttribute('data-channel-plan-type') !== selectedPlan) {
          categorySelect.value = '';
        }
      }

      planSelect.dataset.channelPlanCategoryBound = 'true';
      planSelect.addEventListener('change', function () { syncCategories(true); });
      syncCategories(false);
    });
  }

  window.CablelinkAdminSetupTabs = setupTabs;
  window.CablelinkAdminSetupChannelPlanCategorySelector = setupChannelPlanCategorySelector;
  document.querySelectorAll('[data-admin-tabs], [data-career-tabs]').forEach(setupTabs);
  setupChannelPlanCategorySelector(document);
})();
