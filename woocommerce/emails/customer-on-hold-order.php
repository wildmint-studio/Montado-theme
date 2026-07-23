<?php
/**
 * Customer on-hold order — Natrul
 *
 * @package natrul
 */
defined( 'ABSPATH' ) || exit;

$first_name = $order->get_billing_first_name();
do_action( 'woocommerce_email_header', $email_heading, $email );
?>

<p style="font-family:'Helvetica Neue',Helvetica,Arial,sans-serif; font-size:11px; letter-spacing:0.14em; text-transform:uppercase; color:#7a6a50; margin:0 0 20px;">Payment pending</p>

<p style="font-family:'Georgia',Georgia,serif; font-size:24px; font-weight:300; color:#1a1610; line-height:1.35; margin:0 0 36px; letter-spacing:-0.01em;">
	<?php echo $first_name ? 'We have your order, ' . esc_html( $first_name ) . '.' : 'We have your order.'; ?>
</p>

<p style="font-size:15px; color:#1a1610; line-height:1.8; margin:0 0 18px;">We are waiting for payment to clear. Once it does, we will get things moving and send you a confirmation.</p>

<p style="font-size:15px; color:#1a1610; line-height:1.8; margin:0 0 36px;">Any questions, reply directly to this email.</p>

<p style="font-size:11px; color:#b0a090; margin:0; letter-spacing:0.04em;">
	Order <?php echo esc_html( $order->get_order_number() ); ?>
</p>

<?php do_action( 'woocommerce_email_footer', $email ); ?>
