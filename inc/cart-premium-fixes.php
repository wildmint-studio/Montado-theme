<?php
/**
 * Cart icon, cart link and premium mini-cart refinements.
 */

if ( ! function_exists( 'natrul_cart_line_clarity_data' ) ) {
	function natrul_cart_line_clarity_data( array $cart_item ): ?array {
		$product_id = (int) ( $cart_item['product_id'] ?? 0 );
		$quantity   = max( 1, (int) ( $cart_item['quantity'] ?? 1 ) );

		if ( $product_id <= 0 || ! empty( $cart_item['natrul_sample_for'] ) ) {
			return null;
		}

		$pack_coverage = (float) ( get_post_meta( $product_id, '_pack_coverage', true ) ?: 0 );
		if ( $pack_coverage <= 0 ) {
			return null;
		}

		$product = $cart_item['data'] ?? null;
		if ( ! $product instanceof WC_Product ) {
			return null;
		}

		$unit_label = 'pack';
		$installation_value = strtolower( trim( (string) ( $product->get_attribute( 'installation' ) ?: $product->get_attribute( 'pa_installation' ) ) ) );
		if ( false !== strpos( $installation_value, 'stick' ) || false !== strpos( $installation_value, 'glue' ) || false !== strpos( $installation_value, 'down' ) ) {
			$unit_label = 'box';
		}

		$unit_price      = (float) $product->get_price() / $pack_coverage;
		$total_coverage  = $quantity * $pack_coverage;
		$unit_label_text = 1 === $quantity ? $unit_label : $unit_label . 's';

		return [
			'price_html'      => wp_kses_post( wc_price( $unit_price ) ),
			'coverage_each'   => number_format( $pack_coverage, 2 ),
			'coverage_total'  => number_format( $total_coverage, 2 ),
			'quantity'        => $quantity,
			'unit_label'      => $unit_label,
			'unit_label_text' => $unit_label_text,
		];
	}
}

add_action(
	'wp_enqueue_scripts',
	static function (): void {
		$path = get_template_directory() . '/assets/css/cart-premium-fixes.css';

		if ( file_exists( $path ) ) {
			wp_enqueue_style(
				'natrul-cart-premium-fixes',
				get_template_directory_uri() . '/assets/css/cart-premium-fixes.css',
				[],
				(string) filemtime( $path )
			);
		}
	},
	30
);

add_action(
	'wp_footer',
	static function (): void {
		if ( is_admin() ) {
			return;
		}

		$ajax_url = admin_url( 'admin-ajax.php?action=natrul_cart_count' );
		?>
		<script id="natrul-cart-premium-fixes-js">
		(function () {
			function updateCartBadge(count) {
				document.querySelectorAll('[data-natrul-cart-count]').forEach(function (badge) {
					var safeCount = Math.max(0, parseInt(count || 0, 10) || 0);
					badge.textContent = safeCount > 99 ? '99+' : String(safeCount);
					badge.classList.toggle('has-items', safeCount > 0);
				});
			}

			function fetchCartCount() {
				window.fetch('<?php echo esc_url( $ajax_url ); ?>', { credentials: 'same-origin' })
					.then(function (response) { return response.json(); })
					.then(function (payload) {
						updateCartBadge(payload && payload.count ? payload.count : 0);
					})
					.catch(function () {});
			}

			function findProductHref(scope) {
				if (!scope) {
					return '';
				}

				var link = scope.querySelector('a[href*="/product/"], a[href*="/shop/"]');
				return link ? link.href : '';
			}

			function upgradeProductLinks(containerSelector) {
				document.querySelectorAll(containerSelector).forEach(function (row) {
					var href = findProductHref(row);
					var title = row.querySelector('.wc-block-components-product-name');
					var imageLink = row.querySelector('.wc-block-cart-item__image a');

					if (title && href && title.tagName.toLowerCase() !== 'a') {
						var anchor = document.createElement('a');
						anchor.href = href;
						anchor.className = title.className;
						anchor.innerHTML = title.innerHTML;
						title.replaceWith(anchor);
					}

					if (imageLink && href) {
						imageLink.href = href;
					}
				});
			}

			function boot() {
				fetchCartCount();
				upgradeProductLinks('.wc-block-mini-cart__drawer .wc-block-cart-item__wrap');
				upgradeProductLinks('.wp-block-woocommerce-cart .wc-block-cart-item__wrap');
			}

			document.addEventListener('DOMContentLoaded', boot);

			document.body.addEventListener('click', function (event) {
				if (event.target.closest('.wc-block-cart-item__remove-link, .single_add_to_cart_button, .add_to_cart_button')) {
					window.setTimeout(fetchCartCount, 350);
					window.setTimeout(boot, 450);
				}
			});

			new MutationObserver(function () {
				boot();
			}).observe(document.body, { childList: true, subtree: true });
		})();
		</script>
		<?php
	},
	81
);

