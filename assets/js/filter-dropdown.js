// Shared "Filters" dropdown (course catalogue, blog highlights).
// Markup contract (all inside one wrapper):
//   [data-svlti-filter]              wrapper; clicks outside it close the panel
//   [data-svlti-filter-toggle]       button with aria-expanded, toggles the panel
//   [data-svlti-filter-panel]        the dropdown (hidden with the "hidden" class)
//   [data-svlti-filter-all]          "All" checkbox
//   [data-svlti-filter-option]       one checkbox per category
//   [data-svlti-filter-clear="a b"]  optional button: drops those query args and reloads
// Esc closes an open panel and returns focus to its button.
(function () {
  var wraps = document.querySelectorAll('[data-svlti-filter]');
  if (!wraps.length) return;

  function parts(wrap) {
    return {
      btn: wrap.querySelector('[data-svlti-filter-toggle]'),
      panel: wrap.querySelector('[data-svlti-filter-panel]'),
      all: wrap.querySelector('[data-svlti-filter-all]'),
      options: wrap.querySelectorAll('[data-svlti-filter-option]')
    };
  }

  function isOpen(wrap) {
    var panel = wrap.querySelector('[data-svlti-filter-panel]');
    return !!panel && !panel.classList.contains('hidden');
  }

  function setOpen(wrap, open, returnFocus) {
    var p = parts(wrap);
    if (!p.panel || !p.btn) return;
    p.panel.classList.toggle('hidden', !open);
    p.btn.setAttribute('aria-expanded', String(open));
    var svg = p.btn.querySelector('svg');
    if (svg) svg.style.transform = open ? 'rotate(180deg)' : '';
    if (!open && returnFocus) p.btn.focus();
  }

  function anyChecked(p) {
    return Array.prototype.some.call(p.options, function (cb) { return cb.checked; });
  }

  wraps.forEach(function (wrap) {
    var p = parts(wrap);

    if (p.btn) {
      p.btn.addEventListener('click', function () {
        setOpen(wrap, !isOpen(wrap), false);
      });
    }

    // "All" clears the categories; it cannot be unticked while nothing else is ticked.
    if (p.all) {
      p.all.addEventListener('change', function () {
        if (p.all.checked) {
          p.options.forEach(function (cb) { cb.checked = false; });
        } else if (!anyChecked(p)) {
          p.all.checked = true;
        }
      });
    }

    p.options.forEach(function (cb) {
      cb.addEventListener('change', function () {
        if (!p.all) return;
        if (cb.checked) p.all.checked = false;
        else if (!anyChecked(p)) p.all.checked = true;
      });
    });

    var clear = wrap.querySelector('[data-svlti-filter-clear]');
    if (clear) {
      clear.addEventListener('click', function () {
        if (p.all) p.all.checked = true;
        p.options.forEach(function (cb) { cb.checked = false; });
        var url = new URL(window.location.href);
        clear.getAttribute('data-svlti-filter-clear').split(/\s+/).forEach(function (name) {
          if (!name) return;
          url.searchParams.delete(name);
          url.searchParams.delete(name + '[]');
        });
        window.location.href = url.toString();
      });
    }
  });

  document.addEventListener('keydown', function (e) {
    if (e.key !== 'Escape') return;
    wraps.forEach(function (wrap) {
      if (isOpen(wrap)) {
        e.preventDefault();
        setOpen(wrap, false, true);
      }
    });
  });

  document.addEventListener('click', function (e) {
    wraps.forEach(function (wrap) {
      if (isOpen(wrap) && !wrap.contains(e.target)) setOpen(wrap, false, false);
    });
  });
})();
