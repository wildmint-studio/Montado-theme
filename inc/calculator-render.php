<?php
/**
 * Natrul Calculator — render partial
 * Included directly from woocommerce/single-product.php.
 * $product is available from the calling template.
 *
 * @package natrul
 */

defined( 'ABSPATH' ) || exit;

$natrul_calc_variation = isset( $natrul_calc_variation ) && is_array( $natrul_calc_variation ) ? $natrul_calc_variation : null;
$parent_pack_coverage = get_post_meta( $product->get_id(), '_pack_coverage', true );
$pack_coverage        = (float) ( $natrul_calc_variation['coverage'] ?? ( $parent_pack_coverage ?: 1.98 ) );
$price_per_m2         = (float) ( $natrul_calc_variation['price'] ?? wc_get_price_including_tax( $product ) );
$product_price        = (float) ( $natrul_calc_variation['pack_price'] ?? ( $pack_coverage * $price_per_m2 ) ); // price per pack

$installation_type    = get_post_meta( $product->get_id(), '_installation_type', true );
$lead_time            = get_post_meta( $product->get_id(), '_lead_time', true );
$is_gluedown          = (bool) ( $natrul_calc_variation['is_gluedown'] ?? ( strtolower( $installation_type ) === 'glue-down' ) );
$show_varnish         = (bool) ( $natrul_calc_variation['show_varnish'] ?? ! $is_gluedown );
$unit                 = (string) ( $natrul_calc_variation['unit'] ?? ( $is_gluedown ? 'box' : 'pack' ) );
$sample_installation_mode  = $is_gluedown ? 'stick-down' : 'floating-floor';
$sample_installation_label = $is_gluedown ? __( 'Stick down sample', 'natrul' ) : __( 'Floating sample', 'natrul' );
$parent_product_id    = $product->get_id();
$selected_product_id  = (int) ( $natrul_calc_variation['id'] ?? $product->get_id() );
$variation_attributes = (array) ( $natrul_calc_variation['attributes'] ?? [] );

// Recolour minimum order quantity: 30m2
$min_area = isset( $is_recolour ) && $is_recolour ? 30 : 0;

$varnish_product_id = 969;
$varnish_coverage   = 25;
$varnish_product    = wc_get_product( $varnish_product_id );
$varnish_price      = $varnish_product ? (float) wc_get_price_including_tax( $varnish_product ) : 170;
?>