add_action(
	'wp_footer',
	static function (): void {
		if ( is_admin() || ! function_exists( 'WC' ) || ! WC()->cart ) {
			return;
		}

		$cart_rows = [];

		foreach ( WC()->cart->get_cart() as $cart_item ) {
			if ( empty( $cart_item['data'] ) || ! $cart_item['data'] instanceof WC_Product ) {
				continue;
			}

			$product       = $cart_item['data'];
			$product_id    = (int) ( $cart_item['product_id'] ?? 0 );
			$pack_coverage = (float) ( get_post_meta( $product_id, '_pack_coverage', true ) ?: 0 );

			if ( $pack_coverage <= 0 ) {
				$cart_rows[] = null;
				continue;
			}

			$unit_price = (float) $product->get_price() / $pack_coverage;
			$unit_label = 'pack';

			if ( ! empty( $cart_item['variation_id'] ) ) {
				$installation_value = (string) ( $product->get_attribute( 'installation' ) ?: $product->get_attribute( 'pa_installation' ) );
				$installation_value = strtolower( trim( $installation_value ) );
				if ( false !== strpos( $installation_value, 'stick' ) || false !== strpos( $installation_value, 'glue' ) || false !== strpos( $installation_value, 'down' ) ) {
					$unit_label = 'box';
				}
			}

			$cart_rows[] = [
				'unitPriceHtml' => wp_kses_post( wc_price( $unit_price ) ),
				'coverage'      => round( $pack_coverage, 2 ),
				'unitLabel'     => $unit_label,
			];
		}
		?>
		<script id="natrul-cart-clarity-js">
		(function () {
			var rowData = <?php echo wp_json_encode( $cart_rows ); ?>;

			function readQuantity(row) {
				var input = row.querySelector('input[type="number"]');
				if (input && input.value) {
					var parsed = parseInt(input.value, 10);
					if (!isNaN(parsed) && parsed > 0) {
						return parsed;
					}
				}

				var qtyText = row.textContent.match(/\b(\d+)\b/);
				return qtyText ? parseInt(qtyText[1], 10) : 1;
			}

			function pluralize(label, quantity) {
				return quantity === 1 ? label : label + 's';
			}

			function enhanceRows() {
				var rows = document.querySelectorAll('.wc-block-cart-items .wc-block-cart-items__row, .wc-block-cart-item');
				if (!rows.length) {
					return;
				}
				rows.forEach(function (row, index) {
					var data = rowData[index];
					if (!data) {
						return;
					}

					var qty = readQuantity(row);
					var totalCoverage = (qty * Number(data.coverage || 0)).toFixed(2);
					var priceNode = row.querySelector('.wc-block-components-product-details .wc-block-components-product-price__value, .wc-block-components-product-details .wc-block-formatted-money-amount, .wc-block-components-product-details .wc-block-components-product-price, .wc-block-cart-item__prices .wc-block-formatted-money-amount');
					if (priceNode && !priceNode.dataset.natrulEnhanced) {
						priceNode.dataset.natrulEnhanced = 'true';
						priceNode.innerHTML = data.unitPriceHtml + ' <span class="natrul-cart-unit-price__suffix">per m&#178;</span>';
					}

					var metaAnchor = row.querySelector('.wc-block-components-product-metadata') || row.querySelector('.wc-block-components-product-name') || row.querySelector('.wc-block-components-product-details') || row.querySelector('.wc-block-cart-item__wrap');
					if (!metaAnchor) {
						return;
					}

					var summary = row.querySelector('.natrul-cart-coverage-summary');
					if (!summary) {
						summary = document.createElement('div');
						summary.className = 'natrul-cart-coverage-summary';
						if (metaAnchor.classList && metaAnchor.classList.contains('wc-block-components-product-name')) {
							metaAnchor.insertAdjacentElement('afterend', summary);
						} else {
							metaAnchor.appendChild(summary);
						}
					}

					summary.innerHTML =
						'<span class="natrul-cart-coverage-summary__pill">' + qty + ' ' + pluralize(data.unitLabel, qty) + '</span>' +
						'<span class="natrul-cart-coverage-summary__dot"></span>' +
						'<span class="natrul-cart-coverage-summary__text">' + totalCoverage + ' m&#178; total coverage</span>' +
						'<span class="natrul-cart-coverage-summary__detail">Each ' + data.unitLabel + ' covers ' + Number(data.coverage).toFixed(2) + ' m&#178;</span>';
				});
			}

			document.addEventListener('DOMContentLoaded', enhanceRows);
			new MutationObserver(function () {
				enhanceRows();
			}).observe(document.body, { childList: true, subtree: true });
		})();
		</script>
		<?php
	},
	82
);

