<?php
/**
 * Natrul — Product card for samples page.
 * Same as content-product.php but with an "Order a Free Sample" button.
 *
 * @package natrul
 */

defined( 'ABSPATH' ) || exit;

global $product;

if ( empty( $product ) || ! $product->is_visible() ) {
	return;
}

$sample_url = 'https://natrul.co.uk/order-a-sample/?product=' . $product->get_slug();
?>

<li <?php wc_product_class( '', $product ); ?>>
<div class="natrul-product-card natrul-product-card--sample">

	<a href="<?php echo esc_url( get_permalink( $product->get_id() ) ); ?>" class="natrul-product-card__link">
		<div class="natrul-product-card__img">
			<?php
			$img_id = $product->get_image_id();
			if ( ! $img_id ) {
				$gallery = $product->get_gallery_image_ids();
				$img_id  = ! empty( $gallery ) ? $gallery[0] : 0;
			}
			if ( $img_id ) {
				echo wp_kses_post(
					wp_get_attachment_image(
						$img_id,
						'woocommerce_thumbnail',
						false,
						[
							'loading' => 'lazy',
							'class'   => 'attachment-woocommerce_thumbnail size-woocommerce_thumbnail',
							'sizes'   => '(max-width: 639px) 50vw, (max-width: 1023px) 33vw, 25vw',
						]
					)
				);
			} else {
				echo wc_placeholder_img( 'woocommerce_thumbnail' );
			}
			?>
		</div>

		<p class="natrul-product-card__name"><?php echo esc_html( $product->get_name() ); ?></p>
		<p class="natrul-product-card__price"><?php echo wp_kses_post( $product->get_price_html() ); ?></p>
	</a>

	<a href="<?php echo esc_url( $sample_url ); ?>" class="natrul-sample-card-btn button alt">
		<?php esc_html_e( 'Order a Free Sample', 'natrul' ); ?>
	</a>

</div>
</li>
