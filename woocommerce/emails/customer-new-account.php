<?php
/**
 * Customer new account — Natrul
 *
 * @package natrul
 */
defined( 'ABSPATH' ) || exit;
do_action( 'woocommerce_email_header', $email_heading, $email );
?>

<p style="font-family:'Georgia',Georgia,serif; font-size:24px; font-weight:300; color:#1a1610; line-height:1.35; margin:0 0 36px; letter-spacing:-0.01em;">Your account is ready.</p>

<p style="font-size:15px; color:#1a1610; line-height:1.8; margin:0 0 6px;">
	Username &mdash; <strong style="font-weight:500;"><?php echo esc_html( $user_login ); ?></strong>
</p>

<?php if ( $password_generated ) : ?>
<p style="font-size:15px; color:#1a1610; line-height:1.8; margin:0 0 36px;">
	Password &mdash; <strong style="font-weight:500;"><?php echo esc_html( $user_pass ); ?></strong>
</p>
<?php else : ?>
<p style="font-size:14px; color:#7a6a50; line-height:1.8; margin:0 0 36px;">Password set during checkout.</p>
<?php endif; ?>

<p style="margin:0;">
	<a href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>"
		style="font-family:'Helvetica Neue',Helvetica,Arial,sans-serif; font-size:12px; letter-spacing:0.14em; text-transform:uppercase; color:#1a1610; text-decoration:none; border-bottom:1px solid #1a1610; padding-bottom:2px;">
		View your account &rarr;
	</a>
</p>

<?php do_action( 'woocommerce_email_footer', $email ); ?>
