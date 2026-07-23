<?php
/**
 * Customer completed order — Natrul
 *
 * @package natrul
 */
defined( 'ABSPATH' ) || exit;

$first_name = $order->get_billing_first_name();

$is_sample = false;
foreach ( $order->get_items() as $item ) {
	if ( (int) $item->get_product_id() === 972 || (int) $item->get_variation_id() === 972 ) {
		$is_sample = true;
		break;
	}
}

do_action( 'woocommerce_email_header', $email_heading, $email );
?>

<?php if ( $is_sample ) : ?>

<p style="font-family:'Helvetica Neue',Helvetica,Arial,sans-serif;font-size:11px;letter-spacing:0.14em;text-transform:uppercase;color:#7a6a50;margin:0 0 20px;">Sample dispatched</p>

<p style="font-family:'Georgia',Georgia,serif;font-size:24px;font-weight:300;color:#1a1610;line-height:1.35;margin:0 0 36px;letter-spacing:-0.01em;">
	<?php echo $first_name ? 'On its way to you, ' . esc_html( $first_name ) . '.' : 'On its way.'; ?>
</p>

<p style="font-size:15px;color:#1a1610;line-height:1.8;margin:0 0 18px;">Take your time with it. Live with it in the room for a few days. There is no rush.</p>

<p style="font-size:15px;color:#1a1610;line-height:1.8;margin:0 0 36px;">When you are ready, browse the full range of <a href="<?php echo esc_url( home_url( '/shop/' ) ); ?>" style="color:#92743a;text-decoration:none;border-bottom:1px solid #92743a;">floors and walls</a>. And if you have questions about what you are holding, reply here.</p>

<?php else : ?>

<p style="font-family:'Helvetica Neue',Helvetica,Arial,sans-serif;font-size:11px;letter-spacing:0.14em;text-transform:uppercase;color:#7a6a50;margin:0 0 20px;">Dispatched</p>

<p style="font-family:'Georgia',Georgia,serif;font-size:24px;font-weight:300;color:#1a1610;line-height:1.35;margin:0 0 36px;letter-spacing:-0.01em;">
	<?php echo $first_name ? 'Your floor is on its way, ' . esc_html( $first_name ) . '.' : 'Your floor is on its way.'; ?>
</p>

<p style="font-size:15px;color:#1a1610;line-height:1.8;margin:0 0 18px;">Cutting the miles and saving resources, Granorte ships direct to your door. Tracking information will follow from their courier — if you do not see it within 24 hours, check your spam folder or reply here.</p>

<p style="font-size:15px;color:#1a1610;line-height:1.8;margin:0 0 18px;">When the panels arrive, leave them unpacked in the room for 48 hours before fitting. Cork is a living material &mdash; it adjusts to the temperature and humidity of the space it is going into. That time before installation means the floor sits better and performs better from day one.</p>

<p style="font-size:15px;color:#1a1610;line-height:1.8;margin:0 0 36px;">If you have any questions about installation or what to expect, reply to this email. We would rather you ask than guess.</p>

<?php endif; ?>

<p style="font-size:11px;color:#b0a090;margin:0;letter-spacing:0.04em;">
	Order <?php echo esc_html( $order->get_order_number() ); ?>
</p>

<?php do_action( 'woocommerce_email_footer', $email ); ?>
