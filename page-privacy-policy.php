<?php
/**
 * Template Name: Privacy Policy
 * Template Post Type: page
 *
 * Montado Privacy Policy — branded legal page.
 *
 * @package natrul
 */

defined( 'ABSPATH' ) || exit;
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
	<style>
	.natrul-legal-page {
		background: #faf8f4;
		min-height: 100vh;
	}
	.natrul-legal__hero {
		background: #1a1610;
		padding: clamp(5rem, 12vw, 9rem) clamp(1.5rem, 5vw, 3rem) clamp(3rem, 6vw, 5rem);
		position: relative;
		overflow: hidden;
	}
	.natrul-legal__hero::after {
		content: '';
		position: absolute;
		bottom: 0; left: 50%;
		transform: translateX(-50%);
		width: 180%; height: 60%;
		background: radial-gradient(ellipse at bottom, rgba(146,116,58,0.15) 0%, transparent 70%);
		pointer-events: none;
	}
	.natrul-legal__hero-inner {
		max-width: 760px;
		margin: 0 auto;
		position: relative; z-index: 1;
	}
	.natrul-legal__eyebrow {
		font-family: 'Jost', sans-serif;
		font-size: 11px;
		letter-spacing: 0.22em;
		text-transform: uppercase;
		color: #92743a;
		margin-bottom: 1.25rem;
	}
	.natrul-legal__hero h1 {
		font-family: 'Cormorant Garamond', Georgia, serif;
		font-size: clamp(2.4rem, 5vw, 3.8rem);
		font-weight: 300;
		color: #faf8f4;
		line-height: 1.1;
		margin: 0 0 1.5rem;
	}
	.natrul-legal__hero-meta {
		font-family: 'Jost', sans-serif;
		font-size: 13px;
		color: rgba(250,248,244,0.45);
		letter-spacing: 0.04em;
	}
	.natrul-legal__body {
		max-width: 760px;
		margin: 0 auto;
		padding: clamp(3rem, 7vw, 6rem) clamp(1.5rem, 5vw, 3rem);
	}
	.natrul-legal__body h2 {
		font-family: 'Cormorant Garamond', Georgia, serif;
		font-size: clamp(1.4rem, 2.5vw, 1.9rem);
		font-weight: 300;
		color: #1a1610;
		margin: 3rem 0 1rem;
		padding-top: 2rem;
		border-top: 1px solid rgba(26,22,16,0.1);
	}
	.natrul-legal__body h2:first-child {
		margin-top: 0;
		padding-top: 0;
		border-top: none;
	}
	.natrul-legal__body p {
		font-family: 'Jost', sans-serif;
		font-size: 15px;
		line-height: 1.8;
		color: #4a3f30;
		margin-bottom: 1.2rem;
	}
	.natrul-legal__body ul,
	.natrul-legal__body ol {
		font-family: 'Jost', sans-serif;
		font-size: 15px;
		line-height: 1.8;
		color: #4a3f30;
		margin: 0 0 1.2rem 1.5rem;
	}
	.natrul-legal__body li {
		margin-bottom: 0.5rem;
	}
	.natrul-legal__body a {
		color: #92743a;
		text-decoration: none;
	}
	.natrul-legal__body a:hover {
		text-decoration: underline;
	}
	.natrul-legal__body strong {
		font-weight: 500;
		color: #1a1610;
	}
	.natrul-legal__contact-block {
		background: #1a1610;
		padding: 2rem 2.5rem;
		margin: 3rem 0;
	}
	.natrul-legal__contact-block p {
		color: rgba(250,248,244,0.75);
		margin-bottom: 0.5rem;
	}
	.natrul-legal__contact-block p:last-child {
		margin-bottom: 0;
	}
	.natrul-legal__contact-block a {
		color: #92743a;
	}
	</style>
</head>
<body <?php body_class( 'natrul-legal-page' ); ?>>
<?php wp_body_open(); ?>
<?php block_template_part( 'header' ); ?>

