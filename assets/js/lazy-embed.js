// Google Maps embed: click-to-load. Markup comes from svlti_render_map():
// <button data-svlti-embed-load data-src="…" data-title="…" hidden> inside [data-svlti-embed];
// the button is replaced by the iframe. (Google Form iframes use native loading="lazy".)
(function () {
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
