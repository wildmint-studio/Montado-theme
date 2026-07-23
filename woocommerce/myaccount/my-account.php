<?php
/**
 * Natrul — My Account page
 * Standard WooCommerce template override.
 * @package natrul
 * @version 3.5.0
 */
defined( 'ABSPATH' ) || exit;
wc_print_notices();
?>

<div style="padding-top:5rem;">
<?php do_action( 'woocommerce_account_navigation' ); ?>
<div class="woocommerce-MyAccount-content">
	<?php do_action( 'woocommerce_account_content' ); ?>
</div>
</div>
