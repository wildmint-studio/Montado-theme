<?php
/**
 * Natrul Flooring Calculator
 *
 * Drop-in replacement for the configurator section in functions.php.
 * Replaces everything between the "2) Configurator" comment block and
 * the sample cart display filters below it.
 *
 * Preserves all existing logic:
 *  - _pack_coverage custom meta field
 *  - wc_get_price_including_tax() for sale-price awareness
 *  - pack price = coverage × price/m²  (no wastage in base calc)
 *  - Wastage is an opt-in toggle (10%), added in JS only
 *  - Varnish product ID 12705, £170/tin, covers 25m²
 *  - Sample product ID 13322 with free_sample parent passthrough
 *  - AJAX add-to-cart via /?wc-ajax=add_to_cart
 */

if ( ! defined( 'NATRUL_SAMPLE_LIMIT' ) ) {
	define( 'NATRUL_SAMPLE_LIMIT', 5 );
}

function natrul_sample_product_id(): int {
	return (int) ( get_option( 'natrul_sample_product_id', 972 ) ?: 972 );
}

function natrul_cart_sample_count(): int {
	if ( ! function_exists( 'WC' ) || ! WC()->cart ) {
		return 0;
	}

	$sample_id = natrul_sample_product_id();
	$count     = 0;

	foreach ( WC()->cart->get_cart() as $cart_item ) {
		$product_id   = isset( $cart_item['product_id'] ) ? absint( $cart_item['product_id'] ) : 0;
		$variation_id = isset( $cart_item['variation_id'] ) ? absint( $cart_item['variation_id'] ) : 0;
		if ( ! empty( $cart_item['natrul_sample_for'] ) || $product_id === $sample_id || $variation_id === $sample_id ) {
			$count += isset( $cart_item['quantity'] ) ? (int) $cart_item['quantity'] : 1;
		}
	}

	return $count;
}

function natrul_is_sample_cart_add( int $product_id, array $cart_item_data = [] ): bool {
	if ( ! empty( $cart_item_data['natrul_sample_for'] ) ) {
		return true;
	}
	if ( $product_id === natrul_sample_product_id() ) {
		return true;
	}
	return ! empty( $_REQUEST['free_sample'] ) || ! empty( $_REQUEST['sample_for'] );
}

function natrul_sample_limit_message(): string {
	return sprintf(
		/* translators: %d: maximum number of samples allowed */
		__( 'The first %d samples are free. Additional samples are charged at £1 each.', 'natrul' ),
		NATRUL_SAMPLE_LIMIT
	);
}

function natrul_cart_has_non_sample_items(): bool {
	if ( ! function_exists( 'WC' ) || ! WC()->cart ) {
		return false;
	}

	$sample_id = natrul_sample_product_id();

	foreach ( WC()->cart->get_cart() as $cart_item ) {
		$product_id   = isset( $cart_item['product_id'] ) ? absint( $cart_item['product_id'] ) : 0;
		$variation_id = isset( $cart_item['variation_id'] ) ? absint( $cart_item['variation_id'] ) : 0;

		if ( empty( $cart_item['natrul_sample_for'] ) && $product_id !== $sample_id && $variation_id !== $sample_id ) {
			return true;
		}
	}

	return false;
}

add_action( 'woocommerce_cart_calculate_fees', function ( WC_Cart $cart ): void {
	if ( is_admin() && ! defined( 'DOING_AJAX' ) ) {
		return;
	}

	$sample_count = natrul_cart_sample_count();
	$paid_samples = max( 0, $sample_count - NATRUL_SAMPLE_LIMIT );

	if ( $paid_samples > 0 ) {
		$fee_label = $paid_samples === 1
			? __( 'Additional sample', 'natrul' )
			: sprintf(
				/* translators: %d: number of paid samples */
				__( 'Additional samples (%d)', 'natrul' ),
				$paid_samples
			);

		$cart->add_fee(
			$fee_label,
			(float) $paid_samples,
			false
		);
	}
}, 20 );

add_filter( 'woocommerce_package_rates', function ( array $rates, array $package ): array {
	if ( natrul_cart_sample_count() < 1 || natrul_cart_has_non_sample_items() ) {
		return $rates;
	}

	foreach ( $rates as $rate ) {
		if ( ! $rate instanceof WC_Shipping_Rate ) {
			continue;
		}

		if ( $rate->get_method_id() !== 'flat_rate' ) {
			continue;
		}

		$rate->set_cost( 0 );
		$rate->set_taxes( [] );
		$rate->set_label( __( 'Sample delivery', 'natrul' ) );
	}

	return $rates;
}, 20, 2 );

