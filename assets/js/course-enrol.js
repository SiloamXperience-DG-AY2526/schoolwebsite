/*
 * Course page: Enroll opens a native dialog element (showModal traps focus and closes on Escape).
 * The form iframe loads on first open. Backdrop click and the Close button also close it.
 * Without JavaScript the Enroll link simply opens the form in a new tab.
 */
(function () {
	document.querySelectorAll('[data-enrol-open]').forEach(function (trigger) {
		var dialog = document.getElementById(trigger.getAttribute('data-enrol-open'));
		if (!dialog || typeof dialog.showModal !== 'function') return;
		trigger.removeAttribute('target');
		trigger.setAttribute('role', 'button');
		trigger.addEventListener('click', function (event) {
			event.preventDefault();
			var frame = dialog.querySelector('iframe[data-src]');
			if (frame && !frame.getAttribute('src')) frame.setAttribute('src', frame.getAttribute('data-src'));
			dialog.showModal();
			// Start on the heading, not the form iframe, so Escape still closes the dialog.
			var heading = dialog.querySelector('.svlti-enrol-dialog__title');
			if (heading) heading.focus();
			document.documentElement.classList.add('svlti-dialog-open');
		});
		trigger.addEventListener('keydown', function (event) {
			if (event.key === ' ') { event.preventDefault(); trigger.click(); }
		});
		dialog.addEventListener('click', function (event) {
			if (event.target === dialog) dialog.close();
		});
		dialog.querySelectorAll('[data-enrol-close]').forEach(function (btn) {
			btn.addEventListener('click', function () { dialog.close(); });
		});
		dialog.addEventListener('close', function () {
			document.documentElement.classList.remove('svlti-dialog-open');
			trigger.focus();
		});
	});
})();
