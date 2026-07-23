<?php
/**
 * Natrul — Empty cart page
 *
 * Replaces WooCommerce default to prevent the shop archive template
 * being rendered inside the cart page when all items are removed.
 *
 * @package natrul
 */

defined( 'ABSPATH' ) || exit;
?>

<div class="natrul-cart-empty">
	<p class="natrul-cart-empty__message">
		<?php esc_html_e( 'Your basket is empty.', 'natrul' ); ?>
	</p>
	<a href="<?php echo esc_url( apply_filters( 'woocommerce_return_to_shop_redirect', wc_get_page_permalink( 'shop' ) ) ); ?>" class="natrul-cart-empty__btn wc-backward">
		<?php esc_html_e( 'Browse floors and walls', 'natrul' ); ?>
	</a>
</div>
