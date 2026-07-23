<?php
/**
 * Template Name: Contact
 * Template Post Type: page
 *
 * @package natrul
 */

defined( 'ABSPATH' ) || exit;

$email_rot13  = str_rot13( 'hello@natrul.co.uk' );
$order_context = isset( $_GET['subject'] ) && $_GET['subject'] === 'order';

// Handle native form submission
$sent  = false;
$error = '';
if ( isset( $_POST['natrul_contact_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['natrul_contact_nonce'] ) ), 'natrul_contact' ) ) {
	$fname   = sanitize_text_field( wp_unslash( $_POST['first_name']   ?? '' ) );
	$lname   = sanitize_text_field( wp_unslash( $_POST['last_name']    ?? '' ) );
	$email   = sanitize_email(      wp_unslash( $_POST['email']        ?? '' ) );
	$order   = sanitize_text_field( wp_unslash( $_POST['order_number'] ?? '' ) );
	$message = sanitize_textarea_field( wp_unslash( $_POST['message']  ?? '' ) );

	if ( $fname && $email && $message ) {
		$subject  = 'New message from ' . $fname . ' ' . $lname;
		$body     = "Name: {$fname} {$lname}\nEmail: {$email}\nOrder: {$order}\n\n{$message}";
		$headers  = [ 'Content-Type: text/plain; charset=UTF-8', 'Reply-To: ' . $email ];
		$sent     = wp_mail( get_option( 'admin_email' ), $subject, $body, $headers );
		if ( ! $sent ) { $error = __( 'Something went wrong. Please email us directly.', 'natrul' ); }
	} else {
		$error = __( 'Please fill in all required fields.', 'natrul' );
	}
}

?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class( 'natrul-contact-page' ); ?>>
<?php wp_body_open(); ?>
<?php block_template_part( 'header' ); ?>

<main class="natrul-cp" id="main">

	<!-- HERO -->
	<section class="natrul-cp__hero">
		<div class="natrul-diag-rays" aria-hidden="true"></div>
		<p class="natrul-cp__eyebrow"><?php echo esc_html( $order_context ? natrul_option( 'natrul_contact_order_eyebrow', 'Order Support' ) : natrul_option( 'natrul_contact_eyebrow', 'Contact') ); ?></p>
		<h1 class="natrul-cp__title"><?php echo wp_kses_post( natrul_render_editable_heading( $order_context ? natrul_option( 'natrul_contact_order_title', "Let's sort it |out." ) : natrul_option( 'natrul_contact_title', 'Ask before you |order.' )) ); ?></h1>
		<p class="natrul-cp__sub">
			<?php if ( $order_context ) : ?>
				<?php echo esc_html( natrul_option( 'natrul_contact_order_sub', 'Something not right with your order? Tell us what happened and include your order number. We will get back to you within one working day.' ) ); ?>
			<?php else : ?>
				<?php echo esc_html( natrul_option( 'natrul_contact_sub', 'A question about a floor, wall tile, sample, order or installation? Send it over and we will help.') ); ?>
			<?php endif; ?>
		</p>
	</section>

	<!-- BODY -->
	<div class="natrul-cp__body">

		<!-- DIRECT CONTACT -->
		<div class="natrul-cp__direct">
			<h2 class="natrul-cp__col-title"><?php echo esc_html( natrul_option( 'natrul_contact_direct_title', 'Reach Montado directly') ); ?></h2>

			<div class="natrul-cp__method">
				<span class="natrul-cp__method-icon" aria-hidden="true">📞</span>
				<div>
					<p class="natrul-cp__method-label"><?php esc_html_e( 'Phone', 'natrul' ); ?></p>
					<a href="#" class="natrul-cp__method-value natrul-anti-scrape natrul-anti-scrape--tel" data-p="02382447628"><span class="nas-phone">023 8244 7628</span></a>
					<p class="natrul-cp__method-note"><?php esc_html_e( 'Monday to Friday, 9am to 5pm', 'natrul' ); ?></p>
				</div>
			</div>

			<div class="natrul-cp__method">
				<span class="natrul-cp__method-icon" aria-hidden="true">💬</span>
				<div>
					<p class="natrul-cp__method-label"><?php esc_html_e( 'WhatsApp', 'natrul' ); ?></p>
					<a href="#" class="natrul-cp__method-value natrul-anti-scrape natrul-anti-scrape--wa" data-p="447745461588">+44 7745 461588</a>
					<p class="natrul-cp__method-note"><?php esc_html_e( 'Monday to Friday, 9am to 5pm', 'natrul' ); ?></p>
				</div>
			</div>

			<div class="natrul-cp__method">
				<span class="natrul-cp__method-icon" aria-hidden="true">✉</span>
				<div>
					<p class="natrul-cp__method-label"><?php esc_html_e( 'Email', 'natrul' ); ?></p>
					<a href="#" class="natrul-cp__method-value natrul-anti-scrape" data-u="hello" data-d="natrul.co.uk"><span class="nas-a">hello</span><span class="nas-b" aria-hidden="true">&#64;</span><span class="nas-c">natrul.co.uk</span></a>
					<p class="natrul-cp__method-note"><?php esc_html_e( 'We reply within one working day', 'natrul' ); ?></p>
				</div>
			</div>

			<div class="natrul-cp__method">
				<span class="natrul-cp__method-icon" aria-hidden="true">📦</span>
				<div>
					<p class="natrul-cp__method-label"><?php esc_html_e( 'Orders & Returns', 'natrul' ); ?></p>
					<p class="natrul-cp__method-value natrul-cp__method-value--text">
						<?php esc_html_e( 'Include your order number in your message and we will pick it up straight away.', 'natrul' ); ?>
					</p>
					<a href="/questions/#cat-shipping" class="natrul-cp__method-note natrul-cp__method-note--link">
						<?php esc_html_e( 'View shipping & returns policy', 'natrul' ); ?>
					</a>
				</div>
			</div>
		</div>

		<!-- FORM -->
		<div class="natrul-cp__form-col">
			<h2 class="natrul-cp__col-title"><?php echo esc_html( $order_context ? natrul_option( 'natrul_contact_order_form_title', 'Tell us what happened' ) : natrul_option( 'natrul_contact_form_title', 'Send a message' ) ); ?></h2>

			<?php if ( $sent ) : ?>
				<div class="natrul-cp__success">
					<p><?php esc_html_e( 'Message sent. We will be in touch within one working day.', 'natrul' ); ?></p>
				</div>
			<?php else : ?>

				<?php if ( $error ) : ?>
					<p class="natrul-cp__form-error"><?php echo esc_html( $error ); ?></p>
				<?php endif; ?>

				<form class="natrul-cp__form" method="post" action="<?php echo esc_url( get_permalink() ); ?>#natrul-form-anchor" novalidate>
					<?php wp_nonce_field( 'natrul_contact', 'natrul_contact_nonce' ); ?>
					<span id="natrul-form-anchor" aria-hidden="true"></span>

					<div class="natrul-cp__form-row">
						<div class="natrul-cp__form-field">
							<label for="cp-first"><?php esc_html_e( 'First name', 'natrul' ); ?> <span aria-hidden="true">*</span></label>
							<input type="text" id="cp-first" name="first_name" autocomplete="given-name"
							       value="<?php echo esc_attr( $_POST['first_name'] ?? '' ); ?>" required>
						</div>
						<div class="natrul-cp__form-field">
							<label for="cp-last"><?php esc_html_e( 'Last name', 'natrul' ); ?></label>
							<input type="text" id="cp-last" name="last_name" autocomplete="family-name"
							       value="<?php echo esc_attr( $_POST['last_name'] ?? '' ); ?>">
						</div>
					</div>

					<div class="natrul-cp__form-field">
						<label for="cp-email"><?php esc_html_e( 'Email', 'natrul' ); ?> <span aria-hidden="true">*</span></label>
						<input type="email" id="cp-email" name="email" autocomplete="email"
						       value="<?php echo esc_attr( $_POST['email'] ?? '' ); ?>" required>
					</div>

					<div class="natrul-cp__form-field">
						<label for="cp-order">
							<?php esc_html_e( 'Order number', 'natrul' ); ?>
							<?php if ( ! $order_context ) : ?>
								<span class="natrul-cp__optional"><?php esc_html_e( '(optional)', 'natrul' ); ?></span>
							<?php else : ?>
								<span aria-hidden="true">*</span>
							<?php endif; ?>
						</label>
						<input type="text" id="cp-order" name="order_number"
						       value="<?php echo esc_attr( $_POST['order_number'] ?? '' ); ?>"
						       placeholder="<?php esc_attr_e( '#12345', 'natrul' ); ?>"
						       <?php echo $order_context ? 'required' : ''; ?>>
					</div>

					<div class="natrul-cp__form-field">
						<label for="cp-message"><?php esc_html_e( 'Message', 'natrul' ); ?> <span aria-hidden="true">*</span></label>
						<textarea id="cp-message" name="message" rows="6" required><?php echo esc_textarea( $_POST['message'] ?? '' ); ?></textarea>
					</div>

					<button type="submit" class="natrul-cp__submit">
						<?php esc_html_e( 'Send message', 'natrul' ); ?>
					</button>
				</form>

			<?php endif; ?>
		</div>

	</div>

	<!-- TRUST STRIP -->
	<div class="natrul-trust-strip">
		<div class="natrul-trust-item">
			<div class="natrul-trust-item__val">1d</div>
			<div class="natrul-trust-item__label"><?php esc_html_e( 'Reply within one working day', 'natrul' ); ?></div>
		</div>
		<div class="natrul-trust-item">
			<div class="natrul-trust-item__val">&#183;</div>
			<div class="natrul-trust-item__label"><?php esc_html_e( 'Delivery by postcode and product', 'natrul' ); ?></div>
		</div>
		<div class="natrul-trust-item">
			<div class="natrul-trust-item__val">&#183;</div>
			<div class="natrul-trust-item__label"><?php esc_html_e( 'Product specific guarantees', 'natrul' ); ?></div>
		</div>
	</div>

</main>

<?php
block_template_part( 'footer' );
wp_footer();
?>
</body>
</html>
