(function () {
  'use strict';

  var tabs = document.querySelectorAll('[data-sct-contact]');
  var messagePanel = document.getElementById('sct-panel-message');
  var callPanel = document.getElementById('sct-panel-call');
  var form = document.querySelector('[data-sct-contact-form]');
  var statusEl = document.getElementById('sct-contact-client-status');

  function setTab(mode) {
    tabs.forEach(function (tab) {
      var active = tab.getAttribute('data-sct-contact') === mode;
      tab.setAttribute('aria-selected', active ? 'true' : 'false');
    });
    if (messagePanel) {
      messagePanel.hidden = mode !== 'message';
    }
    if (callPanel) {
      callPanel.hidden = mode !== 'call';
    }
  }

  tabs.forEach(function (tab) {
    tab.addEventListener('click', function () {
      setTab(tab.getAttribute('data-sct-contact'));
    });
  });

  function showFieldError(id, message) {
    var el = document.getElementById(id);
    if (!el) {
      return;
    }
    if (message) {
      el.textContent = message;
      el.hidden = false;
    } else {
      el.textContent = '';
      el.hidden = true;
    }
  }

  function isValidEmail(value) {
    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value);
  }

  if (form) {
    form.addEventListener('submit', function (event) {
      var name = form.querySelector('#sct_name');
      var email = form.querySelector('#sct_email');
      var message = form.querySelector('#sct_message');
      var valid = true;

      showFieldError('sct-name-error', '');
      showFieldError('sct-email-error', '');
      showFieldError('sct-message-error', '');
      if (statusEl) {
        statusEl.textContent = '';
      }

      if (!name || !String(name.value || '').trim()) {
        showFieldError('sct-name-error', 'Please enter your name.');
        valid = false;
      }
      if (!email || !String(email.value || '').trim()) {
        showFieldError('sct-email-error', 'Please enter your email address.');
        valid = false;
      } else if (!isValidEmail(String(email.value).trim())) {
        showFieldError('sct-email-error', 'That email address does not look right.');
        valid = false;
      }
      if (!message || !String(message.value || '').trim()) {
        showFieldError('sct-message-error', 'Please tell us what you are working on.');
        valid = false;
      }

      if (!valid) {
        event.preventDefault();
        if (statusEl) {
          statusEl.textContent = 'Please fix the highlighted fields before sending.';
        }
        var firstError = form.querySelector('.sct-field-error:not([hidden])');
        if (firstError) {
          var map = {
            'sct-name-error': 'sct_name',
            'sct-email-error': 'sct_email',
            'sct-message-error': 'sct_message'
          };
          var focusEl = document.getElementById(map[firstError.id] || '');
          if (focusEl) {
            focusEl.focus();
          }
        }
        return;
      }

      // Allow normal POST to WordPress. Do not show a success state here —
      // only the server response after wp_mail may confirm delivery.
      if (statusEl) {
        statusEl.textContent = 'Sending…';
      }
    });
  }
})();