<style>
	.single-product div.product .summary form.cart { display: none !important; }
	.natrul-calc { max-width: 520px; }
	.natrul-calc__label { font-size: 12px; color: #767676; letter-spacing: 0.06em; text-transform: uppercase; margin: 0 0 10px; font-weight: 500; display: block; }
	.natrul-calc__input-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 6px; }
	.natrul-calc__input-wrap { display: flex; flex-direction: column; gap: 5px; }
	.natrul-calc__input-wrap label { font-size: 12px; color: #767676; }
	.natrul-calc input[type="number"] { width: 100%; padding: 10px 14px; font-size: 15px; border: 1px solid #ddd; border-radius: 8px; box-sizing: border-box; font-family: inherit; background: #fff; color: #32373c; transition: border-color 0.2s, box-shadow 0.2s; -moz-appearance: textfield; }
	.natrul-calc input[type="number"]::-webkit-inner-spin-button { -webkit-appearance: none; }
	.natrul-calc input[type="number"]:focus { outline: none; border-color: #32373c; box-shadow: 0 0 0 3px rgba(50,55,60,0.1); }
	.natrul-calc__divider { display: flex; align-items: center; gap: 12px; margin: 14px 0; }
	.natrul-calc__divider-line { flex: 1; height: 1px; background: #e8e8e8; }
	.natrul-calc__divider-text { font-size: 12px; color: #767676; white-space: nowrap; }
	.natrul-calc__toggle-row { display: flex; align-items: flex-start; gap: 10px; padding: 13px 14px; background: #f5f5f5; border: 1px solid #e8e8e8; border-radius: 8px; margin-bottom: 12px; cursor: pointer; }
	.natrul-calc__toggle-row input[type="checkbox"] { width: 16px; height: 16px; margin-top: 2px; flex-shrink: 0; cursor: pointer; accent-color: #32373c; }
	.natrul-calc__toggle-row label { font-size: 14px; color: #32373c; cursor: pointer; flex: 1; line-height: 1.5; }
	.natrul-calc__toggle-sub { font-size: 12px; color: #767676; display: block; margin-top: 3px; line-height: 1.5; }
	.natrul-calc__varnish-note { display: none; font-size: 13px; color: #5a5a5a; background: #f5f5f5; border: 1px solid #e8e8e8; border-radius: 8px; padding: 12px 14px; margin-top: -4px; margin-bottom: 12px; line-height: 1.6; }
	.natrul-calc__varnish-note.is-open { display: block; }
	.natrul-calc__info-tag { display: inline-block; font-size: 11px; color: #767676; border: 1px solid #bbb; border-radius: 20px; padding: 1px 7px; margin-left: 6px; cursor: pointer; vertical-align: middle; line-height: 1.6; }
	.natrul-calc__results { display: none; background: #fff; border: 1px solid #e8e8e8; border-radius: 10px; overflow: hidden; margin-bottom: 16px; }
	.natrul-calc__result-row { display: flex; justify-content: space-between; align-items: baseline; padding: 12px 18px; border-bottom: 1px solid #f0f0f0; }
	.natrul-calc__result-row:last-child { border-bottom: none; }
	.natrul-calc__result-label { font-size: 14px; color: #767676; }
	.natrul-calc__result-value { font-size: 15px; color: #32373c; font-weight: 500; }
	.natrul-calc__result-row--total .natrul-calc__result-label { font-weight: 500; color: #32373c; }
	.natrul-calc__result-row--total .natrul-calc__result-value { font-size: 22px; }

	/* Add to cart button — visible from page load, inactive until area entered */
	.natrul-calc__btn-add,
	.natrul-calc__btn-sample { display: block; width: 100%; max-width: 520px; height: 56px; font-size: 16px; font-weight: 600; font-family: inherit; border: none; border-radius: 12px; cursor: pointer; margin-bottom: 10px; box-sizing: border-box; transition: opacity 0.2s, background 0.2s; }
	.natrul-calc__btn-add { background: #32373c; color: #fff; opacity: 0.38; cursor: default; }
	.natrul-calc__btn-add.is-ready { opacity: 1; cursor: pointer; }
	.natrul-calc__btn-add.is-ready:hover { opacity: 0.85; }
	.natrul-calc__btn-add.is-blocked { opacity: 0.38; cursor: default; }
	.natrul-calc__btn-sample { background: #1F3A2E; color: #fff; }
	.natrul-calc__btn-sample:hover { opacity: 0.85; }
	.natrul-calc__sample-note { font-size: 13px; color: #767676; text-align: center; margin: -4px 0 0; line-height: 1.55; }
	.natrul-calc__lead-time { font-size: 13px; color: #5a5a5a; background: #faf8f4; border: 1px solid #e8e8e8; border-radius: 8px; padding: 11px 14px; margin-bottom: 12px; line-height: 1.6; }
	.natrul-calc__room { margin-bottom: 10px; }
	.natrul-calc__room-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px; }
	.natrul-calc__room-label { font-size: 12px; color: #767676; text-transform: uppercase; letter-spacing: 0.06em; }
	.natrul-calc__room-remove { background: none; border: none; color: #999; font-size: 18px; cursor: pointer; padding: 0 2px; line-height: 1; display: none; }
	.natrul-calc__room-remove:hover { color: #32373c; }
	.natrul-calc__add-room { background: none; border: 1px solid #ddd; border-radius: 8px; padding: 8px 14px; font-size: 13px; color: #555; cursor: pointer; margin-bottom: 14px; font-family: inherit; transition: border-color 0.2s; }
	.natrul-calc__add-room:hover { border-color: #32373c; color: #32373c; }

	/* Recolour MOQ notice */
	.natrul-calc__moq-notice { font-size: 12px; letter-spacing: 0.06em; text-transform: uppercase; color: var(--wp--preset--color--ink-muted, #7a6a50); background: transparent; border: none; border-top: 1px solid rgba(26,22,16,0.08); padding: 12px 0 0; margin-bottom: 16px; line-height: 1.6; }

	/* Phone order link */
	.natrul-calc__phone-link { display: block; text-align: center; margin: 14px 0 0; padding-top: 14px; border-top: 1px solid rgba(26,22,16,0.08); }
	.natrul-calc__phone-link a { display: inline-flex; align-items: center; gap: 6px; font-family: var(--wp--preset--font-family--sans, Jost, sans-serif); font-size: 12px; font-weight: 400; letter-spacing: 0.1em; text-transform: uppercase; color: var(--wp--preset--color--ink-muted, #7a6a50); text-decoration: none; transition: color 0.2s; }
	.natrul-calc__phone-link a:hover { color: var(--wp--preset--color--ink, #1a1610); }
	.natrul-calc__phone-link a svg { width: 13px; height: 13px; stroke: currentColor; fill: none; stroke-width: 1.6; flex-shrink: 0; transition: transform 0.2s; }
	.natrul-calc__phone-link a:hover svg { transform: translateX(2px); }
</style>

<div class="natrul-calc" id="natrul-config">

	<span class="natrul-calc__label"><?php esc_html_e( 'Calculate your area', 'natrul' ); ?></span>

	<div id="natrul-rooms">
		<div class="natrul-calc__room" data-room="1">
			<div class="natrul-calc__room-header">
				<span class="natrul-calc__room-label"><?php esc_html_e( 'Room 1', 'natrul' ); ?></span>
			</div>
			<div class="natrul-calc__input-grid">
				<div class="natrul-calc__input-wrap">
					<label><?php esc_html_e( 'Length (m)', 'natrul' ); ?></label>
					<input type="number" class="natrul-calc__length" step="0.01" min="0" placeholder="e.g. 4.5">
				</div>
				<div class="natrul-calc__input-wrap">
					<label><?php esc_html_e( 'Width (m)', 'natrul' ); ?></label>
					<input type="number" class="natrul-calc__width" step="0.01" min="0" placeholder="e.g. 3.2">
				</div>
			</div>
		</div>
	</div>

	<button type="button" id="natrul-add-room" class="natrul-calc__add-room">
		+ <?php esc_html_e( 'Add another room', 'natrul' ); ?>
	</button>

	<div class="natrul-calc__divider">
		<div class="natrul-calc__divider-line"></div>
		<span class="natrul-calc__divider-text"><?php esc_html_e( 'or enter total area', 'natrul' ); ?></span>
		<div class="natrul-calc__divider-line"></div>
	</div>

	<div class="natrul-calc__input-wrap" style="margin-bottom: 20px;">
		<label for="natrul-area"><?php esc_html_e( 'Total area (m²)', 'natrul' ); ?></label>
		<input type="number" id="natrul-area" step="0.01" min="0" placeholder="e.g. 14.4">
	</div>

	<div class="natrul-calc__toggle-row" id="natrul-wastage-row">
		<input type="checkbox" id="natrul-wastage" checked>
		<label for="natrul-wastage">
			<?php esc_html_e( 'Include 10% wastage allowance', 'natrul' ); ?>
			<span class="natrul-calc__toggle-sub">
				<?php esc_html_e( 'Recommended for cuts, joins, and irregularly shaped rooms', 'natrul' ); ?>
			</span>
		</label>
	</div>

	<?php if ( $show_varnish ) : ?>
	<div class="natrul-calc__toggle-row" id="natrul-varnish-row">
		<input type="checkbox" id="natrul-varnish">
		<label for="natrul-varnish">
			<?php esc_html_e( 'Add all natural varnish', 'natrul' ); ?>
			<span class="natrul-calc__toggle-sub">
				<?php printf(
					/* translators: 1: coverage m², 2: price */
					esc_html__( 'One tin covers %1$sm² &middot; %2$s per tin', 'natrul' ),
					esc_html( $varnish_coverage ),
					wp_kses_post( wc_price( $varnish_price ) )
				); ?>
				<span class="natrul-calc__info-tag" id="natrul-varnish-info">ⓘ info</span>
			</span>
		</label>
	</div>
	<div class="natrul-calc__varnish-note" id="natrul-varnish-note">
		<?php esc_html_e( 'Factory-finished and ready to use. For kitchens or busy areas, varnish adds extra edge sealing and protects against moisture at the joints.', 'natrul' ); ?>
	</div>
	<?php endif; ?>

	<?php
	$natrul_calc_is_special_order = isset( $is_special_order ) ? $is_special_order : ( $lead_time && strpos( strtolower( $lead_time ), 'week' ) !== false );
	?>
	<?php if ( $natrul_calc_is_special_order ) : ?>
	<div class="natrul-calc__lead-time">
		<?php printf(
			esc_html__( 'Made to order. Allow %s for delivery.', 'natrul' ),
			'<strong>' . esc_html__( '4-8 weeks', 'natrul' ) . '</strong>'
		); ?>
		<?php esc_html_e( ' This product is made specifically for your order and cannot be returned or exchanged once placed, unless it arrives faulty, damaged, or not as described.', 'natrul' ); ?>
	</div>
	<?php endif; ?>

	<?php if ( $min_area > 0 ) : ?>
	<div class="natrul-calc__moq-notice" id="natrul-moq-notice">
		<?php esc_html_e( 'Made to order. Minimum order 30m&#178;.', 'natrul' ); ?>
	</div>
	<?php endif; ?>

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

	<div id="natrul-calc-data"
		data-pack-coverage="<?php echo esc_attr( $pack_coverage ); ?>"
		data-product-price="<?php echo esc_attr( $product_price ); ?>"
		data-varnish-price="<?php echo esc_attr( $varnish_price ); ?>"
		data-varnish-coverage="<?php echo esc_attr( $varnish_coverage ); ?>"
		data-product-id="<?php echo esc_attr( $selected_product_id ); ?>"
		data-parent-id="<?php echo esc_attr( $parent_product_id ); ?>"
		data-variation-id="<?php echo esc_attr( $selected_product_id !== $parent_product_id ? $selected_product_id : 0 ); ?>"
		data-variation-attributes="<?php echo esc_attr( wp_json_encode( $variation_attributes ) ); ?>"
		data-varnish-id="<?php echo esc_attr( $varnish_product_id ); ?>"
		data-show-varnish="<?php echo esc_attr( $show_varnish ? '1' : '0' ); ?>"
		data-unit="<?php echo esc_attr( $unit ); ?>"
		data-sample-installation-mode="<?php echo esc_attr( $sample_installation_mode ); ?>"
		data-sample-installation-label="<?php echo esc_attr( $sample_installation_label ); ?>"
		data-min-area="<?php echo esc_attr( $min_area ); ?>"
		style="display:none;">
	</div>

	<button type="button" class="natrul-calc__btn-add" id="natrul-btn-add" disabled>
		<?php esc_html_e( 'Enter your area to add to cart', 'natrul' ); ?>
	</button>
	<button type="button" class="natrul-calc__btn-sample" id="natrul-btn-sample">
		<?php esc_html_e( 'Order a Free Sample', 'natrul' ); ?>
	</button>

	<p class="natrul-calc__phone-link">
		<a href="<?php echo esc_url( home_url( '/contact/?subject=order' ) ); ?>">
			<?php esc_html_e( 'Prefer to order over the phone?', 'natrul' ); ?>
			<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
			<?php esc_html_e( 'Get in touch', 'natrul' ); ?>
		</a>
	</p>

</div><!-- .natrul-calc -->

<script>
document.addEventListener( 'DOMContentLoaded', function () {

	var dataEl         = document.getElementById( 'natrul-calc-data' );
	var PACK_COVERAGE  = parseFloat( dataEl.dataset.packCoverage );
	var PRODUCT_PRICE  = parseFloat( dataEl.dataset.productPrice );
	var VARNISH_PRICE  = parseFloat( dataEl.dataset.varnishPrice );
	var VARNISH_COV    = parseInt(   dataEl.dataset.varnishCoverage, 10 );
	var PRODUCT_ID     = parseInt(   dataEl.dataset.productId, 10 );
	var PARENT_ID      = parseInt(   dataEl.dataset.parentId || dataEl.dataset.productId, 10 );
	var VARIATION_ID   = parseInt(   dataEl.dataset.variationId || '0', 10 );
	var VAR_ATTRIBUTES = {};
	try { VAR_ATTRIBUTES = JSON.parse( dataEl.dataset.variationAttributes || '{}' ); } catch ( e ) { VAR_ATTRIBUTES = {}; }
	var SELECTED_IS_FALLBACK = false;
	var RESOLVED_VARIATION_ID = VARIATION_ID;
	var RESOLVED_ATTRIBUTES = Object.assign( {}, VAR_ATTRIBUTES );
	var VARNISH_ID     = parseInt(   dataEl.dataset.varnishId, 10 );
	var SHOW_VARNISH   = dataEl.dataset.showVarnish === '1';
	var UNIT           = dataEl.dataset.unit || 'pack';
	var SAMPLE_MODE    = dataEl.dataset.sampleInstallationMode || 'floating-floor';
	var SAMPLE_LABEL   = dataEl.dataset.sampleInstallationLabel || 'Floating sample';
	var MIN_AREA       = parseFloat( dataEl.dataset.minArea || '0' );

	document.addEventListener( 'natrul:variationChanged', function ( event ) {
		var detail = event.detail || {};
		PACK_COVERAGE  = parseFloat( detail.coverage ) || PACK_COVERAGE;
		PRODUCT_PRICE  = parseFloat( detail.pack_price ) || PRODUCT_PRICE;
		PRODUCT_ID     = parseInt( detail.id || PRODUCT_ID, 10 );
		PARENT_ID      = parseInt( detail.parent_id || PARENT_ID, 10 );
		VARIATION_ID   = parseInt( detail.id || 0, 10 );
		VAR_ATTRIBUTES = detail.attributes || {};
		SELECTED_IS_FALLBACK = !! detail.is_fallback;
		RESOLVED_VARIATION_ID = parseInt( detail.resolved_variation_id || detail.id || 0, 10 );
		RESOLVED_ATTRIBUTES = detail.resolved_attributes || detail.attributes || {};
		SHOW_VARNISH   = !! detail.show_varnish;
		UNIT           = detail.unit || UNIT;
		SAMPLE_MODE    = detail.mode === 'stick-down' ? 'stick-down' : 'floating-floor';
		SAMPLE_LABEL   = detail.mode === 'stick-down' ? 'Stick down sample' : 'Floating sample';
		if ( dataEl ) {
			dataEl.dataset.packCoverage = String( PACK_COVERAGE );
			dataEl.dataset.productPrice = String( PRODUCT_PRICE );
			dataEl.dataset.productId = String( PRODUCT_ID );
			dataEl.dataset.parentId = String( PARENT_ID );
			dataEl.dataset.variationId = String( VARIATION_ID );
			dataEl.dataset.variationAttributes = JSON.stringify( VAR_ATTRIBUTES );
			dataEl.dataset.showVarnish = SHOW_VARNISH ? '1' : '0';
			dataEl.dataset.unit = UNIT;
			dataEl.dataset.sampleInstallationMode = SAMPLE_MODE;
			dataEl.dataset.sampleInstallationLabel = SAMPLE_LABEL;
		}
		if ( elVarnishRow ) { elVarnishRow.style.display = SHOW_VARNISH ? '' : 'none'; }
		if ( elVarnish && ! SHOW_VARNISH ) { elVarnish.checked = false; }
		calc();
	} );

	var elRoomsWrap    = document.getElementById( 'natrul-rooms' );
	var elAddRoom      = document.getElementById( 'natrul-add-room' );
	var elArea         = document.getElementById( 'natrul-area' );
	var roomCount      = 1;
	var elWastage      = document.getElementById( 'natrul-wastage' );
	var elVarnish      = document.getElementById( 'natrul-varnish' );
	var elVarnishInfo  = document.getElementById( 'natrul-varnish-info' );
	var elVarnishNote  = document.getElementById( 'natrul-varnish-note' );
	var elWastageRow   = document.getElementById( 'natrul-wastage-row' );
	var elVarnishRow   = document.getElementById( 'natrul-varnish-row' );
	var elMoqNotice    = document.getElementById( 'natrul-moq-notice' );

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

	function fmtCurrency( n ) {
		return new Intl.NumberFormat( 'en-GB', { style: 'currency', currency: 'GBP', minimumFractionDigits: 2 } ).format( n );
	}

	function getRoomsArea() {
		var total = 0;
		elRoomsWrap.querySelectorAll( '.natrul-calc__room' ).forEach( function ( room ) {
			var l = parseFloat( room.querySelector( '.natrul-calc__length' ).value ) || 0;
			var w = parseFloat( room.querySelector( '.natrul-calc__width' ).value )  || 0;
			total += l * w;
		} );
		return total;
	}

	function bindRoom( room ) {
		room.querySelectorAll( 'input' ).forEach( function ( input ) {
			input.addEventListener( 'input', function () { elArea.value = ''; calc(); } );
		} );
		var removeBtn = room.querySelector( '.natrul-calc__room-remove' );
		if ( removeBtn ) {
			removeBtn.addEventListener( 'click', function () {
				room.remove();
				updateRemoveBtns();
				calc();
			} );
		}
	}

	function updateRemoveBtns() {
		var rooms = elRoomsWrap.querySelectorAll( '.natrul-calc__room' );
		rooms.forEach( function ( r ) {
			var btn = r.querySelector( '.natrul-calc__room-remove' );
			if ( btn ) { btn.style.display = rooms.length > 1 ? 'inline-block' : 'none'; }
		} );
	}

	bindRoom( elRoomsWrap.querySelector( '.natrul-calc__room' ) );

	elAddRoom.addEventListener( 'click', function () {
		roomCount++;
		var newRoom = document.createElement( 'div' );
		newRoom.className = 'natrul-calc__room';
		newRoom.dataset.room = roomCount;
		newRoom.innerHTML =
			'<div class="natrul-calc__room-header">' +
				'<span class="natrul-calc__room-label">Room ' + roomCount + '</span>' +
				'<button type="button" class="natrul-calc__room-remove" aria-label="Remove room">&times;</button>' +
			'</div>' +
			'<div class="natrul-calc__input-grid">' +
				'<div class="natrul-calc__input-wrap"><label>Length (m)</label><input type="number" class="natrul-calc__length" step="0.01" min="0" placeholder="e.g. 4.5"></div>' +
				'<div class="natrul-calc__input-wrap"><label>Width (m)</label><input type="number" class="natrul-calc__width" step="0.01" min="0" placeholder="e.g. 3.2"></div>' +
			'</div>';
		elRoomsWrap.appendChild( newRoom );
		bindRoom( newRoom );
		updateRemoveBtns();
		newRoom.querySelector( '.natrul-calc__length' ).focus();
		elArea.value = '';
		calc();
	} );

	function calc() {
		var roomsArea = getRoomsArea();
		var direct    = parseFloat( elArea.value ) || 0;
		var rawArea   = direct > 0 ? direct : roomsArea;

		currentArea = rawArea;

		if ( rawArea <= 0 ) {
			elResults.style.display = 'none';
			btnAdd.textContent = <?php echo wp_json_encode( __( 'Enter your area to add to cart', 'natrul' ) ); ?>;
			btnAdd.disabled    = true;
			btnAdd.classList.remove( 'is-ready', 'is-blocked' );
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

		elRArea.textContent         = rawArea.toFixed( 2 ) + ' m\u00B2';
		elRWastageRow.style.display = useWastage ? '' : 'none';
		elRWastage.textContent      = effectiveArea.toFixed( 2 ) + ' m\u00B2';
		elRPacks.textContent        = currentPacks + ' ' + ( currentPacks === 1 ? unitSingular : unitPlural );
		elRFlooring.textContent     = fmtCurrency( flooringCost );
		if ( elRVarnishRow ) {
			elRVarnishRow.style.display = useVarnish ? '' : 'none';
			if ( elRVarnishLbl ) elRVarnishLbl.textContent = 'Varnish (' + varnishTins + ( varnishTins === 1 ? ' tin)' : ' tins)' );
			if ( elRVarnish )    elRVarnish.textContent    = fmtCurrency( varnishCost );
		}
		elRTotal.textContent = fmtCurrency( total );
		elResults.style.display = 'block';

		// MOQ check for Recolour
		var belowMoq = MIN_AREA > 0 && rawArea < MIN_AREA;

		if ( belowMoq ) {
			btnAdd.textContent = 'Minimum order ' + MIN_AREA + 'm\u00B2 \u2014 add more area to continue';
			btnAdd.disabled    = true;
			btnAdd.classList.remove( 'is-ready' );
			btnAdd.classList.add( 'is-blocked' );
		} else {
			btnAdd.textContent = 'Add ' + currentPacks + ' ' + ( currentPacks === 1 ? unitSingular : unitPlural ) + ' to cart';
			btnAdd.disabled    = false;
			btnAdd.classList.remove( 'is-blocked' );
			btnAdd.classList.add( 'is-ready' );
		}
	}

	elArea.addEventListener( 'input', function () {
		elRoomsWrap.querySelectorAll( 'input' ).forEach( function ( i ) { i.value = ''; } );
		calc();
	} );
	elWastage.addEventListener( 'change', calc );
	if ( elVarnish ) { elVarnish.addEventListener( 'change', calc ); }

	elWastageRow.addEventListener( 'click', function ( e ) {
		if ( e.target !== elWastage ) { elWastage.checked = ! elWastage.checked; calc(); }
	} );
	if ( elVarnishRow ) {
		elVarnishRow.addEventListener( 'click', function ( e ) {
			if ( e.target !== elVarnish && e.target !== elVarnishInfo ) { elVarnish.checked = ! elVarnish.checked; calc(); }
		} );
	}
	if ( elVarnishInfo ) {
		elVarnishInfo.addEventListener( 'click', function ( e ) {
			e.stopPropagation();
			elVarnishNote.classList.toggle( 'is-open' );
		} );
	}

	function ajaxAdd( productId, qty, extras ) {
		var data = new FormData();
		data.append( 'product_id', String( productId ) );
		data.append( 'quantity',   String( qty > 0 ? qty : 1 ) );
		data.append( 'add-to-cart', String( productId ) );
		data.append( 'security', '<?php echo esc_js( wp_create_nonce( 'add_to_cart' ) ); ?>' );
		if ( extras ) {
			Object.keys( extras ).forEach( function ( k ) { data.append( k, String( extras[ k ] ) ); } );
		}
		return fetch( '/?wc-ajax=add_to_cart', { method: 'POST', body: data, credentials: 'same-origin' } );
	}

	btnAdd.addEventListener( 'click', function () {
		if ( btnAdd.disabled || currentPacks <= 0 ) { return; }
		var addVariationId = SELECTED_IS_FALLBACK ? RESOLVED_VARIATION_ID : VARIATION_ID;
		var addAttributes = SELECTED_IS_FALLBACK ? RESOLVED_ATTRIBUTES : VAR_ATTRIBUTES;
		ajaxAdd( PARENT_ID, currentPacks, Object.assign( { variation_id: addVariationId }, addAttributes ) )
			.then( function () {
				if ( SHOW_VARNISH && elVarnish && elVarnish.checked && currentArea > 0 ) {
					var tins = Math.ceil( currentArea / VARNISH_COV );
					if ( tins > 0 ) { return ajaxAdd( VARNISH_ID, tins ); }
				}
			} )
			.finally( function () { window.location.href = '/cart/'; } );
	} );

	btnSample.addEventListener( 'click', function () {
		var sampleId  = <?php echo (int) ( get_option( 'natrul_sample_product_id', 972 ) ?: 972 ); ?>;
		var ajaxUrl   = '<?php echo esc_js( admin_url( 'admin-ajax.php' ) ); ?>';
		var nonce     = '<?php echo esc_js( wp_create_nonce( 'natrul_add_sample' ) ); ?>';

		btnSample.disabled = true;

		var fd = new FormData();
		fd.append( 'action',    'natrul_add_sample' );
		fd.append( 'sample_id', String( sampleId ) );
		fd.append( 'parent_id', String( PARENT_ID ) );
		fd.append( 'sample_installation_mode', SAMPLE_MODE );
		fd.append( 'sample_installation_label', SAMPLE_LABEL );
		fd.append( 'nonce',     nonce );

		fetch( ajaxUrl, { method: 'POST', body: fd, credentials: 'same-origin' } )
			.then( function ( response ) { return response.json(); } )
			.then( function ( data ) {
				if ( data && data.data && data.data.cart_url ) {
					window.location.href = data.data.cart_url;
				} else {
					window.location.href = '/cart/';
				}
			} )
			.catch( function () {
				window.location.href = '/cart/';
			} );
	} );

} ); // DOMContentLoaded
</script>
