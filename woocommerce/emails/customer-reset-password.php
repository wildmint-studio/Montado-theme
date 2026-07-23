<?php
/**
 * Customer reset password — Natrul
 *
 * @package natrul
 */
defined( 'ABSPATH' ) || exit;
do_action( 'woocommerce_email_header', $email_heading, $email );
?>

<p style="font-family:'Georgia',Georgia,serif; font-size:24px; font-weight:300; color:#1a1610; line-height:1.35; margin:0 0 36px; letter-spacing:-0.01em;">Reset your password.</p>

<p style="font-size:15px; color:#1a1610; line-height:1.8; margin:0 0 36px;">Click the link below to set a new one. It expires in 24 hours.</p>

<p style="margin:0 0 36px;">
	<a href="<?php echo esc_url( add_query_arg( array( 'key' => $reset_key, 'id' => $user_id ), wc_get_endpoint_url( 'lost-password', '', wc_get_page_permalink( 'myaccount' ) ) ) ); ?>"
		style="font-family:'Helvetica Neue',Helvetica,Arial,sans-serif; font-size:12px; letter-spacing:0.14em; text-transform:uppercase; color:#1a1610; text-decoration:none; border-bottom:1px solid #1a1610; padding-bottom:2px;">
		Reset password &rarr;
	</a>
</p>

<p style="font-size:13px; color:#7a6a50; line-height:1.8; margin:0;">If you did not request this, ignore this email. Your account has not changed.</p>

<?php do_action( 'woocommerce_email_footer', $email ); ?>
