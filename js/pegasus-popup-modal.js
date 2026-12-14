/**
 * Pegasus Popup: site-wide popup behavior.
 * Native <dialog>: Esc closes, focus stays inside while open and returns afterwards.
 */
(function () {
	'use strict';

	var dialog = document.getElementById('pegasus-popup-modal');
	if (!dialog || typeof dialog.showModal !== 'function') {
		return;
	}

	var hideDays = parseInt(dialog.getAttribute('data-hide-days'), 10) || 0;
	var delay = parseInt(dialog.getAttribute('data-delay'), 10) || 0;
	var storageKey = 'pegasusPopupHiddenUntil:' + (dialog.getAttribute('data-version') || '');
	var lastFocus = null;

	function isHidden() {
		if (!hideDays) {
			return false;
		}
		try {
			var until = parseInt(window.localStorage.getItem(storageKey), 10);
			return until && Date.now() < until;
		} catch (e) {
			return false;
		}
	}

	function rememberClosed() {
		if (!hideDays) {
			return;
		}
		try {
			window.localStorage.setItem(storageKey, String(Date.now() + hideDays * 86400000));
		} catch (e) {}
	}

	function open() {
		lastFocus = document.activeElement;
		dialog.showModal();
		document.documentElement.classList.add('pegasus-popup-open');
		var closeBtn = dialog.querySelector('.pegasus-popup-modal__close');
		if (closeBtn) {
			closeBtn.focus();
		}
	}

	function close() {
		if (dialog.open) {
			dialog.close();
		}
	}

	dialog.addEventListener('close', function () {
		document.documentElement.classList.remove('pegasus-popup-open');
		rememberClosed();
		if (lastFocus && typeof lastFocus.focus === 'function') {
			lastFocus.focus();
		}
	});

	// Close button.
	var closeButton = dialog.querySelector('.pegasus-popup-modal__close');
	if (closeButton) {
		closeButton.addEventListener('click', close);
	}

	// Click on the backdrop (outside the popup box) closes it.
	dialog.addEventListener('click', function (event) {
		if (event.target === dialog) {
			close();
		}
	});

	// Click-to-copy coupon code.
	function fallbackCopy(text) {
		var area = document.createElement('textarea');
		area.value = text;
		area.setAttribute('readonly', '');
		area.className = 'pegasus-popup-modal__sr-only';
		dialog.appendChild(area);
		area.select();
		var ok = false;
		try {
			ok = document.execCommand('copy');
		} catch (e) {}
		dialog.removeChild(area);
		return ok;
	}

	var copyBtn = dialog.querySelector('.pegasus-popup-modal__copy');
	if (copyBtn) {
		var original = copyBtn.textContent;
		var status = dialog.querySelector('.pegasus-popup-modal__sr-status');
		var timer = null;

		var showCopied = function () {
			var label = copyBtn.getAttribute('data-copied-label') || 'Copied!';
			copyBtn.textContent = label;
			copyBtn.classList.add('is-copied');
			if (status) {
				status.textContent = label;
			}
			window.clearTimeout(timer);
			timer = window.setTimeout(function () {
				copyBtn.textContent = original;
				copyBtn.classList.remove('is-copied');
				if (status) {
					status.textContent = '';
				}
			}, 2000);
		};

		copyBtn.addEventListener('click', function () {
			var text = copyBtn.getAttribute('data-copy-text') || '';
			if (!text) {
				return;
			}
			if (navigator.clipboard && window.isSecureContext) {
				navigator.clipboard.writeText(text).then(showCopied, function () {
					if (fallbackCopy(text)) {
						showCopied();
					}
				});
			} else if (fallbackCopy(text)) {
				showCopied();
			}
		});
	}

	if (!isHidden()) {
		window.setTimeout(open, delay);
	}
})();
