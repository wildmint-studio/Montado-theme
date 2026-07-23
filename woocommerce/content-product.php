<?php
/**
 * Natrul — WooCommerce product card (loop)
 * Matches the .product-card design from natrul-shop.html
 *
 * @package natrul
 */

defined( 'ABSPATH' ) || exit;

global $product;

if ( empty( $product ) || ! $product->is_visible() ) {
	return;
}
?>

<li <?php wc_product_class( '', $product ); ?>>
<a href="<?php echo esc_url( get_permalink( $product->get_id() ) ); ?>" class="natrul-product-card">

	<div class="natrul-product-card__img">
		<?php
		$img_id = $product->get_image_id();
		if ( ! $img_id ) {
			// Try first gallery image as fallback
			$gallery = $product->get_gallery_image_ids();
			$img_id  = ! empty( $gallery ) ? $gallery[0] : 0;
		}
		if ( ! $img_id && $product->is_type( 'variable' ) ) {
			foreach ( $product->get_children() as $variation_id ) {
				$variation_img_id = get_post_thumbnail_id( $variation_id );
				if ( $variation_img_id ) {
					$img_id = $variation_img_id;
					break;
				}
			}
		}
		if ( $img_id ) {
			// Prefer woocommerce_thumbnail (see woocommerce_get_image_size_thumbnail filter); fall back to large.
			$img_src = wp_get_attachment_image_src( $img_id, 'woocommerce_thumbnail' );
			if ( ! $img_src ) {
				$img_src = wp_get_attachment_image_src( $img_id, 'large' );
			}
			if ( $img_src ) {
				echo wp_kses_post(
					wp_get_attachment_image(
						$img_id,
						'woocommerce_thumbnail',
						false,
						[
							'loading' => 'lazy',
							'class'   => 'attachment-woocommerce_thumbnail size-woocommerce_thumbnail',
							// Match shop grid: 2 cols mobile, 3 tablet, 4 desktop — helps srcset pick a sharp source.
							'sizes'   => '(max-width: 639px) 100vw, (max-width: 1023px) 50vw, 33vw',
						]
					)
				);
			} else {
				echo wc_placeholder_img( 'woocommerce_thumbnail' );
			}
		} else {
			echo wc_placeholder_img( 'woocommerce_thumbnail' );
		}
		?>
	</div>

	<p class="natrul-product-card__name"><?php echo esc_html( $product->get_name() ); ?></p>

</a>
</li>
