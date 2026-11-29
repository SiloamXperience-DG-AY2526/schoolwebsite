// Third-party embeds (Google Form, Google Maps) only load when needed.
// - <iframe data-svlti-lazy-src="…">: gets its src when it comes near the viewport.
// - <button data-svlti-embed-load data-src="…" data-title="…">: click-to-load; the button is
//   replaced by the iframe. Markup comes from svlti_render_form() / svlti_render_map().
(function () {
  function load(frame) {
    var src = frame.getAttribute('data-svlti-lazy-src');
    if (!src) return;
    frame.removeAttribute('data-svlti-lazy-src');
    frame.src = src;
  }

  var frames = document.querySelectorAll('iframe[data-svlti-lazy-src]');
  if ('IntersectionObserver' in window) {
    var io = new IntersectionObserver(
      function (entries) {
        entries.forEach(function (entry) {
          if (!entry.isIntersecting) return;
          io.unobserve(entry.target);
          load(entry.target);
        });
      },
      { rootMargin: '400px 0px' },
    );
    frames.forEach(function (f) {
      io.observe(f);
    });
  } else {
    frames.forEach(load);
  }

  // Click-to-load buttons are hidden until this script runs (no-JS visitors get a <noscript> iframe).
  document.querySelectorAll('[data-svlti-embed-load][hidden]').forEach(function (b) {
    b.hidden = false;
  });

  document.addEventListener('click', function (e) {
    var button = e.target.closest('[data-svlti-embed-load]');
    if (!button) return;
    var frame = document.createElement('iframe');
    frame.src = button.getAttribute('data-src');
    frame.title = button.getAttribute('data-title') || '';
    frame.height = button.getAttribute('data-height') || '360';
    frame.style.cssText = 'border:0;width:100%';
    frame.setAttribute('referrerpolicy', 'no-referrer-when-downgrade');
    var slot = button.closest('[data-svlti-embed]') || button;
    slot.replaceWith(frame);
    frame.focus();
  });
})();
