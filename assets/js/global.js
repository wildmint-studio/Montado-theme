/**
 * Natrul Global JS
 * Nav scroll state, FAQ accordion
 * No GSAP dependency — vanilla only
 *
 * @package natrul
 */

( function () {

	'use strict';

	function runWhenDomReady( callback ) {
		if ( document.readyState === 'loading' ) {
			document.addEventListener( 'DOMContentLoaded', callback );
		} else {
			callback();
		}
	}

	runWhenDomReady( function () {

		// ── Nav: add is-scrolled class ────────────────────────────────────
		const nav = document.getElementById( 'natrulNav' );
		if ( nav ) {
			function syncNavScrollState() {
				nav.classList.toggle( 'is-scrolled', window.scrollY > 60 );
			}

			syncNavScrollState();
			window.addEventListener( 'scroll', syncNavScrollState, { passive: true } );
		}

		// ── Mobile menu ───────────────────────────────────────────────────
		const burger     = document.getElementById( 'natrulBurger' );
		const mobileMenu = document.getElementById( 'natrulMobileMenu' );
		const closeBtn   = document.getElementById( 'natrulMobileClose' );

		function openMenu() {
			if ( ! burger || ! mobileMenu ) return;
			burger.classList.add( 'is-open' );
			burger.setAttribute( 'aria-expanded', 'true' );
			mobileMenu.classList.add( 'is-open' );
			mobileMenu.setAttribute( 'aria-hidden', 'false' );
			document.body.style.overflow = 'hidden';
		}

		function closeMenu() {
			if ( ! burger || ! mobileMenu ) return;
			burger.classList.remove( 'is-open' );
			burger.setAttribute( 'aria-expanded', 'false' );
			mobileMenu.classList.remove( 'is-open' );
			mobileMenu.setAttribute( 'aria-hidden', 'true' );
			document.body.style.overflow = '';
		}

		if ( burger ) { burger.addEventListener( 'click', openMenu ); }
		if ( closeBtn ) { closeBtn.addEventListener( 'click', closeMenu ); }

		// Close on link click
		if ( mobileMenu ) {
			mobileMenu.querySelectorAll( 'a' ).forEach( function ( link ) {
				link.addEventListener( 'click', closeMenu );
			} );
		}

		// Close on Escape key
		document.addEventListener( 'keydown', function ( e ) {
			if ( e.key === 'Escape' ) { closeMenu(); }
		} );

		// FAQ Accordion (Interactivity API fallback) ────────────────────
		// Works with .natrul-faq-item > button.natrul-faq-question structure
		const faqItems = document.querySelectorAll( '.natrul-faq-item' );

		faqItems.forEach( function ( item ) {
			const btn    = item.querySelector( '.natrul-faq-question' );
			const answer = item.querySelector( '.natrul-faq-answer' );
			if ( ! btn || ! answer ) return;

			// Set initial ARIA state (CSS handles display via .is-open class)
			btn.setAttribute( 'aria-expanded', 'false' );
			answer.setAttribute( 'aria-hidden', 'true' );

			btn.addEventListener( 'click', function () {
				var isOpen = item.classList.contains( 'is-open' );

				// Close all
				faqItems.forEach( function ( other ) {
					var otherBtn    = other.querySelector( '.natrul-faq-question' );
					var otherAnswer = other.querySelector( '.natrul-faq-answer' );
					other.classList.remove( 'is-open' );
					if ( otherBtn )  otherBtn.setAttribute( 'aria-expanded', 'false' );
					if ( otherAnswer ) otherAnswer.setAttribute( 'aria-hidden', 'true' );
				} );

				// Open clicked if it was closed
				if ( ! isOpen ) {
					item.classList.add( 'is-open' );
					btn.setAttribute( 'aria-expanded', 'true' );
					answer.setAttribute( 'aria-hidden', 'false' );
				}
			} );
		} );

		// ── FAQ Category Nav (homepage pattern + questions page) ──────
		var faqCatBtns = document.querySelectorAll( '.natrul-faq-cat-btn' );
		var faqCatIds  = [ 'cork', 'install', 'durability', 'comfort', 'care', 'shipping', 'returns' ];

		faqCatBtns.forEach( function ( btn ) {
			btn.addEventListener( 'click', function () {
				faqCatBtns.forEach( function ( b ) { b.classList.remove( 'is-active' ); } );
				btn.classList.add( 'is-active' );
				var target = document.getElementById( 'cat-' + btn.dataset.cat );
				if ( target ) target.scrollIntoView( { behavior: 'smooth', block: 'start' } );
			} );
		} );

		if ( faqCatBtns.length ) {
			window.addEventListener( 'scroll', function () {
				faqCatIds.forEach( function ( cat ) {
					var el = document.getElementById( 'cat-' + cat );
					if ( ! el ) return;
					var rect = el.getBoundingClientRect();
					if ( rect.top <= 130 && rect.bottom > 130 ) {
						faqCatBtns.forEach( function ( b ) { b.classList.remove( 'is-active' ); } );
						var active = document.querySelector( '.natrul-faq-cat-btn[data-cat="' + cat + '"]' );
						if ( active ) active.classList.add( 'is-active' );
					}
				} );
			}, { passive: true } );
		}

		// ── Questions page template (.nq-*): accordions + category tabs ─
		// Loaded here (not only product.js) so behaviour works even when
		// is_page_template( 'page-questions.php' ) does not match the page.
		const nqItems = document.querySelectorAll( '.nq-item' );
		nqItems.forEach( function ( item ) {
			const btn  = item.querySelector( '.nq-item__q' );
			const body = item.querySelector( '.nq-item__a' );
			if ( ! btn || ! body ) return;

			btn.addEventListener( 'click', function () {
				const isOpen = item.classList.contains( 'is-open' );

				nqItems.forEach( function ( other ) {
					const ob = other.querySelector( '.nq-item__q' );
					const oa = other.querySelector( '.nq-item__a' );
					other.classList.remove( 'is-open' );
					if ( ob ) ob.setAttribute( 'aria-expanded', 'false' );
					if ( oa ) oa.setAttribute( 'hidden', '' );
				} );

				if ( ! isOpen ) {
					item.classList.add( 'is-open' );
					btn.setAttribute( 'aria-expanded', 'true' );
					body.removeAttribute( 'hidden' );
				}
			} );
		} );

		const nqTabs = document.querySelectorAll( '.nq-tab' );
		const nqCats = [ 'cork', 'install', 'durability', 'comfort', 'care', 'shipping', 'returns' ];

		nqTabs.forEach( function ( tab ) {
			tab.addEventListener( 'click', function () {
				if ( ! tab.dataset.cat ) { return; }
				nqTabs.forEach( function ( t ) { t.classList.remove( 'is-active' ); } );
				tab.classList.add( 'is-active' );
				const target = document.getElementById( 'cat-' + tab.dataset.cat );
				if ( target ) {
					const top = target.getBoundingClientRect().top + window.scrollY - 110;
					window.scrollTo( { top: top, behavior: 'smooth' } );
				}
			} );
		} );

		if ( nqTabs.length ) {
			window.addEventListener( 'scroll', function () {
				nqCats.forEach( function ( cat ) {
					const el = document.getElementById( 'cat-' + cat );
					if ( ! el ) return;
					const rect = el.getBoundingClientRect();
					if ( rect.top <= 130 && rect.bottom > 130 ) {
						nqTabs.forEach( function ( t ) { t.classList.remove( 'is-active' ); } );
						const active = document.querySelector( '.nq-tab[data-cat="' + cat + '"]' );
						if ( active ) active.classList.add( 'is-active' );
					}
				} );
			}, { passive: true } );
		}

		if ( window.location.hash && window.location.hash.indexOf( '#cat-' ) === 0 ) {
			const target = document.querySelector( window.location.hash );
			const cat = window.location.hash.replace( '#cat-', '' );
			const active = document.querySelector( '.nq-tab[data-cat="' + cat + '"]' );
			if ( target ) {
				window.setTimeout( function () {
					const top = target.getBoundingClientRect().top + window.scrollY - 110;
					window.scrollTo( { top: top, behavior: 'smooth' } );
				}, 80 );
			}
			if ( active ) {
				nqTabs.forEach( function ( t ) { t.classList.remove( 'is-active' ); } );
				active.classList.add( 'is-active' );
			}
		}

	} );

	/* ── Hero video lightbox ──────────────────────────────────────────────── */
	runWhenDomReady( function () {
		var cfg = window.natrulHeroVideo;
		if ( ! cfg || ! cfg.thumb || ! cfg.embed ) return;

		var hero = document.getElementById( 'natrulHero' );
		if ( ! hero ) return;

		// Build thumbnail button
		var btn = document.createElement( 'button' );
		btn.className = 'natrul-hero__video-thumb js-natrul-video-open';
		btn.setAttribute( 'aria-label', 'Watch the film' );
		btn.setAttribute( 'data-video', cfg.embed );
		btn.innerHTML = '<img src="' + cfg.thumb + '" alt="" loading="lazy" width="280" height="158">'
			+ '<span class="natrul-hero__video-play" aria-hidden="true">'
			+ '<svg viewBox="0 0 24 24" fill="currentColor" width="20" height="20"><path d="M8 5v14l11-7z"/></svg>'
			+ '</span>';

		// Build lightbox
		var lightbox = document.createElement( 'div' );
		lightbox.className = 'natrul-video-lightbox';
		lightbox.id = 'natrulVideoLightbox';
		lightbox.setAttribute( 'aria-hidden', 'true' );
		lightbox.setAttribute( 'role', 'dialog' );
		lightbox.innerHTML = '<button class="natrul-video-lightbox__close js-natrul-video-close" aria-label="Close video">'
			+ '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" width="24" height="24"><path d="M18 6L6 18M6 6l12 12"/></svg>'
			+ '</button>'
			+ '<div class="natrul-video-lightbox__inner">'
			+ '<iframe id="natrulVideoFrame" src="" allow="autoplay; fullscreen" allowfullscreen style="position:absolute;inset:0;width:100%;height:100%;border:0;"></iframe>'
			+ '</div>';

		// Insert button before scroll hint
		var scrollHint = hero.querySelector( '.natrul-hero__scroll-hint' );
		if ( scrollHint ) {
			hero.insertBefore( btn, scrollHint );
		} else {
			hero.appendChild( btn );
		}

		// Append lightbox to hero
		hero.appendChild( lightbox );

		// Show button when hero is visible
		var obs = new IntersectionObserver( function( entries ) {
			entries.forEach( function( e ) {
				btn.classList.toggle( 'is-visible', e.isIntersecting );
			} );
		}, { threshold: 0.1 } );
		obs.observe( hero );

		var frame = document.getElementById( 'natrulVideoFrame' );

		btn.addEventListener( 'click', function () {
			var embedSrc = cfg.embed.includes( 'cloudflarestream' )
				? cfg.embed + '?autoplay=true&muted=false&controls=true&preload=auto'
				: cfg.embed;
			frame.src = embedSrc;
			lightbox.classList.add( 'is-open' );
			lightbox.setAttribute( 'aria-hidden', 'false' );
			document.body.style.overflow = 'hidden';
		} );

		function closeLight() {
			lightbox.classList.remove( 'is-open' );
			lightbox.setAttribute( 'aria-hidden', 'true' );
			frame.src = '';
			document.body.style.overflow = '';
		}

		lightbox.querySelector( '.js-natrul-video-close' ).addEventListener( 'click', closeLight );
		lightbox.addEventListener( 'click', function ( e ) { if ( e.target === lightbox ) closeLight(); } );
		document.addEventListener( 'keydown', function ( e ) {
			if ( e.key === 'Escape' && lightbox.classList.contains( 'is-open' ) ) closeLight();
		} );
	} );

} )();

