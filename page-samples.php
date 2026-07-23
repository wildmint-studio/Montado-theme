<?php
/**
 * Template Name: Samples Page
 * Template Post Type: page
 *
 * Natrul — Free Samples Page
 * Mirrors the shop archive layout with sample buttons under each product.
 * Assign via Page Attributes > Template in the WordPress editor.
 *
 * @package natrul
 */

defined( 'ABSPATH' ) || exit;

// Force WooCommerce to load products
wc_set_loop_prop( 'is_shortcode', true );

$args = [
	'post_type'      => 'product',
	'post_status'    => 'publish',
	'posts_per_page' => 24,
	'orderby'        => 'menu_order',
	'order'          => 'ASC',
	'tax_query'      => [
		[
			'taxonomy' => 'product_visibility',
			'field'    => 'name',
			'terms'    => 'exclude-from-catalog',
			'operator' => 'NOT IN',
		],
	],
];

$products_query = new WP_Query( $args );

?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class( 'page-samples' ); ?>>
<?php wp_body_open(); ?>
<?php block_template_part( 'header' ); ?>

<main class="natrul-shop natrul-samples" id="main">

	<!-- HERO -->
	<section class="natrul-shop-hero">
		<div class="natrul-diag-rays" aria-hidden="true"></div>
		<p class="natrul-shop-hero__eyebrow"><?php echo esc_html( natrul_option( 'natrul_samples_hero_eyebrow', 'Free samples') ); ?></p>
		<h1 class="natrul-shop-hero__title">
			<?php echo wp_kses_post( natrul_render_editable_heading( natrul_option( 'natrul_samples_hero_title', 'Start with a |sample.') ) ); ?>
		</h1>
		<p class="natrul-shop-hero__sub">
			<?php echo esc_html( natrul_option( 'natrul_samples_hero_sub', 'Cork changes with light, grain and setting. Choose the floor or wall finishes you want to see at home and we will send samples to your door. The first five are free, then £1 per extra sample.') ); ?>
		</p>
		<div class="natrul-shop-hero__stats">
			<div class="natrul-stat">
				<span class="natrul-stat__val"><?php echo esc_html( $products_query->found_posts ?: '24' ); ?></span>
				<span class="natrul-stat__label"><?php esc_html_e( 'Finishes', 'natrul' ); ?></span>
			</div>
			<div class="natrul-stat">
				<span class="natrul-stat__val">Free</span>
				<span class="natrul-stat__label"><?php esc_html_e( 'UK delivery', 'natrul' ); ?></span>
			</div>
			<div class="natrul-stat">
				<span class="natrul-stat__val">1&ndash;3d</span>
				<span class="natrul-stat__label"><?php esc_html_e( 'Typical arrival', 'natrul' ); ?></span>
			</div>
		</div>
	</section>

	<?php if ( $products_query->have_posts() ) : ?>

		<!-- FILTER BAR -->
		<div class="natrul-filter-bar">
			<span class="natrul-filter-bar__count">
				<?php
				printf(
					/* translators: %d: total products */
					esc_html__( '%d floors available to sample', 'natrul' ),
					esc_html( $products_query->found_posts )
				);
				?>
			</span>
		</div>

		<!-- PRODUCT GRID -->
		<ul class="natrul-samples__grid" style="
			list-style:none;
			margin:0 auto;
			padding:2rem clamp(1.5rem,5vw,4rem) 4rem;
			display:grid;
			grid-template-columns:repeat(4,1fr);
			gap:clamp(1.5rem,3vw,2.5rem);
			max-width:1400px;
		">
			<?php
			while ( $products_query->have_posts() ) :
				$products_query->the_post();
				global $product;
				$product = wc_get_product( get_the_ID() );
				if ( ! $product || ! $product->is_visible() ) continue;
				$sample_url = 'https://natrul.co.uk/order-a-sample/?product=' . $product->get_slug();
				$img_id     = $product->get_image_id();
				if ( ! $img_id ) {
					$gallery = $product->get_gallery_image_ids();
					$img_id  = ! empty( $gallery ) ? $gallery[0] : 0;
				}
				?>
				<li style="list-style:none;margin:0;padding:0;">
					<div style="display:flex;flex-direction:column;height:100%;">
						<a href="<?php echo esc_url( get_permalink( $product->get_id() ) ); ?>" style="text-decoration:none;color:inherit;display:block;">
							<div class="natrul-product-card__img">
								<?php if ( $img_id ) : ?>
									<?php echo wp_kses_post( wp_get_attachment_image( $img_id, 'woocommerce_thumbnail', false, [ 'loading' => 'lazy', 'style' => 'width:100%;aspect-ratio:4/3;object-fit:cover;display:block;' ] ) ); ?>
								<?php else : ?>
									<?php echo wc_placeholder_img( 'woocommerce_thumbnail' ); ?>
								<?php endif; ?>
							</div>
							<p style="font-family:var(--wp--preset--font-family--serif);font-size:1rem;font-weight:300;color:var(--wp--preset--color--ink,#1a1610);margin:0.75rem 0 0.25rem;"><?php echo esc_html( $product->get_name() ); ?></p>
							<p style="font-family:var(--wp--preset--font-family--sans);font-size:0.85rem;color:var(--wp--preset--color--ink-muted,#7a6a50);margin:0 0 0.75rem;"><?php echo wp_kses_post( $product->get_price_html() ); ?></p>
						</a>
						<a href="<?php echo esc_url( '/?add-to-cart=972&quantity=1&free_sample=' . $product->get_id() ); ?>" style="display:block;margin-top:auto;padding:0.7rem 1rem;background:var(--natrul-amber,#92743a);color:#fff;font-family:var(--wp--preset--font-family--sans);font-size:0.7rem;font-weight:400;letter-spacing:0.15em;text-transform:uppercase;text-align:center;text-decoration:none;">
							<?php esc_html_e( 'Order a Free Sample', 'natrul' ); ?>
						</a>
					</div>
				</li>
				<?php
			endwhile;
			wp_reset_postdata();
			?>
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
			<div class="natrul-trust-item__val">1–3d</div>
			<div class="natrul-trust-item__label"><?php esc_html_e( '1 to 3 working days', 'natrul' ); ?></div>
		</div>
		<div class="natrul-trust-item">
			<div class="natrul-trust-item__val">&#183;</div>
			<div class="natrul-trust-item__label"><?php esc_html_e( 'Floors and walls', 'natrul' ); ?></div>
		</div>
	</div>

</main>

<?php
block_template_part( 'footer' );
wp_footer();
?>
</body>
</html>
