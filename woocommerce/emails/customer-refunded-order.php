<?php
/**
 * Customer refunded order — Natrul
 *
 * @package natrul
 */
defined( 'ABSPATH' ) || exit;

$first_name = $order->get_billing_first_name();
do_action( 'woocommerce_email_header', $email_heading, $email );
?>

<p style="font-family:'Helvetica Neue',Helvetica,Arial,sans-serif; font-size:11px; letter-spacing:0.14em; text-transform:uppercase; color:#7a6a50; margin:0 0 20px;">Refund processed</p>

<p style="font-family:'Georgia',Georgia,serif; font-size:24px; font-weight:300; color:#1a1610; line-height:1.35; margin:0 0 36px; letter-spacing:-0.01em;">
	<?php echo $first_name ? 'Your refund is on its way, ' . esc_html( $first_name ) . '.' : 'Your refund is processed.'; ?>
</p>

<p style="font-size:15px; color:#1a1610; line-height:1.8; margin:0 0 18px;">Funds typically clear within 3&ndash;5 working days depending on your bank. If you have not seen it after that, reply here and we will look into it straight away.</p>

<p style="font-size:11px; color:#b0a090; margin:0; letter-spacing:0.04em;">
	Order <?php echo esc_html( $order->get_order_number() ); ?>
</p>

<?php do_action( 'woocommerce_email_footer', $email ); ?>
