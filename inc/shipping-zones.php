<?php
/**
 * Natrul shipping rules.
 *
 * - Rebrands shipping method labels to "Nationwide Shipping" everywhere.
 * - Auto-creates a Devon & Cornwall shipping zone with a flat £40 rate.
 * - Blocks online checkout for Scotland; customers are told to call for a
 *   shipping price instead.
 *
 * @package natrul
 */

declare( strict_types=1 );

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'natrul_devon_cornwall_postcode_prefixes' ) ) {
	function natrul_devon_cornwall_postcode_prefixes(): array {
		return [ 'EX', 'PL', 'TQ', 'TR' ];
	}
}

if ( ! function_exists( 'natrul_scotland_postcode_prefixes' ) ) {
	function natrul_scotland_postcode_prefixes(): array {
		return [ 'AB', 'DD', 'DG', 'EH', 'FK', 'G', 'HS', 'IV', 'KA', 'KW', 'KY', 'ML', 'PA', 'PH', 'TD', 'ZE' ];
	}
}

if ( ! function_exists( 'natrul_postcode_matches_prefixes' ) ) {
	function natrul_postcode_matches_prefixes( string $postcode, array $prefixes ): bool {
		$postcode = strtoupper( preg_replace( '/[^A-Z0-9]/i', '', $postcode ) ?? '' );
		if ( '' === $postcode ) {
			return false;
		}
		foreach ( $prefixes as $prefix ) {
			if ( 0 === strpos( $postcode, strtoupper( $prefix ) ) ) {
				return true;
			}
		}
		return false;
	}
}

// ---------------------------------------------------------------------------
// 1) Relabel any shipping method sitewide as "Nationwide Shipping".
// ---------------------------------------------------------------------------
add_filter( 'woocommerce_cart_shipping_method_full_label', 'natrul_relabel_shipping_method_label', 10, 2 );
function natrul_relabel_shipping_method_label( string $label, $method ): string {
	if ( false !== stripos( $label, 'free shipping' ) ) {
		return str_ireplace( 'Free shipping', 'Nationwide Shipping', $label );
	}
	return $label;
}

// ---------------------------------------------------------------------------
// 2) Auto-create the Devon & Cornwall zone with a flat £40 rate (runs once).
// ---------------------------------------------------------------------------
add_action( 'init', 'natrul_maybe_create_devon_cornwall_zone' );
function natrul_maybe_create_devon_cornwall_zone(): void {
	if ( get_option( 'natrul_devon_cornwall_zone_created' ) ) {
		return;
	}
	if ( ! class_exists( 'WC_Shipping_Zone' ) || ! class_exists( 'WC_Shipping_Zones' ) ) {
		return;
	}

	// zone_order is an unsigned column — negative values are unreliable, so
	// shift every existing zone up by 1 and take order 0 for this zone
	// instead, guaranteeing it's evaluated before broader zones like a
	// catch-all "United Kingdom" zone.
	global $wpdb;
	$wpdb->query( "UPDATE {$wpdb->prefix}woocommerce_shipping_zones SET zone_order = zone_order + 1" );

	$zone = new WC_Shipping_Zone();
	$zone->set_zone_name( 'Devon & Cornwall' );
	$zone->set_zone_order( 0 );

	$locations = [];
	foreach ( natrul_devon_cornwall_postcode_prefixes() as $prefix ) {
		$locations[] = [
			'code' => $prefix . '*',
			'type' => 'postcode',
		];
	}
	$zone->set_locations( $locations );
	$zone->save();

	$instance_id = $zone->add_shipping_method( 'flat_rate' );
	if ( $instance_id ) {
		$method_class = 'WC_Shipping_Flat_Rate';
		if ( class_exists( $method_class ) ) {
			$method = new $method_class( $instance_id );
			$option_key = $method->get_instance_option_key();
			$settings   = get_option( $option_key, [] );
			$settings   = is_array( $settings ) ? $settings : [];
			$settings['title'] = 'Nationwide Shipping';
			$settings['cost']  = '40';
			update_option( $option_key, $settings );
		}
	}

	update_option( 'natrul_devon_cornwall_zone_created', 1 );
}