// ── Email reveal (ROT13 obfuscation) ─────────────────────────────────
( function () {
	'use strict';
	function rot13( s ) {
		return s.replace( /[a-zA-Z]/g, function ( c ) {
			return String.fromCharCode(
				( c <= 'Z' ? 90 : 122 ) >= ( c = c.charCodeAt(0) + 13 ) ? c : c - 26
			);
		} );
	}
	document.addEventListener( 'click', function ( e ) {
		var el = e.target.closest( '.natrul-email-reveal' );
		if ( ! el ) { return; }
		e.preventDefault();
		var email = rot13( el.dataset.rot );
		el.textContent = email;
		el.href = 'mailto:' + email;
		el.classList.remove( 'natrul-email-reveal' );
	} );
} )();

// ── Anti-scrape contact links ─────────────────────────────────────────
( function () {
	'use strict';
	document.addEventListener( 'click', function ( e ) {
		var el = e.target.closest( '.natrul-anti-scrape' );
		if ( ! el ) { return; }
		e.preventDefault();
		if ( el.classList.contains( 'natrul-anti-scrape--tel' ) ) {
			window.location.href = 'tel:+' + el.dataset.p;
		} else if ( el.classList.contains( 'natrul-anti-scrape--wa' ) ) {
			window.open( 'https://wa.me/' + el.dataset.p, '_blank', 'noopener,noreferrer' );
		} else {
			window.location.href = 'mailto:' + el.dataset.u + '@' + el.dataset.d;
		}
	} );
} )();

