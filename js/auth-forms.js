/* Log in and sign up forms: show/hide password, strength meter, language follows country. */
(function () {
  // "Show" buttons next to password fields
  document.querySelectorAll('button.x[aria-controls]').forEach(function (btn) {
    var input = document.getElementById(btn.getAttribute('aria-controls'));
    if (!input) return;
    btn.addEventListener('click', function () {
      var show = input.type === 'password';
      input.type = show ? 'text' : 'password';
      btn.textContent = show ? 'Hide' : 'Show';
      btn.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
    });
  });

  // Strength meter: one bar per rule met (length, mixed case, number, special character)
  document.querySelectorAll('.meter[data-for]').forEach(function (meter) {
    var input = document.getElementById(meter.dataset.for);
    var label = document.getElementById(meter.dataset.for + '-strength');
    var bars = meter.querySelectorAll('i');
    var names = ['', 'Weak', 'Fair', 'Good', 'Strong'];
    input.addEventListener('input', function () {
      var v = input.value;
      var score = v === '' ? 0 : [v.length >= 9, /[a-z]/.test(v) && /[A-Z]/.test(v), /[0-9]/.test(v), /[^A-Za-z0-9]/.test(v)]
        .filter(Boolean).length;
      bars.forEach(function (bar, i) { bar.classList.toggle('on', i < score); });
      if (label) label.textContent = score ? 'Strength: ' + names[score] : '';
    });
  });

  // Picking a country selects its usual language (the user can still change it)
  var country = document.querySelector('select[name="country"]');
  var language = document.querySelector('select[name="language"]');
  if (country && language) {
    country.addEventListener('change', function () {
      var lang = country.selectedOptions[0].dataset.language;
      if (lang && language.querySelector('option[value="' + lang + '"]')) language.value = lang;
    });
  }
})();
