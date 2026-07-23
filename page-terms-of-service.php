<?php
/**
 * Template Name: Terms of Service
 * Template Post Type: page
 *
 * Montado Terms of Service — branded legal page.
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
	.natrul-legal__note {
		background: rgba(146,116,58,0.08);
		border-left: 3px solid #92743a;
		padding: 1.25rem 1.5rem;
		margin: 2rem 0;
	}
	.natrul-legal__note p {
		margin-bottom: 0;
		color: #3a2e1e;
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
			<h1>Terms of Service</h1>
			<p class="natrul-legal__hero-meta">Last updated: June 2025</p>
		</div>
	</div>

	<div class="natrul-legal__body">

		<h2>About us</h2>
		<!-- TODO legal confirmation: confirm Montado trading status before publishing "trading as Montado" -->
		<p>This website is operated by <strong>S Myers Limited</strong>, trading as Montado. Registered in England and Wales, company number 11979212. Registered address: 66 Sandpiper Road, Southampton, SO16 8FF.</p>
		<p>By placing an order or using this website, you agree to these terms. Please read them before purchasing.</p>

		<h2>Our products</h2>
		<p>All Montado cork flooring and wall tile products are manufactured by Granorte in Portugal and sold by S Myers Limited. Cork is a natural material, so colour, texture and grain can vary between batches and pieces. This is not a defect.</p>
		<p>Product photography is as accurate as we can make it, but screen calibration and natural material variation mean the finished floor may differ slightly from images shown. We strongly recommend ordering a sample before committing to a full purchase.</p>
		<p>All prices are shown in GBP and include VAT unless stated otherwise.</p>

		<h2>Ordering</h2>
		<p>When you place an order, you are making an offer to purchase. We will send an order confirmation email, which is an acknowledgement of your order, not acceptance. Acceptance occurs when we confirm your order is being processed for dispatch.</p>
		<p>We reserve the right to cancel an order if a product is out of stock, if there is a pricing error, or if we are unable to fulfil it for any reason. In such cases, we will contact you promptly and issue a full refund.</p>

		<h2>Pricing and payment</h2>
		<p>Prices may change without notice. The price you pay is the price shown at the time you complete your order.</p>
		<p>We accept major debit and credit cards. Payment is taken at the time of order. We do not store your card details.</p>

		<h2>Delivery</h2>
		<p>We deliver nationwide across mainland UK. Standard shipping is included in your order except for Devon and Cornwall postcodes, which carry a flat £40 shipping charge. We are unable to process online orders for delivery to Scotland — if you are ordering to a Scottish address, please call us on 023 8244 7628 before ordering so we can confirm a shipping price. For Northern Ireland, Republic of Ireland, Channel Islands, and offshore destinations, please contact us for a quote before ordering.</p>
		<p>For products we hold in UK stock, delivery takes 48 hours. Recolour and special-order Naturals products are made to order for trade and business customers; please allow 4 to 8 weeks for production, shipping, and customs clearance. We will notify you of expected lead times at the time of order.</p>
		<p>Delivery dates given are estimates. We are not liable for delays caused by third-party couriers or circumstances outside our control.</p>
		<p>It is your responsibility to ensure someone is available to accept delivery and to inspect the goods before signing. Report any visible damage to the courier at the time of delivery and notify us within 48 hours.</p>

		<h2>Samples</h2>
		<p>We offer samples to allow you to assess colour and texture before purchasing. Samples are sent as genuine product offcuts and reflect the real product as closely as possible. Sample availability may vary.</p>

		<h2>Returns and cancellations</h2>
		<p>You have the right to cancel your order within 14 days of receiving the goods under the Consumer Contracts Regulations 2013, without giving a reason. To cancel, contact us at <a href="mailto:hello@natrul.co.uk">hello@natrul.co.uk</a>.</p>
		<p>Made to order, special order or trade products may not be eligible for return unless faulty, damaged or not as described. This will be stated on the product page before order.</p>
		<p>To be eligible for a return, products must be unused, in their original packaging, and in resaleable condition. You are responsible for the cost of return shipping unless the goods are faulty or incorrectly supplied.</p>
		<p>We cannot accept returns of flooring that has been laid. Please check your order carefully before installation.</p>
		<p>Refunds are usually processed within 5 working days of us receiving the returned goods in acceptable condition, and no later than 14 days, issued to the original payment method.</p>

		<div class="natrul-legal__note">
			<p>Custom orders or products ordered specifically from the factory on your behalf may not be eligible for return unless faulty. We will make this clear at the time of order.</p>
		</div>

		<h2>Faulty or incorrect goods</h2>
		<p>If goods arrive damaged or incorrectly supplied, contact us within 48 hours of delivery with photographs. We will arrange a replacement at no cost to you. If a refund is needed instead, this is issued once Granorte has received and inspected the damaged item.</p>
		<p>Our products carry a manufacturer's guarantee against manufacturing defects. Guarantee periods vary by product range and are stated on individual product pages. The guarantee covers defects in materials and construction under normal domestic use. It does not cover damage caused by improper installation, inadequate subfloor preparation, flooding, excessive moisture, or normal wear and tear.</p>

		<h2>Installation</h2>
		<p>Correct installation is your responsibility. We provide installation guides for each product range, available on our downloads page and with every order. Failure to follow installation guidelines, including acclimatisation requirements and subfloor preparation, may affect product performance and may void the manufacturer's guarantee.</p>
		<p>If you are unsure, we recommend using a qualified flooring installer.</p>

		<h2>Limitation of liability</h2>
		<p>Nothing in these terms limits our liability for death or personal injury caused by negligence, fraud, or anything else that cannot be excluded under UK law.</p>
		<p>Subject to the above, our total liability to you in connection with any order will not exceed the total value of that order. We are not liable for indirect losses, loss of profit, or consequential damage.</p>

		<h2>Intellectual property</h2>
		<p>All content on this website, including text, photography, design, and code, is owned by S Myers Limited or its licensors. You may not reproduce, copy, or distribute any content without our written permission.</p>

		<h2>Governing law</h2>
		<p>These terms are governed by the laws of England and Wales. Any disputes will be subject to the exclusive jurisdiction of the courts of England and Wales.</p>

		<h2>Changes to these terms</h2>
		<p>We may update these terms from time to time. The date at the top of this page reflects the most recent revision. Continued use of the site after changes constitutes acceptance of the updated terms.</p>

		<h2>Contact</h2>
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