// ── Contact form AJAX ─────────────────────────────────────────────────
( function () {
	'use strict';

	var form = document.querySelector( '.natrul-contact-form' );
	if ( ! form ) { return; }

	var btn        = form.querySelector( '[type="submit"]' );
	var msgEl      = form.querySelector( '.natrul-form-message' );

	if ( ! msgEl ) {
		msgEl = document.createElement( 'p' );
		msgEl.className = 'natrul-form-message';
		form.appendChild( msgEl );
	}

	form.addEventListener( 'submit', function ( e ) {
		e.preventDefault();

		btn.disabled    = true;
		btn.textContent = 'Sending…';
		msgEl.textContent = '';
		msgEl.className   = 'natrul-form-message';

		var data = new FormData( form );
		data.append( 'action', 'natrul_contact' );
		data.append( 'nonce',  natrul_ajax.contact_nonce );

		fetch( natrul_ajax.url, { method: 'POST', body: data } )
			.then( function ( r ) { return r.json(); } )
			.then( function ( res ) {
				if ( res.success ) {
					msgEl.textContent = 'Message sent. We will be in touch.';
					msgEl.classList.add( 'natrul-form-message--ok' );
					form.reset();
				} else {
					msgEl.textContent = res.data.message || 'Something went wrong.';
					msgEl.classList.add( 'natrul-form-message--err' );
				}
			} )
			.catch( function () {
				msgEl.textContent = 'Network error. Please try again.';
				msgEl.classList.add( 'natrul-form-message--err' );
			} )
			.finally( function () {
				btn.disabled    = false;
				btn.textContent = 'Send message';
			} );
	} );
} )();