// ---------------------------------------------------------------------------
// 3) Block Scotland: strip shipping rates so checkout cannot complete, and
//    show a message asking the customer to call for a shipping price.
// ---------------------------------------------------------------------------
add_filter( 'woocommerce_package_rates', 'natrul_block_scotland_shipping_rates', 100, 2 );
function natrul_block_scotland_shipping_rates( array $rates, array $package ): array {
	$country  = strtoupper( trim( (string) ( $package['destination']['country'] ?? '' ) ) );
	$postcode = (string) ( $package['destination']['postcode'] ?? '' );

	if ( 'GB' !== $country ) {
		return $rates;
	}

	if ( natrul_postcode_matches_prefixes( $postcode, natrul_scotland_postcode_prefixes() ) ) {
		return [];
	}

	return $rates;
}

add_filter( 'woocommerce_no_shipping_available_html', 'natrul_scotland_no_shipping_message' );
add_filter( 'woocommerce_cart_no_shipping_available_html', 'natrul_scotland_no_shipping_message' );
function natrul_scotland_no_shipping_message( string $message ): string {
	if ( ! function_exists( 'WC' ) || ! WC()->shipping() ) {
		return $message;
	}

	foreach ( WC()->shipping()->get_packages() as $package ) {
		$postcode = (string) ( $package['destination']['postcode'] ?? '' );
		if ( natrul_postcode_matches_prefixes( $postcode, natrul_scotland_postcode_prefixes() ) ) {
			return '<div class="woocommerce-info natrul-scotland-shipping-notice">'
				. esc_html__( 'We are unable to take online orders for delivery to Scotland. Please call us on 023 8244 7628 and we will confirm a shipping price and take your order over the phone.', 'natrul' )
				. '</div>';
		}
	}

	return $message;
}

// ---------------------------------------------------------------------------
// 4) Client-side notice on cart/checkout when a Scotland postcode is entered,
//    so the message shows regardless of which checkout renderer is active.
// ---------------------------------------------------------------------------
add_action( 'wp_footer', 'natrul_scotland_checkout_notice_script' );
function natrul_scotland_checkout_notice_script(): void {
	if ( ! function_exists( 'is_cart' ) || ! function_exists( 'is_checkout' ) ) {
		return;
	}
	if ( ! is_cart() && ! is_checkout() ) {
		return;
	}

	$prefixes = wp_json_encode( array_values( natrul_scotland_postcode_prefixes() ) );
	?>
	<script id="natrul-scotland-shipping-notice">
	( function () {
		'use strict';
		var PREFIXES = <?php echo $prefixes; // phpcs:ignore WordPress.Security.EscapeOutput ?>;
		var NOTICE_ID = 'natrul-scotland-inline-notice';
		var MESSAGE = <?php echo wp_json_encode( __( 'We are unable to take online orders for delivery to Scotland. Please call us on 023 8244 7628 and we will confirm a shipping price and take your order over the phone.', 'natrul' ) ); ?>;

		function isScottishPostcode( value ) {
			var cleaned = ( value || '' ).toUpperCase().replace( /[^A-Z0-9]/g, '' );
			if ( ! cleaned ) {
				return false;
			}
			for ( var i = 0; i < PREFIXES.length; i++ ) {
				if ( cleaned.indexOf( PREFIXES[ i ] ) === 0 ) {
					return true;
				}
			}
			return false;
		}

		function ensureNotice( input ) {
			var existing = document.getElementById( NOTICE_ID );
			if ( existing ) {
				return existing;
			}
			var notice = document.createElement( 'div' );
			notice.id = NOTICE_ID;
			notice.className = 'woocommerce-error natrul-scotland-inline-notice';
			notice.setAttribute( 'role', 'alert' );
			notice.textContent = MESSAGE;
			var field = input.closest( '.form-row, .wc-block-components-text-input, p' ) || input;
			field.insertAdjacentElement( 'afterend', notice );
			return notice;
		}

		function check() {
			var inputs = document.querySelectorAll( 'input[id*="postcode" i], input[name*="postcode" i]' );
			var anyMatch = false;
			inputs.forEach( function ( input ) {
				if ( isScottishPostcode( input.value ) ) {
					anyMatch = true;
					ensureNotice( input );
				}
			} );
			if ( ! anyMatch ) {
				var existing = document.getElementById( NOTICE_ID );
				if ( existing ) {
					existing.remove();
				}
			}
		}

		document.addEventListener( 'input', function ( e ) {
			if ( e.target && /postcode/i.test( e.target.id + ' ' + e.target.name ) ) {
				check();
			}
		} );

		document.addEventListener( 'DOMContentLoaded', check );
		new MutationObserver( check ).observe( document.body, { childList: true, subtree: true } );
	} )();
	</script>
	<?php
}
