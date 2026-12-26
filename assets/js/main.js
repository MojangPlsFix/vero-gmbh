/*
 * Vero GmbH – Website
 * Kontaktformular: Versand ohne Seitenwechsel, Spamschutz-Zeitstempel
 * Autor: AULA design
 * Kein Tracking, keine Cookies.
 */
(function () {
  'use strict';

  // aktuelles Jahr in der Fußzeile
  document.querySelectorAll('[data-year]').forEach(function (el) {
    el.textContent = new Date().getFullYear();
  });

  var form = document.getElementById('kontaktformular');
  if (!form) return;

  var status = document.getElementById('form-status');
  var success = document.getElementById('form-success');
  var ts = document.getElementById('ts');
  var button = form.querySelector('button[type="submit"]');

  // Zeitpunkt des Seitenaufrufs (Bots senden meist sofort ab)
  if (ts) ts.value = String(Math.floor(Date.now() / 1000));

  function showStatus(text) {
    status.textContent = text;
    status.hidden = false;
  }

  // Rückmeldung, falls das Formular ohne JavaScript abgeschickt wurde
  var params = new URLSearchParams(window.location.search);
  if (params.get('gesendet') === '1') {
    form.hidden = true;
    success.hidden = false;
  } else if (params.get('fehler')) {
    showStatus('Ihre Anfrage konnte leider nicht gesendet werden. Bitte prüfen Sie Ihre Angaben oder schreiben Sie uns direkt an office@vero-gmbh.at.');
  }

  form.addEventListener('submit', function (event) {
    event.preventDefault();
    status.hidden = true;

    if (!form.checkValidity()) {
      showStatus('Bitte geben Sie Ihren Namen, eine gültige E-Mail-Adresse und eine Nachricht an.');
      var firstInvalid = form.querySelector(':invalid');
      if (firstInvalid) firstInvalid.focus();
      return;
    }

    button.disabled = true;
    button.textContent = 'Wird gesendet …';

    fetch(form.action, {
      method: 'POST',
      body: new FormData(form),
      headers: { 'Accept': 'application/json', 'X-Requested-With': 'fetch' }
    })
      .then(function (response) {
        return response.json().catch(function () { return { ok: false }; });
      })
      .then(function (data) {
        if (data && data.ok) {
          form.reset();
          form.hidden = true;
          success.hidden = false;
          success.setAttribute('tabindex', '-1');
          success.focus();
        } else {
          showStatus((data && data.message) || 'Ihre Anfrage konnte leider nicht gesendet werden. Bitte versuchen Sie es später erneut oder schreiben Sie uns an office@vero-gmbh.at.');
        }
      })
      .catch(function () {
        showStatus('Keine Verbindung zum Server. Bitte versuchen Sie es später erneut oder schreiben Sie uns an office@vero-gmbh.at.');
      })
      .finally(function () {
        button.disabled = false;
        button.textContent = 'Anfrage senden';
      });
  });
})();