// ---------------------------------------------------------------------------
// 1) Remove the native add-to-cart button on cork products
// ---------------------------------------------------------------------------
add_action( 'woocommerce_before_single_product', function () {
	if ( ! is_product() ) {
		return;
	}
	global $product;
	if ( ! $product instanceof WC_Product ) {
		return;
	}
	if ( ! has_term( 'cork', 'product_cat', $product->get_id() ) ) {
		return;
	}
	remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_add_to_cart', 30 );
} );

// ---------------------------------------------------------------------------
// 2) Render the calculator configurator
// ---------------------------------------------------------------------------
add_action( 'woocommerce_before_add_to_cart_form', function () {
	if ( ! is_product() ) {
		return;
	}
	global $product;
	if ( ! $product instanceof WC_Product ) {
		return;
	}
	if ( ! has_term( 'cork', 'product_cat', $product->get_id() ) ) {
		return;
	}

	// --- Data -----------------------------------------------------------------
	$pack_coverage      = get_post_meta( $product->get_id(), '_pack_coverage', true );
	$pack_coverage      = $pack_coverage ? (float) $pack_coverage : ( defined( 'NATRUL_DEFAULT_PACK_COVERAGE' ) ? NATRUL_DEFAULT_PACK_COVERAGE : 1.91 );
	$price_per_m2       = (float) wc_get_price_including_tax( $product ); // respects sale price
	$product_price      = $pack_coverage * $price_per_m2;                 // price per pack

	$installation_type  = get_post_meta( $product->get_id(), '_installation_type', true ); // 'Floating' or 'Glue-Down'
	$lead_time          = get_post_meta( $product->get_id(), '_lead_time', true );          // e.g. '5-6 weeks' or ''
	$is_gluedown        = ( strtolower( $installation_type ) === 'glue-down' );
	$is_recolour        = has_term( 'recolour', 'product_cat', $product->get_id() );
	$is_special_order    = function_exists( 'natrul_is_special_order_product' ) ? natrul_is_special_order_product( $product->get_id() ) : $is_recolour;

	// Varnish: hide for all glue-down products (permanently fixed, no exposed joins)
	$show_varnish       = ! $is_gluedown;

	$varnish_price      = 170;
	$varnish_coverage   = 25;
	$varnish_product_id = 969;
	$sample_product_id  = natrul_sample_product_id();
	?>

	<style>
		/* ── Reset native WC button ───────────────────────────── */
		.single-product div.product .summary form.cart { display: none !important; }

		/* ── Calculator wrap ──────────────────────────────────── */
		.natrul-calc { max-width: 520px; }

		/* ── Section label ────────────────────────────────────── */
		.natrul-calc__label {
			font-size: 12px;
			color: #767676;
			letter-spacing: 0.06em;
			text-transform: uppercase;
			margin: 0 0 10px;
			font-weight: 500;
			display: block;
		}

		/* ── Input grid ───────────────────────────────────────── */
		.natrul-calc__input-grid {
			display: grid;
			grid-template-columns: 1fr 1fr;
			gap: 10px;
			margin-bottom: 6px;
		}
		.natrul-calc__input-wrap {
			display: flex;
			flex-direction: column;
			gap: 5px;
		}
		.natrul-calc__input-wrap label {
			font-size: 12px;
			color: #767676;
		}
		.natrul-calc input[type="number"] {
			width: 100%;
			padding: 10px 14px;
			font-size: 15px;
			border: 1px solid #ddd;
			border-radius: 8px;
			box-sizing: border-box;
			font-family: inherit;
			background: #fff;
			color: #32373c;
			transition: border-color 0.2s, box-shadow 0.2s;
			-moz-appearance: textfield;
		}
		.natrul-calc input[type="number"]::-webkit-inner-spin-button { -webkit-appearance: none; }
		.natrul-calc input[type="number"]:focus {
			outline: none;
			border-color: #32373c;
			box-shadow: 0 0 0 3px rgba(50,55,60,0.1);
		}

		/* ── Divider ──────────────────────────────────────────── */
		.natrul-calc__divider {
			display: flex;
			align-items: center;
			gap: 12px;
			margin: 14px 0;
		}
		.natrul-calc__divider-line {
			flex: 1;
			height: 1px;
			background: #e8e8e8;
		}
		.natrul-calc__divider-text {
			font-size: 12px;
			color: #767676;
			white-space: nowrap;
		}

		/* ── Toggle rows (wastage + varnish) ──────────────────── */
		.natrul-calc__toggle-row {
			display: flex;
			align-items: flex-start;
			gap: 10px;
			padding: 13px 14px;
			background: #f5f5f5;
			border: 1px solid #e8e8e8;
			border-radius: 8px;
			margin-bottom: 12px;
			cursor: pointer;
		}
		.natrul-calc__toggle-row input[type="checkbox"] {
			width: 16px;
			height: 16px;
			margin-top: 2px;
			flex-shrink: 0;
			cursor: pointer;
			accent-color: #32373c;
		}
		.natrul-calc__toggle-row label {
			font-size: 14px;
			color: #32373c;
			cursor: pointer;
			flex: 1;
			line-height: 1.5;
		}
		.natrul-calc__toggle-sub {
			font-size: 12px;
			color: #767676;
			display: block;
			margin-top: 3px;
			line-height: 1.5;
		}

		/* ── Lead time note ───────────────────────────────────── */
		.natrul-calc__lead-time {
			font-size: 13px;
			color: #5a5a5a;
			background: #faf8f4;
			border: 1px solid #e8e8e8;
			border-radius: 8px;
			padding: 11px 14px;
			margin-bottom: 12px;
			line-height: 1.6;
		}

		/* ── Varnish info note ────────────────────────────────── */
		.natrul-calc__varnish-note {
			display: none;
			font-size: 13px;
			color: #5a5a5a;
			background: #f5f5f5;
			border: 1px solid #e8e8e8;
			border-radius: 8px;
			padding: 12px 14px;
			margin-top: -4px;
			margin-bottom: 12px;
			line-height: 1.6;
		}
		.natrul-calc__varnish-note.is-open { display: block; }

		.natrul-calc__info-tag {
			display: inline-block;
			font-size: 11px;
			color: #767676;
			border: 1px solid #bbb;
			border-radius: 20px;
			padding: 1px 7px;
			margin-left: 6px;
			cursor: pointer;
			vertical-align: middle;
			line-height: 1.6;
		}

		/* ── Results card ─────────────────────────────────────── */
		.natrul-calc__results {
			display: none;
			background: #fff;
			border: 1px solid #e8e8e8;
			border-radius: 10px;
			overflow: hidden;
			margin-bottom: 16px;
		}
		.natrul-calc__result-row {
			display: flex;
			justify-content: space-between;
			align-items: baseline;
			padding: 12px 18px;
			border-bottom: 1px solid #f0f0f0;
		}
		.natrul-calc__result-row:last-child { border-bottom: none; }
		.natrul-calc__result-label { font-size: 14px; color: #767676; }
		.natrul-calc__result-value { font-size: 15px; color: #32373c; font-weight: 500; }
		.natrul-calc__result-row--total .natrul-calc__result-label {
			font-weight: 500;
			color: #32373c;
		}
		.natrul-calc__result-row--total .natrul-calc__result-value { font-size: 22px; }

		/* ── Buttons ──────────────────────────────────────────── */
		.natrul-calc__btn-add,
		.natrul-calc__btn-sample {
			display: block;
			width: 100%;
			max-width: 520px;
			height: 56px;
			font-size: 16px;
			font-weight: 600;
			font-family: inherit;
			border: none;
			border-radius: 12px;
			cursor: pointer;
			margin-bottom: 10px;
			box-sizing: border-box;
			transition: opacity 0.2s;
		}
		.natrul-calc__btn-add {
			display: none; /* hidden until valid input */
			background: #32373c;
			color: #fff;
		}
		.natrul-calc__btn-add:hover { opacity: 0.85; }
		.natrul-calc__btn-sample {
			background: #1F3A2E;
			color: #fff;
		}
		.natrul-calc__btn-sample:hover { opacity: 0.85; }

		.natrul-calc__sample-note {
			font-size: 13px;
			color: #767676;
			text-align: center;
			margin: -4px 0 0;
			line-height: 1.55;
		}
	</style>

	<div class="natrul-calc" id="natrul-config">

		<span class="natrul-calc__label">Room dimensions</span>

		<div class="natrul-calc__input-grid">
			<div class="natrul-calc__input-wrap">
				<label for="natrul-length"><?php esc_html_e( 'Length (m)', 'natrul' ); ?></label>
				<input type="number" id="natrul-length" step="0.01" min="0" placeholder="e.g. 4.5">
			</div>
			<div class="natrul-calc__input-wrap">
				<label for="natrul-width"><?php esc_html_e( 'Width (m)', 'natrul' ); ?></label>
				<input type="number" id="natrul-width" step="0.01" min="0" placeholder="e.g. 3.2">
			</div>
		</div>

		<div class="natrul-calc__divider">
			<div class="natrul-calc__divider-line"></div>
			<span class="natrul-calc__divider-text"><?php esc_html_e( 'or enter total area', 'natrul' ); ?></span>
			<div class="natrul-calc__divider-line"></div>
		</div>

		<div class="natrul-calc__input-wrap" style="margin-bottom: 20px;">
			<label for="natrul-area"><?php esc_html_e( 'Total area (m²)', 'natrul' ); ?></label>
			<input type="number" id="natrul-area" step="0.01" min="0" placeholder="e.g. 14.4">
		</div>

		<!-- Wastage toggle -->
		<div class="natrul-calc__toggle-row" id="natrul-wastage-row">
			<input type="checkbox" id="natrul-wastage" checked>
			<label for="natrul-wastage">
				<?php esc_html_e( 'Include 10% wastage allowance', 'natrul' ); ?>
				<span class="natrul-calc__toggle-sub">
					<?php esc_html_e( 'Recommended for cuts, joins, and irregularly shaped rooms', 'natrul' ); ?>
				</span>
			</label>
		</div>

		<!-- Varnish toggle — hidden for Recolour Glue-Down (watertight, not needed) -->
		<?php if ( $show_varnish ) : ?>
		<div class="natrul-calc__toggle-row" id="natrul-varnish-row">
			<input type="checkbox" id="natrul-varnish">
			<label for="natrul-varnish">
				<?php esc_html_e( 'Add all natural varnish', 'natrul' ); ?>
				<span class="natrul-calc__toggle-sub">
					<?php
					printf(
						/* translators: 1: coverage m², 2: price */
						esc_html__( 'One tin covers %1$sm² &middot; %2$s per tin', 'natrul' ),
						esc_html( $varnish_coverage ),
						esc_html( wc_price( $varnish_price ) )
					);
					?>
					<span class="natrul-calc__info-tag" id="natrul-varnish-info">ⓘ info</span>
				</span>
			</label>
		</div>
		<div class="natrul-calc__varnish-note" id="natrul-varnish-note">
			<?php if ( $is_recolour ) : ?>
				<?php esc_html_e( 'Factory-finished and ready to use. For kitchens and busy areas, varnish adds an extra layer of edge protection at the joints. The WEARPLUS® finish is highly water resistant. Varnish is optional on this range.', 'natrul' ); ?>
			<?php else : ?>
				<?php esc_html_e( 'Factory-finished and ready to use. For kitchens or busy areas, varnish adds extra edge sealing and protects against moisture at the joints.', 'natrul' ); ?>
			<?php endif; ?>
		</div>
		<?php endif; ?>

		<!-- Lead time note -->
		<?php if ( $is_special_order ) : ?>
		<div class="natrul-calc__lead-time">
			<?php printf(
				/* translators: %s: lead time string e.g. '4-8 weeks' */
				esc_html__( 'Made to order &middot; Allow %s for delivery', 'natrul' ),
				'<strong>' . esc_html__( '4-8 weeks', 'natrul' ) . '</strong>'
			); ?>
			<?php esc_html_e( ' This product is made specifically for your order and cannot be returned or exchanged once placed, unless it arrives faulty, damaged, or not as described.', 'natrul' ); ?>
		</div>
		<?php endif; ?>

		<!-- Results -->
		<div class="natrul-calc__results" id="natrul-results">
			<div class="natrul-calc__result-row">
				<span class="natrul-calc__result-label"><?php esc_html_e( 'Room area', 'natrul' ); ?></span>
				<span class="natrul-calc__result-value" id="natrul-r-area">—</span>
			</div>
			<div class="natrul-calc__result-row" id="natrul-r-wastage-row">
				<span class="natrul-calc__result-label"><?php esc_html_e( 'With wastage', 'natrul' ); ?></span>
				<span class="natrul-calc__result-value" id="natrul-r-wastage">—</span>
			</div>
			<div class="natrul-calc__result-row">
				<span class="natrul-calc__result-label"><?php esc_html_e( 'Packs needed', 'natrul' ); ?></span>
				<span class="natrul-calc__result-value" id="natrul-r-packs">—</span>
			</div>
			<div class="natrul-calc__result-row">
				<span class="natrul-calc__result-label"><?php esc_html_e( 'Flooring', 'natrul' ); ?></span>
				<span class="natrul-calc__result-value" id="natrul-r-flooring">—</span>
			</div>
			<div class="natrul-calc__result-row" id="natrul-r-varnish-row" style="display:none;">
				<span class="natrul-calc__result-label" id="natrul-r-varnish-label"><?php esc_html_e( 'Varnish', 'natrul' ); ?></span>
				<span class="natrul-calc__result-value" id="natrul-r-varnish">—</span>
			</div>
			<div class="natrul-calc__result-row natrul-calc__result-row--total">
				<span class="natrul-calc__result-label"><?php esc_html_e( 'Estimated total', 'natrul' ); ?></span>
				<span class="natrul-calc__result-value" id="natrul-r-total">—</span>
			</div>
		</div>

		<!-- Hidden data bridge from PHP → JS -->
		<div id="natrul-calc-data"
			data-pack-coverage="<?php echo esc_attr( $pack_coverage ); ?>"
			data-product-price="<?php echo esc_attr( $product_price ); ?>"
			data-varnish-price="<?php echo esc_attr( $varnish_price ); ?>"
			data-varnish-coverage="<?php echo esc_attr( $varnish_coverage ); ?>"
			data-product-id="<?php echo esc_attr( $product->get_id() ); ?>"
			data-varnish-id="<?php echo esc_attr( $varnish_product_id ); ?>"
			data-sample-id="<?php echo esc_attr( $sample_product_id ); ?>"
			data-show-varnish="<?php echo esc_attr( $show_varnish ? '1' : '0' ); ?>"
			data-is-gluedown="<?php echo esc_attr( $is_gluedown ? '1' : '0' ); ?>"
			data-unit="<?php echo esc_attr( $is_gluedown ? 'box' : 'pack' ); ?>"
			style="display:none;">
		</div>

		<button type="button" class="natrul-calc__btn-add" id="natrul-btn-add">
			<?php echo esc_html( $product->single_add_to_cart_text() ); ?>
		</button>
		<button type="button" class="natrul-calc__btn-sample" id="natrul-btn-sample">
			<?php esc_html_e( 'Order a Free Sample', 'natrul' ); ?>
		</button>
		<p class="natrul-calc__sample-note">
			<?php esc_html_e( 'First five samples free. £1 per extra sample after that.', 'natrul' ); ?>
		</p>

	</div><!-- .natrul-calc -->

	<script>
	document.addEventListener( 'DOMContentLoaded', function () {

		var dataEl       = document.getElementById( 'natrul-calc-data' );
		var PACK_COVERAGE  = parseFloat( dataEl.dataset.packCoverage );
		var PRODUCT_PRICE  = parseFloat( dataEl.dataset.productPrice );  // price per pack (inc. tax)
		var VARNISH_PRICE  = parseFloat( dataEl.dataset.varnishPrice );
		var VARNISH_COV    = parseInt(   dataEl.dataset.varnishCoverage, 10 );
		var PRODUCT_ID     = parseInt(   dataEl.dataset.productId, 10 );
		var VARNISH_ID     = parseInt(   dataEl.dataset.varnishId, 10 );
		var SAMPLE_ID      = parseInt(   dataEl.dataset.sampleId, 10 );
		var SHOW_VARNISH   = dataEl.dataset.showVarnish === '1';
		var UNIT           = dataEl.dataset.unit || 'pack'; // 'pack' or 'box'
		var CART_URL       = '<?php echo esc_js( wc_get_cart_url() ); ?>';

		var elLength       = document.getElementById( 'natrul-length' );
		var elWidth        = document.getElementById( 'natrul-width' );
		var elArea         = document.getElementById( 'natrul-area' );
		var elWastage      = document.getElementById( 'natrul-wastage' );
		var elVarnish      = document.getElementById( 'natrul-varnish' );
		var elVarnishInfo  = document.getElementById( 'natrul-varnish-info' );
		var elVarnishNote  = document.getElementById( 'natrul-varnish-note' );
		var elWastageRow   = document.getElementById( 'natrul-wastage-row' );
		var elVarnishRow   = document.getElementById( 'natrul-varnish-row' );

		var elResults      = document.getElementById( 'natrul-results' );
		var elRArea        = document.getElementById( 'natrul-r-area' );
		var elRWastageRow  = document.getElementById( 'natrul-r-wastage-row' );
		var elRWastage     = document.getElementById( 'natrul-r-wastage' );
		var elRPacks       = document.getElementById( 'natrul-r-packs' );
		var elRFlooring    = document.getElementById( 'natrul-r-flooring' );
		var elRVarnishRow  = document.getElementById( 'natrul-r-varnish-row' );
		var elRVarnishLbl  = document.getElementById( 'natrul-r-varnish-label' );
		var elRVarnish     = document.getElementById( 'natrul-r-varnish' );
		var elRTotal       = document.getElementById( 'natrul-r-total' );

		var btnAdd         = document.getElementById( 'natrul-btn-add' );
		var btnSample      = document.getElementById( 'natrul-btn-sample' );

		var currentPacks = 0;
		var currentArea  = 0;

		// ── Helpers ────────────────────────────────────────────
		function fmtCurrency( n ) {
			return new Intl.NumberFormat( 'en-GB', {
				style: 'currency', currency: 'GBP', minimumFractionDigits: 2
			} ).format( n );
		}

		// ── Main calculation ───────────────────────────────────
		function calc() {
			var l      = parseFloat( elLength.value ) || 0;
			var w      = parseFloat( elWidth.value )  || 0;
			var direct = parseFloat( elArea.value )   || 0;
			var rawArea = direct > 0 ? direct : l * w;

			currentArea = rawArea;

			if ( rawArea <= 0 ) {
				elResults.style.display = 'none';
				btnAdd.style.display    = 'none';
				currentPacks = 0;
				return;
			}

			var useWastage    = elWastage.checked;
			var useVarnish    = SHOW_VARNISH && elVarnish && elVarnish.checked;
			var effectiveArea = useWastage ? rawArea * 1.1 : rawArea;
			currentPacks      = Math.ceil( effectiveArea / PACK_COVERAGE );

			var flooringCost  = currentPacks * PRODUCT_PRICE;
			var varnishTins   = Math.ceil( rawArea / VARNISH_COV );
			var varnishCost   = useVarnish ? varnishTins * VARNISH_PRICE : 0;
			var total         = flooringCost + varnishCost;

			var unitSingular  = UNIT;
			var unitPlural    = UNIT + 's';

			// Populate rows
			elRArea.textContent    = rawArea.toFixed( 2 ) + ' m²';
			elRWastageRow.style.display = useWastage ? '' : 'none';
			elRWastage.textContent = effectiveArea.toFixed( 2 ) + ' m²';
			elRPacks.textContent   = currentPacks + ' ' + ( currentPacks === 1 ? unitSingular : unitPlural );
			elRFlooring.textContent = fmtCurrency( flooringCost );

			if ( elRVarnishRow ) {
				elRVarnishRow.style.display = useVarnish ? '' : 'none';
				if ( elRVarnishLbl ) elRVarnishLbl.textContent = 'Varnish (' + varnishTins + ( varnishTins === 1 ? ' tin)' : ' tins)' );
				if ( elRVarnish )    elRVarnish.textContent    = fmtCurrency( varnishCost );
			}
			elRTotal.textContent = fmtCurrency( total );

			btnAdd.textContent  = 'Add ' + currentPacks + ' ' + ( currentPacks === 1 ? unitSingular : unitPlural ) + ' to cart';
			elResults.style.display = 'block';
			btnAdd.style.display    = 'block';
		}

		// ── Input listeners ────────────────────────────────────
		[ elLength, elWidth ].forEach( function ( el ) {
			el.addEventListener( 'input', function () {
				elArea.value = '';
				calc();
			} );
		} );

		elArea.addEventListener( 'input', function () {
			elLength.value = '';
			elWidth.value  = '';
			calc();
		} );

		elWastage.addEventListener( 'change', calc );
		if ( elVarnish ) { elVarnish.addEventListener( 'change', calc ); }

		// Clicking the row toggles the checkbox
		elWastageRow.addEventListener( 'click', function ( e ) {
			if ( e.target !== elWastage ) {
				elWastage.checked = ! elWastage.checked;
				calc();
			}
		} );
		if ( elVarnishRow ) {
			elVarnishRow.addEventListener( 'click', function ( e ) {
				if ( e.target !== elVarnish && e.target !== elVarnishInfo ) {
					elVarnish.checked = ! elVarnish.checked;
					calc();
				}
			} );
		}

		// Varnish info note toggle
		if ( elVarnishInfo ) {
			elVarnishInfo.addEventListener( 'click', function ( e ) {
				e.stopPropagation();
				elVarnishNote.classList.toggle( 'is-open' );
			} );
		}

		// ── AJAX add-to-cart ───────────────────────────────────
		function ajaxAdd( productId, qty, extras ) {
			var data = new FormData();
			data.append( 'product_id', String( productId ) );
			data.append( 'quantity',   String( qty > 0 ? qty : 1 ) );
			if ( extras ) {
				Object.keys( extras ).forEach( function ( k ) {
					data.append( k, String( extras[ k ] ) );
				} );
			}
			return fetch( '/?wc-ajax=add_to_cart', {
				method: 'POST', body: data, credentials: 'same-origin'
			} );
		}

		btnAdd.addEventListener( 'click', function () {
			if ( currentPacks <= 0 ) { return; }
			ajaxAdd( PRODUCT_ID, currentPacks )
				.then( function () {
					if ( elVarnish.checked && currentArea > 0 ) {
						var tins = Math.ceil( currentArea / VARNISH_COV );
						if ( tins > 0 ) {
							return ajaxAdd( VARNISH_ID, tins );
						}
					}
				} )
				.finally( function () {
					window.location.href = CART_URL;
				} );
		} );

		btnSample.addEventListener( 'click', function () {
			window.location.href = '/?add-to-cart=' + SAMPLE_ID + '&quantity=1&free_sample=' + PRODUCT_ID;
		} );

		// ── Kill any rogue native WC buttons ──────────────────
		var wrap = document.getElementById( 'natrul-config' );
		function killRogues() {
			document.querySelectorAll(
				'div.product .summary form.cart, div.product .summary .single_add_to_cart_button'
			).forEach( function ( n ) {
				if ( ! wrap.contains( n ) ) { n.remove(); }
			} );
		}
		killRogues();
		if ( window.jQuery ) {
			jQuery( document.body ).on(
				'wc_fragments_refreshed wc_fragments_loaded updated_wc_div',
				killRogues
			);
		} else {
			new MutationObserver( killRogues ).observe( document.body, { childList: true, subtree: true } );
		}

	} ); // DOMContentLoaded
	</script>

	<?php
} ); // end woocommerce_before_add_to_cart_form


/* ==========================================================================
   Sample add-to-cart: dedicated AJAX handler
   Passes natrul_sample_for directly into WC()->cart->add_to_cart() so it
   is never dependent on ambient $_REQUEST state inside a filter.
   ========================================================================== */

add_action( 'wp_ajax_natrul_add_sample',        'natrul_ajax_add_sample' );
add_action( 'wp_ajax_nopriv_natrul_add_sample', 'natrul_ajax_add_sample' );


function natrul_normalize_sample_installation_mode( string $mode ): string {
	$mode = strtolower( trim( wp_strip_all_tags( $mode ) ) );
	$mode = str_replace( [ '_', '-' ], ' ', $mode );
	return ( str_contains( $mode, 'stick' ) || str_contains( $mode, 'glue' ) || str_contains( $mode, 'down' ) ) ? 'stick-down' : 'floating-floor';
}

function natrul_sample_installation_label( string $mode ): string {
	return 'stick-down' === natrul_normalize_sample_installation_mode( $mode ) ? __( 'Stick down sample', 'natrul' ) : __( 'Floating sample', 'natrul' );
}

function natrul_ajax_add_sample(): void {
	check_ajax_referer( 'natrul_add_sample', 'nonce' );

	$sample_id = absint( $_POST['sample_id'] ?? 0 );
	$parent_id = absint( $_POST['parent_id'] ?? 0 );
	$sample_mode = natrul_normalize_sample_installation_mode( sanitize_text_field( wp_unslash( $_POST['sample_installation_mode'] ?? '' ) ) );
	$sample_label = natrul_sample_installation_label( $sample_mode );

	if ( ! $sample_id ) {
		wp_send_json_error( [ 'message' => 'Invalid sample product ID.' ] );
		return;
	}

	$cart_item_data = $parent_id ? [ 'natrul_sample_for' => $parent_id ] : [];
	$cart_item_data['natrul_sample_installation_mode']  = $sample_mode;
	$cart_item_data['natrul_sample_installation_label'] = $sample_label;

	$result = WC()->cart->add_to_cart( $sample_id, 1, 0, [], $cart_item_data );

	if ( false !== $result ) {
		wp_send_json_success( [ 'cart_url' => wc_get_cart_url() ] );
	} else {
		wp_send_json_error( [ 'message' => wc_print_notices( true ) ] );
	}
}

/* ==========================================================================
   Sample cart display: name, image, link, order meta
   ========================================================================== */

// Keep the filter so any legacy GET-based adds (e.g. plain ?add-to-cart= URLs)
// still carry natrul_sample_for through if free_sample happens to be present.
add_filter( 'woocommerce_add_cart_item_data', function ( $cart_item_data, $product_id, $variation_id ) {
	$parent_id   = 0;
	$free_sample = isset( $_REQUEST['free_sample'] ) ? absint( $_REQUEST['free_sample'] ) : 0;
	if ( $free_sample > 0 ) { $parent_id = $free_sample; }
	$sample_for  = isset( $_REQUEST['sample_for'] )  ? absint( $_REQUEST['sample_for'] )  : 0;
	if ( $sample_for > 0 )  { $parent_id = $sample_for; }
	if ( $parent_id > 0 ) { $cart_item_data['natrul_sample_for'] = $parent_id; }
	if ( ! empty( $_REQUEST['sample_installation_mode'] ) ) {
		$sample_mode = natrul_normalize_sample_installation_mode( sanitize_text_field( wp_unslash( $_REQUEST['sample_installation_mode'] ) ) );
		$cart_item_data['natrul_sample_installation_mode']  = $sample_mode;
		$cart_item_data['natrul_sample_installation_label'] = natrul_sample_installation_label( $sample_mode );
	}
	return $cart_item_data;
}, 20, 3 );

/**
 * Block cart (WooCommerce Store API) reads from the line item WC_Product, not
 * classic filters like woocommerce_cart_item_thumbnail. Mirror the parent
 * product image and a human-readable name onto the sample line item object.
 */
function natrul_apply_sample_line_product_overrides( array $cart_item ): array {
	if ( empty( $cart_item['natrul_sample_for'] ) || empty( $cart_item['data'] ) || ! $cart_item['data'] instanceof WC_Product ) {
		return $cart_item;
	}
	$parent = wc_get_product( absint( $cart_item['natrul_sample_for'] ) );
	if ( ! $parent ) {
		return $cart_item;
	}
	$line = $cart_item['data'];
	$sample_label = ! empty( $cart_item['natrul_sample_installation_label'] ) ? sanitize_text_field( (string) $cart_item['natrul_sample_installation_label'] ) : __( 'Sample', 'natrul' );
	$parent_image = (int) $parent->get_image_id();
	if ( $parent_image > 0 ) {
		$line->set_image_id( $parent_image );
	}
	$parent_title = wp_strip_all_tags( $parent->get_name() );
	$line->set_name(
		sprintf(
			/* translators: 1: sample type, 2: parent product title */
			__( '%1$s of %2$s', 'natrul' ),
			$sample_label,
			$parent_title
		)
	);
	return $cart_item;
}

add_filter( 'woocommerce_add_cart_item', function ( array $cart_item, $cart_item_key ): array {
	return natrul_apply_sample_line_product_overrides( $cart_item );
}, 20, 2 );

add_filter( 'woocommerce_get_cart_item_from_session', function ( array $cart_item, array $values, $cart_item_key ): array {
	if ( ! empty( $values['natrul_sample_for'] ) ) {
		$cart_item['natrul_sample_for'] = absint( $values['natrul_sample_for'] );
	}
	if ( ! empty( $values['natrul_sample_installation_mode'] ) ) {
		$cart_item['natrul_sample_installation_mode'] = natrul_normalize_sample_installation_mode( (string) $values['natrul_sample_installation_mode'] );
	}
	if ( ! empty( $values['natrul_sample_installation_label'] ) ) {
		$cart_item['natrul_sample_installation_label'] = sanitize_text_field( (string) $values['natrul_sample_installation_label'] );
	}
	return natrul_apply_sample_line_product_overrides( $cart_item );
}, 20, 3 );

add_filter( 'woocommerce_cart_item_name', function ( $name, $cart_item, $cart_item_key ) {
	if ( empty( $cart_item['natrul_sample_for'] ) ) { return $name; }
	$parent = wc_get_product( $cart_item['natrul_sample_for'] );
	if ( ! $parent ) { return $name; }
	$url   = get_permalink( $parent->get_id() );
	$pname = esc_html( $parent->get_name() );
	$sample_label = ! empty( $cart_item['natrul_sample_installation_label'] ) ? sanitize_text_field( (string) $cart_item['natrul_sample_installation_label'] ) : __( 'Sample', 'natrul' );
	return '<a href="' . esc_url( $url ) . '">' . esc_html( $sample_label ) . ' of ' . $pname . '</a>';
}, 20, 3 );

add_filter( 'woocommerce_cart_item_thumbnail', function ( $thumb, $cart_item ) {
	if ( empty( $cart_item['natrul_sample_for'] ) ) { return $thumb; }
	$pid = absint( $cart_item['natrul_sample_for'] );
	$img = get_the_post_thumbnail( $pid, 'woocommerce_thumbnail' );
	if ( ! $img ) { return $thumb; }
	$url = get_permalink( $pid );
	return '<a href="' . esc_url( $url ) . '">' . $img . '</a>';
}, 20, 2 );

add_filter( 'woocommerce_cart_item_permalink', function ( $permalink, $cart_item ) {
	if ( empty( $cart_item['natrul_sample_for'] ) ) { return $permalink; }
	$url = get_permalink( absint( $cart_item['natrul_sample_for'] ) );
	return $url ?: $permalink;
}, 20, 2 );


add_filter( 'woocommerce_get_item_data', function ( array $item_data, array $cart_item ): array {
	if ( empty( $cart_item['natrul_sample_for'] ) ) {
		return $item_data;
	}
	$sample_label = ! empty( $cart_item['natrul_sample_installation_label'] ) ? sanitize_text_field( (string) $cart_item['natrul_sample_installation_label'] ) : __( 'Sample', 'natrul' );
	$item_data[] = [
		'key'   => __( 'Sample type', 'natrul' ),
		'value' => $sample_label,
	];
	return $item_data;
}, 20, 2 );

add_filter( 'woocommerce_store_api_cart_item_permalink', function ( $permalink, $cart_item ) {
	if ( ! empty( $cart_item['natrul_sample_for'] ) ) {
		$url = get_permalink( absint( $cart_item['natrul_sample_for'] ) );
		return $url ?: $permalink;
	}
	if ( ! empty( $cart_item['variation_id'] ) ) {
		$url = get_permalink( absint( $cart_item['variation_id'] ) );
		if ( $url ) { return $url; }
	}
	if ( ! empty( $cart_item['product_id'] ) ) {
		$url = get_permalink( absint( $cart_item['product_id'] ) );
		if ( $url ) { return $url; }
	}
	return $permalink;
}, 20, 2 );

add_action( 'woocommerce_checkout_create_order_line_item', function ( $item, $cart_item_key, $values ) {
	if ( empty( $values['natrul_sample_for'] ) ) { return; }
	$parent = wc_get_product( $values['natrul_sample_for'] );
	if ( $parent ) {
		$item->add_meta_data( 'Free sample for', $parent->get_name(), true );
	}
	$sample_label = ! empty( $values['natrul_sample_installation_label'] ) ? sanitize_text_field( (string) $values['natrul_sample_installation_label'] ) : '';
	if ( $sample_label ) {
		$item->add_meta_data( 'Sample type', $sample_label, true );
	}
}, 20, 3 );
