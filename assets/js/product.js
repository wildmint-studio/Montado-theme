/**
 * Natrul Product Page JS
 * - Thumbnail gallery switcher
 * - Accordion open/close
 * - Variable installation toggle
 * - Multi-room area calculator with pack pricing
 * - Cart count badge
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
		const thumbs = document.querySelectorAll( '.natrul-product-gallery__thumb' );
		let mainImg = document.getElementById( 'natrulMainImg' );

		function ensureMainImage() {
			const mainWrap = document.querySelector( '.natrul-product-gallery__main' );

			if ( mainImg || ! mainWrap ) {
				return mainImg;
			}

			mainImg = document.createElement( 'img' );
			mainImg.id = 'natrulMainImg';
			mainImg.className = 'natrul-product-gallery__main-img';
			mainImg.alt = document.querySelector( '.natrul-product-info__name' )?.textContent?.trim() || '';
			mainWrap.innerHTML = '';
			mainWrap.appendChild( mainImg );

			return mainImg;
		}

		function setMainImage( src, srcset, fallback ) {
			const image = ensureMainImage();

			if ( ! image || ! src ) {
				return;
			}

			image.style.opacity = '0';

			setTimeout( function () {
				image.srcset = srcset || '';
				image.src = src;
				image.dataset.fallback = fallback || src;
				image.style.opacity = '1';
			}, 120 );
		}

		function promoteActiveThumb() {
			const activeThumb = document.querySelector( '.natrul-product-gallery__thumb.is-active' ) || thumbs[0];

			if ( ! activeThumb ) {
				return;
			}

			setMainImage(
				activeThumb.dataset.full,
				activeThumb.dataset.fullset || '',
				activeThumb.dataset.fallback || activeThumb.dataset.full
			);
		}

		if ( mainImg ) {
			mainImg.addEventListener( 'error', function () {
				const fallback = mainImg.dataset.fallback;

				if ( fallback && mainImg.src !== fallback ) {
					mainImg.srcset = '';
					mainImg.src = fallback;
				}
			} );
		}

		if ( ! mainImg || ! mainImg.getAttribute( 'src' ) ) {
			promoteActiveThumb();
		}

		setTimeout( function () {
			if ( ! mainImg || ! mainImg.getAttribute( 'src' ) || mainImg.naturalWidth === 0 ) {
				promoteActiveThumb();
			}
		}, 250 );

		thumbs.forEach( function ( thumb ) {
			thumb.addEventListener( 'click', function () {
				thumbs.forEach( function ( item ) {
					item.classList.remove( 'is-active' );
				} );

				thumb.classList.add( 'is-active' );
				setMainImage(
					thumb.dataset.full,
					thumb.dataset.fullset || '',
					thumb.dataset.fallback || thumb.dataset.full
				);
			} );
		} );

		const accordionItems = document.querySelectorAll( '.natrul-accordion-item' );

		accordionItems.forEach( function ( item ) {
			const button = item.querySelector( '.natrul-accordion-btn' );
			const body = item.querySelector( '.natrul-accordion-body' );

			if ( ! button || ! body ) {
				return;
			}

			button.addEventListener( 'click', function () {
				const isOpen = item.classList.contains( 'is-open' );

				accordionItems.forEach( function ( other ) {
					const otherButton = other.querySelector( '.natrul-accordion-btn' );
					const otherBody = other.querySelector( '.natrul-accordion-body' );

					other.classList.remove( 'is-open' );

					if ( otherButton ) {
						otherButton.setAttribute( 'aria-expanded', 'false' );
					}

					if ( otherBody ) {
						otherBody.setAttribute( 'hidden', '' );
					}
				} );

				if ( ! isOpen ) {
					item.classList.add( 'is-open' );
					button.setAttribute( 'aria-expanded', 'true' );
					body.removeAttribute( 'hidden' );
				}
			} );
		} );

		const variationDataEl = document.getElementById( 'natrul-variation-data' );
		const variationButtons = document.querySelectorAll( '.natrul-variation-toggle__button' );
		let variationData = [];

		function setHtmlForSelectors( selectors, html ) {
			document.querySelectorAll( selectors ).forEach( function ( element ) {
				element.innerHTML = html;
			} );
		}

		function setTextForSelectors( selectors, text ) {
			document.querySelectorAll( selectors ).forEach( function ( element ) {
				element.textContent = text;
			} );
		}

		function updatePanelText( title, html ) {
			accordionItems.forEach( function ( item ) {
				const button = item.querySelector( '.natrul-accordion-btn' );
				const body = item.querySelector( '.natrul-accordion-body' );

				if ( button && body && button.textContent.toLowerCase().indexOf( title ) !== -1 ) {
					body.innerHTML = html;
				}
			} );
		}

		function updateDynamicAccordions( variation ) {
			const mode = variation.mode || 'floating-floor';
			const isStick = mode === 'stick-down';
			const main = document.getElementById( 'main' );
			const range = main && main.dataset ? main.dataset.natrulRange : 'naturals';
			const isRecolour = range === 'recolour';
			const coverage = parseFloat( variation.coverage || 0 ).toFixed( 2 );
			let rows = '';

			updatePanelText( 'where it belongs', isStick
				? ( isRecolour
					? '<p>Suited to any interior where a permanent, moisture-resistant floor is needed. Living rooms, bedrooms, kitchens, hallways, and commercial spaces including retail, hospitality, and offices. Bathrooms and wet rooms are excluded from the manufacturer&rsquo;s warranty. Fully compatible with underfloor heating up to 28°C surface temperature.</p>'
					: '<p>Suited to any interior where a permanent, moisture-resistant floor is needed. Living rooms, bedrooms, kitchens, hallways, and commercial spaces including retail, hospitality, and offices. Bathrooms and wet rooms are excluded from the manufacturer&rsquo;s warranty.</p>' )
				: '<p>Suited to living rooms, bedrooms, kitchens, home offices, and hallways. Compatible with underfloor heating up to 28°C surface temperature. For a permanent glued fix, see the Stick Down version of this range.</p>'
			);

			updatePanelText( 'installation', isStick
				? '<p>Stuck directly to the subfloor using a suitable contact adhesive. The subfloor must be flat, dry, and structurally sound. Suitable for concrete and timber subfloors. This is a permanent fixed installation, with full installation guidance included with every order.</p>'
				: '<p>Uniclic floating floor system. Lays onto any flat, dry subfloor without adhesive. A confident DIYer can complete an average room in a day. Add a PE vapour barrier on concrete subfloors. Full installation guidance included with every order.</p>'
			);

			updatePanelText( 'key features', isStick
				? ( isRecolour
					? '<ul><li><strong>Permanent fit:</strong> Stuck down for a stable, fixed floor with a lower build height.</li><li><strong>Moisture ready:</strong> Suitable for kitchens and commercial spaces when installed to guidance.</li><li><strong>Soft and quiet:</strong> Natural cork cushioning underfoot with reduced impact noise.</li><li><strong>Temperature-regulating:</strong> Compatible with underfloor heating up to 28°C surface temperature.</li><li><strong>Very low VOC emissions:</strong> GREENGUARD Gold certified. French Classification A+. No formaldehyde-containing materials added in production.</li></ul>'
					: '<ul><li><strong>Permanent fit:</strong> Stuck down for a stable, fixed floor with a lower build height.</li><li><strong>Moisture ready:</strong> Suitable for kitchens and commercial spaces when installed to guidance.</li><li><strong>Soft and quiet:</strong> Natural cork cushioning underfoot with reduced impact noise.</li><li><strong>Temperature-regulating:</strong> Keeps its own temperature underfoot rather than conducting cold from the subfloor.</li><li><strong>Very low VOC emissions:</strong> GREENGUARD Gold certified. French Classification A+. No formaldehyde-containing materials added in production.</li></ul>' )
				: '<ul><li><strong>Soft and silent:</strong> Natural cork cushioning for comfort no hard floor can match.</li><li><strong>Easy floating fit:</strong> Clicks together without adhesive over any flat, dry subfloor.</li><li><strong>Temperature-regulating:</strong> Cork keeps warmth in during winter and stays cooler in summer.</li><li><strong>Naturally hypoallergenic:</strong> Repels dust, mould, and allergens.</li><li><strong>Very low VOC emissions:</strong> GREENGUARD Gold certified. French Classification A+. HDF core meets the strictest E1 low-emission class.</li></ul>'
			);

			updatePanelText( 'what it\'s made of', isRecolour && isStick
				? '<p>Three layers, 4mm total. WEARPLUS PUR HotCoating layer, waterborne varnish. Coloured natural cork veneer. High density agglomerated cork core. No backing layer, bonded direct to the subfloor. Four-sided bevelled edges.</p>'
				: isRecolour
					? '<p>Three layers, 10.5mm total. 3mm cork wear layer. 6mm HDFCORE+ core. 1.5mm CleanCork acoustic backing with Microban built in. WEARPLUS PUR HotCoating finish, waterborne lacquer. Four-sided bevelled edges. Uniclic click system.</p>'
					: isStick
						? '<p>Three layers, 4mm total. WEARTOP finish layer. Natural cork veneer. High density agglomerated cork core. No backing layer, bonded direct to the subfloor. Square edge.</p>'
						: '<p>Three layers, 10.5mm total. 3mm cork wear layer. 6mm HDFCORE+ high density fibreboard core, built for moisture resistance. 1.5mm CleanCork acoustic backing with Microban built in. WEARTOP finish. JointShield edge sealing all sides. Uniclic click system.</p>'
			);

			updatePanelText( 'commercial',
				'<p>Rated Class 33, Commercial Heavy under EN ISO 10874. Built for public areas with high foot traffic. Every Natrul floor carries a 5-year commercial wear guarantee alongside the 15-year residential one, backed by Granorte. Ordering for a commercial project or need this specified for a contract job? Get in touch and we’ll talk it through.</p>'
			);

			updatePanelText( 'care', isStick && isRecolour
				? '<ul><li><strong>Daily:</strong> Vacuum or dry sweep to remove grit. Grit underfoot causes surface wear over time.</li><li><strong>Damp mopping:</strong> The WEARPLUS finish and permanent glue-down installation make this floor fully watertight at the joints. Damp mop freely. Avoid standing water pooling for extended periods.</li><li><strong>Cleaning products:</strong> Use pH-neutral floor cleaner. Avoid bleach, solvent-based, or abrasive cleaners these degrade the finish over time.</li></ul>'
				: isStick
					? '<ul><li><strong>Daily:</strong> Vacuum or dry sweep to remove grit. Grit underfoot causes surface wear over time.</li><li><strong>Damp mopping:</strong> Damp mop as needed. Wring the mop thoroughly no pooling water. Wipe up spills promptly, particularly at tile edges.</li><li><strong>Cleaning products:</strong> Use pH-neutral floor cleaner. Avoid bleach, solvent-based, or abrasive cleaners.</li></ul>'
					: isRecolour
						? '<ul><li><strong>Daily:</strong> Vacuum or dry sweep to remove grit. Grit underfoot causes surface wear over time.</li><li><strong>Damp mopping:</strong> Damp mop as needed. Wring the mop thoroughly. The WEARPLUS finish is highly water resistant wipe spills promptly rather than leaving water to sit at joins.</li><li><strong>Cleaning products:</strong> Use pH-neutral floor cleaner. Avoid bleach, solvent-based, or abrasive cleaners.</li></ul>'
						: '<ul><li><strong>Daily:</strong> Vacuum or dry sweep to remove grit. Grit underfoot causes surface wear over time.</li><li><strong>Damp mopping:</strong> Damp mop as needed. Wring the mop thoroughly no pooling water. Wipe up spills promptly, particularly at plank joins.</li><li><strong>Cleaning products:</strong> Use pH-neutral floor cleaner. Avoid bleach, solvent-based, or abrasive cleaners.</li></ul>'
			);

			updatePanelText( 'sustainability', isStick
				? '<p>Made in Portugal by Granorte from sustainably harvested cork bark. No cork trees are felled, the bark regenerates every nine years. More than 85% natural cork content. GREENGUARD Gold, AgBB, and French Classification A+ certified. No formaldehyde-containing materials added in production. FSC certified products available on request.</p>'
				: '<p>Made in Portugal by Granorte from sustainably harvested cork bark. No cork trees are felled, the bark regenerates every nine years. More than 80% renewable raw material, 30% recycled by-product content. GREENGUARD Gold, AgBB, and French Classification A+ certified. HDF core meets the strictest E1 low-emission class. FSC certified products available on request.</p>'
			);

			const installationRow = '<tr><td>Installation</td><td>' + ( isStick ? 'Glue-down (fixed)' : 'Floating (click system)' ) + '</td></tr>';
			let pdfUrl = 'https://natrul.co.uk/wp-content/uploads/2026/05/natrul_naturals_floating.pdf';

			if ( isRecolour && isStick ) {
				pdfUrl = 'https://natrul.co.uk/wp-content/uploads/2026/05/natrul_recolour_stickdown.pdf';
				rows = '<tr><td>Tile size</td><td>900 × 150mm, 4mm thick</td></tr><tr><td>Pack coverage</td><td>' + coverage + 'm² per pack, 44 tiles</td></tr><tr><td>Finish</td><td>WEARPLUS PUR HotCoating, waterborne lacquer</td></tr><tr><td>Edges</td><td>Four sides micro-bevelled</td></tr><tr><td>Traffic rating</td><td>Built for heavy home use and heavy commercial use</td></tr><tr><td>Durability</td><td>Tested to withstand more than 7,000 cycles of an abrasion wheel without wearing through</td></tr><tr><td>Noise reduction</td><td>Cuts impact noise by 14 decibels</td></tr>';
			} else if ( isRecolour ) {
				pdfUrl = 'https://natrul.co.uk/wp-content/uploads/2026/05/natrul_recolour_floating.pdf';
				rows = '<tr><td>Plank size</td><td>1164 × 300mm, 10.5mm thick</td></tr><tr><td>Pack coverage</td><td>' + coverage + 'm² per pack, 6 planks</td></tr><tr><td>Finish</td><td>WEARPLUS PUR HotCoating, waterborne lacquer</td></tr><tr><td>Click system</td><td>Uniclic</td></tr><tr><td>Edges</td><td>Four sides micro-bevelled</td></tr><tr><td>Traffic rating</td><td>Built for heavy home use and heavy commercial use</td></tr><tr><td>Durability</td><td>Tested to withstand more than 7,000 cycles of an abrasion wheel without wearing through, the highest durability rating in the range</td></tr><tr><td>Noise reduction</td><td>Cuts impact noise by 19 decibels</td></tr>';
			} else if ( isStick ) {
				pdfUrl = 'https://natrul.co.uk/wp-content/uploads/2026/05/natrul_naturals_stickdown.pdf';
				rows = '<tr><td>Tile size</td><td>600 × 300mm, 4mm thick</td></tr><tr><td>Pack coverage</td><td>' + coverage + 'm² per pack, 11 tiles</td></tr><tr><td>Finish</td><td>WEARTOP</td></tr><tr><td>Traffic rating</td><td>Built for heavy home use and heavy commercial use</td></tr><tr><td>Durability</td><td>Tested to withstand more than 5,000 cycles of an abrasion wheel without wearing through</td></tr><tr><td>Noise reduction</td><td>Cuts impact noise by 14 decibels</td></tr>';
			} else {
				pdfUrl = 'https://natrul.co.uk/wp-content/uploads/2026/05/natrul_naturals_floating.pdf';
				rows = '<tr><td>Plank size</td><td>910 × 300mm, 10.5mm thick</td></tr><tr><td>Pack coverage</td><td>' + coverage + 'm² per pack, 7 planks</td></tr><tr><td>Finish</td><td>WEARTOP</td></tr><tr><td>Click system</td><td>Uniclic</td></tr><tr><td>Edge sealing</td><td>JointShield sealing on every edge, keeps moisture out at the joins</td></tr><tr><td>Traffic rating</td><td>Built for heavy home use and heavy commercial use</td></tr><tr><td>Durability</td><td>Tested to withstand more than 5,000 cycles of an abrasion wheel without wearing through</td></tr><tr><td>Noise reduction</td><td>Cuts impact noise by 19 decibels, noticeably quieter underfoot than a hard floor</td></tr>';
			}

			const variantRowsBody = document.getElementById( 'natrul-spec-variant-rows' );
			if ( variantRowsBody ) {
				variantRowsBody.innerHTML = installationRow + rows;
			}

			const ufhRow = document.getElementById( 'natrul-spec-ufh-row' );
			if ( ufhRow ) {
				ufhRow.hidden = isStick && ! isRecolour;
			}

			const pdfLink = document.getElementById( 'natrul-spec-pdf-link' );
			if ( pdfLink ) {
				pdfLink.setAttribute( 'href', pdfUrl );
			}
		}

		function applyVariation( variation ) {
			const coverage = parseFloat( variation?.coverage || 0 ).toFixed( 2 );
			const packNote = 'Each pack covers ' + coverage + ' m². Price shown is per pack at checkout.';

			if ( ! variation ) {
				return;
			}

			if ( variation.price_html ) {
				setHtmlForSelectors(
					'#natrulVariationPrice, .natrul-product-info__price .natrul-product-price__val, .natrul-product-info-price .natrul-product-price__val, .natrul-product-info-price',
					variation.price_html
				);
			}

			if ( variation.pack_html ) {
				setHtmlForSelectors(
					'#natrulPackPrice, .natrul-pack-price-wrap .natrul-pack-price__val, .natrul-product-pack-price .natrul-pack-price__val, .natrul-product-pack-price',
					variation.pack_html
				);
			}

			setTextForSelectors(
				'#natrulPackNote, .natrul-pack-price-wrap .natrul-pack-price__note, .natrul-product-pack-price .natrul-pack-price__note',
				packNote
			);

			if ( variation.image && variation.image.src ) {
				setMainImage(
					variation.image.src,
					variation.image.srcset || '',
					variation.image.fallback || variation.image.src
				);
			}

			updateDynamicAccordions( variation );
			document.dispatchEvent( new CustomEvent( 'natrul:variationChanged', { detail: variation } ) );
		}

		function findVariation( button ) {
			if ( ! button ) {
				return null;
			}

			const id = parseInt( button.dataset.variationId || '0', 10 );
			const mode = button.dataset.variationMode || '';

			return variationData.find( function ( item ) {
				return mode && item.mode === mode;
			} ) || variationData.find( function ( item ) {
				return parseInt( item.id, 10 ) === id;
			} ) || variationData.find( function ( item ) {
				return parseInt( item.resolved_variation_id || 0, 10 ) === id;
			} ) || null;
		}

		if ( variationDataEl && variationButtons.length ) {
			try {
				variationData = JSON.parse( variationDataEl.textContent || '[]' );
			} catch ( error ) {
				variationData = [];
			}

			variationButtons.forEach( function ( button ) {
				button.addEventListener( 'click', function () {
					const variation = findVariation( button );

					variationButtons.forEach( function ( other ) {
						other.classList.remove( 'is-active' );
						other.setAttribute( 'aria-checked', 'false' );
					} );

					button.classList.add( 'is-active' );
					button.setAttribute( 'aria-checked', 'true' );
					applyVariation( variation );
				} );
			} );

			const initialButton = document.querySelector( '.natrul-variation-toggle__button.is-active' ) || variationButtons[0];
			const initialVariation = findVariation( initialButton ) || variationData[0];

			if ( initialVariation ) {
				applyVariation( initialVariation );
			}
		}

		function fetchCartCount() {
			const badge = document.getElementById( 'natrulCartCount' );

			if ( ! badge || typeof natrul_ajax === 'undefined' ) {
				return;
			}

			fetch( natrul_ajax.url + '?action=natrul_cart_count', { credentials: 'same-origin' } )
				.then( function ( response ) {
					return response.json();
				} )
				.then( function ( data ) {
					if ( data && typeof data.count !== 'undefined' ) {
						badge.textContent = data.count > 99 ? '99+' : data.count;
						badge.classList.toggle( 'has-items', data.count > 0 );
					}
				} )
				.catch( function () {} );
		}

		fetchCartCount();
		document.body.addEventListener( 'added_to_cart', fetchCartCount );
	} );
} )();
