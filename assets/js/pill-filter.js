// Join Us volunteer category pills. Buttons with [data-svlti-pill-filter="slug"]
// (one of them "all") show or hide cards with [data-joinus-card] by their
// comma-separated data-categories. Several categories can be active at once;
// a card shows when it matches any of them. No active category = "All".
(function () {
  var pills = document.querySelectorAll('[data-svlti-pill-filter]');
  if (!pills.length) return;

  var active = [];
  var allPill = document.querySelector('[data-svlti-pill-filter="all"]');

  function setPressed(pill, on) {
    pill.classList.toggle('is-active', on);
    pill.setAttribute('aria-pressed', on ? 'true' : 'false');
  }

  function apply() {
    document.querySelectorAll('[data-joinus-card]').forEach(function (card) {
      if (!active.length) {
        card.style.display = '';
        return;
      }
      var cats = (card.getAttribute('data-categories') || '').split(',').map(function (s) {
        return s.trim().toLowerCase();
      });
      var match = active.some(function (f) { return cats.indexOf(f) !== -1; });
      card.style.display = match ? '' : 'none';
    });
  }

  pills.forEach(function (pill) {
    pill.addEventListener('click', function () {
      var value = pill.getAttribute('data-svlti-pill-filter');
      if (value === 'all') {
        active = [];
        pills.forEach(function (p) { setPressed(p, p === allPill); });
      } else {
        if (allPill) setPressed(allPill, false);
        var idx = active.indexOf(value);
        if (idx >= 0) active.splice(idx, 1);
        else active.push(value);
        setPressed(pill, idx < 0);
        if (!active.length && allPill) setPressed(allPill, true);
      }
      apply();
    });
  });
})();
