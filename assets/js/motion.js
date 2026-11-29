/**
 * Motion layer (see v2/DESIGN.md, "Motion").
 *   - Scroll reveals: elements with [data-reveal] (or class "reveal") fade and rise once when
 *     they enter the viewport. Children of [data-reveal-stagger] (or class "reveal-stagger")
 *     do the same, staggered when several appear together.
 *   - A slim top progress bar while an internal link is loading.
 * Content is hidden only while <html> has the "js" class, which the head snippet in
 * inc/motion.php sets before paint (and never under prefers-reduced-motion), so visitors
 * without JS or with reduced motion always see everything. A 3 s fallback reveals all if the
 * observer never reports.
 */
(function () {
  var root = document.documentElement;
  if (!root.classList.contains('js')) {
    return;
  }

  /* ------------------------------------------------------------ Reveals */
  var items = [];
  document.querySelectorAll('[data-reveal], .reveal').forEach(function (el) {
    items.push(el);
  });
  document.querySelectorAll('[data-reveal-stagger], .reveal-stagger').forEach(function (group) {
    Array.prototype.forEach.call(group.children, function (el) {
      items.push(el);
    });
  });

  function show(el) {
    el.classList.add('is-revealed');
    // After the entrance, drop the reveal styles (and any stagger delay) so the element's own
    // hover transforms and transitions work again.
    var delay = parseFloat(el.style.transitionDelay) || 0;
    setTimeout(function () {
      el.classList.add('reveal-done');
      el.style.transitionDelay = '';
    }, delay + 700);
  }
  function showAll() {
    items.forEach(show);
    root.classList.add('motion-ready');
  }

  if (!('IntersectionObserver' in window)) {
    showAll();
  } else {
    var fired = false;
    var io = new IntersectionObserver(
      function (entries) {
        fired = true;
        var n = 0;
        entries.forEach(function (entry) {
          if (!entry.isIntersecting) {
            return;
          }
          var el = entry.target;
          io.unobserve(el);
          // Stagger cards that arrive together; capped so no card waits long.
          if (el.parentElement && el.parentElement.matches('[data-reveal-stagger], .reveal-stagger')) {
            el.style.transitionDelay = Math.min(n, 5) * 70 + 'ms';
            n++;
          }
          show(el);
        });
      },
      { rootMargin: '0px 0px -8% 0px', threshold: 0.01 },
    );
    items.forEach(function (el) {
      io.observe(el);
    });
    root.classList.add('motion-ready');
    setTimeout(function () {
      if (!fired) {
        io.disconnect();
        showAll();
      }
    }, 3000);
  }

  /* ------------------------------------------------- Navigation progress bar */
  var bar = null;
  function start() {
    if (!bar) {
      bar = document.createElement('div');
      bar.className = 'svlti-progress';
      bar.setAttribute('aria-hidden', 'true');
      document.body.appendChild(bar);
    }
    bar.classList.remove('is-loading');
    void bar.offsetWidth; // restart the animation
    bar.classList.add('is-loading');
  }

  document.addEventListener('click', function (e) {
    if (e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) {
      return;
    }
    var a = e.target.closest ? e.target.closest('a[href]') : null;
    if (!a || (a.target && a.target !== '_self') || a.hasAttribute('download')) {
      return;
    }
    var url;
    try {
      url = new URL(a.href, location.href);
    } catch (err) {
      return;
    }
    if (url.origin !== location.origin || !/^https?:$/.test(url.protocol)) {
      return;
    }
    // Same page with only a different #hash: no navigation, no bar.
    if (url.pathname === location.pathname && url.search === location.search && url.hash) {
      return;
    }
    if (/\.(pdf|zip|docx?|xlsx?|pptx?|jpe?g|png|webp)$/i.test(url.pathname)) {
      return;
    }
    start();
  });

  // Filter forms (GET) reload the same listing: show the bar, but skip the page fade, which
  // Chrome aborts for these submissions with a console error.
  var submitted = false;
  document.addEventListener('submit', function (e) {
    if (!e.defaultPrevented) {
      submitted = true;
      start();
    }
  });
  window.addEventListener('pageswap', function (e) {
    if (submitted && e.viewTransition) {
      e.viewTransition.ready.catch(function () {});
      e.viewTransition.finished.catch(function () {});
      e.viewTransition.skipTransition();
    }
  });

  // Back/forward cache restores the old page with the bar still showing.
  window.addEventListener('pageshow', function () {
    if (bar) {
      bar.classList.remove('is-loading');
    }
  });
})();
