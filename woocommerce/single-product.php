<?php
/**
 * Montado WooCommerce Single Product
 *
 * @package natrul
 */

defined( 'ABSPATH' ) || exit;

define( 'NATRUL_DEFAULT_PACK_COVERAGE', 1.91 );

?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<?php block_template_part( 'header' ); ?>

<?php while ( have_posts() ) : ?>
	<?php
	the_post();
	global $product;

	$is_recolour    = has_term( 'recolour', 'product_cat', $product->get_id() );
	$is_naturals    = has_term( 'naturals', 'product_cat', $product->get_id() );
	$is_designtrend = has_term( 'designtrend', 'product_cat', $product->get_id() );
	$is_walltrend   = has_term( 'walltrend', 'product_cat', $product->get_id() );

	// Accessories (adhesive, varnish, samples, etc.) are not sold per m² and do not have
	// Floating/Stick Down variants — render a plain WooCommerce purchase block for these
	// instead of the flooring-specific calculator, variation toggle, and spec accordions.
	// Naturals, Recolour, Designtrend (floors) and Walltrend (wall tiles) all use the
	// per-m² layout below.
	if ( ! $is_naturals && ! $is_recolour && ! $is_designtrend && ! $is_walltrend ) {
		$accessory_image_id = $product->get_image_id();
		?>
		<main class="natrul-product natrul-product--accessory" id="main">
			<div class="natrul-product__top">
				<div class="natrul-product-gallery">
					<div class="natrul-product-gallery__main">
						<?php
						if ( $accessory_image_id ) {
							echo wp_get_attachment_image( $accessory_image_id, 'woocommerce_single', false, [ 'loading' => 'eager', 'fetchpriority' => 'high' ] );
						} else {
							echo wc_placeholder_img( 'woocommerce_single' );
						}
						?>
					</div>
				</div>
				<div class="natrul-product-info">
					<h1 class="natrul-product-info__name"><?php the_title(); ?></h1>
					<?php if ( $product->get_short_description() ) : ?>
						<div class="natrul-product-info__tagline"><?php echo wp_kses_post( $product->get_short_description() ); ?></div>
					<?php endif; ?>
					<div class="natrul-product-info__price">
						<span class="natrul-product-price__val"><?php echo wp_kses_post( $product->get_price_html() ); ?></span>
					</div>
					<?php woocommerce_template_single_add_to_cart(); ?>
				</div>
			</div>
			<?php if ( $product->get_description() ) : ?>
				<div class="natrul-product-accessory__description">
					<?php echo wp_kses_post( wpautop( $product->get_description() ) ); ?>
				</div>
			<?php endif; ?>
		</main>
		<?php
		continue;
	}

	$natrul_detect_mode = static function ( string $raw_value ): string {
		$value = strtolower( trim( wp_strip_all_tags( $raw_value ) ) );

		if ( '' === $value ) {
			return 'floating-floor';
		}

		if ( false !== strpos( $value, 'stick' ) || false !== strpos( $value, 'glue' ) ) {
			return 'stick-down';
		}

		return 'floating-floor';
	};

	$natrul_mode_label = static function ( string $mode ): string {
		return 'stick-down' === $mode ? __( 'Glue Down', 'natrul' ) : __( 'Floating Floor', 'natrul' );
	};

	$natrul_default_coverage_for_mode = static function ( string $mode, bool $is_recolour_product ): float {
		if ( $is_recolour_product ) {
			return 'stick-down' === $mode ? 5.94 : 2.10;
		}

		return 'stick-down' === $mode ? 1.98 : 1.91;
	};

	$natrul_split_installation_values = static function ( string $raw_value ): array {
		$value = trim( wp_strip_all_tags( $raw_value ) );

		if ( '' === $value ) {
			return [];
		}

		$parts = preg_split( '/\s*(?:\||\/|,|;|&)\s*/', $value ) ?: [];
		$clean = [];

		foreach ( $parts as $part ) {
			$part = trim( $part );

			if ( '' !== $part ) {
				$clean[] = $part;
			}
		}

		return ! empty( $clean ) ? $clean : [ $value ];
	};

	$parent_pack_coverage = (float) ( get_post_meta( $product->get_id(), '_pack_coverage', true ) ?: NATRUL_DEFAULT_PACK_COVERAGE );
	$lead_time            = get_post_meta( $product->get_id(), '_lead_time', true );
	$guarantee_years      = get_post_meta( $product->get_id(), '_guarantee_years', true ) ?: ( $is_designtrend ? '10' : '15' );
	$is_special_order     = function_exists( 'natrul_is_special_order_product' ) ? natrul_is_special_order_product( $product->get_id() ) : $is_recolour;
	$image_id             = $product->get_image_id();
	$gallery_ids          = $product->get_gallery_image_ids();

	if ( ! $image_id && ! empty( $gallery_ids ) ) {
		$image_id    = (int) $gallery_ids[0];
		$gallery_ids = array_slice( $gallery_ids, 1 );
	}

	// Some Naturals colours are not stocked in the Fixed (Stick Down / glue-down) format.
	// For those, drop the stick-down installation option and variation entirely so the toggle,
	// the glue-down price and all glue-down spec/feature content disappear from the page.
	$natrul_allow_fixed = function_exists( 'natrul_product_offers_fixed' ) ? natrul_product_offers_fixed( $product ) : true;

	$natrul_variations = [];
	$natrul_installation_options = [];

	$parent_attributes = $product->get_attributes();

	foreach ( $parent_attributes as $attribute ) {
		$attribute_label = wc_attribute_label( $attribute->get_name() );

		if ( false === stripos( $attribute_label, 'installation' ) ) {
			continue;
		}

		$attribute_terms = $attribute->get_terms();
		$attribute_values = $attribute_terms
			? wp_list_pluck( $attribute_terms, 'name' )
			: $attribute->get_options();

		foreach ( $attribute_values as $attribute_value ) {
			foreach ( $natrul_split_installation_values( (string) $attribute_value ) as $installation_value ) {
				$option_mode = $natrul_detect_mode( $installation_value );

				if ( ! $natrul_allow_fixed && 'stick-down' === $option_mode ) {
					continue;
				}

				if ( ! isset( $natrul_installation_options[ $option_mode ] ) ) {
					$natrul_installation_options[ $option_mode ] = [
						'mode'  => $option_mode,
						'label' => $natrul_mode_label( $option_mode ),
					];
				}
			}
		}
	}

	if ( $product->is_type( 'variable' ) ) {
		foreach ( $product->get_available_variations() as $variation_row ) {
			$variation_id  = (int) $variation_row['variation_id'];
			$variation_obj = wc_get_product( $variation_id );

			if ( ! $variation_obj instanceof WC_Product_Variation || ! $variation_obj->exists() ) {
				continue;
			}

			$variation_attributes   = isset( $variation_row['attributes'] ) && is_array( $variation_row['attributes'] ) ? $variation_row['attributes'] : [];
			$variation_installation = (string) get_post_meta( $variation_id, '_installation_type', true );

			if ( '' === $variation_installation ) {
				foreach ( $variation_attributes as $attr_name => $attr_value ) {
					if ( false !== stripos( (string) $attr_name, 'installation' ) ) {
						$variation_installation = (string) $attr_value;
						break;
					}
				}
			}

			if ( '' === $variation_installation ) {
				$variation_installation = (string) get_post_meta( $product->get_id(), '_installation_type', true );
			}

			$mode_candidates     = $natrul_split_installation_values( $variation_installation );
			$mode                = $natrul_detect_mode( ! empty( $mode_candidates ) ? $mode_candidates[0] : $variation_installation );

			if ( ! $natrul_allow_fixed && 'stick-down' === $mode ) {
				continue;
			}

			$raw_pack_coverage  = get_post_meta( $variation_id, '_pack_coverage', true );
			$pack_coverage      = '' !== (string) $raw_pack_coverage
				? (float) $raw_pack_coverage
				: $natrul_default_coverage_for_mode( $mode, $is_recolour );
			$price_per_m2      = (float) wc_get_price_including_tax( $variation_obj );
			$pack_price        = $price_per_m2 * $pack_coverage;
			$variation_image_id = $variation_obj->get_image_id() ?: $image_id;

			$natrul_variations[] = [
				'id'                    => $variation_id,
				'parent_id'             => $product->get_id(),
				'mode'                  => $mode,
				'label'                 => $natrul_mode_label( $mode ),
				'price'                 => $price_per_m2,
				'price_html'            => $variation_obj->get_price_html(),
				'coverage'              => $pack_coverage,
				'pack_price'            => $pack_price,
				'pack_html'             => wc_price( $pack_price ),
				'attributes'            => $variation_attributes,
				'resolved_variation_id' => $variation_id,
				'resolved_attributes'   => $variation_attributes,
				'is_fallback'           => false,
				'show_varnish'          => 'stick-down' !== $mode,
				'unit'                  => 'stick-down' === $mode ? 'box' : 'pack',
				'image'                 => [
					'src'      => $variation_image_id ? wp_get_attachment_image_url( $variation_image_id, 'woocommerce_single' ) : '',
					'srcset'   => $variation_image_id ? wp_get_attachment_image_srcset( $variation_image_id, 'woocommerce_single' ) : '',
					'fallback' => $variation_image_id ? wp_get_attachment_image_url( $variation_image_id, 'full' ) : '',
				],
			];

			$natrul_installation_options[ $mode ] = [
				'mode'  => $mode,
				'label' => $natrul_mode_label( $mode ),
			];
		}
	}

	if ( count( $natrul_installation_options ) > 1 && ! empty( $natrul_variations ) && count( $natrul_variations ) >= count( $natrul_installation_options ) ) {
		$option_modes = array_keys( $natrul_installation_options );
		$variation_modes = array_values( array_unique( array_map( static function ( array $variation ): string {
			return (string) $variation['mode'];
		}, $natrul_variations ) ) );

		if ( count( $variation_modes ) < count( $option_modes ) ) {
			foreach ( $natrul_variations as $variation_index => $variation ) {
				if ( ! isset( $option_modes[ $variation_index ] ) ) {
					break;
				}

				$forced_mode = $option_modes[ $variation_index ];

				$natrul_variations[ $variation_index ]['mode'] = $forced_mode;
				$natrul_variations[ $variation_index ]['label'] = $natrul_mode_label( $forced_mode );

				if ( empty( get_post_meta( (int) $variation['id'], '_pack_coverage', true ) ) ) {
					$natrul_variations[ $variation_index ]['coverage'] = $natrul_default_coverage_for_mode( $forced_mode, $is_recolour );
					$natrul_variations[ $variation_index ]['pack_price'] = (float) $natrul_variations[ $variation_index ]['price'] * (float) $natrul_variations[ $variation_index ]['coverage'];
					$natrul_variations[ $variation_index ]['pack_html'] = wc_price( $natrul_variations[ $variation_index ]['pack_price'] );
				}

				$natrul_variations[ $variation_index ]['show_varnish'] = 'stick-down' !== $forced_mode;
				$natrul_variations[ $variation_index ]['unit'] = 'stick-down' === $forced_mode ? 'box' : 'pack';
			}
		}
	}

	if ( count( $natrul_installation_options ) > count( $natrul_variations ) && ! empty( $natrul_variations ) ) {
		$variation_index_by_mode = [];

		foreach ( $natrul_variations as $variation_index => $variation ) {
			$variation_index_by_mode[ $variation['mode'] ] = $variation_index;
		}

		foreach ( $natrul_installation_options as $option_mode => $option ) {
			if ( isset( $variation_index_by_mode[ $option_mode ] ) ) {
				continue;
			}

			$seed_variation = $natrul_variations[0];
			$seed_variation['mode'] = $option_mode;
			$seed_variation['label'] = $option['label'];
			$seed_variation['coverage'] = $natrul_default_coverage_for_mode( $option_mode, $is_recolour );
			$seed_variation['pack_price'] = (float) $seed_variation['price'] * (float) $seed_variation['coverage'];
			$seed_variation['pack_html'] = wc_price( $seed_variation['pack_price'] );
			$seed_variation['show_varnish'] = 'stick-down' !== $option_mode;
			$seed_variation['unit'] = 'stick-down' === $option_mode ? 'box' : 'pack';
			$seed_variation['is_fallback'] = true;

			$natrul_variations[] = $seed_variation;
		}
	}

	// Always show/default to Floating Floor before Stick Down, regardless of the
	// order variations happen to be listed in for a given product in wp-admin.
	usort(
		$natrul_variations,
		static function ( array $a, array $b ): int {
			$rank = static function ( array $variation ): int {
				return 'stick-down' === $variation['mode'] ? 1 : 0;
			};

			return $rank( $a ) <=> $rank( $b );
		}
	);

	$natrul_selected_variation = ! empty( $natrul_variations ) ? $natrul_variations[0] : null;
	$price_per_m2              = $natrul_selected_variation ? (float) $natrul_selected_variation['price'] : (float) $product->get_price();
	$pack_coverage             = $natrul_selected_variation ? (float) $natrul_selected_variation['coverage'] : $parent_pack_coverage;
	$pack_price                = $natrul_selected_variation ? (float) $natrul_selected_variation['pack_price'] : $price_per_m2 * $pack_coverage;
	$installation_type         = $natrul_selected_variation ? (string) $natrul_selected_variation['mode'] : (string) get_post_meta( $product->get_id(), '_installation_type', true );
	$is_gluedown               = $natrul_detect_mode( $installation_type ) === 'stick-down';
	// Show the Installation block whenever there's at least one variation — as an interactive
	// toggle when there's a real choice, or as a single, non-clickable button when a colour only
	// offers one installation method (e.g. Fixed hidden for non-stocked Naturals colours), so the
	// layout stays consistent across every product page instead of the block disappearing.
	$show_installation_toggle  = ! empty( $natrul_variations );
	$installation_is_single    = count( $natrul_variations ) <= 1;

	$natrul_default_hero     = 'https://natrul.co.uk/wp-content/uploads/2025/09/Essence-Wood-Effect-Cushion-Vinyl-Flooring-600x600-1.jpg';
	$natrul_provenance_bg    = function_exists( 'natrul_resolved_image_url' )
		? natrul_resolved_image_url( get_option( 'natrul_hero_image_url', $natrul_default_hero ) )
		: get_option( 'natrul_hero_image_url', $natrul_default_hero );
	$natrul_provenance_style = $natrul_provenance_bg ? 'background-image:url(\'' . esc_url( $natrul_provenance_bg ) . '\');' : '';
	?>

