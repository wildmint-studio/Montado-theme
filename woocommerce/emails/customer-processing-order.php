<?php
/**
 * Customer processing order — Natrul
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

<p style="font-family:'Helvetica Neue',Helvetica,Arial,sans-serif;font-size:11px;letter-spacing:0.14em;text-transform:uppercase;color:#7a6a50;margin:0 0 20px;">Sample confirmed</p>

<p style="font-family:'Georgia',Georgia,serif;font-size:24px;font-weight:300;color:#1a1610;line-height:1.35;margin:0 0 36px;letter-spacing:-0.01em;">
	<?php echo $first_name ? 'Your sample is on its way, ' . esc_html( $first_name ) . '.' : 'Your sample is on its way.'; ?>
</p>

<p style="font-size:15px;color:#1a1610;line-height:1.8;margin:0 0 18px;">Place the sample where you are thinking of using it. Look at it in morning light and again later in the day. Cork changes with light, grain and setting, which is why a sample matters.</p>

<p style="font-size:15px;color:#1a1610;line-height:1.8;margin:0 0 36px;">Any questions before it arrives, reply directly to this email. We are here.</p>

<?php else : ?>

<p style="font-family:'Helvetica Neue',Helvetica,Arial,sans-serif;font-size:11px;letter-spacing:0.14em;text-transform:uppercase;color:#7a6a50;margin:0 0 20px;">Order confirmed</p>

<p style="font-family:'Georgia',Georgia,serif;font-size:24px;font-weight:300;color:#1a1610;line-height:1.35;margin:0 0 36px;letter-spacing:-0.01em;">
	<?php echo $first_name ? 'Thank you, ' . esc_html( $first_name ) . '.' : 'Thank you.'; ?>
</p>

<p style="font-size:15px;color:#1a1610;line-height:1.8;margin:0 0 18px;">Your order is confirmed. We will now confirm the product availability, lead time and dispatch details for your range.</p>

<p style="font-size:15px;color:#1a1610;line-height:1.8;margin:0 0 18px;">We will send you tracking information as soon as it is on its way. In the meantime, if anything is on your mind &mdash; installation, acclimatisation, what to expect on delivery &mdash; reply here and we will come back to you directly.</p>

<p style="font-size:15px;color:#1a1610;line-height:1.8;margin:0 0 36px;">Thank you for choosing cork. We will keep the next steps clear from here.</p>

<?php endif; ?>

<!-- Order summary -->
<table border="0" cellpadding="0" cellspacing="0" width="100%" style="margin:0 0 8px;">
	<tr>
		<td colspan="2" style="padding:0 0 16px;border-bottom:1px solid #d8d2ca;">
			<span style="font-family:'Helvetica Neue',Helvetica,Arial,sans-serif;font-size:11px;letter-spacing:0.14em;text-transform:uppercase;color:#7a6a50;">Your order</span>
		</td>
	</tr>
	<?php foreach ( $order->get_items() as $item ) : ?>
	<tr>
		<td style="padding:14px 0;border-bottom:1px solid #ede9e3;font-family:'Helvetica Neue',Helvetica,Arial,sans-serif;font-size:14px;color:#1a1610;">
			<?php echo esc_html( $item->get_name() ); ?>
		</td>
		<td align="right" style="padding:14px 0;border-bottom:1px solid #ede9e3;font-family:'Helvetica Neue',Helvetica,Arial,sans-serif;font-size:14px;color:#7a6a50;white-space:nowrap;">
			&times;&nbsp;<?php echo esc_html( $item->get_quantity() ); ?>
		</td>
	</tr>
	<?php endforeach; ?>
	<tr>
		<td style="padding:16px 0 0;font-family:'Helvetica Neue',Helvetica,Arial,sans-serif;font-size:14px;color:#1a1610;">Total</td>
		<td align="right" style="padding:16px 0 0;font-family:'Helvetica Neue',Helvetica,Arial,sans-serif;font-size:14px;color:#1a1610;font-weight:500;">
			<?php echo wp_kses_post( $order->get_formatted_order_total() ); ?>
		</td>
	</tr>
</table>

<?php if ( $order->get_billing_address_1() ) : ?>
<p style="font-size:13px;color:#7a6a50;line-height:1.7;margin:24px 0 0;">
	Delivering to: <?php echo wp_kses_post( $order->get_formatted_shipping_address() ?: $order->get_formatted_billing_address() ); ?>
</p>
<?php endif; ?>

<p style="font-size:11px;color:#b0a090;margin:36px 0 0;letter-spacing:0.04em;">
	Order <?php echo esc_html( $order->get_order_number() ); ?>
</p>

<?php do_action( 'woocommerce_email_footer', $email ); ?>
