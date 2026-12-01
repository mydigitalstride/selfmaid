/* SelfMaid one-pager: intro animation, carousels, quote tabs/forms, navigation. */
(function () {
	'use strict';

	var cfg = window.SelfMaid || {};
	var doc = document.documentElement;
	var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	function $(sel, ctx) { return (ctx || document).querySelector(sel); }
	function $$(sel, ctx) { return Array.prototype.slice.call((ctx || document).querySelectorAll(sel)); }

	/* ------------------------------------------------------------------
	 * Intro: foam bubbles fill the screen, then the gate swings open.
	 * ------------------------------------------------------------------ */
	function intro() {
		var el = $('.sm-intro');
		if (!el || !doc.classList.contains('sm-intro-active')) {
			if (el) { el.parentNode.removeChild(el); }
			return;
		}

		var doors = $$('.sm-intro__door', el);
		var done = false;
		var timers = [];

		function finish() {
			if (done) { return; }
			done = true;
			timers.forEach(clearTimeout);
			el.classList.add('is-filled', 'is-open');
			try { sessionStorage.setItem('selfmaidIntro', '1'); } catch (e) {}
			setTimeout(function () {
				doc.classList.remove('sm-intro-active');
				doc.classList.add('sm-no-intro');
				if (el.parentNode) { el.parentNode.removeChild(el); }
			}, reduceMotion ? 50 : 1400);
		}

		el.addEventListener('click', finish);
		document.addEventListener('keydown', function onKey(e) {
			if (e.key === 'Escape' || e.key === 'Enter' || e.key === ' ') {
				document.removeEventListener('keydown', onKey);
				finish();
			}
		});

		if (reduceMotion) {
			el.classList.add('is-foaming', 'is-filled');
			timers.push(setTimeout(finish, 900));
			return;
		}

		// Build a jittered grid of bubbles in viewport coordinates so the
		// foam is continuous across the seam, then split it between the doors.
		var W = window.innerWidth;
		var H = window.innerHeight;
		var half = W / 2;
		var cell = Math.max(46, Math.min(84, Math.round(Math.min(W, H) / 10)));
		var cols = Math.ceil(W / cell) + 1;
		var rows = Math.ceil(H / cell) + 1;
		var frags = [document.createDocumentFragment(), document.createDocumentFragment()];
		var fillTime = 1.35;

		for (var r = 0; r < rows; r++) {
			for (var c = 0; c < cols; c++) {
				var size = cell * (0.9 + Math.random() * 1.1);
				var x = c * cell + (Math.random() - 0.5) * cell * 0.7 - size / 2 + cell / 2;
				var y = r * cell + (Math.random() - 0.5) * cell * 0.7 - size / 2 + cell / 2;
				// Fill from the bottom up, like rising suds.
				var delay = (1 - (y + size / 2) / H) * fillTime + Math.random() * 0.25;
				var pops = Math.random() < 0.45;
				var pop = (Math.random() * 0.35).toFixed(2) + 's';
				[0, 1].forEach(function (side) {
					var left = side === 0 ? x : x - half;
					if (left > half || left + size < 0) { return; }
					var b = document.createElement('span');
					b.className = 'sm-bubble' + (pops ? ' pops' : '');
					b.style.cssText = 'width:' + size.toFixed(1) + 'px;height:' + size.toFixed(1) + 'px;left:' + left.toFixed(1) + 'px;top:' + y.toFixed(1) + 'px;--d:' + Math.max(0, delay).toFixed(2) + 's;--p:' + pop;
					frags[side].appendChild(b);
				});
				// A few tiny extra bubbles for texture.
				if (Math.random() < 0.35) {
					var s2 = cell * (0.25 + Math.random() * 0.3);
					var x2 = x + Math.random() * size;
					var y2 = y + Math.random() * size;
					var d2 = (1 - y2 / H) * fillTime + 0.2;
					[0, 1].forEach(function (side) {
						var l2 = side === 0 ? x2 : x2 - half;
						if (l2 > half || l2 + s2 < 0) { return; }
						var t = document.createElement('span');
						t.className = 'sm-bubble pops';
						t.style.cssText = 'width:' + s2.toFixed(1) + 'px;height:' + s2.toFixed(1) + 'px;left:' + l2.toFixed(1) + 'px;top:' + y2.toFixed(1) + 'px;z-index:2;--d:' + Math.max(0, d2).toFixed(2) + 's;--p:0s';
						frags[side].appendChild(t);
					});
				}
			}
		}
		doors[0].appendChild(frags[0]);
		doors[1].appendChild(frags[1]);

		// Sequence: foam rises → logo appears → gate swings open.
		requestAnimationFrame(function () {
			requestAnimationFrame(function () { el.classList.add('is-foaming'); });
		});
		timers.push(setTimeout(function () { el.classList.add('is-filled'); }, (fillTime + 0.45) * 1000));
		timers.push(setTimeout(finish, (fillTime + 1.6) * 1000));
	}

	/* ------------------------------------------------------------------
	 * Carousels (photo galleries + testimonials)
	 * ------------------------------------------------------------------ */
	function Carousel(el) {
		this.el = el;
		this.track = $('.sm-carousel__track', el);
		this.viewport = $('.sm-carousel__viewport', el);
		this.slides = $$('.sm-carousel__slide', el);
		this.dotsWrap = $('.sm-carousel__dots', el);
		this.index = 0;
		this.delay = parseInt(el.getAttribute('data-autoplay'), 10) || 0;
		this.paused = false;
		this.timer = null;
		this.init();
	}

	Carousel.prototype.perView = function () {
		var v = parseInt(getComputedStyle(this.el).getPropertyValue('--per-view'), 10);
		return v > 0 ? v : 1;
	};

	Carousel.prototype.max = function () {
		return Math.max(0, this.slides.length - this.perView());
	};

	Carousel.prototype.buildDots = function () {
		var self = this;
		var count = this.max() + 1;
		this.dotsWrap.innerHTML = '';
		this.el.classList.toggle('is-static', count <= 1);
		for (var i = 0; i < count; i++) {
			var b = document.createElement('button');
			b.type = 'button';
			b.setAttribute('role', 'tab');
			b.setAttribute('aria-label', 'Go to slide ' + (i + 1));
			b.addEventListener('click', (function (n) { return function () { self.go(n, true); }; })(i));
			this.dotsWrap.appendChild(b);
		}
	};

	Carousel.prototype.go = function (i, user) {
		var max = this.max();
		var pv = this.perView();
		if (i > max) { i = 0; }
		if (i < 0) { i = max; }
		this.index = i;
		this.track.style.transform = 'translateX(' + (-i * 100 / pv) + '%)';
		$$('button', this.dotsWrap).forEach(function (d, n) {
			d.setAttribute('aria-selected', n === i ? 'true' : 'false');
		});
		this.slides.forEach(function (s, n) {
			var visible = n >= i && n < i + pv;
			s.setAttribute('aria-hidden', visible ? 'false' : 'true');
			if ('inert' in s) { s.inert = !visible; }
		});
		if (user) { this.restart(); }
	};

	Carousel.prototype.restart = function () {
		var self = this;
		clearInterval(this.timer);
		if (!this.delay || reduceMotion || this.max() === 0) { return; }
		this.timer = setInterval(function () {
			if (!self.paused && !document.hidden && !doc.classList.contains('sm-intro-active')) {
				self.go(self.index + 1);
			}
		}, this.delay);
	};

	Carousel.prototype.init = function () {
		var self = this;
		var prev = $('.sm-carousel__btn--prev', this.el);
		var next = $('.sm-carousel__btn--next', this.el);
		if (prev) { prev.addEventListener('click', function () { self.go(self.index - 1, true); }); }
		if (next) { next.addEventListener('click', function () { self.go(self.index + 1, true); }); }

		this.el.addEventListener('mouseenter', function () { self.paused = true; });
		this.el.addEventListener('mouseleave', function () { self.paused = false; });
		this.el.addEventListener('focusin', function () { self.paused = true; });
		this.el.addEventListener('focusout', function () { self.paused = false; });
		this.el.addEventListener('keydown', function (e) {
			if (e.key === 'ArrowLeft') { self.go(self.index - 1, true); }
			if (e.key === 'ArrowRight') { self.go(self.index + 1, true); }
		});

		// Swipe.
		var startX = null;
		var startY = null;
		this.viewport.addEventListener('pointerdown', function (e) { startX = e.clientX; startY = e.clientY; });
		this.viewport.addEventListener('pointerup', function (e) {
			if (startX === null) { return; }
			var dx = e.clientX - startX;
			var dy = e.clientY - startY;
			startX = null;
			if (Math.abs(dx) > 40 && Math.abs(dx) > Math.abs(dy)) { self.go(self.index + (dx < 0 ? 1 : -1), true); }
		});
		this.viewport.addEventListener('pointercancel', function () { startX = null; });

		var lastPv = this.perView();
		window.addEventListener('resize', function () {
			var pv = self.perView();
			if (pv !== lastPv) {
				lastPv = pv;
				self.buildDots();
				self.go(Math.min(self.index, self.max()));
			}
		});

		this.buildDots();
		this.go(0);
		this.restart();
	};

	/* ------------------------------------------------------------------
	 * Quote form tabs
	 * ------------------------------------------------------------------ */
	function setTab(name, focus) {
		var tabs = $$('.sm-tabs__btn');
		tabs.forEach(function (t) {
			var on = t.getAttribute('data-tab') === name;
			t.setAttribute('aria-selected', on ? 'true' : 'false');
			t.tabIndex = on ? 0 : -1;
			var panel = document.getElementById(t.getAttribute('aria-controls'));
			if (panel) { panel.hidden = !on; }
			if (on && focus) { t.focus(); }
		});
	}

	function tabs() {
		var list = $$('.sm-tabs__btn');
		list.forEach(function (t, i) {
			t.addEventListener('click', function () { setTab(t.getAttribute('data-tab')); });
			t.addEventListener('keydown', function (e) {
				if (e.key === 'ArrowRight' || e.key === 'ArrowLeft') {
					var n = list[(i + (e.key === 'ArrowRight' ? 1 : list.length - 1)) % list.length];
					setTab(n.getAttribute('data-tab'), true);
				}
			});
		});
		// "Request a ... estimate" / hero links pick the matching form.
		$$('[data-quote-tab]').forEach(function (a) {
			a.addEventListener('click', function () { setTab(a.getAttribute('data-quote-tab')); });
		});
		// Deep links: /#quote-residential or /#quote-commercial
		var m = location.hash.match(/^#quote-(residential|commercial)$/);
		if (m) {
			setTab(m[1]);
			var q = document.getElementById('quote');
			if (q) { q.scrollIntoView(); }
		}
	}

	/* ------------------------------------------------------------------
	 * Quote form submit (AJAX with plain-POST fallback)
	 * ------------------------------------------------------------------ */
	function clearErrors(form) {
		$$('.sm-field.is-invalid', form).forEach(function (f) { f.classList.remove('is-invalid'); });
		$$('.sm-field__error', form).forEach(function (e) { e.parentNode.removeChild(e); });
	}

	function markError(form, name, msg) {
		var input = form.querySelector('[name="' + name + '"], [name="' + name + '[]"]');
		if (!input) { return; }
		var field = input.closest('.sm-field');
		field.classList.add('is-invalid');
		var span = document.createElement('span');
		span.className = 'sm-field__error';
		span.textContent = msg;
		field.appendChild(span);
	}

	function forms() {
		$$('form.sm-form').forEach(function (form) {
			var status = $('.sm-form__status', form);
			form.addEventListener('submit', function (e) {
				e.preventDefault();
				clearErrors(form);
				status.textContent = '';

				var firstBad = null;
				$$('input, select, textarea', form).forEach(function (input) {
					if (input.closest('.sm-form__hp') || input.type === 'hidden') { return; }
					if (!input.checkValidity()) {
						var label = input.closest('.sm-field').querySelector('label, legend');
						var name = label ? label.textContent.replace(/\s*\*$/, '') : 'This field';
						var msg = input.validity.typeMismatch ? 'Please enter a valid ' + name.toLowerCase() + '.' : name + ' is required.';
						if (!input.closest('.sm-field').classList.contains('is-invalid')) {
							markError(form, input.name.replace(/\[\]$/, ''), msg);
						}
						firstBad = firstBad || input;
					}
				});
				if (firstBad) { firstBad.focus(); return; }

				var data = new FormData(form);
				data.append('_ajax', '1');
				form.classList.add('is-sending');
				status.textContent = (cfg.i18n && cfg.i18n.sending) || 'Sending…';

				fetch(form.action, { method: 'POST', body: data, credentials: 'same-origin' })
					.then(function (r) { return r.json(); })
					.then(function (res) {
						form.classList.remove('is-sending');
						if (res && res.success) {
							var ok = document.createElement('p');
							ok.className = 'sm-notice sm-notice--ok';
							ok.setAttribute('role', 'status');
							ok.textContent = res.data.message;
							form.parentNode.replaceChild(ok, form);
							return;
						}
						status.textContent = (res && res.data && res.data.message) || cfg.i18n.error;
						var errs = (res && res.data && res.data.errors) || {};
						Object.keys(errs).forEach(function (k) { markError(form, k, errs[k]); });
					})
					.catch(function () {
						form.classList.remove('is-sending');
						status.textContent = (cfg.i18n && cfg.i18n.error) || 'Something went wrong.';
					});
			});
		});
	}

	/* ------------------------------------------------------------------
	 * Header bar, mobile menu, active section highlighting
	 * ------------------------------------------------------------------ */
	function nav() {
		var bar = $('[data-sm-bar]');
		var hero = $('.sm-hero');
		var toggle = $('.sm-bar__toggle');
		var menu = $('#sm-bar-nav');

		if (bar && hero && bar.classList.contains('sm-bar--floating') && 'IntersectionObserver' in window) {
			new IntersectionObserver(function (entries) {
				bar.classList.toggle('is-visible', !entries[0].isIntersecting);
			}, { rootMargin: '-80px 0px 0px 0px' }).observe(hero);
		}

		if (toggle && menu) {
			toggle.addEventListener('click', function () {
				var open = menu.classList.toggle('is-open');
				toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
			});
			menu.addEventListener('click', function (e) {
				if (e.target.closest('a')) {
					menu.classList.remove('is-open');
					toggle.setAttribute('aria-expanded', 'false');
				}
			});
		}

		// Highlight the menu item for the section in view.
		if (!('IntersectionObserver' in window)) { return; }
		var links = $$('.sm-menu a[href*="#"]');
		var map = {};
		links.forEach(function (a) {
			var id = a.getAttribute('href').split('#')[1];
			if (id && document.getElementById(id)) {
				(map[id] = map[id] || []).push(a);
			}
		});
		var io = new IntersectionObserver(function (entries) {
			entries.forEach(function (en) {
				if (!en.isIntersecting) { return; }
				links.forEach(function (a) { a.classList.remove('is-active'); });
				(map[en.target.id] || []).forEach(function (a) { a.classList.add('is-active'); });
			});
		}, { rootMargin: '-45% 0px -50% 0px' });
		Object.keys(map).forEach(function (id) { io.observe(document.getElementById(id)); });
	}

	function ready(fn) {
		if (document.readyState !== 'loading') { fn(); } else { document.addEventListener('DOMContentLoaded', fn); }
	}

	ready(function () {
		intro();
		$$('.sm-carousel').forEach(function (el) { new Carousel(el); });
		tabs();
		forms();
		nav();
	});
})();
