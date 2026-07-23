/**
 * Natrul Homepage Animations v2 — confirmed fixes applied
 *
 * Manifesto: word-safe character split with gradient wipe (Fix 3)
 * Warmth: 4-stage pin — text → amber → photo full-screen → photo DOWN + overlay FROM ABOVE (Fix 5)
 *
 * @package natrul
 */
( function () {
	'use strict';
	if ( window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches ) return;

	function runWhenDomReady( callback ) {
		if ( document.readyState === 'loading' ) {
			document.addEventListener( 'DOMContentLoaded', callback );
		} else {
			callback();
		}
	}

	runWhenDomReady( function () {
                if ( typeof gsap === 'undefined' || typeof ScrollTrigger === 'undefined' ) { return; }
                gsap.registerPlugin( ScrollTrigger );

                // ── Reading progress ────────────────────────────────────────────────
                const progressBar = document.getElementById( 'natrulProgress' );
                if ( progressBar ) {
                        window.addEventListener( 'scroll', () => {
                                const pct = window.scrollY / ( document.documentElement.scrollHeight - window.innerHeight );
                                progressBar.style.width = ( pct * 100 ).toFixed(2) + '%';
                        }, { passive: true } );
                }

                // ── MANIFESTO — word-safe character-by-character gradient wipe ──────
                //
                // FIX 3: split into WORDS first. Each word gets an inline-block wrapper
                // with white-space:nowrap — the browser can only break at spaces between
                // word wrappers, never inside one. Character spans live inside so the
                // gradient wipe still works character by character.
                //
                const pinWrap = document.getElementById( 'natrulManifestoPinWrap' );
                const sticky  = document.getElementById( 'natrulManifestoSticky' );
                const line1   = document.getElementById( 'natrulManifestoLine1' );
                const line2   = document.getElementById( 'natrulManifestoLine2' );

                if ( pinWrap && sticky && line1 ) {
                        const rawText = ( line1.textContent || line1.innerText ).trim().replace( /\s+/g, ' ' );
                        line1.innerHTML = '';
                        const chars = [];
                        const words  = rawText.split( ' ' );

                        words.forEach( ( word, wi ) => {
                                // Word wrapper — unbreakable unit
                                const wordEl = document.createElement( 'span' );
                                wordEl.style.cssText = 'display:inline-block; white-space:nowrap;';

                                // Character spans inside the word
                                for ( let j = 0; j < word.length; j++ ) {
                                        const ch = document.createElement( 'span' );
                                        ch.textContent = word[ j ];
                                        ch.style.cssText = 'opacity:0; display:inline;';
                                        wordEl.appendChild( ch );
                                        chars.push( ch );
                                }
                                line1.appendChild( wordEl );

                                // Space between words — its own span so it reveals with the wipe
                                if ( wi < words.length - 1 ) {
                                        const sp = document.createElement( 'span' );
                                        sp.textContent = ' ';
                                        sp.style.cssText = 'opacity:0; display:inline; white-space:pre;';
                                        line1.appendChild( sp );
                                        chars.push( sp );
                                }
                        } );

                        // GRADIENT WIPE TUNING
                        // duration = step × 8  →  ~8 chars mid-fade at any scroll position = gradient band
                        const REVEAL_START = 0.04;
                        const REVEAL_END   = 0.65;
                        const step         = ( REVEAL_END - REVEAL_START ) / chars.length;
                        const duration     = step * 8;

                        const tl = gsap.timeline( {
                                scrollTrigger: {
                                        trigger: pinWrap, start: 'top top', end: 'bottom bottom',
                                        scrub: 0.9,
                                        pin: sticky, anticipatePin: 1, invalidateOnRefresh: true,
                                },
                        } );

                        chars.forEach( ( ch, i ) => {
                                tl.to( ch, { opacity: 1, duration: duration, ease: 'none' }, REVEAL_START + i * step );
                        } );

                        // Line 1 exits upward — after last char is fully visible (not a fixed 0.74)
                        const line1RevealEnd = REVEAL_START + ( chars.length - 1 ) * step + duration;
                        const line1ExitStart = line1RevealEnd + 0.04;
                        tl.to( line1, { opacity: 0, y: -28, duration: 0.09 }, line1ExitStart );

                        // Line 2 — same step + duration as line 1 so both sentences scroll in at the same rate
                        if ( line2 ) {
                                const line2Chars = [];

                                function buildLine2Chars( srcNode, tgtNode ) {
                                        srcNode.childNodes.forEach( function ( child ) {
                                                if ( child.nodeType === Node.TEXT_NODE ) {
                                                        const l2words = child.textContent.split( ' ' );
                                                        l2words.forEach( function ( word, wi ) {
                                                                if ( word.length > 0 ) {
                                                                        const wordEl = document.createElement( 'span' );
                                                                        wordEl.style.cssText = 'display:inline-block; white-space:nowrap;';
                                                                        for ( let j = 0; j < word.length; j++ ) {
                                                                                const ch = document.createElement( 'span' );
                                                                                ch.textContent = word[ j ];
                                                                                ch.style.cssText = 'opacity:0; display:inline;';
                                                                                wordEl.appendChild( ch );
                                                                                line2Chars.push( ch );
                                                                        }
                                                                        tgtNode.appendChild( wordEl );
                                                                }
                                                                if ( wi < l2words.length - 1 ) {
                                                                        const sp = document.createElement( 'span' );
                                                                        sp.textContent = ' ';
                                                                        sp.style.cssText = 'opacity:0; display:inline; white-space:pre;';
                                                                        tgtNode.appendChild( sp );
                                                                        line2Chars.push( sp );
                                                                }
                                                        } );
                                                } else if ( child.nodeType === Node.ELEMENT_NODE ) {
                                                        const newEl = document.createElement( child.tagName.toLowerCase() );
                                                        tgtNode.appendChild( newEl );
                                                        buildLine2Chars( child, newEl );
                                                }
                                        } );
                                }

                                // Clone original content, clear, rebuild with char spans
                                const tempDiv = document.createElement( 'div' );
                                line2.childNodes.forEach( function ( n ) { tempDiv.appendChild( n.cloneNode( true ) ); } );
                                line2.innerHTML = '';
                                line2.style.opacity = '1'; // container visible — chars start at opacity 0
                                buildLine2Chars( tempDiv, line2 );

                                // Same step + duration as line 1 (same scroll distance per character).
                                const line1ExitEnd = line1ExitStart + 0.09;
                                const L2_START     = line1ExitEnd + 0.05;

                                line2Chars.forEach( function ( ch, i ) {
                                        tl.fromTo( ch,
                                                { opacity: 0, color: '#92743a' },
                                                { opacity: 1, color: '#1a1610', duration: duration, ease: 'none' },
                                                L2_START + i * step
                                        );
                                } );

                                // Hold on the last line before the section unpins (extra scroll, no motion)
                                const line2RevealEnd = line2Chars.length
                                        ? L2_START + ( line2Chars.length - 1 ) * step + duration
                                        : L2_START;
                                const HOLD_AT_END = 0.44;
                                tl.to( {}, { duration: HOLD_AT_END }, line2RevealEnd );
                        }

                } // ── end manifesto block ─────────────────────────────────────────

                // ── WARMTH SPLIT-SCREEN — 4-stage pin ──────────────────────────────
                //
                // FIX 5: correct stage order and photo direction.
                //
                // Stage 1 (0.04–0.26)  Text lines fade in and rise up
                // Stage 2 (0.26–0.46)  Background shifts dark → amber, text turns dark
                // Stage 3 (0.44–0.56)  Product photo fades in full-screen, text fades out
                // Stage 4 (0.50–~1.0)  Photo parallaxes DOWN (yPercent 0→55), overlay
                //                       slides in slower; hold before unpin
                //
                // End state: overlay fills top ~58%, amber photo peeks below.
                //
                const warmthPinWrap = document.getElementById( 'natrulWarmthPinWrap' );
                const warmthSticky  = document.getElementById( 'natrulWarmthSticky' );
                const warmthBg      = document.getElementById( 'natrulWarmthBg' );
                const warmthBgImg   = document.getElementById( 'natrulWarmthBgImg' );
                const warmthLine1   = document.getElementById( 'natrulWarmthLine1' );
                const warmthLine2   = document.getElementById( 'natrulWarmthLine2' );
                const warmthOverlay = document.getElementById( 'natrulWarmthOverlay' );

                if ( warmthPinWrap && warmthSticky && warmthBg ) {

                        // Initial states — photo in-place but invisible; overlay off-screen above
                        if ( warmthBgImg )   gsap.set( warmthBgImg,   { opacity: 0, yPercent: 0 } );
                        if ( warmthOverlay ) gsap.set( warmthOverlay, { yPercent: -100, opacity: 0 } );

                        const wTl = gsap.timeline( {
                                scrollTrigger: {
                                        trigger: warmthPinWrap,
                                        start: 'top top', end: 'bottom bottom',
                                        scrub: 1,
                                        pin: warmthSticky,
                                        anticipatePin: 1,
                                        invalidateOnRefresh: true,
                                },
                        } );

                        // Stage 1: text lines appear
                        wTl.to( warmthLine1, { opacity: 1, y: 0, duration: 0.16 }, 0.04 );
                        wTl.to( warmthLine2, { opacity: 1, y: 0, duration: 0.16 }, 0.14 );

                        // Stage 2: bg shifts dark → amber, text colour turns dark
                        wTl.to( warmthBg,                    { backgroundColor: '#92743a', duration: 0.18 }, 0.28 );
                        wTl.to( [ warmthLine1, warmthLine2 ], { color: '#1a1610',           duration: 0.14 }, 0.30 );

                        // Stage 3: photo fades in full-screen over the amber, text exits
                        if ( warmthBgImg ) wTl.to( warmthBgImg,                  { opacity: 1, duration: 0.14 }, 0.44 );
                        wTl.to( [ warmthLine1, warmthLine2 ],                     { opacity: 0, duration: 0.10 }, 0.46 );

                        // Stage 4: image stays fixed; overlay slides in from above
                        if ( warmthOverlay ) wTl.to( warmthOverlay, { yPercent: 0, opacity: 1, duration: 0.45, ease: 'power2.out',
                                onComplete: function () { warmthOverlay.classList.add( 'is-visible' ); }
                        }, 0.52 );
                        // Hold final frame so "Goodbye, blue light" stays readable longer before scroll exits
                        if ( warmthOverlay ) wTl.to( warmthOverlay, { opacity: 1, duration: 0.28, ease: 'none' }, 0.97 );
                }

                // ── Scroll reveals (IntersectionObserver) ───────────────────────────
                const sel = '[data-animate="fade-up"],.natrul-icon-item,.natrul-testi-card,.natrul-glance-item';
                const obs = new IntersectionObserver( entries => {
                        entries.forEach( e => {
                                if ( e.isIntersecting ) { e.target.classList.add( 'is-visible' ); obs.unobserve( e.target ); }
                        } );
                }, { threshold: 0.1, rootMargin: '0px 0px -40px 0px' } );
                document.querySelectorAll( sel ).forEach( ( el ) => {
                        const siblings = Array.from( el.parentElement.querySelectorAll( sel ) );
                        el.style.transitionDelay = ( siblings.indexOf( el ) * 0.1 ) + 's';
                        obs.observe( el );
                } );

                // ── Starburst pause off-screen ──────────────────────────────────────
                const sb = document.querySelector( '.natrul-starburst' );
                if ( sb ) {
                        new IntersectionObserver( e => {
                                sb.style.animationPlayState = e[0].isIntersecting ? 'running' : 'paused';
                        } ).observe( sb );
                }

		window.addEventListener( 'load', () => ScrollTrigger.refresh() );
	} );
} )();