<main id="main">

	<div class="natrul-legal__hero">
		<div class="natrul-legal__hero-inner">
			<p class="natrul-legal__eyebrow">Legal</p>
			<h1>Privacy Policy</h1>
			<p class="natrul-legal__hero-meta">Last updated: June 2025</p>
		</div>
	</div>

	<div class="natrul-legal__body">

		<h2>Who we are</h2>
		<!-- TODO legal confirmation: confirm Montado trading status before publishing "trading as Montado" -->
		<p>This website is operated by <strong>S Myers Limited</strong>, trading as Montado. Registered in England and Wales, company number 11979212. Our registered address is 66 Sandpiper Road, Southampton, SO16 8FF.</p>
		<p>For any privacy-related questions, contact us at <a href="mailto:hello@natrul.co.uk">hello@natrul.co.uk</a>.</p>
		<p>We are the data controller for personal information collected through this website.</p>

		<h2>What information we collect</h2>
		<p>We collect personal information in the following ways:</p>
		<ul>
			<li><strong>When you place an order</strong> &mdash; name, billing and delivery address, email address, phone number, and payment details. Payment card data is processed securely by our payment provider and is never stored on our servers.</li>
			<li><strong>When you create an account</strong> &mdash; name, email address, and password (stored in encrypted form).</li>
			<li><strong>When you contact us</strong> &mdash; your name, email address, and the contents of your message.</li>
			<li><strong>When you request a sample</strong> &mdash; name and delivery address.</li>
			<li><strong>When you subscribe to our newsletter</strong> &mdash; your email address, and optionally your name.</li>
			<li><strong>When you browse the site</strong> &mdash; with your consent, we collect analytics data via Google Analytics (see Cookies section below).</li>
		</ul>

		<h2>How we use your information</h2>
		<p>We use your personal information to:</p>
		<ul>
			<li>Process and fulfil your orders, including delivery and returns.</li>
			<li>Communicate with you about your order or enquiry.</li>
			<li>Send you email updates and promotions, where you have opted in. You can unsubscribe at any time using the link in any email.</li>
			<li>Understand how visitors use our website so we can improve it (analytics, with consent only).</li>
			<li>Meet our legal obligations, including financial record-keeping.</li>
		</ul>

		<h2>Lawful basis for processing</h2>
		<p>We process your data under the following legal bases:</p>
		<ul>
			<li><strong>Contract</strong> &mdash; processing necessary to fulfil an order you have placed.</li>
			<li><strong>Legitimate interest</strong> &mdash; responding to your enquiries, preventing fraud, improving our service.</li>
			<li><strong>Consent</strong> &mdash; email marketing and analytics cookies. You may withdraw consent at any time.</li>
			<li><strong>Legal obligation</strong> &mdash; retaining financial records as required by law.</li>
		</ul>

		<h2>Cookies and analytics</h2>
		<p>We use Google Analytics to understand how visitors use this site. This service sets cookies on your device that collect information about your visit, including pages viewed, time spent, and general location (country level).</p>
		<p>Google Analytics cookies are non-essential. We only activate them if you accept cookies via the consent banner when you first visit the site. You can change your preference at any time by clearing your browser's local storage for this website.</p>
		<p>We do not use cookies for advertising or to track you across other websites.</p>
		<p>Strictly necessary cookies (such as your shopping basket and session data) are always active as they are required for the site to function.</p>

		<h2>Who we share your data with</h2>
		<p>We do not sell your personal data. We share it only where necessary:</p>
		<ul>
			<li><strong>Delivery providers</strong> &mdash; your name and delivery address are passed to the courier fulfilling your order.</li>
			<li><strong>Payment processors</strong> &mdash; payment data is handled by our payment provider under their own PCI-compliant systems.</li>
			<li><strong>Email marketing (Brevo)</strong> &mdash; your email address and name are stored with Brevo (formerly Sendinblue) if you have subscribed to our mailing list.</li>
			<li><strong>Google Analytics</strong> &mdash; anonymised browsing data is shared with Google if you have consented to analytics cookies.</li>
			<li><strong>Legal authorities</strong> &mdash; where required by law or court order.</li>
		</ul>
		<p>All third parties we work with are required to handle your data in accordance with UK GDPR.</p>

		<h2>How long we keep your data</h2>
		<ul>
			<li>Order records are kept for 7 years to satisfy HMRC requirements.</li>
			<li>Account data is kept for as long as your account remains active, then deleted within 12 months of your last login or account deletion request.</li>
			<li>Marketing preferences are kept until you unsubscribe or request deletion.</li>
			<li>Enquiry and contact records are kept for 2 years.</li>
		</ul>

		<h2>Your rights</h2>
		<p>Under UK GDPR you have the right to:</p>
		<ul>
			<li>Access the personal data we hold about you.</li>
			<li>Request correction of inaccurate data.</li>
			<li>Request deletion of your data (subject to legal retention requirements).</li>
			<li>Object to processing based on legitimate interest.</li>
			<li>Withdraw consent at any time where processing is based on consent.</li>
			<li>Request portability of your data in a machine-readable format.</li>
			<li>Lodge a complaint with the Information Commissioner's Office (ICO) at <a href="https://ico.org.uk" target="_blank" rel="noopener noreferrer">ico.org.uk</a>.</li>
		</ul>
		<p>To exercise any of these rights, contact us using the details below. We will respond within 30 days.</p>

		<h2>Data security</h2>
		<p>Our website uses HTTPS encryption. Access to customer data is restricted to authorised personnel only. We do not store payment card data on our servers.</p>
		<p>While we take reasonable precautions, no method of transmission over the internet is completely secure. In the unlikely event of a data breach that affects your rights, we will notify you and the ICO as required by law.</p>

		<h2>Children</h2>
		<p>Our site is not directed at children under 16. We do not knowingly collect personal data from children. If you believe a child has provided us with personal data, please contact us and we will delete it promptly.</p>

		<h2>Changes to this policy</h2>
		<p>We may update this policy from time to time. The date at the top of this page reflects when it was last revised. Significant changes will be communicated to registered customers by email.</p>

		<h2>Contact us</h2>
		<div class="natrul-legal__contact-block">
			<!-- TODO legal confirmation: confirm Montado trading status -->
			<p><strong style="color:#faf8f4;">S Myers Limited trading as Montado</strong></p>
			<p>66 Sandpiper Road, Southampton, SO16 8FF</p>
			<p>Company No. 11979212 &mdash; Registered in England and Wales</p>
			<p><a href="mailto:hello@natrul.co.uk">hello@natrul.co.uk</a></p>
		</div>

	</div>

</main>

<?php block_template_part( 'footer' ); ?>
<?php wp_footer(); ?>
</body>
</html>