<main class="natrul-product" id="main" data-natrul-range="<?php echo esc_attr( $is_recolour ? 'recolour' : 'naturals' ); ?>">

	<div class="natrul-product__top">

	<div class="natrul-product-gallery">
		<div class="natrul-product-gallery__main">
			<?php
			if ( $image_id ) {
				echo wp_get_attachment_image(
					$image_id,
					'woocommerce_single',
					false,
					[
						'id'            => 'natrulMainImg',
						'class'         => 'natrul-product-gallery__main-img',
						'loading'       => 'eager',
						'fetchpriority' => 'high',
						'sizes'         => '(max-width: 1023px) 100vw, min(50vw, 800px)',
					]
				);
			} else {
				echo wc_placeholder_img( 'woocommerce_single' );
			}
			?>
		</div>
		<?php $all_ids = array_values( array_unique( array_merge( $image_id ? [ $image_id ] : [], $gallery_ids ) ) ); ?>
		<?php if ( count( $all_ids ) > 1 ) : ?>
			<div class="natrul-product-gallery__thumbs" role="list" aria-label="<?php esc_attr_e( 'Product images', 'natrul' ); ?>">
				<?php foreach ( $all_ids as $i => $img_id ) : ?>
					<button class="natrul-product-gallery__thumb <?php echo 0 === $i ? 'is-active' : ''; ?>"
						data-full="<?php echo esc_url( wp_get_attachment_image_url( $img_id, 'woocommerce_single' ) ); ?>"
						data-fullset="<?php echo esc_attr( wp_get_attachment_image_srcset( $img_id, 'woocommerce_single' ) ); ?>"
						data-fallback="<?php echo esc_url( wp_get_attachment_image_url( $img_id, 'full' ) ); ?>"
						aria-label="<?php printf( esc_attr__( 'View image %d', 'natrul' ), $i + 1 ); ?>"
						role="listitem">
						<?php echo wp_get_attachment_image( $img_id, 'woocommerce_gallery_thumbnail', false, [ 'loading' => 'lazy', 'sizes' => '60px' ] ); ?>
					</button>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>

	<div class="natrul-product-info">

		<h1 class="natrul-product-info__name"><?php the_title(); ?></h1>

		<?php if ( $product->get_short_description() ) : ?>
			<div class="natrul-product-info__tagline">
				<?php echo wp_kses_post( $product->get_short_description() ); ?>
			</div>
		<?php endif; ?>

		<?php if ( $show_installation_toggle ) : ?>
			<div class="natrul-variation-toggle">
				<p class="natrul-variation-toggle__label"><?php esc_html_e( 'Installation', 'natrul' ); ?></p>
				<div class="natrul-variation-toggle__options" role="radiogroup" aria-label="<?php esc_attr_e( 'Installation options', 'natrul' ); ?>">
					<?php foreach ( $natrul_variations as $index => $variation ) : ?>
						<button
							type="button"
							class="natrul-variation-toggle__button <?php echo 0 === $index ? 'is-active' : ''; ?> <?php echo $installation_is_single ? 'is-single' : ''; ?>"
							data-variation-id="<?php echo esc_attr( $variation['id'] ); ?>"
							data-variation-mode="<?php echo esc_attr( $variation['mode'] ); ?>"
							aria-checked="<?php echo 0 === $index ? 'true' : 'false'; ?>"
							role="radio"
							<?php echo $installation_is_single ? 'disabled aria-disabled="true" style="cursor:default!important;pointer-events:none!important;"' : ''; ?>>
							<?php echo esc_html( $variation['label'] ); ?>
						</button>
					<?php endforeach; ?>
				</div>
			</div>
			<script type="application/json" id="natrul-variation-data"><?php echo wp_json_encode( $natrul_variations ); ?></script>
		<?php endif; ?>

		<div class="natrul-product-info__price">
			<span class="natrul-product-price__val" id="natrulVariationPrice"><?php echo wp_kses_post( $natrul_selected_variation ? $natrul_selected_variation['price_html'] : $product->get_price_html() ); ?></span>
			<span class="natrul-product-price__unit"><?php esc_html_e( 'per m²', 'natrul' ); ?></span>
		</div>

		<?php if ( $pack_price > 0 ) : ?>
			<div class="natrul-pack-price-wrap">
				<span class="natrul-pack-price__val" id="natrulPackPrice"><?php echo wp_kses_post( $natrul_selected_variation ? $natrul_selected_variation['pack_html'] : wc_price( $pack_price ) ); ?></span>
				<span class="natrul-pack-price__label"><?php esc_html_e( 'per pack', 'natrul' ); ?></span>
				<span class="natrul-pack-price__note" id="natrulPackNote">
					<?php
					printf(
						/* translators: %s: m² coverage per pack */
						esc_html__( 'Each pack covers %s m². Price shown is per pack at checkout.', 'natrul' ),
						esc_html( number_format( $pack_coverage, 2 ) )
					);
					?>
				</span>
			</div>
		<?php endif; ?>

		<?php
		$attributes = $product->get_attributes();
		if ( ! empty( $attributes ) ) :
			?>
			<div class="natrul-quick-specs">
				<?php foreach ( $attributes as $attribute ) : ?>
					<?php
					if ( ! $attribute->get_visible() ) {
						continue;
					}

					$name = wc_attribute_label( $attribute->get_name() );

					// Installation is always represented by the toggle (when shown) or the
					// filtered "Installation" row in the Full Specification accordion below —
					// never by this raw, unfiltered attribute value, which would leak the
					// Stick Down option back in for colours it's been filtered out for.
					if ( false !== stripos( $name, 'installation' ) ) {
						continue;
					}

					$terms = $attribute->get_terms();
					$values = implode(
						', ',
						$terms
							? array_map( 'esc_html', wp_list_pluck( $terms, 'name' ) )
							: array_map( 'esc_html', $attribute->get_options() )
					);

					if ( '' === trim( $values ) ) {
						continue;
					}
					?>
					<div class="natrul-spec-item">
						<div class="natrul-spec-item__label"><?php echo esc_html( $name ); ?></div>
						<div class="natrul-spec-item__val"><?php echo esc_html( $values ); ?></div>
					</div>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

		<?php
		$natrul_calc_variation = $natrul_selected_variation;
		require get_template_directory() . '/inc/calculator-render.php';
		?>

		<div class="natrul-trust-badges">
			<div class="natrul-trust-badge">
				<span class="natrul-trust-badge__icon" aria-hidden="true">
					<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><rect x="1" y="3" width="15" height="13" rx="1"/><path d="M16 8h4l3 5v4h-7V8z"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
				</span>
				<p class="natrul-trust-badge__text">
					<strong><?php esc_html_e( 'Nationwide Shipping', 'natrul' ); ?></strong>
					<?php esc_html_e( 'All UK mainland', 'natrul' ); ?>
				</p>
			</div>
			<div class="natrul-trust-badge">
				<span class="natrul-trust-badge__icon" aria-hidden="true">
					<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
				</span>
				<p class="natrul-trust-badge__text">
					<?php if ( $is_special_order ) : ?>
						<strong><?php esc_html_e( '4–8 Weeks', 'natrul' ); ?></strong>
						<?php esc_html_e( 'Made to order', 'natrul' ); ?>
					<?php else : ?>
						<strong><?php esc_html_e( '48 Hours', 'natrul' ); ?></strong>
						<?php esc_html_e( 'Fast dispatch', 'natrul' ); ?>
					<?php endif; ?>
				</p>
			</div>
			<div class="natrul-trust-badge">
				<span class="natrul-trust-badge__icon" aria-hidden="true">
					<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><polyline points="3 9 3 20 21 20 21 9"/><path d="M3 9l9-6 9 6"/><path d="M9 20V12h6v8"/></svg>
				</span>
				<p class="natrul-trust-badge__text">
					<?php if ( $is_special_order ) : ?>
						<strong><?php esc_html_e( 'Made to Order', 'natrul' ); ?></strong>
						<?php esc_html_e( 'Non-returnable', 'natrul' ); ?>
					<?php else : ?>
						<strong><?php esc_html_e( 'Easy Returns', 'natrul' ); ?></strong>
						<?php esc_html_e( '14-day returns', 'natrul' ); ?>
					<?php endif; ?>
				</p>
			</div>
		</div>
	</div>

	<div class="natrul-product-accordions">
		<div class="natrul-accordion-item">
			<button class="natrul-accordion-btn" aria-expanded="false">
				<?php esc_html_e( 'Key Features', 'natrul' ); ?>
				<span class="natrul-accordion-icon" aria-hidden="true">+</span>
			</button>
			<div class="natrul-accordion-body" hidden>
				<?php if ( $is_walltrend ) : ?>
					<ul>
						<li><strong>Cork wall surface:</strong> Cork surface for interior walls, glued directly to a flat, dry wall.</li>
						<li><strong>Dimensions:</strong> 600 &times; 300 &times; 3mm tiles, more than 90% cork.</li>
						<li><strong>Finish by product:</strong> Finish shown per product &mdash; Parawax, Corkguard or Natural.</li>
						<li><strong>Warm and sound softening:</strong> Adds thermal comfort and helps absorb airborne sound (weighted absorption coefficient &alpha;w 0.05).</li>
						<li><strong>Emissions:</strong> Fire class E, formaldehyde below detection limit. Full data on the technical data sheet below.</li>
					</ul>
				<?php elseif ( $is_designtrend ) : ?>
					<ul>
						<li><strong>Soft &amp; Silent:</strong> Floating cork floor with 17dB impact sound reduction.</li>
						<li><strong>Digitally printed surface:</strong> Digitally printed cork surface over an HDF core and cork backing.</li>
						<li><strong>Protected Finish:</strong> WEARTOP finish.</li>
						<li><strong>Uniclic Click System:</strong> Floating installation over a flat, dry, prepared subfloor.</li>
						<li><strong>Use class:</strong> Class 23 domestic and Class 31 commercial. Granorte warranty: 10 years residential, 5 years commercial.</li>
					</ul>
				<?php elseif ( $is_naturals && ! $is_gluedown ) : ?>
					<ul>
						<li><strong>Soft &amp; Silent:</strong> Soft underfoot with 19dB impact sound reduction.</li>
						<li><strong>Temperature-Regulating:</strong> Naturally insulating. Compatible with underfloor heating where the range and installation guide allow, within Granorte's surface temperature limit.</li>
						<li><strong>Protected Finish:</strong> WEARTOP finish with JointShield edge sealing on all four sides.</li>
						<li><strong>Uniclic Click System:</strong> Floating installation over a flat, dry, prepared subfloor.</li>
						<li><strong>Emissions:</strong> Emissions and certifications for this range are shown in the specification and technical data sheet below.</li>
					</ul>
				<?php elseif ( $is_naturals && $is_gluedown ) : ?>
					<ul>
						<li><strong>Water Resistant:</strong> Bonded to the subfloor once glued down. Water resistant, not waterproof &mdash; avoid standing water and persistent damp.</li>
						<li><strong>Use Class:</strong> Use class and warranty for this range are shown in the specification below.</li>
						<li><strong>Soft Underfoot:</strong> Soft underfoot for a glued floor, 14dB impact sound reduction.</li>
						<li><strong>Temperature-Regulating:</strong> Naturally insulating underfoot rather than conducting cold from the subfloor.</li>
						<li><strong>Glue Down:</strong> Fixed directly to a flat, dry, prepared subfloor using the adhesive Granorte specifies.</li>
						<li><strong>Emissions:</strong> Emissions and certifications for this range are shown in the specification and technical data sheet below.</li>
					</ul>
				<?php elseif ( $is_recolour && ! $is_gluedown ) : ?>
					<ul>
						<li><strong>Soft &amp; Silent:</strong> Soft underfoot with 19dB impact sound reduction.</li>
						<li><strong>Temperature-Regulating:</strong> Naturally insulating. Compatible with underfloor heating where the range and installation guide allow, within Granorte's surface temperature limit.</li>
						<li><strong>Protected Finish:</strong> WEARPLUS PUR HotCoating finish, resistant to water and moisture, four-sided bevelled edges.</li>
						<li><strong>Uniclic Click System:</strong> Floating installation over a flat, dry, prepared subfloor.</li>
						<li><strong>Emissions:</strong> Emissions and certifications for this range are shown in the specification and technical data sheet below.</li>
					</ul>
				<?php else : ?>
					<ul>
						<li><strong>Water Resistant:</strong> Bonded to the subfloor once glued down. Water resistant, not waterproof &mdash; avoid standing water and persistent damp.</li>
						<li><strong>Use Class:</strong> Use class and warranty for this range are shown in the specification below.</li>
						<li><strong>Soft Underfoot:</strong> Soft underfoot for a glued floor, 14dB impact sound reduction.</li>
						<li><strong>Temperature-Regulating:</strong> Naturally insulating. Compatible with underfloor heating where the range and installation guide allow, within Granorte's surface temperature limit.</li>
						<li><strong>Glue Down:</strong> Fixed directly to a flat, dry, prepared subfloor, four-sided bevelled edges.</li>
						<li><strong>Emissions:</strong> Emissions and certifications for this range are shown in the specification and technical data sheet below.</li>
					</ul>
				<?php endif; ?>
			</div>
		</div>

		<div class="natrul-accordion-item">
			<button class="natrul-accordion-btn" aria-expanded="false">
				<?php esc_html_e( 'What it is made from', 'natrul' ); ?>
				<span class="natrul-accordion-icon" aria-hidden="true">+</span>
			</button>
			<div class="natrul-accordion-body" hidden>
				<?php if ( $is_walltrend ) : ?>
					<p><?php esc_html_e( 'A 3mm cork wall tile, 600 × 300mm. One decorative cork veneer (natural or agglomerated) bonded to an agglomerated cork backing, more than 90% cork. Fine sanded and finished with wax; coloured tiles use a waterbased paint. No PVC and no softeners. Glued directly to the wall.', 'natrul' ); ?></p>
				<?php elseif ( $is_designtrend ) : ?>
					<p><?php esc_html_e( 'A 9.5mm floating cork floor, 1164 × 194mm planks. Digitally printed cork surface over an HDF core and cork backing, finished with WEARTOP. Uniclic click system.', 'natrul' ); ?></p>
				<?php elseif ( $is_naturals && ! $is_gluedown ) : ?>
					<p><?php esc_html_e( 'Three layers, 10.5mm total. 3mm cork wear layer. 6mm HDFCORE+ high density fibreboard core. 1.5mm CleanCork acoustic backing. WEARTOP finish. JointShield edge sealing all sides. Uniclic click system.', 'natrul' ); ?></p>
				<?php elseif ( $is_naturals && $is_gluedown ) : ?>
					<p><?php esc_html_e( 'Three layers, 4mm total. WEARTOP finish layer. Natural cork veneer. High density agglomerated cork core. No backing layer, bonded direct to the subfloor. Square edge.', 'natrul' ); ?></p>
				<?php elseif ( $is_recolour && ! $is_gluedown ) : ?>
					<p><?php esc_html_e( 'Three layers, 10.5mm total. 3mm cork wear layer. 6mm HDFCORE+ core. 1.5mm CleanCork acoustic backing. WEARPLUS PUR HotCoating finish, waterborne lacquer. Four-sided bevelled edges. Uniclic click system.', 'natrul' ); ?></p>
				<?php else : ?>
					<p><?php esc_html_e( 'Three layers, 4mm total. WEARPLUS PUR HotCoating layer, waterborne varnish. Coloured natural cork veneer. High density agglomerated cork core. No backing layer, bonded direct to the subfloor. Four-sided bevelled edges.', 'natrul' ); ?></p>
				<?php endif; ?>
			</div>
		</div>

		<div class="natrul-accordion-item">
			<button class="natrul-accordion-btn" aria-expanded="false">
				<?php esc_html_e( 'Where it works', 'natrul' ); ?>
				<span class="natrul-accordion-icon" aria-hidden="true">+</span>
			</button>
			<div class="natrul-accordion-body" hidden>
				<?php if ( $is_walltrend ) : ?>
					<p><?php esc_html_e( 'Suitable for dry interior walls. Do not use in showers, wet rooms, damp walls or areas with ongoing moisture unless the exact Granorte Walltrend guide confirms suitability.', 'natrul' ); ?></p>
				<?php elseif ( $is_designtrend ) : ?>
					<p><?php esc_html_e( 'Suited to dry interior spaces where a floating floor is appropriate. Not suitable for bathrooms, wet rooms, saunas or spaces with standing water or persistent damp.', 'natrul' ); ?></p>
				<?php elseif ( $is_naturals && $is_gluedown ) : ?>
					<p><?php esc_html_e( 'Suited to any interior where a permanent, moisture-resistant floor is needed. Living rooms, bedrooms, kitchens, hallways, and commercial spaces including retail, hospitality, and offices. Bathrooms and wet rooms are excluded from the manufacturer\'s warranty.', 'natrul' ); ?></p>
				<?php elseif ( $is_gluedown ) : ?>
					<p><?php esc_html_e( 'Suited to any interior where a permanent, moisture-resistant floor is needed. Living rooms, bedrooms, kitchens, hallways, and commercial spaces including retail, hospitality, and offices. Bathrooms and wet rooms are excluded from the manufacturer\'s warranty. Fully compatible with underfloor heating up to 28°C surface temperature.', 'natrul' ); ?></p>
				<?php else : ?>
					<p><?php esc_html_e( 'Suited to living rooms, bedrooms, kitchens, home offices, and hallways. Compatible with underfloor heating where the range and installation guide allow, within Granorte\'s surface temperature limit. For a permanent glued fix, see the glue down version of this range.', 'natrul' ); ?></p>
				<?php endif; ?>
			</div>
		</div>

		<div class="natrul-accordion-item">
			<button class="natrul-accordion-btn" aria-expanded="false">
				<?php esc_html_e( 'Installation', 'natrul' ); ?>
				<span class="natrul-accordion-icon" aria-hidden="true">+</span>
			</button>
			<div class="natrul-accordion-body" hidden>
				<?php if ( $is_gluedown ) : ?>
					<p><?php esc_html_e( 'Glued directly to the subfloor using a contact adhesive both the tile backing and the subfloor surface must be coated. Subfloor must be flat, dry, and structurally sound. Suitable for concrete and timber subfloors. Not a floating installation tiles are permanently fixed. Full installation guidance included with every order.', 'natrul' ); ?></p>
				<?php else : ?>
					<p><?php esc_html_e( 'Uniclic® floating click system. Lays onto any flat, dry subfloor without adhesive. A confident DIYer can complete an average room in a day. Add a PE vapour barrier on concrete subfloors. Full installation guidance included with every order.', 'natrul' ); ?></p>
				<?php endif; ?>
			</div>
		</div>

		<div class="natrul-accordion-item">
			<button class="natrul-accordion-btn" aria-expanded="false">
				<?php esc_html_e( 'Full Specification', 'natrul' ); ?>
				<span class="natrul-accordion-icon" aria-hidden="true">+</span>
			</button>
			<div class="natrul-accordion-body" hidden>
				<table class="natrul-spec-table">
					<tbody id="natrul-spec-variant-rows">
					<tr>
						<td><?php esc_html_e( 'Installation', 'natrul' ); ?></td>
						<td><?php echo $is_walltrend ? esc_html__( 'Glued to the wall', 'natrul' ) : ( $is_gluedown ? esc_html__( 'Glue-down (fixed)', 'natrul' ) : esc_html__( 'Floating (click system)', 'natrul' ) ); ?></td>
					</tr>
					<?php
					$spec_pdf_url = 'https://natrul.co.uk/wp-content/uploads/2026/05/natrul_naturals_floating.pdf';
					if ( $is_walltrend ) :
						$spec_pdf_url = '#'; // TODO add Walltrend technical data sheet PDF, then link it here and on the downloads page.
						?>
						<tr><td><?php esc_html_e( 'Tile size', 'natrul' ); ?></td><td>600 × 300mm, 3mm thick</td></tr>
						<tr><td><?php esc_html_e( 'Pack coverage', 'natrul' ); ?></td><td><?php echo esc_html( number_format( $pack_coverage, 2 ) ); ?>m² per pack</td></tr>
						<tr><td><?php esc_html_e( 'Finish', 'natrul' ); ?></td><td><?php esc_html_e( 'By product — Parawax, Corkguard or Natural', 'natrul' ); ?></td></tr>
						<tr><td><?php esc_html_e( 'Mass per unit area', 'natrul' ); ?></td><td>870 g/m² ±10%</td></tr>
						<tr><td><?php esc_html_e( 'Density', 'natrul' ); ?></td><td>290 kg/m³</td></tr>
						<tr><td><?php esc_html_e( 'Thermal resistance', 'natrul' ); ?></td><td>0.06 m²K/W</td></tr>
						<tr><td><?php esc_html_e( 'Sound absorption', 'natrul' ); ?></td><td><?php esc_html_e( 'Weighted absorption coefficient αw 0.05', 'natrul' ); ?></td></tr>
					<?php elseif ( $is_designtrend ) :
						$spec_pdf_url = '#'; // TODO add Designtrend technical data sheet PDF, then link it here and on the downloads page.
						?>
						<tr><td><?php esc_html_e( 'Plank size', 'natrul' ); ?></td><td>1164 × 194mm, 9.5mm thick</td></tr>
						<tr><td><?php esc_html_e( 'Pack coverage', 'natrul' ); ?></td><td><?php echo esc_html( number_format( $pack_coverage, 2 ) ); ?>m² per pack, 8 planks</td></tr>
						<tr><td><?php esc_html_e( 'Finish', 'natrul' ); ?></td><td><?php esc_html_e( 'WEARTOP, digitally printed cork surface', 'natrul' ); ?></td></tr>
						<tr><td><?php esc_html_e( 'Click system', 'natrul' ); ?></td><td>Uniclic</td></tr>
						<tr><td><?php esc_html_e( 'Use class', 'natrul' ); ?></td><td><?php esc_html_e( 'Class 23 domestic, Class 31 commercial', 'natrul' ); ?></td></tr>
						<tr><td><?php esc_html_e( 'Noise reduction', 'natrul' ); ?></td><td><?php esc_html_e( 'Cuts impact noise by 17 decibels', 'natrul' ); ?></td></tr>
						<tr><td><?php esc_html_e( 'Recyclability', 'natrul' ); ?></td><td><?php esc_html_e( '100% recyclable materials', 'natrul' ); ?></td></tr>
					<?php elseif ( $is_recolour && $is_gluedown ) :
						$spec_pdf_url = 'https://natrul.co.uk/wp-content/uploads/2026/05/natrul_recolour_stickdown.pdf';
						?>
						<tr><td><?php esc_html_e( 'Tile size', 'natrul' ); ?></td><td>900 × 150mm, 4mm thick</td></tr>
						<tr><td><?php esc_html_e( 'Pack coverage', 'natrul' ); ?></td><td><?php echo esc_html( number_format( $pack_coverage, 2 ) ); ?>m² per pack, 44 tiles</td></tr>
						<tr><td><?php esc_html_e( 'Finish', 'natrul' ); ?></td><td>WEARPLUS PUR HotCoating, waterborne lacquer</td></tr>
						<tr><td><?php esc_html_e( 'Edges', 'natrul' ); ?></td><td><?php esc_html_e( 'Four sides micro-bevelled', 'natrul' ); ?></td></tr>
						<tr><td><?php esc_html_e( 'Traffic rating', 'natrul' ); ?></td><td><?php esc_html_e( 'Use class shown on the technical data sheet', 'natrul' ); ?></td></tr>
						<tr><td><?php esc_html_e( 'Durability', 'natrul' ); ?></td><td><?php esc_html_e( 'Tested to withstand more than 7,000 cycles of an abrasion wheel without wearing through', 'natrul' ); ?></td></tr>
						<tr><td><?php esc_html_e( 'Noise reduction', 'natrul' ); ?></td><td><?php esc_html_e( 'Cuts impact noise by 14 decibels', 'natrul' ); ?></td></tr>
					<?php elseif ( $is_recolour && ! $is_gluedown ) : ?>
						<?php $spec_pdf_url = 'https://natrul.co.uk/wp-content/uploads/2026/05/natrul_recolour_floating.pdf'; ?>
						<tr><td><?php esc_html_e( 'Plank size', 'natrul' ); ?></td><td>1164 × 300mm, 10.5mm thick</td></tr>
						<tr><td><?php esc_html_e( 'Pack coverage', 'natrul' ); ?></td><td><?php echo esc_html( number_format( $pack_coverage, 2 ) ); ?>m² per pack, 6 planks</td></tr>
						<tr><td><?php esc_html_e( 'Finish', 'natrul' ); ?></td><td>WEARPLUS PUR HotCoating, waterborne lacquer</td></tr>
						<tr><td><?php esc_html_e( 'Click system', 'natrul' ); ?></td><td>Uniclic</td></tr>
						<tr><td><?php esc_html_e( 'Edges', 'natrul' ); ?></td><td><?php esc_html_e( 'Four sides micro-bevelled', 'natrul' ); ?></td></tr>
						<tr><td><?php esc_html_e( 'Traffic rating', 'natrul' ); ?></td><td><?php esc_html_e( 'Use class shown on the technical data sheet', 'natrul' ); ?></td></tr>
						<tr><td><?php esc_html_e( 'Durability', 'natrul' ); ?></td><td><?php esc_html_e( 'Tested to withstand more than 7,000 cycles of an abrasion wheel without wearing through, the highest durability rating in the range', 'natrul' ); ?></td></tr>
						<tr><td><?php esc_html_e( 'Noise reduction', 'natrul' ); ?></td><td><?php esc_html_e( 'Cuts impact noise by 19 decibels', 'natrul' ); ?></td></tr>
					<?php elseif ( $is_gluedown ) : ?>
						<?php $spec_pdf_url = 'https://natrul.co.uk/wp-content/uploads/2026/05/natrul_naturals_stickdown.pdf'; ?>
						<tr><td><?php esc_html_e( 'Tile size', 'natrul' ); ?></td><td>600 × 300mm, 4mm thick</td></tr>
						<tr><td><?php esc_html_e( 'Pack coverage', 'natrul' ); ?></td><td><?php echo esc_html( number_format( $pack_coverage, 2 ) ); ?>m² per pack, 11 tiles</td></tr>
						<tr><td><?php esc_html_e( 'Finish', 'natrul' ); ?></td><td>WEARTOP</td></tr>
						<tr><td><?php esc_html_e( 'Traffic rating', 'natrul' ); ?></td><td><?php esc_html_e( 'Use class shown on the technical data sheet', 'natrul' ); ?></td></tr>
						<tr><td><?php esc_html_e( 'Durability', 'natrul' ); ?></td><td><?php esc_html_e( 'Tested to withstand more than 5,000 cycles of an abrasion wheel without wearing through', 'natrul' ); ?></td></tr>
						<tr><td><?php esc_html_e( 'Noise reduction', 'natrul' ); ?></td><td><?php esc_html_e( 'Cuts impact noise by 14 decibels', 'natrul' ); ?></td></tr>
					<?php else : ?>
						<?php $spec_pdf_url = 'https://natrul.co.uk/wp-content/uploads/2026/05/natrul_naturals_floating.pdf'; ?>
						<tr><td><?php esc_html_e( 'Plank size', 'natrul' ); ?></td><td>910 × 300mm, 10.5mm thick</td></tr>
						<tr><td><?php esc_html_e( 'Pack coverage', 'natrul' ); ?></td><td><?php echo esc_html( number_format( $pack_coverage, 2 ) ); ?>m² per pack, 7 planks</td></tr>
						<tr><td><?php esc_html_e( 'Finish', 'natrul' ); ?></td><td>WEARTOP</td></tr>
						<tr><td><?php esc_html_e( 'Click system', 'natrul' ); ?></td><td>Uniclic</td></tr>
						<tr><td><?php esc_html_e( 'Edge sealing', 'natrul' ); ?></td><td><?php esc_html_e( 'JointShield sealing on every edge, keeps moisture out at the joins', 'natrul' ); ?></td></tr>
						<tr><td><?php esc_html_e( 'Traffic rating', 'natrul' ); ?></td><td><?php esc_html_e( 'Use class shown on the technical data sheet', 'natrul' ); ?></td></tr>
						<tr><td><?php esc_html_e( 'Durability', 'natrul' ); ?></td><td><?php esc_html_e( 'Tested to withstand more than 5,000 cycles of an abrasion wheel without wearing through', 'natrul' ); ?></td></tr>
						<tr><td><?php esc_html_e( 'Noise reduction', 'natrul' ); ?></td><td><?php esc_html_e( 'Cuts impact noise by 19 decibels, noticeably quieter underfoot than a hard floor', 'natrul' ); ?></td></tr>
					<?php endif; ?>
					</tbody>
					<tbody>
					<tr id="natrul-spec-ufh-row"<?php echo ( ( $is_naturals && $is_gluedown ) || $is_walltrend ) ? ' hidden' : ''; ?>><td><?php esc_html_e( 'Underfloor heating', 'natrul' ); ?></td><td><?php esc_html_e( 'Compatible where the range and installation guide allow; follow Granorte\'s surface temperature limit', 'natrul' ); ?></td></tr>
					<?php if ( ! $is_walltrend ) : ?>
					<tr><td><?php esc_html_e( 'Slip resistance', 'natrul' ); ?></td><td><?php esc_html_e( 'See technical data sheet', 'natrul' ); ?></td></tr>
					<?php endif; ?>
					<tr><td><?php esc_html_e( 'Fire reaction', 'natrul' ); ?></td><td><?php echo $is_walltrend ? esc_html__( 'Class E (EN 13501-1)', 'natrul' ) : esc_html__( 'See technical data sheet', 'natrul' ); ?></td></tr>
					<tr><td><?php esc_html_e( 'Emissions or air quality certifications', 'natrul' ); ?></td><td><?php echo $is_walltrend ? esc_html__( 'Formaldehyde below detection limit (EN 12149)', 'natrul' ) : esc_html__( 'See technical data sheet', 'natrul' ); ?></td></tr>
					<tr><td><?php esc_html_e( 'Warranty', 'natrul' ); ?></td><td><?php echo $is_walltrend ? esc_html__( 'Limited lifetime warranty against manufacturing and structural defects, backed by Granorte', 'natrul' ) : sprintf( esc_html__( '%s years residential, 5 years commercial, backed by Granorte', 'natrul' ), esc_html( $guarantee_years ) ); ?></td></tr>
					<?php foreach ( $attributes as $attribute ) : ?>
						<?php
						if ( ! $attribute->get_visible() ) {
							continue;
						}

						$label = wc_attribute_label( $attribute->get_name() );

						if ( false !== stripos( $label, 'installation' ) ) {
							continue;
						}

						$terms = $attribute->get_terms();
						$values = implode(
							', ',
							$terms
								? array_map( 'esc_html', wp_list_pluck( $terms, 'name' ) )
								: array_map( 'esc_html', $attribute->get_options() )
						);

						if ( '' === trim( $values ) ) {
							continue;
						}
						?>
						<tr><td><?php echo esc_html( $label ); ?></td><td><?php echo esc_html( $values ); ?></td></tr>
					<?php endforeach; ?>
					<?php if ( $is_special_order ) : ?>
						<tr><td><?php esc_html_e( 'Lead time', 'natrul' ); ?></td><td><?php esc_html_e( '4-8 weeks', 'natrul' ); ?></td></tr>
					<?php endif; ?>
					<?php if ( $is_special_order ) : ?>
						<tr><td><?php esc_html_e( 'Minimum order', 'natrul' ); ?></td><td><?php esc_html_e( '30m² per design', 'natrul' ); ?></td></tr>
					<?php endif; ?>
					</tbody>
				</table>
				<p class="natrul-spec-download">
					<?php
					printf(
						wp_kses_post( __( 'Want the full certified test data and standards references? Download the official technical specification: %s', 'natrul' ) ),
						'<a href="' . esc_url( $spec_pdf_url ) . '" id="natrul-spec-pdf-link">' . esc_html__( 'PDF', 'natrul' ) . '</a>'
					);
					?>
				</p>
			</div>
		</div>

		<div class="natrul-accordion-item">
			<button class="natrul-accordion-btn" aria-expanded="false">
				<?php esc_html_e( 'Use class and warranty', 'natrul' ); ?>
				<span class="natrul-accordion-icon" aria-hidden="true">+</span>
			</button>
			<div class="natrul-accordion-body" hidden>
				<?php if ( $is_recolour && $is_gluedown ) : ?>
					<p><?php esc_html_e( 'The exact use class and warranty for this range are shown in the specification and technical data sheet above. Ordering for a commercial project or need this specified for a contract job? Get in touch and we\'ll talk it through.', 'natrul' ); ?></p>
				<?php else : ?>
					<p><?php esc_html_e( 'The exact use class and warranty for this range are shown in the specification and technical data sheet above. Ordering for a commercial project or need this specified for a contract job? Get in touch and we\'ll talk it through.', 'natrul' ); ?></p>
				<?php endif; ?>
			</div>
		</div>

		<div class="natrul-accordion-item">
			<button class="natrul-accordion-btn" aria-expanded="false">
				<?php esc_html_e( 'Delivery', 'natrul' ); ?>
				<span class="natrul-accordion-icon" aria-hidden="true">+</span>
			</button>
			<div class="natrul-accordion-body" hidden>
				<?php if ( $is_special_order ) : ?>
					<p><?php esc_html_e( 'Made to order in Portugal. 4-8 week lead time. 30m² minimum order per design.', 'natrul' ); ?></p>
				<?php else : ?>
					<p><?php esc_html_e( 'Stocked and ready to ship. Delivered within 48 hours.', 'natrul' ); ?></p>
				<?php endif; ?>
				<p><?php esc_html_e( 'Nationwide UK shipping. Devon and Cornwall postcodes carry a flat £40 shipping charge. We are unable to take online orders for delivery to Scotland — call us on 023 8244 7628 and we will confirm a shipping price over the phone.', 'natrul' ); ?></p>
			</div>
		</div>

		<div class="natrul-accordion-item">
			<button class="natrul-accordion-btn" aria-expanded="false">
				<?php esc_html_e( 'Care &amp; Maintenance', 'natrul' ); ?>
				<span class="natrul-accordion-icon" aria-hidden="true">+</span>
			</button>
			<div class="natrul-accordion-body" hidden>
				<?php if ( $is_walltrend ) : ?>
					<ul>
						<li><strong><?php esc_html_e( 'Daily:', 'natrul' ); ?></strong> <?php esc_html_e( 'Dust with a dry or lightly damp cloth according to the finish.', 'natrul' ); ?></li>
						<li><strong><?php esc_html_e( 'Cleaning:', 'natrul' ); ?></strong> <?php esc_html_e( 'Clean gently. Do not use abrasive cleaners, and do not soak the surface.', 'natrul' ); ?></li>
					</ul>
				<?php elseif ( $is_gluedown && $is_recolour ) : ?>
					<ul>
						<li><strong><?php esc_html_e( 'Daily:', 'natrul' ); ?></strong> <?php esc_html_e( 'Vacuum or dry sweep to remove grit. Grit underfoot causes surface wear over time.', 'natrul' ); ?></li>
						<li><strong><?php esc_html_e( 'Damp mopping:', 'natrul' ); ?></strong> <?php esc_html_e( 'Damp mop only with a well wrung mop and pH neutral cleaner. Cork is water resistant, not waterproof: avoid standing water, soaking the surface and letting water sit at joins.', 'natrul' ); ?></li>
						<li><strong><?php esc_html_e( 'Cleaning products:', 'natrul' ); ?></strong> <?php esc_html_e( 'Use pH-neutral floor cleaner. Avoid bleach, solvent-based, or abrasive cleaners these degrade the finish over time.', 'natrul' ); ?></li>
					</ul>
				<?php elseif ( $is_gluedown ) : ?>
					<ul>
						<li><strong><?php esc_html_e( 'Daily:', 'natrul' ); ?></strong> <?php esc_html_e( 'Vacuum or dry sweep to remove grit. Grit underfoot causes surface wear over time.', 'natrul' ); ?></li>
						<li><strong><?php esc_html_e( 'Damp mopping:', 'natrul' ); ?></strong> <?php esc_html_e( 'Damp mop as needed. Wring the mop thoroughly no pooling water. Wipe up spills promptly, particularly at tile edges.', 'natrul' ); ?></li>
						<li><strong><?php esc_html_e( 'Cleaning products:', 'natrul' ); ?></strong> <?php esc_html_e( 'Use pH-neutral floor cleaner. Avoid bleach, solvent-based, or abrasive cleaners.', 'natrul' ); ?></li>
					</ul>
				<?php elseif ( $is_recolour ) : ?>
					<ul>
						<li><strong><?php esc_html_e( 'Daily:', 'natrul' ); ?></strong> <?php esc_html_e( 'Vacuum or dry sweep to remove grit. Grit underfoot causes surface wear over time.', 'natrul' ); ?></li>
						<li><strong><?php esc_html_e( 'Damp mopping:', 'natrul' ); ?></strong> <?php esc_html_e( 'Damp mop as needed. Wring the mop thoroughly. The WEARPLUS finish is highly water resistant wipe spills promptly rather than leaving water to sit at joins.', 'natrul' ); ?></li>
						<li><strong><?php esc_html_e( 'Cleaning products:', 'natrul' ); ?></strong> <?php esc_html_e( 'Use pH-neutral floor cleaner. Avoid bleach, solvent-based, or abrasive cleaners.', 'natrul' ); ?></li>
					</ul>
				<?php else : ?>
					<ul>
						<li><strong><?php esc_html_e( 'Daily:', 'natrul' ); ?></strong> <?php esc_html_e( 'Vacuum or dry sweep to remove grit. Grit underfoot causes surface wear over time.', 'natrul' ); ?></li>
						<li><strong><?php esc_html_e( 'Damp mopping:', 'natrul' ); ?></strong> <?php esc_html_e( 'Damp mop as needed. Wring the mop thoroughly no pooling water. Wipe up spills promptly, particularly at plank joins.', 'natrul' ); ?></li>
						<li><strong><?php esc_html_e( 'Cleaning products:', 'natrul' ); ?></strong> <?php esc_html_e( 'Use pH-neutral floor cleaner. Avoid bleach, solvent-based, or abrasive cleaners.', 'natrul' ); ?></li>
					</ul>
				<?php endif; ?>
			</div>
		</div>

		<div class="natrul-accordion-item">
			<button class="natrul-accordion-btn" aria-expanded="false">
				<?php esc_html_e( 'Sustainability', 'natrul' ); ?>
				<span class="natrul-accordion-icon" aria-hidden="true">+</span>
			</button>
			<div class="natrul-accordion-body" hidden>
				<?php if ( $is_walltrend ) : ?>
					<p><?php esc_html_e( 'Made in Portugal by Granorte using cork bark harvested without felling the cork oak. The bark regrows over around nine years. Made using more than 90% cork, a renewable and recyclable raw material, with no PVC and no softeners. Full data on the technical data sheet.', 'natrul' ); ?></p>
				<?php elseif ( $is_designtrend ) : ?>
					<p><?php esc_html_e( 'Made in Portugal by Granorte using cork bark harvested without felling the cork oak. The bark regrows over around nine years. The Designtrend technical data sheet states 100% recyclable materials. Emissions and certifications for this range are shown on the technical data sheet.', 'natrul' ); ?></p>
				<?php elseif ( $is_gluedown ) : ?>
					<p><?php esc_html_e( 'Made in Portugal by Granorte using cork bark harvested without felling the cork oak. The bark regrows over around nine years. More than 85% natural cork content. Emissions and certifications for this range are shown on the technical data sheet. FSC certified products available on request.', 'natrul' ); ?></p>
				<?php else : ?>
					<p><?php esc_html_e( 'Made in Portugal by Granorte using cork bark harvested without felling the cork oak. The bark regrows over around nine years. More than 80% renewable raw material and 30% recycled by-product content. Emissions and certifications for this range are shown on the technical data sheet. FSC certified products available on request.', 'natrul' ); ?></p>
				<?php endif; ?>
			</div>
		</div>

		<div class="natrul-accordion-item">
			<button class="natrul-accordion-btn" aria-expanded="false">
				<?php esc_html_e( 'Guarantee and returns', 'natrul' ); ?>
				<span class="natrul-accordion-icon" aria-hidden="true">+</span>
			</button>
			<div class="natrul-accordion-body" hidden>
				<?php if ( $is_walltrend ) : ?>
					<?php if ( $is_special_order ) : ?>
						<p><?php esc_html_e( 'Walltrend cork wall tiles carry a limited lifetime warranty against manufacturing and structural defects, backed by Granorte. This product is made to order and is non-refundable once ordered unless it arrives faulty, damaged, or not as described.', 'natrul' ); ?></p>
					<?php else : ?>
						<p><?php esc_html_e( 'Walltrend cork wall tiles carry a limited lifetime warranty against manufacturing and structural defects, backed by Granorte. Stocked products may be returned within 14 days of delivery if they are unused, unopened, and in resaleable condition. You pay the return postage.', 'natrul' ); ?></p>
					<?php endif; ?>
				<?php elseif ( $is_special_order ) : ?>
					<p><?php printf( esc_html__( 'This range carries a %s-year residential wear guarantee and a 5-year commercial wear guarantee, backed by Granorte. This product is made to order and is non-refundable once ordered unless it arrives faulty, damaged, or not as described.', 'natrul' ), esc_html( $guarantee_years ) ); ?></p>
				<?php else : ?>
					<p><?php printf( esc_html__( 'This range carries a %s-year residential wear guarantee and a 5-year commercial wear guarantee, backed by Granorte. Stocked products may be returned within 14 days of delivery if they are unused, unopened, and in resaleable condition. You pay the return postage.', 'natrul' ), esc_html( $guarantee_years ) ); ?></p>
				<?php endif; ?>
				<p><a href="<?php echo esc_url( home_url( '/warranty/' ) ); ?>"><?php esc_html_e( 'What the warranty actually covers', 'natrul' ); ?></a></p>
			</div>
		</div>
	</div>

	</div>

	<?php
	$related_ids = wc_get_related_products( $product->get_id(), 4 );
	if ( ! empty( $related_ids ) ) :
		$related_products = array_map( 'wc_get_product', $related_ids );
		?>
		<section class="natrul-related">
			<h2 class="natrul-related__title">
				<?php esc_html_e( 'You might also like ', 'natrul' ); ?><em><?php esc_html_e( 'these.', 'natrul' ); ?></em>
			</h2>
			<div class="natrul-related-grid">
				<?php foreach ( $related_products as $rel ) : ?>
					<?php if ( ! $rel ) : ?>
						<?php continue; ?>
					<?php endif; ?>
					<a href="<?php echo esc_url( $rel->get_permalink() ); ?>" class="natrul-related-card">
						<div class="natrul-related-card__img">
							<?php echo wp_kses_post( $rel->get_image( 'woocommerce_thumbnail', [ 'loading' => 'lazy' ] ) ); ?>
						</div>
						<p class="natrul-related-card__name"><?php echo esc_html( $rel->get_name() ); ?></p>
						<p class="natrul-related-card__price"><?php echo wp_kses_post( $rel->get_price_html() ); ?></p>
					</a>
				<?php endforeach; ?>
			</div>
		</section>
	<?php endif; ?>

</main>

<?php endwhile; ?>
<?php block_template_part( 'footer' ); ?>
<?php wp_footer(); ?>
</body>
</html>