add_filter(
	'woocommerce_cart_item_name',
	static function ( string $name, array $cart_item, string $cart_item_key ): string {
		$data = natrul_cart_line_clarity_data( $cart_item );
		if ( ! $data ) {
			return $name;
		}

		if ( false !== strpos( $name, 'natrul-cart-inline-meta' ) ) {
			return $name;
		}

		$name .= '<div class="natrul-cart-inline-meta">';
		$name .= '<span class="natrul-cart-inline-meta__price">' . $data['price_html'] . ' per m&#178;</span>';
		$name .= '<span class="natrul-cart-inline-meta__coverage">' . esc_html( $data['quantity'] . ' ' . $data['unit_label_text'] . ' cover ' . $data['coverage_total'] . ' m²' ) . '</span>';
		$name .= '<span class="natrul-cart-inline-meta__detail">' . esc_html( 'Each ' . $data['unit_label'] . ' covers ' . $data['coverage_each'] . ' m²' ) . '</span>';
		$name .= '</div>';

		return $name;
	},
	30,
	3
);

add_filter(
	'woocommerce_get_item_data',
	static function ( array $item_data, array $cart_item ): array {
		$data = natrul_cart_line_clarity_data( $cart_item );
		if ( ! $data ) {
			return $item_data;
		}

		$item_data[] = [
			'key'   => __( 'Price shown', 'natrul' ),
			'value' => wp_strip_all_tags( $data['price_html'] ) . ' per m²',
		];

		$item_data[] = [
			'key'   => __( 'Coverage', 'natrul' ),
			'value' => $data['quantity'] . ' ' . $data['unit_label_text'] . ' cover ' . $data['coverage_total'] . ' m²',
		];

		return $item_data;
	},
	30,
	2
);

// ── Made-to-order / non-refundable notice on cart & checkout ──────────────
// Shown only when the cart actually contains a special-order item, and
// styled as a calm informational notice rather than an alarming error.

if ( ! function_exists( 'natrul_cart_has_special_order_item' ) ) {
	function natrul_cart_has_special_order_item(): bool {
		if ( ! function_exists( 'WC' ) || ! WC()->cart || ! function_exists( 'natrul_is_special_order_product' ) ) {
			return false;
		}

		foreach ( WC()->cart->get_cart() as $cart_item ) {
			$product_id = (int) ( $cart_item['product_id'] ?? 0 );
			if ( $product_id && natrul_is_special_order_product( $product_id ) ) {
				return true;
			}
		}

		return false;
	}
}

add_action(
	'woocommerce_check_cart_items',
	static function (): void {
		if ( natrul_cart_has_special_order_item() ) {
			wc_add_notice(
				__( 'Your order includes a made-to-order item. Made-to-order and special-order products are produced specifically for you and cannot be returned or exchanged once placed, unless faulty, damaged, or not as described.', 'natrul' ),
				'notice'
			);
		}
	}
);

add_action(
	'wp_footer',
	static function (): void {
		if ( ! function_exists( 'is_cart' ) || ! function_exists( 'is_checkout' ) ) {
			return;
		}
		if ( ! is_cart() && ! is_checkout() ) {
			return;
		}
		if ( ! natrul_cart_has_special_order_item() ) {
			return;
		}
		?>
		<script id="natrul-special-order-cart-notice">
		( function () {
			'use strict';
			var MESSAGE = <?php echo wp_json_encode( __( 'Your order includes a made-to-order item. Made-to-order and special-order products are produced specifically for you and cannot be returned or exchanged once placed, unless faulty, damaged, or not as described.', 'natrul' ) ); ?>;
			var NOTICE_ID = 'natrul-special-order-notice';

			function insertNotice() {
				if ( document.getElementById( NOTICE_ID ) ) {
					return;
				}
				var anchor = document.querySelector( '.wc-block-cart, .wc-block-checkout, form.woocommerce-cart-form, form.checkout' );
				if ( ! anchor ) {
					return;
				}
				var notice = document.createElement( 'div' );
				notice.id = NOTICE_ID;
				notice.className = 'woocommerce-info natrul-special-order-notice';
				notice.textContent = MESSAGE;
				anchor.parentNode.insertBefore( notice, anchor );
			}

			document.addEventListener( 'DOMContentLoaded', insertNotice );
			new MutationObserver( insertNotice ).observe( document.body, { childList: true, subtree: true } );
		} )();
		</script>
		<?php
	}
);
