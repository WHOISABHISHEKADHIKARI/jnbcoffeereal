(function () {
	'use strict';

	var header = document.querySelector('[data-jnb-header]');
	var menuButton = document.querySelector('[data-jnb-menu]');
	var mobilePanel = document.getElementById('mobile-menu');
	var pageY = 0;

	function setHeaderHeight() {
		if (header) {
			var adminH = document.body.classList.contains('admin-bar') ? (window.innerWidth < 783 ? 46 : 32) : 0;
			document.documentElement.style.setProperty('--header-h', (header.offsetHeight + adminH) + 'px');
		}
	}

	var ticking = false;
	function onScroll() {
		if (!ticking) {
			window.requestAnimationFrame(function () {
				if (header) header.classList.toggle('is-scrolled', window.scrollY > 24);
				setHeaderHeight();
				ticking = false;
			});
			ticking = true;
		}
	}

	function closeMenu() {
		document.body.style.top = '';
		if (mobilePanel) mobilePanel.classList.remove('is-open');
		if (menuButton) {
			menuButton.classList.remove('is-active');
			menuButton.setAttribute('aria-expanded', 'false');
		}
		document.body.classList.remove('mobile-menu-open');
		if (pageY) window.scrollTo(0, pageY);
	}

	function openMenu() {
		setHeaderHeight();
		pageY = window.scrollY;
		document.body.style.top = -pageY + 'px';
		document.body.classList.add('mobile-menu-open');
		if (mobilePanel) {
			mobilePanel.classList.add('is-open');
			mobilePanel.querySelector('.mobile-panel-scroll').scrollTop = 0;
		}
		if (menuButton) {
			menuButton.classList.add('is-active');
			menuButton.setAttribute('aria-expanded', 'true');
		}
	}

	if (menuButton && mobilePanel) {
		menuButton.addEventListener('click', function () {
			if (mobilePanel.classList.contains('is-open')) {
				closeMenu();
			} else {
				openMenu();
			}
		});
	}

	if (mobilePanel) {
		mobilePanel.addEventListener('click', function (e) {
			if (e.target === mobilePanel || e.target.classList.contains('mobile-panel-scroll')) {
				closeMenu();
			}
		});
		Array.prototype.forEach.call(mobilePanel.querySelectorAll('a'), function (link) {
			link.addEventListener('click', closeMenu);
		});
	}

	Array.prototype.forEach.call(document.querySelectorAll('[data-jnb-tabs]'), function (tabs) {
		var buttons = tabs.querySelectorAll('[data-tab]');
		var panels = tabs.querySelectorAll('[data-panel]');
		tabs.setAttribute('role', 'tablist');
		Array.prototype.forEach.call(buttons, function (button, i) {
			button.setAttribute('role', 'tab');
			button.addEventListener('click', function () {
				var target = button.getAttribute('data-tab');
				Array.prototype.forEach.call(buttons, function (item) {
					item.classList.toggle('is-active', item === button);
					item.setAttribute('aria-selected', item === button ? 'true' : 'false');
				});
				Array.prototype.forEach.call(panels, function (panel) {
					var isActive = panel.getAttribute('data-panel') === target;
					panel.classList.toggle('is-active', isActive);
					panel.setAttribute('role', 'tabpanel');
					panel.setAttribute('aria-hidden', isActive ? 'false' : 'true');
				});
			});
			button.addEventListener('keydown', function (e) {
				if (e.key === 'ArrowRight') { e.preventDefault(); buttons[(i + 1) % buttons.length].click(); buttons[(i + 1) % buttons.length].focus(); }
				if (e.key === 'ArrowLeft') { e.preventDefault(); buttons[(i - 1 + buttons.length) % buttons.length].click(); buttons[(i - 1 + buttons.length) % buttons.length].focus(); }
			});
		});
		buttons[0].setAttribute('aria-selected', 'true');
	});

	if ('IntersectionObserver' in window) {
		var observer = new IntersectionObserver(function (entries) {
			entries.forEach(function (entry) {
				if (entry.isIntersecting) {
					entry.target.classList.add('is-visible');
					observer.unobserve(entry.target);
				}
			});
		}, { threshold: 0.12 });
		Array.prototype.forEach.call(document.querySelectorAll('.reveal'), function (item) { observer.observe(item); });
	} else {
		Array.prototype.forEach.call(document.querySelectorAll('.reveal'), function (item) { item.classList.add('is-visible'); });
	}

	var breakpoint = window.matchMedia('(min-width: 921px)');
	breakpoint.addEventListener('change', function () {
		if (breakpoint.matches && mobilePanel && mobilePanel.classList.contains('is-open')) {
			closeMenu();
		}
	});

	Array.prototype.forEach.call(document.querySelectorAll('form[data-jnb-form]'), function (form) {
		var ux = window.jnbUX || {};
		var tsInput = form.querySelector('[data-jnb-ts]');
		var noticeArea = form.querySelector('.form-notice-area');
		var submitButton = form.querySelector('[type="submit"]');
		if (submitButton) { submitButton.setAttribute('data-label', submitButton.textContent); }
		if (tsInput) {
			tsInput.value = Date.now().toString();
		}
		var formLoaded = Date.now();
		function showNotice(message, type) {
			var msg = document.createElement('div');
			msg.className = 'form-notice' + (type ? ' ' + type : '');
			msg.setAttribute('role', 'alert');
			msg.textContent = message;
			if (noticeArea) {
				noticeArea.innerHTML = '';
				noticeArea.appendChild(msg);
			} else {
				form.parentElement.insertBefore(msg, form);
			}
			msg.scrollIntoView({ behavior: 'smooth', block: 'center' });
			return msg;
		}
		function setFieldState(field, invalid) {
			if (!field) return;
			field.setAttribute('aria-invalid', invalid ? 'true' : 'false');
			var label = field.closest ? field.closest('label') : null;
			if (label) { label.classList.toggle('has-error', !!invalid); }
		}
		form.addEventListener('submit', function (e) {
			if (Date.now() - formLoaded < 3000) {
				e.preventDefault();
				showNotice(ux.waitBeforeSubmit || 'Please wait a moment before sending the form.', 'error');
				return;
			}
			if (noticeArea) { noticeArea.innerHTML = ''; }
			var errors = [];
			var nameEl = form.querySelector('[name="name"]');
			var emailEl = form.querySelector('[name="email"]');
			var messageEl = form.querySelector('[name="message"]');
			var dateEl = form.querySelector('[name="event_date"][required]');
			var guestsEl = form.querySelector('[name="guests"][required]');
			var firstInvalid = null;
			Array.prototype.forEach.call(form.querySelectorAll('[aria-invalid="true"]'), function (field) { setFieldState(field, false); });
			if (nameEl && !nameEl.value.trim()) { errors.push(ux.nameRequired || 'Please enter your name.'); firstInvalid = firstInvalid || nameEl; setFieldState(nameEl, true); }
			if (nameEl && nameEl.value.length > 100) { errors.push(ux.nameTooLong || 'Name must be under 100 characters.'); firstInvalid = firstInvalid || nameEl; setFieldState(nameEl, true); }
			if (emailEl) {
				var ev = emailEl.value.trim();
				if (!ev) { errors.push(ux.emailRequired || 'Please enter your email address.'); firstInvalid = firstInvalid || emailEl; setFieldState(emailEl, true); }
				else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(ev)) { errors.push(ux.emailInvalid || 'Please enter a valid email address.'); firstInvalid = firstInvalid || emailEl; setFieldState(emailEl, true); }
			}
			if (dateEl && !dateEl.value) { errors.push(ux.dateRequired || 'Please choose a preferred date.'); firstInvalid = firstInvalid || dateEl; setFieldState(dateEl, true); }
			if (guestsEl && (!guestsEl.value || parseInt(guestsEl.value, 10) < 1)) { errors.push(ux.guestsRequired || 'Please enter the guest count.'); firstInvalid = firstInvalid || guestsEl; setFieldState(guestsEl, true); }
			if (messageEl && !messageEl.value.trim()) { errors.push(ux.messageRequired || 'Please write a short message.'); firstInvalid = firstInvalid || messageEl; setFieldState(messageEl, true); }
			if (messageEl && messageEl.value.length > 50000) { errors.push(ux.messageTooLong || 'Message must be under 50000 characters.'); firstInvalid = firstInvalid || messageEl; setFieldState(messageEl, true); }
			if (errors.length) {
				showNotice(errors.join(' '), 'error');
				if (firstInvalid) { firstInvalid.focus({ preventScroll: true }); }
				return;
			}
			e.preventDefault();
			var btn = submitButton || form.querySelector('[type="submit"]');
			if (btn) { btn.disabled = true; btn.textContent = ux.sending || 'Sending...'; }
			var data = new FormData(form);
			var endpoint = form.getAttribute('action');
			var fetchOpts = { method: 'POST', body: data, headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' } };
			fetch(endpoint, fetchOpts)
				.then(function (r) { return r.json(); })
				.then(function (res) {
					var msg = document.createElement('div');
					msg.className = 'form-notice' + (res.ok ? ' success' : ' error');
					msg.setAttribute('role', 'alert');
					msg.textContent = res.ok ? (form.getAttribute('data-success') || ux.defaultSuccess || 'Thank you!') : (res.message || form.getAttribute('data-error') || ux.defaultError || 'Something went wrong.');
					if (res.ok && res.message === 'saved_only') {
						msg.textContent = ux.savedOnly || 'Thank you! Your message has been received. Our team can view it in the admin dashboard.';
					}
					if (res.ok && res.reference) {
						var ref = document.createElement('small');
						var link = document.createElement('a');
						ref.appendChild(document.createElement('br'));
						ref.appendChild(document.createTextNode((ux.referenceLabel || 'Your reference') + ': ' + res.reference + ' - '));
						link.href = window.location.origin + '/verify/' + encodeURIComponent(res.reference) + '/';
						link.textContent = ux.verifyLabel || 'Verify';
						ref.appendChild(link);
						msg.appendChild(ref);
					}
					if (noticeArea) { noticeArea.appendChild(msg); } else { form.parentElement.insertBefore(msg, form); }
					if (res.ok) { form.reset(); }
					if (btn) { btn.disabled = false; btn.textContent = btn.getAttribute('data-label') || ux.defaultButton || 'Send Message'; }
					msg.scrollIntoView({ behavior: 'smooth', block: 'center' });
				})
				.catch(function () {
					var msg = document.createElement('div');
					msg.className = 'form-notice error';
					msg.setAttribute('role', 'alert');
					msg.textContent = form.getAttribute('data-error') || ux.defaultError || 'Something went wrong.';
					if (noticeArea) { noticeArea.appendChild(msg); } else { form.parentElement.insertBefore(msg, form); }
					if (btn) { btn.disabled = false; btn.textContent = btn.getAttribute('data-label') || ux.defaultButton || 'Send Message'; }
					msg.scrollIntoView({ behavior: 'smooth', block: 'center' });
				});
		});
	});

	setHeaderHeight();
	onScroll();
	window.addEventListener('scroll', onScroll, { passive: true });
	window.addEventListener('resize', setHeaderHeight);
	window.addEventListener('orientationchange', function () {
		setTimeout(setHeaderHeight, 100);
	});

	Array.prototype.forEach.call(document.querySelectorAll('.train-spotlight-enroll-card, .train-spotlight-lvl-enroll'), function (link) {
		link.addEventListener('click', function (e) {
			e.preventDefault();
			var course = link.getAttribute('data-course');
			var level = link.getAttribute('data-level');
			var form = document.getElementById('jnb-form');
			if (!form || !course) return;
			var sel = form.querySelector('select[name="course"]');
			if (sel) { sel.value = course; sel.style.outline = '2px solid var(--jnb-primary)'; setTimeout(function(){ sel.style.outline = ''; }, 1500); }
			var lvlInput = form.querySelector('input[name="level"]');
			if (lvlInput && level) { lvlInput.value = level; }
			var noticeArea = form.querySelector('.form-notice-area');
			if (noticeArea && level) {
				noticeArea.innerHTML = '<div class="form-notice" style="background:#fff3e6;color:#7a3a3a;border:1px solid #ecd0b8;">' + (ux.selectedLabel || 'Selected') + ': ' + course + ' - ' + level + '</div>';
			}
			setTimeout(function () { form.scrollIntoView({ behavior: 'smooth', block: 'center' }); }, 50);
		});
	});

	var backTop = document.querySelector('[data-jnb-back-to-top]');
	if (backTop) {
		var bttTicking = false;
		function onBttScroll() {
			if (!bttTicking) {
				window.requestAnimationFrame(function () {
					backTop.classList.toggle('is-visible', window.scrollY > 400);
					bttTicking = false;
				});
				bttTicking = true;
			}
		}
		window.addEventListener('scroll', onBttScroll, { passive: true });
		backTop.addEventListener('click', function () { window.scrollTo({ top: 0, behavior: 'smooth' }); });
	}
	})();
