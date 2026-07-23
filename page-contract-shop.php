<?php
/**
 * Template Name: Contract Shop
 * Template Post Type: page
 *
 * Contract-only product listing. Shows every product — including Recolour and
 * any Naturals flagged special-order — which the domestic /shop/ page (see
 * woocommerce/archive-product.php) deliberately excludes now that those ranges
 * are contract-only.
 *
 * @package natrul
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'natrul_cshop_img_alt' ) ) {
	function natrul_cshop_img_alt( string $name = '', string $src = '' ): string {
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

if ( ! function_exists( 'natrul_cshop_product_ids' ) ) {
	function natrul_cshop_product_ids(): array {
		$args = [
			'post_type'              => 'product',
			'post_status'            => 'publish',
			'posts_per_page'         => -1,
			'orderby'                => [
				'menu_order' => 'ASC',
				'title'      => 'ASC',
			],
			'fields'                 => 'ids',
			'no_found_rows'          => true,
			'update_post_meta_cache' => false,
			'update_post_term_cache' => false,
		];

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

		$query = new WP_Query( $args );
		$ids   = is_array( $query->posts ) ? array_map( 'absint', $query->posts ) : [];

		// Every range shows here, including Recolour and special-order Naturals —
		// only sample-pack listings are excluded, same as the domestic shop.
		$ids = array_values( array_filter( $ids, static function ( int $id ): bool {
			return ! has_term( [ 'sample', 'samples' ], 'product_cat', $id );
		} ) );

		return $ids;
	}
}

if ( ! function_exists( 'natrul_cshop_product_image_html' ) ) {
	function natrul_cshop_product_image_html( int $product_id, string $name ): string {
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
					'alt'     => natrul_cshop_img_alt( $name, $src ?: '' ),
				]
			) ?: '';
		}

		return '<div class="natrul-product-card__placeholder" aria-hidden="true"></div>';
	}
}

$product_ids = natrul_cshop_product_ids();
$shop_total  = count( $product_ids );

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

<main class="natrul-shop" id="main">

	<section class="natrul-shop-hero">
		<div class="natrul-diag-rays" aria-hidden="true"></div>
		<p class="natrul-shop-hero__eyebrow"><?php esc_html_e( 'Trade collections', 'natrul' ); ?></p>
		<h1 class="natrul-shop-hero__title"><em><?php esc_html_e( 'Floors and walls for projects.', 'natrul' ); ?></em></h1>
		<p class="natrul-shop-hero__sub"><?php esc_html_e( 'The full Montado trade catalogue, including public launch ranges and trade only finishes where available. Lead times, minimum quantities and warranties are shown by product.', 'natrul' ); ?></p>
		<div class="natrul-shop-hero__stats">
			<div class="natrul-stat"><span class="natrul-stat__val"><?php echo esc_html( $shop_total ? (string) $shop_total : '' ); ?></span><span class="natrul-stat__label"><?php esc_html_e( 'Finishes', 'natrul' ); ?></span></div>
			<div class="natrul-stat"><span class="natrul-stat__val"><?php esc_html_e( 'All', 'natrul' ); ?></span><span class="natrul-stat__label"><?php esc_html_e( 'Ranges available', 'natrul' ); ?></span></div>
			<div class="natrul-stat"><span class="natrul-stat__val"><?php esc_html_e( 'By range', 'natrul' ); ?></span><span class="natrul-stat__label"><?php esc_html_e( 'Warranty', 'natrul' ); ?></span></div>
		</div>
	</section>

	<?php if ( $shop_total > 0 ) : ?>
		<div class="natrul-filter-bar">
			<span class="natrul-filter-bar__count"><?php printf( wp_kses_post( __( 'Showing %1$s&ndash;%2$s of %3$s', 'natrul' ) ), esc_html( '1' ), esc_html( (string) $shop_total ), esc_html( (string) $shop_total ) ); ?></span>
		</div>

		<ul class="products columns-3">
			<?php foreach ( $product_ids as $product_id ) : ?>
				<?php
				$name            = get_the_title( $product_id );
				$url             = get_permalink( $product_id );
				$is_special_order = function_exists( 'natrul_is_special_order_product' ) && natrul_is_special_order_product( (int) $product_id );
				if ( ! $name || ! $url ) {
					continue;
				}
				?>
				<li class="product type-product status-publish">
					<a href="<?php echo esc_url( $url ); ?>" class="natrul-product-card">
						<div class="natrul-product-card__img"><?php echo wp_kses_post( natrul_cshop_product_image_html( (int) $product_id, (string) $name ) ); ?></div>
						<p class="natrul-product-card__name"><?php echo esc_html( $name ); ?></p>
						<?php if ( $is_special_order ) : ?>
							<p class="natrul-product-card__meta"><?php esc_html_e( 'Made to order · 4–8 wks', 'natrul' ); ?></p>
						<?php endif; ?>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	<?php else : ?>
		<div class="woocommerce-info"><?php esc_html_e( 'No products were found in this collection.', 'natrul' ); ?></div>
	<?php endif; ?>

	<div class="natrul-trust-strip">
		<div class="natrul-trust-item"><div class="natrul-trust-item__val">UK mainland</div><div class="natrul-trust-item__label"><?php esc_html_e( 'Delivery by postcode', 'natrul' ); ?></div></div>
		<div class="natrul-trust-item"><div class="natrul-trust-item__val">48hrs&ndash;8wks</div><div class="natrul-trust-item__label"><?php esc_html_e( 'Lead time by range', 'natrul' ); ?></div></div>
		<div class="natrul-trust-item"><div class="natrul-trust-item__val">Trade</div><div class="natrul-trust-item__label"><?php esc_html_e( 'Samples and technical data', 'natrul' ); ?></div></div>
	</div>

</main>

<?php
block_template_part( 'footer' );
wp_footer();
?>
</body>
</html>
