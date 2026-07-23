<?php
// v2026.06.19.10 emergency archive renderer
/**
 * Montado WooCommerce Product Archive
 * Uses plain WordPress product posts instead of WooCommerce product objects.
 * This avoids category specific fatals caused by product data/meta issues.
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'natrul_archive_safe_img_alt' ) ) {
	function natrul_archive_safe_img_alt( string $name = '', string $src = '' ): string {
		if ( $name ) {
			return $name . ' cork flooring';
		}
		if ( $src ) {
			$path = wp_parse_url( $src, PHP_URL_PATH );
			$file = $path ? basename( $path ) : '';
			$base = $file ? preg_replace( '/\.[^.]+$/', '', $file ) : '';
			$base = trim( str_replace( [ '-', '_' ], ' ', (string) $base ) );
			if ( $base ) {
				return $base;
			}
		}
		return 'Cork flooring product';
	}
}

if ( ! function_exists( 'natrul_archive_current_term' ) ) {
	function natrul_archive_current_term(): ?WP_Term {
		if ( ! function_exists( 'is_product_category' ) || ! is_product_category() ) {
			return null;
		}
		$term = get_queried_object();
		if ( $term instanceof WP_Term && isset( $term->taxonomy ) && 'product_cat' === $term->taxonomy ) {
			return $term;
		}
		return null;
	}
}

if ( ! function_exists( 'natrul_archive_product_ids' ) ) {
	function natrul_archive_product_ids(): array {
		$args = [
			'post_type'              => 'product',
			'post_status'            => 'publish',
			'posts_per_page'         => 96,
			'orderby'                => [
				'menu_order' => 'ASC',
				'title'      => 'ASC',
			],
			'fields'                 => 'ids',
			'no_found_rows'          => true,
			'update_post_meta_cache' => false,
			'update_post_term_cache' => false,
		];

		$term = natrul_archive_current_term();
		if ( $term ) {
			$args['tax_query'] = [
				[
					'taxonomy'         => 'product_cat',
					'field'            => 'term_id',
					'terms'            => [ (int) $term->term_id ],
					'include_children' => true,
				],
			];
		} else {
			$cork = get_term_by( 'slug', 'cork-flooring', 'product_cat' );
			if ( $cork instanceof WP_Term ) {
				$args['tax_query'] = [
					[
						'taxonomy'         => 'product_cat',
						'field'            => 'term_id',
						'terms'            => [ (int) $cork->term_id ],
						'include_children' => true,
					],
				];
			}
		}

		$query = new WP_Query( $args );
		$ids   = is_array( $query->posts ) ? array_map( 'absint', $query->posts ) : [];

		// Special-order products (Recolour, and any Naturals flagged special-order) are
		// hidden from the general, unfiltered shop view — but if the visitor is browsing
		// that category directly (e.g. /product-category/recolour/), showing an empty
		// "no products found" page for a category that only contains special-order items
		// is worse than showing them, since Recolour is genuinely orderable through the shop.
		$ids = array_values( array_filter( $ids, static function ( int $id ) use ( $term ): bool {
			if ( has_term( [ 'sample', 'samples' ], 'product_cat', $id ) ) {
				return false;
			}

			if ( $term ) {
				return true;
			}

			return ! ( function_exists( 'natrul_is_special_order_product' ) && natrul_is_special_order_product( $id ) );
		} ) );

		return $ids;
	}
}

if ( ! function_exists( 'natrul_archive_product_image_html' ) ) {
	function natrul_archive_product_image_html( int $product_id, string $name ): string {
		$thumb_id = get_post_thumbnail_id( $product_id );
		if ( $thumb_id ) {
			$src = wp_get_attachment_image_url( $thumb_id, 'woocommerce_thumbnail' );
			return wp_get_attachment_image(
				$thumb_id,
				'woocommerce_thumbnail',
				false,
				[
					'loading' => 'lazy',
					'class'   => 'attachment-woocommerce_thumbnail size-woocommerce_thumbnail',
					'sizes'   => '(max-width: 639px) 100vw, (max-width: 1023px) 50vw, 33vw',
					'alt'     => natrul_archive_safe_img_alt( $name, $src ?: '' ),
				]
			) ?: '';
		}

		return '<div class="natrul-product-card__placeholder" aria-hidden="true"></div>';
	}
}

$cat_term       = natrul_archive_current_term();
$is_cat_archive = (bool) $cat_term;
$cat_name       = $cat_term ? (string) $cat_term->name : '';
$cat_desc       = $cat_term ? (string) $cat_term->description : '';
$product_ids    = natrul_archive_product_ids();
$shop_total     = count( $product_ids );

$default_hero_eyebrow = (string) get_option( 'natrul_shop_archive_eyebrow', 'Cork by Granorte' );
$default_hero_title   = (string) get_option( 'natrul_shop_archive_title', __( 'Floors and walls in cork.', 'natrul' ) );
$default_hero_sub     = (string) get_option( 'natrul_shop_archive_default_sub', __( 'Cork floors and wall tiles by Granorte, selected from the cork oak landscapes of Portugal for warm, quiet and grounded interiors.', 'natrul' ) );

$hero_eyebrow = $cat_term && function_exists( 'natrul_archive_term_value' )
	? natrul_archive_term_value( $cat_term, 'hero_eyebrow', $default_hero_eyebrow )
	: $default_hero_eyebrow;

$hero_title = $cat_term
	? ( function_exists( 'natrul_archive_term_value' ) ? natrul_archive_term_value( $cat_term, 'hero_title', $cat_name ?: $default_hero_title ) : ( $cat_name ?: $default_hero_title ) )
	: $default_hero_title;

$hero_sub = $cat_term
	? ( function_exists( 'natrul_archive_term_value' ) ? natrul_archive_term_value( $cat_term, 'hero_sub', $cat_desc ?: $default_hero_sub ) : ( $cat_desc ?: $default_hero_sub ) )
	: $default_hero_sub;

$stat_1_value_default = (string) get_option( 'natrul_shop_archive_stat_1_value', $shop_total ? (string) $shop_total : '47' );
$stat_1_label_default = (string) get_option( 'natrul_shop_archive_stat_1_label', 'Finishes' );
$stat_2_value_default = (string) get_option( 'natrul_shop_archive_stat_2_value', 'Samples' );
$stat_2_label_default = (string) get_option( 'natrul_shop_archive_stat_2_label', 'Available to order' );
$stat_3_value_default = (string) get_option( 'natrul_shop_archive_stat_3_value', 'By range' );
$stat_3_label_default = (string) get_option( 'natrul_shop_archive_stat_3_label', 'Product guarantee' );

// The "Designs" count always reflects the live number of products shown below —
// a per-category manual override here is exactly how a stale count (e.g. "23 Designs"
// on a since-emptied or repopulated category) ends up contradicting the actual listing.
$stat_1_value = (string) $shop_total;
$stat_1_label = $cat_term && function_exists( 'natrul_archive_term_value' )
	? natrul_archive_term_value( $cat_term, 'stat_1_label', $stat_1_label_default )
	: $stat_1_label_default;
$stat_2_value = $cat_term && function_exists( 'natrul_archive_term_value' )
	? natrul_archive_term_value( $cat_term, 'stat_2_value', $stat_2_value_default )
	: $stat_2_value_default;
$stat_2_label = $cat_term && function_exists( 'natrul_archive_term_value' )
	? natrul_archive_term_value( $cat_term, 'stat_2_label', $stat_2_label_default )
	: $stat_2_label_default;
$stat_3_value = $cat_term && function_exists( 'natrul_archive_term_value' )
	? natrul_archive_term_value( $cat_term, 'stat_3_value', $stat_3_value_default )
	: $stat_3_value_default;
$stat_3_label = $cat_term && function_exists( 'natrul_archive_term_value' )
	? natrul_archive_term_value( $cat_term, 'stat_3_label', $stat_3_label_default )
	: $stat_3_label_default;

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

<!-- natrul-archive-emergency-v115 total=<?php echo esc_html( (string) $shop_total ); ?> -->
<main class="natrul-shop" id="main">

	<section class="natrul-shop-hero">
		<div class="natrul-diag-rays" aria-hidden="true"></div>
		<p class="natrul-shop-hero__eyebrow"><?php echo esc_html( $hero_eyebrow ); ?></p>
		<h1 class="natrul-shop-hero__title"><em><?php echo esc_html( $hero_title ); ?></em></h1>
		<p class="natrul-shop-hero__sub"><?php echo esc_html( $hero_sub ); ?></p>
		<div class="natrul-shop-hero__stats">
			<div class="natrul-stat"><span class="natrul-stat__val"><?php echo esc_html( $stat_1_value ); ?></span><span class="natrul-stat__label"><?php echo esc_html( $stat_1_label ); ?></span></div>
			<div class="natrul-stat"><span class="natrul-stat__val"><?php echo esc_html( $stat_2_value ); ?></span><span class="natrul-stat__label"><?php echo esc_html( $stat_2_label ); ?></span></div>
			<div class="natrul-stat"><span class="natrul-stat__val"><?php echo esc_html( $stat_3_value ); ?></span><span class="natrul-stat__label"><?php echo esc_html( $stat_3_label ); ?></span></div>
		</div>
	</section>

	<?php if ( $shop_total > 0 ) : ?>
		<div class="natrul-filter-bar">
			<span class="natrul-filter-bar__count"><?php printf( wp_kses_post( __( 'Showing %1$s&ndash;%2$s of %3$s', 'natrul' ) ), esc_html( '1' ), esc_html( (string) $shop_total ), esc_html( (string) $shop_total ) ); ?></span>
		</div>

		<ul class="products columns-3">
			<?php foreach ( $product_ids as $product_id ) : ?>
				<?php
				$name = get_the_title( $product_id );
				$url  = get_permalink( $product_id );
				if ( ! $name || ! $url ) {
					continue;
				}
				?>
				<li class="product type-product status-publish">
					<a href="<?php echo esc_url( $url ); ?>" class="natrul-product-card">
						<div class="natrul-product-card__img"><?php echo wp_kses_post( natrul_archive_product_image_html( (int) $product_id, (string) $name ) ); ?></div>
						<p class="natrul-product-card__name"><?php echo esc_html( $name ); ?></p>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	<?php else : ?>
		<div class="woocommerce-info"><?php esc_html_e( 'No products were found in this collection.', 'natrul' ); ?></div>
	<?php endif; ?>

	<div class="natrul-trust-strip">
		<div class="natrul-trust-item"><div class="natrul-trust-item__val">UK mainland</div><div class="natrul-trust-item__label"><?php esc_html_e( 'Delivery available', 'natrul' ); ?></div></div>
		<div class="natrul-trust-item"><div class="natrul-trust-item__val">By range</div><div class="natrul-trust-item__label"><?php esc_html_e( 'Lead times shown clearly', 'natrul' ); ?></div></div>
		<div class="natrul-trust-item"><div class="natrul-trust-item__val">Samples</div><div class="natrul-trust-item__label"><?php esc_html_e( 'Check colour at home', 'natrul' ); ?></div></div>
	</div>

</main>

<?php
block_template_part( 'footer' );
wp_footer();
?>
</body>
</html>
