// Milestones page: opens a milestone in a native <dialog>.
// Esc closes it (built in) and focus stays inside while it is open.
// We add: close on backdrop click, previous / next, and focus back on the card.
(function () {
  var opener = null;
  var skipReturn = false;

  // Mark the card of the open milestone as the selected one.
  function markSelected(dialog) {
    var cards = document.querySelectorAll('[data-ms-open]');
    for (var i = 0; i < cards.length; i++) {
      if (dialog && cards[i].getAttribute('data-ms-open') === dialog.id) {
        cards[i].setAttribute('aria-current', 'true');
      } else {
        cards[i].removeAttribute('aria-current');
      }
    }
  }

  function openDialog(id, from) {
    var dialog = document.getElementById(id);
    if (!dialog || typeof dialog.showModal !== 'function') return;
    if (from) opener = from;
    dialog.showModal();
    markSelected(dialog);
    var close = dialog.querySelector('[data-ms-close]');
    if (close) close.focus();
  }

  document.addEventListener('click', function (e) {
    var card = e.target.closest('[data-ms-open]');
    if (card) {
      openDialog(card.getAttribute('data-ms-open'), card);
      return;
    }

    var closer = e.target.closest('[data-ms-close]');
    if (closer) {
      var box = closer.closest('dialog');
      if (box) box.close();
      return;
    }

    var step = e.target.closest('[data-ms-go]');
    if (step) {
      var current = step.closest('dialog');
      var target = step.getAttribute('data-ms-go');
      // Moving to another milestone: keep the original card as the place focus returns to.
      skipReturn = true;
      if (current) current.close();
      openDialog(target, null);
      var nextCard = document.querySelector('[data-ms-open="' + target + '"]');
      if (nextCard) opener = nextCard;
      return;
    }

    // A click on the backdrop lands on the <dialog> itself, not its inner box.
    if (e.target.matches('dialog.ms-dialog')) {
      e.target.close();
    }
  });

  // The close event does not bubble, so listen in the capture phase.
  document.addEventListener('close', function (e) {
    if (!e.target.matches || !e.target.matches('dialog.ms-dialog')) return;
    if (skipReturn) { skipReturn = false; return; }
    markSelected(null);
    if (opener) opener.focus({ preventScroll: true });
  }, true);

  // Missing or broken image: swap in the same "coming soon" box the cards use.
  document.addEventListener('error', function (e) {
    var img = e.target;
    if (!img || img.tagName !== 'IMG' || !img.closest('.ms-thumb, .ms-dialog__photo')) return;
    var box = img.parentNode;
    if (box.classList.contains('ms-thumb')) {
      box.classList.add('ms-thumb--empty');
      box.textContent = 'Photo coming soon';
    } else {
      box.parentNode.removeChild(box);
    }
  }, true);
})();
