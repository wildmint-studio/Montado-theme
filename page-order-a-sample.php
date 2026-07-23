<?php
/**
 * Natrul — Order a Sample page template
 * Template Name: Order a Sample
 *
 * @package natrul
 */

defined( 'ABSPATH' ) || exit;

$sample_product_id = (int) get_option( 'natrul_sample_product_id', 972 );

$sample_query = new WP_Query( [
	'post_type'      => 'product',
	'post_status'    => 'publish',
	'posts_per_page' => -1,
	'orderby'        => 'menu_order title',
	'order'          => 'ASC',
	'tax_query'      => [
		[
			'taxonomy' => 'product_cat',
			'field'    => 'slug',
			'terms'    => 'the-cork-flooring-collection',
		],
		[
			'taxonomy' => 'product_visibility',
			'field'    => 'name',
			'terms'    => [ 'exclude-from-catalog' ],
			'operator' => 'NOT IN',
		],
	],
] );

?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class( 'natrul-sample-page' ); ?>>
<?php wp_body_open(); ?>
<?php block_template_part( 'header' ); ?>

<main class="natrul-shop natrul-sample-archive" id="main">

	<!-- SAMPLE PAGE HERO -->
	<section class="natrul-sample-page-hero">
		<div class="natrul-diag-rays" aria-hidden="true"></div>
		<p class="natrul-sample-page-hero__eyebrow"><?php echo esc_html( natrul_option( 'natrul_sample_hero_eyebrow', 'Free samples') ); ?></p>
		<h1 class="natrul-sample-page-hero__title">
			<?php echo esc_html( natrul_option( 'natrul_sample_hero_title', 'Start with a sample.') ); ?>
		</h1>
		<p class="natrul-sample-page-hero__sub">
			<?php echo esc_html( natrul_option( 'natrul_sample_hero_sub', 'Cork changes with light, grain and setting. Choose the floor or wall finishes you want to see at home and we will send samples to your door. The first five are free, then £1 per extra sample.') ); ?>
		</p>
		<div class="natrul-sample-page-hero__stats">
			<div class="natrul-stat">
				<span class="natrul-stat__val"><?php echo esc_html( $sample_query->found_posts ?: '24' ); ?></span>
				<span class="natrul-stat__label"><?php esc_html_e( 'Designs', 'natrul' ); ?></span>
			</div>
			<div class="natrul-stat">
				<span class="natrul-stat__val">Free</span>
				<span class="natrul-stat__label"><?php esc_html_e( 'UK delivery', 'natrul' ); ?></span>
			</div>
			<div class="natrul-stat">
				<span class="natrul-stat__val">1&ndash;3d</span>
				<span class="natrul-stat__label"><?php esc_html_e( 'Arrives', 'natrul' ); ?></span>
			</div>
		</div>
	</section>

	<?php if ( $sample_query->have_posts() ) : ?>

		<ul class="woocommerce-loop-product__list products natrul-sample-grid">

			<?php while ( $sample_query->have_posts() ) : $sample_query->the_post(); ?>
				<?php
				$product = wc_get_product( get_the_ID() );
				if ( ! $product || ! $product->is_visible() ) { continue; }
				$product_id   = $product->get_id();
				$product_name = $product->get_name();
				$product_url  = get_permalink( $product_id );
				$img_id       = $product->get_image_id();
				if ( ! $img_id ) {
					$gallery = $product->get_gallery_image_ids();
					$img_id  = ! empty( $gallery ) ? $gallery[0] : 0;
				}
				?>
				<li class="natrul-sample-card">
					<a href="<?php echo esc_url( $product_url ); ?>" class="natrul-product-card natrul-sample-card__img-wrap">
						<div class="natrul-product-card__img">
							<?php if ( $img_id ) : ?>
								<?php echo wp_kses_post( wp_get_attachment_image( $img_id, 'woocommerce_thumbnail', false, [
									'loading' => 'lazy',
									'class'   => 'attachment-woocommerce_thumbnail size-woocommerce_thumbnail',
									'sizes'   => '(max-width: 639px) 50vw, (max-width: 1023px) 33vw, 25vw',
								] ) ); ?>
							<?php else : ?>
								<?php echo wc_placeholder_img( 'woocommerce_thumbnail' ); ?>
							<?php endif; ?>
						</div>
						<p class="natrul-product-card__name"><?php echo esc_html( $product_name ); ?></p>
						<p class="natrul-product-card__price"><?php echo wp_kses_post( $product->get_price_html() ); ?></p>
					</a>
					<button
						type="button"
						class="natrul-sample-card__btn"
						data-product-id="<?php echo esc_attr( $product_id ); ?>"
						data-sample-id="<?php echo esc_attr( $sample_product_id ); ?>"
						aria-label="<?php echo esc_attr( sprintf( __( 'Order a free sample of %s', 'natrul' ), $product_name ) ); ?>"
					><?php esc_html_e( 'Order Sample', 'natrul' ); ?></button>
				</li>
			<?php endwhile; ?>
			<?php wp_reset_postdata(); ?>

		</ul>

	<?php else : ?>
		<p class="natrul-no-products"><?php esc_html_e( 'No products found.', 'natrul' ); ?></p>
	<?php endif; ?>

	<!-- TRUST STRIP -->
	<div class="natrul-trust-strip">
		<div class="natrul-trust-item">
			<div class="natrul-trust-item__val">Free</div>
			<div class="natrul-trust-item__label"><?php esc_html_e( 'First five free', 'natrul' ); ?></div>
		</div>
		<div class="natrul-trust-item">
			<div class="natrul-trust-item__val">1&ndash;3d</div>
			<div class="natrul-trust-item__label"><?php esc_html_e( '1 to 3 working days', 'natrul' ); ?></div>
		</div>
		<div class="natrul-trust-item">
			<div class="natrul-trust-item__val">&#183;</div>
			<div class="natrul-trust-item__label"><?php esc_html_e( 'Floors and walls', 'natrul' ); ?></div>
		</div>
	</div>

</main>

<script>
( function () {
	'use strict';
	document.addEventListener( 'click', function ( e ) {
		var btn = e.target.closest( '.natrul-sample-card__btn' );
		if ( ! btn ) { return; }
		var productId = parseInt( btn.dataset.productId, 10 );
		var sampleId  = parseInt( btn.dataset.sampleId,  10 );
		if ( ! productId || ! sampleId ) { return; }
		btn.disabled    = true;
		btn.textContent = '<?php echo esc_js( __( 'Adding...', 'natrul' ) ); ?>';
		// Use the direct add-to-cart URL — avoids AJAX nonce issues entirely
		window.location.href = '<?php echo esc_js( home_url( '/' ) ); ?>?add-to-cart=' + sampleId + '&quantity=1&free_sample=' + productId;
	} );
} )();
</script>

<?php
block_template_part( 'footer' );
wp_footer();
?>
</body>
</html>