// ── Newsletter signup AJAX (Brevo) ────────────────────────────────────
( function () {
	'use strict';

	var wrap  = document.querySelector( '.natrul-footer__newsletter-form' );
	if ( ! wrap ) { return; }

	var input  = wrap.querySelector( 'input[type="email"]' );
	var btn    = wrap.querySelector( 'button' );
	var msgEl  = wrap.parentElement.querySelector( '.natrul-newsletter-message' );

	if ( ! msgEl ) {
		msgEl = document.createElement( 'p' );
		msgEl.className = 'natrul-newsletter-message';
		wrap.parentElement.appendChild( msgEl );
	}

	btn.addEventListener( 'click', function () {
		var email = input.value.trim();
		if ( ! email ) { return; }

		btn.disabled    = true;
		btn.textContent = '…';
		msgEl.textContent = '';
		msgEl.className   = 'natrul-newsletter-message';

		var data = new FormData();
		data.append( 'action', 'natrul_newsletter' );
		data.append( 'nonce',  natrul_ajax.newsletter_nonce );
		data.append( 'email',  email );

		fetch( natrul_ajax.url, { method: 'POST', body: data } )
			.then( function ( r ) { return r.json(); } )
			.then( function ( res ) {
				if ( res.success ) {
					msgEl.textContent = "You're on the list.";
					msgEl.classList.add( 'natrul-newsletter-message--ok' );
					input.value = '';
				} else {
					msgEl.textContent = res.data.message || 'Something went wrong.';
					msgEl.classList.add( 'natrul-newsletter-message--err' );
				}
			} )
			.catch( function () {
				msgEl.textContent = 'Network error. Please try again.';
				msgEl.classList.add( 'natrul-newsletter-message--err' );
			} )
			.finally( function () {
				btn.disabled    = false;
				btn.textContent = 'Get Updates';
			} );
	} );
} )();
