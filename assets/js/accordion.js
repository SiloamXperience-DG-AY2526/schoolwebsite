// Shared accordion for Policies, Conduct, Assessments and Fees.
// Markup comes from svlti_accordion() in functions.php. One panel open per accordion.
(function () {
  function setOpen(button, open) {
    button.setAttribute('aria-expanded', open ? 'true' : 'false');
    var item = button.closest('[data-svlti-acc-item]');
    if (item) item.classList.toggle('is-open', open);
    var panel = document.getElementById(button.getAttribute('aria-controls'));
    if (panel) {
      panel.hidden = !open;
      // Opening grows the panel from 0 to its height (skipped under reduced motion).
      if (open && panel.animate && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        panel.animate(
          [
            { height: '0px', opacity: 0, overflow: 'hidden' },
            { height: panel.scrollHeight + 'px', opacity: 1, overflow: 'hidden' }
          ],
          { duration: 260, easing: 'cubic-bezier(0.2, 0.8, 0.2, 1)' }
        );
      }
    }
  }

  document.addEventListener('click', function (e) {
    var button = e.target.closest('.svlti-acc__toggle');
    if (!button) return;
    var accordion = button.closest('[data-svlti-accordion]');
    if (!accordion) return;
    var wasOpen = button.getAttribute('aria-expanded') === 'true';
    accordion.querySelectorAll('.svlti-acc__toggle[aria-expanded="true"]').forEach(function (b) {
      setOpen(b, false);
    });
    if (!wasOpen) setOpen(button, true);
  });

  // Search box from svlti_accordion_search(): hides items that do not match.
  document.addEventListener('input', function (e) {
    var input = e.target.closest('[data-svlti-acc-search]');
    if (!input) return;
    var targetId = input.getAttribute('data-svlti-acc-search');
    var accordion = document.getElementById(targetId);
    if (!accordion) return;
    var status = document.getElementById(targetId + '-status');
    var query = input.value.trim().toLowerCase();
    var matches = 0;

    accordion.querySelectorAll('[data-svlti-acc-item]').forEach(function (item) {
      var match = !query || item.textContent.toLowerCase().indexOf(query) !== -1;
      item.hidden = !match;
      if (match) matches++;
    });

    if (status) {
      status.textContent = !query ? '' :
        matches === 0 ? 'No results for "' + input.value.trim() + '". Try another word.' :
        matches + (matches === 1 ? ' result' : ' results');
    }
  });
})();
