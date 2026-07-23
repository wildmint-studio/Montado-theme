/**
 * Why Cork page – accordion + scroll animations.
 *
 * @package natrul
 */
(function () {
	'use strict';

	/* ── Accordion ────────────────────────────────────────────────── */
	document.querySelectorAll('.wc-acc__q').forEach(function (btn) {
		btn.addEventListener('click', function () {
			var item     = btn.closest('.wc-acc');
			var answer   = item.querySelector('.wc-acc__a');
			var expanded = btn.getAttribute('aria-expanded') === 'true';

			// Close all others
			document.querySelectorAll('.wc-acc').forEach(function (other) {
				if (other === item) return;
				other.classList.remove('is-open');
				other.querySelector('.wc-acc__q').setAttribute('aria-expanded', 'false');
				other.querySelector('.wc-acc__a').hidden = true;
			});

			// Toggle this one
			if (expanded) {
				item.classList.remove('is-open');
				btn.setAttribute('aria-expanded', 'false');
				answer.hidden = true;
			} else {
				item.classList.add('is-open');
				btn.setAttribute('aria-expanded', 'true');
				answer.hidden = false;
			}
		});
	});

	/* ── Fade-up on scroll ────────────────────────────────────────── */
	if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

	var targets = document.querySelectorAll(
		'.wc-scroll__text, .wc-scroll__media, .wc-accordion-section__inner, .wc-compare__inner, .wc-cta__inner, .co-founder__text, .co-founder__image, .co-podcast__inner, .co-belief, .co-cta__inner'
	);

	if (!targets.length) return;

	var observer = new IntersectionObserver(function (entries) {
		entries.forEach(function (entry) {
			if (entry.isIntersecting) {
				entry.target.classList.add('is-visible');
				observer.unobserve(entry.target);
			}
		});
	}, { threshold: 0.15 });

	targets.forEach(function (el) {
		el.classList.add('wc-animate');
		observer.observe(el);
	});
})();
